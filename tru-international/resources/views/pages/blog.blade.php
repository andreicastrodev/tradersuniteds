@extends('header.subpage')

@section('content')


<link rel="stylesheet" href="{{ asset ('assets/css/RPP/index.css') }}">
    <link rel="stylesheet" href="{{ asset ('assets/css/blog/landing-section.css') }}">
    <link rel="stylesheet" href="{{ asset ('assets/css/blog/second-section.css') }}">
    <link rel="stylesheet" href="{{ asset ('assets/css/blog/third-section.css') }}">
    <link rel="stylesheet" href="{{ asset ('assets/css/blog/fourth-section.css') }}">
    <link rel="stylesheet" href="{{ asset ('assets/css/blog/pagination.css') }}">
    <!-- <link rel="stylesheet" href="{{ asset ('assets/css/UG/sixth-section.css') }}">
    <link rel="stylesheet" href="{{ asset ('assets/css/UG/seventh-section.css') }}"> -->

<div class="main">
    <!-- Fourth Section Start -->
    <section id="blog-landing-section" class="blog-landing-section"></section>

    <section id="blog-second-section" class="blog-second-section">
        <div class="blog-second-section-container row mx-auto">
            <div class="blog-second-section-first-div row">
            <div class="blog-second-section-first-content d-flex col-12 col-xl-6">
                <div class="m-auto blog-second-section-first-content-details">
                <div class="blog-second-section-first-content-title text-center">TRU Insights</div>
                    <div class="blog-second-section-first-content-img">
                        <img src="{{ asset ('assets/images//blog/second-section/images.png') }}" alt=""/>
                    </div>
                </div>
            </div>
            <div class="blog-second-section-first-content d-flex col-12 col-xl-6">
                <div class="m-auto blog-second-section-first-content-details-2">
                    <div class="blog-second-section-first-content-title-2">Featured Article</div>
                    <div class="blog-second-section-first-content-sub-title-2">Portfolio Diversification: Strategies and Why You Need It</div>
                    <div class="blog-second-section-first-content-description-2">A diverse investment portfolio is protected from volatile price movements and market fluctuations. For this reason, traders have devised various diversification strategies to help secure their investments in a way that best suits their style.</div>
                
                    <a class="blog-second-section-first-content-btn-2">
                        <svg class="spinner" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M13.2264 2.71304C13.2264 2.09644 12.7997 1.65601 12.2024 1.65601C11.6051 1.65601 11.1357 2.09644 11.1357 2.71304V6.85308C11.1357 7.46968 11.6051 7.95416 12.2024 7.95416C12.7997 7.95416 13.2264 7.46968 13.2264 6.85308V2.71304ZM9.72785 7.33758L7.38119 3.99031C7.03985 3.50584 6.39985 3.41776 5.93052 3.7701C5.46119 4.12244 5.37585 4.78309 5.71719 5.26756L8.06385 8.61483C8.27718 8.92313 8.53318 9.05526 8.87452 9.05526C9.72785 9.05526 10.2399 8.04227 9.72785 7.33758ZM2.73058 10.6407C2.17591 10.4646 1.87725 9.84796 2.04791 9.2754C2.21858 8.70284 2.81592 8.39454 3.37058 8.57071L7.16792 9.84796C7.72259 10.0241 8.02125 10.6407 7.85059 11.2133C7.72259 11.6537 7.25325 11.962 6.82659 11.962C6.73876 11.962 6.69111 11.9413 6.6285 11.914C6.59986 11.9016 6.56809 11.8878 6.52792 11.8739L2.73058 10.6407ZM7.16792 15.4855C7.72259 15.3093 8.02125 14.6927 7.85059 14.1202C7.67992 13.5476 7.08259 13.2393 6.52792 13.4155L2.73058 14.6927C2.17591 14.8689 1.87725 15.4855 2.04791 16.058C2.17591 16.4985 2.60258 16.8068 3.02925 16.8068C3.15725 16.8068 3.24258 16.8068 3.37058 16.7627L7.16792 15.4855ZM9.51448 16.4985C9.98381 16.8508 10.0691 17.5115 9.72781 17.996L7.38115 21.3432C7.16781 21.6515 6.86915 21.7837 6.52782 21.7837C5.67448 21.7837 5.20515 20.7707 5.71715 20.066L8.06381 16.7187C8.40515 16.2342 9.04514 16.1461 9.51448 16.4985ZM13.2264 18.4804C13.2264 17.8638 12.7997 17.3794 12.2024 17.3794C11.6051 17.3794 11.1357 17.8638 11.1357 18.4804V22.5764C11.1357 23.193 11.6051 23.6775 12.2024 23.6775C12.7997 23.6775 13.2264 23.193 13.2264 22.5764V18.4804ZM16.3411 16.7187L18.6878 20.066C19.1998 20.7707 18.6878 21.7837 17.8345 21.7837C17.4931 21.7837 17.2371 21.6515 17.0238 21.3432L14.6771 17.996C14.3358 17.5115 14.4211 16.8508 14.8905 16.4985C15.3598 16.1461 15.9998 16.2342 16.3411 16.7187ZM22.3572 16.0581C22.5279 15.4855 22.2292 14.8689 21.6746 14.6927L17.8772 13.4155C17.3226 13.2393 16.7252 13.5476 16.5546 14.1202C16.3839 14.6927 16.6826 15.3093 17.2372 15.4855L21.0346 16.7627C21.1626 16.8068 21.2052 16.8068 21.3332 16.8068C21.7599 16.8068 22.2292 16.4985 22.3572 16.0581ZM16.5546 11.2133C16.3839 10.6407 16.6826 10.0241 17.2372 9.84797L21.0346 8.57072C21.5892 8.39455 22.1866 8.70285 22.3572 9.27541C22.5279 9.84797 22.2292 10.4646 21.6746 10.6407L17.8772 11.8739C17.8505 11.8831 17.8257 11.8923 17.8019 11.9011L17.8019 11.9011C17.7117 11.9345 17.6372 11.962 17.5359 11.962C17.1092 11.962 16.6826 11.6537 16.5546 11.2133ZM14.6773 7.33758C14.1653 8.04227 14.6346 9.05526 15.488 9.05526C15.8293 9.05526 16.128 8.92313 16.3413 8.61483L18.688 5.26756C19.0293 4.78309 18.944 4.12244 18.4746 3.7701C18.0053 3.41776 17.3653 3.50584 17.024 3.99031L14.6773 7.33758Z" fill="white"/>
                        </svg>

                        <div class="blog-second-section-first-content-btn-txt-2">Read More</div> 
                        <svg class="btn-arrow" xmlns="http://www.w3.org/2000/svg" width="38" height="23" viewBox="0 0 38 23" fill="none">
                            <path d="M37.1696 12.9127C37.7554 12.3269 37.7554 11.3772 37.1696 10.7914L27.6236 1.24545C27.0379 0.659662 26.0881 0.659662 25.5023 1.24545C24.9165 1.83124 24.9165 2.78098 25.5023 3.36677L33.9876 11.8521L25.5023 20.3373C24.9165 20.9231 24.9165 21.8729 25.5023 22.4587C26.0881 23.0444 27.0379 23.0444 27.6236 22.4587L37.1696 12.9127ZM0.496536 13.3521H36.1089V10.3521H0.496536V13.3521Z" fill="white"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section id="blog-third-section" class="blog-third-section">
        <div class="blog-third-section-container row mx-auto">
            <div class="blog-third-section-title text-center">What’s New</div>
            <div class="blog-third-section-first-div row">
            <!-- <div class="blog-third-section-content d-flex col-12 col-sm-6 col-lg-4">
                <div class="blog-third-section-details">
                    <img src="{{ asset ('assets/images//blog/third-section/blog-third-section-details-1.png') }}" alt="" srcset="">
                    <div class="blog-third-section-details-title"><i>Ultimate Guide on Forex Trading for Beginners</i></div>
                    <div class="blog-third-section-details-date"><i>January 29, 2024</i></div>
                    <div class="blog-third-section-details-tag">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 15 15" fill="none">
                            <path d="M14.5575 6.31829L9.2091 0.978212C9.07286 0.84118 8.89321 0.755774 8.70092 0.736617L0.911566 0.00350142C0.789545 -0.00772112 0.666551 0.008112 0.551351 0.049872C0.436151 0.091632 0.331582 0.158291 0.245096 0.245096C0.158291 0.331582 0.091632 0.436151 0.049872 0.551351C0.008112 0.666551 -0.00772112 0.789545 0.00350142 0.911565L0.736617 8.70092C0.755774 8.89321 0.84118 9.07286 0.978212 9.2091L6.3183 14.5575C6.60471 14.84 6.99069 14.9986 7.39298 14.9991C7.79273 14.9982 8.17598 14.8395 8.45933 14.5575L14.5575 8.45933C14.8409 8.17511 15 7.79015 15 7.38881C15 6.98747 14.8409 6.60251 14.5575 6.31829ZM6.30163 6.31829C6.12693 6.49321 5.90427 6.61238 5.66182 6.66073C5.41938 6.70907 5.16804 6.68441 4.93961 6.58988C4.71118 6.49534 4.51592 6.33518 4.37854 6.12964C4.24116 5.92411 4.16783 5.68244 4.16783 5.43522C4.16783 5.188 4.24116 4.94634 4.37854 4.74081C4.51592 4.53527 4.71118 4.3751 4.93961 4.28057C5.16804 4.18603 5.41938 4.16138 5.66182 4.20972C5.90427 4.25806 6.12693 4.37723 6.30163 4.55215C6.5326 4.78469 6.66222 5.09914 6.66222 5.42689C6.66222 5.75464 6.5326 6.06909 6.30163 6.30163V6.31829Z" fill="#414141"/>
                        </svg>
                        <div class="blog-third-section-details-tag-txt"><i>Forex Trading, Beginner Guide</i></div>
                    </div>
                </div>
            </div>
            <div class="blog-third-section-content d-flex col-12 col-sm-6 col-lg-4">
                <div class="blog-third-section-details">
                    <img src="{{ asset ('assets/images//blog/third-section/blog-third-section-details-2.png') }}" alt="" srcset="">
                    <div class="blog-third-section-details-title"><i>Quick Guide on Avoiding Trading Pitfalls and Common Trading Mistakes</i></div>
                    <div class="blog-third-section-details-date"><i>February 01, 2024</i></div>
                    <div class="blog-third-section-details-tag">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 15 15" fill="none">
                            <path d="M14.5575 6.31829L9.2091 0.978212C9.07286 0.84118 8.89321 0.755774 8.70092 0.736617L0.911566 0.00350142C0.789545 -0.00772112 0.666551 0.008112 0.551351 0.049872C0.436151 0.091632 0.331582 0.158291 0.245096 0.245096C0.158291 0.331582 0.091632 0.436151 0.049872 0.551351C0.008112 0.666551 -0.00772112 0.789545 0.00350142 0.911565L0.736617 8.70092C0.755774 8.89321 0.84118 9.07286 0.978212 9.2091L6.3183 14.5575C6.60471 14.84 6.99069 14.9986 7.39298 14.9991C7.79273 14.9982 8.17598 14.8395 8.45933 14.5575L14.5575 8.45933C14.8409 8.17511 15 7.79015 15 7.38881C15 6.98747 14.8409 6.60251 14.5575 6.31829ZM6.30163 6.31829C6.12693 6.49321 5.90427 6.61238 5.66182 6.66073C5.41938 6.70907 5.16804 6.68441 4.93961 6.58988C4.71118 6.49534 4.51592 6.33518 4.37854 6.12964C4.24116 5.92411 4.16783 5.68244 4.16783 5.43522C4.16783 5.188 4.24116 4.94634 4.37854 4.74081C4.51592 4.53527 4.71118 4.3751 4.93961 4.28057C5.16804 4.18603 5.41938 4.16138 5.66182 4.20972C5.90427 4.25806 6.12693 4.37723 6.30163 4.55215C6.5326 4.78469 6.66222 5.09914 6.66222 5.42689C6.66222 5.75464 6.5326 6.06909 6.30163 6.30163V6.31829Z" fill="#414141"/>
                        </svg>
                        <div class="blog-third-section-details-tag-txt"><i>Trading Practices, Market Safety</i></div>
                    </div>
                </div>
            </div>
            <div class="blog-third-section-content d-flex col-12 col-sm-6 col-lg-4">
                <div class="blog-third-section-details">    
                    <img src="{{ asset ('assets/images//blog/third-section/blog-third-section-details-3.png') }}" alt="" srcset="">
                    <div class="blog-third-section-details-title"><i>Tips to Executing Risk Management in Trading like a Pro</i></div>
                    <div class="blog-third-section-details-date"><i>February 01, 2024</i></div>
                    <div class="blog-third-section-details-tag">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 15 15" fill="none">
                            <path d="M14.5575 6.31829L9.2091 0.978212C9.07286 0.84118 8.89321 0.755774 8.70092 0.736617L0.911566 0.00350142C0.789545 -0.00772112 0.666551 0.008112 0.551351 0.049872C0.436151 0.091632 0.331582 0.158291 0.245096 0.245096C0.158291 0.331582 0.091632 0.436151 0.049872 0.551351C0.008112 0.666551 -0.00772112 0.789545 0.00350142 0.911565L0.736617 8.70092C0.755774 8.89321 0.84118 9.07286 0.978212 9.2091L6.3183 14.5575C6.60471 14.84 6.99069 14.9986 7.39298 14.9991C7.79273 14.9982 8.17598 14.8395 8.45933 14.5575L14.5575 8.45933C14.8409 8.17511 15 7.79015 15 7.38881C15 6.98747 14.8409 6.60251 14.5575 6.31829ZM6.30163 6.31829C6.12693 6.49321 5.90427 6.61238 5.66182 6.66073C5.41938 6.70907 5.16804 6.68441 4.93961 6.58988C4.71118 6.49534 4.51592 6.33518 4.37854 6.12964C4.24116 5.92411 4.16783 5.68244 4.16783 5.43522C4.16783 5.188 4.24116 4.94634 4.37854 4.74081C4.51592 4.53527 4.71118 4.3751 4.93961 4.28057C5.16804 4.18603 5.41938 4.16138 5.66182 4.20972C5.90427 4.25806 6.12693 4.37723 6.30163 4.55215C6.5326 4.78469 6.66222 5.09914 6.66222 5.42689C6.66222 5.75464 6.5326 6.06909 6.30163 6.30163V6.31829Z" fill="#414141"/>
                        </svg>
                        <div class="blog-third-section-details-tag-txt"><i>Risk Management, Market Safety</i></div>
                    </div>
                </div>
            </div> -->
            <div class="ads mx-auto"></div>
        </div>
    </section>

    <section id="blog-fourth-section" class="blog-fourth-section">
        <div class="blog-fourth-section-container row mx-auto">
            <div class="blog-fourth-section-title text-center">More on TRU Insights</div>

            <div class="blog-fourth-section-navigation">
                <div class="blog-fourth-section-search-div">
                    <input type="text" class="form-control content-search" id="content-search" aria-describedby="content-search" placeholder="Search...">
                    <a class="search-btn">
                        <svg class="search-btn-svg" xmlns="http://www.w3.org/2000/svg" width="36" height="37" viewBox="0 0 36 37" fill="none">
                            <path d="M33.3555 36.1742L33.5351 36.359L33.7144 36.174L35.1796 34.6616L35.3483 34.4874L35.1793 34.3134L22.3394 21.0996C23.1243 20.1236 23.7611 18.9683 24.252 17.637L24.252 17.6368C24.7728 16.2206 25.0332 14.7552 25.0332 13.242C25.0332 9.7574 23.857 6.79827 21.5049 4.38016C19.1526 1.96183 16.2737 0.75 12.8833 0.75C9.49411 0.75 6.61785 1.96412 4.26967 4.38689C1.92328 6.8078 0.75 9.76678 0.75 13.2484C0.75 16.7301 1.92474 19.6878 4.27403 22.1059L4.27408 22.1059C6.6237 24.5229 9.50126 25.734 12.8916 25.734C14.2856 25.734 15.6707 25.4789 17.0459 24.9708C18.345 24.4908 19.5049 23.8228 20.5236 22.9665L33.3555 36.1742ZM22.4599 13.2399C22.4599 16.0132 21.5355 18.3429 19.6874 20.2451C17.8383 22.147 15.5782 23.0957 12.8916 23.0957C10.2051 23.0957 7.94566 22.1449 6.09782 20.2429C4.24976 18.3408 3.32532 16.0117 3.32532 13.2399C3.32532 10.468 4.24976 8.13895 6.09782 6.23676C7.94696 4.33489 10.2071 3.3861 12.8937 3.3861C15.5803 3.3861 17.8397 4.33491 19.6874 6.23676C21.5355 8.13895 22.4599 10.468 22.4599 13.2399Z" fill="#A1A1A1" stroke="#A1A1A1" stroke-width="0.5"/>
                        </svg>
                    </a>
                </div>
                <div class="blog-fourth-section-search-option">
                    <a class="blog-fourth-section-filter-div">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="30" viewBox="0 0 32 30" fill="none">
                            <path d="M18.9986 30H13.818C13.131 30 12.4722 29.7366 11.9864 29.2678C11.5007 28.7989 11.2277 28.163 11.2277 27.5V18.0125L1.63077 8.75C1.14433 8.28331 0.86953 7.64947 0.866638 6.9875V2.5C0.866638 1.83696 1.13954 1.20107 1.62531 0.732233C2.11108 0.263392 2.76993 0 3.45692 0H29.3597C30.0467 0 30.7055 0.263392 31.1913 0.732233C31.6771 1.20107 31.95 1.83696 31.95 2.5V6.9875C31.9471 7.64947 31.6723 8.28331 31.1858 8.75L21.5889 18.0125V27.5C21.5889 28.163 21.316 28.7989 20.8302 29.2678C20.3444 29.7366 19.6856 30 18.9986 30ZM3.45692 2.5V6.9875L13.818 16.9875V27.5H18.9986V16.9875L29.3597 6.9875V2.5H3.45692Z" fill="white"/>
                        </svg>
                        <div class="blog-fourth-section-filter-txt">
                            Filter
                        </div>
                    </a>
                    <a class="blog-fourth-section-sort-div">
                        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="35" viewBox="0 0 25 35" fill="none">
                            <path d="M21.4534 21.9499L12.8161 30.3056L4.17875 21.9499C3.79963 21.584 3.28542 21.3784 2.74926 21.3784C2.2131 21.3784 1.6989 21.584 1.31977 21.9499C0.940651 22.3158 0.727661 22.8121 0.727661 23.3296C0.727661 23.8471 0.940651 24.3433 1.31977 24.7092L11.3866 34.4252C11.5738 34.6073 11.7964 34.7519 12.0418 34.8506C12.2871 34.9492 12.5503 35 12.8161 35C13.0819 35 13.345 34.9492 13.5904 34.8506C13.8357 34.7519 14.0584 34.6073 14.2456 34.4252L24.3124 24.7092C24.5001 24.5281 24.649 24.313 24.7506 24.0762C24.8522 23.8395 24.9045 23.5858 24.9045 23.3296C24.9045 23.0733 24.8522 22.8196 24.7506 22.5829C24.649 22.3462 24.5001 22.1311 24.3124 21.9499C24.1247 21.7687 23.9018 21.625 23.6565 21.527C23.4113 21.4289 23.1484 21.3784 22.8829 21.3784C22.6174 21.3784 22.3545 21.4289 22.1093 21.527C21.864 21.625 21.6411 21.7687 21.4534 21.9499ZM4.17875 13.0501L12.8161 4.69436L21.4534 13.0501C21.6406 13.2322 21.8633 13.3768 22.1086 13.4754C22.3539 13.5741 22.6171 13.6249 22.8829 13.6249C23.1487 13.6249 23.4118 13.5741 23.6572 13.4754C23.9025 13.3768 24.1252 13.2322 24.3124 13.0501C24.5011 12.8694 24.6509 12.6545 24.7531 12.4177C24.8553 12.1809 24.9079 11.9269 24.9079 11.6704C24.9079 11.4139 24.8553 11.1599 24.7531 10.9231C24.6509 10.6863 24.5011 10.4714 24.3124 10.2908L14.2456 0.574793C14.0584 0.392661 13.8357 0.248098 13.5904 0.149445C13.345 0.0507916 13.0819 0 12.8161 0C12.5503 0 12.2871 0.0507916 12.0418 0.149445C11.7964 0.248098 11.5738 0.392661 11.3866 0.574793L1.31977 10.2908C1.13205 10.4719 0.983142 10.687 0.881547 10.9238C0.779952 11.1605 0.727661 11.4142 0.727661 11.6704C0.727661 12.1879 0.940651 12.6842 1.31977 13.0501C1.6989 13.416 2.2131 13.6216 2.74926 13.6216C3.28542 13.6216 3.79963 13.416 4.17875 13.0501Z" fill="white"/>
                        </svg>
                        <div class="blog-fourth-section-filter-txt">
                            Sort
                        </div>
                    </a>
                </div>
            </div>
            <div class="spinner-container text-center my-5" style="display: none;">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
            <div class="blog-fourth-section-div">
                <div class="blog-fourth-section-first-content row">
                    <div class="blog-fourth-section-first-content-details col-12 col-lg-8 order-2 order-lg-1">
                        <div class="blog-fourth-section-content-title">Stop-Loss and Take Profit in FX: The Definition and How to Use </div>
                        <div class="blog-fourth-section-details-tag">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 15 15" fill="none">
                                <path d="M14.5575 6.31829L9.2091 0.978212C9.07286 0.84118 8.89321 0.755774 8.70092 0.736617L0.911566 0.00350142C0.789545 -0.00772112 0.666551 0.008112 0.551351 0.049872C0.436151 0.091632 0.331582 0.158291 0.245096 0.245096C0.158291 0.331582 0.091632 0.436151 0.049872 0.551351C0.008112 0.666551 -0.00772112 0.789545 0.00350142 0.911565L0.736617 8.70092C0.755774 8.89321 0.84118 9.07286 0.978212 9.2091L6.3183 14.5575C6.60471 14.84 6.99069 14.9986 7.39298 14.9991C7.79273 14.9982 8.17598 14.8395 8.45933 14.5575L14.5575 8.45933C14.8409 8.17511 15 7.79015 15 7.38881C15 6.98747 14.8409 6.60251 14.5575 6.31829ZM6.30163 6.31829C6.12693 6.49321 5.90427 6.61238 5.66182 6.66073C5.41938 6.70907 5.16804 6.68441 4.93961 6.58988C4.71118 6.49534 4.51592 6.33518 4.37854 6.12964C4.24116 5.92411 4.16783 5.68244 4.16783 5.43522C4.16783 5.188 4.24116 4.94634 4.37854 4.74081C4.51592 4.53527 4.71118 4.3751 4.93961 4.28057C5.16804 4.18603 5.41938 4.16138 5.66182 4.20972C5.90427 4.25806 6.12693 4.37723 6.30163 4.55215C6.5326 4.78469 6.66222 5.09914 6.66222 5.42689C6.66222 5.75464 6.5326 6.06909 6.30163 6.30163V6.31829Z" fill="#414141"/>
                            </svg>
                            <div class="blog-fourth-section-details-tag-txt"><i>Forex Trading, Beginner Guide</i></div>
                        </div>
                        <div class="blog-fourth-section-details-date"><i>February 01, 2024</i></div>
                        <div class="blog-fourth-section-details-description">Trading forex means you're up to the challenge of the volatile market; it will spike up and down at any given time. But the good news is you don't have to be on your device all day to safeguard your position. </div>
                        <div class="blog-fourth-section-details-btn">
                            <a class="blog-fourth-section-first-content-btn">
                                <svg class="spinner" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M13.2264 2.71304C13.2264 2.09644 12.7997 1.65601 12.2024 1.65601C11.6051 1.65601 11.1357 2.09644 11.1357 2.71304V6.85308C11.1357 7.46968 11.6051 7.95416 12.2024 7.95416C12.7997 7.95416 13.2264 7.46968 13.2264 6.85308V2.71304ZM9.72785 7.33758L7.38119 3.99031C7.03985 3.50584 6.39985 3.41776 5.93052 3.7701C5.46119 4.12244 5.37585 4.78309 5.71719 5.26756L8.06385 8.61483C8.27718 8.92313 8.53318 9.05526 8.87452 9.05526C9.72785 9.05526 10.2399 8.04227 9.72785 7.33758ZM2.73058 10.6407C2.17591 10.4646 1.87725 9.84796 2.04791 9.2754C2.21858 8.70284 2.81592 8.39454 3.37058 8.57071L7.16792 9.84796C7.72259 10.0241 8.02125 10.6407 7.85059 11.2133C7.72259 11.6537 7.25325 11.962 6.82659 11.962C6.73876 11.962 6.69111 11.9413 6.6285 11.914C6.59986 11.9016 6.56809 11.8878 6.52792 11.8739L2.73058 10.6407ZM7.16792 15.4855C7.72259 15.3093 8.02125 14.6927 7.85059 14.1202C7.67992 13.5476 7.08259 13.2393 6.52792 13.4155L2.73058 14.6927C2.17591 14.8689 1.87725 15.4855 2.04791 16.058C2.17591 16.4985 2.60258 16.8068 3.02925 16.8068C3.15725 16.8068 3.24258 16.8068 3.37058 16.7627L7.16792 15.4855ZM9.51448 16.4985C9.98381 16.8508 10.0691 17.5115 9.72781 17.996L7.38115 21.3432C7.16781 21.6515 6.86915 21.7837 6.52782 21.7837C5.67448 21.7837 5.20515 20.7707 5.71715 20.066L8.06381 16.7187C8.40515 16.2342 9.04514 16.1461 9.51448 16.4985ZM13.2264 18.4804C13.2264 17.8638 12.7997 17.3794 12.2024 17.3794C11.6051 17.3794 11.1357 17.8638 11.1357 18.4804V22.5764C11.1357 23.193 11.6051 23.6775 12.2024 23.6775C12.7997 23.6775 13.2264 23.193 13.2264 22.5764V18.4804ZM16.3411 16.7187L18.6878 20.066C19.1998 20.7707 18.6878 21.7837 17.8345 21.7837C17.4931 21.7837 17.2371 21.6515 17.0238 21.3432L14.6771 17.996C14.3358 17.5115 14.4211 16.8508 14.8905 16.4985C15.3598 16.1461 15.9998 16.2342 16.3411 16.7187ZM22.3572 16.0581C22.5279 15.4855 22.2292 14.8689 21.6746 14.6927L17.8772 13.4155C17.3226 13.2393 16.7252 13.5476 16.5546 14.1202C16.3839 14.6927 16.6826 15.3093 17.2372 15.4855L21.0346 16.7627C21.1626 16.8068 21.2052 16.8068 21.3332 16.8068C21.7599 16.8068 22.2292 16.4985 22.3572 16.0581ZM16.5546 11.2133C16.3839 10.6407 16.6826 10.0241 17.2372 9.84797L21.0346 8.57072C21.5892 8.39455 22.1866 8.70285 22.3572 9.27541C22.5279 9.84797 22.2292 10.4646 21.6746 10.6407L17.8772 11.8739C17.8505 11.8831 17.8257 11.8923 17.8019 11.9011L17.8019 11.9011C17.7117 11.9345 17.6372 11.962 17.5359 11.962C17.1092 11.962 16.6826 11.6537 16.5546 11.2133ZM14.6773 7.33758C14.1653 8.04227 14.6346 9.05526 15.488 9.05526C15.8293 9.05526 16.128 8.92313 16.3413 8.61483L18.688 5.26756C19.0293 4.78309 18.944 4.12244 18.4746 3.7701C18.0053 3.41776 17.3653 3.50584 17.024 3.99031L14.6773 7.33758Z" fill="white"/>
                                </svg>

                                <div class="blog-fourth-section-first-content-btn-txt">Read More</div> 
                                <svg class="btn-arrow" xmlns="http://www.w3.org/2000/svg" width="38" height="23" viewBox="0 0 38 23" fill="none">
                                    <path d="M37.1696 12.9127C37.7554 12.3269 37.7554 11.3772 37.1696 10.7914L27.6236 1.24545C27.0379 0.659662 26.0881 0.659662 25.5023 1.24545C24.9165 1.83124 24.9165 2.78098 25.5023 3.36677L33.9876 11.8521L25.5023 20.3373C24.9165 20.9231 24.9165 21.8729 25.5023 22.4587C26.0881 23.0444 27.0379 23.0444 27.6236 22.4587L37.1696 12.9127ZM0.496536 13.3521H36.1089V10.3521H0.496536V13.3521Z" fill="white"/>
                                </svg>
                            </a>
                            <div class="blog-fourth-section-details-btn-save">
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="31" viewBox="0 0 22 31" fill="none">
                                    <path d="M0.438446 30.4485V3.98894C0.438446 3.07939 0.734499 2.30103 1.3266 1.65388C1.91871 1.00672 2.62964 0.682591 3.45939 0.681488H18.5641C19.3949 0.681488 20.1063 1.00562 20.6984 1.65388C21.2905 2.30214 21.5861 3.08049 21.5851 3.98894V30.4485L11.0118 25.4873L0.438446 30.4485ZM3.45939 25.4047L11.0118 21.8492L18.5641 25.4047V3.98894H3.45939V25.4047Z" fill="#414141"/>
                                </svg>
                            </div>
                            
                        </div>
                    </div>
                    <div class="blog-fourth-section-first-content-img col-12 col-lg-4 order-1 order-lg-2">
                        <img src="{{ asset ('assets/images//blog/third-section/blog-third-section-details-2.png') }}" alt="" srcset="">
                    </div>
                </div>
            </div>
        </div>

        <nav aria-label="..." class="pagination-div">
            <ul class="pagination mx-auto">
                <li class="page-item disabled">
                <a class="page-link prevBtn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 22 38" fill="none">
                        <path d="M1.23223 17.2322C0.255922 18.2085 0.255922 19.7915 1.23223 20.7678L17.1421 36.6777C18.1184 37.654 19.7014 37.654 20.6777 36.6777C21.654 35.7014 21.654 34.1184 20.6777 33.1421L6.53553 19L20.6777 4.85786C21.654 3.88155 21.654 2.29864 20.6777 1.32233C19.7014 0.34602 18.1184 0.34602 17.1421 1.32233L1.23223 17.2322ZM3 21.5H4V16.5H3V21.5Z" fill="black"/>
                    </svg>
                </a>
                </li>
                <li class="page-item"><a class="page-link">1</a></li>
                <li class="page-item active" aria-current="page">
                    <a class="page-link" >2</a>
                </li>
                <li class="page-item"><a class="page-link">3</a></li>


                <li class="page-item"><a class="page-link">...</a></li>

                <li class="page-item"><a class="page-link">10</a></li>
                <li class="page-item"><a class="page-link">11</a></li>
                <li class="page-item"><a class="page-link">12</a></li>

                <li class="page-item">
                    <a class="page-link nextBtn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 22 38" fill="none">
                            <path d="M20.7678 17.2322C21.7441 18.2085 21.7441 19.7915 20.7678 20.7678L4.85786 36.6777C3.88155 37.654 2.29864 37.654 1.32233 36.6777C0.34602 35.7014 0.34602 34.1184 1.32233 33.1421L15.4645 19L1.32233 4.85786C0.34602 3.88155 0.34602 2.29864 1.32233 1.32233C2.29864 0.34602 3.88155 0.34602 4.85786 1.32233L20.7678 17.2322ZM19 21.5H18V16.5H19V21.5Z" fill="black"/>
                        </svg>
                    </a>
                </li>
            </ul>
        </nav>
    </section>
