 
<?php $__env->startSection('additional-head-content'); ?>
    <?php echo $__env->make('pages.components.pages.rating_css', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <!-- <script>
         document.addEventListener('DOMContentLoaded', function () {
            
            const urlParams = new URLSearchParams(window.location.search);
            const searchQuery = urlParams.get('query');

            // ✅ Robust redirect logic
            const currentPath = window.location.pathname;
            if (currentPath.startsWith('/rating/search') && !searchQuery) {
                window.location.href = '/rating';
                return; // stop further script execution
            }
        });
    </script> -->
    
<?php $__env->stopSection(); ?> 
<?php $__env->startSection('content'); ?> 
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <script src="https://cdn.jsdelivr.net/npm/fuse.js@6.6.2"></script>

    <!-- <div class="main">
        <section id="rating-landing-section" class="rating-landing-section">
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
                            <div class="d-flex rating-landing-section-search-div mx-auto">
                                <img class="my-auto" fetchpriority="high" src="/assets/images/circum_search.webp" alt="An icon of a magnifying glass represents search engine" width="20" height="20">
                                <input type="text" class="rating-landing-section-search-input my-auto" id="search-company" placeholder="Search a Company..">
                                <div class="my-auto ms-auto">
                                    <button id="search-button" class="rating-landing-section-search-btn">Search</button>
                                </div>
                            </div>
                            <div class="rating-landing-section-first-content-sub-description my-3 text-center">
                                Have an experience to share? <a href="">Write a review now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div> -->
    <!-- <section class="rating-second-section" id="listofcompany" style="padding-top: 120px">

        <div class="rating-second-section-container row mx-auto">
            <div class="d-flex gap-3">
                <div class="d-flex">
                    <select class="form-select rating-search-category my-auto" aria-label="Default select example" >
                        <option selected>Claimed</option>
                        <option value="1">Unclaim</option>
                    </select>
                </div>

                <div class="d-flex">
                    <select class="form-select rating-search-category my-auto" aria-label="Default select example">
                        <option selected>Country Registered</option>
                        <option value="1">One</option>
                        <option value="2">Two</option>
                        <option value="3">Three</option>
                    </select>
                </div>

                <div class="d-flex ms-auto">
                    <button class="rating-search-category-btn">Apply Filter</button>
                </div>
            </div>

            <div class="d-flex gap-3">
                <div class="d-flex mb-2 ms-auto">
                    <div class="ms-auto row g-3 align-items-center">
                        <div class="col-auto">
                            <label for="rating-search-sort" class="col-form-label">Sort By:</label>
                        </div>
                        <div class="col-auto">
                            <select id="rating-search-sort" class="form-select rating-search-sort" aria-label="Default select example">
                                <option selected>TRU Rating</option>
                                <option>Organization Rating</option>
                                <option>Members Rating</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex rating-landing-section-search-div mx-auto">
                <img class="my-auto" fetchpriority="high" src="/assets/images/circum_search.webp" alt="An icon of a magnifying glass represents search engine" width="20" height="20">
                <input type="text" class="rating-landing-section-search-input my-auto" id="search-company" placeholder="Search a Company..">
                <div class="my-auto ms-auto">
                    <button id="search-button" class="rating-landing-section-search-btn">Search</button>
                </div>
            </div>
            <div class="rating-second-section-first-div row">
                <div class="rating-second-section-third-content col-12 my-2 row">
                    <div class="rating-second-section-third-content-item w-100 row col-12 my-3">
                        <div class="col-6 rating-second-section-third-content-item-header d-flex">
                             <div class="rating-second-section-third-content-item-header-img my-auto d-flex" style="border-radius: 8px;border: 2px solid var(--subtle-light, #AFB1B6);padding:12px;width: 150px;height:150px;">
                                <img class="w-100 m-auto" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSA7J4KeM722FdzqClA8UlZTeE7MZCp1MfDkA&s" alt="">
                                
                            </div>
                            <div class="rating-second-section-third-content-item-header-details my-auto">
                                <div class="rating-second-section-third-content-item-Name">AvaTrade</div>
                                <div class="rating-second-section-third-content-item-Rating">TRU Rating: 
                                    <span style="color: #06E173;">9.92</span>
                                </div>
                                <div class="rating-second-section-third-content-item-member-rating">Members Rating: 
                                    <span style="font-size:16.5px;border-radius: 8px;color: #06E173;border: 1px solid#06E173;padding: 3px 10px;">9.82</span>
                                </div>
                                <div class="rating-second-section-third-content-item-organization-Rating">Organization Rating: 
                                    <span style="font-size:16.5px;border-radius: 8px;color: #06E173;border: 1px solid #06E173;padding: 3px 10px;">9.90</span>
                                </div>
                                <div class="d-flex gap-2 mt-auto">
                                    <button class="rating-second-section-third-content-item-leave-review-btn">Leave Review</button>
                                    <button class="rating-second-section-third-content-item-read-review-btn">Read Review</button>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 rating-second-section-third-content-item-description">
                            <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="pills-overview-tab" data-bs-toggle="pill" data-bs-target="#pills-overview-10" type="button" role="tab" aria-controls="pills-overview-10" aria-selected="true">Overview</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="pills-legal-compliance-tab" data-bs-toggle="pill" data-bs-target="#pills-legal-compliance-10" type="button" role="tab" aria-controls="pills-legal-compliance-10" aria-selected="false">Legal & Compliance</button>
                                </li>
                            </ul>
                            <div class="tab-content" id="pills-tabContent">
                                <div class="tab-pane fade show active" id="pills-overview-10" role="tabpanel" aria-labelledby="pills-overview-tab" tabindex="0"><div class="overview-content">
                                    AvaTrade is a globally regulated online CFD broker, dedicated to providing traders worldwide with a safe trading environment. As an AvaTrade customer you can enjoy state-of-the-art trading platforms and a mobile app, a variety of 1250+ forex, stocks, cryptocurrencies, commodities & indices, free market education fit for all levels, high leverage of up to 400:1, tight spreads and the peace of mind when trading with a multiple award-winning broker that has 9 regulations across 6 continents.
                                </div></div>
                                <div class="tab-pane fade" id="pills-legal-compliance-10" role="tabpanel" aria-labelledby="pills-legal-compliance-tab" tabindex="0"><div class="overview-content">
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus ut nisl fringilla, at vehicula libero finibus. Phasellus congue, tortor in bibendum accumsan,
                                </div></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->

    <section class="rating-second-section" id="companySection" style="padding-top: 120px">
        <div class="rating-second-section-container mx-auto">
            <div class="rating-second-section-first-div row">
                <div class="rating-second-section-content-title gap-2 d-flex" id="search-company-result-text">
                    <div class="my-auto">Search Result:</div>
                    <div class="d-flex">
                        <a data-bs-toggle="collapse" href="#collapseExample" role="button" aria-expanded="false" aria-controls="collapseExample" class="collapseSearchButton btn gap-2" style="border-radius: 8px;border: 2px solid #E6E7E7;padding: 2px 12px;display:flex;">
                            <span class="d-flex">Test</span>
                            <div class="my-auto d-flex">
                                <svg style="cursor: pointer;" class="d-flex" width="16" height="16" fill="#414141" height="200px" width="200px" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 27.965 27.965" xml:space="preserve"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g> <g id="c142_x"> <path d="M13.98,0C6.259,0,0,6.261,0,13.983c0,7.721,6.259,13.982,13.98,13.982c7.725,0,13.985-6.262,13.985-13.982 C27.965,6.261,21.705,0,13.98,0z M19.992,17.769l-2.227,2.224c0,0-3.523-3.78-3.786-3.78c-0.259,0-3.783,3.78-3.783,3.78 l-2.228-2.224c0,0,3.784-3.472,3.784-3.781c0-0.314-3.784-3.787-3.784-3.787l2.228-2.229c0,0,3.553,3.782,3.783,3.782 c0.232,0,3.786-3.782,3.786-3.782l2.227,2.229c0,0-3.785,3.523-3.785,3.787C16.207,14.239,19.992,17.769,19.992,17.769z"></path> </g> <g id="Capa_1_104_"> </g> </g> </g></svg>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="collapse" id="collapseExample">
                    <div class="card card-body">
                        <div class="d-flex rating-landing-section-search-div mx-auto" style="margin: 0px !important; border: 2px solid var(--subtle-2, #AFB1B6);">
                            <img class="my-auto" fetchpriority="high" src="/assets/images/circum_search.webp" alt="An icon of a magnifying glass represents search engine" width="20" height="20">
                            <input type="text" class="rating-landing-section-search-input my-auto" id="search-company" placeholder="Search a Company..">
                            <div class="my-auto ms-auto">
                                <button id="search-button" class="rating-landing-section-search-btn">Search</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="rating-second-section-third-content-search col-12 my-2 row" id="searchResults">
                    <div style="padding:24px;"><div class="text-center">Loading...</div></div>
                </div>
            </div>

            <div class="rating-second-section-second-div">
                <div class="rating-second-section-second-div-content row">
                    <div class="rating-second-section-content-title" id="company">Similar Companies</div>
                    <div class="rating-second-section-second-div-content-company-list col-8" id="similarCompanies">
                        <div class="rating-second-section-second-div-content-company d-flex mb-3">
                            <div class="rating-second-section-second-div-content-company-img-div" style="background: #EFEFF0;">
                                <img class="placeholder" height="75" width="75" >
                            </div>
                            <div class="rating-second-section-second-div-content-company-details my-auto ms-3 w-100">
                                <p class="card-text placeholder-glow w-100">
                                    <span class="placeholder col-12"></span>
                                    <span class="placeholder col-9"></span>
                                    <span class="placeholder col-6"></span>
                                </p>
                            </div>
                        </div>

                        <div class="rating-second-section-second-div-content-company d-flex mb-3">
                            <div class="rating-second-section-second-div-content-company-img-div" style="background: #EFEFF0;">
                                <img class="placeholder" height="75" width="75" >
                            </div>
                            <div class="rating-second-section-second-div-content-company-details my-auto ms-3 w-100">
                                <p class="card-text placeholder-glow w-100">
                                    <span class="placeholder col-12"></span>
                                    <span class="placeholder col-9"></span>
                                    <span class="placeholder col-6"></span>
                                </p>
                            </div>
                        </div>

                        <div class="rating-second-section-second-div-content-company d-flex mb-3">
                            <div class="rating-second-section-second-div-content-company-img-div" style="background: #EFEFF0;">
                                <img class="placeholder" height="75" width="75" >
                            </div>
                            <div class="rating-second-section-second-div-content-company-details my-auto ms-3 w-100">
                                <p class="card-text placeholder-glow w-100">
                                    <span class="placeholder col-12"></span>
                                    <span class="placeholder col-9"></span>
                                    <span class="placeholder col-6"></span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-4">
                        <div class="rating-second-section-second-div-content-company-filter-section">
                            <div class="d-flex mb-2">
                                <div class="ms-auto row g-3 align-items-center">
                                    <div class="col-auto">
                                        <label for="rating-search-sort" class="col-form-label">Sort By:</label>
                                    </div>
                                    <div class="col-auto">
                                        <select id="rating-search-sort" class="form-select rating-search-sort" aria-label="Default select example">
                                            <option selected>Rating</option>
                                            <option value="1">A-Z</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="rating-second-section-second-div-content-company-filter-div d-flex">
                                <div class="rating-second-section-second-div-content-company-filter-title">
                                    Filter:
                                </div>
                                <div class="d-flex">
                                    <select class="form-select rating-search-category" aria-label="Default select example">
                                        <option selected>TRU Rating</option>
                                        <option value="1">One</option>
                                        <option value="2">Two</option>
                                        <option value="3">Three</option>
                                    </select>
                                </div>
                                <div class="d-flex">
                                    <select class="form-select rating-search-category" aria-label="Default select example">
                                        <option selected>Country Registered</option>
                                        <option value="1">One</option>
                                        <option value="2">Two</option>
                                        <option value="3">Three</option>
                                    </select>
                                </div>
                                <div class="d-flex ms-auto">
                                    <button class="rating-search-category-btn">Apply Filter</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 d-flex mt-3">
                        <div id="similarCompanyRange" class="my-auto text-muted small"></div>
                        <nav class="ms-auto" id="similarPagination"></nav>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="rating-third-section" class="rating-third-section">
        <div class="rating-third-section-container row mx-auto">
            <div class="rating-third-section-first-div row">
                <div class="rating-third-section-first-content d-flex col-12">
                    <div class="my-auto w-100">
                        <h1 class="rating-third-section-first-content-title text-center">
                            Can't find the company you're looking for?
                        </h1>
                        <div class="rating-third-section-first-content-description text-center">
                            Add it to TRU Rating Board and write its first review!    
                        </div>
                        <div class="d-flex">
                            <a class="mx-auto rating-third-section-first-content-btn" onclick="AddaCompany()">Add a Company</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="modal fade" id="AddCompany_modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title" id="staticBackdropLabel">Add a Company</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <div class="input-form m-3">
                            <!-- <label for="company_website" class="modal-Input-title mb-2">Can't find a company?
                            It might not be listed on Rating Board yet. Add it and be the first to write a review.</label> -->
                            <input type="text" class="modal-Input" id="company_website" name="company_website" placeholder="Enter website URL">
                            <div class="invalid-feedback" id="company_website_error">
                                Enter a valid URL
                            </div>
                        </div>

                        <div class="input-form mt-3 d-flex">
                            <div class="mx-auto rating-third-section-first-content-btn-modal" onclick="submit_company()">Sumbit</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <script>

        document.addEventListener('DOMContentLoaded', function () {
            const container = document.getElementById('similarCompanies');
            const rangeDisplay = document.getElementById('similarCompanyRange');
            const pagination = document.getElementById('similarPagination');

            const urlParams = new URLSearchParams(window.location.search);
            const searchQuery = urlParams.get('query');
            const spanElement = document.querySelector('.collapseSearchButton span');
            if (spanElement && searchQuery) {
                spanElement.textContent = searchQuery;
            }

            if (!searchQuery || searchQuery.trim() === '') {
                window.location.href = '/rating';
                return;
            }

            const searchResultsContainer = document.getElementById('searchResults');
            const ITEMS_PER_PAGE = 10;
            let currentPage = 1;
            let companies = [];

            function renderSearchResults(results, page = 1) {
                searchResultsContainer.innerHTML = '';

                if (!results.length) {
                    searchResultsContainer.innerHTML = `<div style="padding:24px;"><div class="text-center">No results found for <span>“${searchQuery}”</span></div></div>`;

                    document.getElementById('company').textContent = 'Suggested Companies';
                    return;
                }

                const start = (page - 1) * ITEMS_PER_PAGE;
                const end = start + ITEMS_PER_PAGE;
                const paginated = results.slice(start, end);

                paginated.forEach(result => {
                    const div = document.createElement('div');
                    div.className = 'rating-second-section-third-content-search-item w-100 row col-12 my-3';
                    div.innerHTML = `
                        <div class="col-6 rating-second-section-third-content-search-item-header d-flex">
                            <div class="rating-second-section-third-content-search-item-header-img my-auto d-flex" style="border-radius: 8px;border: 2px solid var(--subtle-light, #AFB1B6);padding:12px;width: 125px;height:125px;">
                                ${result.company_img ? `<img src="${result.company_img}" class="w-100 my-auto" alt="${result.company_name} logo">` : `
                                <svg width="150" class="w-100 my-auto" fill="#000000" viewBox="-12 -12 48.00 48.00" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M22,7H13V2a1,1,0,0,0-1-1H2A1,1,0,0,0,1,2V22a1,1,0,0,0,1,1H22a1,1,0,0,0,1-1V8A1,1,0,0,0,22,7ZM11,13H3V11h8Zm0-5V9H3V7h8ZM3,15h8v2H3ZM11,3V5H3V3ZM3,19h8v2H3Zm18,2H13V9h8Zm-5-5H14V14h2Zm0,4H14V18h2Zm4-4H18V14h2Zm-4-4H14V10h2Zm4,0H18V10h2Zm0,8H18V18h2Z"></path>
                                </svg>`}
                            </div>
                            <div class="rating-second-section-third-content-search-item-header-details my-auto">
                                <div class="rating-second-section-third-content-search-item-Name">${result.company_name}</div>
                                <div class="rating-second-section-third-content-item-Rating">TRU Rating: 
                                    <span style="color: #06E173;">${result.company_tru_rating || 'N/A'}</span>
                                </div>
                                <div class="rating-second-section-third-content-item-Ratings d-flex gap-2">
                                    <div class="rating-second-section-third-content-item-member-rating"> COR: 
                                        <span style="font-size:14px;border-radius: 8px;color: #06E173;border: 1px solid #06E173;padding: 3px 10px;">${result.company_mcr_rating || 'N/A'}</span>
                                    </div>
                                    <div class="rating-second-section-third-content-item-organization-Rating">  MCR: 
                                        <span style="font-size:14px;border-radius: 8px;color: #06E173;border: 1px solid #06E173;padding: 3px 10px;">${result.company_cor_rating || 'N/A'}</span>
                                    </div>
                                </div>
                                <a href="/rating/c/${result.company_directory}/review" class="rating-second-section-third-content-item-leave-review-btn">Leave Review</a>
                                <a href="/rating/c/${result.company_directory}" class="rating-second-section-third-content-item-read-review-btn">Read Review</a>
                            </div>
                        </div>
                        <div class="col-6 rating-second-section-third-content-search-item-description">
                            <ul class="nav nav-pills mb-3" id="pills-tab-${result.id}" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="pills-overview-tab-${result.id}" data-bs-toggle="pill" data-bs-target="#pills-overview-${result.id}" type="button" role="tab" aria-controls="pills-overview-${result.id}" aria-selected="true">Overview</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="pills-legal-compliance-tab-${result.id}" data-bs-toggle="pill" data-bs-target="#pills-legal-compliance-${result.id}" type="button" role="tab" aria-controls="pills-legal-compliance-${result.id}" aria-selected="false">Legal & Compliance</button>
                                </li>
                            </ul>
                            <div class="tab-content" id="pills-tabContent-${result.id}">
                                <div class="tab-pane fade show active" id="pills-overview-${result.id}" role="tabpanel" aria-labelledby="pills-overview-tab-${result.id}" tabindex="0">
                                    <div class="overview-content">${result.company_overview || 'blank...'}</div>
                                </div>
                                <div class="tab-pane fade" id="pills-legal-compliance-${result.id}" role="tabpanel" aria-labelledby="pills-legal-compliance-tab-${result.id}" tabindex="0">...</div>
                            </div>
                        </div>`;
                    searchResultsContainer.appendChild(div);
                });

                renderPagination(results, page);
            }

            function renderPagination(data, page) {
                const pagination = document.getElementById('similarPagination');
                if (!pagination) return;

                pagination.innerHTML = '';

                const totalItems = data.length;
                const totalPages = Math.ceil(totalItems / ITEMS_PER_PAGE);

                const start = (page - 1) * ITEMS_PER_PAGE + 1;
                const end = Math.min(page * ITEMS_PER_PAGE, totalItems);
                rangeDisplay.textContent = `Search Results (${start} - ${end})`;

                let ul = document.createElement('ul');
                ul.className = 'pagination';

                const prev = document.createElement('li');
                prev.className = `page-item ${page === 1 ? 'disabled' : ''}`;
                prev.innerHTML = `<a class="page-link">Previous</a>`;
                prev.onclick = () => {
                    if (page > 1) {
                        currentPage--;
                        renderSearchResults(data, currentPage);
                    }
                };
                ul.appendChild(prev);

                for (let i = 1; i <= totalPages; i++) {
                    const li = document.createElement('li');
                    li.className = `page-item ${i === page ? 'active' : ''}`;
                    li.innerHTML = `<a class="page-link">${i}</a>`;
                    li.onclick = () => {
                        currentPage = i;
                        renderSearchResults(data, currentPage);
                        scrollToCompanySection();
                    };
                    ul.appendChild(li);
                }

                const next = document.createElement('li');
                next.className = `page-item ${page === totalPages ? 'disabled' : ''}`;
                next.innerHTML = `<a class="page-link">Next</a>`;
                next.onclick = () => {
                    if (page < totalPages) {
                        currentPage++;
                        renderSearchResults(data, currentPage);
                    }
                };
                ul.appendChild(next);

                pagination.appendChild(ul);
            }

            function renderSimilarCompanies(allCompanies, displayedCompanies) {
                container.innerHTML = '';

                const similar = allCompanies
                    .filter(c => !displayedCompanies.some(dc => dc.id === c.id))
                    .sort((a, b) => parseFloat(b.company_tru_rating || 0) - parseFloat(a.company_tru_rating || 0)); // sort by TRU rating descending

                if (!similar.length) {
                    container.innerHTML = '<div>No similar companies available.</div>';
                    rangeDisplay.textContent = '';
                    pagination.innerHTML = '';
                    return;
                }

                const ITEMS_PER_PAGE = 10;
                const totalItems = similar.length;
                const totalPages = Math.ceil(totalItems / ITEMS_PER_PAGE);
                let currentPage = 1;

                function renderPage(page) {
                    container.innerHTML = '';
                    const start = (page - 1) * ITEMS_PER_PAGE;
                    const end = Math.min(start + ITEMS_PER_PAGE, totalItems);
                    const paginated = similar.slice(start, end);

                    rangeDisplay.textContent = `Similar Companies (${start + 1} - ${end})`;

                    paginated.forEach(company => {
                            const a = document.createElement('a');
                            a.className = 'rating-second-section-second-div-content-company d-flex mb-3';
                            a.href = `/rating/c/${company.company_directory}`; // set your desired redirect URL
                            a.style.textDecoration = 'none'; // optional: remove underline

                            const imgDiv = document.createElement('div');
                            imgDiv.className = 'rating-second-section-second-div-content-company-img-div d-flex';

                            if (company.company_img) {
                                imgDiv.innerHTML = `<img width="75" class="m-auto" src="${company.company_img}" alt="">`;
                            } else {
                                imgDiv.style.background = '#EFEFF0';
                                imgDiv.innerHTML = `<svg class="my-auto" width="75" height="75" fill="#000000" viewBox="-12 -12 48.00 48.00" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M22,7H13V2a1,1,0,0,0-1-1H2A1,1,0,0,0,1,2V22a1,1,0,0,0,1,1H22a1,1,0,0,0,1-1V8A1,1,0,0,0,22,7ZM11,13H3V11h8Zm0-5V9H3V7h8ZM3,15h8v2H3ZM11,3V5H3V3ZM3,19h8v2H3Zm18,2H13V9h8Zm-5-5H14V14h2Zm0,4H14V18h2Zm4-4H18V14h2Zm-4-4H14V10h2Zm4,0H18V10h2Zm0,8H18V18h2Z"></path>
                                    </svg>`;
                            }

                            const detailsDiv = document.createElement('div');
                            detailsDiv.className = 'rating-second-section-second-div-content-company-details my-auto ms-3';
                            detailsDiv.innerHTML = `
                                <div class="rating-second-section-third-content-item-Name">${company.company_name}</div>
                                <div class="rating-second-section-third-content-item-website">${company.company_website}</div>
                                ${company.company_location ? `<div class="rating-second-section-third-content-item-location">${company.company_location}</div>` : ''}`;

                            a.appendChild(imgDiv);
                            a.appendChild(detailsDiv);
                            container.appendChild(a);
                        });

                    renderSimilarPagination(totalPages, page);
                }

                function renderSimilarPagination(totalPages, page) {
                    pagination.innerHTML = '';

                    let ul = document.createElement('ul');
                    ul.className = 'pagination';

                    const prev = document.createElement('li');
                    prev.className = `page-item ${page === 1 ? 'disabled' : ''}`;
                    prev.innerHTML = `<a class="page-link">Previous</a>`;
                    prev.onclick = () => {
                        scrollToCompanySection();
                        if (page > 1) {
                            currentPage--;
                            renderPage(currentPage);
                            
                        }
                    };
                    ul.appendChild(prev);

                    for (let i = 1; i <= totalPages; i++) {
                        const li = document.createElement('li');
                        li.className = `page-item ${i === page ? 'active' : ''}`;
                        li.innerHTML = `<a class="page-link">${i}</a>`;
                        li.onclick = () => {
                            scrollToCompanySection();
                            currentPage = i;
                            renderPage(currentPage);
                            
                        };
                        ul.appendChild(li);
                    }

                    const next = document.createElement('li');
                    next.className = `page-item ${page === totalPages ? 'disabled' : ''}`;
                    next.innerHTML = `<a class="page-link">Next</a>`;
                    next.onclick = () => {
                        scrollToCompanySection();
                        if (page < totalPages) {
                            currentPage++;
                            renderPage(currentPage);
                            
                        }
                        
                    };
                    ul.appendChild(next);

                    pagination.appendChild(ul);
                }

                renderPage(currentPage);
            }

            document.getElementById('search-button').addEventListener('click', function () {
                const query = document.getElementById('search-company').value.trim();
                if (query !== '') {
                    const encodedQuery = encodeURIComponent(query);
                    window.location.href = `/rating/search/?query=${encodedQuery}`;
                } else {
                    window.location.href = `/rating`;
                }
            });

            fetch('/get-all-company')
            .then(res => res.json())
            .then(data => {
                companies = data.data;

                if (searchQuery) {
                    const results = companies.filter(company =>
                        (company.company_name && company.company_name.toLowerCase().includes(searchQuery.toLowerCase())) ||
                        (company.company_website && company.company_website.toLowerCase().includes(searchQuery.toLowerCase()))
                    );

                    renderSearchResults(results, currentPage);
                    renderSimilarCompanies(companies, results);
                } else {
                    companies.sort((a, b) => parseFloat(b.company_tru_rating) - parseFloat(a.company_tru_rating));
                    renderSearchResults(companies, currentPage);
                }
            })
            .catch(err => {
                console.error('Error fetching companies:', err);
            });
        });

        function scrollToCompanySection() {
            lenis.scrollTo('#company', {
                offset: -100,
                immediate: true
            });
        }
        
        function getRatingColor(rating) {
            rating = parseFloat(rating);
            if (isNaN(rating)) return '#ccc';

            if (rating >= 7 && rating <= 9) return '#06E173';
            if (rating >= 5 && rating <= 6) return '#97E909';
            if (rating >= 3 && rating <= 4) return '#FFC400';
            if (rating >= 1 && rating <= 2) return '#ff3722';

            return '#ccc';
        }


        function AddaCompany() {
            const AddCompanyModal = new bootstrap.Modal(document.getElementById('AddCompany_modal'));
            AddCompanyModal.show();
        }

        function submit_company() {
            const input = document.getElementById('company_website');
            const errorDiv = document.getElementById('company_website_error');
            const url = input.value.trim();

            const urlRegex = /^(https?:\/\/)?([a-zA-Z0-9-]+\.)+[a-zA-Z]{2,}(\/.*)?$/;

            if (!urlRegex.test(url)) {
                input.classList.add('is-invalid');
                errorDiv.textContent = 'Please enter a valid URL (e.g. https://example.com)';
                return;
            }

            input.classList.remove('is-invalid');
            const normalizedUrl = url.startsWith('http') ? url : `https://${url}`;

            const formData = new FormData();
            formData.append('company_website', normalizedUrl);

            fetch('/submit-company', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) return response.json().then(err => Promise.reject(err));
                return response.json();
            })
            .then(data => {
                const companyDirectory = data?.data?.company_directory;
                if (companyDirectory) {
                    window.location.href = `/rating/${companyDirectory}`;
                } else {
                    alert(data.message || 'Company added, but no redirect info.');
                }
            })
            .catch(error => {
                if (error?.errors) {
                    input.classList.add('is-invalid');
                    errorDiv.textContent = error.errors.company_website?.[0] || 'Validation failed.';
                } else if (error?.message?.includes('already listed')) {
                    input.classList.add('is-invalid');
                    errorDiv.textContent = 'This company is already listed.';
                } else {
                    input.classList.add('is-invalid');
                    errorDiv.textContent = 'An unexpected error occurred.';
                }
            });
        }
        document.querySelectorAll('.collapseSearchButton').forEach(function(button) {
    button.addEventListener('click', function() {
        console.log("Hello");

            this.style.display = 'none';

    });
});
                
        function toggleFAQ(){var hiddenElements=document.querySelectorAll('.faq-hidden');var showMoreButton=document.querySelector('.fifth-section-show-more');hiddenElements.forEach(function(element){if(element.style.display==='none'||element.style.display===''){element.style.display='block';showMoreButton.textContent='Show less'}else{element.style.display='none';showMoreButton.textContent='Show more'}})}
    </script>


<?php $__env->stopSection(); ?>

<?php echo $__env->make('header.subpage', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Support Manager\Desktop\tru-international\james - TRU\tru-international\Website - Test\tru-international\resources\views/pages/rating-search.blade.php ENDPATH**/ ?>