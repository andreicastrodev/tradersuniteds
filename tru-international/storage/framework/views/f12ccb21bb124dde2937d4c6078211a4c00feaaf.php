
<?php $__env->startSection('additional-head-content'); ?>
    <link rel="preload" as="image" href="<?php echo e(asset ('assets/images/about-images/landing-img.webp')); ?>">
    <link rel="preload" as="image" href="<?php echo e(asset ('assets/images/about-images/second-section/you-are-tru.webp')); ?>">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <?php echo $__env->make('pages.components.pages.partnershipProgram_css', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <style>
        .email-input-section{margin-top:24px;margin-left:auto;margin-right:auto}.email-input-div{border-radius:32px;background:#e7e7e7;display:flex;padding:6px 0 6px 10px;align-items:center;height:42px;max-width:400px;position:relative}.landing-section-email-input{box-shadow:none!important;border:none!important;color:#414141;font-size:15px!important;font-weight:600!important;background-color:#e7e7e7}.landing-section-email-input:focus{background-color:#e7e7e7}.spinner{display:none;animation:1s linear infinite spin}@media (min-width:768px){.email-input-section{margin-left:0;margin-right:auto}.rpp-landing-section-first-content-title{text-align:start}}@keyframes  spin{0%{transform:rotate(0)}100%{transform:rotate(360deg)}}.swal2-title{padding:0 1em!important;font-weight:700}.swal2-footer,.swal2-html-container{font-weight:400}.swal2-cancel,.swal2-confirm{border:none;border-radius:64px!important;background-color:#1681c2!important;background:#1681c2;color:#fff;text-align:center;font-size:15px!important;font-weight:700;box-shadow:none}.swal2-cancel:hover:not(:disabled),.swal2-confirm:hover:not(:disabled){background-color:#9ad9ff!important;color:#fff}.swal2-cancel:focus:not(:disabled),.swal2-confirm:focus:not(:disabled){background-color:#1681c2!important;color:#fff;border:2px solid #1681c2;box-shadow:none}
    </style>
<?php $__env->stopSection(); ?> 
<?php $__env->startSection('content'); ?>
    <div class="main">
        <section id="pp-landing-section" class="pp-landing-section">
            <div class="pp-landing-section-container row mx-auto">
                <div class="pp-landing-section-first-div row">
                    <div class="pp-landing-section-first-content d-flex col-12 col-md-6">
                        <div class="my-auto pp-landing-section-first-content-txt">
                            <h1 class="pp-landing-section-first-content-title my-3">
                                Lead the movement, <span>empower traders</span>
                            </h1>
                            <div class="pp-landing-section-first-content-description my-3">
                                Together, we create a better online trading world for every trader.   
                            </div>
                            <?php if(auth()->guard()->guest()): ?>
                            <!-- <div class="email-input-section mb-3">
                                <div class="email-input-div">
                                    <input type="text" class="form-control landing-section-email-input" id="landing-email" aria-describedby="emailHelp" placeholder="Enter your Email">
                                    <button class="save-email-button sign-up-input-btn Be_a_TRU d-flex" onclick="saveEmail()">
                                        <img loading="lazy" decoding="async" class="spinner m-auto" height="24" width="24" src="<?php echo e(asset ('assets/images/Home-images/landing-section/spinner.webp')); ?>?v=1.0.8" title="Loading spinner for waiting of response" alt="spinner">
                                        <div class="save-email-button-txt m-auto sign-up-input-btn-txt">Sign Up for FREE</div>
                                    </button>
                                </div>
                            </div> -->
                            <div class="mx-auto px-2">
                                <button class="btn-content" href="/register" style="border: none;" onclick="submit()">
                                    <span class="btn-title my-auto">Become an Affiliate!</span>
                                </button>
                            </div>
                            <?php else: ?>
                            <div class="mx-auto px-2">
                                <a class="btn-content" href="/register">
                                    <span class="btn-title my-auto">Hi <?php echo e($communityInfo['first_name']); ?> <?php echo e($communityInfo['last_name']); ?>, Become an Affiliate!</span>
                                </a>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="pp-landing-section-second-content d-flex d-flex col-12 col-md-6">
                        <div class="mx-auto mt-auto">
                            <div class="pp-landing-section-first-content-img">
                                <img title="Supportive Trading Community" alt="A cartoon image of a diverse set of people coming together, representing the supportive community of TRU" fetchpriority="high" decoding="async" width="350" src="<?php echo e(asset ('assets/images/pp-images/landing-section/first-img.webp')); ?>" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="pp-second-section" class="pp-second-section">
            <div class="pp-second-section-container row mx-auto">
                <div class="pp-second-section-first-content-title text-center">
                    The TRU Partnership Experience
                </div>
                <style>
                    .swiper-slide {
                        display: flex;
                        flex-direction: column;
                    }
                    .swiper-slide-img {
                        margin-bottom: 12px;
                    }
                </style>
                <div class="pp-second-section-first-div">
                    <div class="swiper swiper-container">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide" style="background: #8ECB86;">
                                <div class="swiper-slide-title mx-auto ">
                                    Unlimited Incentives
                                </div>
                                <div class="swiper-slide-img d-flex w-100 my-auto">
                                    <img class="m-auto" title="Supportive Trading Community" alt="A cartoon image of a diverse set of people coming together, representing the supportive community of TRU" fetchpriority="high" decoding="async" width="200" src="<?php echo e(asset ('assets/images/pp-images/second-section/Credibility.webp')); ?>" />
                                </div>
                                <div class="swiper-slide-description mt-auto text-center">
                                    Receive monetary incentives just by simply promoting TRU to your platform. Welcome more members and watch your reach and rewards grow! 
                                </div>
                            </div>
                            <div class="swiper-slide" style="background: #FFCA5D;">
                                <div class="swiper-slide-title mx-auto">
                                    Dedicated Channel
                                </div>
                                <div class="swiper-slide-img d-flex w-100 my-auto">
                                    <img class="m-auto" title="Supportive Trading Community" alt="A cartoon image of a diverse set of people coming together, representing the supportive community of TRU" fetchpriority="high" decoding="async"  width="200" src="<?php echo e(asset ('assets/images/pp-images/second-section/Events.webp')); ?>" />
                                </div>
                                <div class="swiper-slide-description mt-auto text-center">
                                    Protect your followers from disinformation. Create your own space on CommuniTrade and empower your audience with reliable and verified trading information. 
                                </div>
                            </div>
                            <div class="swiper-slide" style="background: #BDC8FF;">
                                <div class="swiper-slide-title mx-auto">
                                    Gain More Credibility
                                </div>
                                <div class="swiper-slide-img d-flex w-100 my-auto">
                                    <img class="m-auto" title="Supportive Trading Community" alt="A cartoon image of a diverse set of people coming together, representing the supportive community of TRU" fetchpriority="high" decoding="async" width="200" src="<?php echo e(asset ('assets/images/pp-images/second-section/Event-Hosting.webp')); ?>" />
                                </div>
                                <div class="swiper-slide-description mt-auto text-center">
                                    Be an influencer traders can trust. Become a TRU affiliate, obtain a TRU Partner Badge, and show that you have passed TRU’s meticulous affiliate screening process.  
                                </div>
                            </div>

                            <div class="swiper-slide" style="background: #FFEBAB;">
                                <div class="swiper-slide-title mx-auto">
                                    Free Partner Showcase on Events 
                                </div>
                                <div class="swiper-slide-img d-flex w-100 my-auto">
                                    <img class="m-auto" title="Supportive Trading Community" alt="A cartoon image of a diverse set of people coming together, representing the supportive community of TRU" fetchpriority="high" decoding="async" width="200" src="<?php echo e(asset ('assets/images/pp-images/second-section/Credibility.webp')); ?>" />
                                </div>
                                <div class="swiper-slide-description mt-auto text-center">
                                    Get free, instant access to all TRU events. What’s more, you stand to expand your reach by getting showcased at all events—free of charge!  
                                </div>
                            </div>
                            <div class="swiper-slide" style="background: #8FCBFF;">
                                <div class="swiper-slide-title mx-auto">
                                    Free Event-Hosting on CommuniTrade 
                                </div>
                                <div class="swiper-slide-img d-flex w-100 my-auto">
                                    <img class="m-auto" title="Supportive Trading Community" alt="A cartoon image of a diverse set of people coming together, representing the supportive community of TRU" fetchpriority="high" decoding="async"  width="200" src="<?php echo e(asset ('assets/images/pp-images/second-section/Events.webp')); ?>" />
                                </div>
                                <div class="swiper-slide-description mt-auto">
                                Let CommuniTrade hear your expertise—<i>live!</i> Host free events on our platform, engage with our community, and expand your reach and audience! 
                                </div>
                            </div>
                       
                        </div>
                       
                    </div>
                    <div class="swiper-button-next" style="right: -24px;"></div>
                    <div class="swiper-button-prev" style="left: -24px;"></div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
        </section>
        <section id="alliance-second-section" class="alliance-second-section">
            <div class="alliance-second-section-container mx-auto">
                <div class="alliance-second-section-first-div row">
                    <div class="alliance-second-section-first-content d-flex col-12 col-md-6">
                        <div class="mx-auto d-flex">
                            <div class="alliance-second-section-first-content-img my-auto">
                                <img loading="lazy" fetchpriority="high" decoding="async" src="<?php echo e(asset('assets/images/alliance-images/alliance-sixth-section-img.png')); ?>" width="350" height="381" style="border-radius: 12px;"/>
                            </div>
                        </div>
                    </div>
                    <div class="alliance-second-section-second-content d-flex col-12 col-md-6">
                        <div class="m-auto">
                            <div class="alliance-second-section-first-content-title my-3">Shape a better trading world. <span>Get paid</span></div>
                            <div class="alliance-sixth-section-first-content-title-description">4 easy steps to empower traders—<i>while earning!</i></div>
                            <div class="alliance-second-section-first-content-img-2 mb-3">
                                <img  class="m-auto" loading="lazy" fetchpriority="high" decoding="async" src="<?php echo e(asset('assets/images/alliance-images/alliance-sixth-section-img.png')); ?>" width="350" height="381" style="border-radius: 12px;"/>
                            </div>
                            <div class="alliance-sixth-section-first-content-description">
                                <div class="mb-3">
                                    <div class="d-flex mb-1">
                                        <div class="my-auto" style="padding:6px 12px;border-radius: 999px;background-color: #131313;color: #fff">
                                            1
                                        </div>
                                        <div class="my-auto ms-2" style="font-size: 18px;font-weight: 500">
                                            Apply to be a TRU Affiliate 
                                        </div>
                                    </div>
                                    <div style="margin-left: 36px;">
                                        Start by completing the TRU Affiliate application form. This only takes a minute!
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="d-flex mb-1">
                                        <div class="my-auto" style="padding:6px 12px;border-radius: 999px;background-color: #131313;color: #fff">
                                            2
                                        </div>
                                        <div class="my-auto ms-2" style="font-size: 18px;font-weight: 500">
                                            Wait for the evaluation process 
                                        </div>
                                    </div>
                                    <div style="margin-left: 36px;">
                                        TRU thoroughly reviews your application to check if TRU is a good fit for your influence. Expect an email within 48 hours regarding the result of your application.
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="d-flex mb-1">
                                        <div class="my-auto" style="padding:6px 12px;border-radius: 999px;background-color: #131313;color: #fff">
                                            3
                                        </div>
                                        <div class="my-auto ms-2" style="font-size: 18px;font-weight: 500">
                                        Get integrated and onboarded
                                        </div>
                                    </div>
                                    <div style="margin-left: 36px;">
                                        Align with the Traders United branding easily. Our team will walk you through TRU and provide you with promotional resources, materials, and support to maximize your reach.
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="d-flex mb-1">
                                        <div class="my-auto" style="padding:6px 12px;border-radius: 999px;background-color: #131313;color: #fff">
                                            4
                                        </div>
                                        <div class="my-auto ms-2" style="font-size: 18px;font-weight: 500">
                                            Promote, recruit, and earn incentives! 
                                        </div>
                                    </div>
                                    <div style="margin-left: 36px;">
                                        Promote TRU and influence your audience to become a member. Here, you are growing your income while helping traders experience better, safer, and more empowered trading.
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex mt-3">
                                <!-- <a class="btn-content mx-auto" href="/alliance/offers">
                                    <span class="btn-title my-auto">Explore Plans</span>
                                </a> -->
                                <button class="btn-content mx-auto" style="border: none;"  onclick="submit()">
                                    <span class="btn-title my-auto">Become an Affiliate </span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="eigth-section" class="eigth-section">
            <a class="eigth-section-btn" href="/register">Be a TRU Member</a>
            <div class="eigth-section-scroll-section" onclick="Be_a_TRU()">
                <div class="eigth-section-scroll-div" id="scroll-content" style="#EDEDED"></div>
            </div>

            <script id="content-template" type="text/template">
                <div class="d-flex">
                    <div class="eigth-moving-text">&nbsp;Lead the Movement. Empower Traders.</div>
                </div>
            </script>
        </section>
        <section id="ct-sixth-section" class="ct-sixth-section">
            <div class="ct-sixth-section-title text-center mx-auto" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">You may also be asking…</div>
            <div class="ct-section-container row mx-auto">
                <div class="ct-section-first-div">
                    <div class="accordion accordion-flush mx-auto" id="accordionFlushExample">
                        <div class="accordion-item" data-aos="fade-right" data-aos-duration="1000">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-1" aria-expanded="false" aria-controls="flush-1">
                                <div class="faq-send">
                                    <div class="faq-name">How does the TRU Partnership Program work? </div>
                                </div>
                            </button>
                            <div id="flush-1" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    <div class="faq-response faq-response-lg" style="">
                                        <div class="faq-response-name">
                                            <span>TradersUnited</span>
                                        </div>
                                        <div class="faq-respponse-comment">
                                            The TRU Partnership Program is designed to be mutually beneficial to TRU and our partner influencers. For a detailed explanation of how the program works, check here. 
                                        </div>
                                    </div>
                                    <img width="60" height="60" alt="Decoration Images" loading="lazy" decoding="async" class="faq-response-img" src="<?php echo e(asset ('assets/images/RPP-images/sixth-section/logo.webp')); ?>" />
                                    <div class="faq-response faq-response-sm">
                                        <div class="faq-response-name">
                                            <span>TradersUnited</span>
                                        </div>
                                        <div class="faq-respponse-comment">
                                            The TRU Partnership Program is designed to be mutually beneficial to TRU and our partner influencers. For a detailed explanation of how the program works, check here. 
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item" data-aos="fade-right" data-aos-duration="1000">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-2" aria-expanded="false" aria-controls="flush-1">
                                <div class="faq-send">
                                    <div class="faq-name">How do I qualify for the TRU Partnership Program?  </div>
                                </div>
                            </button>
                            <div id="flush-2" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    <div class="faq-response faq-response-lg" style="">
                                        <div class="faq-response-name">
                                            <span>TradersUnited</span>
                                        </div>
                                        <div class="faq-respponse-comment">
                                            All influencers can potentially be a TRU affiliate. Simply fill out this form and you will receive an email from our screening team regarding your application. 
                                        </div>
                                    </div>
                                    <img width="60" height="60" alt="Decoration Images" loading="lazy" decoding="async" class="faq-response-img" src="<?php echo e(asset ('assets/images/RPP-images/sixth-section/logo.webp')); ?>" />
                                    <div class="faq-response faq-response-sm">
                                        <div class="faq-response-name">
                                            <span>TradersUnited</span>
                                        </div>
                                        <div class="faq-respponse-comment">
                                            All influencers can potentially be a TRU affiliate. Simply fill out this form and you will receive an email from our screening team regarding your application. 
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item" data-aos="fade-right" data-aos-duration="1000">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-3" aria-expanded="false" aria-controls="flush-1">
                                <div class="faq-send">
                                    <div class="faq-name">How do I earn money through the TRU Partnership Program? </div>
                                </div>
                            </button>
                            <div id="flush-3" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    <div class="faq-response faq-response-lg" style="">
                                        <div class="faq-response-name">
                                            <span>TradersUnited</span>
                                        </div>
                                        <div class="faq-respponse-comment">
                                            We follow a highly particular commission rate table for determining the revenue of all TRU partners. You can learn more about it here. 
                                        </div>
                                    </div>
                                    <img width="60" height="60" alt="Decoration Images" loading="lazy" decoding="async" class="faq-response-img" src="<?php echo e(asset ('assets/images/RPP-images/sixth-section/logo.webp')); ?>" />
                                    <div class="faq-response faq-response-sm">
                                        <div class="faq-response-name">
                                            <span>TradersUnited</span>
                                        </div>
                                        <div class="faq-respponse-comment">
                                            We follow a highly particular commission rate table for determining the revenue of all TRU partners. You can learn more about it here. 
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item faq-hidden" data-aos="fade-right" data-aos-duration="1000">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-4" aria-expanded="false" aria-controls="flush-1">
                                <div class="faq-send">
                                    <div class="faq-name">How do I sign up for the TRU Partnership Program? </div>
                                </div>
                            </button>
                            <div id="flush-4" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    <div class="faq-response faq-response-lg" style="">
                                        <div class="faq-response-name">
                                            <span>TradersUnited</span>
                                        </div>
                                        <div class="faq-respponse-comment">
                                            You can sign up for the program here. Once you’ve signed up, we will review your application and you can expect to receive an email regarding this in about a week. 
                                        </div>
                                    </div>
                                    <img width="60" height="60" alt="Decoration Images" loading="lazy" decoding="async" class="faq-response-img" src="<?php echo e(asset ('assets/images/RPP-images/sixth-section/logo.webp')); ?>" />
                                    <div class="faq-response faq-response-sm">
                                        <div class="faq-response-name">
                                            <span>TradersUnited</span>
                                        </div>
                                        <div class="faq-respponse-comment">
                                            You can sign up for the program here. Once you’ve signed up, we will review your application and you can expect to receive an email regarding this in about a week. 
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item faq-hidden" data-aos="fade-right" data-aos-duration="1000">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-5" aria-expanded="false" aria-controls="flush-1">
                                <div class="faq-send">
                                    <div class="faq-name">Can I be a partner but not an affiliate? </div>
                                </div>
                            </button>
                            <div id="flush-5" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    <div class="faq-response faq-response-lg" style="">
                                        <div class="faq-response-name">
                                            <span>TradersUnited</span>
                                        </div>
                                        <div class="faq-respponse-comment">
                                            Yes; you can apply to become an ambassador here. 
                                        </div>
                                    </div>
                                    <img width="60" height="60" alt="Decoration Images" loading="lazy" decoding="async" class="faq-response-img" src="<?php echo e(asset ('assets/images/RPP-images/sixth-section/logo.webp')); ?>" />
                                    <div class="faq-response faq-response-sm">
                                        <div class="faq-response-name">
                                            <span>TradersUnited</span>
                                        </div>
                                        <div class="faq-respponse-comment">
                                            Yes; you can apply to become an ambassador here. 
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="ct-sixth-section-show-more text-center mx-auto" data-aos="fade-up" data-aos-duration="1000" onclick="toggleFAQ()">Show more</div>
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
                                <div class="media_kit_title">Lead the movement <br>Empower traders</div>
                                <div class="mb-2">
                                    <label for="media_kit_first_name" class="media_kit_label">First Name:</label>
                                    <input type="email" class="media_kit_form_control form-control" id="media_kit_first_name" name="media_kit_first_name" placeholder="John">
                                </div>
                                <div class="mb-2">
                                    <label for="media_kit_last_name" class="media_kit_label">Last Name:</label>
                                    <input type="email" class="media_kit_form_control form-control" id="media_kit_last_name" name="media_kit_last_name" placeholder="Doe">
                                </div>
                                <div class="mb-2">
                                    <label for="media_kit_socm" class="media_kit_label">Social Media Account:</label>
                                    <input type="email" class="media_kit_form_control form-control" id="media_kit_socm" name="media_kit_socm" placeholder="Enter your social media handle or URL">
                                </div>
                                
                                <div class="mb-2">
                                    <label for="media_kit_email" class="media_kit_label">Email:</label>
                                    <input type="email" class="media_kit_form_control form-control" id="media_kit_email" name="media_kit_email" placeholder="email@company.com">
                                </div>
                                <div class="mb-2">
                                    <label for="media_kit_message" class="media_kit_label">Question:</label>
                                    <label for="media_kit_message" class="media_kit_label">How will you advocate unity and encourage collaboration within the online trading community?</label>
                                    <input type="text" class="media_kit_form_control form-control" id="media_kit_message" name="media_kit_message" placeholder="Chief Compliance Officer 
                                    ">
                                </div>
                                <div class="mb-2" id="phone_modal_div" style="display: flex;flex-direction: column;">
                                    <label for="media_kit_phone" class="media_kit_label">Phone Number:</label>
                                    <input type="tel" class="media_kit_form_control form-control" id="media_kit_phone" name="media_kit_phone">
                                </div>
                                <div class="w-100 d-flex mt-3">
                                    <button id="media_kit_submit_btn" class="btn media_kit_submit_btn mx-auto" onclick="submitMediaKitForm()">Become an Affiliate!</button>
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

   
<?php $__env->stopSection(); ?>
<?php $__env->startSection('additional-about-script'); ?>
    <script async defer>
        window.addEventListener("load",function(){var swiper;var swiper=new Swiper(".swiper-container",{slidesPerView:'auto',spaceBetween:20,loop:!0,navigation:{nextEl:".swiper-button-next",prevEl:".swiper-button-prev",},pagination:{el:".swiper-pagination",clickable:!0,},on:{click(event){console.log('event.target',this.clickedIndex);mySwiper.slideTo(this.clickedIndex)},},})});
        function toggleFAQ() {
            var hiddenElements = document.querySelectorAll('.faq-hidden');
            var showMoreButton = document.querySelector('.ct-sixth-section-show-more');
            hiddenElements.forEach(function(element) {
                if(element.style.display === 'none' || element.style.display === '') {
                    element.style.display = 'block';
                    showMoreButton.textContent = 'Show less'
                } else {
                    element.style.display = 'none';
                    showMoreButton.textContent = 'Show more'
                }
            })
        };
        document.addEventListener('DOMContentLoaded', () => {
            const scrollContent = document.getElementById('scroll-content');
            const template = document.getElementById('content-template').innerHTML;
            const numberOfRepeats = 3;
            for (let i = 0; i < numberOfRepeats; i++) {
                scrollContent.innerHTML += template;
            }
        });
    </script>
    <script>
        function saveEmail(){var email=document.getElementById("landing-email").value;document.querySelector(".sign-up-input-btn").disabled=!0;document.getElementById("landing-email").disabled=!0;document.querySelector(".spinner").style.display="block";document.querySelector(".sign-up-input-btn-txt").style.display="none";if(validateEmail(email)){fetch("/api/user-save-email",{method:"POST",headers:{"Content-Type":"application/json","X-CSRF-TOKEN":"<?php echo e(csrf_token()); ?>"},body:JSON.stringify({email:email})}).then(response=>{if(!response.ok)throw new Error("Network response was not ok");return response.json()}).then(data=>{switch(data){case 0:localStorage.setItem("signupEmail",email);window.location.href="/register";break;case 1:Swal.fire({title: "Verify your Email",text: `Please confirm your email address to log into TradersUnited. We've sent the verification link to ${email}.`,footer: 'Can’t find us? We might be in your email spam.',confirmButtonText: 'Okay',imageUrl:"<?php echo e(asset('assets/images/auth/register/alert_1.webp')); ?>"}).then(()=>{window.location.reload()});break;case 2:Swal.fire({title:"Welcome Back!",text:"You've already registered with TradersUnited. Please proceed to log in to get started with TRU.",footer:'Forgot your password? <a href="/forgot-password">Reset it here.</a>',confirmButtonText:"Proceed to Log-In",imageUrl:"<?php echo e(asset('assets/images/auth/register/alert_1.webp')); ?>",showCloseButton:!0}).then(result=>{if(result.value){window.location.href="/login"}else{document.getElementById("landing-email").value="";document.querySelector(".sign-up-input-btn").disabled=!1;document.getElementById("landing-email").disabled=!1;document.querySelector(".spinner").style.display="none";document.querySelector(".sign-up-input-btn-txt").style.display="block"}});break;case 3:alert("You can't use this Email. Please provide another email.");break;default:alert("Unexpected response from the server.")}}).catch(error=>{Swal.fire({title:"Please try again",text:"Oh, snap! An unexpected error occurred while we were verifying your registration. Please register again.",footer:'If this happens again, please try registering again at a later time. Got a question? Contact our Support Team at <a href="mailto:support@tradersunited.org">support@tradersunited.org</a>',confirmButtonText:"Confirm",imageUrl:"<?php echo e(asset('assets/images/auth/error.webp')); ?>",imageAlt:"Custom image"});document.querySelector(".sign-up-input-btn").disabled=!1;document.getElementById("landing-email").disabled=!1;document.querySelector(".spinner").style.display="none";document.querySelector(".sign-up-input-btn-txt").style.display="block"})}else{alert("Please enter a valid email address.");document.querySelector(".sign-up-input-btn").disabled=!1;document.getElementById("landing-email").disabled=!1;document.querySelector(".spinner").style.display="none";document.querySelector(".sign-up-input-btn-txt").style.display="block"}}
        function validateEmail(email){return/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(String(email).toLowerCase())}
    </script>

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
            const social_media_account = document.getElementById("media_kit_socm");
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
                    company_name: "none",
                    first_name: firstName.value,
                    last_name: lastName.value,
                    email: email.value,
                    phone: phone.value,
                    message: message.value,
                    subject: 2,
                    tracking_link: CurrentURL,
                    social_media_account: social_media_account.value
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
                        title: "We'll get back to you shortly.",
                        text: "Please check your registered email within 24 hours for the next step in your application.",
                        icon: "success",
                        confirmButtonText: "Okay",
                        footer: `
                            <p>Should you have any questions or concerns? Contact us at 
                            <a href="mailto:success@tradersunited.org">success@tradersunited.org</a>.</p>
                        `,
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

<?php echo $__env->make('header.subpage', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\IT-PC\Desktop\james - TRU\tru-international\Website - Test\tru-international\resources\views/pages/partnership_program.blade.php ENDPATH**/ ?>