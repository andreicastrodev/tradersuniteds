
<?php $__env->startSection('additional-head-content'); ?>
    <link rel="preload" as="image" href="<?php echo e(asset ('assets/images/UG-images/landing-img.webp')); ?>">
    <link rel="preload" as="image" href="https://tradersunited.org/assets/images/UG-images/second-section/MicrosoftTeams-image.webp">
    <?php echo $__env->make('pages.components.pages.unitygains_css', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <style>
        .faq-profiles{border-radius: 60px;}.email-input-section{margin-top:24px;margin-left:auto;margin-right:auto}.email-input-div{border-radius:32px;background:#e7e7e7;display:flex;padding:6px 0 6px 10px;align-items:center;height:42px;max-width:400px;position:relative}.landing-section-email-input{box-shadow:none!important;border:none!important;color:#414141;font-size:15px!important;font-weight:600!important;background-color:#e7e7e7}.landing-section-email-input:focus{background-color:#e7e7e7}.spinner{display:none;animation:1s linear infinite spin}@media (min-width:768px){.email-input-section{margin-left:0;margin-right:auto}.rpp-landing-section-first-content-title{text-align:start}}@keyframes  spin{0%{transform:rotate(0)}100%{transform:rotate(360deg)}}.swal2-title{padding:0 1em!important;font-weight:700}.swal2-footer,.swal2-html-container{font-weight:400}.swal2-cancel,.swal2-confirm{border:none;border-radius:64px!important;background-color:#1681c2!important;background:#1681c2;color:#fff;text-align:center;font-size:15px!important;font-weight:700;box-shadow:none}.swal2-cancel:hover:not(:disabled),.swal2-confirm:hover:not(:disabled){background-color:#9ad9ff!important;color:#fff}.swal2-cancel:focus:not(:disabled),.swal2-confirm:focus:not(:disabled){background-color:#1681c2!important;color:#fff;border:2px solid #1681c2;box-shadow:none}
    </style>
<?php $__env->stopSection(); ?> 
<?php $__env->startSection('content'); ?>
    <div class="main">
        <section id="ug-landing-section" class="ug-landing-section">
            <div class="ug-landing-section-container row mx-auto">
                <div class="ug-landing-section-first-div row">
                    <div class="ug-landing-section-first-content d-flex col-12 col-md-6">
                        <div class="m-auto ug-landing-section-first-content-txt d-flex">
                            <h1 class="ug-landing-section-first-content-title my-3">
                                UnityGains
                            </h1>
                            <div class="ug-landing-section-first-content-description my-3">
                                Let's thrive and prosper together - TRUgether.
                            </div>
                            <?php if(auth()->guard()->guest()): ?>
                            <div class="email-input-section mb-3">
                                <div class="email-input-div">
                                    <input type="text" class="form-control landing-section-email-input" id="landing-email" aria-describedby="emailHelp" placeholder="Enter your Email">
                                    <button class="save-email-button sign-up-input-btn Be_a_TRU d-flex" onclick="saveEmail()">
                                        <img loading="lazy" decoding="async" class="spinner m-auto" height="24" width="24" src="<?php echo e(asset ('assets/images/Home-images/landing-section/spinner.webp')); ?>?v=1.0.8" title="Loading spinner for waiting of response" alt="spinner">
                                        <div class="save-email-button-txt sign-up-input-btn-txt m-auto">Sign Up for FREE</div>
                                    </button>
                                </div>
                            </div>
                            <?php else: ?>
                            <div class="mb-3 px-2 d-flex">
                                <a class="btn-content" href="/register">
                                    <span class="btn-title text-center my-auto">Hi <?php echo e($communityInfo['first_name']); ?> <?php echo e($communityInfo['last_name']); ?>, Explore your TRU Dashboard</span>
                                </a>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div
                    class="ug-landing-section-second-content d-flex col-12 col-md-6">
                    <div class="mx-auto mt-auto">
                        <div class="ug-landing-section-first-content-img">
                        <img title="Member-oriented Profit Sharing"  alt="A cartoon image of a diverse group of people holding a big coin, symbolizing the earnings members stand to get from the profit of TRU"
                            fetchpriority="high" decoding="async"
                            src="<?php echo e(asset ('assets/images/UG-images/landing-img.webp')); ?>"
                            width="350" height="282"
                        />
                        </div>
                    </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="ug-second-section" class="ug-second-section">
            <div class="ug-second-section-container row mx-auto">
                <div class="ug-second-section-container-title">392,312.88 USD</div>
                <div class="ug-second-section-container-sub-title mb-3">UnityGains for members</div>
                <div class="ug-second-section-first-div row my-3" >
                    <div class="ug-second-section-container-description-div mx-auto">
                        <div class="ug-second-section-container-description-title my-3">This is profit-sharing, <br> reimagined</div>
                        <div class="ug-second-section-container-description-description my-3">We value our members’ trust and we show that through a collaborative and mutually beneficial UnityGains program. TRU uses a systematic mechanism to ensure an accurate and fair distribution of the program’s benefits among all our valued members.</div>
                    </div>
                </div>
            </div>
        </section>
        <section id="ug-third-section" class="ug-third-section">
            <div class="ug-third-section-container row mx-auto">
                <div class="ug-third-section-first-div row" data-aos="fade-up" data-aos-duration="2000" data-aos-anchor-placement="top-bottom">
                    <div class="ug-third-section-first-content d-flex col-12 col-md-6 order-1 order-md-2">
                        <div class="ms-auto my-auto">
                            <div class="ug-third-section-first-content-title">
                                See TRU’s net profit forecast & <span>how much you stand to gain!</span>
                            </div>
                        </div>
                    </div>
                    <div class="ug-third-section-second-content d-flex col-12 col-md-6 order-2 order-md-1" data-aos="flip-right" data-aos-duration="1000"> 
                        <div class="ug-third-section-first-content-img-div">
                            <div class="ug-third-section-first-content-img">
                                <img
                                loading="lazy"
                                fetchpriority="high"
                                alt="Decoration Image"
                                width="350"
                                height="338"
                                decoding="async"
                                src="<?php echo e(asset ('assets/images/UG-images/third-section/circle-graph.webp')); ?>"
                                />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="ug-third-section-third-content d-flex col-12 row">
                    <div class="col-12 col-md-6 col-lg-3 mb-3" style="display: flex; align-content: center;margin: auto;justify-content: center;" data-aos="fade-right" data-aos-duration="750">
                        <div class="ug-third-section-third-content-description-member text-center">Membership: $200,000</div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-3 mb-3" style="display: flex; align-content: center;margin: auto;justify-content: center;" data-aos="fade-right" data-aos-duration="1500">
                        <div class="ug-third-section-third-content-description-others text-center">Others: $80,000</div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-3 mb-3" style="display: flex; align-content: center;margin: auto;justify-content: center;;" data-aos="fade-right" data-aos-duration="2250">
                        <div class="ug-third-section-third-content-description-affiliates text-center" class="my-auto">Affiliates: $160,000</div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-3 mb-3" style="display: flex; align-content: center;margin: auto;justify-content: center;" data-aos="fade-right" data-aos-duration="3000">
                        <div class="ug-third-section-third-content-description-advertising text-center">Advertising: $560,000</div>
                    </div>
                </div>
            </div>
        </section>
        <section id="ug-fourth-section" class="ug-fourth-section">
            <div class="ug-fourth-section-container row mx-auto">
                <div class="ug-fourth-section-first-div row" data-aos="zoom-in-up" data-aos-duration="2000">
                <div class="ug-fourth-section-first-content d-flex col-12 col-md-6" data-aos="fade-left" data-aos-duration="3000">
                    <div class="my-auto">
                        <div class="ug-fourth-section-first-content-title my-3">TRU makes sure to reward your contribution.</div>
                        <div class="ug-fourth-section-first-content-description my-3">UnityGains is a more comprehensive, transparent, and member-oriented approach to the profit-sharing system. It is a TRU initiative that dedicates 30% of its profit, rewarding members for their active participation in the community throughout the year. It is simple – as the organization prospers, TRU members earn. </div>
                        <div class="rpp-landing-section-Btn-div my-3">
                            <a class="btn-content" href="/register">
                                <span class="btn-title my-auto">Earn By Engaging Now!</span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="ug-fourth-section-second-content d-flex col-12 col-md-6" data-aos="fade-right" data-aos-duration="3000">
                    <div class="mx-auto">
                        <div class="ug-fourth-section-first-content-img">
                            <img title="Enthusiastic Members" alt="An image of two individuals, one with a briefcase sprinting and reaching coins, representing a member-focused profit sharing initiative of TRU" loading="lazy" width="350" height="243" decoding="async" src="<?php echo e(asset ('assets/images/UG-images/fourth-section/fourth-section-img.webp')); ?>"/>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="ug-fifth-section" class="ug-fifth-section">
            <div class="ug-fifth-section-container row mx-auto">
                <div class="ug-fifth-section-first-div row" data-aos="fade-up" data-aos-duration="2000">
                    <div class="ug-fifth-section-first-content-title order-1 order-xl-1">UnityGains Countdown</div>
                    <div class="row justify-content-center ug-fifth-section-first-content-timer-div mx-auto order-2 order-xl-2">
                        <div class="col-4 col-sm-3 d-flex">
                            <div class="my-auto">
                                <div id="days" class="ug-fifth-section-first-content-number">0</div>
                                <div class="ug-fifth-section-first-content-description m-auto">Days</div>
                            </div>
                            <div class="ug-fifth-section-first-content-divider m-auto col-3">:</div>
                        </div>
                        <div class="col-4 col-sm-3 d-flex">
                            <div class="my-auto">
                                <div id="hours" class="ug-fifth-section-first-content-number">0</div>
                                <div class="ug-fifth-section-first-content-description m-auto">Hours</div>
                            </div>
                            <div class="ug-fifth-section-first-content-divider m-auto">:</div>
                        </div>
                        <div class="col-4 col-sm-3 d-flex">
                            <div class="my-auto">
                                <div id="minutes" class="ug-fifth-section-first-content-number">0</div>
                                <div class="ug-fifth-section-first-content-description m-auto">Minutes</div>
                            </div>
                            <div class="ug-fifth-section-first-content-divider m-auto minutes-divider">:</div>
                        </div>
                        <div class="col-4 col-sm-3 d-flex counting-seconds">
                            <div class="my-auto">
                                <div id="seconds" class="ug-fifth-section-first-content-number">0</div>
                                <div class="ug-fifth-section-first-content-description m-auto">Seconds</div>
                            </div>
                        </div>
                    </div>
                    <div class="ug-fifth-section-second-content col-12 col-md-7  order-4 order-md-3">
                        <div class="ug-fifth-section-second-content-title my-3">
                            Time is running, your gains are waiting
                        </div>
                        <div class="ug-fifth-section-second-content-description my-3">
                            UnityGains recognizes the active participation of TRU member throughout the year. The sooner you become a member, the bigger is your potential benefits from UnityGains. 
                        </div>
                    </div>
                    <div class="ug-fifth-section-third-content col-12 col-md-5 order-3 order-md-4">
                        <div class="ug-fifth-section-third-content-title">Your Potential Share</div>
                        <div class="ug-fifth-section-second-content-percent">93% </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="ct-sixth-section" class="ct-sixth-section">
            <div class="ct-sixth-section-title text-center mx-auto" data-aos="fade-down" data-aos-easing="linear" data-aos-duration="1000">You may also be asking…</div>
            <div class="ct-section-container row mx-auto">
                <div class="ct-section-first-div">
                    <div class="accordion accordion-flush mx-auto" id="accordionFlushExample">
                        <div class="accordion-item" data-aos="fade-right" data-aos-duration="1000">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-1" aria-expanded="false" aria-controls="flush-1">
                                <img class="faq-profiles" alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" src="<?php echo e(asset ('assets/images/UG-images/faq-images/demarcus.webp')); ?>"/>
                                <div class="faq-send">
                                    <div class="faq-name">
                                        <span>DeMarcus Palmer</span>, Zimbabwe
                                    </div>
                                    <div class="faq-comment">
                                        How can I qualify for the UnityGains? 
                                    </div>
                                </div>
                            </button>
                            <div id="flush-1" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    <div class="faq-response faq-response-lg" style="">
                                        <div class="faq-response-name"> 
                                            <span>TradersUnited</span>
                                        </div>
                                        <div class="faq-respponse-comment">
                                            All active members are eligible for the UnityGains program! We recognize and reward your initiative in sharing first-hand knowledge and experiences with other traders. 
                                        </div>
                                    </div>
                                    <img alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" class="faq-response-img" src="<?php echo e(asset ('assets/images/RPP-images/sixth-section/logo.webp')); ?>" />

                                    <div class="faq-response faq-response-sm">
                                        <div class="faq-response-name"> 
                                            <span>TradersUnited</span>
                                        </div>
                                        <div class="faq-respponse-comment">
                                            All active members are eligible for the UnityGains program! We recognize and reward your initiative in sharing first-hand knowledge and experiences with other traders. 
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item" data-aos="fade-right" data-aos-duration="1000">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-2" aria-expanded="false" aria-controls="flush-1">
                            <img class="faq-profiles" alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" src="<?php echo e(asset ('assets/images/UG-images/faq-images/amana.webp')); ?>"/>
                                <div class="faq-send">
                                    <div class="faq-name">
                                        <span>Amana Nia Dlamini</span>, Angola
                                    </div>
                                    <div class="faq-comment">
                                        How much can I get from the UnityGains?
                                    </div>
                                </div>
                            </button>
                            <div id="flush-2" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    <div class="faq-response faq-response-lg" style="">
                                        <div class="faq-response-name"> 
                                            <span>TradersUnited</span>
                                        </div>
                                        <div class="faq-respponse-comment">
                                            With UnityGains, you will get an allotted payout from the organization’s total net profit. To reward your contribution to the community’s growth, TRU will divide the amount among qualified members.
                                        </div>
                                    </div>
                                    <img alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" class="faq-response-img" src="<?php echo e(asset ('assets/images/RPP-images/sixth-section/logo.webp')); ?>" />

                                    <div class="faq-response faq-response-sm">
                                        <div class="faq-response-name"> 
                                            <span>TradersUnited</span>
                                        </div>
                                        <div class="faq-respponse-comment">
                                            With UnityGains, you will get an allotted payout from the organization’s total net profit. To reward your contribution to the community’s growth, TRU will divide the amount among qualified members.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item" data-aos="fade-right" data-aos-duration="1000">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-3" aria-expanded="false" aria-controls="flush-1">
                                <img class="faq-profiles" alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" src="<?php echo e(asset ('assets/images/UG-images/faq-images/luca.webp')); ?>" alt=""/>
                                <div class="faq-send">
                                    <div class="faq-name">
                                        <span>Luca Christoper Archer</span>, Scotland
                                    </div>
                                    <div class="faq-comment">
                                        When will I receive the benefits from UnityGains?
                                    </div>
                                </div>
                            </button>
                            <div id="flush-3" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    <div class="faq-response faq-response-lg" style="">
                                        <div class="faq-response-name"> 
                                            <span>TradersUnited</span>
                                        </div>
                                        <div class="faq-respponse-comment">
                                            You will receive your reward after the fiscal year once the finance team has calculated the accurate amounts to be distributed to qualified members.
                                        </div>
                                    </div>
                                    <img alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" class="faq-response-img" src="<?php echo e(asset ('assets/images/RPP-images/sixth-section/logo.webp')); ?>" />

                                    <div class="faq-response faq-response-sm">
                                        <div class="faq-response-name"> 
                                            <span>TradersUnited</span>
                                        </div>
                                        <div class="faq-respponse-comment">
                                            You will receive your reward after the fiscal year once the finance team has calculated the accurate amounts to be distributed to qualified members.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item faq-hidden" data-aos="fade-right" data-aos-duration="1000">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-4" aria-expanded="false" aria-controls="flush-1">
                                <img class="faq-profiles" alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" src="<?php echo e(asset ('assets/images/UG-images/faq-images/thitipoom.webp')); ?>"/>
                                <div class="faq-send">
                                    <div class="faq-name">
                                        <span>Thitipoom Wichai</span>, Thailand 
                                    </div>
                                    <div class="faq-comment">
                                        I can’t see how to apply to UnityGains program. Can you link me to the application page?
                                    </div>
                                </div>
                            </button>
                            <div id="flush-4" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    <div class="faq-response faq-response-lg" style="">
                                        <div class="faq-response-name"> 
                                            <span>TradersUnited</span>
                                        </div>
                                        <div class="faq-respponse-comment">
                                        All verified and premium members are automatically enrolled in the UnityGains program. To be eligible for the benefit, you must meet the active participation parameters set by TRU. <br><br>You can learn more about how TRU measures your participation here.
                                        </div>
                                    </div>
                                    <img alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" class="faq-response-img" src="<?php echo e(asset ('assets/images/RPP-images/sixth-section/logo.webp')); ?>" />

                                    <div class="faq-response faq-response-sm">
                                        <div class="faq-response-name"> 
                                            <span>TradersUnited</span>
                                        </div>
                                        <div class="faq-respponse-comment">
                                            You don’t need to apply to be eligible for the UnityGains program. All you must do is be a member and engage with the community and organization.  <br><br> After completing your TRU registration, you’re officially selected to receive UnityGains. Once you’ve met the set parameters for the UnityGains, you’ll receive a notice regarding your eligibility for the UnityGains. You can increase your UnityGains share by either engaging more or by upgrading your membership. <br><br> After completing your TRU registration, you’re officially selected to receive UnityGains. Once you’ve met the set parameters for the UnityGains, you’ll receive a notice regarding your eligibility for the UnityGains. You can increase your UnityGains share by either engaging more or by upgrading your membership.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item faq-hidden" data-aos="fade-right" data-aos-duration="1000">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-5" aria-expanded="false" aria-controls="flush-1">
                                <img class="faq-profiles" alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" src="<?php echo e(asset ('assets/images/UG-images/faq-images/tuhafeni.webp')); ?>"/>
                                <div class="faq-send">
                                    <div class="faq-name">
                                        <span>Tuhafeni Nangolo</span>, Namibia 
                                    </div>
                                    <div class="faq-comment">
                                        How do I increase my share in UnityGains? 
                                    </div>
                                </div>
                            </button>
                            <div id="flush-5" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    <div class="faq-response faq-response-lg" style="">
                                        <div class="faq-response-name"> 
                                            <span>TradersUnited</span>
                                        </div>
                                        <div class="faq-respponse-comment">
                                            You can upgrade your membership plan to increase your reward from UnityGains. The higher your membership tier, the larger your reward! 
                                        </div>
                                    </div>
                                    <img alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" class="faq-response-img" src="<?php echo e(asset ('assets/images/RPP-images/sixth-section/logo.webp')); ?>" />

                                    <div class="faq-response faq-response-sm">
                                        <div class="faq-response-name"> 
                                            <span>TradersUnited</span>
                                        </div>
                                        <div class="faq-respponse-comment">
                                            You can upgrade your membership plan to increase your reward from UnityGains. The higher your membership tier, the larger your reward! 
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item faq-hidden" data-aos="fade-right" data-aos-duration="1000">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-6" aria-expanded="false" aria-controls="flush-1">
                                <img class="faq-profiles" alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" src="<?php echo e(asset ('assets/images/UG-images/faq-images/diya.webp')); ?>"/>
                                <div class="faq-send">
                                    <div class="faq-name">
                                        <span>Diya Dasgupta</span>, India 
                                    </div>
                                    <div class="faq-comment">How can I calculate my UnityGains?</div>
                                </div>
                            </button>
                            <div id="flush-6" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    <div class="faq-response faq-response-lg" style="">
                                        <div class="faq-response-name"> 
                                            <span>TradersUnited</span>
                                        </div>
                                        <div class="faq-respponse-comment">
                                            You first need to see the total amount TRU has for the UnityGains for the specific year, which will be available at the end of the fiscal year through the Financial Statements. TRU allots 30% of its profit to the program and will be divided among all UnityGains members. 
                                        </div>
                                    </div>
                                    <img alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" class="faq-response-img" src="<?php echo e(asset ('assets/images/RPP-images/sixth-section/logo.webp')); ?>" />

                                    <div class="faq-response faq-response-sm">
                                        <div class="faq-response-name"> 
                                            <span>TradersUnited</span>
                                        </div>
                                        <div class="faq-respponse-comment">
                                            You first need to see the total amount TRU has for the UnityGains for the specific year, which will be available at the end of the fiscal year through the Financial Statements. TRU allots 30% of its profit to the program and will be divided among all UnityGains members. 
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item faq-hidden" data-aos="fade-right" data-aos-duration="1000">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-7" aria-expanded="false" aria-controls="flush-1">
                            <img class="faq-profiles" alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" src="<?php echo e(asset ('assets/images/UG-images/faq-images/likius.webp')); ?>"/>
                                <div class="faq-send">
                                    <div class="faq-name">
                                        <span>Likius Ndatipo Uugwanga</span>, Botswana 
                                    </div>
                                    <div class="faq-comment">
                                        Are CommuniTrade members eligible for the UnityGains 
                                    </div>
                                </div>
                            </button>
                            <div id="flush-7" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    <div class="faq-response faq-response-lg" style="">
                                        <div class="faq-response-name"> 
                                            <span>TradersUnited</span>
                                        </div>
                                        <div class="faq-respponse-comment">
                                            Yes, all paid members are eligible to receive a share from UnityGains. If you’re using TRU services (i.e., CommuniTrade) for free, you have to upgrade your membership to benefit from the UnityGains.
                                        </div>
                                    </div>
                                    <img alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" class="faq-response-img" src="<?php echo e(asset ('assets/images/RPP-images/sixth-section/logo.webp')); ?>" />

                                    <div class="faq-response faq-response-sm">
                                        <div class="faq-response-name"> 
                                            <span>TradersUnited</span>
                                        </div>
                                        <div class="faq-respponse-comment">
                                            Yes, all paid members are eligible to receive a share from UnityGains. If you’re using TRU services (i.e., CommuniTrade) for free, you have to upgrade your membership to benefit from the UnityGains.  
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
        <section id="ug-seventh-section" class="ug-seventh-section">
            <div class="ug-seventh-section-container row mx-auto" data-aos="zoom-in-up" data-aos-duration="2000">
                <div class="ug-seventh-section-first-div row">
                    <div class="ug-seventh-section-first-content d-flex col-12 col-md-6 order-2 order-md-1">
                        <div class="my-auto w-100">
                            <div class="ug-seventh-section-first-content-title my-3">
                                More than being valued, be rewarded.
                            </div>
                            <div class="ug-section-Btn-div my-3 d-flex">
                                <a class="btn-content" href="/register">
                                    <span class="btn-title my-auto">Be a TRU member</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="ug-seventh-section-second-content d-flex col-12 col-md-6 order-1 order-md-2">
                        <div class="m-auto">
                            <div class="ug-seventh-section-first-content-img mx-auto">
                                <img title="Valued And Rewarded Members" alt="A graphic of five individuals celebrating with balloons, confetti, and trophies, symbolizing the commitment of TRU to reward the active participation of its members" src="<?php echo e(asset ('assets/images/UG-images/seventh-section/seventh-section-img.webp')); ?>" width="350" height="215" loading="lazy" decoding="async"/>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> 
    </div>
    <script>
        function toggleFAQ(){var hiddenElements=document.querySelectorAll('.faq-hidden');var showMoreButton=document.querySelector('.ct-sixth-section-show-more');hiddenElements.forEach(function(element){if(element.style.display==='none'||element.style.display===''){element.style.display='block';showMoreButton.textContent='Show less'}else{element.style.display='none';showMoreButton.textContent='Show more'}})}
        var countDownDate=new Date("September 30 , 2025 23:59:59").getTime();var x=setInterval(function(){var now=new Date().getTime();var distance=countDownDate-now;var days=Math.floor(distance/(1000*60*60*24));var hours=Math.floor((distance%(1000*60*60*24))/(1000*60*60));var minutes=Math.floor((distance%(1000*60*60))/(1000*60));var seconds=Math.floor((distance%(1000*60))/1000);document.getElementById("days").innerHTML=days;document.getElementById("hours").innerHTML=hours;document.getElementById("minutes").innerHTML=minutes;document.getElementById("seconds").innerHTML=seconds;if(distance<0){clearInterval(x);document.getElementById("countdown").innerHTML="EXPIRED"}},1000)

        function saveEmail(){var email=document.getElementById("landing-email").value;document.querySelector(".sign-up-input-btn").disabled=!0;document.getElementById("landing-email").disabled=!0;document.querySelector(".spinner").style.display="block";document.querySelector(".sign-up-input-btn-txt").style.display="none";if(validateEmail(email)){fetch("/api/user-save-email",{method:"POST",headers:{"Content-Type":"application/json","X-CSRF-TOKEN":"<?php echo e(csrf_token()); ?>"},body:JSON.stringify({email:email})}).then(response=>{if(!response.ok)throw new Error("Network response was not ok");return response.json()}).then(data=>{switch(data){case 0:localStorage.setItem("signupEmail",email);window.location.href="/register";break;case 1:Swal.fire({title: "Verify your Email",text: `Please confirm your email address to log into TradersUnited. We've sent the verification link to ${email}.`,footer: 'Can’t find us? We might be in your email spam.',confirmButtonText: 'Okay',imageUrl:"<?php echo e(asset('assets/images/auth/register/alert_1.webp')); ?>"}).then(()=>{window.location.reload()});break;case 2:Swal.fire({title:"Welcome Back!",text:"You've already registered with TradersUnited. Please proceed to log in to get started with TRU.",footer:'Forgot your password? <a href="/forgot-password">Reset it here.</a>',confirmButtonText:"Proceed to Log-In",imageUrl:"<?php echo e(asset('assets/images/auth/register/alert_1.webp')); ?>",showCloseButton:!0}).then(result=>{if(result.value){window.location.href="/login"}else{document.getElementById("landing-email").value="";document.querySelector(".sign-up-input-btn").disabled=!1;document.getElementById("landing-email").disabled=!1;document.querySelector(".spinner").style.display="none";document.querySelector(".sign-up-input-btn-txt").style.display="block"}});break;case 3:alert("You can't use this Email. Please provide another email.");break;default:alert("Unexpected response from the server.")}}).catch(error=>{Swal.fire({title:"Please try again",text:"Oh, snap! An unexpected error occurred while we were verifying your registration. Please register again.",footer:'If this happens again, please try registering again at a later time. Got a question? Contact our Support Team at <a href="mailto:support@tradersunited.org">support@tradersunited.org</a>',confirmButtonText:"Confirm",imageUrl:"<?php echo e(asset('assets/images/auth/error.webp')); ?>",imageAlt:"Custom image"});document.querySelector(".sign-up-input-btn").disabled=!1;document.getElementById("landing-email").disabled=!1;document.querySelector(".spinner").style.display="none";document.querySelector(".sign-up-input-btn-txt").style.display="block"})}else{alert("Please enter a valid email address.");document.querySelector(".sign-up-input-btn").disabled=!1;document.getElementById("landing-email").disabled=!1;document.querySelector(".spinner").style.display="none";document.querySelector(".sign-up-input-btn-txt").style.display="block"}}
        function validateEmail(email){return/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(String(email).toLowerCase())}
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('header.subpage', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Support Manager\Desktop\tru-international\james - TRU\tru-international\Website - Test\tru-international\resources\views/pages/unity_gains.blade.php ENDPATH**/ ?>