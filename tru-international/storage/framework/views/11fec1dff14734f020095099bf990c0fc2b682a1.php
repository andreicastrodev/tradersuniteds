 
<?php $__env->startSection('additional-head-content'); ?>
    <?php echo $__env->make('pages.components.pages.rating_css', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    
<?php $__env->stopSection(); ?> 
<?php $__env->startSection('content'); ?> 
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <script src="https://cdn.jsdelivr.net/npm/fuse.js@6.6.2"></script>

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
    </div>

    <section class="rating-second-section" id="listofcompany">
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
    </section>

    <!-- <section class="rating-second-section d-none" id="companySection">
        <div class="rating-second-section-container row mx-auto">
            <div class="rating-second-section-first-div row">
                <div class="rating-second-section-content-title" id="search-company-result-text">Search Result: <span>“Ava”</span></div>
                <div class="rating-second-section-third-content-search col-12 my-2 row">
                    <div class="rating-second-section-third-content-search-item w-100 row col-12 my-3">
                        <div class="col-6 rating-second-section-third-content-search-item-header d-flex">
                            <div class="rating-second-section-third-content-item-header-img my-auto d-flex" style="border-radius: 8px;border: 2px solid var(--subtle-light, #AFB1B6);padding:12px;width: 150px;height:150px;">
                                <img class="w-100 m-auto" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS63K3Mjewsq_bgp_wgC3Gs1-TYZVDhWwy3zQ&s" alt="">
                            </div>
                            <div class="rating-second-section-third-content-search-item-header-details my-auto">
                                <div class="rating-second-section-third-content-search-item-Name">AvaTrade</div>
                                <div class="rating-second-section-third-content-search-item-Rating">TRU Rating: 
                                </div>
                                <div class="rating-second-section-third-content-search-item-member-rating">Members Rating: 
                                </div>
                                <div class="rating-second-section-third-content-search-item-organization-Rating">Organization Rating: 
                                </div>
                                <div class="d-flex gap-2 mt-auto">
                                    <button class="rating-second-section-third-content-search-item-leave-review-btn">Leave Review</button>
                                    <button class="rating-second-section-third-content-search-item-read-review-btn">Read Review</button>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 rating-second-section-third-content-search-item-description">
                            <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="pills-overview-tab" data-bs-toggle="pill" data-bs-target="#pills-overview-id" type="button" role="tab" aria-controls="pills-overview-id" aria-selected="true">Overview</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="pills-legal-compliance-tab" data-bs-toggle="pill" data-bs-target="#pills-legal-compliance-id" type="button" role="tab" aria-controls="pills-legal-compliance-id" aria-selected="false">Legal & Compliance</button>
                                </li>
                            </ul>
                            <div class="tab-content" id="pills-tabContent">
                                <div class="tab-pane fade show active" id="pills-overview-id" role="tabpanel" aria-labelledby="pills-overview-tab" tabindex="0">blank...</div>
                                <div class="tab-pane fade" id="pills-legal-compliance-id" role="tabpanel" aria-labelledby="pills-legal-compliance-tab" tabindex="0">...</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="rating-second-section-second-div">
                <div class="rating-second-section-second-div-content row">
                    <div class="rating-second-section-content-title" id="company">Similar Companies</div>
                    <div class="rating-second-section-second-div-content-company-list col-8" id="companyList">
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

                                <div class="d-flex">
                                    <select class="form-select rating-search-category" aria-label="Default select example">
                                        <option selected>Regulatory Body</option>
                                        <option value="1">One</option>
                                        <option value="2">Two</option>
                                        <option value="3">Three</option>
                                    </select>
                                </div>

                                <div class="d-flex">
                                    <select class="form-select  rating-search-category" aria-label="Default select example">
                                        <option selected>Assest Classess Available</option>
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
                </div>

                <nav class="mx-auto mt-3 d-flex" aria-label="..." id="paginationWrapperContainer">
                    <div id="companyRange" class=" my-auto text-muted small"></div> 
                    <nav class="m-auto" id="paginationWrapper"></nav>
                </nav>
            </div>
        </div>

    </section> -->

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
                <div class="rating-fourth-section-first-content col-7 d-flex">
                    <div class="my-auto">
                        <h1 class="rating-fourth-section-first-content-title">TRU Rating Methodology</h1>
                        <div class="rating-fourth-section-content-description">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus ut nisl fringilla, at vehicula libero finibus. Phasellus congue, tortor in bibendum    
                        </div>   
                        <div class="d-flex">
                            <a href="" class="rating-third-section-first-content-btn">Learn More</a>
                        </div>
                    </div>      
                </div>
                <div class="rating-fourth-section-second-content d-flex col-5">
                    <div class="rating-fourth-section-second-content-img my-auto">
                        <img width="350" height="350" src="" alt="">
                    </div>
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
                <div class="accordion accordion-flush mx-auto" id="accordionFlushExample">
                    <div class="accordion-item">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-1" aria-expanded="false" aria-controls="flush-1">
                            <img class="faq-profiles" alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" src="https://promo.tradersunited.org/assets/dispute_images/fifth-section/faq-images/sariwati.webp?v=5.0.0">
                            <div class="faq-send">
                                <div class="faq-name"><span>Sariwati Yuliana Damanyanti,</span> Jakarta, Indonesia</div>
                                <div class="faq-comment">
                                    What should I do if my dispute involves a delay in withdrawals? 
                                </div>
                            </div>
                        </button>
                        <div id="flush-1" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                            <div class="accordion-body d-flex">
                                <div class="faq-response faq-response-lg order-2 order-md-1" style="">
                                    <div class="faq-response-name">
                                        <span>TradersUnited</span>
                                    </div>
                                    <div class="faq-respponse-comment ">
                                        You can contact us directly, and we'll liaise with your broker to address the delay promptly. 
                                        <br>
                                        <br>
                                        For more details on how we can assist you, contact <a href="">support@tradersunited.org.</a>  
                                    </div>
                                </div>
                                <img alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" class="faq-response-img order-1 order-md-2" src="https://promo.tradersunited.org/assets/dispute_images/fifth-section/logo.webp?v=5.0.0">
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item" data-aos="fade-right" data-aos-duration="1000">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-2" aria-expanded="false" aria-controls="flush-1">
                        <img class="faq-profiles" alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" src="https://promo.tradersunited.org/assets/dispute_images/fifth-section/faq-images/renzo.webp?v=5.0.0">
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
                                        File your dispute with <a href="/dsad">TRU DRS</a> today to ensure a swift and impartial dispute resolution. 
                                    </div>
                                </div>
                                <img alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" class="faq-response-img order-1 order-md-2" src="https://promo.tradersunited.org/assets/dispute_images/fifth-section/logo.webp?v=5.0.0">
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item" data-aos="fade-right" data-aos-duration="1000">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-3" aria-expanded="false" aria-controls="flush-1">
                        <img class="faq-profiles" alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" src="https://promo.tradersunited.org/assets/dispute_images/fifth-section/faq-images/lutfiya.webp?v=5.0.0">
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
                                        Our team ensures impartiality by acting as a neutral third-party, always keeping both parties' interests in mind while we mediate the dispute.  
                                        <br>
                                        <br>
                                        Learn more about how we ensure information from third parties, visit our <a href="">privacy policy.</a>
                                    </div>
                                </div>
                                <img alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" class="faq-response-img order-1 order-md-2" src="https://promo.tradersunited.org/assets/dispute_images/fifth-section/logo.webp?v=5.0.0">
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item faq-hidden" data-aos="fade-right" data-aos-duration="1000">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-4" aria-expanded="false" aria-controls="flush-1">
                        <img class="faq-profiles" alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" src="https://promo.tradersunited.org/assets/dispute_images/fifth-section/faq-images/sipho.webp?v=5.0.0">
                            <div class="faq-send">
                                <div class="faq-name"><span>Sipho Lerumo Mokgadi,</span> Cape Town, South Africa</div>
                                <div class="faq-comment">
                                    Do you have a time frame for resolving disputes?  
                                </div>
                            </div>
                        </button>
                        <div id="flush-4" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                            <div class="accordion-body">
                                <div class="faq-response faq-response-lg order-2 order-md-1" style="">
                                    <div class="faq-response-name">
                                        <span>TradersUnited</span>
                                    </div>
                                    <div class="faq-respponse-comment">
                                        It is imperative that each case be resolved within 24 hours. If, for any reason, the resolution takes longer, an email update outlining the specific reason, anticipated resolution date, and time should be sent out.   
                                        <br>
                                        <br> Learn more about the conditions of disputes we resolve on our <a href="">Terms of Use.  </a>
                                    </div>
                                </div>
                                <img alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" class="faq-response-img order-1 order-md-2" src="https://promo.tradersunited.org/assets/dispute_images/fifth-section/logo.webp?v=5.0.0">
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item faq-hidden" data-aos="fade-right" data-aos-duration="1000">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-5" aria-expanded="false" aria-controls="flush-1">
                        <img class="faq-profiles" alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" src="https://promo.tradersunited.org/assets/dispute_images/fifth-section/faq-images/dalisay.webp?v=5.0.0">
                            <div class="faq-send">
                                <div class="faq-name"><span>Dalisay Quimpo Lagdameo,</span> Quezon City, Philippines</div>
                                <div class="faq-comment">
                                    Is there a fee for using your dispute resolution system?
                                </div>
                            </div>
                        </button>
                        <div id="flush-5" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                            <div class="accordion-body">
                                <div class="faq-response faq-response-lg order-2 order-md-1" style="">
                                    <div class="faq-response-name">
                                        <span>TradersUnited</span>
                                    </div>
                                    <div class="faq-respponse-comment">
                                        TradersUnited: Yes, our system is available to members. A basic membership starts at just $12 per year, giving you full access to our dispute resolution services.  
                                        <br>
                                        <br> Explore our membership plan <a href="">here</a> and choose one that's best for you.  
                                    </div>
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
                                <div class="faq-comment">
                                    What happens if the broker refuses to cooperate with your dispute resolution process?
                                </div>
                            </div>
                        </button>
                        <div id="flush-6" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                            <div class="accordion-body">
                                <div class="faq-response faq-response-lg order-2 order-md-1" style="">
                                    <div class="faq-response-name">
                                        <span>TradersUnited</span>
                                    </div>
                                    <div class="faq-respponse-comment">
                                        We’ll escalate the matter and guide you through further actions, ensuring your case gets the attention it deserves.  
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
        <div class="rating-sixth-section-container row mx-auto">
            <div class="rating-sixth-section-first-div row">
                <div class="rating-sixth-section-second-content d-flex col-5">
                    <div class="rating-sixth-section-second-content-img my-auto">
                        <img width="350" height="350" src="" alt="">
                    </div>
                </div>
                <div class="rating-sixth-section-first-content col-7 d-flex">
                    <div class="my-auto">
                        <h1 class="rating-sixth-section-first-content-title">Your voice matters</h1>
                        <div class="rating-sixth-section-content-description">
                            And you experience empowers traders worldwide to make better decisions.
                        </div>   
                        <div class="d-flex">
                            <a href="" class="rating-third-section-first-content-btn">Learn More</a>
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

            // const companyHeader = document.querySelector('.rating-second-section-third-content-search');
            // const listSection = document.getElementById('listofcompany');
            // const companySection = document.getElementById('companySection');

            // const urlParams = new URLSearchParams(window.location.search);
            // const searchQuery = urlParams.get('query');

            // if (searchQuery) {
            //     // If there is a query parameter
            //     listSection.classList.add('d-none');
            //     companySection.classList.remove('d-none');
            // } else {
            //     // If URL is just /rating
            //     listSection.classList.remove('d-none');
            //     companySection.classList.add('d-none');
            // }



            // const ITEMS_PER_PAGE = 10;
            // let currentPage = 1;
            // let companies = [];
            // let filteredCompanies = []; // 👈 For search results

            // const container = document.getElementById('companyList');
            // const pagination = document.getElementById('paginationWrapper');
            // const rangeDisplay = document.getElementById('companyRange');

            // function renderCompanies(data, page = 1) {
            //     container.innerHTML = '';
            //     const start = (page - 1) * ITEMS_PER_PAGE;
            //     const end = start + ITEMS_PER_PAGE;
            //     const paginated = data.slice(start, end);

            //     paginated.forEach(company => {
            //         const div = document.createElement('div');
            //         div.className = 'rating-second-section-second-div-content-company d-flex mb-3';

            //         const imgDiv = document.createElement('div');
            //         imgDiv.className = 'rating-second-section-second-div-content-company-img-div d-flex';
                   

            //         if (company.company_img) {
            //             imgDiv.innerHTML = `<img width="75" class="m-auto" src="${company.company_img}" alt="">`;
            //         } else {
            //             imgDiv.style.background = '#EFEFF0';
            //             imgDiv.innerHTML = `<svg class="my-auto" width="75" height="75" fill="#000000" viewBox="-12 -12 48.00 48.00" xmlns="http://www.w3.org/2000/svg">
            //                 <path d="M22,7H13V2a1,1,0,0,0-1-1H2A1,1,0,0,0,1,2V22a1,1,0,0,0,1,1H22a1,1,0,0,0,1-1V8A1,1,0,0,0,22,7ZM11,13H3V11h8Zm0-5V9H3V7h8ZM3,15h8v2H3ZM11,3V5H3V3ZM3,19h8v2H3Zm18,2H13V9h8Zm-5-5H14V14h2Zm0,4H14V18h2Zm4-4H18V14h2Zm-4-4H14V10h2Zm4,0H18V10h2Zm0,8H18V18h2Z"></path>
            //             </svg>`;
            //         }

            //         const detailsDiv = document.createElement('div');
            //         detailsDiv.className = 'rating-second-section-second-div-content-company-details my-auto ms-3';
            //         detailsDiv.innerHTML = `
            //             <div class="rating-second-section-third-content-item-Name">${company.company_name}</div>
            //             <div class="rating-second-section-third-content-item-website">${company.company_website}</div>
            //             ${company.company_location ? `<div class="rating-second-section-third-content-item-location">${company.company_location}</div>` : ''}
            //         `;

            //         div.appendChild(imgDiv);
            //         div.appendChild(detailsDiv);
            //         container.appendChild(div);
            //     });
            // }

            // function renderPagination(data) {
            //     const totalItems = data.length;
            //     const totalPages = Math.ceil(totalItems / ITEMS_PER_PAGE);
            //     pagination.innerHTML = '';

            //     const start = (currentPage - 1) * ITEMS_PER_PAGE + 1;
            //     const end = Math.min(currentPage * ITEMS_PER_PAGE, totalItems);
            //     rangeDisplay.textContent = `Companies (${start} - ${end})`;

            //     let ul = document.createElement('ul');
            //     ul.className = 'pagination';

            //     const prev = document.createElement('li');
            //     prev.className = `page-item ${currentPage === 1 ? 'disabled' : ''}`;
            //     prev.innerHTML = `<a class="page-link">Previous</a>`;
            //     prev.onclick = () => {
            //         if (currentPage > 1) {
            //             currentPage--;
            //             renderCompanies(data, currentPage);
            //             renderPagination(data);
            //             scrollToCompanySection();
            //         }
            //     };
            //     ul.appendChild(prev);

            //     for (let i = 1; i <= totalPages; i++) {
            //         const li = document.createElement('li');
            //         li.className = `page-item ${i === currentPage ? 'active' : ''}`;
            //         li.innerHTML = `<a class="page-link">${i}</a>`;
            //         li.onclick = () => {
            //             currentPage = i;
            //             renderCompanies(data, currentPage);
            //             renderPagination(data);
            //             scrollToCompanySection();
            //         };
            //         ul.appendChild(li);
            //     }

            //     const next = document.createElement('li');
            //     next.className = `page-item ${currentPage === totalPages ? 'disabled' : ''}`;
            //     next.innerHTML = `<a class="page-link">Next</a>`;
            //     next.onclick = () => {
            //         if (currentPage < totalPages) {
            //             currentPage++;
            //             renderCompanies(data, currentPage);
            //             renderPagination(data);
            //             scrollToCompanySection();
            //         }
            //     };
            //     ul.appendChild(next);

            //     pagination.appendChild(ul);
            // }

            // document.getElementById('search-button').addEventListener('click', function () {
            //     const query = document.getElementById('search-company').value.trim();

            //     if (query !== '') {
            //         const encodedQuery = encodeURIComponent(query);
            //         window.location.href = `/rating/?query=${encodedQuery}`;
            //     } else {
            //          window.location.href = `/rating`;
            //     }
            // });

            const companyDiv = document.querySelector('.rating-second-section-first-div');

            fetch('/get-all-company')
                .then(res => res.json())
                .then(data => {
                    const companies = data.data;

                    // Sort by highest TRU rating (descending)
                    companies.sort((a, b) => {
                        // Parse as float; treat null or empty as 0 for comparison
                        const ratingA = parseFloat(a.company_tru_rating) || 0;
                        const ratingB = parseFloat(b.company_tru_rating) || 0;
                        return ratingB - ratingA;
                    });

                    console.log(companies);

                    // Clear existing HTML
                    companyDiv.innerHTML = '';

                    companies.forEach(company => {

                        const companyHTML = `
                        <div class="rating-second-section-third-content-search-item w-100 row col-12 my-3">
                            <div class="col-6 rating-second-section-third-content-search-item-header d-flex">
                                <div class="rating-second-section-third-content-search-item-header-img my-auto d-flex" style="border-radius: 8px;border: 2px solid var(--subtle-light, #AFB1B6);padding:12px;width: 150px;height:150px;">
                                    ${company.company_img ? `<img src="${company.company_img}" class="w-100 my-auto" alt="${company.company_name} logo">` : `
                                    <svg width="150" height="150" class="w-100 my-auto" fill="#000000" viewBox="-12 -12 48.00 48.00" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M22,7H13V2a1,1,0,0,0-1-1H2A1,1,0,0,0,1,2V22a1,1,0,0,0,1,1H22a1,1,0,0,0,1-1V8A1,1,0,0,0,22,7ZM11,13H3V11h8Zm0-5V9H3V7h8ZM3,15h8v2H3ZM11,3V5H3V3ZM3,19h8v2H3Zm18,2H13V9h8Zm-5-5H14V14h2Zm0,4H14V18h2Zm4-4H18V14h2Zm-4-4H14V10h2Zm4,0H18V10h2Zm0,8H18V18h2Z"></path>
                                    </svg>`}
                                </div>
                                <div class="rating-second-section-third-content-search-item-header-details my-auto">
                                    <div class="rating-second-section-third-content-search-item-Name">${company.company_name}</div>
                                    <div class="rating-second-section-third-content-item-Rating">TRU Rating: 
                                        <span style="color: #06E173;">${company.company_tru_rating || 'N/A'}</span>
                                    </div>
                                    <div class="rating-second-section-third-content-item-member-rating">Members Rating: 
                                        <span style="font-size:16.5px;border-radius: 8px;color: #06E173;border: 1px solid #06E173;padding: 3px 10px;">${company.company_mcr_rating || 'N/A'}</span>
                                    </div>
                                    <div class="rating-second-section-third-content-item-organization-Rating">Organization Rating: 
                                        <span style="font-size:16.5px;border-radius: 8px;color: #06E173;border: 1px solid #06E173;padding: 3px 10px;">${company.company_cor_rating || 'N/A'}</span>
                                    </div>
                                    <a href="/rating/${company.company_directory}/review" class="rating-second-section-third-content-item-leave-review-btn">Leave Review</a>
                                    <a href="/rating/${company.company_directory}" class="rating-second-section-third-content-item-read-review-btn">Read Review</a>
                                </div>
                            </div>
                            <div class="col-6 rating-second-section-third-content-search-item-description">
                                <ul class="nav nav-pills mb-3" id="pills-tab-${company.id}" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="pills-overview-tab-${company.id}" data-bs-toggle="pill" data-bs-target="#pills-overview-${company.id}" type="button" role="tab" aria-controls="pills-overview-${company.id}" aria-selected="true">Overview</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="pills-legal-compliance-tab-${company.id}" data-bs-toggle="pill" data-bs-target="#pills-legal-compliance-${company.id}" type="button" role="tab" aria-controls="pills-legal-compliance-${company.id}" aria-selected="false">Legal & Compliance</button>
                                    </li>
                                </ul>
                                <div class="tab-content" id="pills-tabContent-${company.id}">
                                    <div class="tab-pane fade show active" id="pills-overview-${company.id}" role="tabpanel" aria-labelledby="pills-overview-tab-${company.id}" tabindex="0">
                                        <div class="overview-content">
                                            ${company.company_overview || 'No overview provided.'}
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="pills-legal-compliance-${company.id}" role="tabpanel" aria-labelledby="pills-legal-compliance-tab-${company.id}" tabindex="0">
                                        <div class="overview-content">
                                            ...
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>`;

                        companyDiv.insertAdjacentHTML('beforeend', companyHTML);
                    });
                })
                .catch(err => {
                    console.error('Error fetching companies:', err);
                });

        });

        
        function getRatingColor(rating) {
            rating = parseFloat(rating);
            if (isNaN(rating)) return '#ccc'; // default grey if N/A

            if (rating >= 7 && rating <= 9) return '#06E173';
            if (rating >= 5 && rating <= 6) return '#97E909';
            if (rating >= 3 && rating <= 4) return '#FFC400';
            if (rating >= 1 && rating <= 2) return '#ff3722';

            return '#ccc'; // default for any out-of-range value
        }

        // function scrollToCompanySection() {
        //     lenis.scrollTo('#companySection', {
        //         offset: -100,
        //         immediate: true // ✅ disables animation
        //     });
        // }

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
        
        function toggleFAQ(){var hiddenElements=document.querySelectorAll('.faq-hidden');var showMoreButton=document.querySelector('.fifth-section-show-more');hiddenElements.forEach(function(element){if(element.style.display==='none'||element.style.display===''){element.style.display='block';showMoreButton.textContent='Show less'}else{element.style.display='none';showMoreButton.textContent='Show more'}})}
    </script>


<?php $__env->stopSection(); ?>

<?php echo $__env->make('header.subpage', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Support Manager\Desktop\james - TRU\tru-international\Website - Test\tru-international\resources\views/pages/rating.blade.php ENDPATH**/ ?>