
<?php $__env->startSection('additional-head-content'); ?>
    <link rel="preload" as="image" href="<?php echo e(asset ('assets/images/about-images/landing-img.webp')); ?>">
    <link rel="preload" as="image" href="<?php echo e(asset ('assets/images/about-images/second-section/you-are-tru.webp')); ?>">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <?php echo $__env->make('pages.components.pages.about_css', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <style>
        .email-input-section{margin-top:24px;margin-left:auto;margin-right:auto}.email-input-div{border-radius:32px;background:#e7e7e7;display:flex;padding:6px 0 6px 10px;align-items:center;height:42px;max-width:400px;position:relative}.landing-section-email-input{box-shadow:none!important;border:none!important;color:#414141;font-size:15px!important;font-weight:600!important;background-color:#e7e7e7}.landing-section-email-input:focus{background-color:#e7e7e7}.spinner{display:none;animation:1s linear infinite spin}@media (min-width:768px){.email-input-section{margin-left:0;margin-right:auto}.rpp-landing-section-first-content-title{text-align:start}}@keyframes  spin{0%{transform:rotate(0)}100%{transform:rotate(360deg)}}.swal2-title{padding:0 1em!important;font-weight:700}.swal2-footer,.swal2-html-container{font-weight:400}.swal2-cancel,.swal2-confirm{border:none;border-radius:64px!important;background-color:#1681c2!important;background:#1681c2;color:#fff;text-align:center;font-size:15px!important;font-weight:700;box-shadow:none}.swal2-cancel:hover:not(:disabled),.swal2-confirm:hover:not(:disabled){background-color:#9ad9ff!important;color:#fff}.swal2-cancel:focus:not(:disabled),.swal2-confirm:focus:not(:disabled){background-color:#1681c2!important;color:#fff;border:2px solid #1681c2;box-shadow:none}
    </style>
<?php $__env->stopSection(); ?> 
<?php $__env->startSection('content'); ?>
    <div class="main">
        <section id="about-landing-section" class="about-landing-section">
            <div class="about-landing-section-container row mx-auto">
                <div class="about-landing-section-first-div row">
                    <div class="about-landing-section-first-content d-flex col-12 col-md-6">
                        <div class="my-auto about-landing-section-first-content-txt">
                            <h1 class="about-landing-section-first-content-title my-3">
                                TradersUnited
                            </h1>
                            <div class="about-landing-section-first-content-description my-3">
                                For Traders, By Traders.
                            </div>
                            <?php if(auth()->guard()->guest()): ?>
                            <div class="email-input-section mb-3">
                                <div class="email-input-div">
                                    <input type="text" class="form-control landing-section-email-input" id="landing-email" aria-describedby="emailHelp" placeholder="Enter your Email">
                                    <button class="save-email-button sign-up-input-btn Be_a_TRU d-flex" onclick="saveEmail()">
                                        <img loading="lazy" decoding="async" class="spinner m-auto" height="24" width="24" src="<?php echo e(asset ('assets/images/Home-images/landing-section/spinner.webp')); ?>?v=1.0.8" title="Loading spinner for waiting of response" alt="spinner">
                                        <div class="save-email-button-txt m-auto sign-up-input-btn-txt">Sign Up for FREE</div>
                                    </button>
                                </div>
                            </div>
                            <?php else: ?>
                            <div class="mx-auto px-2">
                                <a class="btn-content" href="/register">
                                    <span class="btn-title text-center my-auto">
                                        Hi <?php echo e(isset($communityInfo['first_name']) ? $communityInfo['first_name'] : ''); ?> <?php echo e(isset($communityInfo['last_name']) ? $communityInfo['last_name'] : ''); ?>, Explore your TRU Dashboard
                                    </span>
                                </a>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="about-landing-section-second-content d-flex d-flex col-12 col-md-6">
                        <div class="mx-auto mt-auto">
                            <div class="about-landing-section-first-content-img">
                                <img title="Supportive Trading Community" alt="A cartoon image of a diverse set of people coming together, representing the supportive community of TRU" fetchpriority="high" decoding="async" width="350" height="269" src="<?php echo e(asset ('assets/images/about-images/landing-img.webp')); ?>" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="about-second-section" class="about-second-section">
            <div class="about-second-section-container row mx-auto">
                <div class="about-second-section-first-div row">
                    <div class="about-second-section-second-content d-flex col-12 col-md-6 order-2 order-xl-1">
                        <div class="m-auto">
                            <div class="about-second-section-first-content-img">
                                <img title="Virtual network of diverse people" alt="A set of images of live people connected on a single network with trading charts in the foreground, representing the diverse TRU members" loading="lazy" fetchpriority="high" decoding="async" width="350" height="280" src="<?php echo e(asset ('assets/images/about-images/second-section/you-are-tru.webp')); ?>"/>
                            </div>
                        </div>
                    </div>
                    <div class="about-second-section-first-content d-flex col-12 col-md-6 order-1 order-xl-2">
                        <div class="m-auto">
                            <div class="about-second-section-first-content-title my-3">
                                Be part of the TRU movement
                            </div>
                            <div class="about-second-section-first-content-description my-3">
                            TradersUnited is a community-led organization that paves a better trading environment for all traders everywhere. <br><br> Fortify trading experience with TRU's unbiased resources and enjoy success in the high-stakes world of the Financial Market. Access reliable knowledge and information, hear from your peers through ratings, resolve your disputes, and foster shared growth and success with the whole community.
                            </div>
                            <div class="rpp-landing-section-Btn-div my-3">
                                <a class="btn-content" href="/login">
                                    <span class="btn-title my-auto">Join the Movement!</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="about-third-section" class="about-third-section">
            <div class="about-section-container row mx-auto">
                <div class="col-12 col-lg-6 about-section-card" data-aos="fade-up" data-aos-duration="1000">
                    <div class="about-section-card-1">
                        <div class="about-section-card-content d-flex">
                            <img title="TRU Vision for Global Traders" alt="A cartoon of a man holding a binocular with a lens showing dollar signs, representing the vision of TRU of a better, safer, and more informed online trading" loading="lazy" fetchpriority="high" decoding="async" width="157" height="100" src="<?php echo e(asset ('assets/images/about-images/third-section/card-1-img.webp')); ?>">
                        </div>
                        <div class="about-section-card-title my-2">
                            Our <span>Vision</span>
                        </div>
                        <div class="about-section-card-description">
                            TRU shall be an indispensable organization for every online trader globally, safeguarding and advancing their interests. We transform trading by championing transparency, trust, and community-driven insights. United, we empower traders to make informed decisions and achieve success in the dynamic world of financial technology and online investments. 
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-6 about-section-card" data-aos="fade-up" data-aos-duration="1000">
                    <div class="about-section-card-2">
                        <div class="about-section-card-content d-flex">
                            <img title="TRU Mission to Empower Traders" alt="Graphics of a person with a briefcase climbing a rising graph towards a lightbulb, representing the TRU mission of empowering traders with valuable, credible, and profitable trading resources and support" loading="lazy" fetchpriority="high" decoding="async" width="157" height="100" src="<?php echo e(asset ('assets/images/about-images/third-section/card-2-img.webp')); ?>">
                        </div>
                        <div class="about-section-card-title my-2">
                            Our <span class="mission-title-span">Mission</span>
                        </div>
                        <div class="about-section-card-description">
                        We bring traders worldwide into a unified community to share knowledge and experiences, rate platforms, and protect each other from unethical service providers. By providing members with a collaborative environment, objective information, and dispute resolution system, we instill confidence at every step of their trading.  
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="about-fourth-section" class="about-fourth-section">
            <div class="about-fourth-section-container row mx-auto">
                <div class="about-fourth-section-first-content-title text-center" data-aos="fade-right" data-aos-easing="linear" data-aos-duration="2000">
                    TRU Holistic Approach
                </div>
                <div class="about-fourth-section-first-div">
                    <div class="swiper swiper-container">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="swiper-slide-no ms-auto">
                                    01
                                </div>
                                <div class="swiper-slide-title">
                                    Member-Centric Growth
                                </div>
                                <div class="swiper-slide-description">
                                    Our members are the organization's invaluable assets, as they are integral to our success. The organization ensures the members grow together with TRU by providing, improving, and expanding services and benefits.     
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="swiper-slide-no ms-auto">
                                    02
                                </div>
                                <div class="swiper-slide-title">
                                    Organization's Credibility
                                </div>
                                <div class="swiper-slide-description">
                                    We facilitate and encourage a smooth flow of valuable and unbiased information, empowering members to make informed and sound financial decisions. With the introduction of TRU's quality education program, CommuniTrade, and Rating Board, we established our credibility as a reliable source of trading knowledge. 
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="swiper-slide-no ms-auto">
                                    03
                                </div>
                                <div class="swiper-slide-title">
                                    Community Engagement
                                </div>
                                <div class="swiper-slide-description">
                                    We acknowledge the power of first-hand experiences and unique perspectives in fostering the growth of online traders. At TRU, we cultivate a dynamic and interactive community where traders can initiate discussions, learn, and collaborate on various aspects of online trading.  
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="swiper-slide-no ms-auto">
                                    04
                                </div>
                                <div class="swiper-slide-title">
                                    Protection and Advocacy 
                                </div>
                                <div class="swiper-slide-description">
                                    Our organization advocates for traders' empowerment by providing trading education. Moreover, TRU implements a robust support framework to help traders resolve disputes against their brokers.
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="swiper-slide-no ms-auto">
                                    05
                                </div>
                                <div class="swiper-slide-title">
                                    Educational Outreach
                                </div>
                                <div class="swiper-slide-description">
                                    TRU actively empowers the entire online trading community to make informed financial decisions. We organize events, webinars, and seminars to educate the community about best trading practices, platform selection, and risk management.
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="swiper-slide-no ms-auto">
                                    06
                                </div>
                                <div class="swiper-slide-title">
                                    Innovation and Adaptability 
                                </div>
                                <div class="swiper-slide-description">
                                    The members and the whole online trading community are the core of TRU. Thus, we actively respond to feedback, monitor market trends, and adapt to technological advancements to ensure the members have access to the best tools and information. 
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="swiper-slide-no ms-auto">
                                    07
                                </div>
                                <div class="swiper-slide-title">
                                    Transparency and Accountability
                                </div>
                                <div class="swiper-slide-description">
                                    TRU's core mission is to restore trust in the financial market. We establish an accessible framework to comprehensively present all organizational actions, decisions, and recommendations to members. This approach ensures fidelity to our values, integrity in operations, and accountability.
                                </div>
                            </div>
                        </div>
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                    </div>
                </div>
            </div>
        </section>
        <section id="about-fifth-section" class="about-fifth-section">
            <div class="about-fifth-section-title text-center mx-auto" data-aos="fade-left" data-aos-easing="linear" data-aos-duration="2000">
                TradersUnited. <br><span>Leaving a positive mark for tomorrow.</span>
            </div>
            <div class="about-fifth-section-container row mx-auto">
                <div class="col-12 col-lg-4 about-section-card-fifth" data-aos="fade-right" data-aos-duration="1000">
                    <div class="about-section-card-fifth-1" data-bs-toggle="modal" data-bs-target="#staticBackdrop" onclick="ModalContent1()">
                        <div class="about-section-card-fifth-title mb-2">
                            Environmental
                        </div>
                        <div class="about-section-card-fifth-description mb-2">
                            We promote green corporate practices to support an eco-friendly work environment and inspire our members to adopt a sustainable lifestyle.  
                        </div>
                        <div class="about-section-card-fifth-content mx-auto mt-auto">
                            <img title="TRU Environmental Responsibility" alt="An illustration of a person using a laptop with plants around, promoting sustainable practices." loading="lazy" fetchpriority="high" decoding="async" width="217" height="115" src="<?php echo e(asset ('assets/images/about-images/fifth-section/card-1-img.webp')); ?>">
                        </div>
                        <img title="View button" alt="A button to View the Modal" loading="lazy" fetchpriority="high" decoding="async"  width="25" height="25" src="<?php echo e(asset ('assets/images/CT-images/fifth-section/view-btn.webp')); ?>" class="ms-auto mt-3">
                    </div>
                </div>

                <div class="col-12 col-lg-4 about-section-card-fifth" data-aos="fade-left" data-aos-duration="1000">
                    <div class="about-section-card-fifth-2" data-bs-toggle="modal" data-bs-target="#staticBackdrop" onclick="ModalContent2()">
                        <div class="about-section-card-fifth-title mb-2">
                            Social
                        </div>
                        <div class="about-section-card-fifth-description mb-2">
                            TRU champions inclusive activities and community engagement to ensure everyone has equal access to opportunities and knowledge. 
                        </div>
                        <div class="about-section-card-fifth-content mx-auto mt-auto">
                            <img title="TRU Social Inclusion" alt="A cartoon of two people giving a virtual high-five through mobile screens to represent community engagement and equal access." loading="lazy" fetchpriority="high" decoding="async" width="217" height="115" src="<?php echo e(asset ('assets/images/about-images/fifth-section/card-2-img.webp')); ?>">
                        </div>
                        <img title="View button" alt="A button to View the Modal" loading="lazy" fetchpriority="high" decoding="async" width="25" height="25" src="<?php echo e(asset ('assets/images/CT-images/fifth-section/view-btn.webp')); ?>" class="ms-auto mt-3">
                    </div>
                </div>
                <div class="col-12 col-lg-4 about-section-card-fifth" data-aos="fade-right" data-aos-duration="1000">
                    <div class="about-section-card-fifth-3" data-bs-toggle="modal" data-bs-target="#staticBackdrop" onclick="ModalContent3()">
                        <div class="about-section-card-fifth-title mb-2">
                            Governance
                        </div>
                        <div class="about-section-card-fifth-description mb-2">
                        Upholding transparency, ethical practices, and accountability for a sustainable growth within the organization.
                        </div>
                        <div class="about-section-card-fifth-content mx-auto mt-auto">
                            <img title="TRU Governance and Transparency Commitment" alt="A graphic of a person analyzing trading data on a mobile device with a verified shield icon, emphasizing TRU transparency and ethical practices." loading="lazy" fetchpriority="high" decoding="async" width="217" height="115" src="<?php echo e(asset ('assets/images/about-images/fifth-section/card-3-img.webp')); ?>">
                        </div>
                        <img title="View button" alt="A button to View the Modal" loading="lazy" fetchpriority="high" decoding="async" width="25" height="25" src="<?php echo e(asset ('assets/images/CT-images/fifth-section/view-btn.webp')); ?>" class="ms-auto mt-3">
                    </div>
                </div>
            </div>
        </section>
        <div class="modal fade" id="staticBackdrop" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered card-modal modal-lg">
                <div class="modal-content">
                    <div class="modal-header" style="border: none;">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="d-flex my-3">
                            <div class="content-title-no">1</div>
                            <div class="about-section-card-fifth-title modal-title-1"></div>
                        </div>
                        <div class="about-section-card-fifth-description modal-description-1 my-3"></div>
                        <div class="d-flex my-3">
                            <div class="content-title-no">2</div>
                            <div class="about-section-card-fifth-title modal-title-2"></div>
                        </div>
                        <div class="about-section-card-fifth-description modal-description-2 my-3"></div>
                        <div class="d-flex my-3">
                            <div class="content-title-no">3</div>
                            <div class="about-section-card-fifth-title modal-title-3"></div>
                        </div>
                        <div class="about-section-card-fifth-description modal-description-3 my-3"></div>
                    </div>
                </div>
            </div>
        </div>
        <section id="about-eight-section" class="about-eight-section">
            <div class="about-eight-section-container row mx-auto" data-aos="zoom-in-up" data-aos-duration="2000">
                <div class="about-eight-section-first-div row">
                    <div class="about-eight-section-second-content d-flex col-12 col-md-6">
                        <div class="about-eight-section-first-content-img mx-auto d-flex">
                            <img title="Media Reporters" alt="An illustration of two reporters sitting on a couch with laptops to illustrate the creation of media reports using the TRU media kit." class="m-auto" loading="lazy" decoding="async" width="350" height="205" src="<?php echo e(asset ('assets/images/about-images/eight-section/eight-section-img.webp')); ?>"/>
                        </div>
                    </div>
                    <div class="about-eight-section-first-content d-flex col-12 col-md-6">
                        <div class="my-auto">
                            <div class="about-eight-section-first-content-title my-3">
                            Want to download the Media Kit?
                            </div>
                            <div class="about-section-Btn-div my-3">
                                <a class="btn-content" style="cursor: pointer;" onclick="submit()">
                                    <span class="btn-title my-auto">Download Now</span>
                                </a>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </section> 
        <section id="about-seven-section" class="about-seven-section">
            <div class="about-section-container row mx-auto">
                <div class="about-seven-section-title text-center mx-auto" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="2000">
                    <span>Market Insights</span> that matter
                </div>
                <div class="col-12 col-lg-4 about-section-cards-seven" data-aos="fade-right" data-aos-duration="1000">
                    <div class="about-section-card-seven">
                        <div class="about-section-card-seven-content d-flex">
                            <img class="m-auto" width="243" height="127" loading="lazy" decoding="async" src="https://blog.tradersunited.org/wp-content/uploads/2024/04/Forex-Trading-Chart-1.png" alt="A closeup image of a forex trading chart for the blog stop-loss and take profit in forex" width="100%">
                        </div>
                        <div class="about-section-card-seven-date d-flex gap-2 mb-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M1.89474 9C1.89474 5.07587 5.07587 1.89474 9 1.89474C12.9241 1.89474 16.1053 5.07587 16.1053 9C16.1053 12.9241 12.9241 16.1053 9 16.1053C5.07587 16.1053 1.89474 12.9241 1.89474 9ZM9 0C4.02944 0 0 4.02944 0 9C0 13.9706 4.02944 18 9 18C13.9706 18 18 13.9706 18 9C18 4.02944 13.9706 0 9 0ZM9.47368 6.63157C9.47368 6.10836 9.04953 5.6842 8.52632 5.6842C8.0031 5.6842 7.57895 6.10836 7.57895 6.63157V9.71052C7.57895 10.0246 7.70371 10.3258 7.92579 10.5479C8.14788 10.77 8.44909 10.8947 8.76316 10.8947H12.7895C13.3127 10.8947 13.7368 10.4706 13.7368 9.94736C13.7368 9.42414 13.3127 8.99999 12.7895 8.99999H9.47368V6.63157Z" fill="#414141"/>
                            </svg>
                            <div class="about-section-card-seven-date-text">
                            2024/04/25. 11:13PM 
                            </div>
                        </div>
                        <div class="about-section-card-seven-title mb-2">
                            Stop-Loss and Take Profit in FX: The Definition and How to Use
                        </div>
                        <div class="about-section-card-seven-description mb-2">
                            Stop-loss and take-profit orders let you exit a position even when you're nowhere near your device. You program the platform to close a position automatically.
                        </div>
                        <a href="https://blog.tradersunited.org/stop-loss-and-take-profit-guide/" class="about-section-card-seven-btn mt-auto">Show more</a>
                    </div>
                </div>

                <div class="col-12 col-lg-4 about-section-cards-seven" data-aos="fade-left" data-aos-duration="1000">
                    <div class="about-section-card-seven">
                        <div class="about-section-card-seven-content d-flex">
                            <img class="m-auto" width="243" height="127" loading="lazy" decoding="async" src="https://blog.tradersunited.org/wp-content/uploads/2024/04/Signs-of-Scam-Brokers.png" alt="An image of a mysterious and suspicious person in front of a trading device, representing the signs of scam brokers" width="100%">
                        </div>
                        <div class="about-section-card-seven-date d-flex gap-2 mb-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M1.89474 9C1.89474 5.07587 5.07587 1.89474 9 1.89474C12.9241 1.89474 16.1053 5.07587 16.1053 9C16.1053 12.9241 12.9241 16.1053 9 16.1053C5.07587 16.1053 1.89474 12.9241 1.89474 9ZM9 0C4.02944 0 0 4.02944 0 9C0 13.9706 4.02944 18 9 18C13.9706 18 18 13.9706 18 9C18 4.02944 13.9706 0 9 0ZM9.47368 6.63157C9.47368 6.10836 9.04953 5.6842 8.52632 5.6842C8.0031 5.6842 7.57895 6.10836 7.57895 6.63157V9.71052C7.57895 10.0246 7.70371 10.3258 7.92579 10.5479C8.14788 10.77 8.44909 10.8947 8.76316 10.8947H12.7895C13.3127 10.8947 13.7368 10.4706 13.7368 9.94736C13.7368 9.42414 13.3127 8.99999 12.7895 8.99999H9.47368V6.63157Z" fill="#414141"/>
                            </svg>
                            <div class="about-section-card-seven-date-text">
                                2024/04/25. 03:13PM 
                            </div>
                        </div>
                        <div class="about-section-card-seven-title mb-2">
                            Trading on Eggshells: Tell-tale Signs of Scam Brokers
                        </div>
                        <div class="about-section-card-seven-description mb-2">
                        Online trading is profitable, but there are risks of scams and fraud. Read on and find out how to identify scam brokers and avoid investment ruins.
                        </div>

                        <a href="https://blog.tradersunited.org/signs-of-scam-brokers/" class="about-section-card-seven-btn mt-auto">Show more</a>
                    </div>
                </div>
                <div class="col-12 col-lg-4 about-section-cards-seven" data-aos="fade-right" data-aos-duration="1000">
                    <div class="about-section-card-seven">
                    <div class="about-section-card-seven-content d-flex">
                        <img class="m-auto" width="243" height="127" loading="lazy" decoding="async" src="https://blog.tradersunited.org/wp-content/uploads/2024/04/Cryptocurrencies-2.png" alt="Digital illustrations depicting three cryptocurrencies: Litecoin, Ethereum, and Bitcoin." width="100%">
                        </div>
                        <div class="about-section-card-seven-date d-flex gap-2 mb-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M1.89474 9C1.89474 5.07587 5.07587 1.89474 9 1.89474C12.9241 1.89474 16.1053 5.07587 16.1053 9C16.1053 12.9241 12.9241 16.1053 9 16.1053C5.07587 16.1053 1.89474 12.9241 1.89474 9ZM9 0C4.02944 0 0 4.02944 0 9C0 13.9706 4.02944 18 9 18C13.9706 18 18 13.9706 18 9C18 4.02944 13.9706 0 9 0ZM9.47368 6.63157C9.47368 6.10836 9.04953 5.6842 8.52632 5.6842C8.0031 5.6842 7.57895 6.10836 7.57895 6.63157V9.71052C7.57895 10.0246 7.70371 10.3258 7.92579 10.5479C8.14788 10.77 8.44909 10.8947 8.76316 10.8947H12.7895C13.3127 10.8947 13.7368 10.4706 13.7368 9.94736C13.7368 9.42414 13.3127 8.99999 12.7895 8.99999H9.47368V6.63157Z" fill="#414141"/>
                            </svg>
                            <div class="about-section-card-seven-date-text">
                                2024/04/24. 9:13AM  
                            </div>
                        </div>
                        <div class="about-section-card-seven-title mb-2">
                            Decrypting Crypto: A Beginner-Friendly Guide to Cryptocurrencies
                        </div>
                        <div class="about-section-card-seven-description mb-2">
                            Becoming familiar with cryptocurrencies can be hard for beginners. Make it easier with this guide to digital currencies.
                        </div>

                        <a href="https://blog.tradersunited.org/guide-to-cryptocurrencies/" class="about-section-card-seven-btn mt-auto">Show more</a>
                    </div>
                </div>
            </div>
        </section>
        <section id="about-eleventh-section" class="about-eleventh-section">
            <div class="about-eleventh-section-container row mx-auto" data-aos="zoom-in-up" data-aos-duration="2000">
                <div class="about-eleventh-section-first-div row">
                    <div class="about-eleventh-section-first-content col-12 col-md-6 order-2 order-md-1">
                        <div class="about-eleventh-section-first-content-title my-3">Engage. Collaborate. Succeed.</div>
                        <div class="about-section-Btn-div my-3">
                            <a class="btn-content mx-auto" href="/register">
                                <span class="btn-title my-auto">Be a TRU member</span>
                            </a>
                        </div>
                    </div>
                    <div class="about-eleventh-section-second-content col-12 col-md-6 order-1 order-md-2">
                        <div class="about-eleventh-section-first-content-img mx-auto d-flex">
                            <img title="Skyrocket trading opportunities with the community" alt="A cartoon of individuals on a rocket, highlighting the dynamic and supportive environment of the TRU community for achieving trading success" class="mx-auto" loading="lazy" decoding="async" width="350" src="<?php echo e(asset ('assets/images/about-images/eleventh-section/eleventh-section-img.webp')); ?>" />
                        </div>
                    </div>
                </div>
            </div>
        </section> 
    </div>
    <div class="modal show" id="media_kit_Modal" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel">
        <div class="modal-dialog modal-dialog-centered modal-lg ">
            <div class="modal-content media-kit-modal-content">
                <div class="d-flex d-lg-none mb-auto w-100 p-1">
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body media-kit-modal-body">
                    <div class="row">
                        <div class="col-12 col-lg-6 d-flex  p-3 p-lg-5">
                            <div class="media_kit_form_div my-auto w-100 p-3">
                                <div class="media_kit_title">Media Kit</div>
                                <div class="media_kit_description mb-2">Get our latest brand guides, assets and elements</div>
                                <div class="mb-2">
                                    <label for="media_kit_full_name" class="media_kit_label">Full Name:</label>
                                    <input type="email" class="media_kit_form_control form-control" id="media_kit_full_name" name="media_kit_full_name" placeholder="John Doe">
                                    <div class="valid-feedback">
                                        Looks good!
                                    </div>
                                </div>
                                <div class="mb-2">
                                    <label for="media_kit_email" class="media_kit_label">Email:</label>
                                    <input type="email" class="media_kit_form_control form-control" id="media_kit_email" name="media_kit_email" placeholder="email@company.com">
                                </div>
                                <div class="mb-2" id="phone_modal_div">
                                    <label for="media_kit_phone" class="media_kit_label">Phone Number</label>
                                    <input type="tel" class="media_kit_form_control form-control" id="media_kit_phone" name="media_kit_phone">
                                </div>
                                <div class="w-100 d-flex mt-3">
                                    <button id="media_kit_submit_btn" class="btn media_kit_submit_btn mx-auto" onclick="submitMediaKitForm()">Download Now</button>
                                </div>
                            </div>
                        </div>
                        <div class="d-none d-lg-flex col-lg-6 d-flex">
                            <div class="media_kit_img_content">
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
        window.addEventListener("load", function () {
            var swiper;
            var swiper = new Swiper(".swiper-container", {
                slidesPerView: "auto",
                spaceBetween: 20,
                loop: !0,
                navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" },
                pagination: { el: ".swiper-pagination", clickable: !0 },
                on: {
                    click(event) {
                        console.log("event.target", this.clickedIndex);
                        mySwiper.slideTo(this.clickedIndex);
                    },
                },
            });
        });
        function ModalContent1() {
            var title1 = document.querySelector(".modal-title-1");
            var description1 = document.querySelector(".modal-description-1");
            var title2 = document.querySelector(".modal-title-2");
            var description2 = document.querySelector(".modal-description-2");
            var title3 = document.querySelector(".modal-title-3");
            var description3 = document.querySelector(".modal-description-3");
            title1.innerHTML = "Paperless Work Systems";
            description1.innerHTML =
                "TRU is together with the environmental giants in battling deforestation and pollution. We implement a paperless work environment with the workplace to lessen, if not eliminate, paper usage in the operations. The organization develops and utilizes state-of-the-art technologies to minimize unnecessary paper waste. TRU promotes the utilization of digital documents, online data storage, and streamline workflows through digital software to support and sustain this initiative.";
            title2.innerHTML = "Promoting Energy and Water Conservation";
            description2.innerHTML =
                "Among TRU's main environmental initiatives is promoting the best practices to combat the issue of climate change. The organization values essential knowledge regarding energy and water conservation, thus actively raising awareness about the issue to the general public. TRU dedicated its resources to developing energy-efficient technologies and promoting water-saving practices to all its stakeholders. We ensure a plethora of quality and informed educational content to encourage energy and water conservation to partake in the movement.";
            title3.innerHTML = "Initiation of Go-Green Activities";
            description3.innerHTML =
                "TRU believes that collective efforts can bring about positive changes. The organization actively encourages all the stakeholders to participate in its Go-Green initiatives, such as tree planting, recycling, and engaging in environmental seminars. These communal activities foster a shared understanding of and appreciation for the environment. As an integral part of our commitment to sustainability, TRU organizes and facilitates eco-friendly programs to educate its members on these essential conservation practices.";
            var modalContent = document.querySelector(".modal-content");
            modalContent.style.fill = "var(--light-blue, #9AD9FF)";
            modalContent.style.filter = "drop-shadow(0px 12px 24px rgba(154, 217, 255, 0.48))";
            modalContent.style.backgroundColor = "#9AD9FF";
            var contentTitleNo = document.querySelectorAll(".content-title-no");
            contentTitleNo.forEach(function (title) {
                title.style.backgroundColor = "#58ADE0";
                title.style.color = "#36607A";
            });
        }
        function ModalContent2() {
            var title1 = document.querySelector(".modal-title-1");
            var description1 = document.querySelector(".modal-description-1");
            var title2 = document.querySelector(".modal-title-2");
            var description2 = document.querySelector(".modal-description-2");
            var title3 = document.querySelector(".modal-title-3");
            var description3 = document.querySelector(".modal-description-3");
            title1.innerHTML = "Promote workplace diversity, equity, and inclusion by hiring, training, and retaining employees from different backgrounds, cultures, and perspectives.";
            description1.innerHTML =
                "The organization continuously allot resources to create rich, constructive working scenes that actively contribute to executive decisions and production. The Boards of Directors are hands-on in hiring, training, and retaining employees despite varying backgrounds. We value every mind and perspective in creating and enriching TRU to ensure a worthy and satisfying experiences for the customers.";
            title2.innerHTML = "Support social causes through programs aimed to help communities, and donating, volunteering, and partnering with non-profit organizations, charities, and local groups.";
            description2.innerHTML =
                "TRU positions itself together with society and the whole community of traders. Our company brings back the opportunities, support, and trust given to the organization by society and the community. With that, TRU will initiate programs and campaigns to reach communities that need education, support, and recovery from social issues.";
            title3.innerHTML = "Enhance customer satisfaction and loyalty by offering quality products and services, engaging in ethical marketing, and addressing customer feedback and complaints.";
            description3.innerHTML =
                "At TRU, our utmost priority is to provide the best services and benefits to all its members. Our promise is manifested by continuously enriching the quality of our products, services, and content. Through the stakeholders' continuous feedback, TRU aims to be on a constant growth and meet our primary goal of being a community-centric organization.";
            var modalContent = document.querySelector(".modal-content");
            modalContent.style.fill = "var(--light-gold, #FFCA5D)";
            modalContent.style.filter = "drop-shadow(0px 12px 24px rgba(255, 202, 93, 0.48))";
            modalContent.style.backgroundColor = "#FFCA5D";
            var contentTitleNo = document.querySelectorAll(".content-title-no");
            contentTitleNo.forEach(function (title) {
                title.style.backgroundColor = "#E7AA2D";
                title.style.color = "#7D5E20";
            });
        }
        function ModalContent3() {
            var title1 = document.querySelector(".modal-title-1");
            var description1 = document.querySelector(".modal-description-1");
            var title2 = document.querySelector(".modal-title-2");
            var description2 = document.querySelector(".modal-description-2");
            var title3 = document.querySelector(".modal-title-3");
            var description3 = document.querySelector(".modal-description-3");
            title1.innerHTML = "Adopt a robust corporate governance structure that ensures accountability, oversight, and compliance of the board of directors, management, and employees.";
            description1.innerHTML =
                "TRU takes pride in every systematic approach implemented in all its operations, decisions, and changes. Organization has developed and documented a comprehensive framework, rules, practices, and processes that ensure smooth product, service, and content decision-making.";
            title2.innerHTML = "Engage in constructive dialogue and collaboration with shareholders, regulators, and other stakeholders on ESG issues and opportunities.";
            description2.innerHTML =
                "At TRU, we place immense value on the voices of every individual that makes TRU what it is now. We provide a platform for everyone to contribute towards our organization's ESG success. The ideas manifested and created in a collective space will lead to a more dependable and trustworthy approach to initiating programs and activities for ESG issues.";
            title3.innerHTML = "Disclose ESG performance and progress through regular and reliable reporting, auditing, and verification.";
            description3.innerHTML =
                "TRU upholds its core value; transparency and accountability. The organization aims to build trust-oriented relationships with the members and the whole online trading community. To achieve this level of trust, TRU is committed to providing timely updates, reports, and audits that authenticate all the activities and resources used in the organization ESG initiatives.";
            var modalContent = document.querySelector(".modal-content");
            modalContent.style.fill = "var(--light-green, #8ECB86)";
            modalContent.style.filter = "drop-shadow(0px 12px 24px rgba(142, 203, 134, 0.48))";
            modalContent.style.backgroundColor = "#8ECB86";
            var contentTitleNo = document.querySelectorAll(".content-title-no");
            contentTitleNo.forEach(function (title) {
                title.style.backgroundColor = "#6CB063";
                title.style.color = "#40623B";
            });
        }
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
        document.addEventListener("DOMContentLoaded", function () {
            const phoneInput = document.querySelector("#phone");
            const iti = window.intlTelInput(phoneInput, {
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
            phoneInput.addEventListener("input", function () {
                reset();
                if (!phoneInput.value.trim()) {
                    showError("Required");
                    phoneInput.classList.add("is-invalid");
                } else if (iti.isValidNumber()) {
                    phoneInput.classList.add("is-valid");
                } else {
                    const errorCode = iti.getValidationError();
                    const msg = errorMap[errorCode] || "Invalid number";
                    showError(msg);
                    phoneInput.classList.add("is-invalid");
                }
            });
            const reset = () => {
                phoneInput.classList.remove("is-valid", "is-invalid");
            };
            const showError = (msg) => {
                console.error(msg);
                phoneInput.classList.add("is-invalid");
            };
            phoneInput.addEventListener("countrychange", () => {
                phoneInput.value = "";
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
            const full_name = document.getElementById("media_kit_full_name");
            const email = document.getElementById("media_kit_email");
            const phone = document.getElementById("media_kit_phone");
            const media_kit_submit_btn = document.getElementById("media_kit_submit_btn");
            media_kit_submit_btn.disabled = !0;
            media_kit_submit_btn.innerHTML = "Loading...";
            fetch("/submit-media-kit-form", { method: "POST", headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": "<?php echo e(csrf_token()); ?>" }, body: JSON.stringify({ full_name: full_name.value, email: email.value, phone: phone.value }) })
                .then((response) => {
                    if (!response.ok) {
                        throw new Error("Network response was not ok");
                    }
                    return response.json();
                })
                .then((data) => {
                    if (data == 0) {
                        Swal.fire({ title: "Thank you!", text: "Thank you for keep supporting us TRU!", icon: "success" });
                        full_name.value = "";
                        email.value = "";
                        phone.value = "";
                        full_name.classList.remove("is-valid", "is-invalid");
                        email.classList.remove("is-valid", "is-invalid");
                        phone.classList.remove("is-valid", "is-invalid");
                        media_kit_submit_btn.disabled = !1;
                        media_kit_submit_btn.innerHTML = "Download Now";
                        const fileUrl = "<?php echo e(asset('assets/downloadable/Media_kit.zip')); ?>";
                        const a = document.createElement("a");
                        a.href = fileUrl;
                        a.download = "Media_kit.zip";
                        document.body.appendChild(a);
                        a.click();
                        document.body.removeChild(a);
                    } else if (data == 1) {
                        full_name.classList.remove("is-valid", "is-invalid");
                        email.classList.remove("is-valid", "is-invalid");
                        phone.classList.remove("is-valid", "is-invalid");
                        full_name.classList.add("is-invalid");
                        media_kit_submit_btn.disabled = !1;
                        media_kit_submit_btn.innerHTML = "Download Now";
                    } else if (data == 2) {
                        full_name.classList.remove("is-valid", "is-invalid");
                        email.classList.remove("is-valid", "is-invalid");
                        phone.classList.remove("is-valid", "is-invalid");
                        email.classList.add("is-invalid");
                        media_kit_submit_btn.disabled = !1;
                        media_kit_submit_btn.innerHTML = "Download Now";
                    } else if (data == 3) {
                        full_name.classList.remove("is-valid", "is-invalid");
                        email.classList.remove("is-valid", "is-invalid");
                        phone.classList.remove("is-valid", "is-invalid");
                        phone.classList.add("is-invalid");
                        media_kit_submit_btn.disabled = !1;
                        media_kit_submit_btn.innerHTML = "Download Now";
                    }
                })
                .catch((error) => {
                    console.error("There was a problem with the fetch operation:", error);
                    alert("Failed to send this Request, Kindly try it again later.");
                    media_kit_submit_btn.disabled = !1;
                    media_kit_submit_btn.innerHTML = "Download Now";
                });
        }
        function submitForm() {
            const firstName = document.getElementById("First_name");
            const lastName = document.getElementById("Last_name");
            const email = document.getElementById("Email_address");
            const phone = document.getElementById("phone");
            const message = document.getElementById("message");
            const submitButton = document.getElementById("Contact_us_submit_btn");
            submitButton.disabled = !0;
            submitButton.innerHTML = "Loading...";
            fetch("/submit-form", {
                method: "POST",
                headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": "<?php echo e(csrf_token()); ?>" },
                body: JSON.stringify({ company_name: "No Company Name", first_name: firstName.value, last_name: lastName.value, email: email.value, phone: phone.value, message: message.value, subject: 0 }),
            })
                .then((response) => {
                    if (!response.ok) {
                        throw new Error("Network response was not ok");
                    }
                    return response.json();
                })
                .then((data) => {
                    if (data == 0) {
                        Swal.fire({ title: "Your message has been sent", text: "We will get in touch with you soon. Please keep your lines open.", icon: "success" });
                        firstName.value = "";
                        lastName.value = "";
                        email.value = "";
                        phone.value = "";
                        message.value = "";
                        submitButton.disabled = !1;
                        submitButton.innerHTML = "Sent";
                    } else if (data == 1) {
                        alert("You can't use this Email, Kindly try it again with another one.");
                        email.value = "";
                        email.focus();
                        submitButton.disabled = false;
                        submitButton.innerHTML = "Send";
                    } else {
                        alert("Failed to send this Request, Kindly try it again later.");
                        submitButton.disabled = !1;
                        submitButton.innerHTML = "Send";
                    }
                })
                .catch((error) => {
                    console.error("There was a problem with the fetch operation:", error);
                    alert("Failed to send this Request, Kindly try it again later.");
                    submitButton.disabled = !1;
                    submitButton.innerHTML = "Send";
                });
        }
    </script>
    <script>
        function saveEmail() {
            var email = document.getElementById("landing-email").value;
            document.querySelector(".sign-up-input-btn").disabled = !0;
            document.getElementById("landing-email").disabled = !0;
            document.querySelector(".spinner").style.display = "block";
            document.querySelector(".sign-up-input-btn-txt").style.display = "none";
            if (validateEmail(email)) {
                fetch("/api/user-save-email", { method: "POST", headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": "<?php echo e(csrf_token()); ?>" }, body: JSON.stringify({ email: email }) })
                    .then((response) => {
                        if (!response.ok) throw new Error("Network response was not ok");
                        return response.json();
                    })
                    .then((data) => {
                        switch (data) {
                            case 0:
                                localStorage.setItem("signupEmail", email);
                                window.location.href = "/register";
                                break;
                            case 1:
                                Swal.fire({
                                    title: "Verify your Email",
                                    text: `Please confirm your email address to log into TradersUnited. We've sent the verification link to ${email}.`,
                                    footer: "Can’t find us? We might be in your email spam.",
                                    confirmButtonText: "Okay",
                                    imageUrl: "<?php echo e(asset('assets/images/auth/register/alert_1.webp')); ?>",
                                }).then(() => {
                                    window.location.reload();
                                });
                                break;
                            case 2:
                                Swal.fire({
                                    title: "Welcome Back!",
                                    text: "You've already registered with TradersUnited. Please proceed to log in to get started with TRU.",
                                    footer: 'Forgot your password? <a href="/forgot-password">Reset it here.</a>',
                                    confirmButtonText: "Proceed to Log-In",
                                    imageUrl: "<?php echo e(asset('assets/images/auth/register/alert_1.webp')); ?>",
                                    showCloseButton: !0,
                                }).then((result) => {
                                    if (result.value) {
                                        window.location.href = "/login";
                                    } else {
                                        document.getElementById("landing-email").value = "";
                                        document.querySelector(".sign-up-input-btn").disabled = !1;
                                        document.getElementById("landing-email").disabled = !1;
                                        document.querySelector(".spinner").style.display = "none";
                                        document.querySelector(".sign-up-input-btn-txt").style.display = "block";
                                    }
                                });
                                break;
                            case 3:
                                alert("You can't use this Email. Please provide another email.");
                                break;
                            default:
                                alert("Unexpected response from the server.");
                        }
                    })
                    .catch((error) => {
                        Swal.fire({
                            title: "Please try again",
                            text: "Oh, snap! An unexpected error occurred while we were verifying your registration. Please register again.",
                            footer: 'If this happens again, please try registering again at a later time. Got a question? Contact our Support Team at <a href="mailto:support@tradersunited.org">support@tradersunited.org</a>',
                            confirmButtonText: "Confirm",
                            imageUrl: "<?php echo e(asset('assets/images/auth/error.webp')); ?>",
                            imageAlt: "Custom image",
                        });
                        document.querySelector(".sign-up-input-btn").disabled = !1;
                        document.getElementById("landing-email").disabled = !1;
                        document.querySelector(".spinner").style.display = "none";
                        document.querySelector(".sign-up-input-btn-txt").style.display = "block";
                    });
            } else {
                alert("Please enter a valid email address.");
                document.querySelector(".sign-up-input-btn").disabled = !1;
                document.getElementById("landing-email").disabled = !1;
                document.querySelector(".spinner").style.display = "none";
                document.querySelector(".sign-up-input-btn-txt").style.display = "block";
            }
        }
        function validateEmail(email) {
            return /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(String(email).toLowerCase());
        }
    </script>
<?php $__env->stopSection(); ?> 
<?php echo $__env->make('header.subpage', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Support Manager\Desktop\tru-international\james - TRU\tru-international\Website - Test\tru-international\resources\views/pages/about.blade.php ENDPATH**/ ?>