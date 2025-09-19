@extends('header.subpage')
@section('content')
    @include('pages.components.pages.alliance_offers_css')
    <div class="main">
        <section id="alliance-offers-landing-section" class="alliance-offers-landing-section">
            <div class="alliance-offers-landing-section-container row mx-auto">
                <div class="alliance-offers-landing-section-first-div row">
                    <div class="alliance-offers-landing-section-first-content d-flex col-12">
                        <div class="my-auto w-100">
                            <h1 class="alliance-offers-landing-section-first-content-title my-3 text-center">
                                Choose a plan that works best for you and your clients
                            </h1>
                            <div class="alliance-offers-landing-section-first-content-description my-3 text-center">
                                Give your traders confidence with the right plan
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="alliance-offers-second-section" class="alliance-offers-second-section">
            <div class="alliance-offers-second-section-container row mx-auto">
                <div class="alliance-offers-second-section-first-div row">
                    <div class="alliance-offers-second-section-first-content d-flex col-12 row">
                        <div class="alliance-offers-second-section-first-txt mb-3 text-center w-100 d-flex">
                            <div class="mx-auto" style="position: relative;">
                                How many traders would you like to enroll?
                                <span style="cursor: pointer; top: 0;" class="d-inline-flex" data-bs-toggle="popover" data-bs-custom-class="custom-popover" data-bs-content="You can enroll more traders in your corporate account after this registration. Add at least 50 traders per add-ons. Payment will be reflected upon successful completion.">
                                        <svg class="ms-1 mb-auto" width="11" height="11" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                            <circle cx="8" cy="8" r="8" fill="#D9D9D9"/>
                                            <path d="M9.5 2C8.675 2 8 2.61875 8 3.375C8 4.13125 8.675 4.75 9.5 4.75C10.325 4.75 11 4.13125 11 3.375C11 2.61875 10.325 2 9.5 2ZM7.25 5.4375C6.005 5.4375 5 6.35875 5 7.5H6.5C6.5 7.115 6.83 6.8125 7.25 6.8125C7.67 6.8125 8 7.115 8 7.5C8 7.885 6.5 9.755 6.5 10.9375C6.5 12.12 7.505 13 8.75 13C9.995 13 11 12.0787 11 10.9375H9.5C9.5 11.3225 9.17 11.625 8.75 11.625C8.33 11.625 8 11.3225 8 10.9375C8 10.4425 9.5 8.4075 9.5 7.5C9.5 6.38625 8.495 5.4375 7.25 5.4375Z" fill="#F8F8F8"/>
                                        </svg>
                                </span> 
                            </div>
                        </div>
                        <div>
                            <input type="number" class="form-control alliance-offers-second-section-select-form" id="member-value" value="50" min="50" max="100000" step="1">
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="alliance-offers-third-section" class="alliance-offers-third-section">
            <div class="alliance-offers-third-section-cards-div row">
                <div class="col-md-6 col-xl-4 alliance-offers-third-section-cards-padding">
                    <div class="alliance-offers-third-section-card-content" id="alliance-offers-third-section-card-standard">
                        <div class="alliance-offers-third-section-card-standard">
                            <div class="alliance-offers-third-section-card-title">
                                Standard
                            </div>
                            <p class="alliance-offers-third-section-card-description">
                                <i>
                                    Designed for brands that want to provide essential support and resources for their traders. 
                                </i>
                            </p>
                            <div class="mt-auto" id="annual-price-standard">
                                <div id="standard-price" class="alliance-offers-third-section-card-price text-center mt-auto">
                                    $528<span>/year</span>
                                </div>
                                <button class="alliance-offers-third-section-card-btn-standard w-100" style="border: none;"  onclick="submit()">
                                    <div class="alliance-offers-third-section-card-btn-txt text-center">
                                        Get Started
                                    </div>
                                </button>                       
                            </div>
                        </div>
                        <div class="alliance-offers-third-section-card-second-div-standard">
                            <div class="alliance-offers-third-section-card-core-benifits-div">
                                <div class="d-flex mb-3">
                                    <div class="alliance-offers-third-section-card-second-div-first-txt"> 
                                        Core Benefits
                                    </div>
                                </div>
                                <div class="d-flex mb-3">
                                    <div class="check">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                            <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#E7AA2E"/>
                                        </svg>
                                    </div>
                                    <div class="alliance-offers-third-section-card-second-div-txt"> 
                                        Basic promotional content and campaign on CommuniTrade and TradersUnited website

                                        <span style="cursor: pointer;" class="d-inline-flex" data-bs-toggle="popover" data-bs-custom-class="custom-standard-popover" data-bs-title="TRU Promotional Spaces" data-bs-content="Increase the reach of your branding and promotional campaigns on TradersUnited and CommuniTrade platforms. Contact marketing@tradersunited.org for ad arrangement.">
                                                <svg class="mb-auto" width="10" height="10" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                                    <circle cx="8" cy="8" r="8" fill="#D9D9D9"/>
                                                    <path d="M9.5 2C8.675 2 8 2.61875 8 3.375C8 4.13125 8.675 4.75 9.5 4.75C10.325 4.75 11 4.13125 11 3.375C11 2.61875 10.325 2 9.5 2ZM7.25 5.4375C6.005 5.4375 5 6.35875 5 7.5H6.5C6.5 7.115 6.83 6.8125 7.25 6.8125C7.67 6.8125 8 7.115 8 7.5C8 7.885 6.5 9.755 6.5 10.9375C6.5 12.12 7.505 13 8.75 13C9.995 13 11 12.0787 11 10.9375H9.5C9.5 11.3225 9.17 11.625 8.75 11.625C8.33 11.625 8 11.3225 8 10.9375C8 10.4425 9.5 8.4075 9.5 7.5C9.5 6.38625 8.495 5.4375 7.25 5.4375Z" fill="#F8F8F8"/>
                                                </svg>
                                        </span>
                                    </div>
                                </div>
                                <div class="d-flex mb-3">
                                    <div class="check">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                            <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#E7AA2E"/>
                                        </svg>
                                    </div>
                                    <div id="member-count" class="alliance-offers-third-section-card-second-div-txt"> 
                                        TRU DRS access for <span>50</span> enrolled traders
                                    </div>
                                </div>
                                <div class="d-flex mb-3">
                                    <div class="check">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                            <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#E7AA2E"/>
                                        </svg>
                                    </div>
                                    <div class="alliance-offers-third-section-card-second-div-txt"> 
                                        Level 3 DRS Priority Level 
                                        <span style="cursor: pointer;" class="d-inline-flex" data-bs-toggle="popover" data-bs-custom-class="custom-standard-popover" data-bs-title="DRS Priority Level" data-bs-content="Level 3 cases are addressed with lower urgency during peak system volume.">
                                                <svg class="mb-auto" width="10" height="10" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                                    <circle cx="8" cy="8" r="8" fill="#D9D9D9"/>
                                                    <path d="M9.5 2C8.675 2 8 2.61875 8 3.375C8 4.13125 8.675 4.75 9.5 4.75C10.325 4.75 11 4.13125 11 3.375C11 2.61875 10.325 2 9.5 2ZM7.25 5.4375C6.005 5.4375 5 6.35875 5 7.5H6.5C6.5 7.115 6.83 6.8125 7.25 6.8125C7.67 6.8125 8 7.115 8 7.5C8 7.885 6.5 9.755 6.5 10.9375C6.5 12.12 7.505 13 8.75 13C9.995 13 11 12.0787 11 10.9375H9.5C9.5 11.3225 9.17 11.625 8.75 11.625C8.33 11.625 8 11.3225 8 10.9375C8 10.4425 9.5 8.4075 9.5 7.5C9.5 6.38625 8.495 5.4375 7.25 5.4375Z" fill="#F8F8F8"/>
                                                </svg>
                                        </span>
                                    </div>
                                </div>
                                <div class="d-flex mb-3">
                                    <div class="check">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                            <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#E7AA2E"/>
                                        </svg>
                                    </div>
                                    <div id="member-count" class="alliance-offers-third-section-card-second-div-txt"> 
                                        Standard TRU membership for <span>50</span> enrolled traders 
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="alliance-offers-third-section-card-second-div-first-txt"> 
                                    For Your Traders
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                        <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#E7AA2E"/>
                                    </svg>
                                </div>
                                <div class="alliance-offers-third-section-card-second-div-txt"> 
                                    Full access to CommuniTrade
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                        <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#E7AA2E"/>
                                    </svg>
                                </div>
                                <div class="alliance-offers-third-section-card-second-div-txt"> 
                                    Independent and Automated Resolution with TRAVIS AI 
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                        <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#E7AA2E"/>
                                    </svg>
                                </div>
                                <div class="alliance-offers-third-section-card-second-div-txt"> 
                                    Get a share up to 35% of company profit 
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                        <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#E7AA2E"/>
                                    </svg>
                                </div>
                                <div class="alliance-offers-third-section-card-second-div-txt"> 
                                    Unlimited access to TradeGeek courses 
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                        <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#E7AA2E"/>
                                    </svg>
                                </div>
                                <div class="alliance-offers-third-section-card-second-div-txt"> 
                                    Earn points and incentivize participation with TRU Rewards  
                                </div>
                            </div>
                            <div class="d-flex">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                        <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#E7AA2E"/>
                                    </svg>
                                </div>
                                <div class="alliance-offers-third-section-card-second-div-txt"> 
                                    10% Discount on all educational events and webinars   
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4 alliance-offers-third-section-cards-padding">
                    <div class="alliance-offers-third-section-card-content" id="alliance-offers-third-section-card-prime">
                        <div class="alliance-offers-third-section-card-prime">
                            <div class="alliance-offers-third-section-card-title">
                                Prime
                            </div>
                            <p class="alliance-offers-third-section-card-description">
                                <i>
                                    Suited for companies aiming for faster dispute resolution and offering enhanced trader benefits.
                                </i>
                            </p>
                            <div class="mt-auto" id="annual-price-prime">
                                <div id="prime-price" class="alliance-offers-third-section-card-price text-center mt-auto">
                                    $1,638<span>/year</span>
                                </div>

                                <button class="alliance-offers-third-section-card-btn-prime w-100" style="border: none;"  onclick="submit()">
                                    <div class="alliance-offers-third-section-card-btn-txt text-center">
                                        Get Started
                                    </div>
                                </button>
                            </div>
                        </div>
                        <div class="alliance-offers-third-section-card-second-div-prime">
                            <div class="alliance-offers-third-section-card-core-benifits-div">
                                <div class="d-flex mb-3">
                                    <div class="alliance-offers-third-section-card-second-div-first-txt"> 
                                    Core Benefits
                                    </div>
                                </div>
                                <div class="d-flex mb-3">
                                    <div class="check">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                            <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#2DA9ED"/>
                                        </svg>
                                    </div>
                                    <div class="alliance-offers-third-section-card-second-div-txt"> 
                                        More prominent promotional campaign placement on CommuniTrade and TradersUnited website
                                        <span style="cursor: pointer;" class="d-inline-flex" data-bs-toggle="popover" data-bs-custom-class="custom-prime-popover" data-bs-title="TRU Promotional Spaces" data-bs-content="Increase the reach of your branding and promotional campaigns on TradersUnited and CommuniTrade platforms. Contact marketing@tradersunited.org for ad arrangement. ">
                                                <svg class="mb-auto" width="10" height="10" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                                    <circle cx="8" cy="8" r="8" fill="#D9D9D9"/>
                                                    <path d="M9.5 2C8.675 2 8 2.61875 8 3.375C8 4.13125 8.675 4.75 9.5 4.75C10.325 4.75 11 4.13125 11 3.375C11 2.61875 10.325 2 9.5 2ZM7.25 5.4375C6.005 5.4375 5 6.35875 5 7.5H6.5C6.5 7.115 6.83 6.8125 7.25 6.8125C7.67 6.8125 8 7.115 8 7.5C8 7.885 6.5 9.755 6.5 10.9375C6.5 12.12 7.505 13 8.75 13C9.995 13 11 12.0787 11 10.9375H9.5C9.5 11.3225 9.17 11.625 8.75 11.625C8.33 11.625 8 11.3225 8 10.9375C8 10.4425 9.5 8.4075 9.5 7.5C9.5 6.38625 8.495 5.4375 7.25 5.4375Z" fill="#F8F8F8"/>
                                                </svg>
                                        </span> 
                                    </div>
                                </div>
                                <div class="d-flex mb-3">
                                    <div class="check">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                            <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#2DA9ED"/>
                                        </svg>
                                    </div>
                                    <div id="member-count" class="alliance-offers-third-section-card-second-div-txt"> 
                                        TRU DRS access for <span>50</span> enrolled traders 
                                    </div>
                                </div>
                                <div class="d-flex mb-3">
                                    <div class="check">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                            <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#2DA9ED"/>
                                        </svg>
                                    </div>
                                    <div class="alliance-offers-third-section-card-second-div-txt"> 
                                        Level 2 DRS Priority
                                        <span style="cursor: pointer;" class="d-inline-flex" data-bs-toggle="popover" data-bs-custom-class="custom-prime-popover" data-bs-title="DRS Priority Level" data-bs-content="Level 2 cases are handled with reasonable attention during high traffic.">
                                                <svg class="mb-auto" width="10" height="10" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                                    <circle cx="8" cy="8" r="8" fill="#D9D9D9"/>
                                                    <path d="M9.5 2C8.675 2 8 2.61875 8 3.375C8 4.13125 8.675 4.75 9.5 4.75C10.325 4.75 11 4.13125 11 3.375C11 2.61875 10.325 2 9.5 2ZM7.25 5.4375C6.005 5.4375 5 6.35875 5 7.5H6.5C6.5 7.115 6.83 6.8125 7.25 6.8125C7.67 6.8125 8 7.115 8 7.5C8 7.885 6.5 9.755 6.5 10.9375C6.5 12.12 7.505 13 8.75 13C9.995 13 11 12.0787 11 10.9375H9.5C9.5 11.3225 9.17 11.625 8.75 11.625C8.33 11.625 8 11.3225 8 10.9375C8 10.4425 9.5 8.4075 9.5 7.5C9.5 6.38625 8.495 5.4375 7.25 5.4375Z" fill="#F8F8F8"/>
                                                </svg>
                                        </span> 
                                    </div>
                                </div>
                                <div class="d-flex mb-3">
                                    <div class="check">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                            <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#2DA9ED"/>
                                        </svg>
                                    </div>
                                    <div id="member-count" class="alliance-offers-third-section-card-second-div-txt"> 
                                        Prime TRU membership for <span>50</span> enrolled traders 
                                    </div>
                                </div>  
                            </div>
                            <div class="d-flex mb-3">
                                <div class="alliance-offers-third-section-card-second-div-first-txt"> 
                                    For Your Traders
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="alliance-offers-third-section-card-second-div-txt"> 
                                Everything in Standard, plus:
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                        <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#2DA9ED"/>
                                    </svg>
                                </div>
                                <div class="alliance-offers-third-section-card-second-div-txt"> 
                                    First-in-line admission to exclusive seminar/webinar events 
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                        <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#2DA9ED"/>
                                    </svg>
                                </div>
                                <div class="alliance-offers-third-section-card-second-div-txt"> 
                                    2x TRU reward points 
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                        <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#2DA9ED"/>
                                    </svg>
                                </div>
                                <div class="alliance-offers-third-section-card-second-div-txt"> 
                                    15% Discount on all educational events and webinars
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4 alliance-offers-third-section-cards-padding">
                    <div class="alliance-offers-third-section-card-content" id="alliance-offers-third-section-card-pro">
                        <div class="alliance-offers-third-section-card-pro">
                            <div class="alliance-offers-third-section-card-title">
                                Pro
                            </div>
                            <p class="alliance-offers-third-section-card-description">
                                <i>
                                    Perfect for brokers or service providers managing high-volume disputes with top-tier support.
                                </i>
                            </p>
                            <div class="mt-auto" id="annual-price-pro">
                                <div id="pro-price" class="alliance-offers-third-section-card-price text-center mt-auto">
                                    $2,108<span>/year</span>
                                </div>

                                <button class="alliance-offers-third-section-card-btn-pro w-100" style="border: none;"  onclick="submit()">
                                    <div class="alliance-offers-third-section-card-btn-txt text-center">
                                        Get Started
                                    </div>
                                </button>
                            </div>
                        </div>
                        <div class="alliance-offers-third-section-card-second-div-pro">
                            <div class="alliance-offers-third-section-card-core-benifits-div">
                                <div class="d-flex mb-3">
                                    <div class="alliance-offers-third-section-card-second-div-first-txt"> 
                                        Core Benefits
                                    </div>
                                </div>
                                <div class="d-flex mb-3">
                                    <div class="check">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                            <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#3AD024"/>
                                        </svg>
                                    </div>
                                    <div class="alliance-offers-third-section-card-second-div-txt"> 
                                        Priority promotional campaigns and tailored brand visibility strategies across all TRU platforms
                                        <span style="cursor: pointer;" class="d-inline-flex" data-bs-toggle="popover" data-bs-custom-class="custom-pro-popover" data-bs-title="TRU Promotional Spaces" data-bs-content="Increase the reach of your branding and promotional campaigns on TradersUnited and CommuniTrade platforms. Contact marketing@tradersunited.org for ad arrangement. ">
                                                <svg class="mb-auto" width="10" height="10" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                                    <circle cx="8" cy="8" r="8" fill="#D9D9D9"/>
                                                    <path d="M9.5 2C8.675 2 8 2.61875 8 3.375C8 4.13125 8.675 4.75 9.5 4.75C10.325 4.75 11 4.13125 11 3.375C11 2.61875 10.325 2 9.5 2ZM7.25 5.4375C6.005 5.4375 5 6.35875 5 7.5H6.5C6.5 7.115 6.83 6.8125 7.25 6.8125C7.67 6.8125 8 7.115 8 7.5C8 7.885 6.5 9.755 6.5 10.9375C6.5 12.12 7.505 13 8.75 13C9.995 13 11 12.0787 11 10.9375H9.5C9.5 11.3225 9.17 11.625 8.75 11.625C8.33 11.625 8 11.3225 8 10.9375C8 10.4425 9.5 8.4075 9.5 7.5C9.5 6.38625 8.495 5.4375 7.25 5.4375Z" fill="#F8F8F8"/>
                                                </svg>
                                        </span> 
                                    </div>
                                </div>
                                <div class="d-flex mb-3">
                                    <div class="check">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                            <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#3AD024"/>
                                        </svg>
                                    </div>
                                    <div class="alliance-offers-third-section-card-second-div-txt"> 
                                        Customizable ad placements and monthly performance optimization consultations 
                                    </div>
                                </div>
                                <div class="d-flex mb-3">
                                    <div class="check">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                            <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#3AD024"/>
                                        </svg>
                                    </div>
                                    <div id="member-count" class="alliance-offers-third-section-card-second-div-txt"> 
                                        TRU DRS access for <span>50</span> enrolled traders 
                                    </div>
                                </div>
                                <div class="d-flex mb-3">
                                    <div class="check">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                            <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#3AD024"/>
                                        </svg>
                                    </div>
                                    <div class="alliance-offers-third-section-card-second-div-txt"> 
                                        Level 1 DRS Priority
                                        <span style="cursor: pointer;" class="d-inline-flex" data-bs-toggle="popover" data-bs-custom-class="custom-pro-popover" data-bs-title="DRS Priority Level" data-bs-content="Level 1 cases receive top priority and are fast-tracked for resolution.">
                                                <svg class="mb-auto" width="10" height="10" xmlns="http://www.w3.org/2000/svg"      width="16" height="16" viewBox="0 0 16 16" fill="none">
                                                    <circle cx="8" cy="8" r="8" fill="#D9D9D9"/>
                                                    <path d="M9.5 2C8.675 2 8 2.61875 8 3.375C8 4.13125 8.675 4.75 9.5 4.75C10.325 4.75 11 4.13125 11 3.375C11 2.61875 10.325 2 9.5 2ZM7.25 5.4375C6.005 5.4375 5 6.35875 5 7.5H6.5C6.5 7.115 6.83 6.8125 7.25 6.8125C7.67 6.8125 8 7.115 8 7.5C8 7.885 6.5 9.755 6.5 10.9375C6.5 12.12 7.505 13 8.75 13C9.995 13 11 12.0787 11 10.9375H9.5C9.5 11.3225 9.17 11.625 8.75 11.625C8.33 11.625 8 11.3225 8 10.9375C8 10.4425 9.5 8.4075 9.5 7.5C9.5 6.38625 8.495 5.4375 7.25 5.4375Z" fill="#F8F8F8"/>
                                                </svg>
                                        </span>
                                    </div>
                                </div>
                                <div class="d-flex mb-3">
                                    <div class="check">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                            <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#3AD024"/>
                                        </svg>
                                    </div>
                                    <div id="member-count" class="alliance-offers-third-section-card-second-div-txt"> 
                                        Pro TRU membership for <span>50</span> enrolled traders 
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="alliance-offers-third-section-card-second-div-first-txt"> 
                                    For Your Traders
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="alliance-offers-third-section-card-second-div-txt"> 
                                Everything in Prime, plus:
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                        <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#3AD024"/>
                                    </svg>
                                </div>
                                <div class="alliance-offers-third-section-card-second-div-txt"> 
                                    Leader Access in CommuniTrade 
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                        <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#3AD024"/>
                                    </svg>
                                </div>
                                <div class="alliance-offers-third-section-card-second-div-txt"> 
                                    3x TRU Reward points 
                                </div>
                            </div>
                            <div class="d-flex">
                                <div class="check">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                        <path d="M3.61732 7.16935L0.91889 4.34362L0 5.29908L3.61732 9.08705L11.3826 0.955461L10.4702 0L3.61732 7.16935Z" fill="#3AD024"/>
                                    </svg>
                                </div>
                                <div class="alliance-offers-third-section-card-second-div-txt"> 
                                    20% Discount on all educational events and webinars
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="alliance-offers-fourth-section" class="alliance-offers-fourth-section">
            <div class="alliance-offers-fourth-section-container row mx-auto">
                <div class="alliance-offers-fourth-section-first-div row">
                    <div class="alliance-offers-fourth-section-first-content d-flex col-12">
                        <div class="my-auto w-100 d-flex" style="flex-direction: column;">
                            <h2 class="alliance-offers-fourth-section-first-content-title my-3 text-center">
                                Be the Broker Every Trader Trusts
                            </h2>
                            <div class="alliance-offers-fourth-section-first-content-description mb-3 text-center">
                                Ready to provide fair, transparent, and quick dispute resolution to your traders? 
                            </div>
                            <div class="d-flex mx-auto">
                                <a class="btn-content" onclick="submit()">
                                    <span class="btn-title my-auto">Be a TRU Ally</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="about-nineth-section" class="about-nineth-section">
            <div class="about-nineth-section-container row mx-auto">
                <div class="about-nineth-section-first-div row">
                    <div class="about-nineth-section-first-content col-12 d-flex">
                        <div class="my-auto w-100">
                            <h2 class="alliance-offers-fifth-section-first-content-title mb-3 text-center">
                                Contact Us
                            </h2>
                            <div class="alliance-offers-fifth-section-first-content-description mb-5 text-center">
                                Let's talk about how TRU can help.
                            </div>
                            <form id="contactForm" class="row mx-auto">
                                <div class="col-12 mb-3">
                                    <label for="Company_name" class="form-label">Company name</label>
                                    <input type="text" class="form-control contact-us" id="Company_name" placeholder="Company Name">
                                </div>
                                <div class="col-12 col-md-6 mb-3">
                                    <label for="First_name" class="form-label">First name</label>
                                    <input type="text" class="form-control contact-us" id="First_name" placeholder="First Name">
                                </div>
                                <div class="col-12 col-md-6 mb-3">
                                    <label for="Last_name" class="form-label">Last name</label>
                                    <input type="text" class="form-control contact-us" id="Last_name" placeholder="Last Name">
                                </div>
                                <div class="col-12 mb-3">
                                    <label for="message" class="form-label">Your Message</label>
                                    <textarea class="form-control contact-us" placeholder="Leave a Message here" id="message"></textarea>
                                </div>
                                <div class="col-12 col-md-6 mb-3">
                                    <label for="Email_address" class="form-label">Email</label>
                                    <input type="email" class="form-control contact-us" id="Email_address" aria-describedby="emailHelp" placeholder="email@company.com">
                                </div>
                                <div class="col-12 col-md-6 mb-3">
                                    <label for="phone" class="form-label">Phone</label>
                                    <input type="tel" class="form-control contact-us" id="phone">
                                </div>
                                <div class="about-section-Btn-div col-12 d-flex">
                                    <button type="submit" class="btn-content mx-auto" id="Contact_us_submit_btn">
                                        <span class="btn-title my-auto">Send</span>
                                    </button>
                                </div>
                            </form>
                        </div>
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
@endsection

