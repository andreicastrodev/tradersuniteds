 
<?php $__env->startSection('additional-head-content'); ?>
    <link rel="preload" as="image" href="<?php echo e(asset('assets/images/CT-images/landing-section/picture.webp')); ?>">
    <link rel="preload" as="image" href="<?php echo e(asset('assets/images/CT-images/second-section/second-section-img-new.webp')); ?>?v=1.0.1">
    <link rel="preload" as="image" href="<?php echo e(asset('assets/images/CT-images/second-section/second-section-message.webp')); ?>">
    <link rel="preload" as="image" href="<?php echo e(asset('assets/images/CT-images/second-section/second-section-message-2.webp')); ?>">
    <link rel="preload" as="image" href="<?php echo e(asset('assets/images/CT-images/second-section/second-section-message-3.webp')); ?>"> 
    <?php echo $__env->make('pages.components.pages.communitrade_css', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <style>
        .faq-hidden{display:none}.faq-profiles{border-radius: 60px;}.ct-sixth-section-show-more{cursor:pointer}.email-input-section{margin-top:24px;margin-left:auto;margin-right:auto}.email-input-div{border-radius:32px;background:#e7e7e7;display:flex;padding:6px 0 6px 10px;align-items:center;height:42px;max-width:400px;position:relative}.landing-section-email-input{box-shadow:none!important;border:none!important;color:#414141;font-size:15px!important;font-weight:600!important;background-color:#e7e7e7}.landing-section-email-input:focus{background-color:#e7e7e7}.spinner{display:none;animation:1s linear infinite spin}@media (min-width:768px){.email-input-section{margin-left:0;margin-right:auto}.rpp-landing-section-first-content-title{text-align:start}}@keyframes  spin{0%{transform:rotate(0)}100%{transform:rotate(360deg)}}.swal2-title{padding:0 1em!important;font-weight:700}.swal2-footer,.swal2-html-container{font-weight:400}.swal2-cancel,.swal2-confirm{border:none;border-radius:64px!important;background-color:#1681c2!important;background:#1681c2;color:#fff;text-align:center;font-size:15px!important;font-weight:700;box-shadow:none}.swal2-cancel:hover:not(:disabled),.swal2-confirm:hover:not(:disabled){background-color:#9ad9ff!important;color:#fff}.swal2-cancel:focus:not(:disabled),.swal2-confirm:focus:not(:disabled){background-color:#1681c2!important;color:#fff;border:2px solid #1681c2;box-shadow:none}
        .swiper-pagination-bullet {width: 12px !important;height: 12px !important;}
    </style>
<?php $__env->stopSection(); ?> 
<?php $__env->startSection('content'); ?> 
    <div class="main">
        <section id="ct-landing-section d-flex" class="ct-landing-section">
            <div class="ct-landing-section-container">
                <div class="ct-landing-section-first-div row">
                    <div class="ct-landing-section-first-content d-flex col-12 col-md-6">
                        <div class="my-auto ct-landing-section-first-content-txt d-flex">
                            <h1 class="ct-landing-section-first-content-title my-3">No Noise, No Bias</h1>
                            <div class="ct-landing-section-first-content-description my-3">Just a thriving community built on trust, learning, and real connections.</div>
                            <?php if(auth()->guard()->guest()): ?>
                            <div class="email-input-section mb-3">
                                <div class="email-input-div">
                                    <input type="text" class="form-control landing-section-email-input" id="landing-email" aria-describedby="emailHelp" placeholder="Enter your Email">
                                    <button class="save-email-button sign-up-input-btn Be_a_TRU d-flex" onclick="saveEmail()">
                                        <img decoding="async" class="spinner m-auto" height="24" width="24" src="<?php echo e(asset ('assets/images/Home-images/landing-section/spinner.webp')); ?>?v=1.0.8" title="Loading spinner for waiting of response" alt="spinner">
                                        <div class="save-email-button-txt m-auto sign-up-input-btn-txt">Sign Up for FREE</div>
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
                    <div class="ct-landing-section-second-content d-flex col-12 col-md-6">
                        <div class="mx-auto my-auto">
                            <div class="ct-landing-section-first-content-img">
                                <!-- <img title="Diverse People Coming Together" alt="A graphic showing a diverse group of people forming a big hug, showcasing the inclusive community of TradersUnited" width="350" height="288" fetchpriority="high" decoding="async" src="<?php echo e(asset ('assets/images/CT-images/landing-section/picture.webp')); ?>" /> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="ct-second-section" class="ct-second-section">
            <div class="ct-second-section-container row mx-auto">
                <div class="ct-second-section-first-div row">
                    <div class="ct-second-section-first-content d-flex col-12 col-md-6 order-2 order-xl-1">
                        <div class="mx-auto">
                            <div class="ct-second-section-first-content-img">
                                <img class="w-100" title="CommuniTrade Livestream Feature" alt="A media showcasing what a user can do on the CommuniTrade platform to represent the supportive and resourceful trading community." loading="lazy" fetchpriority="high" decoding="async" src="<?php echo e(asset ('assets/images/CT-images/second-section/full-second-section-img-new.png')); ?>?v=1.0.1" />
                            </div>
                        </div>
                    </div>
                    <div class="ct-second-section-second-content d-flex col-12 col-md-6 order-1 order-xl-2">
                        <div class="m-auto">
                            <div class="ct-second-section-first-content-title my-3">A home for <span>80 Million Online Traders</span></div>
                            <div class="ct-second-section-first-content-description my-3">
                                Interact and grow with the rest of the online trading community. Experience genuine connections and gain valuable trading insights for success in the financial market.
                            </div>
                            <div>
                                <a class="btn-content" href="/login">
                                    <span class="btn-title my-auto">Be part of the CommuniTrade</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="ct-third-section" class="ct-third-section">
            <div class="ct-third-section-container row mx-auto">
                <div class="ct-third-section-first-div row" data-aos="fade-up" data-aos-duration="2000">
                    <div class="ct-third-section-first-content-title text-center mx-auto order-md-1" data-aos="flip-up" data-aos-easing="linear" data-aos-duration="1000">Connecting you to <span>TRU insights and trading knowledge</span></div>
                    <div class="ct-third-section-first-content d-flex col-12 col-md-6 order-md-3" data-aos="flip-right" data-aos-duration="1000">
                        <div class="mx-auto">
                            <div class="ct-third-section-first-content-img">
                                <video width="350" height="350" autoplay loop muted playsinline>
                                    <source src="<?php echo e(asset('assets/images/CT-images/third-section/third-section-img.webm')); ?>?v=1.0.1" type="video/webm" />
                                    Your browser does not support the video tag.
                                </video>
                            </div>
                        </div>
                    </div>
                    <div class="ct-third-section-third-content d-flex col-12 col-md-6 order-md-2" data-aos="flip-left" data-aos-duration="1000">
                        <div class="accordion accordion-flush w-100" id="accordionFlushExample1">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="flush-headingOne">
                                        <button class="accordion-button collapsed d-flex" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">Create meaningful bonds</button>
                                    </h2>
                                <div id="flush-collapseOne" class="accordion-collapse collapse" aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample1">
                                    <div class="accordion-body">Interact, learn, and succeed together with the thousands of traders worldwide with CommuniTrade, an informative, resource-filled, and respectful space.</div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="flush-headingTwo">
                                        <button class="accordion-button collapsed d-flex" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">Find the best resources</button>
                                    </h2>
                                <div id="flush-collapseTwo" class="accordion-collapse collapse" aria-labelledby="flush-headingTwo" data-bs-parent="#accordionFlushExample1">
                                    <div class="accordion-body">Sharpen your trading knowledge through the first-hand experiences of the community, TRU initiated discussions, and expertly curated courses to succeed in the financial market.</div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="flush-headingThree">
                                        <button class="accordion-button collapsed d-flex" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">Get inspired and inspire others</button>
                                    </h2>
                                <div id="flush-collapseThree" class="accordion-collapse collapse" aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample1">
                                    <div class="accordion-body">Learn from the best and help others reach their full potential. This is more than just a learning space, it gives you opportunities to share your knowledge, insights, and expertise to help fellow traders succeed.</div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="flush-headingFourth">
                                        <button class="accordion-button collapsed d-flex" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseFour" aria-expanded="false" aria-controls="flush-collapseFour">Never miss out on trading opportunities</button>
                                    </h2>
                                <div id="flush-collapseFour" class="accordion-collapse collapse" aria-labelledby="flush-headingFourth" data-bs-parent="#accordionFlushExample1">
                                    <div class="accordion-body">Stay in the know with the market insights, market events, and trading signals with dedicated spaces for Forex, Crypto, Indices, Stocks, and Commodities forums.</div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="flush-headingFifth">
                                        <button class="accordion-button collapsed d-flex" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseFive" aria-expanded="false" aria-controls="flush-collapseFive">Leverage educational discussions</button>
                                    </h2>
                                <div id="flush-collapseFive" class="accordion-collapse collapse" aria-labelledby="flush-headingFifth" data-bs-parent="#accordionFlushExample1">
                                    <div class="accordion-body">Enrich and stimulate trading minds with CommuniTrade’s Discussion Board, a dedicated space for traders to participate in expert-initiated discussions. Enjoy a space with no disinformation</div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="flush-headingSixth">
                                        <button class="accordion-button collapsed d-flex" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseSix" aria-expanded="false" aria-controls="flush-collapseSix">Thrive in a safe and healthy community</button>
                                    </h2>
                                <div id="flush-collapseSix" class="accordion-collapse collapse" aria-labelledby="flush-headingSixth" data-bs-parent="#accordionFlushExample1">
                                    <div class="accordion-body">Rest assured all interactions, discussions, and issue resolutions are done with utmost respect due to active moderation to ensure the adherence of every member to community guidelines.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="ct-fourth-section" class="ct-fourth-section" style="overflow: hidden;">
            <div class="ct-fourth-section-title text-center mx-auto">Members Spotlight</div>
            <div class="ct-fourth-section-container" data-aos="flip-down" data-aos-duration="1000">
                <div class="swiper mySwiper">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="swiper-slide-div">
                                <div class="spotlight-img-div">
                                    <img alt="Decoration Images" loading="lazy" decoding="async" src="<?php echo e(asset ('assets/images/CT-images/comments-images/jones.webp')); ?>" width="60" height="60" />
                                </div>
                                <div class="spotlight-text-div">
                                    <div class="spotlight-name"><span>Jonas Quintos</span>, Philippines</div>
                                    <div class="spotlight-comment">"Betting everything to say that TRU and CommuniTrade helped me eliminate all the rookie mistakes I used to have in me. I was really itching to start trading back before I joined TRU. But I never dared to. It’s a real pain to look for reliable trading information, brokers, you name it... I don’t want to risk my money!<br/><br/> Thankfully, I came across TRU’s FB post and saw their CommuniTrade! So far, all the advice I’ve been given has proven helpful and helped me turn some would-be losses into profits. Big thanks to TRU and all the awesome folks here!”</div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="swiper-slide-div">
                                <div class="spotlight-img-div">
                                    <img width="60" height="60" alt="Decoration Images" loading="lazy" decoding="async" src="<?php echo e(asset ('assets/images/CT-images/comments-images/kgosi.webp')); ?>" />
                                </div>
                                <div class="spotlight-text-div">
                                    <div class="spotlight-name"><span>Kgosi Molefe</span>, Botswana</div>
                                    <div class="spotlight-comment">“Eyes here ETH Traders!!<br/> ETH continues to soar toward $5,000 despite SEC regulatory review and its plan to define it as a security. Was not expecting that! 🤯 Anyway, here’s what ETH market looks like now… It’s been up since yesterday!”</div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="swiper-slide-div">
                                <div class="spotlight-img-div">
                                <img width="60" height="60" alt="Decoration Images" loading="lazy" decoding="async" src="<?php echo e(asset ('assets/images/CT-images/comments-images/sofia.webp')); ?>" />
                                </div>
                                <div class="spotlight-text-div">
                                    <div class="spotlight-name"><span>Sofia Ramirez</span>, Costa Rica</div>
                                    <div class="spotlight-comment">“I’m more of a crypto trader but I wanna dip into other markets like forex and stocks. Good thing CommuniTrade has a dedicated spaces for all instruments out there, so I got to learn from forex and stock traders themselves. Made learning more exciting and I’d say easier.<br/> Now, I think I’m ready to add some EUR/USD and USD/JPY to my portfolio. So exciteeddd!!”</div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="swiper-slide-div">
                                <div class="spotlight-img-div">
                                <img width="60" height="60" alt="Decoration Images" loading="lazy" decoding="async" src="<?php echo e(asset ('assets/images/CT-images/comments-images/nishan.webp')); ?>" />
                                </div>
                                <div class="spotlight-text-div">
                                    <div class="spotlight-name"><span>Nishan Fernando</span>, South Africa</div>
                                    <div class="spotlight-comment">“Loving this community so far! I like how I can share everything I have in my mind without getting jumped on by bullies 💀 Also, I loveee how TRU always post trading discussions and keep it always beginner friendly. Hope we got to maintain the lovely energy of this community “</div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="swiper-slide-div">
                                <div class="spotlight-img-div">
                                <img width="60" height="60" alt="Decoration Images" loading="lazy" decoding="async" src="<?php echo e(asset ('assets/images/CT-images/comments-images/melaine.webp')); ?>" />
                                </div>
                                <div class="spotlight-text-div">
                                    <div class="spotlight-name"><span>Melaine Tobin</span>, Bolivia</div>
                                    <div class="spotlight-comment">“TLDR: I got roped into some shady trading with a sketchy broker, ended up getting scammed. But you know what they say, once bitten, twice shy. I kept trading but of course with way more caution. I was literally hunting for a legit broker, spending sleepless nights, and dreading the fact that I can’t enter any trade to get back my losses. But cue TRU and their killer services! Signed up not expecting much, but wow!!! The knowledge I’ve got through CommuniTrade and their broker ratings has been a game-changer!</div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="swiper-slide-div">
                                <div class="spotlight-img-div">
                                <img width="60" height="60" alt="Decoration Images" loading="lazy" decoding="async" src="<?php echo e(asset ('assets/images/CT-images/comments-images/youssef.webp')); ?>" />
                                </div>
                                <div class="spotlight-text-div">
                                    <div class="spotlight-name"><span>Youssef Ben Ali</span>, Tunisia</div>
                                    <div class="spotlight-comment">“Here’s the best advice; if you’re a new trader, you may WANT to join communiTrade. All their available resources are essential to be familiar with trading, plus the network of traders who are always willing to help you with your setup and trading worries. This just make your trading so much easier.”</div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="swiper-slide-div">
                                <div class="spotlight-img-div">
                                <img width="60" height="60" alt="Decoration Images" loading="lazy" decoding="async" src="<?php echo e(asset ('assets/images/CT-images/comments-images/anya.webp')); ?>" />
                                </div>
                                <div class="spotlight-text-div">
                                    <div class="spotlight-name"><span>Anya Ivanova</span>, Belarus</div>
                                    <div class="spotlight-comment">“Any traders who want to diversify their portfolio?<br/> I’ve found this helpful and informative article about portfolio diversification. You guys might want to give it a read, it’s very easy to understand!”</div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="swiper-slide-div">
                                <div class="spotlight-img-div">
                                <img width="60" height="60" alt="Decoration Images" loading="lazy" decoding="async" src="<?php echo e(asset ('assets/images/CT-images/comments-images/diego.webp')); ?>" />
                                </div>
                                <div class="spotlight-text-div">
                                    <div class="spotlight-name"><span>Diego Martinez</span>, Uruguay</div>
                                    <div class="spotlight-comment">“For the small price I pay, it multiplies the benefits I’ve gotten! Really incredible job TRU!”</div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="swiper-slide-div">
                                <div class="spotlight-img-div">
                                <img width="60" height="60" alt="Decoration Images" loading="lazy" decoding="async" src="<?php echo e(asset ('assets/images/CT-images/comments-images/alina.webp')); ?>" />
                                </div>
                                <div class="spotlight-text-div">
                                    <div class="spotlight-name"><span>Alina Khamzin</span>, Kazakhstan</div>
                                    <div class="spotlight-comment">“A community like CommuniTrade gives me confidence in the high-stake world of online trading. The folks here are not only friendly, they’re also always happy to help me resolve my trading worries and give me advice for my trades.”</div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="swiper-slide-div">
                                <div class="spotlight-img-div">
                                <img width="60" height="60" alt="Decoration Images" loading="lazy" decoding="async" src="<?php echo e(asset ('assets/images/CT-images/comments-images/marcus.webp')); ?>" />
                                </div>
                                <div class="spotlight-text-div">
                                    <div class="spotlight-name"><span>Marcus Campbell</span>, Jamaica</div>
                                    <div class="spotlight-comment">“Hey folks, Im Kgosi! Just your friendly resident crypto enthusiast who’s currently crossing fingers for Solana and Dogecoin to keep soaring to the moon!!! How's everyone else doing with their BTC trades? Still bagging in those sweet profits?”</div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="swiper-slide-div">
                                <div class="spotlight-img-div">
                                <img width="60" height="60" alt="Decoration Images" loading="lazy" decoding="async" src="<?php echo e(asset ('assets/images/CT-images/comments-images/fatima.webp')); ?>" />
                                </div>
                                <div class="spotlight-text-div">
                                    <div class="spotlight-name"><span>Fatima Al-Hassan</span>, Oman</div>
                                    <div class="spotlight-comment">“Super STOCKEDDD with CommuniTrade and the entire community! Everyone is just super friendly and very helpful whenever I ask for advice. There are also beginner-friendly discussions and trading resources that are soo different from the ones you’ll find on the internet. Really a great place for new traders like me!!!”</div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="swiper-slide-div">
                                <div class="spotlight-img-div">
                                    <img width="60" height="60" alt="Decoration Images" loading="lazy" decoding="async" src="<?php echo e(asset ('assets/images/CT-images/comments-images/sanny.webp')); ?>" />
                                </div>
                                <div class="spotlight-text-div">
                                    <div class="spotlight-name"><span>Sanny Baron</span>, Argentina</div>
                                    <div class="spotlight-comment">“TRU and CommuniTrade really made trading so much easier! I've learned more from interacting with fellow traders in CommuniTrade than I ever did on my own.”</div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="swiper-slide-div">
                                <div class="spotlight-img-div">
                                    <img width="60" height="60" alt="Decoration Images" loading="lazy" decoding="async" src="<?php echo e(asset ('assets/images/CT-images/comments-images/anahit.webp')); ?>" />
                                </div>
                                <div class="spotlight-text-div">
                                    <div class="spotlight-name"><span>Anahit Baghdasaryan</span>, Armenia</div>
                                    <div class="spotlight-comment">“You know, I’ve been trading for a while now (not to brag but they call me expert already lol!). Although, I know that there’s more out there and this is not IT yet. I know I gotta tap into a bigger, reliable network to improve how I trade.<br/> Then Bam! I saw a post from my favorite influencer (Shout out Nicolette!) about the bustling trading community in TRU, and I really got hooked. I checked out their services and really fell in love with it. It has the resources and tools I need to better myself. Plus, I got to help newbie traders!”</div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="swiper-slide-div">
                                <div class="spotlight-img-div">
                                    <img width="60" height="60" alt="Decoration Images" loading="lazy" decoding="async" src="<?php echo e(asset ('assets/images/CT-images/comments-images/devita.webp')); ?>" />
                                </div>
                                <div class="spotlight-text-div">
                                    <div class="spotlight-name"><span>Devita Patel</span>, Mauritius</div>
                                    <div class="spotlight-comment">“Someone said that I’ll surely love CommuniTrade like how I love bagging high returns. And I say that it’s never been truer! Loved how TRU peeps valued collaborations over competitions &lt;3”</div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="swiper-slide-div">
                                <div class="spotlight-img-div">
                                    <img 
                                        width="60" 
                                        height="56.5"
                                        alt="Decoration Image - Carlos" 
                                        loading="lazy" 
                                        decoding="async" 
                                        src="https://tradersunited.org/assets/images/CT-images/comments-images/carlos.webp" 
                                    >
                                </div>
                                <div class="spotlight-text-div">
                                    <div class="spotlight-name"><span>Carlos Morales</span>, Bolivia</div>
                                    <div class="spotlight-comment">“ATTENTION!!!! I bought SOL based on yalls advice and I’m bagging sweet returns. Gahd! I’ve never experienced fast returns like this before!"</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
        </section>
        <section id="ct-fifth-section" class="ct-fifth-section">
            <div class="ct-fifth-section-container mx-auto">
                <div class="ct-fifth-section-div row">
                    <div class="ct-fifth-section-title text-center mx-auto" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">The <span>Better</span> and <span>Safer</span> Place for Traders</div>
                    <div class="col-12 col-md-6 ct-section-card" data-aos="fade-right" data-aos-duration="1000">
                        <div class="ct-section-card-1">
                            <div class="ct-section-card-title mb-auto">Community Forum</div>
                            <div class="ct-section-card-content m-auto">
                                <img title="Interactive Community Forum" alt="A cartoon image of two individuals having an educational trading discussion, represented by a trading graph and lightbulb." width="280" height="163" loading="lazy" decoding="async" src="<?php echo e(asset ('assets/images/CT-images/fifth-section/card-1.webp')); ?>" />
                            </div>
                            <div class="ct-section-card-content-description-div mt-auto">
                                <div class="ct-section-card-content-description">Stimulate thought-provoking and insightful exchanges with CommuniTrade’s TRU Forum – a dedicated hub for educational trading discussions.</div>
                                <img width="32" height="32" alt="Decoration Images" loading="lazy" decoding="async" src="<?php echo e(asset ('assets/images/CT-images/fifth-section/view-btn.webp')); ?>" class="ms-auto mt-auto view-button" onclick="updateModalContent1()" data-bs-toggle="modal" data-bs-target="#staticBackdrop"
                                />
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 ct-section-card" data-aos="fade-left" data-aos-duration="1000">
                        <div class="ct-section-card-2">
                            <div class="ct-section-card-title mb-auto">Discussion Board</div>
                            <div class="ct-section-card-content m-auto">
                                <img title="Resourceful And Insightful Discussion Board" alt="A graphic of two cartoon individuals having a fruitful virtual discussion on the CommuniTrade Discussion Board" width="280" height="161" loading="lazy" decoding="async" src="<?php echo e(asset ('assets/images/CT-images/fifth-section/card-2.webp')); ?>" />
                            </div>
                            <div class="ct-section-card-content-description-div mt-auto">
                                <div class="ct-section-card-content-description">Engage with fellow traders, build network, and tap into the collective knowledge of online traders worldwide – all in a single, safe space!</div>
                                <img width="32" height="32" alt="Decoration Images" loading="lazy" decoding="async" src="<?php echo e(asset ('assets/images/CT-images/fifth-section/view-btn.webp')); ?>" class="ms-auto mt-auto view-button" onclick="updateModalContent2()" data-bs-toggle="modal" data-bs-target="#staticBackdrop"
                                />
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 ct-section-card" data-aos="fade-right" data-aos-duration="1000">
                        <div class="ct-section-card-3">
                            <div class="ct-section-card-title mb-auto">Badge System</div>
                            <div class="ct-section-card-content m-auto">
                                <img title="Verified Community And Credible Members" alt="A cartoon image of two people with a big checklist and magnifying class, representing the dedication of TRU to building a verified and credible community" width="280" height="167" alt="Decoration Images" loading="lazy" decoding="async" src="<?php echo e(asset ('assets/images/CT-images/fifth-section/card-3.webp')); ?>" />
                            </div>
                            <div class="ct-section-card-content-description-div mt-auto">
                                <div class="ct-section-card-content-description">Ensure that you’re getting first-hand experiences and reliable information with CommuniTrade’s badge system.</div>
                                <img width="32" height="32" alt="Decoration Images" loading="lazy" decoding="async" src="<?php echo e(asset ('assets/images/CT-images/fifth-section/view-btn.webp')); ?>" class="ms-auto mt-auto view-button" onclick="updateModalContent3()" data-bs-toggle="modal" data-bs-target="#staticBackdrop"
                                />
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 ct-section-card" data-aos="fade-left" data-aos-duration="1000">
                        <div class="ct-section-card-4">
                            <div class="ct-section-card-title mb-auto">Healthy Community Guidelines</div>
                            <div class="ct-section-card-content m-auto">
                                <img title="Healthy, Protected, And Safe Community" alt="An illustration of a group of people shielded by a large checkmark, emphasizing the importance of following healthy community guidelines to maintain a healthy and safe community" width="280" height="188" loading="lazy" decoding="async" src="<?php echo e(asset ('assets/images/CT-images/fifth-section/card-4.webp')); ?>" />
                            </div>
                            <div class="ct-section-card-content-description-div mt-auto">
                                <div class="ct-section-card-content-description">Ensure that you’re getting first-hand experiences and reliable information with CommuniTrade’s badge system.</div>
                                <img width="32" height="32" alt="Decoration Images" loading="lazy" decoding="async" src="<?php echo e(asset ('assets/images/CT-images/fifth-section/view-btn.webp')); ?>" class="ms-auto mt-auto view-button" onclick="updateModalContent4()" data-bs-toggle="modal" data-bs-target="#staticBackdrop"
                                />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <div class="modal fade" id="staticBackdrop" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered card-modal">
                <div class="modal-content">
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>
                    <div class="modal-body">
                        <div class="ct-section-card-title"></div>
                        <div class="ct-section-card-content d-flex mx-auto">
                            <img alt="Decoration Images" loading="lazy" decoding="async" src="<?php echo e(asset ('assets/images/CT-images/fifth-section/card-1.webp')); ?>" width="100%" />
                        </div>
                        <div class="ct-section-card-description">Say goodbye to spammers, aggressive self-promoters, and discriminatory behavior with TRU’s CommuniTrade Guidelines.</div>
                    </div>
                </div>
            </div>
        </div>
        <section id="ct-sixth-section" class="ct-sixth-section">
            <div class="ct-sixth-section-container mx-auto">
                <div class="ct-sixth-section-first-div">
                    <div class="ct-sixth-section-title text-center mx-auto" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">You may also be asking…</div>
                    <div class="ct-section-container row mx-auto">
                        <div class="ct-section-first-div">
                            <div class="accordion accordion-flush mx-auto" id="accordionFlushExample">
                                <div class="accordion-item" data-aos="fade-right" data-aos-duration="1000">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-1" aria-expanded="false" aria-controls="flush-1">
                                        <img class="faq-profiles" width="60" height="60" alt="Decoration Images" loading="lazy" decoding="async" src="<?php echo e(asset ('assets/images/CT-images/faq-images/bandile.webp')); ?>" />
                                        <div class="faq-send">
                                            <div class="faq-name"><span>Bandile Ngubane</span>, Maun, Botswana</div>
                                            <div class="faq-comment">Is there another membership fee for the CommuniTrade?</div>
                                        </div>
                                    </button>
                                    <div id="flush-1" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body">
                                            <div class="faq-response faq-response-lg" style="">
                                                <div class="faq-response-name">
                                                    <span>TradersUnited</span>
                                                </div>
                                                <div class="faq-respponse-comment">No, you only have to pay for the membership fee. All TRU members can access our services and programs, including the CommuniTrade, without additional financial commitments.</div>
                                            </div>
                                            <img width="60" height="60" alt="Decoration Images" loading="lazy" decoding="async" class="faq-response-img" src="<?php echo e(asset ('assets/images/RPP-images/sixth-section/logo.webp')); ?>" />
                                            <div class="faq-response faq-response-sm">
                                                <div class="faq-response-name">
                                                    <span>TradersUnited</span>
                                                </div>
                                                <div class="faq-respponse-comment">No, you only have to pay for the membership fee. All TRU members can access our services and programs, including the CommuniTrade, without additional financial commitments.</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item" data-aos="fade-right" data-aos-duration="1000">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-2" aria-expanded="false" aria-controls="flush-1">
                                        <img class="faq-profiles" width="60" height="60" alt="Decoration Images" loading="lazy" decoding="async" src="<?php echo e(asset ('assets/images/CT-images/faq-images/jackson.webp')); ?>" />
                                        <div class="faq-send">
                                            <div class="faq-name"><span>Jackson Santos</span>, Salvador, Brazil</div>
                                            <div class="faq-comment">Are the topics posted on the Discussion Board beginner-friendly?</div>
                                        </div>
                                    </button>
                                    <div id="flush-2" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body">
                                            <div class="faq-response faq-response-lg" style="">
                                                <div class="faq-response-name">
                                                    <span>TradersUnited</span>
                                                </div>
                                                <div class="faq-respponse-comment">Yes, the TRU Community Manager ensures that the initiated topics cater to all traders, irrespective of their experience level.<br/><br/> In the case of complex topics, TRU Trading Experts provide detailed explanations to guarantee that even beginners can grasp the concepts and participate effectively in discussions.</div>
                                            </div>
                                            <img width="60" height="60" alt="Decoration Images" loading="lazy" decoding="async" class="faq-response-img" src="<?php echo e(asset ('assets/images/RPP-images/sixth-section/logo.webp')); ?>" />
                                            <div class="faq-response faq-response-sm">
                                                <div class="faq-response-name">
                                                    <span>TradersUnited</span>
                                                </div>
                                                <div class="faq-respponse-comment">Yes, the TRU Community Manager ensures that the initiated topics cater to all traders, irrespective of their experience level.<br/><br/> In the case of complex topics, TRU Trading Experts provide detailed explanations to guarantee that even beginners can grasp the concepts and participate effectively in discussions.</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item" data-aos="fade-right" data-aos-duration="1000">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-3" aria-expanded="false" aria-controls="flush-1">
                                        <img class="faq-profiles" width="60" height="60" alt="Decoration Images" loading="lazy" decoding="async" src="<?php echo e(asset ('assets/images/CT-images/faq-images/ava.webp')); ?>" />
                                        <div class="faq-send">
                                            <div class="faq-name"><span>Ava Patel</span>, Visakhapatnam, India</div>
                                            <div class="faq-comment">What can I post on the Community Forum?</div>
                                        </div>
                                    </button>
                                    <div id="flush-3" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body">
                                            <div class="faq-response faq-response-lg" style="">
                                                <div class="faq-response-name">
                                                    <span>TradersUnited</span>
                                                </div>
                                                <div class="faq-respponse-comment">You can post and initiate any trading-related discussions on the General Discussion Board. You can seek advice, share trading stories, and discuss market trends to foster a dynamic and collaborative community.</div>
                                            </div>
                                            <img width="60" height="60" alt="Decoration Images" loading="lazy" decoding="async" class="faq-response-img" src="<?php echo e(asset ('assets/images/RPP-images/sixth-section/logo.webp')); ?>" />
                                            <div class="faq-response faq-response-sm">
                                                <div class="faq-response-name">
                                                    <span>TradersUnited</span>
                                                </div>
                                                <div class="faq-respponse-comment">You can post and initiate any trading-related discussions on the General Discussion Board. You can seek advice, share trading stories, and discuss market trends to foster a dynamic and collaborative community.</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item faq-hidden" data-aos="fade-right" data-aos-duration="1000">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-4" aria-expanded="false" aria-controls="flush-1">
                                        <img class="faq-profiles" width="60" height="60" alt="Decoration Images" loading="lazy" decoding="async" src="<?php echo e(asset ('assets/images/CT-images/faq-images/manny.webp')); ?>" />
                                        <div class="faq-send">
                                            <div class="faq-name"><span>Manny García</span>, Barcelona, Spain</div>
                                            <div class="faq-comment">Someone posted obscene and graphic content here. I wonder how I can report the post and how it will be handled.</div>
                                        </div>
                                    </button>
                                    <div id="flush-4" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body">
                                            <div class="faq-response faq-response-lg" style="">
                                                <div class="faq-response-name">
                                                    <span>TradersUnited</span>
                                                </div>
                                                <div class="faq-respponse-comment">You can report a post or comment containing disturbing, graphic, obscene, or any content that promotes discomfort to the members. On the top right-hand side of the post, click the three dots and select report option. Fill in the necessary information that best describe the reported post and submit it.<br/><br/> TRU upholds the cyber safety of all its members by taking proactive actions to moderate the community. Learn more about how TRU Moderators handle reported content here.</div>
                                            </div>
                                            <img width="60" height="60" alt="Decoration Images" loading="lazy" decoding="async" class="faq-response-img" src="<?php echo e(asset ('assets/images/RPP-images/sixth-section/logo.webp')); ?>" />
                                            <div class="faq-response faq-response-sm">
                                                <div class="faq-response-name">
                                                    <span>TradersUnited</span>
                                                </div>
                                                <div class="faq-respponse-comment">You can report a post or comment containing disturbing, graphic, obscene, or any content that promotes discomfort to the members. On the top right-hand side of the post, click the three dots and select report option. Fill in the necessary information that best describe the reported post and submit it.<br/><br/> TRU upholds the cyber safety of all its members by taking proactive actions to moderate the community. Learn more about how TRU Moderators handle reported content here.</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item faq-hidden" data-aos="fade-right" data-aos-duration="1000">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-5" aria-expanded="false" aria-controls="flush-1">
                                        <img class="faq-profiles" width="60" height="60" alt="Decoration Images" loading="lazy" decoding="async" src="<?php echo e(asset ('assets/images/CT-images/faq-images/oliver.webp')); ?>" />
                                        <div class="faq-send">
                                            <div class="faq-name"><span>Oliver Müller</span>, Stuttgart, Germany</div>
                                            <div class="faq-comment">Can I sell my trading signals in CommuniTrade? My signals are reliable, which are based on inputs such as moving average, technical pattern, and market cycles.
                                            </div>
                                        </div>
                                    </button>
                                    <div id="flush-5" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body">
                                            <div class="faq-response faq-response-lg" style="">
                                                <div class="faq-response-name">
                                                    <span>TradersUnited</span>
                                                </div>
                                                <div class="faq-respponse-comment">No, CommuniTrade is not a marketplace. Overt self-promotion and commercial advertisement will be removed</div>
                                            </div>
                                            <img width="60" height="60" alt="Decoration Images" loading="lazy" decoding="async" class="faq-response-img" src="<?php echo e(asset ('assets/images/RPP-images/sixth-section/logo.webp')); ?>" />
                                            <div class="faq-response faq-response-sm">
                                                <div class="faq-response-name">
                                                    <span>TradersUnited</span>
                                                </div>
                                                <div class="faq-respponse-comment">No, CommuniTrade is not a marketplace. Overt self-promotion and commercial advertisement will be removed</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item faq-hidden" data-aos="fade-right" data-aos-duration="1000">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-6" aria-expanded="false" aria-controls="flush-1">
                                    <img class="faq-profiles" width="60" height="60" alt="Decoration Images" loading="lazy" decoding="async" src="<?php echo e(asset ('assets/images/CT-images/faq-images/andile.webp')); ?>" />
                                        <div class="faq-send">
                                            <div class="faq-name"><span>Andile Mbeki</span>, Ekurhuleni, South Africa</div>
                                            <div class="faq-comment">It’s said that online traders are free from marketers in CommuniTrade. What steps does TRU takes to ensure that the CommuniTrade is not invaded by marketers?</div>
                                        </div>
                                    </button>
                                    <div id="flush-6" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body">
                                            <div class="faq-response faq-response-lg" style="">
                                                <div class="faq-response-name">
                                                    <span>TradersUnited</span>
                                                </div>
                                                <div class="faq-respponse-comment">After TRU registration, the member will be required to submit personal and trading information to verify the membership. The requirement should include the trader’s name, trading account number, and other necessary information.<br/><br/> This ensures that the member is a real trader and not a marketer selling their services. Learn more about the membership verification process here.</div>
                                            </div>
                                            <img width="60" height="60" alt="Decoration Images" loading="lazy" decoding="async" class="faq-response-img" src="<?php echo e(asset ('assets/images/RPP-images/sixth-section/logo.webp')); ?>" />
                                            <div class="faq-response faq-response-sm">
                                                <div class="faq-response-name">
                                                    <span>TradersUnited</span>
                                                </div>
                                                <div class="faq-respponse-comment">After TRU registration, the member will be required to submit personal and trading information to verify the membership. The requirement should include the trader’s name, trading account number, and other necessary information.<br/><br/> This ensures that the member is a real trader and not a marketer selling their services. Learn more about the membership verification process here.</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item faq-hidden" data-aos="fade-right" data-aos-duration="1000">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-7" aria-expanded="false" aria-controls="flush-1">
                                        <img class="faq-profiles" width="60" height="60" alt="Decoration Images" loading="lazy" decoding="async" src="<?php echo e(asset ('assets/images/CT-images/faq-images/amani.webp')); ?>" />
                                        <div class="faq-send">
                                            <div class="faq-name"><span>Amani Kwame Nkrumah</span>, Ethekwini, South Africa</div>
                                            <div class="faq-comment">I have a large follower of online traders and I’m thinking of migrating our group from FB to CommuniTrade. Can I make my own space in CommuniTrade?</div>
                                        </div>
                                    </button>
                                    <div id="flush-7" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body">
                                            <div class="faq-response faq-response-lg" style="">
                                                <div class="faq-response-name">
                                                    <span>TradersUnited</span>
                                                </div>
                                                <div class="faq-respponse-comment">Yes, CommuniTrade is home to every online trader worldwide and thus, can cater to your online trader followers. Reach out to TRU to arrange a dedicated space for your community.</div>
                                            </div>
                                            <img width="60" height="60" alt="Decoration Images" loading="lazy" decoding="async" class="faq-response-img" src="<?php echo e(asset ('assets/images/RPP-images/sixth-section/logo.webp')); ?>" />
                                            <div class="faq-response faq-response-sm">
                                                <div class="faq-response-name">
                                                    <span>TradersUnited</span>
                                                </div>
                                                <div class="faq-respponse-comment">Yes, CommuniTrade is home to every online trader worldwide and thus, can cater to your online trader followers. Reach out to TRU to arrange a dedicated space for your community.</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="ct-sixth-section-show-more text-center mx-auto" data-aos="fade-up" data-aos-duration="1000" onclick="toggleFAQ()">Show more</div>
                    </div>
                </div>
            </div> 
        </section>
        <section id="ct-seventh-section" class="ct-seventh-section">
            <div class="ct-seventh-section-container mx-auto" data-aos="zoom-in-up" data-aos-duration="2000">
                <div class="ct-seventh-section-first-div row">
                    <div class="ct-seventh-section-first-content d-flex col-12 col-md-6 order-2 order-md-1">
                        <div class="my-auto w-100">
                            <div class="ct-seventh-section-first-content-title my-3">Engage.<br/> Collaborate.<br/> Succeed.<br/>
                            </div>
                            <div class="ct-section-Btn-div my-3 d-flex">
                                <a class="btn-content" href="/register">
                                    <span class="btn-title my-auto">Be part of the CommuniTrade</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="ct-seventh-section-second-content d-flex col-12 col-md-6 order-1 order-md-2">
                        <div class="m-auto">
                            <div class="ct-seventh-section-first-content-img">
                                <img title="Interactive Trading Discussion" alt="A cartoon image of two men working collaboratively in front of a trading computer" width="350" height="190" loading="lazy" decoding="async" src="<?php echo e(asset ('assets/images/CT-images/seventh-section/picture.webp')); ?>" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <script>
        function saveEmail(){var email=document.getElementById("landing-email").value;document.querySelector(".sign-up-input-btn").disabled=!0;document.getElementById("landing-email").disabled=!0;document.querySelector(".spinner").style.display="block";document.querySelector(".sign-up-input-btn-txt").style.display="none";if(validateEmail(email)){fetch("/api/user-save-email",{method:"POST",headers:{"Content-Type":"application/json","X-CSRF-TOKEN":"<?php echo e(csrf_token()); ?>"},body:JSON.stringify({email:email})}).then(response=>{if(!response.ok)throw new Error("Network response was not ok");return response.json()}).then(data=>{switch(data){case 0:localStorage.setItem("signupEmail",email);window.location.href="/register";break;case 1:Swal.fire({title: "Verify your Email",text: `Please confirm your email address to log into TradersUnited. We've sent the verification link to ${email}.`,footer: 'Can’t find us? We might be in your email spam.',confirmButtonText: 'Okay',imageUrl:"<?php echo e(asset('assets/images/auth/register/alert_1.webp')); ?>"}).then(()=>{window.location.reload()});break;case 2:Swal.fire({title:"Welcome Back!",text:"You've already registered with TradersUnited. Please proceed to log in to get started with TRU.",footer:'Forgot your password? <a href="/forgot-password">Reset it here.</a>',confirmButtonText:"Proceed to Log-In",imageUrl:"<?php echo e(asset('assets/images/auth/register/alert_1.webp')); ?>",showCloseButton:!0}).then(result=>{if(result.value){window.location.href="/login"}else{document.getElementById("landing-email").value="";document.querySelector(".sign-up-input-btn").disabled=!1;document.getElementById("landing-email").disabled=!1;document.querySelector(".spinner").style.display="none";document.querySelector(".sign-up-input-btn-txt").style.display="block"}});break;case 3:alert("You can't use this Email. Please provide another email.");break;default:alert("Unexpected response from the server.")}}).catch(error=>{Swal.fire({title:"Please try again",text:"Oh, snap! An unexpected error occurred while we were verifying your registration. Please register again.",footer:'If this happens again, please try registering again at a later time. Got a question? Contact our Support Team at <a href="mailto:support@tradersunited.org">support@tradersunited.org</a>',confirmButtonText:"Confirm",imageUrl:"<?php echo e(asset('assets/images/auth/error.webp')); ?>",imageAlt:"Custom image"});document.querySelector(".sign-up-input-btn").disabled=!1;document.getElementById("landing-email").disabled=!1;document.querySelector(".spinner").style.display="none";document.querySelector(".sign-up-input-btn-txt").style.display="block"})}else{alert("Please enter a valid email address.");document.querySelector(".sign-up-input-btn").disabled=!1;document.getElementById("landing-email").disabled=!1;document.querySelector(".spinner").style.display="none";document.querySelector(".sign-up-input-btn-txt").style.display="block"}}
        function validateEmail(email){return/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(String(email).toLowerCase())}
    </script>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('additional-communitrade-script'); ?>
    <script>
        window.addEventListener("load",function(){var swiper=new Swiper(".mySwiper",{effect:"coverflow",grabCursor:!0,loop:!0,spaceBetween:24,centeredSlides:!0,slidesPerView:"auto",coverflowEffect:{rotate:0,stretch:0,depth:0,modifier:1,slideShadows:!1,},pagination:{el:".swiper-pagination",clickable:!0,},speed:2000})});function toggleFAQ(){var hiddenElements=document.querySelectorAll('.faq-hidden');var showMoreButton=document.querySelector('.ct-sixth-section-show-more');hiddenElements.forEach(function(element){if(element.style.display==='none'||element.style.display===''){element.style.display='block';showMoreButton.textContent='Show less'}else{element.style.display='none';showMoreButton.textContent='Show more'}})};function updateModalContent1(){document.querySelector("#staticBackdrop .ct-section-card-title").innerHTML="TRU Forum";document.querySelector("#staticBackdrop .ct-section-card-content").innerHTML='<img class="m-auto" width="280" height="163" alt="Decoration Images" loading="lazy" decoding="async" src="<?php echo e(asset ('assets/images/CT-images/fifth-section/card-1.webp')); ?>">';document.querySelector("#staticBackdrop .ct-section-card-description").innerHTML="By engaging in the TRU Forum, you’re up the opportunity to understand and master the landscape of online trading.  ";const modalContent=document.querySelector("#staticBackdrop .modal-content");modalContent.style.fill='var(--light-blue, #9AD9FF)';modalContent.style.filter='drop-shadow(0px 12px 24px rgba(154, 217, 255, 0.48))';modalContent.style.backgroundColor='#9AD9FF'};function updateModalContent2(){document.querySelector("#staticBackdrop .ct-section-card-title").innerHTML="General Discussion Board";document.querySelector("#staticBackdrop .ct-section-card-content").innerHTML='<img class="m-auto" width="280" height="161" alt="Decoration Images" loading="lazy" decoding="async" src="<?php echo e(asset ('assets/images/CT-images/fifth-section/card-2.webp')); ?>">';document.querySelector("#staticBackdrop .ct-section-card-description").innerHTML="Through the General Discussion Board, TRU members can seek advice on a wide range of topics, share personal trading anecdotes, or explore emerging market trends together.";const modalContent=document.querySelector("#staticBackdrop .modal-content");modalContent.style.fill='var(--light-gold, #FFCA5D)';modalContent.style.filter='drop-shadow(0px 12px 24px rgba(255, 202, 93, 0.48))';modalContent.style.backgroundColor='#FFCA5D'};function updateModalContent3(){document.querySelector("#staticBackdrop .ct-section-card-title").innerHTML="Badge system";document.querySelector("#staticBackdrop .ct-section-card-content").innerHTML='<img class="m-auto" width="280" height="167" alt="Decoration Images" loading="lazy" decoding="async" src="<?php echo e(asset ('assets/images/CT-images/fifth-section/card-3.webp')); ?>">';document.querySelector("#staticBackdrop .ct-section-card-description").innerHTML="With TRU badge system, members check each other’s strengths and achievements and discern the credibility of the information they’re getting. ";const modalContent=document.querySelector("#staticBackdrop .modal-content");modalContent.style.fill='var(--light-green, #8ECB86)';modalContent.style.filter='drop-shadow(0px 12px 24px rgba(142, 203, 134, 0.48))';modalContent.style.backgroundColor='#8ECB86'};function updateModalContent4(){document.querySelector("#staticBackdrop .ct-section-card-title").innerHTML="Healthy Community Guidelines ";document.querySelector("#staticBackdrop .ct-section-card-content").innerHTML='<img class="m-auto" width="280" height="167" alt="Decoration Images" loading="lazy" decoding="async" src="<?php echo e(asset ('assets/images/CT-images/fifth-section/card-4.webp')); ?>">';document.querySelector("#staticBackdrop .ct-section-card-description").innerHTML="CommuniTrade is guarded by expert and dedicated moderators who actively monitor all interactions and ensure adherence to the community standard.";const modalContent=document.querySelector("#staticBackdrop .modal-content");modalContent.style.fill='#D9D9D9';modalContent.style.filter='drop-shadow(0px 12px 24px rgba(217, 217, 217, 0.48))';modalContent.style.backgroundColor='#D9D9D9'}
    </script>
<?php $__env->stopSection(); ?> 
<?php echo $__env->make('header.subpage', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Support Manager\Desktop\tru-international\james - TRU\tru-international\Website - Test\tru-international\resources\views/pages/communitrade.blade.php ENDPATH**/ ?>