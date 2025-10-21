@extends('header.subpage')
@section('additional-head-content')
    @include('pages.components.pages.rating_css')
@endsection
@section('content')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <div class="darker-background"></div>
    <div class="main">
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
                            <div class="dropdown w-100 rating-landing-section-search-div mx-auto">
                                <div class="d-flex align-items-center position-relative" style="height:56px; width:100%; padding-left:18px; padding-right:6px; border-radius:28px;z-index: 999;">
                                    <img class="my-auto" fetchpriority="high" src="/assets/images/circum_search.webp"
                                        alt="An icon of a magnifying glass represents search engine" width="20" height="20">

                                    <input type="text" class="form-control border-0 shadow-none flex-grow-1 rating-landing-section-search-input" id="search-company-value" placeholder="Search a Company.."
                                        aria-expanded="false"
                                        autocomplete="off">

                                    <div class="my-auto ms-auto">
                                        <button id="search-button" class="btn btn-primary rating-landing-section-search-btn" onclick="searchRedirect()">Search</button>
                                    </div>
                                </div>
                                <ul class="dropdown-menu w-100 rating-landing-section-search-div-dropdown" id="search-results">
                                    <div style="border-top: 1px solid #E6E7E7;">
                                        <div class="dropdown-related-search"></div>
                                        <h5 style="padding: 12px 24px 12px 24px;font-size: 16px;color: rgb(10, 10, 10);opacity: 0.5;">Trending Search</h5>
                                        <li>
                                            <a href="#" class="dropdown-item d-flex gap-3" style="padding:6px 24px;font-size: 16px;color: #414141;">
                                                <div style="border-radius:8px">
                                                    <img style="border-radius:8px" width="50" hieght="50" src="http://http://192.168.202.86:8001/company_images/1760435995_68ee1f1b49173.png" alt="">
                                                </div>
                                                <div class="my-auto">
                                                    <h4 style="color:#1681c2;font-size: 20px;font-weight: 600;">AJAIB Co</h4>
                                                    <h5 style="font-size: 16px;font-weight: 400;">www.ajaib.co.id</h5>
                                                </div>
                                                <div class="ms-auto my-auto d-flex align-items-center gap-1" 
                                                    style="padding:6px;height: 35px;border-radius:6px;border:1px solid #adb5bd;">
                                                    <svg width="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M9.15316 5.40838C10.4198 3.13613 11.0531 2 12 2C12.9469 2 13.5802 3.13612 14.8468 5.40837L15.1745 5.99623C15.5345 6.64193 15.7144 6.96479 15.9951 7.17781C16.2757 7.39083 16.6251 7.4699 17.3241 7.62805L17.9605 7.77203C20.4201 8.32856 21.65 8.60682 21.9426 9.54773C22.2352 10.4886 21.3968 11.4691 19.7199 13.4299L19.2861 13.9372C18.8096 14.4944 18.5713 14.773 18.4641 15.1177C18.357 15.4624 18.393 15.8341 18.465 16.5776L18.5306 17.2544C18.7841 19.8706 18.9109 21.1787 18.1449 21.7602C17.3788 22.3417 16.2273 21.8115 13.9243 20.7512L13.3285 20.4768C12.6741 20.1755 12.3469 20.0248 12 20.0248C11.6531 20.0248 11.3259 20.1755 10.6715 20.4768L10.0757 20.7512C7.77268 21.8115 6.62118 22.3417 5.85515 21.7602C5.08912 21.1787 5.21588 19.8706 5.4694 17.2544L5.53498 16.5776C5.60703 15.8341 5.64305 15.4624 5.53586 15.1177C5.42868 14.773 5.19043 14.4944 4.71392 13.9372L4.2801 13.4299C2.60325 11.4691 1.76482 10.4886 2.05742 9.54773C2.35002 8.60682 3.57986 8.32856 6.03954 7.77203L6.67589 7.62805C7.37485 7.4699 7.72433 7.39083 8.00494 7.17781C8.28555 6.96479 8.46553 6.64194 8.82547 5.99623L9.15316 5.40838Z" fill="#F3A600"></path>
                                                    </svg>
                                                    <h3 style="color:#000;font-size:16px;font-weight:600;margin:0;">3.00</h3>
                                                </div>
                                            </a>  
                                        </li>
                                        <li>
                                            <a href="#" class="dropdown-item d-flex gap-3" style="padding:6px 24px;font-size: 16px;color: #414141;">
                                                <img style="border-radius:8px" width="50" hieght="50" src="http://192.168.202.86:8001/company_images/1760424298_68edf16a4fe9f.png" alt="">
                                                <div class="my-auto">
                                                    <h4 style="color:#1681c2;font-size: 20px;font-weight: 600;">Indopremier</h4>
                                                    <h5 style="font-size: 16px;font-weight: 400;">www.indopremier.com</h5>
                                                </div>
                                                <div class="ms-auto my-auto d-flex align-items-center gap-1" 
                                                    style="padding:6px;height: 35px;border-radius:6px;border:1px solid #adb5bd;">
                                                    <svg width="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M9.15316 5.40838C10.4198 3.13613 11.0531 2 12 2C12.9469 2 13.5802 3.13612 14.8468 5.40837L15.1745 5.99623C15.5345 6.64193 15.7144 6.96479 15.9951 7.17781C16.2757 7.39083 16.6251 7.4699 17.3241 7.62805L17.9605 7.77203C20.4201 8.32856 21.65 8.60682 21.9426 9.54773C22.2352 10.4886 21.3968 11.4691 19.7199 13.4299L19.2861 13.9372C18.8096 14.4944 18.5713 14.773 18.4641 15.1177C18.357 15.4624 18.393 15.8341 18.465 16.5776L18.5306 17.2544C18.7841 19.8706 18.9109 21.1787 18.1449 21.7602C17.3788 22.3417 16.2273 21.8115 13.9243 20.7512L13.3285 20.4768C12.6741 20.1755 12.3469 20.0248 12 20.0248C11.6531 20.0248 11.3259 20.1755 10.6715 20.4768L10.0757 20.7512C7.77268 21.8115 6.62118 22.3417 5.85515 21.7602C5.08912 21.1787 5.21588 19.8706 5.4694 17.2544L5.53498 16.5776C5.60703 15.8341 5.64305 15.4624 5.53586 15.1177C5.42868 14.773 5.19043 14.4944 4.71392 13.9372L4.2801 13.4299C2.60325 11.4691 1.76482 10.4886 2.05742 9.54773C2.35002 8.60682 3.57986 8.32856 6.03954 7.77203L6.67589 7.62805C7.37485 7.4699 7.72433 7.39083 8.00494 7.17781C8.28555 6.96479 8.46553 6.64194 8.82547 5.99623L9.15316 5.40838Z" fill="#E62E1A"></path>
                                                    </svg>
                                                    <h3 style="color:#000;font-size:16px;font-weight:600;margin:0;">1.00</h3>
                                                </div>
                                            </a>  
                                        </li>
                                        <li>
                                            <a href="#" class="dropdown-item d-flex gap-3" style="padding:6px 24px;font-size: 16px;color: #414141;">
                                                <img style="border-radius:8px" width="50" hieght="50" src="http://192.168.202.86:8001/company_images/1760423665_68edeef1551e0.png" alt="">
                                                <div class="my-auto">
                                                    <h4 style="color:#1681c2;font-size: 20px;font-weight: 600;">Octafx</h4>
                                                    <h5 style="font-size: 16px;font-weight: 400;">www.octafx.com</h5>
                                                </div>
                                                <div class="ms-auto my-auto d-flex align-items-center gap-1" 
                                                    style="padding:6px;height: 35px;border-radius:6px;border:1px solid #adb5bd;">
                                                    <svg width="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M9.15316 5.40838C10.4198 3.13613 11.0531 2 12 2C12.9469 2 13.5802 3.13612 14.8468 5.40837L15.1745 5.99623C15.5345 6.64193 15.7144 6.96479 15.9951 7.17781C16.2757 7.39083 16.6251 7.4699 17.3241 7.62805L17.9605 7.77203C20.4201 8.32856 21.65 8.60682 21.9426 9.54773C22.2352 10.4886 21.3968 11.4691 19.7199 13.4299L19.2861 13.9372C18.8096 14.4944 18.5713 14.773 18.4641 15.1177C18.357 15.4624 18.393 15.8341 18.465 16.5776L18.5306 17.2544C18.7841 19.8706 18.9109 21.1787 18.1449 21.7602C17.3788 22.3417 16.2273 21.8115 13.9243 20.7512L13.3285 20.4768C12.6741 20.1755 12.3469 20.0248 12 20.0248C11.6531 20.0248 11.3259 20.1755 10.6715 20.4768L10.0757 20.7512C7.77268 21.8115 6.62118 22.3417 5.85515 21.7602C5.08912 21.1787 5.21588 19.8706 5.4694 17.2544L5.53498 16.5776C5.60703 15.8341 5.64305 15.4624 5.53586 15.1177C5.42868 14.773 5.19043 14.4944 4.71392 13.9372L4.2801 13.4299C2.60325 11.4691 1.76482 10.4886 2.05742 9.54773C2.35002 8.60682 3.57986 8.32856 6.03954 7.77203L6.67589 7.62805C7.37485 7.4699 7.72433 7.39083 8.00494 7.17781C8.28555 6.96479 8.46553 6.64194 8.82547 5.99623L9.15316 5.40838Z" fill="#ccc"></path>
                                                    </svg>
                                                    <h3 style="color:#000;font-size:16px;font-weight:600;margin:0;">N/A</h3>
                                                </div>
                                            </a>  
                                        </li>
                                        <li class="rating-landing-section-search-btn-div">
                                            <button id="show-all-search-result" class="btn btn-primary rating-landing-section-search-btn w-100 rating-landing-section-all-search-btn" onclick="searchRedirect()">Show all results</button>
                                        </li>
                                        <li class="rating-landing-section-search-btn-div">
                                            <button id="add-company-button" class="btn btn-primary rating-landing-section-add-btn-company w-100 rating-landing-section-all-search-btn" onclick="AddaCompany()" style="display: none;">Add a Company</button>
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

        <section class="rating-second-section" id="listofcompany">
            <div class="rating-second-section-container row mx-auto">
                <!-- <div class="d-flex gap-3">
                    <div class="d-flex mb-2 ms-auto">
                        <div class="ms-auto row g-3 align-items-center">
                            <div class="col-auto">
                                <label for="rating-search-sort" class="col-form-label">Sort By:</label>
                            </div>
                            <div class="col-auto">
                                <select id="rating-search-sort" class="form-select rating-search-sort"
                                    aria-label="Default select example">
                                    <option selected>TRU Rating</option>
                                    <option>Organization Rating</option>
                                    <option>Members Rating</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div> -->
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
            <div class="fifth-section-container">
                <div class="fifth-section-header">
                    You may also be asking…
                </div>
                <div class="ct-section-first-div">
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
                                        What should I do if my dispute involves a delay in withdrawals?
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
                                            You can contact us directly, and we'll liaise with your broker to address the delay
                                            promptly.
                                            <br>
                                            <br>
                                            For more details on how we can assist you, contact <a
                                                href="">support@tradersunited.org.</a>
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
                                        Can I use your DRS service if my issue is with a platform not listed on your website?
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
                                            Yes, we assist with all brokers and platforms, even those not listed on our website.
                                            <br>
                                            <br>
                                            File your dispute with <a href="/dsad">TRU DRS</a> today to ensure a swift and
                                            impartial dispute resolution.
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
                                    src="https://promo.tradersunited.org/assets/dispute_images/fifth-section/faq-images/lutfiya.webp?v=5.0.0">
                                <div class="faq-send">
                                    <div class="faq-name"><span>Lutfiya Noor Syahirah,</span> Malacca, Malaysia</div>
                                    <div class="faq-comment">
                                        How do I know if my case is being handled fairly by your team?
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
                                            Our team ensures impartiality by acting as a neutral third-party, always keeping
                                            both parties' interests in mind while we mediate the dispute.
                                            <br>
                                            <br>
                                            Learn more about how we ensure information from third parties, visit our <a
                                                href="">privacy policy.</a>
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
                                    <div class="faq-comment">Do you have a time frame for resolving disputes?</div>
                                </div>
                            </button>
                            <div id="flush-4" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    <div class="faq-response faq-response-lg order-2 order-md-1" style="">
                                        <div class="faq-response-name">
                                            <span>TradersUnited</span>
                                        </div>
                                        <div class="faq-respponse-comment">It is imperative that each case be resolved within 24 hours. If, for any reason, the resolution takes longer, an email update outlining the specific reason, anticipated resolution date, and time should be sent out. <br><br> Learn more about the conditions of disputes we resolve on our <a href="">Terms of Use. </a>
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
                                    <div class="faq-comment">Is there a fee for using your dispute resolution system?</div>
                                </div>
                            </button>
                            <div id="flush-5" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    <div class="faq-response faq-response-lg order-2 order-md-1" style="">
                                        <div class="faq-response-name">
                                            <span>TradersUnited</span>
                                        </div>
                                        <div class="faq-respponse-comment">TradersUnited: Yes, our system is available to members. A basic membership starts at just $12 per year, giving you full access to our dispute resolution services. <br><br> Explore our membership plan <a href="">here</a> and choose one that's best for you.</div>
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
                                    <div class="faq-comment">What happens if the broker refuses to cooperate with your dispute resolution process?</div>
                                </div>
                            </button>
                            <div id="flush-6" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    <div class="faq-response faq-response-lg order-2 order-md-1" style="">
                                        <div class="faq-response-name">
                                            <span>TradersUnited</span>
                                        </div>
                                        <div class="faq-respponse-comment">
                                            We’ll escalate the matter and guide you through further actions, ensuring your case
                                            gets the attention it deserves.
                                            <br><br>
                                            For more details on how we can assist you, contact <a href="mailto:success@tradersunited.org?">support@tradersunited.org.</a>
                                        </div>
                                    </div>
                                    <img alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" class="faq-response-img order-1 order-md-2" src="https://promo.tradersunited.org/assets/dispute_images/fifth-section/logo.webp?v=5.0.0">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="fifth-section-show-more text-center mx-auto" onclick="toggleFAQ()">Show more</div>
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

    @include('components.rating-board.script.rating_color')
    @include('components.rating-board.script.search')
    @include('components.rating-board.script.fetch_companies')
    @include('components.rating-board.script.faq')
    @include('components.rating-board.script.add_company')

@endsection