@section('additional-alliance-offers-script')

    <script>
        // Define price tiers for each division
        const priceTiers = {
            standard: {
                50: 528,
                100: 1032,
                500: 5040,
                1000: 9840,
                3000: 28800,
                5000: 46800,
                10000: 91200,
                20000: 177600,
                50000: 432000,
                100000: 840000
            },
            prime: {
                50: 1638,
                100: 3192,
                500: 15540,
                1000: 30240,
                3000: 88200,
                5000: 142800,
                10000: 277200,
                20000: 537600,
                50000: 1302000,
                100000: 2520000
            },
            pro: {
                50: 2108,
                100: 4092,
                500: 19840,
                1000: 38440,
                3000: 111600,
                5000: 179800,
                10000: 347200,
                20000: 669600,
                50000: 1612000,
                100000: 3100000
            }
        };
        function formatNumber(number) {
            return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        }
        function calculatePrice(members, division) {
            const tiers = Object.keys(priceTiers[division]).map(Number);
            let lowerTier = tiers[0];
            for (let i = 0; i < tiers.length; i++) {
                if (members >= tiers[i]) {
                    lowerTier = tiers[i];
                }
            }
            const lowerTierPrice = priceTiers[division][lowerTier];
            const pricePerMember = lowerTierPrice / lowerTier;
            return formatNumber(Math.round(pricePerMember * members));
        }
        function updateAll() {
            let members = parseInt(input.value, 10);
            if (members > 100000) {
                members = 100000;
                input.value = members;
            }
            const standardPrice = calculatePrice(members, 'standard');
            const primePrice = calculatePrice(members, 'prime');
            const proPrice = calculatePrice(members, 'pro');
            document.getElementById('standard-price').innerHTML = `$${standardPrice}<span>/year</span>`;
            document.getElementById('prime-price').innerHTML = `$${primePrice}<span>/year</span>`;
            document.getElementById('pro-price').innerHTML = `$${proPrice}<span>/year</span>`;
            document.querySelectorAll('#member-count span').forEach(span => {
                span.textContent = members;
            });
        }
        function handleBlur() {
            let members = parseInt(input.value, 10);
            if (members < 50 || isNaN(members)) {
                input.value = 50;
                document.getElementById('standard-price').innerHTML = `$${formatNumber(528)}<span>/year</span>`;
                document.getElementById('prime-price').innerHTML = `$${formatNumber(1638)}<span>/year</span>`;
                document.getElementById('pro-price').innerHTML = `$${formatNumber(2108)}<span>/year</span>`;
                document.querySelectorAll('#member-count span').forEach(span => {
                    span.textContent = 50;
                });
            }
        }
        const input = document.getElementById('member-value');
        input.addEventListener('input', updateAll);
        input.addEventListener('blur', handleBlur);
        input.addEventListener('input', function(event) {
            const value = event.target.value;
            event.target.value = value.replace(/[^0-9]/g, '');
        });
        updateAll();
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
            const contactForm = document.getElementById("contactForm");
            contactForm.addEventListener("submit", function (event) {
                event.preventDefault();
                submitForm();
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
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                },
                body: JSON.stringify({
                    company_name: CompanyName.value,
                    first_name: firstName.value,
                    last_name: lastName.value,
                    email: email.value,
                    phone: phone.value,
                    message: message.value,
                    subject: 0,
                    tracking_link: CurrentURL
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
                    imageUrl: "{{ asset ('assets/images/auth/error.webp') }}",
                    imageAlt: "Custom image"
                }).then(() => {
                    submitButton.disabled = false;
                    submitButton.innerHTML = "Send";
                });
            });
        }
        function submitForm() {
            const CurrentURL = window.location.href;
            const firstName = document.getElementById("First_name");
            const lastName = document.getElementById("Last_name");
            const CompanyName = document.getElementById("Company_name");
            const email = document.getElementById("Email_address");
            const phone = document.getElementById("phone");
            const message = document.getElementById("message");
            const submitButton = document.getElementById("Contact_us_submit_btn");
            submitButton.disabled = true;
            submitButton.innerHTML = "Loading...";
            fetch("/submit-form", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                },
                body: JSON.stringify({
                    company_name: CompanyName.value,
                    first_name: firstName.value,
                    last_name: lastName.value,
                    email: email.value,
                    phone: phone.value,
                    message: message.value, 
                    subject: 0,
                    tracking_link: CurrentURL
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
                    imageUrl: "{{ asset ('assets/images/auth/error.webp') }}",
                    imageAlt: "Custom image"
                }).then(() => {
                    submitButton.disabled = false;
                    submitButton.innerHTML = "Send";
                });

            });
        }
    </script>
@endsection 