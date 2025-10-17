@extends('header.subpage')

@section('content')
    @include('pages.components.pages.category-page-second-section_css')
    @include('pages.components.pages.index-blog_css')
    @include('pages.components.pages.pagination_css')

    <div class="main">

        <section id="blog-category-first-section" class="blog-category-first-section">
            <div class="text-center mb-5 pt-4">
            </div>
            <div class="m-blog-category-header-wrap">
                <div class="m-select-category">
                    <select class="form-select " id="categorySelect2" width="40">
                        <option selected disabled>Loading...</option>
                    </select>
                </div>
                <button type="button" class="btn  btn-filter-category" data-bs-toggle="modal" data-bs-target="#filterModal">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-sliders"
                        viewBox="0 0 16 16">
                        <path fill-rule="evenodd"
                            d="M11.5 2a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3M9.05 3a2.5 2.5 0 0 1 4.9 0H16v1h-2.05a2.5 2.5 0 0 1-4.9 0H0V3zM4.5 7a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3M2.05 8a2.5 2.5 0 0 1 4.9 0H16v1H6.95a2.5 2.5 0 0 1-4.9 0H0V8zm9.45 4a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3m-2.45 1a2.5 2.5 0 0 1 4.9 0H16v1h-2.05a2.5 2.5 0 0 1-4.9 0H0v-1z" />
                    </svg>
                    More Filter
                </button>
            </div>
            <!-- Modal -->
            <div class="modal fade" id="filterModal" tabindex="-1" aria-labelledby="filterModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-sm">
                    <div class="modal-content p-3">
                        <div class="modal-header">
                            <h5 class="modal-title" id="filterModalLabel">Filter Topics</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">

                            <!-- your filter form -->
                            <div class="">
                                <div class="filter-card-category-dialog">
                                    <div class="mb-3">
                                        <label for="categorySelect" class="form-label">Categories:</label>
                                        <select class="form-select" id="categorySelect">
                                            <option selected disabled>Loading...</option>
                                        </select>
                                    </div>

                                    <div class="mb-2">
                                        <label class="form-label">Publish Date:</label>
                                    </div>

                                    <div class="mb-3">
                                        <label for="fromDate" class="form-label">From:</label>
                                        <input type="date" class="form-control" id="fromDate">
                                    </div>

                                    <div class="mb-4">
                                        <label for="toDate" class="form-label">To:</label>
                                        <input type="date" class="form-control" id="toDate">
                                    </div>

                                    <div class="d-flex" style="gap:10px">

                                        <button class="btn btn-clear">Clear</button>
                                        <button class="btn btn-search" data-bs-dismiss="modal">
                                            Search
                                        </button>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div class="category-article-container mx-auto mt-4">

                <div class="blog-category-first-section-container row ">

                    <div class="spinner-container text-center " style="">
                        <div class="blog-category-first-section-first-content  mb-4">
                            <div class="d-flex">
                                <div class="blog-category-first-section-first-content-details ">
                                    <!-- <a href="/blog/${slug}"  class="blog-title-link"> -->
                                    <div class="blog-category-first-section-content-title">
                                        <div class="skeleton-line long"></div>
                                    </div>
                                    <!-- </a> -->
                                    <div class="blog-category-first-section-details-date"><i>
                                            <div class="skeleton-line short"></div>
                                        </i></div>
                                    <div class="blog-category-first-section-details-description">
                                        <div class="skeleton-line long"></div>
                                        <div class="skeleton-line long"></div>
                                    </div>
                                </div>
                                <div class="blog-category-first-section-first-content-img  ">
                                    <div class="blog-category-first-img-companies skeleton-line"> </div>
                                </div>
                            </div>
                            <div class="mt-4" style="border-bottom:1px solid #ccc;"></div>
                        </div>
                        <div class="blog-category-first-section-first-content  mb-4">
                            <div class="d-flex">
                                <div class="blog-category-first-section-first-content-details ">
                                    <!-- <a href="/blog/${slug}"  class="blog-title-link"> -->
                                    <div class="blog-category-first-section-content-title">
                                        <div class="skeleton-line long"></div>
                                    </div>
                                    <!-- </a> -->
                                    <div class="blog-category-first-section-details-date"><i>
                                            <div class="skeleton-line short"></div>
                                        </i></div>
                                    <div class="blog-category-first-section-details-description">
                                        <div class="skeleton-line long"></div>
                                        <div class="skeleton-line long"></div>
                                    </div>
                                </div>
                                <div class="blog-category-first-section-first-content-img  ">
                                    <div class="blog-category-first-img-companies skeleton-line"> </div>
                                </div>
                            </div>
                            <div class="mt-4" style="border-bottom:1px solid #ccc;"></div>
                        </div>
                        <div class="blog-category-first-section-first-content  mb-4">
                            <div class="d-flex">
                                <div class="blog-category-first-section-first-content-details ">
                                    <!-- <a href="/blog/${slug}"  class="blog-title-link"> -->
                                    <div class="blog-category-first-section-content-title">
                                        <div class="skeleton-line long"></div>
                                    </div>
                                    <!-- </a> -->
                                    <div class="blog-category-first-section-details-date"><i>
                                            <div class="skeleton-line short"></div>
                                        </i></div>
                                    <div class="blog-category-first-section-details-description">
                                        <div class="skeleton-line long"></div>
                                        <div class="skeleton-line long"></div>
                                    </div>
                                </div>
                                <div class="blog-category-first-section-first-content-img  ">
                                    <div class="blog-category-first-img-companies skeleton-line"> </div>
                                </div>
                            </div>
                            <div class="mt-4" style="border-bottom:1px solid #ccc;"></div>
                        </div>
                        <div class="blog-category-first-section-first-content  mb-4">
                            <div class="d-flex">
                                <div class="blog-category-first-section-first-content-details ">
                                    <!-- <a href="/blog/${slug}"  class="blog-title-link"> -->
                                    <div class="blog-category-first-section-content-title">
                                        <div class="skeleton-line long"></div>
                                    </div>
                                    <!-- </a> -->
                                    <div class="blog-category-first-section-details-date"><i>
                                            <div class="skeleton-line short"></div>
                                        </i></div>
                                    <div class="blog-category-first-section-details-description">
                                        <div class="skeleton-line long"></div>
                                        <div class="skeleton-line long"></div>
                                    </div>
                                </div>
                                <div class="blog-category-first-section-first-content-img  ">
                                    <div class="blog-category-first-img-companies skeleton-line"> </div>
                                </div>
                            </div>
                            <div class="mt-4" style="border-bottom:1px solid #ccc;"></div>
                        </div>
                        <div class="blog-category-first-section-first-content  mb-4">
                            <div class="d-flex">
                                <div class="blog-category-first-section-first-content-details ">
                                    <!-- <a href="/blog/${slug}"  class="blog-title-link"> -->
                                    <div class="blog-category-first-section-content-title">
                                        <div class="skeleton-line long"></div>
                                    </div>
                                    <!-- </a> -->
                                    <div class="blog-category-first-section-details-date"><i>
                                            <div class="skeleton-line short"></div>
                                        </i></div>
                                    <div class="blog-category-first-section-details-description">
                                        <div class="skeleton-line long"></div>
                                        <div class="skeleton-line long"></div>
                                    </div>
                                </div>
                                <div class="blog-category-first-section-first-content-img  ">
                                    <div class="blog-category-first-img-companies skeleton-line"> </div>
                                </div>
                            </div>
                            <div class="mt-4" style="border-bottom:1px solid #ccc;"></div>
                        </div>
                        <div class="blog-category-first-section-first-content  mb-4">
                            <div class="d-flex">
                                <div class="blog-category-first-section-first-content-details ">
                                    <!-- <a href="/blog/${slug}"  class="blog-title-link"> -->
                                    <div class="blog-category-first-section-content-title">
                                        <div class="skeleton-line long"></div>
                                    </div>
                                    <!-- </a> -->
                                    <div class="blog-category-first-section-details-date"><i>
                                            <div class="skeleton-line short"></div>
                                        </i></div>
                                    <div class="blog-category-first-section-details-description">
                                        <div class="skeleton-line long"></div>
                                        <div class="skeleton-line long"></div>
                                    </div>
                                </div>
                                <div class="blog-category-first-section-first-content-img  ">
                                    <div class="blog-category-first-img-companies skeleton-line"> </div>
                                </div>
                            </div>
                            <div class="mt-4" style="border-bottom:1px solid #ccc;"></div>
                        </div>
                    </div>
                    <div class="blog-category-first-section-div">
                    </div>
                    <nav aria-label="..." class="pagination-div">
                        <ul class="pagination mx-auto">
                            <li class="page-item disabled">
                                <a class="page-link prevBtn">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 22 38"
                                        fill="none">
                                        <path
                                            d="M1.23223 17.2322C0.255922 18.2085 0.255922 19.7915 1.23223 20.7678L17.1421 36.6777C18.1184 37.654 19.7014 37.654 20.6777 36.6777C21.654 35.7014 21.654 34.1184 20.6777 33.1421L6.53553 19L20.6777 4.85786C21.654 3.88155 21.654 2.29864 20.6777 1.32233C19.7014 0.34602 18.1184 0.34602 17.1421 1.32233L1.23223 17.2322ZM3 21.5H4V16.5H3V21.5Z"
                                            fill="black" />
                                    </svg>
                                </a>
                            </li>

                            <li class="page-item">
                                <a class="page-link nextBtn">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 22 38"
                                        fill="none">
                                        <path
                                            d="M20.7678 17.2322C21.7441 18.2085 21.7441 19.7915 20.7678 20.7678L4.85786 36.6777C3.88155 37.654 2.29864 37.654 1.32233 36.6777C0.34602 35.7014 0.34602 34.1184 1.32233 33.1421L15.4645 19L1.32233 4.85786C0.34602 3.88155 0.34602 2.29864 1.32233 1.32233C2.29864 0.34602 3.88155 0.34602 4.85786 1.32233L20.7678 17.2322ZM19 21.5H18V16.5H19V21.5Z"
                                            fill="black" />
                                    </svg>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
                <div class=" mt-3 filter-topics-categories-wrap">
                    <div class="filter-card ">
                        <h5 class="filter-title">Filter Topics</h5>

                        <div class="mb-3">
                            <label for="categorySelect" class="form-label">Categories:</label>
                            <select class="form-select" id="categorySelect1">
                                <option selected disabled>Loading...</option>
                                <!-- <option>Category 1</option>
                                            <option>Category 2</option>
                                            <option>Category 3</option> -->
                            </select>
                        </div>

                        <div class="mb-2">
                            <label class="form-label">Publish Date:</label>
                        </div>

                        <div class="mb-3">
                            <label for="fromDate" class="form-label">From:</label>
                            <input type="date" class="form-control" id="fromDate">
                        </div>

                        <div class="mb-4">
                            <label for="toDate" class="form-label">To:</label>
                            <input type="date" class="form-control" id="toDate">
                        </div>
                        <div class="d-flex gap-3">

                            <button class="btn btn-clear">Clear Filter</button>
                            <button class="btn btn-search">
                                <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" fill="currentColor"
                                    class="bi bi-search" viewBox="0 0 16 16">
                                    <path
                                        d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0" />
                                </svg>
                                Search</button>
                        </div>
                    </div>
                    
                </div>
                

            </div>
            
        </section>
    </div>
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

            const perPage = 8;
            let currentPage = 1;
            let totalPages = 1;
            let currentSearch = '';
            let currentCategory = '';
            let fromDate = '';
            let toDate = '';
            const slug3 = window.location.pathname.replace('/blog-category/', '');

            const initialSlug = slug3;
          async function fetchCategories() {
        const url = `https://blog.tradersunited.org/wp-json/wp/v2/categories?per_page=100`;
        try {
            const res = await fetch(url);
            if (!res.ok) throw new Error("Failed to load categories");
            const cats = await res.json();

                    // Loop sa lahat ng selects at i-populate pare-pareho
                    categorySelects.forEach(select => {
                        select.innerHTML = `<option value="">All Categories</option>`;
                        cats.forEach(cat => {
                            select.insertAdjacentHTML('beforeend',
                                `<option value="${cat.id}" data-slug="${cat.slug}">${cat.name}</option>`);
                        });
                    });

                    // Kung may slug sa URL (auto select)
                    if (initialSlug) {
                        const matchedCat = cats.find(cat => cat.slug === initialSlug);
                        if (matchedCat) {
                            currentCategory = matchedCat.id;
                            // I-update lahat ng selects sa parehong value
                            categorySelects.forEach(select => select.value = matchedCat.id);
                            console.log(`Matched category: ${matchedCat.name} (${matchedCat.id})`);
                            fetchPosts(1, '', matchedCat.id);
                        } else {
                            console.warn(`Category slug "${initialSlug}" not found in categories.`);
                            fetchPosts(); // fallback
                        }
                    } else {
                        fetchPosts();
                    }

                    // ✅ Add event listener sa lahat ng selects
                    categorySelects.forEach(select => {
                        select.addEventListener('change', function () {
                            currentCategory = this.value;
                            console.log('Selected category:', currentCategory);
                            fetchPosts(1, '', currentCategory);

                            // Kung may Bootstrap modal, isara ito
                            const modalEl = document.getElementById('filterModal');
                            if (modalEl) {
                                const modal = bootstrap.Modal.getInstance(modalEl);
                                if (modal) modal.hide();
                            }

                            // Sync lahat ng selects sa parehong value
                            categorySelects.forEach(sel => sel.value = currentCategory);
                        });
                    });

                } catch (err) {
                    console.error(err);
                    categorySelects.forEach(select => {
                        select.innerHTML = `<option disabled>Error loading categories</option>`;
                    });
                    fetchPosts(); // fallback
                }
            } else {
                fetchPosts();
            }

            // ✅ Add event listener sa lahat ng selects
            categorySelects.forEach(select => {
                select.addEventListener('change', function () {
                    currentCategory = this.value;
                    console.log('Selected category:', currentCategory);
                    fetchPosts(1, '', currentCategory);

                    // Kung may Bootstrap modal, isara ito
                    const modalEl = document.getElementById('filterModal');
                    if (modalEl) {
                        const modal = bootstrap.Modal.getInstance(modalEl);
                        if (modal) modal.hide();
                    }

                    // Sync lahat ng selects sa parehong value
                    categorySelects.forEach(sel => sel.value = currentCategory);
                });
            });

        } catch (err) {
            console.error(err);
            categorySelects.forEach(select => {
                select.innerHTML = `<option disabled>Error loading categories</option>`;
            });
            fetchPosts(); // fallback
        }
    }

            // ===== Fetch Posts (same as before) =====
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

            // ===== Render Pagination =====
            function renderPagination() {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
                paginationDiv.innerHTML = "";

                const ul = document.createElement("ul");
                ul.className = "pagination justify-content-center";

                // Prev button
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

                // Determine page range
                const maxVisible = 5; // how many numbers to show
                let startPage = Math.max(1, currentPage - 2);
                let endPage = Math.min(totalPages, currentPage + 2);

                if (endPage - startPage + 1 < maxVisible) {
                    if (startPage === 1) {
                        endPage = Math.min(totalPages, startPage + maxVisible - 1);
                    } else if (endPage === totalPages) {
                        startPage = Math.max(1, endPage - maxVisible + 1);
                    }
                }

                // First page + ellipsis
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

                // Middle pages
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

                // Last page + ellipsis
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

                // Next button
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


            // ===== Events =====
            categorySelect?.addEventListener('change', () => {
                currentCategory = categorySelect.value;
                currentPage = 1;
                fetchPosts(currentPage, currentSearch, currentCategory, fromDate, toDate);
            });

            clearBtn?.addEventListener('click', () => {
                categorySelect.value = '';
                fromDateInput.value = '';
                toDateInput.value = '';
                currentCategory = '';
                currentSearch = '';
                fromDate = '';
                toDate = '';
                currentPage = 1;
                fetchPosts();
            });

            searchBtn?.addEventListener('click', () => {
                fromDate = fromDateInput.value;
                toDate = toDateInput.value;
                currentPage = 1;
                fetchPosts(currentPage, currentSearch, currentCategory, fromDate, toDate);
            });

            // ===== Initial load =====
            fetchCategories();

        });
    </script>




@endsection