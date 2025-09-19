
<?php $__env->startSection('additional-head-content'); ?>
    <meta name="robots" content="noindex,follow" />
<?php $__env->stopSection(); ?> 
<?php $__env->startSection('content'); ?>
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
            background-color: #F7F7F7;
            margin-bottom: 50px;
            transition: background-color 0.5s;
            border-radius: 0 0 48px 48px ;
            overflow: hidden;
        }
        body {
            font-style: normal;
            line-height: normal;
            font-family: "Schibsted Grotesk", sans-serif;
            font-optical-sizing: auto;
        };
        .error-landing-section {
            position: relative;
            border-radius: 0px 0px 48px 48px;
            background: #fff;
            overflow: hidden;
        }
        .error-landing-section-container {
            min-height: 106vh;
            padding-top: 150px;
        }
        .error-landing-section-first-div {
            flex-direction: column;
        }
        .sun-img {
            position:absolute;
            transform: translate(-50%,-50%);
            left:0;
            top:0;
        }
        .title-page {
            max-width: 1100px;
            color: #1681C2;
            font-size: 48px;
            font-style: normal;
            font-weight: 700;
            line-height: normal;
            font-family: "Schibsted Grotesk", sans-serif;
            font-optical-sizing: auto;
        }
        .paragraph-page {
            margin-top: 48px;
            color: #131313;
            font-size: 18px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            font-family: "Schibsted Grotesk", sans-serif;
            font-optical-sizing: auto;
        }
        .to-do-page {
            margin-top: 24px;
            color: #131313;
            font-size: 18px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            font-family: "Schibsted Grotesk", sans-serif;
            font-optical-sizing: auto;
        }
        .text-link {
            color: #1681C2 !important;
            font-weight: 700;
        }
        .to-do-list {
            margin-bottom: 6px;
        }
        .error-second-section-first-div {
            height: 500px;
            width: 100%;
            background-image: url('/assets/images/error-images/picture.webp');
            background-position: center;
            background-size: cover;
        }
        .search-division {
            margin: 24px 0px;
            gap: 24px;
        }
        .input-search {
            color: #242424;
            padding: 6px 18px;
            outline: none;
            box-shadow: 0px 10px 20px -18px;
            border-radius: 24px;
            border: 2px solid #D9D9D9;
            background: #FFF;
            font-size: 18px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            font-family: "Schibsted Grotesk", sans-serif;
            font-optical-sizing: auto;
        }
        .input-search:hover {
            outline: 1px solid lightgrey;
        }
        .search-button {
            font-family: inherit;
            font-weight: 700;
            color: white;
            background-color: #f17727;
            padding: 6px 18px;
            border: none;
            border-radius: .6rem;
            position: relative;
            cursor: pointer;
            overflow: hidden;
        }
        .search-button span:not(:nth-child(6)) {
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            height: 30px;
            width: 30px;
            background-color: #e7aa2d;
            border-radius: 50%;
            transition: .6s ease;
        }
        .search-button span:nth-child(6) {
            position: relative;
        }
        .search-button span:nth-child(1) {
            transform: translate(-3.3em, -4em);
        }
        .search-button span:nth-child(2) {
            transform: translate(-6em, 1.3em);
        }
        .search-button span:nth-child(3) {
            transform: translate(-.2em, 1.8em);
        }
        .search-button span:nth-child(4) {
            transform: translate(3.5em, 1.4em);
        }
        .search-button span:nth-child(5) {
            transform: translate(3.5em, -3.8em);
        }
        .search-button:hover span:not(:nth-child(6)) {
            transform: translate(-50%, -50%) scale(4);
            transition: 1.5s ease;
        }
        .search-results {
            list-style: none;
            padding: 0;
            margin-top: 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            position: absolute;
            background: #fff;
            width: 425px;
            max-height: 200px;
            overflow-y: auto;
        }
        .search-results li {
            padding: 10px;
            cursor: pointer;
        }
        .search-results li:hover {
            background-color: #f0f0f0;
        }
        @media (max-width:1440px){
            .sun-img {
                top: -75px;
            }
            .error-landing-section-first-div {
                padding: 0px 50px;
            }
        }
        @media (max-width: 1024px) {
            .main {
                border-radius: 0 0 24px 24px ;
            }
        }
        @media (max-width:739px){
            .title-page {
                font-size: 36px;
            }
        }
        @media (max-width:580px){
            .title-page {
                font-size: 28px;
            }
            .error-landing-section-first-div {
                padding: 12px;
            }
            .input-search {
                width: 100%;
            }
            .search-button {
                width: 92px !important;
            }
            .search-results {
                width: 90%;
            }
        }  
    </style>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <div class="main">
        <section id="error-landing-section" class="error-landing-section">
            <img class="sun-img" src="<?php echo e(asset ('/assets/images/error-images/sun.webp')); ?>" alt="" width="1920" height="521">
            <div class="error-landing-section-container row mx-auto">
                <div class="error-landing-section-first-div d-flex">
                    <h1 class="title-page text-center mx-auto">
                        Don’t fret! You didn’t end up with a lost trade, but you did end up on a lost page.
                    </h1>
                    <div class="paragraph-page text-center">
                        <div>Here what you can do instead:</div>
                    </div>
                    <div class="to-do-page mx-auto">
                        <ul>
                            <li class="to-do-list"><a class="text-link" href="/">Go Back</a> to the TRU Home Page.</li>
                            <li class="to-do-list">
                                <a class="text-link" href="mailto:support@tradersunited.org?subject=Report%20Missing%20Page&body=Please%20provide%20details%20of%20the%20missing%20page.">
                                    Report This page
                                </a> as missing.
                            </li>
                            <li class="to-do-list"><a class="text-link" href="https://blog.tradersunited.org/">Browse our  blogs.</a></li>
                            <li class="to-do-list"><a class="text-link" href="/login">Become a TRU member.</a></li>
                        </ul>
                    </div>
                    <div class="search-division d-flex mx-auto">
                        <div class="">
                            <input class="input-search" id="searchInput" name="text" placeholder="Search the TRU website." type="search">
                            <ul id="searchResults" class="search-results"></ul>
                        </div>
                        <button class="search-button">
                            <span class="circle1"></span>
                            <span class="circle2"></span>
                            <span class="circle3"></span>
                            <span class="circle4"></span>
                            <span class="circle5"></span>
                            <span class="text">Search</span>
                        </button>
                    </div>
                </div>
                <div class="error-second-section-first-div d-flex mt-auto">
                </div>
            </div>
        </section>
    </div>
    <!-- <script>
        function performSearch() {
            const query = document.getElementById('searchInput').value;
            const resultsList = document.getElementById('searchResults');
            fetch(`/search?query=${encodeURIComponent(query)}`)
            .then(response => response.json())
            .then(data => {
                console.log('Search Results:', data.results);
                resultsList.innerHTML = '';
                if (data.results.length === 0) {
                    resultsList.innerHTML = '<li>No results found.</li>';
                } else {
                    data.results.forEach(result => {
                        const li = document.createElement('li');
                        const link = document.createElement('a');
                        link.href = result.url || '#';
                        link.textContent = result.path || 'No title';
                        li.appendChild(link);
                        resultsList.appendChild(li);
                    });

                    resultsList.style.display = 'block';
                }
            })
            .catch(error => {
                console.error('Error fetching search results:', error);
            });
        }
        document.getElementById('searchInput').addEventListener('input', performSearch);
        document.addEventListener('click', function(e) {
            if (!document.getElementById('searchResults').contains(e.target) && e.target.id !== 'searchInput') {
                document.getElementById('searchResults').style.display = 'none';
            }
        });
    </script> -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('searchInput');
            const searchResults = document.getElementById('searchResults');
            const sitemap = [
                { loc: "/communitrade", title: "CommuniTrade"},
                { loc: "/unitygains", title: "UnityGains"},
                { loc: "/dispute-resolution", title: "Dispute Resolution"},
                { loc: "/tradegeek/forex", title: "TradeGeek"},
                { loc: "/about", title: "About TRU"},
                { loc: "/terms-of-use", title: "Terms of Use"},
                { loc: "/documents", title: "Legal Documents"},
                { loc: "/cookie-policy", title: "Cookie Policy" },
                { loc: "/privacy-policy", title: "Privacy Policy" },
                { loc: "/disclaimer", title: "Disclaimer" },
                { loc: "https://blog.tradersunited.org/", title: "Blog Policy" },
                { loc: "/membership-plans", title: "Offers" },
            ];
            searchInput.addEventListener('input', function () {
                const query = searchInput.value.toLowerCase();
                searchResults.innerHTML = '';
                if (query) {
                    const filteredResults = sitemap.filter(item => item.title.toLowerCase().includes(query));
                    if (filteredResults.length > 0) {
                        filteredResults.forEach(item => {
                            const li = document.createElement('li');
                            li.textContent = item.title;
                            li.dataset.url = item.loc;
                            li.addEventListener('click', function () {
                                window.location.href = this.dataset.url;
                            });
                            searchResults.appendChild(li);
                        });
                    } else {
                        const li = document.createElement('li');
                        li.textContent = 'No results found';
                        li.style.cursor = 'default';
                        searchResults.appendChild(li);
                    }
                    searchResults.style.display = 'block';
                } else {
                    searchResults.style.display = 'none';
                }
            });
            document.addEventListener('click', function (event) {
                if (!searchInput.contains(event.target) && !searchResults.contains(event.target)) {
                    searchResults.style.display = 'none';
                }
            });
        });
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('header.subpage', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Support Manager\Desktop\tru-international\james - TRU\tru-international\Website - Test\TRU Main Website\tru-international\resources\views/pages/error.blade.php ENDPATH**/ ?>