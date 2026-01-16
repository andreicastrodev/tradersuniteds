@extends('header.subpage')
@section('additional-head-content')
    @include('pages.components.pages.rating_css')
@endsection
@section('content')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <div class="darker-background"></div>
    <div class="main" style="   background: #fafafa;">
        <section id="rating-landing-section" class="rating-landing-section">
            <div class="rating-landing-section-container row mx-auto">
                <div class="rating-landing-section-first-div row">
                    <div class="rating-landing-section-first-content d-flex col-12">
                        <div class="my-auto w-100">
                            <h1 class="rating-landing-section-first-content-title text-center">
                                Discover Brokers Worth Trading With
                                <span class="rating-landing-section-first-content-description d-block">
                                    Authentic ratings. Verified reviews. Better choices.
                                </span>
                            </h1>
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


                                        <h5 style="padding: 12px 24px 12px 24px;font-size: 16px;color: rgb(10, 10, 10);opacity: 0.5;">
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

        {{-- <section id="rating-fourth-section" class="rating-fourth-section section-remover">
            <div class="rating-fourth-section-container row mx-auto m-pad-3 " style="max-width: 1300px !important;">
                <div class="rating-fourth-section-first-div top-brokers-con " style="justify-content: space-between;">
                    <div class="rating-fourth-section-first-content d-flex top-brokers-wrap"  >
                        <div class="my-auto">
                            <h1 class="rating-fourth-section-first-content-title">Our Top Recommended Brokers</h1>
                            <div class="rating-fourth-section-content-description">
                                Discover our carefully selected list of trusted and regulated brokers. Each platform has been reviewed for reliability, transparency, and performance — helping you trade with confidence.
                            </div>
                            <div class="d-flex align-items-center wrap-learn-more m-btn-learnmore">
                                <div  onclick="AddaCompany()" class="rating-third-section-first-content-btn">Add a Broker</div>
                            </div>
                        </div>
                    </div>
                    <div class="shadow mr-lg" id="featuredWrapper"style="background-color:white; width:600px; border-radius:12px;">
                        <div id="featuredBox" style="min-height:300px;">
                        
                        </div>
                    </div>
                </div>
            </div>
        </section> --}}

        <section id="rating-fourth-section" class="rating-fourth-section">
            <div class="rating-fourth-section-container row mx-auto m-pad-3 " style="max-width: 1255px !important;">
                <div class="rating-fourth-section-first-div">
                    <h2 class="rating-fourth-section-first-content-title">Our Top Recommended Brokers</h2>
                    <p class="rating-fourth-section-content-description">
                        Discover our carefully selected list of trusted and regulated brokers. Each platform has been reviewed for reliability, transparency, and performance — helping you trade with confidence.
                    </p>
                    <div class="d-flex justify-content-center" style="flex-wrap: wrap;gap:12px;margin: 24px 0px;">
                        <a href="" class="featuredWrapper mr-lg">
                            <img src="https://tradersunited.s3.af-south-1.amazonaws.com/company_images/test/1767617049_695bb21909d0f.png" alt="Company Logo" class="featuredLogo" />

                            <div class="ratingScore ms-auto d-flex align-items-center gap-1"
                                style="padding:12px;height:35px;border-radius:6px;border:1px solid #adb5bd;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                                    <path d="M12 2.25l2.769 5.608 6.192.901-4.48 4.364 
                                            1.058 6.171L12 16.875l-5.539 2.819 
                                            1.058-6.171-4.48-4.364 6.192-.901L12 2.25z"
                                        fill="#F3A600"></path>
                                </svg>
                                <strong style="font-size:14px;">3.47</strong>
                            </div>

                            <!-- Company info -->
                            <div class="companyInfo">
                                <div class="companyName">Fxclearing</div>
                                <div class="companyUrl">fxclearing.com</div>
                            </div>
                        </a>

                        <a href="" class="featuredWrapper mr-lg">
                            <img src="https://tradersunited.s3.af-south-1.amazonaws.com/company_images/test/1767614294_695ba756a469a.jpg" alt="Company Logo" class="featuredLogo" />

                            <div class="ratingScore ms-auto d-flex align-items-center gap-1" style="padding:12px;height:35px;border-radius:6px;border:1px solid #adb5bd;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                                <path d="M12 2.25l2.769 5.608 6.192.901-4.48 4.364 
                                        1.058 6.171L12 16.875l-5.539 2.819 
                                        1.058-6.171-4.48-4.364 6.192-.901L12 2.25z" fill="#D12020"></path>
                            </svg>
                            <strong style="font-size:14px;">2.78</strong>
                            </div>

                            <!-- Company info -->
                            <div class="companyInfo">
                                <div class="companyName">Fundora</div>
                                <div class="companyUrl">international.fundora-trading.com</div>
                            </div>
                        </a>

                        <a href="" class="featuredWrapper mr-lg">
                            <img src="https://tradersunited.s3.af-south-1.amazonaws.com/company_images/test/1767602520_695b79583d712.jfif" alt="Company Logo" class="featuredLogo" />

                            <div class="ratingScore ms-auto d-flex align-items-center gap-1" style="padding:12px;height:35px;border-radius:6px;border:1px solid #adb5bd;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                                <path d="M12 2.25l2.769 5.608 6.192.901-4.48 4.364 
                                        1.058 6.171L12 16.875l-5.539 2.819 
                                        1.058-6.171-4.48-4.364 6.192-.901L12 2.25z" fill="#D12020"></path>
                            </svg>
                            <strong style="font-size:14px;">2.78</strong>
                            </div>

                            <!-- Company info -->
                            <div class="companyInfo">
                                <div class="companyName">Exclusivemarkets</div>
                                <div class="companyUrl">exclusivemarkets.com</div>
                            </div>
                        </a>

                        <a href="" class="featuredWrapper mr-lg">
                            <img src="https://tradersunited.s3.af-south-1.amazonaws.com/company_images/test/1767613848_695ba598be0e7.jfif" alt="Company Logo" class="featuredLogo" />

                            <div class="ratingScore ms-auto d-flex align-items-center gap-1" style="padding:12px;height:35px;border-radius:6px;border:1px solid #adb5bd;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                                <path d="M12 2.25l2.769 5.608 6.192.901-4.48 4.364 
                                        1.058 6.171L12 16.875l-5.539 2.819 
                                        1.058-6.171-4.48-4.364 6.192-.901L12 2.25z" fill="#D12020"></path>
                            </svg>
                            <strong style="font-size:14px;">2.78</strong>
                            </div>

                            <!-- Company info -->
                            <div class="companyInfo">
                                <div class="companyName">Finveo</div>
                                <div class="companyUrl">finveo.com</div>
                            </div>
                        </a>

                        <a href="" class="featuredWrapper mr-lg">
                            <img src="https://tradersunited.s3.af-south-1.amazonaws.com/company_images/test/1767011367_695274273c4a1.png" alt="Company Logo" class="featuredLogo" />

                            <div class="ratingScore ms-auto d-flex align-items-center gap-1" style="padding:12px;height:35px;border-radius:6px;border:1px solid #adb5bd;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                                <path d="M12 2.25l2.769 5.608 6.192.901-4.48 4.364 
                                        1.058 6.171L12 16.875l-5.539 2.819 
                                        1.058-6.171-4.48-4.364 6.192-.901L12 2.25z" fill="#D12020"></path>
                            </svg>
                            <strong style="font-size:14px;">2.78</strong>
                            </div>

                            <!-- Company info -->
                            <div class="companyInfo">
                                <div class="companyName">Pocket option</div>
                                <div class="companyUrl">pocketoption.com</div>
                            </div>
                        </a>
                    </div>
                </div>

                <style>
                        .featuredWrapper {
                            max-width: 236px;
                            width: 100%;
                            background-color: white;
                            min-height: fit-content;
                            padding: 24px;
                            position: relative;
                            overflow: hidden;
                            box-shadow: 0px 0px 1px #201f2352, 0px 4px 4px #201f230a;
                            text-decoration: none;
                            display: block;
                            min-height: 236px
                        }
                        .featuredLogo {
                            position: absolute;
                            top: 50%;
                            left: 50%;
                            width:100px;
                            height:100px;
                            transform: translate(-50%, -50%);
                            opacity: 0.8;
                            transition: transform 0.3s, opacity 0.3s;
                        }
                        .ratingScore {
                            position: absolute;
                            bottom: 10px;
                            left: 10px;
                            opacity: 0.8;
                            transition: transform 0.3s, opacity 0.3s;
                        }
                        .companyInfo {
                            position: absolute;
                            top: 15px;
                            left: 50%;
                            transform: translateX(-50%) translateY(10px);
                            text-align: center;
                            opacity: 0.8;
                            transition: opacity 0.3s, transform 0.3s;
                            width:100%;
                        }

                        .companyName {
                            font-size: 18px;
                            font-weight: 600;
                            color: #1681c2;
                            line-height: 1.2;
                        }

                        .companyUrl {
                            font-size: 12px;
                            color: #6c757d;
                            margin-top: 2px;
                        }

                        /* Hover effect */
                        .featuredWrapper:hover .companyInfo {
                            opacity: 1;
                            transform: translateX(-50%) translateY(0);
                        }
                        .featuredWrapper:hover {
                            opacity: 1;
                        }

                        .featuredWrapper:hover .featuredLogo {
                            opacity: 1;
                            transform: translate(-50%, -50%);
                        }

                        .featuredWrapper:hover .ratingScore {
                            opacity: 1;
                        }
                        </style>
                
            </div>
        </section>

        <section class="rating-second-section" id="listofcompany" style="background-color:#fff;">
            <div class="rating-second-section-container row mx-auto" >
                <div class="d-flex">
                    <div class="d-flex mb-2 ms-auto">
                        <div class="ms-auto row g-3 align-items-center sort-padding-wrap">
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
                <div class="rating-second-section-first-div row">
                    <div class="rating-second-section-third-content-search col-12 my-2 row"></div>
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

        <section id="rating-fourth-section" class="rating-fourth-section">
            <div class="rating-fourth-section-container row mx-auto">
                <div class="rating-fourth-section-first-div row">
                    <div class="rating-fourth-section-first-content d-flex">
                        <div class="my-auto">
                            <h1 class="rating-fourth-section-first-content-title">TRU Rating Methodology</h1>
                            <div class="rating-fourth-section-content-description">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus
                                vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a
                                faucibus ipsum porta eu. Vivamus dapibus risus ut nisl fringilla, at vehicula libero finibus.
                                Phasellus congue, tortor in bibendum
                            </div>
                            <div class="d-flex align-items-center wrap-learn-more m-btn-learnmore">
                                <a href="" class="rating-third-section-first-content-btn">Learn More</a>
                            </div>
                        </div>
                    </div>
                    <div class="rating-fourth-section-second-content d-flex col-5">
                        <div class="rating-fourth-section-second-content-img d-flex justify-content-center align-items-center">
                            <img width="100%" src="/assets/images/alliance-images/rating-third-section.png" alt="">
                        </div>
                    </div>
                    <div class="d-flex align-items-center wrap-learn-more">
                        <a href="" class="rating-third-section-first-content-btn w-btn-learnmore">Learn More</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="fifth-section" id="faq">
            <div class="fifth-section-container" >
                <div class="fifth-section-header">
                    You may also be asking…
                </div>
                <div class="ct-section-first-div ct-section-first-div2" id="faq2" >
                    <div class="accordion accordion-flush mx-auto p-3" id="accordionFlushExample">
                        <div class="accordion-item">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#flush-1" aria-expanded="false" aria-controls="flush-1">
                                <img class="faq-profiles" alt="Decoration Images" loading="lazy" decoding="async" width="60"
                                    height="60"
                                    src="https://promo.tradersunited.org/assets/dispute_images/fifth-section/faq-images/sariwati.webp?v=5.0.0">
                                <div class="faq-send">
                                    <div class="faq-name"><span>Sariwati Yuliana Damanyanti,</span> Jakarta, Indonesia</div>
                                    <div class="faq-comment">
                                      How are broker ratings calculated, and what makes TRU’s scoring system trustworthy? 
                                    </div>
                                </div>
                            </button>
                            <div id="flush-1" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body d-flex">
                                    <div class="faq-response faq-response-lg order-2 order-md-1">
                                        <div class="faq-response-name">
                                            <span>TradersUnited</span>
                                        </div>
                                        <div class="faq-respponse-comment ">
                                            TRU uses a dual-rating system of the Members' Collective Rating (MCR) and the Company Operational Rating (OCR); each is respectively derived from verified members with first-hand experiences and expert analysis using an array of criteria. This ensures that both parties contribute an equally weighted score on a 10-point scale to maintain fairness and integrity that adheres to this structured rating system.  
                                        </div>
                                    </div>
                                    <img alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60"
                                        class="faq-response-img order-1 order-md-2"
                                        src="https://promo.tradersunited.org/assets/dispute_images/fifth-section/logo.webp?v=5.0.0">
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item" data-aos="fade-right" data-aos-duration="1000">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#flush-2" aria-expanded="false" aria-controls="flush-1">
                                <img class="faq-profiles" alt="Decoration Images" loading="lazy" decoding="async" width="60"
                                    height="60"
                                    src="https://promo.tradersunited.org/assets/dispute_images/fifth-section/faq-images/renzo.webp?v=5.0.0">
                                <div class="faq-send">
                                    <div class="faq-name"><span>Renzo Banalatong Ibuna,</span> Taguig City, Philippines</div>
                                    <div class="faq-comment">
                                        Is the TRU Rating Board compliant with international data protection laws?  
                                    </div>
                                </div>
                            </button>
                            <div id="flush-2" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body d-flex">
                                    <div class="faq-response faq-response-lg order-2 order-md-1" style="">
                                        <div class="faq-response-name">
                                            <span>TradersUnited</span>
                                        </div>
                                        <div class="faq-respponse-comment">
                                            Yes, TRU adheres to the General Data Protection Act (GDPR) and the Personal Data Protection Act (PDPA). This means that TRU encrypts all sensitive data, limits access to authorized personnel, and process information only with user consent. For full details, please refer to the
                                             <a href="/privacy-policy"> Privacy Policy.</a>
                                        </div>
                                    </div>
                                    <img alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60"
                                        class="faq-response-img order-1 order-md-2"
                                        src="https://promo.tradersunited.org/assets/dispute_images/fifth-section/logo.webp?v=5.0.0">
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item" data-aos="fade-right" data-aos-duration="1000">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#flush-3" aria-expanded="false" aria-controls="flush-1">
                                <img class="faq-profiles" alt="Decoration Images" loading="lazy" decoding="async" width="60"
                                    height="60"
                                    src="https://assets-v2.circle.so/bxvnsbz0w624nn0vo0ipmqq0ad73">
                                <div class="faq-send">
                                    <div class="faq-name"><span>Dichoso Joseph Gabriel,</span> Santa Rosa City, Philippines</div>
                                    <div class="faq-comment">
                                        Is the platform secure enough to protect my account and submitted reviews? 
                                    </div>
                                </div>
                            </button>
                            <div id="flush-3" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    <div class="faq-response faq-response-lg order-2 order-md-1" style="">
                                        <div class="faq-response-name">
                                            <span>TradersUnited</span>
                                        </div>
                                        <div class="faq-respponse-comment">
                                           Yes, TRU implements end-to-end encryption, multi-factor authentication, and role-based access controls. TRU also conducts regular security audits and penetration tests. Details are outlined in the 
                                           <a href="/terms-of-use"> Terms of Use and Security Practices. </a>
                                        </div>
                                    </div>
                                    <img alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60"
                                        class="faq-response-img order-1 order-md-2"
                                        src="https://promo.tradersunited.org/assets/dispute_images/fifth-section/logo.webp?v=5.0.0">
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item faq-hidden" data-aos="fade-right" data-aos-duration="1000">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-4" aria-expanded="false" aria-controls="flush-1">
                                <img class="faq-profiles" alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" src="https://promo.tradersunited.org/assets/dispute_images/fifth-section/faq-images/sipho.webp?v=5.0.0">
                                <div class="faq-send">
                                    <div class="faq-name"><span>Sipho Lerumo Mokgadi,</span> Cape Town, South Africa</div>
                                    <div class="faq-comment">Are the reviews posted on broker profiles moderated? </div>
                                </div>
                            </button>
                            <div id="flush-4" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    <div class="faq-response faq-response-lg order-2 order-md-1" style="">
                                        <div class="faq-response-name">
                                            <span>TradersUnited</span>
                                        </div>
                                        <div class="faq-respponse-comment">Yes. All reviews go through a verification and moderation process. Suspicious or biased submissions are flagged using automated fraud detection tools and reviewed by the moderation team. </a>
                                        </div>
                                    </div>
                                    <img alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" class="faq-response-img order-1 order-md-2" src="https://promo.tradersunited.org/assets/dispute_images/fifth-section/logo.webp?v=5.0.0">
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item faq-hidden" data-aos="fade-right" data-aos-duration="1000">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#flush-5" aria-expanded="false" aria-controls="flush-1">
                                <img class="faq-profiles" alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" src="https://promo.tradersunited.org/assets/dispute_images/fifth-section/faq-images/dalisay.webp?v=5.0.0">
                                <div class="faq-send">
                                    <div class="faq-name"><span>Dalisay Quimpo Lagdameo,</span> Quezon City, Philippines</div>
                                    <div class="faq-comment">What happens to my personal data when I register and verify my identity on the platform?</div>
                                </div>
                            </button>
                            <div id="flush-5" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    <div class="faq-response faq-response-lg order-2 order-md-1" style="">
                                        <div class="faq-response-name">
                                            <span>TradersUnited</span>
                                        </div>
                                        <div class="faq-respponse-comment">Your data is used solely for verification, fraud prevention, and compliance purposes. It is never sold or shared without your consent. You can review how we handle your data in the 
                                            <br><a href="/privacy-policy"> Privacy Policy and Identity Verification Disclosure.</a></div>
                                    </div>
                                    <img alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" class="faq-response-img order-1 order-md-2" src="https://promo.tradersunited.org/assets/dispute_images/fifth-section/logo.webp?v=5.0.0">
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item faq-hidden" data-aos="fade-right" data-aos-duration="1000">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-6" aria-expanded="false" aria-controls="flush-1">
                                <img class="faq-profiles" alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" src="https://promo.tradersunited.org/assets/dispute_images/fifth-section/faq-images/wayan.webp?v=5.0.0">
                                <div class="faq-send">
                                    <div class="faq-name"><span>Wayan Ardita Suparman,</span> Bali, Indonesia</div>
                                    <div class="faq-comment"> What is the Members Collective Rating (MCR) and what does it represent? </div>
                                </div>
                            </button>
                            <div id="flush-6" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    <div class="faq-response faq-response-lg order-2 order-md-1" style="">
                                        <div class="faq-response-name">
                                            <span>TradersUnited</span>
                                        </div>
                                        <div class="faq-respponse-comment">
                                           The Members Collective Rating (MCR) is an aggregate Members Survey Scores (MSS) that reflect our members’ overall satisfaction and experience with their brokers or service providers. MSS is calculated on a 10-point scale, giving a more nuanced view of member experiences. MCR represents a comprehensive picture of the broker's or service provider's performance as it relates to our members' experiences.
                                        </div>
                                    </div>
                                    <img alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" class="faq-response-img order-1 order-md-2" src="https://promo.tradersunited.org/assets/dispute_images/fifth-section/logo.webp?v=5.0.0">
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item faq-hidden" data-aos="fade-right" data-aos-duration="1000">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-7" aria-expanded="false" aria-controls="flush-1">
                                <img class="faq-profiles" alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" src="https://promo.tradersunited.org/assets/dispute_images/fifth-section/faq-images/lutfiya.webp?v=5.0.0">
                                <div class="faq-send">
                                    <div class="faq-name"><span>Lutfiya Noor Syahirah,</span> Malacca, Malaysia</div>
                                    <div class="faq-comment">What is the Comprehensive Organization Rating (COR)? </div>
                                </div>
                            </button>
                            <div id="flush-7" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    <div class="faq-response faq-response-lg order-2 order-md-1" style="">
                                        <div class="faq-response-name">
                                            <span>TradersUnited</span>
                                        </div>
                                        <div class="faq-respponse-comment">
                                            The Comprehensive Organization Rating (COR) serves as a cornerstone of the Traders United's Rating Board. It aims to offer a detailed measure of a broker's or service provider's quality, dependability, and credibility within the trading sphere. 
                                        </div>
                                    </div>
                                    <img alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" class="faq-response-img order-1 order-md-2" src="https://promo.tradersunited.org/assets/dispute_images/fifth-section/logo.webp?v=5.0.0">
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item faq-hidden" data-aos="fade-right" data-aos-duration="1000">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-8" aria-expanded="false" aria-controls="flush-1">
                                <img class="faq-profiles" alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" src="https://assets-v2.circle.so/9odae9cacmamgle5mv7ta39ek3kj">
                                <div class="faq-send">
                                    <div class="faq-name"><span>Boikanyo Dube,</span> Cape Town, South Africa</div>
                                    <div class="faq-comment">What categories are evaluated in the Customer Satisfaction Assessment (CSAT)? </div>
                                </div>
                            </button>
                            <div id="flush-8" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    <div class="faq-response faq-response-lg order-2 order-md-1" style="">
                                        <div class="faq-response-name">
                                            <span>TradersUnited</span>
                                        </div>
                                        <div class="faq-respponse-comment">
                                           The Customer Satisfaction Assessment (CSAT) evaluates the following aspects or categories: legal registration and regulation, security, pricing, customer service quality, and product range.
                                        </div>
                                    </div>
                                    <img alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" class="faq-response-img order-1 order-md-2" src="https://promo.tradersunited.org/assets/dispute_images/fifth-section/logo.webp?v=5.0.0">
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item faq-hidden" data-aos="fade-right" data-aos-duration="1000">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-9" aria-expanded="false" aria-controls="flush-1">
                                <img class="faq-profiles" alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" src="https://assets-v2.circle.so/19bbss54fevjjs60ggenksy6ql4v">
                                <div class="faq-send">
                                    <div class="faq-name"><span>DeMarcus Palmer, </span>Harare, Zimbabwe</div>
                                    <div class="faq-comment"> In addition to the ratings and scores, what are the additional features of the rating board?</div>
                                </div>
                            </button>
                            <div id="flush-9" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    <div class="faq-response faq-response-lg order-2 order-md-1" style="">
                                        <div class="faq-response-name">
                                            <span>TradersUnited</span>
                                        </div>
                                        <div class="faq-respponse-comment">
                                          The rating board is not just a rating board. It also has category badges, user reviews, historical data, transparency metrics, comparison feature, filters, award section, disclaimer, FAQ section, contact information, and updates and news section.
                                        </div>
                                    </div>
                                    <img alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" class="faq-response-img order-1 order-md-2" src="https://promo.tradersunited.org/assets/dispute_images/fifth-section/logo.webp?v=5.0.0">
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item faq-hidden" data-aos="fade-right" data-aos-duration="1000">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-10" aria-expanded="false" aria-controls="flush-1">
                                <img class="faq-profiles" alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" src="https://assets-v2.circle.so/qv7bea9t9fgz2loqrzy0jxacp28m">
                                <div class="faq-send">
                                    <div class="faq-name"><span>Rizqiya Dwi Maheswari, </span>Jakarta, Indonesia</div>
                                    <div class="faq-comment">What is the TRU Business Plan and how can brokers or service providers benefit from it? </div>
                                </div>
                            </button>
                            <div id="flush-10" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    <div class="faq-response faq-response-lg order-2 order-md-1" style="">
                                        <div class="faq-response-name">
                                            <span>TradersUnited</span>
                                        </div>
                                        <div class="faq-respponse-comment">
                                         The TRU Business Plans is designed for brokers and service providers who want to enhance their online reputation and customer relations. It allows them to create and manage their profiles on the TRU site, where they can showcase their strengths, address any issues, and interact with the members. It also gives them access to modules that they can utilize to effectively request for reviews and feedback from their clients.   
                                        </div>
                                    </div>
                                    <img alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" class="faq-response-img order-1 order-md-2" src="https://promo.tradersunited.org/assets/dispute_images/fifth-section/logo.webp?v=5.0.0">
                                </div>
                            </div>
                        </div>
                       
                        
                    </div>
                </div>
                <div class="fifth-section-show-more text-center mx-auto" onclick="toggleMoreFaq()">Show more</div>
            </div>
        </section>
        <section id="rating-sixth-section" class="rating-sixth-section">
            <div class="rating-fourth-section-container row mx-auto">
                <div class="rating-fourth-section-first-div row d-flex flex-row-reverse">
                    <div class="rating-fourth-section-first-content d-flex">
                        <div class="my-auto">
                            <h1 class="rating-fourth-section-first-content-title">Your voice matters</h1>
                            <div class="rating-fourth-section-content-description">
                                And you experience empowers traders worldwide to make better decisions.
                            </div>
                            <div class="d-flex align-items-center wrap-learn-more m-btn-learnmore">
                                <a href="" class="rating-third-section-first-content-btn">Learn More</a>
                            </div>
                        </div>
                    </div>
                    <div class="rating-fourth-section-second-content d-flex col-5 m-w-100p">
                        <div
                            class="rating-fourth-section-second-content-img d-flex justify-content-center align-items-center w-100">
                            <img width="100%" src="/assets/images/alliance-images/rating-last-section.png" alt="">
                        </div>
                    </div>
                    <div class="d-flex align-items-center wrap-learn-more">
                        <a href="" class="rating-third-section-first-content-btn w-btn-learnmore">Learn More</a>
                    </div>
                </div>
            </div>
        </section>
    </div>

    @include('components.rating-board-modal.views.mcr-content-modal')

    <div class="modal fade" id="AddCompany_modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="11"
        aria-labelledby="staticBackdropLabel" aria-hidden="true" >
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" >
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title" id="staticBackdropLabel">Add a Company</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <div class="input-form m-3">
                            <div for="company_website" class="modal-Input-title mb-2">Can't find a company? It might not be listed on Rating Board yet. Add it and be the first to write a review.</div>
                            <input type="text" class="modal-Input" id="company_website" name="company_website" placeholder="Enter website URL">
                            <div class="invalid-feedback" id="company_website_error">Enter a valid URL</div>
                        </div>
                        <div class="input-form mt-3 d-flex">
                            <div class="mx-auto rating-third-section-first-content-btn-modal" onclick="submit_company()">Sumbit</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('components.rating-board.script.sort_by_url_companies')
    @include('components.rating-board.script.rating_color')
    @include('components.rating-board.script.search')
    @include('components.rating-board.script.fetch_companies')
    @include('components.rating-board.script.fetch_companies_top_rank_search')
    @include('components.rating-board.script.faq')
    @include('components.rating-board.script.add_company')

@endsection