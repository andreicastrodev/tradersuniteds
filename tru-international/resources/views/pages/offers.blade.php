@extends('header.subpage')
@section('content')
    @include('pages.components.pages.offers_css')
    <div class="main">
        <section id="offers-landing-section" class="offers-landing-section">
            <div class="offers-landing-section-container row mx-auto">
                <div class="offers-landing-section-first-div row">
                    <div class="offers-landing-section-first-content d-flex col-12">
                        <div class="my-auto w-100">
                            <h1 class="offers-landing-section-first-content-title my-3 text-center">
                                Choose a plan that’s <br> best for you.
                            </h1>
                            <h2 class="offers-landing-section-first-content-description my-3 text-center">
                                Regarding our available plans, here's some information.
                            </h2>
                        </div>
                    </div>
                    <div class="mt-auto row d-none">
                        <div class="col-6">
                            <button class="btn offer-landing-section-button" id="individual-button">
                                <span class="text-center offer-landing-section-button-txt">
                                    Individual Membership
                                </span>
                            </button>
                        </div>
                        <div class="col-6">
                            <buton class="offer-landing-section-button" id="corporate-button">
                                <span class="text-center offer-landing-section-button-txt">
                                    Corporate Membership
                                </span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="offers-second-section" class="offers-second-section">
            <div class="offers-second-section-container row mx-auto">
                <div class="offers-second-section-first-div row">
                    <div class="offers-second-section-first-content d-flex col-12 row">
                        <p class="offers-second-section-first-txt text-center w-100">
                            Choose Two-year Membership and enjoy a 17% discount!  
                        </p>

                        <div class="row offers-second-section-button-div">
                            <div class="col-6 d-flex">
                                <div class="offers-second-section-button d-flex m-auto" id="Annual-button">
                                    <div class="m-auto">
                                        <h3 class="text-center offers-second-section-button-txt">
                                            Annual Membership
                                        </h3>
                                        <p class="text-center offers-second-section-button-txt-description">
                                            No contact, cancel anytime 
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="offers-second-section-button" id="Two-Year-button">
                                    <h3 class="text-center offers-second-section-button-txt">
                                        Two-year Membership
                                    </h3>
                                    <p class="text-center offers-second-section-button-txt-description">
                                        No contact, cancel anytime 
                                    </p>
                                </div>
                            </div>
                        </div>

                        <p class="offers-second-section-second-txt text-center w-100">
                            Want a longer membership plan for a bigger discount? <a style="#004d80" href="mailto:support@tradersunited.org">Contact us to arrange your preferred plan.</a> 
                        </p>
                        
                        <h2 class="offers-second-section-third-txt text-center w-100">
                            What’s in our plan? 
                        </h2>
                    </div>
                </div>
            </div>
            <div class="offers-second-section-cards-div row">
                <div class="col-md-6 col-xl-3 offers-second-section-cards-padding" data-aos="fade-up" data-aos-duration="1000" data-aos-anchor-placement="top-bottom">
                    <div class="offers-second-section-card-content" id="offers-second-section-card-free">
                        <div class="offers-second-section-card-free" >
                            <h2 class="offers-second-section-card-title">
                                Free
                            </h2>
                            <p class="offers-second-section-card-description">
                                Full member access, AI guide, TradeGeek courses, TRU points & member webinars.
                            </p>
                            <div class="mt-auto" id="annual-price-free">
                                <div class="offers-second-section-card-price text-center mt-auto">
                                    $0<span> free</span>
                                </div>
                                <div class="offers-second-section-card-btn-free">
                                    <div class="offers-second-section-card-btn-txt text-center">
                                        Get Started
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="offers-second-section-card-second-div-free d-none">
                            <div class="d-flex mb-3">
                                <div class="offers-second-section-card-second-div-first-txt"> 
                                    Basic Benefits:
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="10" viewBox="0 0 13 10" fill="none">
                                        <path d="M4.03406 7.16935L1.02475 4.34362L0 5.29908L4.03406 9.08705L12.6939 0.955461L11.6764 0L4.03406 7.16935Z" fill="#B8B8B8"/>
                                    </svg>
                                </div>
                                <p class="offers-second-section-card-second-div-txt"> 
                                    Full member access to CommuniTrade
                                </p>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="10" viewBox="0 0 13 10" fill="none">
                                        <path d="M4.03406 7.16935L1.02475 4.34362L0 5.29908L4.03406 9.08705L12.6939 0.955461L11.6764 0L4.03406 7.16935Z" fill="#B8B8B8"/>
                                    </svg>
                                </div>
                                <p class="offers-second-section-card-second-div-txt"> 
                                    Independent Resolution Guide with Travis AI Chat
                                </p>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="10" viewBox="0 0 13 10" fill="none">
                                        <path d="M4.03406 7.16935L1.02475 4.34362L0 5.29908L4.03406 9.08705L12.6939 0.955461L11.6764 0L4.03406 7.16935Z" fill="#B8B8B8"/>
                                    </svg>
                                </div>
                                <p class="offers-second-section-card-second-div-txt"> 
                                    Unlimited access to TradeGeek courses
                                </p>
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
                                <p class="offers-second-section-card-second-div-txt"> 
                                    Redeem a limited welcome bonus from members of TRU Alliance.
                                </p>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="10" viewBox="0 0 13 10" fill="none">
                                        <path d="M4.03406 7.16935L1.02475 4.34362L0 5.29908L4.03406 9.08705L12.6939 0.955461L11.6764 0L4.03406 7.16935Z" fill="#B8B8B8"/>
                                    </svg>
                                </div>
                                <p class="offers-second-section-card-second-div-txt"> 
                                    Access to members-only webinar and paid education events
                                </p>
                            </div>
                        </div>
                    </div>
                </div>  
                <div class="col-md-6 col-xl-3 offers-second-section-cards-padding" data-aos="fade-up" data-aos-duration="1500" data-aos-anchor-placement="top-bottom">
                    <div class="offers-second-section-card-content" id="offers-second-section-card-standard">
                        <div class="offers-second-section-card-standard">
                            <h2 class="offers-second-section-card-title">
                                Standard
                            </h2>
                            <p class="offers-second-section-card-description">
                                30% profit share, priority DRS agent help, premium courses, full welcome bonus.
                            </p>

                            <div class="mt-auto" id="annual-price-standard">
                                <div class="offers-second-section-card-price text-center mt-auto">
                                    $12<span> per year</span>
                                </div>
                                <div class="offers-second-section-card-btn-standard">
                                    <div class="offers-second-section-card-btn-txt text-center">
                                        Get Started
                                    </div>
                                </div>
                            </div>

                            <div class="mt-auto" id="two-year-price-standard">
                                <div class="offers-second-section-card-price text-center mt-auto">
                                    $10<span> per year</span>
                                </div>
                                <div class="offers-second-section-card-btn-standard">
                                    <div class="offers-second-section-card-btn-txt text-center">
                                        Get Started
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="offers-second-section-card-second-div-standard d-none">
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
                                <p class="offers-second-section-card-second-div-txt"> 
                                    Get a share up to 30% of company profit
                                </p>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                        <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#E7AA2E"/>
                                    </svg>
                                </div>
                                <p class="offers-second-section-card-second-div-txt"> 
                                    Live agent assistance for Dispute Resolution Service (DSR) with high priority 
                                </p>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                        <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#E7AA2E"/>
                                    </svg>
                                </div>
                                <p class="offers-second-section-card-second-div-txt"> 
                                    Premium TradeGeek courses 
                                </p>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                        <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#E7AA2E"/>
                                    </svg>
                                </div>
                                <p class="offers-second-section-card-second-div-txt"> 
                                    Redeem a full welcome bonus when signed up for TRU broker-members' service
                                </p>
                            </div>
                            <div class="d-flex">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                        <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#E7AA2E"/>
                                    </svg>
                                </div>
                                <p class="offers-second-section-card-second-div-txt"> 
                                    20% Discount on all Educational Events and Webinars 
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3 offers-second-section-cards-padding" data-aos="fade-up" data-aos-duration="2000" data-aos-anchor-placement="top-bottom">
                    <div class="offers-second-section-card-content" id="offers-second-section-card-prime">
                        <div class="offers-second-section-card-prime">
                            <h2 class="offers-second-section-card-title">
                                Prime
                            </h2>
                            <p class="offers-second-section-card-description">
                                High‑priority DRS, premium & prime content, first‑in‑line events, 2x TRU points.
                            </p>

                            <div class="mt-auto" id="annual-price-prime">
                                <div class="offers-second-section-card-price text-center mt-auto">
                                    $42<span> per year</span>
                                </div>

                                <div class="offers-second-section-card-btn-prime">
                                    <div class="offers-second-section-card-btn-txt text-center">
                                        Get Started
                                    </div>
                                </div>
                            </div>

                            <div class="mt-auto" id="two-year-price-prime">
                                <div class="offers-second-section-card-price text-center mt-auto">
                                    $39<span> per year</span>
                                </div>
                                <div class="offers-second-section-card-btn-prime">
                                    <div class="offers-second-section-card-btn-txt text-center">
                                        Get Started
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="offers-second-section-card-second-div-prime d-none">

                            <div class="d-flex mb-3">
                                <p class="offers-second-section-card-second-div-first-txt"> 
                                    Everything in Standard, plus;
                                </p>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                        <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#2DA9ED"/>
                                    </svg>
                                </div>
                                <p class="offers-second-section-card-second-div-txt"> 
                                    High-priority DRS live agent assistance
                                </p>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                        <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#2DA9ED"/>
                                    </svg>
                                </div>
                                <p class="offers-second-section-card-second-div-txt"> 
                                    Exclusive access to premium and prime TradeGeek content
                                </p>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                        <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#2DA9ED"/>
                                    </svg>
                                </div>
                                <p class="offers-second-section-card-second-div-txt"> 
                                    First-in-Line admission to exclusive seminar/webinar and events 
                                </p>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                        <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#2DA9ED"/>
                                    </svg>
                                </div>
                                <p class="offers-second-section-card-second-div-txt"> 
                                    2x TRU Reward points
                                </p>
                            </div>
                            <div class="d-flex">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                        <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#2DA9ED"/>
                                    </svg>
                                </div>
                                <p class="offers-second-section-card-second-div-txt"> 
                                    35% Discount on all Educational Events and Webinars 
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3 offers-second-section-cards-padding" data-aos="fade-up" data-aos-duration="2500" data-aos-anchor-placement="top-bottom">
                    <div class="offers-second-section-card-content" id="offers-second-section-card-pro">
                        <div class="offers-second-section-card-pro">
                            <h2 class="offers-second-section-card-title">
                                Pro
                            </h2>
                            <p class="offers-second-section-card-description">
                                Leader access, top‑priority DRS, all exclusive content, 3x TRU points, 50% discounts.
                            </p>

                            <div class="mt-auto" id="annual-price-pro">
                                <div class="offers-second-section-card-price text-center mt-auto">
                                    $62<span> per year</span>
                                </div>

                                <div class="offers-second-section-card-btn-pro">
                                    <div class="offers-second-section-card-btn-txt text-center">
                                        Get Started
                                    </div>
                                </div>
                            </div>

                            <div class="mt-auto" id="two-year-price-pro">
                                <div class="offers-second-section-card-price text-center mt-auto">
                                    $55<span> per year</span>
                                </div>
                                <div class="offers-second-section-card-btn-pro">
                                    <div class="offers-second-section-card-btn-txt text-center">
                                        Get Started
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="offers-second-section-card-second-div-pro d-none">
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
                                <p class="offers-second-section-card-second-div-txt"> 
                                    Leader Access in CommuniTrade 
                                </p>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                        <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#3AD024"/>
                                    </svg>
                                </div>
                                <p class="offers-second-section-card-second-div-txt"> 
                                    Top priority DRS live agent assistance
                                </p>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                        <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#3AD024"/>
                                    </svg>
                                </div>
                                <p class="offers-second-section-card-second-div-txt"> 
                                    Access to all exclusive TradeGeek content 
                                </p>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                        <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#3AD024"/>
                                    </svg>
                                </div>
                                <p class="offers-second-section-card-second-div-txt"> 
                                    3x TRU Reward points 
                                </p>
                            </div>
                            <div class="d-flex">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                        <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#3AD024"/>
                                    </svg>
                                </div>
                                <p class="offers-second-section-card-second-div-txt"> 
                                    50% Discount on all Educational Events and Webinars 
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- New consolidated benefits section below the cards -->
        <section id="offers-benefits-section" class="offers-benefits-section py-5">
            <div class="offers-benefits-container mx-auto px-4" style="max-width: 80vw;">
                <h2 class="offers-second-section-third-txt mb-4">Plan Benefits</h2>
                <div class="table-responsive">
                    <table id="benefits-table" class="table align-middle w-100">
                        <thead>
                            <tr>
                                <th class="text-uppercase small text-secondary">Benefits</th>
                                <th class="text-center">Free</th>
                                <th class="text-center">Standard</th>
                                <th class="text-center">Prime</th>
                                <th class="text-center">Pro</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Full member access to CommuniTrade</td>
                                <td class="text-center">✓</td>
                                <td class="text-center">✓</td>
                                <td class="text-center">✓</td>
                                <td class="text-center">✓</td>
                            </tr>
                            <tr>
                                <td>Independent Resolution Guide with Travis AI Chat</td>
                                <td class="text-center">✓</td>
                                <td class="text-center">✓</td>
                                <td class="text-center">✓</td>
                                <td class="text-center">✓</td>
                            </tr>
                            <tr>
                                <td>Unlimited access to TradeGeek courses</td>
                                <td class="text-center">✓</td>
                                <td class="text-center">✓</td>
                                <td class="text-center">✓</td>
                                <td class="text-center">✓</td>
                            </tr>
                            <tr>
                                <td>Redeem limited welcome bonus (TRU Alliance)</td>
                                <td class="text-center">✓</td>
                                <td class="text-center">—</td>
                                <td class="text-center">—</td>
                                <td class="text-center">—</td>
                            </tr>
                            <tr>
                                <td>Full welcome bonus from TRU broker‑members</td>
                                <td class="text-center">—</td>
                                <td class="text-center">✓</td>
                                <td class="text-center">✓</td>
                                <td class="text-center">✓</td>
                            </tr>
                            <tr>
                                <td>Earn TRU points and cash out (TRU Rewards)</td>
                                <td class="text-center">✓</td>
                                <td class="text-center">✓</td>
                                <td class="text-center">✓</td>
                                <td class="text-center">✓</td>
                            </tr>
                            <tr>
                                <td>Access to members‑only webinar and paid education events</td>
                                <td class="text-center">✓</td>
                                <td class="text-center">✓</td>
                                <td class="text-center">✓</td>
                                <td class="text-center">✓</td>
                            </tr>
                            <tr>
                                <td>Share up to 30% of company profit</td>
                                <td class="text-center">—</td>
                                <td class="text-center">✓</td>
                                <td class="text-center">✓</td>
                                <td class="text-center">✓</td>
                            </tr>
                            <tr>
                                <td>DSR live agent assistance</td>
                                <td class="text-center">—</td>
                                <td class="text-center">✓</td>
                                <td class="text-center">✓</td>
                                <td class="text-center">✓</td>
                            </tr>
                            <tr>
                                <td>Premium / exclusive TradeGeek content</td>
                                <td class="text-center">—</td>
                                <td class="text-center">✓</td>
                                <td class="text-center">✓</td>
                                <td class="text-center">✓</td>
                            </tr>
                            <tr>
                                <td>First‑in‑Line admission to seminars / events</td>
                                <td class="text-center">—</td>
                                <td class="text-center">—</td>
                                <td class="text-center">✓</td>
                                <td class="text-center">✓</td>
                            </tr>
                            <tr>
                                <td>2x TRU Reward points</td>
                                <td class="text-center">—</td>
                                <td class="text-center">—</td>
                                <td class="text-center">✓</td>
                                <td class="text-center">—</td>
                            </tr>
                            <tr>
                                <td>3x TRU Reward points</td>
                                <td class="text-center">—</td>
                                <td class="text-center">—</td>
                                <td class="text-center">—</td>
                                <td class="text-center">✓</td>
                            </tr>
                            <tr>
                                <td>Discount on Educational Events & Webinars</td>
                                <td class="text-center">—</td>
                                <td class="text-center">20%</td>
                                <td class="text-center">35%</td>
                                <td class="text-center">50%</td>
                            </tr>
                            <tr>
                                <td>Leader Access in CommuniTrade</td>
                                <td class="text-center">—</td>
                                <td class="text-center">—</td>
                                <td class="text-center">—</td>
                                <td class="text-center">✓</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
        <section id="ct-third-section" class="ct-third-section">
            <div class="ct-third-section-container row mx-auto">

            <h2 class="ct-third-section-first-content-title text-center mx-auto" data-aos="fade-down" data-aos-easing="linear" data-aos-duration="2000">
            Connecting you to <br> <span>TRU insights and trading knowledge</span>   
            </h2>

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
                            <source src="{{ asset ('assets/images/CT-images/third-section/third-section-img.mp4') }}" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                </div>
                </div> 
            </div>
            </div>
        </section>
        <!-- <section id="ct-seventh-section" class="ct-seventh-section">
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
                                src="{{ asset ('assets/images/CT-images/seventh-section/picture.webp') }}"
                                />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> -->
    </div>
    
    @include('components.offers.style.offers')
    
    @include('pages.payment.modal-payment')
    
    <!-- Plan Confirmation Modal -->
    <div class="modal fade" id="planConfirmationModal" tabindex="-1" aria-labelledby="planConfirmationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="planConfirmationModalLabel">Confirm Your Plan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="plan-selection-card">
                                <h4 id="selectedPlanName">Standard Plan</h4>
                                <div class="plan-option" id="annualOption">
                                    <div class="plan-header">
                                        <input type="radio" name="planDuration" value="annual" id="annualRadio" checked>
                                        <label for="annualRadio">
                                            <strong>Annual Membership</strong>
                                        </label>
                                    </div>
                                    <div class="plan-price">
                                        <span class="price-amount" id="annualPrice">$12</span>
                                        <span class="price-period"> per year</span>
                                    </div>
                                    <div class="plan-description">
                                        Billed annually, cancel anytime
                                    </div>
                                </div>
                                
                                <div class="plan-option" id="twoYearOption">
                                    <div class="plan-header">
                                        <input type="radio" name="planDuration" value="two_year" id="twoYearRadio">
                                        <label for="twoYearRadio">
                                            <strong>Two-Year Membership</strong>
                                            <span class="discount-badge">17% OFF</span>
                                        </label>
                                    </div>
                                    <div class="plan-price">
                                        <span class="price-amount" id="twoYearPrice">$10</span>
                                        <span class="price-period"> per year</span>
                                        <span class="original-price" id="originalTwoYearPrice">$12</span>
                                    </div>
                                    <div class="plan-description">
                                        Billed annually for 2 years, cancel anytime
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="plan-benefits">
                                <h5>What's included:</h5>
                                <p id="planShortDesc" class="text-muted" style="margin-bottom:12px"></p>
                                <ul id="planBenefitsList">
                                    <!-- Benefits will be populated by JavaScript -->
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="proceedToCheckoutBtn">Proceed to Checkout</button>
                </div>
            </div>
        </div>
    </div>
    
    @include('components.offers.js.offers')
@endsection