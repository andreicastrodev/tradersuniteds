
<?php $__env->startSection('content'); ?>
    <?php echo $__env->make('pages.components.pages.offers_css', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <div class="main">
        <section id="offers-landing-section" class="offers-landing-section">
            <div class="offers-landing-section-container row mx-auto">
                <div class="offers-landing-section-first-div row">
                    <div class="offers-landing-section-first-content d-flex col-12">
                        <div class="my-auto w-100">
                            <h1 class="offers-landing-section-first-content-title my-3 text-center">
                                Choose a plan that’s <br> best for you.
                            </h1>
                            <div class="offers-landing-section-first-content-description my-3 text-center">
                                Regarding our available plans, here's some information.
                            </div>
                        </div>
                    </div>
                    <div class="mt-auto row d-none">
                        <div class="col-6">
                            <div class="offer-landing-section-button" id="individual-button">
                                <div class="text-center offer-landing-section-button-txt">
                                    Individual Membership
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="offer-landing-section-button" id="corporate-button">
                                <div class="text-center offer-landing-section-button-txt">
                                    Corporate Membership
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="offers-second-section" class="offers-second-section">
            <div class="offers-second-section-container row mx-auto">
                <div class="offers-second-section-first-div row">
                    <div class="offers-second-section-first-content d-flex col-12 row">
                        <div class="offers-second-section-first-txt text-center w-100">
                            Choose Two-year Membership and enjoy a 17% discount!  
                        </div>

                        <div class="row offers-second-section-button-div">
                            <div class="col-6 d-flex">
                                <div class="offers-second-section-button d-flex m-auto" id="Annual-button">
                                    <div class="m-auto">
                                        <div class="text-center offers-second-section-button-txt">
                                            Annual Membership
                                        </div>
                                        <div class="text-center offers-second-section-button-txt-description">
                                            No contact, cancel anytime 
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="offers-second-section-button" id="Two-Year-button">
                                    <div class="text-center offers-second-section-button-txt">
                                        Two-year Membership
                                    </div>
                                    <div class="text-center offers-second-section-button-txt-description">
                                        No contact, cancel anytime 
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="offers-second-section-second-txt text-center w-100">
                            Want a longer membership plan for a bigger discount? <a style="#004d80" href="mailto:support@tradersunited.org">Contact us to arrange your preferred plan.</a> 
                        </div>
                        
                        <div class="offers-second-section-third-txt text-center w-100">
                            What’s in our plan? 
                        </div>
                    </div>
                </div>
            </div>
            <div class="offers-second-section-cards-div row">
                <div class="col-md-6 col-xl-3 offers-second-section-cards-padding" data-aos="fade-up" data-aos-duration="1000" data-aos-anchor-placement="top-bottom">
                    <div class="offers-second-section-card-content" id="offers-second-section-card-free">
                        <div class="offers-second-section-card-free" >
                            <div class="offers-second-section-card-title">
                                Free
                            </div>
                            <p class="offers-second-section-card-description">
                                <i>
                                    Join TradersUnited and experience its essential services for free. Upgrade anytime. 
                                </i>
                            </p>
                            <div class="mt-auto" id="annual-price-free">
                                <div class="offers-second-section-card-price text-center">
                                    $0
                                </div>
                                <div class="offers-second-section-card-btn-free">
                                    <div class="offers-second-section-card-btn-txt text-center">
                                        Get Started
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="offers-second-section-card-second-div-free">
                            <div class="d-flex mb-3">
                                <div class="offers-second-section-card-second-div-first-txt"> 
                                    Basic Benifits:
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="10" viewBox="0 0 13 10" fill="none">
                                        <path d="M4.03406 7.16935L1.02475 4.34362L0 5.29908L4.03406 9.08705L12.6939 0.955461L11.6764 0L4.03406 7.16935Z" fill="#B8B8B8"/>
                                    </svg>
                                </div>
                                <div class="offers-second-section-card-second-div-txt"> 
                                    Full member access to CommuniTrade
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="10" viewBox="0 0 13 10" fill="none">
                                        <path d="M4.03406 7.16935L1.02475 4.34362L0 5.29908L4.03406 9.08705L12.6939 0.955461L11.6764 0L4.03406 7.16935Z" fill="#B8B8B8"/>
                                    </svg>
                                </div>
                                <div class="offers-second-section-card-second-div-txt"> 
                                    Independent Resolution Guide with Travis AI Chat
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="10" viewBox="0 0 13 10" fill="none">
                                        <path d="M4.03406 7.16935L1.02475 4.34362L0 5.29908L4.03406 9.08705L12.6939 0.955461L11.6764 0L4.03406 7.16935Z" fill="#B8B8B8"/>
                                    </svg>
                                </div>
                                <div class="offers-second-section-card-second-div-txt"> 
                                    Unlimited access to TradeGeek courses
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="10" viewBox="0 0 13 10" fill="none">
                                        <path d="M4.03406 7.16935L1.02475 4.34362L0 5.29908L4.03406 9.08705L12.6939 0.955461L11.6764 0L4.03406 7.16935Z" fill="#B8B8B8"/>
                                    </svg>
                                </div>
                                <div class="offers-second-section-card-second-div-txt"> 
                                    Earn TRU points and cash out participation with TRU Rewards
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="10" viewBox="0 0 13 10" fill="none">
                                        <path d="M4.03406 7.16935L1.02475 4.34362L0 5.29908L4.03406 9.08705L12.6939 0.955461L11.6764 0L4.03406 7.16935Z" fill="#B8B8B8"/>
                                    </svg>
                                </div>
                                <div class="offers-second-section-card-second-div-txt"> 
                                    Redeem a limited welcome bonus from members of TRU Alliance.
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="10" viewBox="0 0 13 10" fill="none">
                                        <path d="M4.03406 7.16935L1.02475 4.34362L0 5.29908L4.03406 9.08705L12.6939 0.955461L11.6764 0L4.03406 7.16935Z" fill="#B8B8B8"/>
                                    </svg>
                                </div>
                                <div class="offers-second-section-card-second-div-txt"> 
                                    Access to members-only webinar and paid education events
                                </div>
                            </div>
                        </div>
                    </div>
                </div>  
                <div class="col-md-6 col-xl-3 offers-second-section-cards-padding" data-aos="fade-up" data-aos-duration="1500" data-aos-anchor-placement="top-bottom">
                    <div class="offers-second-section-card-content" id="offers-second-section-card-standard">
                        <div class="offers-second-section-card-standard">
                            <div class="offers-second-section-card-title">
                                Standard
                            </div>
                            <p class="offers-second-section-card-description">
                                <i>
                                    Enjoy premium services of Trader United to unlock full trading potential. 
                                </i>
                            </p>

                            <div class="mt-auto" id="annual-price-standard">
                                <div class="offers-second-section-card-price text-center mt-auto">
                                    $12<span>/year</span>
                                </div>
                                <div class="offers-second-section-card-btn-standard">
                                    <div class="offers-second-section-card-btn-txt text-center">
                                        Get Started
                                    </div>
                                </div>
                            </div>

                            <div class="mt-auto" id="two-year-price-standard">
                                <div class="offers-second-section-card-price text-center mt-auto">
                                    $10<span>/year</span>
                                </div>
                                <div class="offers-second-section-card-btn-standard">
                                    <div class="offers-second-section-card-btn-txt text-center">
                                        Get Started
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="offers-second-section-card-second-div-standard">
                            <div class="d-flex mb-3">
                                <div class="offers-second-section-card-second-div-first-txt"> 
                                    Everything in Free, plus;
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                        <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#E7AA2E"/>
                                    </svg>
                                </div>
                                <div class="offers-second-section-card-second-div-txt"> 
                                    Get a share up to 30% of company profit
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                        <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#E7AA2E"/>
                                    </svg>
                                </div>
                                <div class="offers-second-section-card-second-div-txt"> 
                                    Live agent assistance for Dispute Resolution Service (DSR) with high priority 
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                        <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#E7AA2E"/>
                                    </svg>
                                </div>
                                <div class="offers-second-section-card-second-div-txt"> 
                                    Premium TradeGeek courses 
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                        <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#E7AA2E"/>
                                    </svg>
                                </div>
                                <div class="offers-second-section-card-second-div-txt"> 
                                    Redeem a full welcome bonus when signed up for TRU broker-members' service
                                </div>
                            </div>
                            <div class="d-flex">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                        <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#E7AA2E"/>
                                    </svg>
                                </div>
                                <div class="offers-second-section-card-second-div-txt"> 
                                    20% Discount on all Educational Events and Webinars 
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3 offers-second-section-cards-padding" data-aos="fade-up" data-aos-duration="2000" data-aos-anchor-placement="top-bottom">
                    <div class="offers-second-section-card-content" id="offers-second-section-card-prime">
                        <div class="offers-second-section-card-prime">
                            <div class="offers-second-section-card-title">
                                Prime
                            </div>
                            <p class="offers-second-section-card-description">
                                <i>
                                    Confidently enter the market with high-priority trading support.
                                </i>
                            </p>

                            <div class="mt-auto" id="annual-price-prime">
                                <div class="offers-second-section-card-price text-center mt-auto">
                                    $42<span>/year</span>
                                </div>

                                <div class="offers-second-section-card-btn-prime">
                                    <div class="offers-second-section-card-btn-txt text-center">
                                        Get Started
                                    </div>
                                </div>
                            </div>

                            <div class="mt-auto" id="two-year-price-prime">
                                <div class="offers-second-section-card-price text-center mt-auto">
                                    $39<span>/year</span>
                                </div>
                                <div class="offers-second-section-card-btn-prime">
                                    <div class="offers-second-section-card-btn-txt text-center">
                                        Get Started
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="offers-second-section-card-second-div-prime">

                            <div class="d-flex mb-3">
                                <div class="offers-second-section-card-second-div-first-txt"> 
                                    Everything in Standard, plus;
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                        <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#2DA9ED"/>
                                    </svg>
                                </div>
                                <div class="offers-second-section-card-second-div-txt"> 
                                    High-priority DRS live agent assistance
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                        <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#2DA9ED"/>
                                    </svg>
                                </div>
                                <div class="offers-second-section-card-second-div-txt"> 
                                    Exclusive access to premium and prime TradeGeek content
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                        <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#2DA9ED"/>
                                    </svg>
                                </div>
                                <div class="offers-second-section-card-second-div-txt"> 
                                    First-in-Line admission to exclusive seminar/webinar and events 
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                        <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#2DA9ED"/>
                                    </svg>
                                </div>
                                <div class="offers-second-section-card-second-div-txt"> 
                                    2x TRU Reward points
                                </div>
                            </div>
                            <div class="d-flex">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                        <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#2DA9ED"/>
                                    </svg>
                                </div>
                                <div class="offers-second-section-card-second-div-txt"> 
                                    35% Discount on all Educational Events and Webinars 
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3 offers-second-section-cards-padding" data-aos="fade-up" data-aos-duration="2500" data-aos-anchor-placement="top-bottom">
                    <div class="offers-second-section-card-content" id="offers-second-section-card-pro">
                        <div class="offers-second-section-card-pro">
                            <div class="offers-second-section-card-title">
                                Pro
                            </div>
                            <p class="offers-second-section-card-description">
                                <i>
                                    Maximize premium services of Trader United to unlock full trading potential. 
                                </i>
                            </p>

                            <div class="mt-auto" id="annual-price-pro">
                                <div class="offers-second-section-card-price text-center mt-auto">
                                    $62<span>/year</span>
                                </div>

                                <div class="offers-second-section-card-btn-pro">
                                    <div class="offers-second-section-card-btn-txt text-center">
                                        Get Started
                                    </div>
                                </div>
                            </div>

                            <div class="mt-auto" id="two-year-price-pro">
                                <div class="offers-second-section-card-price text-center mt-auto">
                                    $55<span>/year</span>
                                </div>
                                <div class="offers-second-section-card-btn-pro">
                                    <div class="offers-second-section-card-btn-txt text-center">
                                        Get Started
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="offers-second-section-card-second-div-pro">
                            <div class="d-flex mb-3">
                                <div class="offers-second-section-card-second-div-first-txt"> 
                                    Everything in Prime, plus;
                                </div>
                            </div>
                            
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                        <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#3AD024"/>
                                    </svg>
                                </div>
                                <div class="offers-second-section-card-second-div-txt"> 
                                    Leader Access in CommuniTrade 
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                        <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#3AD024"/>
                                    </svg>
                                </div>
                                <div class="offers-second-section-card-second-div-txt"> 
                                    Top priority DRS live agent assistance
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                        <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#3AD024"/>
                                    </svg>
                                </div>
                                <div class="offers-second-section-card-second-div-txt"> 
                                    Access to all exclusive TradeGeek content 
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                        <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#3AD024"/>
                                    </svg>
                                </div>
                                <div class="offers-second-section-card-second-div-txt"> 
                                    3x TRU Reward points 
                                </div>
                            </div>
                            <div class="d-flex">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                        <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#3AD024"/>
                                    </svg>
                                </div>
                                <div class="offers-second-section-card-second-div-txt"> 
                                    50% Discount on all Educational Events and Webinars 
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="ct-third-section" class="ct-third-section">
            <div class="ct-third-section-container row mx-auto">

            <div class="ct-third-section-first-content-title text-center mx-auto" data-aos="fade-down" data-aos-easing="linear" data-aos-duration="2000">
            Connecting you to <br> <span>TRU insights and trading knowledge</span>   
            </div>

            <div class="ct-third-section-first-div row">
                <div class="ct-third-section-third-content d-flex col-12 col-xl-6" data-aos="fade-up" data-aos-duration="1000">
                    <div class="accordion accordion-flush w-100" id="accordionFlushExample">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingOne">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
                                Create meaningful bonds 
                            </button>
                            </h2>
                            <div id="flush-collapseOne" class="accordion-collapse collapse" aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    Interact, learn, and succeed together with the thousands of traders worldwide with CommuniTrade, an informative, resource-filled, and respectful space. 
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
                                Find the best resources 
                            </button>
                            </h2>
                            <div id="flush-collapseTwo" class="accordion-collapse collapse" aria-labelledby="flush-headingTwo" data-bs-parent="#accordionFlushExample">
                            <div class="accordion-body">Sharpen your trading knowledge through the first-hand experiences of the community, TRU initiated discussions, and expertly curated courses to succeed in the financial market.</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingThree">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                                Get inspired and inspire other 
                            </button>
                            </h2>
                            <div id="flush-collapseThree" class="accordion-collapse collapse" aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample">
                            <div class="accordion-body">Learn from the best and help others reach their full potential. This is more than just a learning space, it gives you opportunities to share your knowledge, insights, and expertise to help fellow traders succeed.</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-heading4">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse4" aria-expanded="false" aria-controls="flush-collapse4">
                                    Never miss out on trading opportunities
                                </button>
                            </h2>
                            <div id="flush-collapse4" class="accordion-collapse collapse" aria-labelledby="flush-heading4" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    Stay in the know with the market insights, market events, and trading signals with dedicated spaces for Forex, Crypto, Indices, Stocks, and Commodities forums.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-heading5">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse5" aria-expanded="false" aria-controls="flush-collapse5">
                                    Leverage educational discussions
                                </button>
                            </h2>
                            <div id="flush-collapse5" class="accordion-collapse collapse" aria-labelledby="flush-heading5" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    Enrich and stimulate trading minds with CommuniTrade’s Discussion Board, a dedicated space for traders to participate in expert-initiated discussions. Enjoy a space with no disinformation.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-heading6">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse6" aria-expanded="false" aria-controls="flush-collapse6">
                                    Thrive in a safe and healthy community
                                </button>
                            </h2>
                            <div id="flush-collapse6" class="accordion-collapse collapse" aria-labelledby="flush-heading6" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    Rest assured all interactions, discussions, and issue resolutions are done with utmost respect due to active moderation to ensure the adherence of every member to community guidelines.
                                </div>
                            </div>
                        </div>
                    </div>
                </div> 
                <div class="ct-third-section-first-content d-flex col-12 col-xl-6" data-aos="flip-right" data-aos-duration="1000">
                <div class="mx-auto">
                    <div class="ct-third-section-first-content-img">
                        <video autoplay loop muted style="width:100%">
                            <source src="<?php echo e(asset ('assets/images/CT-images/third-section/third-section-img.mp4')); ?>" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                </div>
                </div> 
            </div>
            </div>
        </section>
        <section id="ct-seventh-section" class="ct-seventh-section">
            <div class="ct-seventh-section-container row mx-auto" data-aos="zoom-in-up" data-aos-duration="2000">
                <div class="ct-seventh-section-first-div row">
                    <div class="ct-seventh-section-first-content d-flex col-12 col-md-6 order-2 order-md-1">
                        <div class="my-auto w-100">
                            <div class="ct-seventh-section-first-content-title my-3">
                                Engage. <br>
                                Collaborate. <br>
                                Succeed. <br>
                            </div>
                            <div class="ct-section-Btn-div my-3 d-flex">
                                <a class="Be-a-TRU-btn " href="/register">Be part of the CommuniTrade</a>
                            </div>
                            
                        </div>
                    </div>
                    <div class="ct-seventh-section-second-content d-flex col-12 col-md-6 order-1 order-md-2">
                        <div class="m-auto">
                            <div class="ct-seventh-section-first-content-img">
                                <img title="Succeed with TRU Membership" alt="A cartoon that shows people working together on a rocket, symbolizing collaboration and growth within the TRU community." width="350" height="190" alt="Decoration Images" loading="lazy" 
                                src="<?php echo e(asset ('assets/images/CT-images/seventh-section/picture.webp')); ?>"
                                />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <?php echo $__env->make('pages.payment.modal-payment', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <script async defer>
        document.addEventListener('DOMContentLoaded', function() {
            const individualButton = document.getElementById('individual-button');
            const corporateButton = document.getElementById('corporate-button');
            const secondSection = document.getElementById('offers-second-section');
            const thirdSection = document.getElementById('ct-third-section');
            const TwoYearCheck = document.getElementById('Modal-two-year-check');
            const AnnualCheck = document.getElementById('Modal-annual-check');
            AnnualCheck.checked = true;
            individualButton.classList.add('offer-landing-active-btn');
            secondSection.style.display = 'block';
            thirdSection.style.display = 'none';
            individualButton.addEventListener('click', function() {
                toggleActiveClass(individualButton, corporateButton);
                toggleSections('individual');
            });
            corporateButton.addEventListener('click', function() {
                toggleActiveClass(corporateButton, individualButton);
                toggleSections('corporate');
            });
            function toggleActiveClass(activeButton, inactiveButton) {
                activeButton.classList.add('offer-landing-active-btn');
                inactiveButton.classList.remove('offer-landing-active-btn');
            }
            function toggleSections(membershipType) {
                if (membershipType === 'individual') {
                    secondSection.style.display = 'block';
                    thirdSection.style.display = 'none';
                } else if (membershipType === 'corporate') {
                    secondSection.style.display = 'none';
                    thirdSection.style.display = 'block';
                }
            }
            const AnnualButton = document.getElementById('Annual-button');
            const TwoYearButton = document.getElementById('Two-Year-button');
            const Annual_standard_price = document.getElementById('annual-price-standard');
            const Annual_prime_price = document.getElementById('annual-price-prime');
            const Annual_pro_price = document.getElementById('annual-price-pro');
            const Two_year_standard_price = document.getElementById('two-year-price-standard');
            const Two_year_prime_price = document.getElementById('two-year-price-prime');
            const Two_year_pro_price = document.getElementById('two-year-price-pro');
            AnnualButton.classList.add('offers-second-active-btn');
            AnnualButton.addEventListener('click', function() {
                toggleActiveSession(AnnualButton, TwoYearButton);
                togglePrice('Annual');
            });
            TwoYearButton.addEventListener('click', function() {
                toggleActiveSession(TwoYearButton, AnnualButton);
                togglePrice('Two_Years');
            });
            function toggleActiveSession(activeButton, inactiveButton) {
                activeButton.classList.add('offers-second-active-btn');
                inactiveButton.classList.remove('offers-second-active-btn');
            }
            function togglePrice(Price_Session) {
                if (Price_Session === 'Annual') {
                    AnnualCheck.checked = true;
                    Annual_standard_price.style.display = 'block';
                    Annual_prime_price.style.display = 'block';
                    Annual_pro_price.style.display = 'block';
                    Two_year_standard_price.style.display = 'none';
                    Two_year_prime_price.style.display = 'none';
                    Two_year_pro_price.style.display = 'none';
                } else if (Price_Session === 'Two_Years') {
                    TwoYearCheck.checked = true;
                    Two_year_standard_price.style.display = 'block';
                    Two_year_prime_price.style.display = 'block';
                    Two_year_pro_price.style.display = 'block';
                    Annual_standard_price.style.display = 'none';
                    Annual_prime_price.style.display = 'none';
                    Annual_pro_price.style.display = 'none';
                }
            }
            const FreeButton = document.getElementById('offers-second-section-card-free');
            const StandardButton = document.getElementById('offers-second-section-card-standard');
            const PrimeButton = document.getElementById('offers-second-section-card-prime');
            const ProButton = document.getElementById('offers-second-section-card-pro');
            FreeButton.addEventListener('click', function() {
                <?php if(auth()->guard()->guest()): ?>
                    window.location.href = "/register";
                <?php else: ?>
                    window.location.href='/user/dashboard';
                <?php endif; ?>
            });
            StandardButton.addEventListener('click', function() {
                <?php if(auth()->guard()->guest()): ?>
                    window.location.href = "/register";
                <?php else: ?>
                    // myModal.show();
                    // document.querySelector('.Purchase-modal-text-title').style.color = '#EDB137';
                    // document.querySelector('.Payment-Selected-badge').style.background = '#9B721D';
                    // document.querySelector('.Purchase-modal-text-title').innerHTML = "Standard Plan";
                    // document.querySelector('.Purchase-modal-text-paragraph').innerHTML = "Enjoy premium services of Trader United to unlock full trading potential.";
                    // document.querySelector('.two-year-price').innerHTML = "$12.00/year";
                    // document.querySelector('.annual-price').innerHTML = "$10.00/year";
                    // document.getElementById('two-year-price-modal').value = 10;
                    // document.getElementById('annual-price-modal').value = 12;
                    // const twoYearValue = document.getElementById('two-year-price-modal').value;
                    // const annualValue = document.getElementById('annual-price-modal').value;
                    // const paymentSummaryTotal = document.getElementById('payment-summary-total');
                    // if (AnnualCheck.checked) {
                    //     paymentSummaryTotal.innerHTML = `US $${annualValue}/year`;
                    // } else if (TwoYearCheck.checked) {
                    //     paymentSummaryTotal.innerHTML = `US $${twoYearValue}/year`;
                    // }
                    Swal.fire({
                        title: "Be one of the first to enjoy the premium TRU experience! ",
                        html: "Amazing features, support, and benefits await once you upgrade your TRU membership—but we’re adding even more to make your TRU experience unparalleled! <br><br> TradersUnited will notify you once the page is available for your upgrade. ",
                        imageUrl: `<?php echo e(asset ('assets/images/about-images/third-section/card-1-img.webp')); ?>`,
                        imageWidth: 200,
                        imageHeight: "auto", 
                        confirmButtonText: "Okay",
                        showCloseButton: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                        } else if (result.isDenied) {
                            console.error("The user denied the action.");
                        } else {
                            console.error("An unexpected error occurred.");
                        }
                    }).catch((error) => {
                        console.error("An error occurred while showing the Swal modal:", error);
                    });
                <?php endif; ?>
            });
            PrimeButton.addEventListener('click', function() {
                <?php if(auth()->guard()->guest()): ?>
                    window.location.href = "/register";
                <?php else: ?>
                    // myModal.show();
                    // document.querySelector('.Purchase-modal-text-title').style.color = '#2DA9ED';
                    // document.querySelector('.Payment-Selected-badge').style.background = '#0A72AD';

                    // document.querySelector('.Purchase-modal-text-title').innerHTML = "Prime Plan";
                    // document.querySelector('.Purchase-modal-text-paragraph').innerHTML = "Confidently enter the market with high-priority trading support.";

                    // document.querySelector('.two-year-price').innerHTML = "$42.00/year";
                    // document.querySelector('.annual-price').innerHTML = "$39.00/year";

                    // document.getElementById('two-year-price-modal').value = 39;
                    // document.getElementById('annual-price-modal').value = 42;

                    // const twoYearValue = document.getElementById('two-year-price-modal').value;
                    // const annualValue = document.getElementById('annual-price-modal').value;
                    // const paymentSummaryTotal = document.getElementById('payment-summary-total');

                    // if (TwoYearCheck.checked) {
                    //     paymentSummaryTotal.innerHTML = `US $${twoYearValue}/year`;
                    // } else if (AnnualCheck.checked) {
                    //     paymentSummaryTotal.innerHTML = `US $${annualValue}/year`;
                    // }
                    Swal.fire({
                        title: "Be one of the first to enjoy the premium TRU experience! ",
                        html: "Amazing features, support, and benefits await once you upgrade your TRU membership—but we’re adding even more to make your TRU experience unparalleled! <br><br> TradersUnited will notify you once the page is available for your upgrade. ",
                        imageUrl: `<?php echo e(asset ('assets/images/about-images/third-section/card-1-img.webp')); ?>`,
                        imageWidth: 200,
                        imageHeight: "auto", 
                        confirmButtonText: "Okay",
                        showCloseButton: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                        } else if (result.isDenied) {
                            console.error("The user denied the action.");
                        } else {
                            console.error("An unexpected error occurred.");
                        }
                    }).catch((error) => {
                        console.error("An error occurred while showing the Swal modal:", error);
                    });
                <?php endif; ?>
            });

            ProButton.addEventListener('click', function() {
                <?php if(auth()->guard()->guest()): ?>
                    window.location.href = "/register";
                <?php else: ?>
                    // myModal.show();
                    // document.querySelector('.Purchase-modal-text-title').style.color = '#3AD024';
                    // document.querySelector('.Payment-Selected-badge').style.background = '#2A981A';
                    // document.querySelector('.Purchase-modal-text-title').innerHTML = "Professional Plan";
                    // document.querySelector('.Purchase-modal-text-paragraph').innerHTML = "Maximize premium services of Trader United to unlock full trading potential.";
                    // document.querySelector('.two-year-price').innerHTML = "$62.00/year";
                    // document.querySelector('.annual-price').innerHTML = "$55.00/year";
                    // document.getElementById('two-year-price-modal').value = 55;
                    // document.getElementById('annual-price-modal').value = 62;
                    // const twoYearValue = document.getElementById('two-year-price-modal').value;
                    // const annualValue = document.getElementById('annual-price-modal').value;
                    // const paymentSummaryTotal = document.getElementById('payment-summary-total');
                    // if (TwoYearCheck.checked) {
                    //     paymentSummaryTotal.innerHTML = `US $${twoYearValue}/year`;
                    // } else if (AnnualCheck.checked) {
                    //     paymentSummaryTotal.innerHTML = `US $${annualValue}/year`;
                    // }
                    Swal.fire({
                        title: "Be one of the first to enjoy the premium TRU experience! ",
                        html: "Amazing features, support, and benefits await once you upgrade your TRU membership—but we’re adding even more to make your TRU experience unparalleled! <br><br> TradersUnited will notify you once the page is available for your upgrade. ",
                        imageUrl: `<?php echo e(asset ('assets/images/about-images/third-section/card-1-img.webp')); ?>`,
                        imageWidth: 200,
                        imageHeight: "auto", 
                        confirmButtonText: "Okay",
                        showCloseButton: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                        } else if (result.isDenied) {
                            console.error("The user denied the action.");
                        } else {
                            console.error("An unexpected error occurred.");
                        }
                    }).catch((error) => {
                        console.error("An error occurred while showing the Swal modal:", error);
                    });
                <?php endif; ?>
            });
            const myModal = new bootstrap.Modal(document.getElementById('toggleMyModal'));
            const CancelButton = document.getElementById('exit-modal');
            const Payment_selection_division = document.querySelector(".Payment-Selected");
            const Payment_method_division = document.querySelector(".Payment-method");
            const Payment_Authorization = document.querySelector(".Payment-authorization-checkbox");
            const paymentSummaryBtn = document.getElementById('Payment-summary-btn');
            const paymentSubmitBtn = document.getElementById('Payment-submit-btn');
            const backBtn = document.getElementById('back-modal');
            CancelButton.addEventListener('click', () => {
                myModal.hide();
                Payment_selection_division.style.display = "block";
                Payment_method_division.style.display = "none";
                Payment_Authorization.style.display = "none";
                paymentSummaryBtn.style.display = "block";
                paymentSubmitBtn.style.display = "none";
                backBtn.style.display = "none";    
            });
            paymentSummaryBtn.addEventListener('click', () => {
                Payment_selection_division.style.display = "none";
                Payment_method_division.style.display = "block";
                Payment_Authorization.style.display = "block";
                paymentSummaryBtn.style.display = "none";
                paymentSubmitBtn.style.display = "block";
                backBtn.style.display = "block";    
            });
            backBtn.addEventListener('click', () => {
                Payment_selection_division.style.display = "block";
                Payment_method_division.style.display = "none";
                Payment_Authorization.style.display = "none";
                paymentSummaryBtn.style.display = "block";
                paymentSubmitBtn.style.display = "none";
                backBtn.style.display = "none";    
            });
        });
        function toggleFAQ() {
            var hiddenElements = document.querySelectorAll('.faq-hidden');
            var showMoreButton = document.querySelector('.ct-sixth-section-show-more');
            hiddenElements.forEach(function(element) {
                if (element.style.display === 'none' || element.style.display === '') { 
                    element.style.display = 'block';
                    showMoreButton.textContent = 'Show less';
                } else {
                    element.style.display = 'none';
                    showMoreButton.textContent = 'Show more';
                }
            });
        }
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('header.subpage', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Support Manager\Desktop\tru-international\james - TRU\tru-international\Website - Test\tru-international\resources\views/pages/offers.blade.php ENDPATH**/ ?>