</div><script>
document.addEventListener("DOMContentLoaded", function () {
    const container = document.querySelector('.blog-fourth-section-div');
    const paginationDiv = document.querySelector('.pagination');
    const searchInput = document.getElementById('content-search');   
    const searchBtn = document.querySelector('.search-btn');        
    const spinner = document.querySelector('.spinner-container'); // spinner element

    const perPage = 6;
    let currentPage = 1;
    let totalPages = 1;
    let currentSearch = '';

    // --- Existing function for Tru Insight posts ---
    async function fetchPostsForTruInsight(page = 1, search = '') {
        const url = `https://blog.tradersunited.org/wp-json/wp/v2/posts?per_page=${perPage}&page=${page}&author=13&search=${encodeURIComponent(search)}&_embed=true&_fields=id,date,date_gmt,guid,modified,modified_gmt,slug,status,type,link,title,excerpt,author,featured_media,comment_status,ping_status,sticky,template,format,meta,categories,tags,class_list,_links,_embedded`;

        try {
            spinner.style.display = 'block';
            container.innerHTML = '';

            const response = await fetch(url);
            if (!response.ok) throw new Error("Failed to fetch posts");

            totalPages = parseInt(response.headers.get("X-WP-TotalPages")) || 1;
            const posts = await response.json();

            spinner.style.display = 'none';

            if (posts.length === 0) {
                container.innerHTML = `<div class="text-center text-muted py-5">No posts found.</div>`;
                paginationDiv.innerHTML = "";
                return;
            }
            
            posts.forEach(post => {
                const img = post._embedded?.['wp:featuredmedia']?.[0]?.source_url || "/assets/images/blog/default.png";
                const dateStr = new Date(post.date).toLocaleDateString(undefined, { year: "numeric", month: "long", day: "numeric" });

                const html = `
                    <div class="blog-fourth-section-first-content row">
                        <div class="blog-fourth-section-first-content-details col-12 col-lg-8 order-2 order-lg-1">
                            <div class="blog-fourth-section-content-title">${post.title.rendered}</div>
                            <div class="blog-fourth-section-details-date"><i>${dateStr} by ${post._embedded?.author?.[0]?.name || 'Unknown'}</i></div>
                            <div class="blog-fourth-section-details-description">${post.excerpt.rendered}</div>
                            <div class="blog-fourth-section-details-btn">
                                <a class="blog-fourth-section-first-content-btn" href="${post.link}" target="_blank">
                                    <div class="blog-fourth-section-first-content-btn-txt">Read More</div>
                                </a>
                            </div>
                        </div>
                        <div class="blog-fourth-section-first-content-img col-12 col-lg-4 order-1 order-lg-2">
                            <img src="${img}" alt="${post.title.rendered}">
                        </div>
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
        paginationDiv.innerHTML = "";

        let startPage = Math.max(1, currentPage - 2);
        let endPage = Math.min(totalPages, startPage + 4);

        const prev = document.createElement("li");
        prev.className = `page-item ${currentPage === 1 ? "disabled" : ""}`;
        prev.innerHTML = `<a class="page-link">Prev</a>`;
        prev.addEventListener("click", () => {
            if (currentPage > 1) {
                currentPage--;
                fetchPostsForTruInsight(currentPage, currentSearch);
            }
        });
        paginationDiv.appendChild(prev);

        for (let i = startPage; i <= endPage; i++) {
            const li = document.createElement("li");
            li.className = `page-item ${i === currentPage ? "active" : ""}`;
            li.innerHTML = `<a class="page-link">${i}</a>`;
            li.addEventListener("click", () => {
                currentPage = i;
                fetchPostsForTruInsight(currentPage, currentSearch);
            });
            paginationDiv.appendChild(li);
        }

        const next = document.createElement("li");
        next.className = `page-item ${currentPage === totalPages ? "disabled" : ""}`;
        next.innerHTML = `<a class="page-link">Next</a>`;
        next.addEventListener("click", () => {
            if (currentPage < totalPages) {
                currentPage++;
                fetchPostsForTruInsight(currentPage, currentSearch);
            }
        });
        paginationDiv.appendChild(next);
    }

    // Search events
    searchBtn?.addEventListener('click', () => {
        currentSearch = searchInput.value.trim();
        currentPage = 1;
        fetchPostsForTruInsight(currentPage, currentSearch);
    });

    searchInput?.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            currentSearch = searchInput.value.trim();
            currentPage = 1;
            fetchPostsForTruInsight(currentPage, currentSearch);
        }
    });

    // Initial load for Tru Insight posts
    fetchPostsForTruInsight();

    // --- New function for Trending / Latest posts ---
    async function fetchTrendingPosts() {
        const trendingContainer = document.querySelector('#blog-third-section .blog-third-section-container');
        const trendingUrl = `https://blog.tradersunited.org/wp-json/wp/v2/posts?per_page=3&page=1&_embed=true&_fields=id,date,date_gmt,guid,modified,modified_gmt,slug,status,type,link,title,excerpt,author,featured_media,comment_status,ping_status,sticky,template,format,meta,categories,tags,class_list,_links,_embedded`;

        try {
            const response = await fetch(trendingUrl);
            if (!response.ok) throw new Error("Failed to fetch trending posts");

            const posts = await response.json();

            posts.forEach((post, index) => {
                const img = post._embedded?.['wp:featuredmedia']?.[0]?.source_url || `/assets/images/blog/third-section/blog-third-section-details-${index + 1}.png`;
                const dateStr = new Date(post.date).toLocaleDateString(undefined, { year: "numeric", month: "long", day: "numeric" });

                const html = `
                    <div class="blog-third-section-content d-flex col-12 col-sm-6 col-lg-4">
                        <div class="blog-third-section-details">
                           <img src="${img}" alt="${post.title.rendered}">
                            <a href="${post.link}" class="blog-title-link"><div class="blog-third-section-details-title"><i>${post.title.rendered}</i></div></a>
                            <div class="blog-third-section-details-date"><i>${dateStr} by ${post._embedded?.author?.[0]?.name || 'Unknown'}</i></div>
                            <div class="blog-third-section-details-tag">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 15 15" fill="none">
                                    <path d="M14.5575 6.31829L9.2091 0.978212C9.07286 0.84118 8.89321 0.755774 8.70092 0.736617L0.911566 0.00350142C0.789545 -0.00772112 0.666551 0.008112 0.551351 0.049872C0.436151 0.091632 0.331582 0.158291 0.245096 0.245096C0.158291 0.331582 0.091632 0.436151 0.049872 0.551351C0.008112 0.666551 -0.00772112 0.789545 0.00350142 0.911565L0.736617 8.70092C0.755774 8.89321 0.84118 9.07286 0.978212 9.2091L6.3183 14.5575C6.60471 14.84 6.99069 14.9986 7.39298 14.9991C7.79273 14.9982 8.17598 14.8395 8.45933 14.5575L14.5575 8.45933C14.8409 8.17511 15 7.79015 15 7.38881C15 6.98747 14.8409 6.60251 14.5575 6.31829ZM6.30163 6.31829C6.12693 6.49321 5.90427 6.61238 5.66182 6.66073C5.41938 6.70907 5.16804 6.68441 4.93961 6.58988C4.71118 6.49534 4.51592 6.33518 4.37854 6.12964C4.24116 5.92411 4.16783 5.68244 4.16783 5.43522C4.16783 5.188 4.24116 4.94634 4.37854 4.74081C4.51592 4.53527 4.71118 4.3751 4.93961 4.28057C5.16804 4.18603 5.41938 4.16138 5.66182 4.20972C5.90427 4.25806 6.12693 4.37723 6.30163 4.55215C6.5326 4.78469 6.66222 5.09914 6.66222 5.42689C6.66222 5.75464 6.5326 6.06909 6.30163 6.30163V6.31829Z" fill="#414141"/>
                                </svg>
                                <div class="blog-third-section-details-tag-txt"><i>Trending</i></div>
                            </div>
                        </div>
                    </div>
                `;
                trendingContainer.insertAdjacentHTML("beforeend", html);
            });

        } catch (err) {
            console.error(err);
        }
    }

    // Initial load for trending posts
    fetchTrendingPosts();
});
</script>

<style scoped>

    .blog-title-link {
  text-decoration: none; /* alisin default underline */
  color: inherit; /* gamitin ang default text color */
}

.blog-title-link:hover .blog-third-section-details-title {
  text-decoration: underline; /* underline pag hover */
  color:#0C81C1; /* blue ang text pag hover */
}
</style>

@endsection