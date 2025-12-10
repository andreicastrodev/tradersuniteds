@extends('header.subpage')
@section('additional-head-content')
    @include('pages.components.pages.rating_css')
        @include('pages.components.pages.pagination_css')

@endsection
@section('content')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <div class="darker-background"></div>
    <div class="main">
        <section id="rating-landing-section" class="rating-landing-section ">
            <div class="rating-landing-section-container row mx-auto">
                <div class="rating-landing-section-first-div row">
                    <div class="rating-landing-section-first-content d-flex col-12">
                        <div class="my-auto w-100">
                            <h1 class="rating-landing-section-first-content-title my-3 text-center">
                                Discover Brokers Worth Trading With
                            </h1>
                            <div class="rating-landing-section-first-content-description my-3 text-center">
                                Authentic ratings. Verified reviews. Better choices.
                            </div>
                            <div class="dropdown w-100 rating-landing-section-search-div mx-auto">
                                <div class="d-flex align-items-center position-relative"
                                    style="height:56px; width:100%; padding-left:18px; padding-right:6px; border-radius:28px;z-index: 999;">
                                    <img class="my-auto" fetchpriority="high" src="/assets/images/circum_search.webp"
                                        alt="An icon of a magnifying glass represents search engine" width="20" height="20">

                                    <input type="text"
                                        class="form-control border-0 shadow-none flex-grow-1 rating-landing-section-search-input"
                                        id="search-company-value" placeholder="Search a Company.." aria-expanded="false"
                                        autocomplete="off">

                                    <div class="my-auto ms-auto">
                                        <button id="search-button" class="btn btn-primary rating-landing-section-search-btn"
                                            onclick="searchRedirect()">Search</button>
                                    </div>
                                </div>
                                <ul class="dropdown-menu w-100 rating-landing-section-search-div-dropdown"
                                    id="search-results">
                                    <div style="border-top: 1px solid #E6E7E7;">
                                        <div class="dropdown-related-search"></div>
                                        <div id="search-loader" style="display:none; padding:15px; text-align:center;">
                                        <div class="skeleton-item">
                                            <div class="skeleton-box skeleton-img"></div>

                                            <div class="skeleton-text-wrapper">
                                                <div class="skeleton-text line-1"></div>
                                                <div class="skeleton-text line-2"></div>
                                            </div>

                                            <div class="skeleton-box skeleton-rating-box"></div>
                                        </div>

                                        <!-- Skeleton Item 2 -->
                                        <div class="skeleton-item">
                                            <div class="skeleton-box skeleton-img"></div>

                                            <div class="skeleton-text-wrapper">
                                                <div class="skeleton-text line-1" style="width:150px;"></div>
                                                <div class="skeleton-text line-2" style="width:120px;"></div>
                                            </div>

                                            <div class="skeleton-box skeleton-rating-box"></div>
                                        </div>

                                        <!-- Skeleton Item 3 -->
                                        <div class="skeleton-item">
                                            <div class="skeleton-box skeleton-img"></div>

                                            <div class="skeleton-text-wrapper">
                                                <div class="skeleton-text line-1" style="width:170px;"></div>
                                                <div class="skeleton-text line-2" style="width:110px;"></div>
                                            </div>

                                            <div class="skeleton-box skeleton-rating-box"></div>
                                        </div>

                                        </div>


                                        <h5
                                            style="padding: 12px 24px 12px 24px;font-size: 16px;color: rgb(10, 10, 10);opacity: 0.5;">
                                            Trending Search</h5>
                                        <div id="trendingList"></div>
                                        <li class="rating-landing-section-search-btn-div">
                                            <button id="show-all-search-result"
                                                class="btn btn-primary rating-landing-section-search-btn w-100 rating-landing-section-all-search-btn"
                                                onclick="searchRedirect()">Show all results</button>
                                        </li>
                                        <li class="rating-landing-section-search-btn-div">
                                            <button id="add-company-button"
                                                class="btn btn-primary rating-landing-section-add-btn-company w-100 rating-landing-section-all-search-btn"
                                                onclick="AddaCompany()" style="display: none;">Add a Company</button>
                                        </li>
                                    </div>
                                </ul>
                            </div>
                            <div class="rating-landing-section-first-content-sub-description my-3 text-center">
                                Have an experience to share? <a href="">Write a review now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="rating-second-section " id="listofcompany">
            <div class="rating-second-section-container row mx-auto">
                <div class="d-flex ">
                    <div class="filter-sort-wrap d-flex mb-2 ms-auto w-100">

                        <button class="Apply Filter rating-search-category-btn334 d-flex" data-bs-toggle="modal"
                            data-bs-target="#filterModal">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-sliders" viewBox="0 0 16 16">
                                <path fill-rule="evenodd"
                                    d="M11.5 2a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3M9.05 3a2.5 2.5 0 0 1 4.9 0H16v1h-2.05a2.5 2.5 0 0 1-4.9 0H0V3zM4.5 7a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3M2.05 8a2.5 2.5 0 0 1 4.9 0H16v1H6.95a2.5 2.5 0 0 1-4.9 0H0V8zm9.45 4a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3m-2.45 1a2.5 2.5 0 0 1 4.9 0H16v1h-2.05a2.5 2.5 0 0 1-4.9 0H0v-1z" />
                            </svg>
                            <div class="d-flex justify-content-center">Filter</div>
                        </button>

                        <div class="ms-auto   fl3333d">
                            <div class="d-flex " style=" flex-direction:row; gap:4px;">
                            <div class="col-auto">
                                <label for="rating-search-sort" class="col-form-label">Sort By:</label>
                            </div>
                            <div class="col-auto">
                                <div id="customSortSelect" class="form-select position-relative" style="cursor:pointer;">
                                    <span id="selectedSort">TRU Rating</span>
                                </div>
                                <div id="customSortOptions" class="position-absolute bg-white border rounded shadow  mt-1"
                                    style="display:none; z-index:1000; width:100%; max-width:200px;">
                                    <div class="dropdown-item py-2 px-3" data-value="tru_rating">TRU Rating</div>
                                    <div class="dropdown-item py-2 px-3" data-value="cor_sort">Organization Rating</div>
                                    <div class="dropdown-item py-2 px-3" data-value="mcr_sort">Members Rating</div>
                                </div>
                                </div>
                            </div>
                        </div>

                    </div>
                      <div id="trendingPagination" class="mt-3"></div>
                </div>

                <div class="rating-second-section-first-div row">
                    <div class="rating-second-section-third-content-search col-12 my-2 row"></div>
                </div>
              
            </div>
        </section>



        <section class="d-flex featured-broker-section-con" id="featured-broker-ranking">
            <div class="rating-second-company-section-container d-flex"  style="flex-direction:column;">
                <div class=" "
                    style="text-align:left !important;     padding-left: 11px; font-size:24px !important;     font-weight: 600; margin-bottom: 20px; ">
                   Featured Brokers
                </div>
                <div class="job-list d-flex flex-wrap " id="job-list"></div>
            </div>
        </section>

        <section id="rating-third-section" class=" rating-third-section">
            <div class="rating-third-section-container row mx-auto">
                <div class="rating-third-section-first-div row">
                    <div class="rating-third-section-first-content d-flex col-12">
                        <div class="my-auto w-100">
                            <h1 class="rating-third-section-first-content-title text-center">
                                Can't find the company you're looking for?
                            </h1>
                            <div    class="rating-third-section-first-content-description text-center">
                                Add it to TRU Rating Board and write its first review!
                            </div>
                            <div class="d-flex">
                                <a class="mx-auto rating-third-section-first-content-btn" onclick="AddaCompany()">Add a
                                    Company</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


    </div>
    <div class="modal fade" id="AddCompany_modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="11"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title" id="staticBackdropLabel">Add a Company</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <div class="input-form m-3">
                            <div for="company_website" class="modal-Input-title mb-2">Can't find a company? It might not be
                                listed on Rating Board yet. Add it and be the first to write a review.</div>
                            <input type="text" class="modal-Input" id="company_website" name="company_website"
                                placeholder="Enter website URL">
                            <div class="invalid-feedback" id="company_website_error">Enter a valid URL</div>
                        </div>
                        <div class="input-form mt-3 d-flex">
                            <div class="mx-auto rating-third-section-first-content-btn-modal" onclick="submit_company()">
                                Sumbit</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="filterModal" tabindex="-1" aria-labelledby="filterModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="filterModalLabel" class="modal-title">Filters</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="d-flex flex-column gap-4">
                        <div>
                            <label class="form-label fw-semibold small">Claimed</label>
                            <select class="form-select" id="claimedFilter">
                                <option selected value="">-- Select --</option>
                                <option value="true">Claimed</option>
                                <option value="false">Unclaimed</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label fw-semibold small">Regulatory Body</label>
                            <select class="form-select" id="regulatoryBodyFilter"></select>
                            <div id="regulatoryChips" class="mt-2 d-flex flex-wrap gap-2"></div>
                        </div>
                        <div>
                            <label class="form-label fw-semibold small">Country Registered</label>
                            <select class="form-select" id="countryFilter"></select>
                            <div id="countryChips" class="mt-2 d-flex flex-wrap gap-2"></div>
                        </div>
                        <div>
                        <label class="form-label fw-semibold small">Sort By</label>
                        <select class="form-select" id="sortFilter">
                            <option value="">-- Select --</option>
                            <option value="tru_rating">TRU Rating</option>
                            <option value="cor_sort">Organization Rating</option>
                            <option value="mcr_sort">Members Rating</option>
                        </select>
                        </div>

                    </div>
                </div>
                <div class="modal-footer d-flex flex-column align-items-start">
                    <div id="filterSummary" class="mb-2 text-muted small">No filters selected</div>
                    <div class="w-100 d-flex justify-content-between">
                        <button class="btn btn-sm btn-outline-secondary" id="clearAllBtn" type="button">Clear All</button>
                        <button class="btn btn-primary btn-sm" id="applyFilterBtn" type="button">Apply Filter</button>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <style scoped>

    </style>
    @include('components.rating-board.script.sort_by_url_companies')
    @include('components.rating-board.script.rating_color')
    @include('components.rating-board.script.search')
    @include('components.rating-board.script.fetch_companies_for_more_result')
    @include('components.rating-board.script.fetch_companies_top_rank')
    @include('components.rating-board.script.add_company')
    @include('components.rating-board.script.filtler_companies')

@endsection