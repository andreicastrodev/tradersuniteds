@extends('header.subpage')

@section('content')


    <link rel="stylesheet" href="{{ asset('assets/css/RPP/index-blog.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/blog/category-page-second-section.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/blog/pagination.css') }}">


    <div class="main">

        <section id="blog-category-first-section" class="blog-category-first-section">
            <!-- <div class="blog-category-first-section-title text-center" style="padding-top: 8rem;">TRU Insights</div> -->
                <div class="text-center mb-5" style="padding-top: 8rem; ">
                        <span class="blog-category-first-section-title text-center " >TRU Insights</span>
                        <p class=" text-muted m44aa" style="font-size:18px;">Your source for what is happening in the market.</p>
                    </div>
            <div class="category-article-container mx-auto mt-4"
                style=" justify-content: center;display:flex;      flex-direction: row-reverse;">

                <div class="blog-category-first-section-container row ">
                 
                    <div class="spinner-container text-center my-5" style="display: none;">
                    <div style="display:flex; width:100%; gap:20px;"> 
                        <div style="width:100%"> 
                                <div>
                                    <div class="skeleton-title"></div>
                                </div>
                                <div>
                                    <div class="skeleton-line long"></div>
                                    <div class="skeleton-line"></div>
                                    <div class="skeleton-line"></div>
                            <div class="skeleton-line short"></div>
                            <div class="skeleton-line long"></div>
                        </div> 
                        </div>
                        <div style="width:100%"> 
                            <div>
                                <div class="skeleton-title"></div>
                            </div>
                            <div>
                                <div class="skeleton-line long"></div>
                                <div class="skeleton-line"></div>
                                <div class="skeleton-line"></div>
                                <div class="skeleton-line short"></div>
                                <div class="skeleton-line long"></div>
                            </div> 
                        </div>
                        
                    </div>
                    </div>
              <div class="blog-category-first-section-div"></div>
                    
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
                            <!-- <li class="page-item"><a class="page-link">1</a></li>
                            <li class="page-item active" aria-current="page">
                                <a class="page-link">2</a>
                            </li>
                            <li class="page-item"><a class="page-link">3</a></li>


                            <li class="page-item"><a class="page-link">...</a></li>

                            <li class="page-item"><a class="page-link">10</a></li>
                            <li class="page-item"><a class="page-link">11</a></li>
                            <li class="page-item"><a class="page-link">12</a></li> -->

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
                <div class=" mt-3">
                    <div class="filter-card ">
                        <h5 class="filter-title">Filter Topics</h5>

                        <div class="mb-3">
                            <label for="categorySelect" class="form-label">Categories:</label>
                            <select class="form-select" id="categorySelect">
                                <option selected disabled>Select a category</option>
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
                        <div style="display:flex; gap:10px">
                        <button class="btn btn-search">
                        <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
  <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"/>
</svg>    
                        Search</button>
                        <button class="btn btn-clear">Clear Filter</button>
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
    const categorySelect = document.getElementById('categorySelect');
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

            categorySelect.innerHTML = `<option value="">All Categories</option>`;
            cats.forEach(cat => {
                categorySelect.insertAdjacentHTML('beforeend', 
                    `<option value="${cat.id}" data-slug="${cat.slug}">${cat.name}</option>`);
            });
            // ✅ Check if URL slug exists in categories
            if (initialSlug) {
                const matchedCat = cats.find(cat => cat.slug === initialSlug);
                if (matchedCat) {
                    currentCategory = matchedCat.id;
                    categorySelect.value = matchedCat.id;
                    console.log(`Matched category: ${matchedCat.name} (${matchedCat.id})`);
                    fetchPosts(1, '', matchedCat.id);
                } else {
                    console.warn(`Category slug "${initialSlug}" not found in categories.`);
                    fetchPosts(); // fallback
                }
            } else {
                fetchPosts();
            }

        } catch (err) {
            console.error(err);
            categorySelect.innerHTML = `<option disabled>Error loading categories</option>`;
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
            spinner.style.display = 'block';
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
                const title = post.title.rendered;
                const link = post.link;
                const slug = post.slug;

                const html = `
                    <div class="blog-category-first-section-first-content row mb-4">
                        <div class="d-flex">
                            <div class="blog-category-first-section-first-content-details col-12 col-lg-8 order-2 order-lg-1">
                               <a href="/blog/${slug}"  class="blog-title-link">
                                    <div class="blog-category-first-section-content-title">${title}</div>
                                </a>
                                <div class="blog-category-first-section-details-date"><i>${dateStr} by ${author}</i></div>
                                <div class="blog-category-first-section-details-description">${excerpt}</div>
                            </div>
                            <div class="blog-category-first-section-first-content-img col-12 col-lg-4 order-1 order-lg-2">
                                <img src="${img}" alt="${title}" style="width:100%;height:120px;object-fit:cover;object-position:center;">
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



    <style scoped>
        .blog-title-link {
            text-decoration: none;
            /* alisin default underline */
            color: inherit;
            /* gamitin ang default text color */
        }

        .blog-title-link:hover .blog-third-section-details-title {
            text-decoration: underline;
            /* underline pag hover */
            color: #0C81C1;
            /* blue ang text pag hover */
        }
    </style>

@endsection