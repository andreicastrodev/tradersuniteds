
<?php $__env->startSection('additional-head-content'); ?>
    <meta name="robots" content="noindex,follow" />
<?php $__env->stopSection(); ?> 

<?php $__env->startSection('content'); ?>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        .Be-a-TRU-btn {
            border-radius: 64px;
            background: linear-gradient(90deg, #FFC400 -1.92%, #F17727 63.45%);
            display: inline-flex;
            padding: 13px 68px;
            justify-content: center;
            align-items: center;
            gap: 12px;
            color: #FFF;
            text-align: center;
            font-size: 15px;
            font-style: normal;
            font-weight: 700;
            line-height: normal;
            font-family: "Schibsted Grotesk", sans-serif;
            font-optical-sizing: auto;
            text-decoration: none;
            cursor: pointer;
            box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;
        }
        .row {
            margin: 0;
        }
        .main {
            background-color: #fff;
            margin-bottom: 50px;
            transition: background-color 0.5s;
            border-radius: 0 0 48px 48px ;
            overflow: hidden;
            min-height: 106vh;
            padding-top: 90px;
            padding-bottom: 48px;
        }
        body {
            font-style: normal;
            line-height: normal;
            font-family: "Schibsted Grotesk", sans-serif;
            font-optical-sizing: auto;
        };
        .search-landing-section {
            position: relative;
            border-radius: 0px 0px 48px 48px;
            background: #fff;
            overflow: hidden;
            width: 100%;
        }
        .search-landing-section-container {
            max-width: 1000px;
        }
        .search-landing-section-search-input {
            color: #414141;
            font-size: 18px;
            font-style: normal;
            font-weight: 600;
            line-height: normal;
            border: none;
            outline: none;
            height: 100%;
            width: 100%;
            padding: 0px 6px;
        }
        .search-landing-section-search-input:focus {
            outline: none;
            box-shadow: none; 
        }
        .search-landing-section-first-content {
            display: flex;
            flex-direction: column;
        }
        .search-landing-section-search-label {
            color: #0C81C1;
            text-align: center;
            font-size: 42px;
            font-style: normal;
            font-weight: 700;
            line-height: normal; 
        }
        .suggestion-pages-item {
            background: #8BC34A;
            padding: 12px 24px;
            font-size: 10px;
            color: #fff !important;
            text-align: center;
            font-style: normal;
            font-weight: 500;
            line-height: normal; 
            text-decoration: none;
            border-radius: 12px;
        }
        .search-landing-section-search-div {
            border-radius: 9999px;
            border: 2px solid #B9B9B9;
            height: 56px;
            width: 100%;
            padding-right: 6px;
            padding-left: 12px;
        }
        .search-landing-section-search-btn {
            border-radius: 9999px;
            background: #1681C2;
            border: none;
            padding: 12px 24px;
            font-weight: 400;
            color: #fff !important;
        }
        .search-landing-section-second-content-item {
            padding: 24px;
            text-decoration: none;
            cursor: pointer;
        }
        .search-landing-section-second-content-item-category {
            border-radius: 24px;
            display: flex;
            padding: 12px 24px;
            color: #fff;
            font-weight: 500;
        }
        .search-landing-section-second-content-item-title {
            font-size: 24px;
            font-weight: 600;
        }

        .search-landing-section-second-content-text {
            font-size: 0.875rem;
        }
        @media (max-width: 1024px) {
            .main {
                border-radius: 0 0 24px 24px ;
            }
        }
        @media (max-width: 768px) {
            .search-landing-section-second-title {
                font-size: 48px ;
            }
        }
        @media (max-width: 500px) {
            .search-landing-section-second-title {
                font-size: 28px ;
            }
            .search-landing-section-first-content-img object {
                width: 100%;
            }
        }
    </style>
    <div class="main d-flex">
        <section id="search-landing-section" class="search-landing-section w-100 d-flex">
            <div class="search-landing-section-container row mx-auto">
                <div class="search-landing-section-first-div m-auto">
                    <div class="search-landing-section-first-content">
                        <label for="search-landing-section-search-input" class="search-landing-section-search-label mx-auto mb-3">Let us know how we can help. </label>
                        <div class="d-flex search-landing-section-search-div m-auto">
                            <img class="my-auto" fetchpriority="high" src="/assets/images/circum_search.webp" alt="An icon of a magnifying glass represents search engine" width="20" height="20">
                            <input type="search-input" class="search-landing-section-search-input my-auto" id="search-input" placeholder="What are you looking for?">
                            <div class="my-auto ms-auto">
                                <button class="search-landing-section-search-btn">Search</button>
                            </div>
                        </div>
                    </div>
                    <div class="search-landing-section-second-div">
                        <div class="search-landing-section-second-content" id="search-results-container"></div>
                        <div id="results-hr" style="display: none;"><hr></div>
                        <div class="d-flex" style="flex-direction: column;gap: 2px">
                            <nav id="pagination-result" class="mx-auto"  style="display: none;" aria-label="...">
                                <ul class="pagination pagination-sm"></ul>
                            </nav>
                            <div class="mx-auto search-landing-section-second-content-text" id="results-count"  style="display: none;">
                                Results: 0 of 0
                            </div>
                        </div>
                    </div>                   
                </div>
            </div>
        </section>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
        const searchInput = document.getElementById("search-input");
        const searchButton = document.querySelector(".search-landing-section-search-btn");
        const resultsContainer = document.getElementById("search-results-container");
        const resultsCount = document.getElementById("results-count");
        const resultsHr = document.getElementById("results-hr");
        const resultPagination = document.getElementById("pagination-result");
        const resultsPerPage = 5;
        let currentPage = 1;
        let allResults = [];
        let totalResults = 0;
        function getUrlParameter(name) {
            const urlParams = new URLSearchParams(window.location.search);
            return urlParams.get(name);
        }
        const queryParam = getUrlParameter("value");
        if (queryParam) {
            searchInput.value = queryParam;
            search();
        }
        searchButton.addEventListener("click", function () {
            search();
        });
        function search() {
            const query = searchInput.value.trim();
            if (!query) {
                resultsContainer.innerHTML = "";
                resultsCount.style.display = "none";
                resultsHr.style.display = "none";
                resultPagination.style.display = "none";
                return;
            }
            fetch("/search", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content")
                },
                body: JSON.stringify({ query: query })
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === "success" && data.results.length > 0) {
                    allResults = data.results;
                    totalResults = allResults.length;
                    const totalPages = Math.ceil(totalResults / resultsPerPage);
                    currentPage = 1;
                    displayResults(currentPage);
                    updatePagination(totalPages);
                    resultsCount.textContent = `Results: 1-${Math.min(resultsPerPage, totalResults)} of ${totalResults}`;
                    resultsCount.style.display = "block";
                    resultsHr.style.display = "block";
                    resultPagination.style.display = "block";
                } else {
                    resultsContainer.innerHTML = `<p class="text-center mt-3">No results found.</p>`;
                    resultsCount.textContent = `Results: 0 of 0`;
                    resultsCount.style.display = "none";
                    resultsHr.style.display = "none";
                    resultPagination.style.display = "none";
                }
            })
            .catch(error => {
                console.error("Error fetching data:", error);
                alert("Error fetching data.");
            });
        }
        function displayResults(page) {
            resultsContainer.innerHTML = "";
            const startIndex = (page - 1) * resultsPerPage;
            const endIndex = startIndex + resultsPerPage;
            const resultsToShow = allResults.slice(startIndex, endIndex);
            resultsToShow.forEach(result => {
                const item = document.createElement("a");
                item.href = result.url;
                item.target = "_blank";
                item.classList.add("search-landing-section-second-content-item");
                const isBlog = result.url.includes("blog.tradersunited.org");
                item.innerHTML = `
                    <hr>
                    <div class="d-flex">
                        <div class="search-landing-section-second-content-item-category mb-2" 
                            style="background: ${isBlog ? '#1368a6' : '#63a859'};">
                            ${isBlog ? 'Blog' : 'Tradegeek'}
                        </div>
                    </div>
                    <div class="search-landing-section-second-content-item-title mb-2">${result.title}</div>
                    <div class="search-landing-section-second-content-item-description">${result.description}</div>
                `;
                resultsContainer.appendChild(item);
            });
            resultsCount.textContent = `Results: ${startIndex + 1}-${Math.min(endIndex, totalResults)} of ${totalResults}`;
        }
        function updatePagination(totalPages) {
            const paginationList = resultPagination.querySelector("ul");
            paginationList.innerHTML = "";
            let startPage = currentPage - 5;
            let endPage = currentPage + 4;
            if (startPage < 1) {
                startPage = 1;
                endPage = Math.min(10, totalPages);
            }
            if (endPage > totalPages) {
                endPage = totalPages;
                startPage = Math.max(1, totalPages - 9);
            }
            for (let i = startPage; i <= endPage; i++) {
                const pageItem = document.createElement("li");
                pageItem.classList.add("page-item");

                const pageLink = document.createElement("a");
                pageLink.classList.add("page-link");
                pageLink.href = "#";
                pageLink.textContent = i;
                pageLink.addEventListener("click", function (event) {
                    event.preventDefault();
                    currentPage = i;
                    displayResults(currentPage);
                    updatePagination(totalPages);
                    lenis.scrollTo(0, { duration: 1.5, easing: (t) => 1 - Math.pow(1 - t, 3) });
                });
                if (i === currentPage) {
                    pageItem.classList.add("active");
                }
                pageItem.appendChild(pageLink);
                paginationList.appendChild(pageItem);
            }
        }
    });
</script>


<?php $__env->stopSection(); ?>
<?php echo $__env->make('header.subpage', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Support Manager\Desktop\tru-international\james - TRU\tru-international\Website - Test\TRU Main Website\tru-international\resources\views/pages/search.blade.php ENDPATH**/ ?>