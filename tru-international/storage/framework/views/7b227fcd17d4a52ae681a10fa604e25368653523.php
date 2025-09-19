 
<?php $__env->startSection('additional-head-content'); ?>
    <?php echo $__env->make('pages.components.pages.rating_css', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?> 
<?php $__env->startSection('content'); ?> 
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
                                <input type="search-input" class="rating-landing-section-search-input my-auto" id="search-input" placeholder="Search a Company..">
                                <div class="my-auto ms-auto">
                                    <button class="rating-landing-section-search-btn">Search</button>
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

        <section class="rating-second-section">
            <div class="rating-second-section-container row mx-auto">
                <div class="rating-second-section-first-div row">
                    <div class="rating-second-section-first-content d-flex col-12">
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
                    <div class="rating-second-section-second-content d-flex col-12">
                        <div class="me-auto d-flex">
                            <div class="row g-3 align-items-center">
                                <div class="col-auto">
                                    <label for="rating-search-show" class="col-form-label">Show:</label>
                                </div>
                                <div class="col-auto">
                                    <select id="rating-search-show" class="form-select rating-search-sort" aria-label="Default select example">
                                        <option selected>3</option>
                                        <option value="1">5</option>
                                        <option value="2">10</option>
                                        <option value="3">20</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="ms-auto d-flex">
                            <div class="row g-3 align-items-center">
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
                    </div>

                    <div class="rating-second-section-third-content d-flex col-12 my-2 row">
                        <div class="rating-second-section-third-content-item w-100 row col-12 my-3">
                            <div class="col-6 rating-second-section-third-content-item-header d-flex">
                                <div class="rating-second-section-third-content-item-header-img my-auto">
                                    <img width="175" height="175" src="" alt="" style="border-radius: 8px;border: 2px solid var(--subtle-light, #AFB1B6);">
                                </div>
                                <div class="rating-second-section-third-content-item-header-details my-auto">
                                    <div class="rating-second-section-third-content-item-Name">AvaTrade</div>
                                    <div class="rating-second-section-third-content-item-Rating">TRU Rating: <span style="color: #08C165;">9.92</span></div>
                                    <div class="rating-second-section-third-content-item-member-rating">Members Rating: <span style="color: #08C165;border: 1px solid #08C165;padding: 3px 10px;border-radius: 999px;">9.82</span></div>
                                    <div class="rating-second-section-third-content-item-organization-Rating">Organization Rating: <span style="color: #08C165;border: 1px solid #08C165;padding: 3px 10px;border-radius: 999px;">9.90</span></div>
                                    <div class="d-flex gap-2 mt-auto">
                                        <button class="rating-second-section-third-content-item-leave-review-btn">Leave Review</button>
                                        <button class="rating-second-section-third-content-item-read-review-btn">Read Review</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 rating-second-section-third-content-item-description">
                                <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="pills-overview-tab" data-bs-toggle="pill" data-bs-target="#pills-overview-id" type="button" role="tab" aria-controls="pills-overview-id" aria-selected="true">Overview</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="pills-legal-compliance-tab" data-bs-toggle="pill" data-bs-target="#pills-legal-compliance-id" type="button" role="tab" aria-controls="pills-legal-compliance-id" aria-selected="false">Legal & Compliance</button>
                                    </li>
                                </ul>
                                <div class="tab-content" id="pills-tabContent">
                                    <div class="tab-pane fade show active" id="pills-overview-id" role="tabpanel" aria-labelledby="pills-overview-tab" tabindex="0">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus ut nisl fringilla, at vehicula libero finibus. Phasellus congue, tortor in bibendum accumsan</div>
                                    <div class="tab-pane fade" id="pills-legal-compliance-id" role="tabpanel" aria-labelledby="pills-legal-compliance-tab" tabindex="0">...</div>
                                </div>
                            </div>
                        </div>

                        <div class="rating-second-section-third-content-item w-100 row col-12 my-3">
                            <div class="col-6 rating-second-section-third-content-item-header d-flex">
                                <div class="rating-second-section-third-content-item-header-img my-auto">
                                    <img width="175" height="175" src="" alt="" style="border-radius: 8px;border: 2px solid var(--subtle-light, #AFB1B6);">
                                </div>
                                <div class="rating-second-section-third-content-item-header-details my-auto">
                                    <div class="rating-second-section-third-content-item-Name">FXCM</div>
                                    <div class="rating-second-section-third-content-item-Rating">TRU Rating: <span style="color: #ffc107;">7.50</span></div>
                                    <div class="rating-second-section-third-content-item-member-rating">Members Rating: <span style="color: #ffc107;border: 1px solid #ffc107;padding: 3px 10px;border-radius: 999px;">6.82</span></div>
                                    <div class="rating-second-section-third-content-item-organization-Rating">Organization Rating: <span style="color:#ffc107;border: 1px solid #ffc107;padding: 3px 10px;border-radius: 999px;">7.00</span></div>
                                    <div class="d-flex gap-2 my-3">
                                        <button class="rating-second-section-third-content-item-leave-review-btn">Leave Review</button>
                                        <button class="rating-second-section-third-content-item-read-review-btn">Read Review</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 rating-second-section-third-content-item-description">
                                <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="pills-overview-tab" data-bs-toggle="pill" data-bs-target="#pills-overview-1" type="button" role="tab" aria-controls="pills-overview-1" aria-selected="true">Overview</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="pills-legal-compliance-tab" data-bs-toggle="pill" data-bs-target="#pills-legal-compliance-1" type="button" role="tab" aria-controls="pills-legal-compliance-1" aria-selected="false">Legal & Compliance</button>
                                    </li>
                                </ul>
                                <div class="tab-content" id="pills-tabContent">
                                    <div class="tab-pane fade show active" id="pills-overview-1" role="tabpanel" aria-labelledby="pills-overview-tab" tabindex="0">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus ut nisl fringilla, at vehicula libero finibus. Phasellus congue, tortor in bibendum accumsan</div>
                                    <div class="tab-pane fade" id="pills-legal-compliance-1" role="tabpanel" aria-labelledby="pills-legal-compliance-tab" tabindex="0">...</div>
                                </div>
                            </div>
                        </div>

                        <div class="rating-second-section-third-content-item w-100 row col-12 my-3">
                            <div class="col-6 rating-second-section-third-content-item-header d-flex">
                                <div class="rating-second-section-third-content-item-header-img my-auto">
                                    <img width="175" height="175" src="" alt="" style="border-radius: 8px;border: 2px solid var(--subtle-light, #AFB1B6);">
                                </div>
                                <div class="rating-second-section-third-content-item-header-details my-auto">
                                    <div class="rating-second-section-third-content-item-Name">ICMarkets</div>
                                    <div class="rating-second-section-third-content-item-Rating">TRU Rating: <span style="color: #dc3545;">4.30</span></div>
                                    <div class="rating-second-section-third-content-item-member-rating">Members Rating: <span style="color:#dc3545;border: 1px solid #dc3545;padding: 3px 10px;border-radius: 999px;">2.20</span></div>
                                    <div class="rating-second-section-third-content-item-organization-Rating">Organization Rating: <span style="color:#dc3545;border: 1px solid #dc3545;padding: 3px 10px;border-radius: 999px;">1.00</span></div>
                                    <div class="d-flex gap-2 my-3">
                                        <button class="rating-second-section-third-content-item-leave-review-btn">Leave Review</button>
                                        <button class="rating-second-section-third-content-item-read-review-btn">Read Review</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 rating-second-section-third-content-item-description">
                                <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="pills-overview-tab" data-bs-toggle="pill" data-bs-target="#pills-overview-2" type="button" role="tab" aria-controls="pills-overview-2" aria-selected="true">Overview</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="pills-legal-compliance-tab" data-bs-toggle="pill" data-bs-target="#pills-legal-compliance-2" type="button" role="tab" aria-controls="pills-legal-compliance-2" aria-selected="false">Legal & Compliance</button>
                                    </li>
                                </ul>
                                <div class="tab-content" id="pills-tabContent">
                                    <div class="tab-pane fade show active" id="pills-overview-2" role="tabpanel" aria-labelledby="pills-overview-tab" tabindex="0">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus ut nisl fringilla, at vehicula libero finibus. Phasellus congue, tortor in bibendum accumsan</div>
                                    <div class="tab-pane fade" id="pills-legal-compliance-2" role="tabpanel" aria-labelledby="pills-legal-compliance-tab" tabindex="0">...</div>
                                </div>
                            </div>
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
                                <a href="" class="mx-auto rating-third-section-first-content-btn">Add a Company</a>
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
        
        <!-- <div class="landing-page-section">        
            <div class="rating-board-title text-center m-auto">Ratings</div>
        </div>
        <div class="rating-board-sub-title text-center">Brokers and Service Providers</div>
        <div class="rating-board-table container">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th class="text-center py-4 px-4 align-content-center" scope="col" style="border-radius: 20px 0px 0px 0px;"> 
                            <input class="form-check-input table-head-form-check" type="checkbox" value="" id="flexCheckDefault">
                        </th>
                        <th class="text-center py-4 align-content-center" scope="col">Rank</th>
                        <th class="text-center py-4 align-content-center" scope="col">Company</th>
                        <th class="text-center py-4 align-content-center" scope="col">MCR</th>
                        <th class="text-center py-4 align-content-center" scope="col">COR</th>
                        <th class="text-center py-4 align-content-center" scope="col">Number of reviews</th>
                        <th class="text-center py-4 align-content-center" scope="col">Country of Registration</th>
                        <th class="text-center py-4 align-content-center" scope="col">Company Type</th>
                        <th class="text-center py-4 px-4 align-content-center" scope="col" style="border-radius: 0px 20px 0px 0px;">Rate</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-center align-content-center fw-bold">
                            <input class="form-check-input table-head-form-check" type="checkbox" value="" id="flexCheckDefault">
                        </td>
                        <td class="text-center align-content-center fw-bold">
                            <svg width="53" height="53" viewBox="0 0 53 53" fill="none" xmlns="http://www.w3.org/2000/svg"> 
                                <path d="M15.4583 46.375V41.9583H24.2917V35.1125C22.4882 34.7076 20.8783 33.9443 19.462 32.8225C18.0458 31.7006 17.0056 30.2924 16.3417 28.5979C13.5813 28.2667 11.2721 27.0617 9.41412 24.9829C7.55618 22.9041 6.62647 20.4654 6.625 17.6667V15.4583C6.625 14.2437 7.05783 13.2044 7.9235 12.3402C8.78917 11.476 9.82856 11.0431 11.0417 11.0417H15.4583V6.625H37.5417V11.0417H41.9583C43.1729 11.0417 44.213 11.4745 45.0787 12.3402C45.9444 13.2058 46.3765 14.2452 46.375 15.4583V17.6667C46.375 20.4639 45.4453 22.9026 43.5859 24.9829C41.7265 27.0631 39.4173 28.2681 36.6583 28.5979C35.9958 30.291 34.9564 31.6992 33.5402 32.8225C32.1239 33.9458 30.5133 34.7091 28.7083 35.1125V41.9583H37.5417V46.375H15.4583ZM15.4583 23.85V15.4583H11.0417V17.6667C11.0417 19.0653 11.4465 20.3262 12.2563 21.4495C13.066 22.5728 14.1333 23.373 15.4583 23.85ZM37.5417 23.85C38.8667 23.3715 39.934 22.5706 40.7438 21.4473C41.5535 20.324 41.9583 19.0638 41.9583 17.6667V15.4583H37.5417V23.85Z" fill="#FFD233"/> 
                                <path d="M26.3246 26V19.736C25.9286 20.156 25.3286 20.36 24.5006 20.36V18.92C25.4726 18.812 26.0486 18.428 26.3246 17.6H28.0766V26H26.3246Z" fill="#414141"/> 
                            </svg>
                        </td>
                        <td class="text-center align-content-center fw-bold">FXCL Markets Ltd.</td>
                        <td class="text-center align-content-center fw-bold">9.8</td>
                        <td class="text-center align-content-center"><button class="first-discover-table w-100">Discover</button></td>
                        <td class="text-center align-content-center fw-bold">214k</td>
                        <td class="text-center align-content-center fw-bold">Canada</td>
                        <td class="text-center align-content-center fw-bold">Brokage</td>
                        <td class="text-center align-content-center fw-bold">9.7</td>
                    </tr>
                    <tr>
                        <td class="text-center align-content-center">
                            <input class="form-check-input table-head-form-check" type="checkbox" value="" id="flexCheckDefault">
                        </td>
                        <td class="text-center align-content-center">
                            <svg width="53" height="53" viewBox="0 0 53 53" fill="none" xmlns="http://www.w3.org/2000/svg"> 
                                <path d="M15.4583 46.375V41.9583H24.2917V35.1125C22.4882 34.7076 20.8783 33.9443 19.462 32.8225C18.0458 31.7006 17.0056 30.2924 16.3417 28.5979C13.5813 28.2667 11.2721 27.0617 9.41412 24.9829C7.55618 22.9041 6.62647 20.4654 6.625 17.6667V15.4583C6.625 14.2437 7.05783 13.2044 7.9235 12.3402C8.78917 11.476 9.82856 11.0431 11.0417 11.0417H15.4583V6.625H37.5417V11.0417H41.9583C43.1729 11.0417 44.213 11.4745 45.0787 12.3402C45.9444 13.2058 46.3765 14.2452 46.375 15.4583V17.6667C46.375 20.4639 45.4453 22.9026 43.5859 24.9829C41.7265 27.0631 39.4173 28.2681 36.6583 28.5979C35.9958 30.291 34.9564 31.6992 33.5402 32.8225C32.1239 33.9458 30.5133 34.7091 28.7083 35.1125V41.9583H37.5417V46.375H15.4583ZM15.4583 23.85V15.4583H11.0417V17.6667C11.0417 19.0653 11.4465 20.3262 12.2563 21.4495C13.066 22.5728 14.1333 23.373 15.4583 23.85ZM37.5417 23.85C38.8667 23.3715 39.934 22.5706 40.7438 21.4473C41.5535 20.324 41.9583 19.0638 41.9583 17.6667V15.4583H37.5417V23.85Z" fill="#ADADAD"/> 
                                <path d="M23.5054 26V25.604C23.5054 24.008 23.9614 23.036 25.7134 21.992L26.0854 21.776C27.2374 21.14 27.6454 20.876 27.7054 20.012C27.7054 19.28 27.1654 18.98 26.5294 18.98C25.8214 18.98 25.3174 19.4 25.3174 20.276V20.444H23.6254V20.204C23.6254 18.608 24.5854 17.492 26.5534 17.492C28.4134 17.492 29.4574 18.464 29.4574 19.952C29.4574 20.96 28.9294 21.68 28.3414 22.1C28.0414 22.316 27.6574 22.556 27.1654 22.832C25.9534 23.54 25.5094 23.984 25.5094 24.512V24.548H29.4334V26H23.5054Z" fill="#414141"/> 
                            </svg>
                        </td>
                        <td class="text-center align-content-center fw-bold">Etoro</td>
                        <td class="text-center align-content-center fw-bold">9.1</td>
                        <td class="text-center align-content-center">
                            <button class="discover-table w-100">Discover</button>
                        </td>
                        <td class="text-center align-content-center fw-bold">159k</td>
                        <td class="text-center align-content-center fw-bold">Zimbabwe</td>
                        <td class="text-center align-content-center fw-bold">Brokage</td>
                        <td class="text-center align-content-center fw-bold">9.3</td>
                    </tr>
                    <tr>
                        <td class="text-center align-content-center">
                            <input class="form-check-input table-head-form-check" type="checkbox" value="" id="flexCheckDefault">
                        </td>
                        <td class="text-center align-content-center">
                            <svg width="53" height="53" viewBox="0 0 53 53" fill="none" xmlns="http://www.w3.org/2000/svg"> 
                                <path d="M15.4583 46.375V41.9583H24.2917V35.1125C22.4882 34.7076 20.8783 33.9443 19.462 32.8225C18.0458 31.7006 17.0056 30.2924 16.3417 28.5979C13.5813 28.2667 11.2721 27.0617 9.41412 24.9829C7.55618 22.9041 6.62647 20.4654 6.625 17.6667V15.4583C6.625 14.2437 7.05783 13.2044 7.9235 12.3402C8.78917 11.476 9.82856 11.0431 11.0417 11.0417H15.4583V6.625H37.5417V11.0417H41.9583C43.1729 11.0417 44.213 11.4745 45.0787 12.3402C45.9444 13.2058 46.3765 14.2452 46.375 15.4583V17.6667C46.375 20.4639 45.4453 22.9026 43.5859 24.9829C41.7265 27.0631 39.4173 28.2681 36.6583 28.5979C35.9958 30.291 34.9564 31.6992 33.5402 32.8225C32.1239 33.9458 30.5133 34.7091 28.7083 35.1125V41.9583H37.5417V46.375H15.4583ZM15.4583 23.85V15.4583H11.0417V17.6667C11.0417 19.0653 11.4465 20.3262 12.2563 21.4495C13.066 22.5728 14.1333 23.373 15.4583 23.85ZM37.5417 23.85C38.8667 23.3715 39.934 22.5706 40.7438 21.4473C41.5535 20.324 41.9583 19.0638 41.9583 17.6667V15.4583H37.5417V23.85Z" fill="#D59A20"/> 
                                <path d="M25.9119 26.12C23.8119 26.12 22.7919 24.98 22.8039 23.144H24.4599C24.4719 24.188 25.1079 24.644 25.9719 24.644C26.7759 24.644 27.4239 24.236 27.4239 23.456C27.4239 22.748 26.9319 22.28 25.8399 22.28H25.3479V21.02H25.7679C26.6919 21.02 27.1479 20.684 27.1479 20C27.1479 19.328 26.6559 18.992 25.9839 18.992C25.2759 18.992 24.7239 19.388 24.7119 20.336H23.0799C23.0799 18.548 24.1119 17.492 26.0199 17.492C27.7479 17.492 28.8519 18.38 28.8519 19.7C28.8519 20.72 28.2039 21.356 27.4839 21.536C28.1679 21.608 29.1999 22.196 29.1999 23.564C29.1999 25.052 27.9159 26.12 25.9119 26.12Z" fill="#414141"/> 
                            </svg>
                        </td>
                        <td class="text-center align-content-center fw-bold">AvaTrade</td>
                        <td class="text-center align-content-center fw-bold">8.9</td>
                        <td class="text-center align-content-center">
                            <button class="discover-table w-100">Discover</button>
                        </td>
                        <td class="text-center align-content-center fw-bold">210k</td>
                        <td class="text-center align-content-center fw-bold">France</td>
                        <td class="text-center align-content-center fw-bold">Brokage</td>
                        <td class="text-center align-content-center fw-bold">9.1</td>
                    </tr>
                    <tr>
                        <td class="text-center align-content-center">
                            <input class="form-check-input table-head-form-check" type="checkbox" value="" id="flexCheckDefault">
                        </td>
                        <td class="text-center align-content-center fw-bold">4</td>
                        <td class="text-center align-content-center fw-bold">FxPro</td>
                        <td class="text-center align-content-center fw-bold">8.5</td>
                        <td class="text-center align-content-center">
                            <button class="discover-table w-100">Discover</button>
                        </td>
                        <td class="text-center align-content-center fw-bold">198k</td>
                        <td class="text-center align-content-center fw-bold">New York</td>
                        <td class="text-center align-content-center fw-bold">Brokage</td>
                        <td class="text-center align-content-center fw-bold">8.7</td>
                    </tr>
                    <tr>
                        <td class="text-center align-content-center">
                            <input class="form-check-input table-head-form-check" type="checkbox" value="" id="flexCheckDefault">
                        </td>
                        <td class="text-center align-content-center fw-bold">5</td>
                        <td class="text-center align-content-center fw-bold">ICMarkets</td>
                        <td class="text-center align-content-center fw-bold">8.0</td>
                        <td class="text-center align-content-center">
                            <button class="discover-table w-100">Discover</button>
                        </td>
                        <td class="text-center align-content-center fw-bold">145k</td>
                        <td class="text-center align-content-center fw-bold">New York</td>
                        <td class="text-center align-content-center fw-bold">Brokage</td>
                        <td class="text-center align-content-center fw-bold">8.3</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="text-center">
            <button class="view-full-rating-board-btn">View Full Rating Board</button>
        </div>
        <style>
            .rating-guide-section-container {
                max-width: 1024px;
                padding: 0px 12px;
            }
            .rating-guide-section-first-content-title {
                font-size: 56px;
                font-style: normal;
                font-weight: 700;
                line-height: normal;
                font-family: "Schibsted Grotesk", sans-serif;
                color: #E7AA2E;
            }
            .rating-guide-section-first-content-title span {
                color: #414141;
            }
            .rating-guide-section-first-content-description {
                font-size: 13px;
                font-style: normal;
                font-weight: 400;
                line-height: 24px;
                font-family: "Schibsted Grotesk", sans-serif;
                color: #414141;
            }
            .rating-guide-section-third-content-title {
                font-size: 29px;
                font-style: normal;
                font-weight: 700;
                line-height: normal;
                font-family: "Schibsted Grotesk", sans-serif;
                color: #414141;
            }
            .rating-guide-section-third-content-btn {
                border: none;
                border-radius: 19px;
                background: #E7AA2E;
                color: #fff;
                padding: 0px 42px;
                font-size: 18px;
                font-style: normal;
                font-weight: 700;
                line-height: normal;
                font-family: "Schibsted Grotesk", sans-serif;
                height: 36px;
            }
            @media (max-width: 768px){
                .rating-guide-section-first-content-title{font-size: 42px;}
            }
            .rating-guide-section-first-content-title
            @media (max-width: 450px){
                .rating-guide-section-first-content-img img{width: 100%;}
            }
        </style>
        <section id="rating-guide-section" class="rating-guide-section">
            <div class="rating-guide-section-container row mx-auto">
                <div class="rating-guide-section-first-div row mb-3 mb-md-5">
                    <div class="rating-guide-section-first-content d-flex col-12 col-lg-7 order-2 order-lg-1">
                        <div class="my-auto w-100">
                            <div class="rating-guide-section-first-content-title my-3 text-center text-lg-start">
                                Rating Guide <span>Section</span>
                            </div>
                            <div class="rating-guide-section-first-content-description text-center text-lg-start">
                                Our rating system employs a 10-point scale and is engineered to adapt to a continually evolving competitive landscape <br>
                                To safeguard the objectivity of the ratings, our assessment process is rooted in impact analysis questionnaires
                            </div>
                        </div>
                    </div>
                    <div class="rating-guide-section-second-content d-flex col-12 col-lg-5 order-1 order-lg-2">
                        <div class="m-auto ms-lg-auto">
                            <div class="rating-guide-section-first-content-img">
                                <img title="" alt="" width="369" loading="lazy" decoding="async" src="<?php echo e(asset ('assets/images/rating-images/rating-img.webp')); ?>" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-flex flex-column flex-md-row mb-3">
                    <div class="rating-guide-section-third-content-title text-center text-md-start mb-3">
                        How companies are rated?
                    </div>
                    <button class="rating-guide-section-third-content-btn align-self-center ms-md-auto">More info</button>
                </div>

                <div class="d-flex flex-column flex-md-row">
                    <div class="rating-guide-section-third-content-title text-center text-md-start mb-3">
                        How would you rate your broker?
                    </div>
                    <button class="rating-guide-section-third-content-btn align-self-center ms-md-auto">Rate now</button>
                </div>
            </div>
        </section> -->
    </div>

    
    <script>
        function toggleFAQ(){var hiddenElements=document.querySelectorAll('.faq-hidden');var showMoreButton=document.querySelector('.fifth-section-show-more');hiddenElements.forEach(function(element){if(element.style.display==='none'||element.style.display===''){element.style.display='block';showMoreButton.textContent='Show less'}else{element.style.display='none';showMoreButton.textContent='Show more'}})}
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('header.subpage', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\IT-PC\Desktop\james - TRU\tru-international\Website - Test\tru-international\resources\views/pages/rating.blade.php ENDPATH**/ ?>