 <script>
        document.addEventListener("DOMContentLoaded", function () {
            const container = document.querySelector('.blog-category-first-section-div');
            const paginationDiv = document.querySelector('.pagination');
            const spinner = document.querySelector('.spinner-container');
            const categorySelects = [
                document.getElementById('categorySelect'),
                document.getElementById('categorySelect1'),
                document.getElementById('categorySelect2')
            ].filter(Boolean);
            const clearBtn = document.querySelector('.btn-clear');
            const searchBtn = document.querySelector('.btn-search');
            const fromDateInput = document.getElementById('fromDate');
            const toDateInput = document.getElementById('toDate');
            const fromDateInput2 = document.getElementById('fromDate2');
            const toDateInput2 = document.getElementById('toDate2');
            const perPage = 8;
            let currentPage = 1;
            let totalPages = 1;
            let currentSearch = '';
            let currentCategory = '';
            let fromDate = '';
            let toDate = '';
            let fromDate2 = '';
            let toDate2 = '';
            let slug3 = '';
            if (window.location.pathname.startsWith('/blog-category/')) {
                slug3 = window.location.pathname.replace('/blog-category/', '');
            } else if (window.location.pathname.startsWith('/blog/category/')) {
                slug3 = window.location.pathname.replace('/blog/category/', '');
            }

            const initialSlug = slug3;
            async function fetchCategories() {
                const url = `https://blog.tradersunited.org/wp-json/wp/v2/categories?per_page=100`;
                try {
                    const res = await fetch(url);
                    if (!res.ok) throw new Error("Failed to load categories");
                    const cats = await res.json();
                    categorySelects.forEach(select => {
                        select.innerHTML = `<option value="">All Categories</option>`;
                        cats.forEach(cat => {
                            select.insertAdjacentHTML('beforeend',
                                `<option value="${cat.id}" data-slug="${cat.slug}">${cat.name}</option>`);
                        });
                    });
                    if (initialSlug) {
                        const matchedCat = cats.find(cat => cat.slug === initialSlug);
                        if (matchedCat) {
                            currentCategory = matchedCat.id;

                            categorySelects.forEach(select => select.value = matchedCat.id);
                            console.log(`Matched category: ${matchedCat.name} (${matchedCat.id})`);
                            fetchPosts(1, '', matchedCat.id);
                        } else {
                            console.warn(`Category slug "${initialSlug}" not found in categories.`);
                            fetchPosts();
                        }
                    } else {
                        fetchPosts();
                    }
                    categorySelects.forEach(select => {
                        select.addEventListener('change', function () {
                            currentCategory = this.value;
                            console.log('Selected category:', currentCategory);
                            fetchPosts(1, '', currentCategory);

                            const modalEl = document.getElementById('filterModal');
                            if (modalEl) {
                                const modal = bootstrap.Modal.getInstance(modalEl);
                                if (modal) modal.hide();
                            }
                            categorySelects.forEach(sel => sel.value = currentCategory);
                        });
                    });
                } catch (err) {
                    console.error(err);
                    categorySelects.forEach(select => {
                        select.innerHTML = `<option disabled>Error loading categories</option>`;
                    });
                    fetchPosts();
                }
            }
            async function fetchPosts(page = 1, search = '', category = '', from = '', to = '') {
                let url = `https://blog.tradersunited.org/wp-json/wp/v2/posts?per_page=${perPage}&page=${page}&search=${encodeURIComponent(search)}&_embed=true&_fields=id,date,date_gmt,guid,modified,modified_gmt,slug,status,type,link,title,excerpt,author,featured_media,meta,categories,tags,class_list,_links,_embedded`;
                if (category) url += `&categories=${category}`;
                if (from) url += `&after=${from}T00:00:00`;
                if (to) url += `&before=${to}T23:59:59`;

                try {
                    spinner.style.display = 'flex';
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                    container.innerHTML = '';

                    const response = await fetch(url);
                    if (!response.ok) throw new Error("Failed to fetch posts");

                    totalPages = parseInt(response.headers.get("X-WP-TotalPages")) || 1;
                    const posts = await response.json();

                    spinner.style.display = 'none';

                    if (!posts.length) {
                        container.innerHTML = `<div class="text-center text-muted py-5">No posts found.</div>`;
                        paginationDiv.innerHTML = "";
                        return;
                    }
                    posts.forEach(post => {
                        const img = post._embedded?.['wp:featuredmedia']?.[0]?.source_url || "/assets/images/blog/default.png";
                        const dateStr = new Date(post.date).toLocaleDateString(undefined, { year: "numeric", month: "long", day: "numeric" });
                        const author = post._embedded?.author?.[0]?.name || 'Unknown';
                        const excerpt = post.excerpt.rendered.replace(/<\/?[^>]+(>|$)/g, "").slice(0, 180) + '...';
                        const title = post.title.rendered.replace("[TRU_current_year]", new Date().getFullYear());
                        const link = post.link;
                        const slug = post.slug;
                        const trendingCategories = post.class_list
                            .slice(7)
                            .map(cls => cls.replace(/^category-/, ''));
                        const categoryHTML = trendingCategories.map(cat => {
                            const displayText = cat
                                .replace(/-/g, ' ')
                                .replace(/\b\w/g, c => c.toUpperCase());
                            return `
                                <a href="/blog-category/${cat}" class="text-decoration-none">
                                    <small class="category-button-wrap">${displayText}</small>
                                </a>
                            `;
                        }).join(' ');
                        const html = `
                            <div class="blog-category-first-section-first-content mb-4">
                                <div class="d-flex">
                                    <div class="blog-category-first-section-first-content-details">
                                        ${categoryHTML}
                                        <a href="/blog/${slug}" class="blog-title-link">
                                            <h5 class="blog-category-first-section-content-title mt-1">${title}</h5>
                                        </a>
                                        <div class="blog-category-first-section-details-date">By ${author} on ${dateStr}</div>
                                        <div class="blog-category-first-section-details-description">${excerpt}</div>
                                    </div>
                                    <div class="blog-category-first-section-first-content-img">
                                        <img src="${img}" alt="${title}" class="blog-category-first-img-companies">
                                    </div>
                                </div>
                                <div class="mt-4" style="border-bottom:1px solid #ccc;"></div>
                            </div>
                        `;
                        container.insertAdjacentHTML("beforeend", html);
                    });

                    renderPagination();
                } catch (err) {
                    console.error(err);
                    spinner.style.display = 'none';
                    container.innerHTML = `<div class="text-danger text-center">Failed to load posts.</div>`;
                }
            }

            function renderPagination() {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
                paginationDiv.innerHTML = "";

                const ul = document.createElement("ul");
                ul.className = "pagination justify-content-center";

                const prev = document.createElement("li");
                prev.className = `page-item ${currentPage === 1 ? "disabled" : ""}`;
                prev.innerHTML = `<a class="page-link" href="#">Prev</a>`;
                prev.addEventListener("click", (e) => {
                    e.preventDefault();
                    if (currentPage > 1) {
                        currentPage--;
                        fetchPosts(currentPage, currentSearch, currentCategory, fromDate, toDate);
                    }
                });
                ul.appendChild(prev);


                const maxVisible = 5;
                let startPage = Math.max(1, currentPage - 2);
                let endPage = Math.min(totalPages, currentPage + 2);

                if (endPage - startPage + 1 < maxVisible) {
                    if (startPage === 1) {
                        endPage = Math.min(totalPages, startPage + maxVisible - 1);
                    } else if (endPage === totalPages) {
                        startPage = Math.max(1, endPage - maxVisible + 1);
                    }
                }

                if (startPage > 1) {
                    const firstLi = document.createElement("li");
                    firstLi.className = "page-item";
                    firstLi.innerHTML = `<a class="page-link" href="#">1</a>`;
                    firstLi.addEventListener("click", (e) => {
                        e.preventDefault();
                        currentPage = 1;
                        fetchPosts(currentPage, currentSearch, currentCategory, fromDate, toDate);
                    });
                    ul.appendChild(firstLi);

                    if (startPage > 2) {
                        const dots = document.createElement("li");
                        dots.className = "page-item disabled";
                        dots.innerHTML = `<span class="page-link">...</span>`;
                        ul.appendChild(dots);
                    }
                }

                for (let i = startPage; i <= endPage; i++) {
                    const li = document.createElement("li");
                    li.className = `page-item ${i === currentPage ? "active" : ""}`;
                    li.innerHTML = `<a class="page-link" href="#">${i}</a>`;
                    li.addEventListener("click", (e) => {
                        e.preventDefault();
                        currentPage = i;
                        fetchPosts(currentPage, currentSearch, currentCategory, fromDate, toDate);
                    });
                    ul.appendChild(li);
                }

                if (endPage < totalPages) {
                    if (endPage < totalPages - 1) {
                        const dots = document.createElement("li");
                        dots.className = "page-item disabled";
                        dots.innerHTML = `<span class="page-link">...</span>`;
                        ul.appendChild(dots);
                    }

                    const lastLi = document.createElement("li");
                    lastLi.className = "page-item";
                    lastLi.innerHTML = `<a class="page-link" href="#">${totalPages}</a>`;
                    lastLi.addEventListener("click", (e) => {
                        e.preventDefault();
                        currentPage = totalPages;
                        fetchPosts(currentPage, currentSearch, currentCategory, fromDate, toDate);
                    });
                    ul.appendChild(lastLi);
                }

                const next = document.createElement("li");
                next.className = `page-item ${currentPage === totalPages ? "disabled" : ""}`;
                next.innerHTML = `<a class="page-link" href="#">Next</a>`;
                next.addEventListener("click", (e) => {
                    e.preventDefault();
                    if (currentPage < totalPages) {
                        currentPage++;
                        fetchPosts(currentPage, currentSearch, currentCategory, fromDate, toDate);
                    }
                });
                ul.appendChild(next);

                paginationDiv.appendChild(ul);
            }
            categorySelect?.addEventListener('change', () => {
                currentCategory = categorySelect.value;
                currentPage = 1;
                fetchPosts(currentPage, currentSearch, currentCategory, fromDate, toDate);
            });


            document.addEventListener('click', (e) => {

                if (e.target.classList.contains('btn-search')) {
                    const buttons = Array.from(document.querySelectorAll('.btn-search'));
                    const index = buttons.indexOf(e.target);
                    console.log('Search button index:', index + 1);

                    if (index + 1 === 1) {
                        fromDate = fromDateInput.value;
                        toDate = toDateInput.value;
                        currentPage = 1;
                        fetchPosts(currentPage, currentSearch, currentCategory, fromDate, toDate);
                    }

                    if (index + 1 === 2) {
                        fromDate2 = fromDateInput2.value;
                        toDate2 = toDateInput2.value;
                        currentPage = 1;
                        fetchPosts(currentPage, currentSearch, currentCategory, fromDate2, toDate2);
                    }

                    if (e.target.dataset.type) {
                        console.log("Button type:", e.target.dataset.type);
                    }
                }

                if (e.target.classList.contains('btn-clear')) {
                    const clearButtons = Array.from(document.querySelectorAll('.btn-clear'));
                    const index = clearButtons.indexOf(e.target);
                    console.log('Clear button index:', index + 1);

                    if (index + 1 === 1) {
                        categorySelect.value = '';
                        fromDateInput.value = '';
                        toDateInput.value = '';
                        currentCategory = '';
                        currentSearch = '';
                        fromDate = '';
                        toDate = '';
                        currentPage = 1;
                        fetchPosts();
                    }

                    if (index + 1 === 2) {
                        categorySelect2.value = '';
                        fromDateInput2.value = '';
                        toDateInput2.value = '';
                        currentCategory = '';
                        currentSearch = '';
                        fromDate2 = '';
                        toDate2 = '';
                        currentPage = 1;
                        fetchPosts();
                    }
                }
            });

            fetchCategories();
        });
    </script>