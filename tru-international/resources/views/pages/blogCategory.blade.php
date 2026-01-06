@extends('header.subpage')

@section('content')
    @include('pages.components.pages.category-page-second-section_css')
    @include('pages.components.pages.index-blog_css')
    @include('pages.components.pages.pagination_css')
    
    <div class="main">
        <section id="blog-category-first-section" class="blog-category-first-section">
             <div class="" style="padding-left:1rem;">
                 <h1>
                  <?php
      
    
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $parts = explode('/', trim($path, '/'));
        $categorySlug = end($parts);
        $categoryName = ucwords(str_replace('-', ' ', $categorySlug));
        echo $categoryName;
        ?>
        </h1>
            </div>    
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
            <div class="modal fade" id="filterModal" tabindex="-1" aria-labelledby="filterModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-sm">
                    <div class="modal-content p-3">
                        <div class="modal-header">
                            <h5 class="modal-title" id="filterModalLabel">Filter Topics</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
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
                                        <input type="date" class="form-control" style="font-size:14px !important;"
                                            id="fromDate">
                                    </div>
                                    <div class="mb-4">
                                        <label for="toDate" class="form-label">To:</label>
                                        <input type="date" class="form-control" style="font-size:14px !important;"
                                            id="toDate">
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
            <div class="category-article-container mx-auto">
                <div class="blog-category-first-section-container row ">
                    <div class="spinner-container text-center " style="">
                        <div class="blog-category-first-section-first-content  mb-4">
                            <div class="d-flex">
                                <div class="blog-category-first-section-first-content-details ">

                                    <div class="blog-category-first-section-content-title">
                                        <div class="skeleton-line long"></div>
                                    </div>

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

                                    <div class="blog-category-first-section-content-title">
                                        <div class="skeleton-line long"></div>
                                    </div>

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

                                    <div class="blog-category-first-section-content-title">
                                        <div class="skeleton-line long"></div>
                                    </div>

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

                                    <div class="blog-category-first-section-content-title">
                                        <div class="skeleton-line long"></div>
                                    </div>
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
                                    <div class="blog-category-first-section-content-title">
                                        <div class="skeleton-line long"></div>
                                    </div>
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
                                    <div class="blog-category-first-section-content-title">
                                        <div class="skeleton-line long"></div>
                                    </div>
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
                            <label for="categorySelect" class="form-label"
                                style="font-size:14px !important;">Categories:</label>
                            <select class="form-select" id="categorySelect1">
                                <option selected disabled>Loading...</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label" style="font-size:14px !important;">Publish Date:</label>
                        </div>
                        <div class="mb-3">
                            <label for="fromDate" class="form-label" style="font-size:14px !important;">From:</label>
                            <input type="date" class="form-control" style="font-size:14px !important;" id="fromDate2">
                        </div>
                        <div class="mb-4">
                            <label for="toDate" class="form-label" style="font-size:14px !important;">To:</label>
                            <input type="date" class="form-control" style="font-size:14px !important;" id="toDate2">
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
   
     @include('components.blog.script.blog-category-fetch')
@endsection