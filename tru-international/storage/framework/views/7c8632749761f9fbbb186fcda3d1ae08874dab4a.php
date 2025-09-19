 
<?php $__env->startSection('additional-head-content'); ?>
    <link rel="preload" as="image" href="<?php echo e(asset('assets/images/CT-images/landing-section/picture.webp')); ?>">
    <link rel="preload" as="image" href="<?php echo e(asset('assets/images/CT-images/second-section/second-section-img-new.webp')); ?>?v=1.0.1">
    <link rel="preload" as="image" href="<?php echo e(asset('assets/images/CT-images/second-section/second-section-message.webp')); ?>">
    <link rel="preload" as="image" href="<?php echo e(asset('assets/images/CT-images/second-section/second-section-message-2.webp')); ?>">
    <link rel="preload" as="image" href="<?php echo e(asset('assets/images/CT-images/second-section/second-section-message-3.webp')); ?>"> 
    <?php echo $__env->make('pages.components.pages.alliance_css', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <style>
        .faq-hidden{display:none}.faq-profiles{border-radius: 60px;}.ct-sixth-section-show-more{cursor:pointer}.email-input-section{margin-top:24px;margin-left:auto;margin-right:auto}.email-input-div{border-radius:32px;background:#e7e7e7;display:flex;padding:6px 0 6px 10px;align-items:center;height:42px;max-width:400px;position:relative}.landing-section-email-input{box-shadow:none!important;border:none!important;color:#414141;font-size:15px!important;font-weight:600!important;background-color:#e7e7e7}.landing-section-email-input:focus{background-color:#e7e7e7}.spinner{display:none;animation:1s linear infinite spin}@media (min-width:768px){.email-input-section{margin-left:0;margin-right:auto}.rpp-landing-section-first-content-title{text-align:start}}@keyframes  spin{0%{transform:rotate(0)}100%{transform:rotate(360deg)}}.swal2-title{padding:0 1em!important;font-weight:700}.swal2-footer,.swal2-html-container{font-weight:400}.swal2-cancel,.swal2-confirm{border:none;border-radius:64px!important;background-color:#1681c2!important;background:#1681c2;color:#fff;text-align:center;font-size:15px!important;font-weight:700;box-shadow:none}.swal2-cancel:hover:not(:disabled),.swal2-confirm:hover:not(:disabled){background-color:#9ad9ff!important;color:#fff}.swal2-cancel:focus:not(:disabled),.swal2-confirm:focus:not(:disabled){background-color:#1681c2!important;color:#fff;border:2px solid #1681c2;box-shadow:none}
    </style>
<?php $__env->stopSection(); ?> 
<?php $__env->startSection('content'); ?> 
    <div class="main">
        <section id="alliance-landing-section" class="alliance-landing-section">
            <div class="alliance-landing-section-container row mx-auto">
                <div class="alliance-landing-section-first-div row">
                    <div class="alliance-landing-section-first-content d-flex col-12">
                        <div class="my-auto alliance-landing-section-first-content-txt d-flex">
                            <h1 class="alliance-landing-section-first-content-title mt-3">Resolve Disputes, Gain Trust</h1>
                            <div class="alliance-landing-section-first-content-description mb-5">Be the Broker Every Trader Trusts</div>
                            <div class="d-flex">
                                <button class="btn-content" style="border: none;" onclick="submit()">
                                    <span class="btn-title my-auto">Be a TRU Ally</span>
                                </button>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="alliance-second-section" class="alliance-second-section">
            <div class="alliance-second-section-container mx-auto">
                <div class="alliance-second-section-first-div row">
                    <div class="alliance-second-section-first-content d-flex col-12 col-md-6 order-2 order-md-1">
                        <div class="mx-auto">
                            <div class="alliance-second-section-first-content-img-3">
                                <img loading="lazy" fetchpriority="high" decoding="async" src="<?php echo e(asset('assets/images/alliance-images/alliance-second-section-img.png')); ?>" width="350" height="381"/>
                            </div>
                        </div>
                    </div>
                    <div class="alliance-second-section-second-content d-flex col-12 col-md-6 order-1 order-md-2">
                        <div class="m-auto">
                            <div class="alliance-second-section-first-content-title my-3 text-end"><span>Win Your Clients’ Confidence</span></div>
                            <div class="alliance-second-section-first-content-description my-3 text-end">
                                Disputes may lead to lost trust. TRU Alliance bestows your brand the power to quickly and fairly resolve client disputes at a lower cost.
                            </div>
                            <div class="d-flex">
                                <!-- <a class="btn-content mx-auto" href="/alliance/offers">
                                    <span class="btn-title my-auto">Explore Plans</span>
                                </a> -->
                                <button class="btn-content mx-auto" style="border: none;" onclick="submit()">
                                    <span class="btn-title my-auto">Explore Plans</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="alliance-third-section" class="alliance-third-section">
            <div class="alliance-third-section-container mx-auto">
                <div class="alliance-third-section-first-div row" data-aos="fade-up" data-aos-duration="2000">
                    <div class="alliance-third-section-first-content-title text-center mx-auto order-md-1" data-aos="flip-up" data-aos-easing="linear" data-aos-duration="1000"><span>Attract Clients, Lower Churn</span></div>
                    <div class="alliance-third-section-first-content d-flex col-12 col-md-6 order-md-3" data-aos="flip-right" data-aos-duration="1000">
                        <div class="mx-auto">
                            <div class="alliance-third-section-first-content-img">
                                <img style="border-radius: 12px;" loading="lazy" decoding="async" src="<?php echo e(asset('assets/images/alliance-images/alliance-third-section-img.png')); ?>" alt="decoration Gif" width="350" height="350">
                            </div>
                        </div>
                    </div>
                    <div class="alliance-third-section-third-content d-flex col-12 col-md-6 order-md-2" data-aos="flip-left" data-aos-duration="1000">
                        <div class="accordion accordion-flush w-100 m-auto" id="accordionFlushExample1">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="flush-headingOne">
                                    <button class="accordion-button collapsed d-flex" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
                                        Cut Costs and Resolve Disputes Faster
                                    </button>
                                </h2>
                                <div id="flush-collapseOne" class="accordion-collapse collapse" aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample1">
                                    <div class="accordion-body">Allocate resources and funds more effectively! Minimize legal costs, admin expenses, and the need for expanded in-house dispute management.</div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="flush-headingTwo">
                                    <button class="accordion-button collapsed d-flex" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
                                        Global Dispute Resolution at Your Fingertips
                                    </button>
                                </h2>
                                <div id="flush-collapseTwo" class="accordion-collapse collapse" aria-labelledby="flush-headingTwo" data-bs-parent="#accordionFlushExample1">
                                    <div class="accordion-body">
                                        Break free from costly litigation and jurisdictional barriers. TRU-DRS offers a neutral, hassle-free platform that lets brokers and traders resolve disputes efficiently.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="flush-headingThree">
                                    <button class="accordion-button collapsed d-flex" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                                        Adaptable Solutions for High-Volume Disputes
                                    </button>
                                </h2>
                                <div id="flush-collapseThree" class="accordion-collapse collapse" aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample1">
                                    <div class="accordion-body">
                                        Handle increasing volumes of disputes without compromising quality. From simple complaints to complex cases, TRU adapts to any dispute providing custom-fit solutions to any disputes.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="flush-headingFourth">
                                    <button class="accordion-button collapsed d-flex" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseFour" aria-expanded="false" aria-controls="flush-collapseFour">
                                        Boost Client Trust with Transparent and Secure Resolutions
                                    </button>
                                </h2>
                                <div id="flush-collapseFour" class="accordion-collapse collapse" aria-labelledby="flush-headingFourth" data-bs-parent="#accordionFlushExample1">
                                    <div class="accordion-body">Give your client confidence with detailed records, secure communication, and a fair process. We ensure all resolutions are transparent and reliable, strengthening your brand’s reputation.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="alliance-fourth-section" class="alliance-fourth-section">
            <div class="alliance-fourth-section-container row mx-auto">
                <div class="alliance-fourth-section-first-div" data-aos="fade-up" data-aos-duration="2000">
                    <div class="alliance-fourth-section-first-title text-center mx-auto" data-aos="flip-up" data-aos-easing="linear" data-aos-duration="1000"><span>Bridge the Gap Between <br>Your Brand and Your Clients</span></div>
                    <div class="alliance-fourth-section-first-content col-12 mb-3" data-aos="flip-right" data-aos-duration="1000">
                        <div class="alliance-fourth-section-first-content-title mb-3">
                            Negotiation
                        </div>
                        <div class="alliance-fourth-section-first-content-description">
                            Empower clients to resolve conflicts through direct communication. TRU negotiation instills collaboration between you and your client to resolve the disputes quickly at a lower cost. 
                        </div>
                    </div>
                    <div class="alliance-fourth-section-first-content col-12 mb-3" data-aos="flip-right" data-aos-duration="1000">
                        <div class="alliance-fourth-section-first-content-title mb-3">
                            Mediation
                        </div>
                        <div class="alliance-fourth-section-first-content-description">
                            When talks stall, TRU mediation steps in to guide both sides toward a fair resolution. This fosters trust, reduces tension, and helps both parties reach mutual agreement. 
                        </div>
                    </div>
                    <div class="alliance-fourth-section-first-content col-12 mb-3" data-aos="flip-right" data-aos-duration="1000">
                        <div class="alliance-fourth-section-first-content-title mb-3">
                            Arbitration
                        </div>
                        <div class="alliance-fourth-section-first-content-description">
                            For complex disputes, TRU Arbitration delivers a binding, legal resolution without the cost and delays of court. Swift, fair, and final—ensuring disputes don’t linger.
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="about-fifth-section" class="about-fifth-section">
            <div class="about-fifth-section-title text-center mx-auto mb-3" data-aos="fade-left" data-aos-easing="linear" data-aos-duration="2000">
                <span>Together, We Build a Better Experience for Everyone</span>
            </div>
            <div class="about-fifth-section-description text-center mx-auto" data-aos="fade-left" data-aos-easing="linear" data-aos-duration="2000">
            TRU Alliance is a movement to create an accountable and empowered online trading for everyone. Together, we provide traders with the support and resources they truly need 
            </div>
            
            <div class="about-fifth-section-container row mx-auto">
                <div class="col-12 col-lg-4 about-section-card-fifth" data-aos="fade-right" data-aos-duration="1000">
                    <div class="about-section-card-fifth-1" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                        <div class="about-section-card-fifth-content mx-auto">
                            <img loading="lazy" fetchpriority="high" decoding="async" width="217" src="<?php echo e(asset('assets/images/alliance-images/alliance-fifth-section-img-1.png')); ?>">
                        </div>
                        <div class="about-section-card-fifth-title text-center">
                            Largest and verified community of online traders
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-4 about-section-card-fifth" data-aos="fade-right" data-aos-duration="1000">
                    <div class="about-section-card-fifth-3" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                        <div class="about-section-card-fifth-content mx-auto">
                            <img loading="lazy" fetchpriority="high" decoding="async" width="217" src="<?php echo e(asset('assets/images/alliance-images/alliance-fifth-section-img-2.png')); ?>">
                        </div>
                        <div class="about-section-card-fifth-title text-center">
                            Comprehensive educational trading resources
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-4 about-section-card-fifth" data-aos="fade-left" data-aos-duration="1000">
                    <div class="about-section-card-fifth-2" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                        <div class="about-section-card-fifth-content mx-auto mt-auto">
                            <img loading="lazy" fetchpriority="high" decoding="async" width="217" src="<?php echo e(asset('assets/images/alliance-images/alliance-fifth-section-img-3.png')); ?>">
                        </div>
                        <div class="about-section-card-fifth-title text-center">
                            Trading assistance from TRAVIS AI
                        </div>
                    </div>
                </div>
                
            </div>
        </section>

        <section id="alliance-second-section" class="alliance-second-section">
            <div class="alliance-second-section-container mx-auto">
                <div class="alliance-second-section-first-div row">
                    <div class="alliance-second-section-first-content d-flex col-12 col-md-6">
                        <div class="mx-auto">
                            <div class="alliance-second-section-first-content-img">
                                <img loading="lazy" fetchpriority="high" decoding="async" src="<?php echo e(asset('assets/images/alliance-images/alliance-sixth-section-img.png')); ?>" width="350" height="381" style="border-radius: 12px;"/>
                            </div>
                        </div>
                    </div>
                    <div class="alliance-second-section-second-content d-flex col-12 col-md-6">
                        <div class="m-auto">
                            <div class="alliance-second-section-first-content-title my-3"><span>Alliance Traders Can Rely On</span></div>
                            <div class="alliance-second-section-first-content-img-2">
                                <img  class="m-auto" loading="lazy" fetchpriority="high" decoding="async" src="<?php echo e(asset('assets/images/alliance-images/alliance-sixth-section-img.png')); ?>" width="350" height="381" style="border-radius: 12px;"/>
                            </div>
                            <div class="alliance-sixth-section-first-content-description">
                                -- Assessment and alignment of alliance value <br>
                                <br>
                                -- Integrate TRU-DRS into your company system
                                <br><br>
                                -- Train your proprietary dispute resolution team
                                <br><br>
                                -- Give your traders the resolution system they need
                            </div>
                            <div class="d-flex">
                                <!-- <a class="btn-content mx-auto" href="/alliance/offers">
                                    <span class="btn-title my-auto">Explore Plans</span>
                                </a> -->
                                <button class="btn-content mx-auto" style="border: none;" onclick="submit()">
                                    <span class="btn-title my-auto">Explore Plans</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="alliance-third-section" class="alliance-third-section">
            <div class="alliance-third-section-container mx-auto">
                <div class="alliance-third-section-first-div row" data-aos="fade-up" data-aos-duration="2000">
                    <div class="alliance-third-section-first-content-title text-center mx-auto" data-aos="flip-up" data-aos-easing="linear" data-aos-duration="1000"><span>Pressing Questions, Expertly Answered</span></div>
                    <div class="alliance-third-section-third-content d-flex col-12" data-aos="flip-left" data-aos-duration="1000">
                        <div class="accordion accordion-flush w-100 m-auto" id="accordionFlushExample1">
                            <div class="accordion-item mb-2" style="border: 1px solid #D8D8D8; border-radius: 12px;">
                                <h2 class="accordion-header mx-auto px-2" id="flush-headingOne">
                                        <button class="accordion-button collapsed d-flex" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
                                        What legal and regulatory framework does TRU Alliance use to govern the dispute resolution process and the enforcement of the outcome? 
                                        </button>
                                    </h2>
                                <div id="flush-collapseOne" class="accordion-collapse collapse" aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample1">
                                    <div class="accordion-body">TRU Alliance was built to provide certainty for cross-border disputes. TRU follows the United Nations Commission on International Trade Law (UNCITRAL) model laws to ensure a globally recognized legal dispute resolution procedure. </div>
                                </div>
                            </div>
                            <div class="accordion-item mb-2" style="border: 1px solid #D8D8D8; border-radius: 12px;"> 
                                <h2 class="accordion-header mx-auto px-2" id="flush-headingTwo" >
                                        <button class="accordion-button collapsed d-flex" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
                                        What measures does TRU take to securely process, handle, and protect sensitive dispute-related information, such as clients’ personal details, financial data, and confidential communications?  
                                        </button>
                                    </h2>
                                <div id="flush-collapseTwo" class="accordion-collapse collapse" aria-labelledby="flush-headingTwo" data-bs-parent="#accordionFlushExample1">
                                    <div class="accordion-body">
                                    TRU implements encryption, secure data storage, and regular security audits to protect sensitive information. By practicing industry-leading security protocols, we protect not just your brand and your client relation; but also protect all sensitive information you endorse to us.  <br><br>Learn more about our <a href="/privacy-policy" style="color: #1368a6">privacy policy</a> here.  
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item mb-2" style="border: 1px solid #D8D8D8; border-radius: 12px;">
                                <h2 class="accordion-header px-2" id="flush-headingThree" >
                                        <button class="accordion-button collapsed d-flex" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                                        How does TRU ensure equitable access to DRS, especially to those markets experiencing limited internet access and unfamiliarity with digital tools? 
                                        </button>
                                    </h2>
                                <div id="flush-collapseThree" class="accordion-collapse collapse" aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample1">
                                    <div class="accordion-body">
                                    TRU DRS is designed with accessibility in mind, supporting multiple devices and languages. Proven with learning-focused initiative like <a href="/tradegeek" style="color: #1368a6">TradeGeek</a>, TRU actively invests in digital literacy programs to bridge the digital and knowledge divide and make dispute resolution easy for all users. 
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item mb-2" style="border: 1px solid #D8D8D8; border-radius: 12px;">
                                <h2 class="accordion-header px-2" id="flush-headingFourth">
                                        <button class="accordion-button collapsed d-flex" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseFour" aria-expanded="false" aria-controls="flush-collapseFour">
                                        What is the benefit of using a third-party dispute resolution service instead of sticking to the company’s proprietary dispute resolution service?  
                                        </button>
                                    </h2>
                                <div id="flush-collapseFour" class="accordion-collapse collapse" aria-labelledby="flush-headingFourth" data-bs-parent="#accordionFlushExample1">
                                    <div class="accordion-body">By becoming a TRU Ally, you’re empowered with a client dispute resolution service that boasts impartiality and transparency. It provides a standardized, globally recognized process, reducing bias and offering businesses a fairer and more reliable solution. With TRU Alliance, you’re a step closer to building trust with clients. </div>
                                </div>
                            </div>
                            <div class="accordion-item mb-2" style="border: 1px solid #D8D8D8; border-radius: 12px;">
                                <h2 class="accordion-header px-2" id="flush-headingFifth">
                                        <button class="accordion-button collapsed d-flex" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseFifth" aria-expanded="false" aria-controls="flush-collapseFifth">
                                        How does TRU Alliance address the concern of technological neutrality, automated decision-making bias, and overall resolution transparency? 
                                        </button>
                                    </h2>
                                <div id="flush-collapseFifth" class="accordion-collapse collapse" aria-labelledby="flush-headingFifth" data-bs-parent="#accordionFlushExample1">
                                    <div class="accordion-body">TRU Alliance prioritizes transparency by offering clear decision-making processes and incorporating human facilitators when needed. Our AI-driven tools are designed to support—not replace—human judgment, ensuring fairness and neutrality in every resolution. </div>
                                </div>
                            </div>
                            <div class="accordion-item mb-2" style="border: 1px solid #D8D8D8; border-radius: 12px;">
                                <h2 class="accordion-header px-2" id="flush-headingFifth">
                                        <button class="accordion-button collapsed d-flex" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseSixth" aria-expanded="false" aria-controls="flush-collapseSixth">
                                        How does TRU Alliance eliminate the nuances of online and automated resolution process especially when handling complex disputes?  
                                        </button>
                                    </h2>
                                <div id="flush-collapseSixth" class="accordion-collapse collapse" aria-labelledby="flush-headingSixth" data-bs-parent="#accordionFlushExample1">
                                    <div class="accordion-body">TRU Alliance integrates advanced tools like AI analytics while ensuring that complex disputes are escalated to hybrid models involving human expertise. This balance guarantees that even nuanced cases receive thorough, personalized attention. </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="alliance-fourth-section" class="alliance-fourth-section" style="margin-bottom: 60px;">
            <div class="alliance-fourth-section-container row mx-auto">
                <div class="alliance-fourth-section-first-div" data-aos="fade-up" data-aos-duration="2000">
                    <div class="alliance-fourth-section-first-title text-center mx-auto" data-aos="flip-up" data-aos-easing="linear" data-aos-duration="1000"><span>Be the Broker Every Trader Trusts</span></div>
                    <div class="d-flex">    
                        <button class="btn-content mx-auto" style="border: none;" onclick="submit()">
                            <span class="btn-title my-auto">Be a TRU Ally</span>
                        </button>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <div class="modal show" id="media_kit_Modal" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel">
        <div class="modal-dialog modal-dialog-centered modal-xl ">
            <div class="modal-content media-kit-modal-content">
                <div class="d-flex d-lg-none mb-auto w-100 p-1">
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body media-kit-modal-body">
                    <div class="row">
                        <div class="col-12 col-lg-6 d-flex  p-3 py-lg-5 ps-lg-5" >
                            <div class="media_kit_form_div my-auto w-100 p-3">
                                <div class="media_kit_title">Be the Broker <br>Every Trader Trusts</div>
                                <div class="mb-2">
                                    <label for="media_kit_company_name" class="media_kit_label">Company Name:</label>
                                    <input type="email" class="media_kit_form_control form-control" id="media_kit_company_name" name="media_kit_company_name" placeholder="TRU Innovations (Pty) Ltd.">
                                </div>
                                <div class="mb-2">
                                    <label for="media_kit_first_name" class="media_kit_label">First Name:</label>
                                    <input type="email" class="media_kit_form_control form-control" id="media_kit_first_name" name="media_kit_first_name" placeholder="John">
                                </div>
                                <div class="mb-2">
                                    <label for="media_kit_last_name" class="media_kit_label">Last Name:</label>
                                    <input type="email" class="media_kit_form_control form-control" id="media_kit_last_name" name="media_kit_last_name" placeholder="Doe">
                                </div>
                                <div class="mb-2">
                                    <label for="media_kit_message" class="media_kit_label">Role in the Company:</label>
                                    <input type="text" class="media_kit_form_control form-control" id="media_kit_message" name="media_kit_message" placeholder="Chief Compliance Officer 
                                    ">
                                </div>
                                <div class="mb-2">
                                    <label for="media_kit_email" class="media_kit_label">Email:</label>
                                    <input type="email" class="media_kit_form_control form-control" id="media_kit_email" name="media_kit_email" placeholder="email@company.com">
                                </div>
                                <div class="mb-2" id="phone_modal_div">
                                    <label for="media_kit_phone" class="media_kit_label">Phone Number:</label>
                                    <input type="tel" class="media_kit_form_control form-control" id="media_kit_phone" name="media_kit_phone">
                                </div>
                                <div class="w-100 d-flex mt-3">
                                    <button id="media_kit_submit_btn" class="btn media_kit_submit_btn mx-auto" onclick="submitMediaKitForm()">Be a TRU Ally</button>
                                </div>
                            </div>
                        </div>
                        <div class="d-none d-lg-flex col-lg-6 d-flex" style="padding: 0px !important;">
                            <div class="media_kit_img_content" style="padding: 0px !important;">
                                <div class="d-flex mb-auto w-100 p-1">
                                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function saveEmail(){var email=document.getElementById("landing-email").value;document.querySelector(".sign-up-input-btn").disabled=!0;document.getElementById("landing-email").disabled=!0;document.querySelector(".spinner").style.display="block";document.querySelector(".sign-up-input-btn-txt").style.display="none";if(validateEmail(email)){fetch("/api/user-save-email",{method:"POST",headers:{"Content-Type":"application/json","X-CSRF-TOKEN":"<?php echo e(csrf_token()); ?>"},body:JSON.stringify({email:email})}).then(response=>{if(!response.ok)throw new Error("Network response was not ok");return response.json()}).then(data=>{switch(data){case 0:localStorage.setItem("signupEmail",email);window.location.href="/register";break;case 1:Swal.fire({title: "Verify your Email",text: `Please confirm your email address to log into TradersUnited. We've sent the verification link to ${email}.`,footer: 'Can’t find us? We might be in your email spam.',confirmButtonText: 'Okay',imageUrl:"<?php echo e(asset('assets/images/auth/register/alert_1.webp')); ?>"}).then(()=>{window.location.reload()});break;case 2:Swal.fire({title:"Welcome Back!",text:"You've already registered with TradersUnited. Please proceed to log in to get started with TRU.",footer:'Forgot your password? <a href="/forgot-password">Reset it here.</a>',confirmButtonText:"Proceed to Log-In",imageUrl:"<?php echo e(asset('assets/images/auth/register/alert_1.webp')); ?>",showCloseButton:!0}).then(result=>{if(result.value){window.location.href="/login"}else{document.getElementById("landing-email").value="";document.querySelector(".sign-up-input-btn").disabled=!1;document.getElementById("landing-email").disabled=!1;document.querySelector(".spinner").style.display="none";document.querySelector(".sign-up-input-btn-txt").style.display="block"}});break;case 3:alert("You can't use this Email. Please provide another email.");break;default:alert("Unexpected response from the server.")}}).catch(error=>{Swal.fire({title:"Please try again",text:"Oh, snap! An unexpected error occurred while we were verifying your registration. Please register again.",footer:'If this happens again, please try registering again at a later time. Got a question? Contact our Support Team at <a href="mailto:support@tradersunited.org">support@tradersunited.org</a>',confirmButtonText:"Confirm",imageUrl:"<?php echo e(asset('assets/images/auth/error.webp')); ?>",imageAlt:"Custom image"});document.querySelector(".sign-up-input-btn").disabled=!1;document.getElementById("landing-email").disabled=!1;document.querySelector(".spinner").style.display="none";document.querySelector(".sign-up-input-btn-txt").style.display="block"})}else{alert("Please enter a valid email address.");document.querySelector(".sign-up-input-btn").disabled=!1;document.getElementById("landing-email").disabled=!1;document.querySelector(".spinner").style.display="none";document.querySelector(".sign-up-input-btn-txt").style.display="block"}}
        function validateEmail(email){return/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(String(email).toLowerCase())}
    </script>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('additional-alliance-script'); ?>
<script>
        document.addEventListener("DOMContentLoaded", function () {
            const media_kit_phoneInput = document.querySelector("#media_kit_phone");
            const iti = window.intlTelInput(media_kit_phoneInput, {
                utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@20.0.5/build/js/utils.js",
                initialCountry: "auto",
                formatAsYouType: !0,
                autoPlaceholder: "polite",
                geoIpLookup: (callback) => {
                    fetch("https://ipapi.co/json")
                        .then((res) => res.json())
                        .then((data) => callback(data.country_code))
                        .catch(() => callback("za"));
                },
            });
            const errorMap = ["Invalid number", "Invalid country code", "Too short", "Too long", "Invalid number"];
            media_kit_phoneInput.addEventListener("input", function () {
                reset();
                if (!media_kit_phoneInput.value.trim()) {
                    showError("Required");
                    media_kit_phoneInput.classList.add("is-invalid");
                } else if (iti.isValidNumber()) {
                    media_kit_phoneInput.classList.add("is-valid");
                } else {
                    const errorCode = iti.getValidationError();
                    const msg = errorMap[errorCode] || "Invalid number";
                    showError(msg);
                    media_kit_phoneInput.classList.add("is-invalid");
                }
            });
            const reset = () => {
                media_kit_phoneInput.classList.remove("is-valid", "is-invalid");
            };
            const showError = (msg) => {
                console.error(msg);
                media_kit_phoneInput.classList.add("is-invalid");
            };
            media_kit_phoneInput.addEventListener("countrychange", () => {
                media_kit_phoneInput.value = "";
                reset();
            });
        });
        const media_kit_Modal = new bootstrap.Modal(document.getElementById("media_kit_Modal"));
        function submit() {
            media_kit_Modal.show();
            
        }
        function exit() {
            media_kit_Modal.hide();
        }
        function submitMediaKitForm() {
            const CurrentURL = window.location.href;
            const CompanyName = document.getElementById("media_kit_company_name");
            const firstName = document.getElementById("media_kit_first_name");
            const lastName = document.getElementById("media_kit_last_name");
            const email = document.getElementById("media_kit_email");
            const phone = document.getElementById("media_kit_phone");
            const message = document.getElementById("media_kit_message");
            const submitButton = document.getElementById("media_kit_submit_btn");
            submitButton.disabled = true;
            submitButton.innerHTML = "Loading...";
            fetch("/submit-form", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "<?php echo e(csrf_token()); ?>",
                },
                body: JSON.stringify({
                    company_name: CompanyName.value,
                    first_name: firstName.value,
                    last_name: lastName.value,
                    email: email.value,
                    phone: phone.value,
                    message: message.value,
                    subject: 0,
                    tracking_link: CurrentURL,
                    social_media_account: "none"
                }),
            })
            .then((response) => {
                if (!response.ok) {
                    throw new Error("Network response was not ok");
                }
                return response.json();
            })
            .then((data) => {
                if (data == 0) {
                    Swal.fire({
                        title: "Your message has been sent",
                        text: "We will get in touch with you soon. Please keep your lines open.",
                        icon: "success",
                    }).then(() => {

                        window.location.reload();

                    });
                } else if (data == 1) {
                    alert("You can't use this Email, Kindly try it again with another one.");
                    submitButton.disabled = false;
                    submitButton.innerHTML = "Send";
                } else {
                    alert("Failed to send this Request, Kindly try it again later.");
                    submitButton.disabled = false;
                    submitButton.innerHTML = "Send";
                }
            })
            .catch((error) => {
                Swal.fire({
                    title: "Please try again",
                    text: "Oh, snap! An unexpected error occurred while we were verifying your registration. Please register again.",
                    footer: 'If this happens again, please try registering again at a later time. Got a question? Contact our Support Team at <a href="mailto:support@tradersunited.org">support@tradersunited.org</a>',
                    confirmButtonText: 'Confirm',
                    imageUrl: "<?php echo e(asset ('assets/images/auth/error.webp')); ?>",
                    imageAlt: "Custom image"
                }).then(() => {
                    submitButton.disabled = false;
                    submitButton.innerHTML = "Send";
                });
            });
        }
       
    </script>
<?php $__env->stopSection(); ?> 
<?php echo $__env->make('header.subpage', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Support Manager\Desktop\tru-international\james - TRU\tru-international\Website - Test\tru-international\resources\views/pages/alliance.blade.php ENDPATH**/ ?>