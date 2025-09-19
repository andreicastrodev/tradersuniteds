
<style>
    .unity-gains {
        /* color: rgba(255, 255, 255, .7); */
        color: #fff;
        font-size: 16px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }

    .unity-gains-percentage {
        background: var(--Gradient-1, linear-gradient(90deg, #FFC400 -1.92%, #F17727 100%));
        background-clip: text;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;

        font-size: 72px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
 
    .days, .hours, .seconds {
        padding: 5px 10px;
        border-radius: 9999px;
        background: #fff;
    }

    .Sale-text {
        justify-content: center;
        font-size: 14px;
        font-style: normal;
        font-weight: 300;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        margin-bottom: 12px;
        padding: 10px;
        background: #E7AA2E;
        border-radius: 9999px;
        box-shadow: 0px 12px 24px 0px rgba(19, 19, 19, 0.1);
    }


    #toggleMyModal-3 .modal-dialog {
        --bs-modal-width: 800px;
    }


    #toggleMyModal-3 .modal-body {
        padding: 12px !important;
    }

    #toggleMyModal-3 .row {
        margin: 0px;
        padding: 0px;
    }


    #toggleMyModal-3 .modal-content  {
        background: #f7f7f7;
        padding: 0px !important; 
        border-radius: 24px;
    }

    #toggleMyModal-3 .text-modal {
        padding: 34px;
    }

    #toggleMyModal-3 .images-modal {
        padding: 24px;
        /* background: #131313; */
        border-radius: 24px;
        display: flex;
        flex-direction: column;
        background: rgba(0, 0, 0, 0.7);
    }

     .modal-body .form-label {
        color: #414141;
        font-size: 15px;
        font-style: normal;
        font-weight: 600;
        line-height: 24px;
        letter-spacing: 0.32px;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;  
    }

    .modal-body .form-control {
        border-radius: 10px;
        background: #F4F4F4;
        color: #131313;
        font-size: 14px;
        font-style: normal;
        font-weight: 400;
        line-height: 24px;
        letter-spacing: 0.32px;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto; 
    }
    @media (max-width: 1000px) {
        #toggleMyModal-3 .modal-dialog {
            --bs-modal-width: 500px;
        }

        #toggleMyModal-4 .modal-dialog {
            --bs-modal-width: 500px;
        }

        #toggleMyModal-3 .text-modal {
            padding: 12px;
        }

        #toggleMyModal-4 .text-modal {
            padding: 12px;
        }

    }
    @media (max-width: 500px) {
        .modal-content {
            padding: 0px !important;
        }
    }
</style>


<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="{{ asset ('assets/css/user/user_modal.css') }}">

<div class="modal show" id="toggleMyModal-4" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel">
    <div class="modal-dialog modal-dialog-centered modal-lg ">
        <div class="modal-content" style="padding: 0px !important;">
            <div class="modal-body" style="padding: 0px !important;">
                <div class="div w-100">
                    <div class="row modal-content-div" style=";background:white;border-radius: 0.5rem 0.5rem 0.5rem 0.5rem;">
                        <div class="col-12 col-lg-6 m-auto" style="padding:24px !important;">
                            <div class="modal-text-title">Be part of the TRU movement!</div>
                            <div class="modal-text-paragraph">
                                Don’t miss out on trading opportunities! Hurry and sign up to CommuniTrade for 
                                <span class="fw-bold">FREE</span>. 
                                <br>
                                <br>
                                <span class="fw-bold">Here’s what you get by being a CommuniTrade member:</span>
                            </div>
                            <ul>
                                <li class="mb-3 modal-content-txt ">
                                    Trading signals, market events, market insights, brokers review, and many more! 
                                </li>
                                <li class="mb-3 modal-content-txt">
                                    Unlimited access to TradeGeek— a comprehensive online trading education for traders of all experience.  
                                </li>
                                <li class="mb-3 modal-content-txt">
                                    Exclusive admission to TradersUnited events, including market watch, webinars, and live trading tutorials. 
                                </li>
                                <li class="mb-3 modal-content-txt">
                                    An interactive, insightful, and safe online trading community.
                                </li>
                            </ul>
                            <div class="d-flex w-100">
                                <a id="ModalCommunitrade" class="btn btn-modal-form-confirm m-auto" href="https://communitrade.tradersunited.org/">
                                    <svg class="spinner-modal" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M13.2264 2.71304C13.2264 2.09644 12.7997 1.65601 12.2024 1.65601C11.6051 1.65601 11.1357 2.09644 11.1357 2.71304V6.85308C11.1357 7.46968 11.6051 7.95416 12.2024 7.95416C12.7997 7.95416 13.2264 7.46968 13.2264 6.85308V2.71304ZM9.72785 7.33758L7.38119 3.99031C7.03985 3.50584 6.39985 3.41776 5.93052 3.7701C5.46119 4.12244 5.37585 4.78309 5.71719 5.26756L8.06385 8.61483C8.27718 8.92313 8.53318 9.05526 8.87452 9.05526C9.72785 9.05526 10.2399 8.04227 9.72785 7.33758ZM2.73058 10.6407C2.17591 10.4646 1.87725 9.84796 2.04791 9.2754C2.21858 8.70284 2.81592 8.39454 3.37058 8.57071L7.16792 9.84796C7.72259 10.0241 8.02125 10.6407 7.85059 11.2133C7.72259 11.6537 7.25325 11.962 6.82659 11.962C6.73876 11.962 6.69111 11.9413 6.6285 11.914C6.59986 11.9016 6.56809 11.8878 6.52792 11.8739L2.73058 10.6407ZM7.16792 15.4855C7.72259 15.3093 8.02125 14.6927 7.85059 14.1202C7.67992 13.5476 7.08259 13.2393 6.52792 13.4155L2.73058 14.6927C2.17591 14.8689 1.87725 15.4855 2.04791 16.058C2.17591 16.4985 2.60258 16.8068 3.02925 16.8068C3.15725 16.8068 3.24258 16.8068 3.37058 16.7627L7.16792 15.4855ZM9.51448 16.4985C9.98381 16.8508 10.0691 17.5115 9.72781 17.996L7.38115 21.3432C7.16781 21.6515 6.86915 21.7837 6.52782 21.7837C5.67448 21.7837 5.20515 20.7707 5.71715 20.066L8.06381 16.7187C8.40515 16.2342 9.04514 16.1461 9.51448 16.4985ZM13.2264 18.4804C13.2264 17.8638 12.7997 17.3794 12.2024 17.3794C11.6051 17.3794 11.1357 17.8638 11.1357 18.4804V22.5764C11.1357 23.193 11.6051 23.6775 12.2024 23.6775C12.7997 23.6775 13.2264 23.193 13.2264 22.5764V18.4804ZM16.3411 16.7187L18.6878 20.066C19.1998 20.7707 18.6878 21.7837 17.8345 21.7837C17.4931 21.7837 17.2371 21.6515 17.0238 21.3432L14.6771 17.996C14.3358 17.5115 14.4211 16.8508 14.8905 16.4985C15.3598 16.1461 15.9998 16.2342 16.3411 16.7187ZM22.3572 16.0581C22.5279 15.4855 22.2292 14.8689 21.6746 14.6927L17.8772 13.4155C17.3226 13.2393 16.7252 13.5476 16.5546 14.1202C16.3839 14.6927 16.6826 15.3093 17.2372 15.4855L21.0346 16.7627C21.1626 16.8068 21.2052 16.8068 21.3332 16.8068C21.7599 16.8068 22.2292 16.4985 22.3572 16.0581ZM16.5546 11.2133C16.3839 10.6407 16.6826 10.0241 17.2372 9.84797L21.0346 8.57072C21.5892 8.39455 22.1866 8.70285 22.3572 9.27541C22.5279 9.84797 22.2292 10.4646 21.6746 10.6407L17.8772 11.8739C17.8505 11.8831 17.8257 11.8923 17.8019 11.9011L17.8019 11.9011C17.7117 11.9345 17.6372 11.962 17.5359 11.962C17.1092 11.962 16.6826 11.6537 16.5546 11.2133ZM14.6773 7.33758C14.1653 8.04227 14.6346 9.05526 15.488 9.05526C15.8293 9.05526 16.128 8.92313 16.3413 8.61483L18.688 5.26756C19.0293 4.78309 18.944 4.12244 18.4746 3.7701C18.0053 3.41776 17.3653 3.50584 17.024 3.99031L14.6773 7.33758Z" fill="white"/>
                                    </svg>
                                    <div class="btn-text-modal">Be Part of the Movement</div>
                                </a>
                            </div>
                        </div>
                        <div class="d-none d-lg-flex col-lg-6" style="background: #FFCA5D;border-radius: 0px 0.5rem 0.5rem 0px;padding:24px !important;display: flex;flex-direction: column;">
                            <div class="d-flex w-100">
                                <button id="modal-communitrade-skip-btn" class="btn btn-modal-plan-skip ms-auto">Maybe Later</button>
                            </div>
                            <img class="m-auto d-flex"src="{{ asset ('assets/images/user/Communitrade/modal_image.webp') }}" alt="communiTrade" style="width: 100%"/>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="modal show" id="toggleMyModal-3" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel">
  <div class="modal-dialog modal-dialog-centered modal-lg ">
    <div class="modal-content">
      <div class="modal-body">
        <div class="row">
            <div class="col-12 col-lg-7 text-modal">
                <div class="modal-text-title">Upgrade your Membership</div>
                <div class="modal-text-paragraph">Experience trading resources and privileges like no other. Be a premium TRU member for as low as $12/year.</div>
                <div class="row modal-content-div mb-3">
                    <div class="mb-3 modal-content-txt fw-bold">
                        1. Top priority assistance from DRS live agent 
                    </div>
                    <div class="mb-3 modal-content-txt fw-bold">
                        2. Get a share up to 35% of TradersUnited profit 
                    </div>
                    <div class="mb-3 modal-content-txt fw-bold">
                        3. Redeem a full welcome bonus upon signing up to TRU broker-members 
                    </div>
                    <div class="mb-3 modal-content-txt fw-bold">
                        4. First-in-Line admission to exclusive seminar/webinar and events 
                    </div>
                    <div class="mb-3 modal-content-txt fw-bold">
                        5. Up to 3x Magnified TRU reward points 
                    </div>

                    <div class="mb-3 modal-content-txt fw-bold">
                        6. Up to 50% Discount on all TRU Educational Events and Webinars  
                    </div>
                </div>
                <div class="d-flex w-100">
                    <a id="ModalFormChoosePlan" class="btn btn-modal-form-confirm m-auto" href="/membership-plans">
                        <svg class="spinner-modal" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M13.2264 2.71304C13.2264 2.09644 12.7997 1.65601 12.2024 1.65601C11.6051 1.65601 11.1357 2.09644 11.1357 2.71304V6.85308C11.1357 7.46968 11.6051 7.95416 12.2024 7.95416C12.7997 7.95416 13.2264 7.46968 13.2264 6.85308V2.71304ZM9.72785 7.33758L7.38119 3.99031C7.03985 3.50584 6.39985 3.41776 5.93052 3.7701C5.46119 4.12244 5.37585 4.78309 5.71719 5.26756L8.06385 8.61483C8.27718 8.92313 8.53318 9.05526 8.87452 9.05526C9.72785 9.05526 10.2399 8.04227 9.72785 7.33758ZM2.73058 10.6407C2.17591 10.4646 1.87725 9.84796 2.04791 9.2754C2.21858 8.70284 2.81592 8.39454 3.37058 8.57071L7.16792 9.84796C7.72259 10.0241 8.02125 10.6407 7.85059 11.2133C7.72259 11.6537 7.25325 11.962 6.82659 11.962C6.73876 11.962 6.69111 11.9413 6.6285 11.914C6.59986 11.9016 6.56809 11.8878 6.52792 11.8739L2.73058 10.6407ZM7.16792 15.4855C7.72259 15.3093 8.02125 14.6927 7.85059 14.1202C7.67992 13.5476 7.08259 13.2393 6.52792 13.4155L2.73058 14.6927C2.17591 14.8689 1.87725 15.4855 2.04791 16.058C2.17591 16.4985 2.60258 16.8068 3.02925 16.8068C3.15725 16.8068 3.24258 16.8068 3.37058 16.7627L7.16792 15.4855ZM9.51448 16.4985C9.98381 16.8508 10.0691 17.5115 9.72781 17.996L7.38115 21.3432C7.16781 21.6515 6.86915 21.7837 6.52782 21.7837C5.67448 21.7837 5.20515 20.7707 5.71715 20.066L8.06381 16.7187C8.40515 16.2342 9.04514 16.1461 9.51448 16.4985ZM13.2264 18.4804C13.2264 17.8638 12.7997 17.3794 12.2024 17.3794C11.6051 17.3794 11.1357 17.8638 11.1357 18.4804V22.5764C11.1357 23.193 11.6051 23.6775 12.2024 23.6775C12.7997 23.6775 13.2264 23.193 13.2264 22.5764V18.4804ZM16.3411 16.7187L18.6878 20.066C19.1998 20.7707 18.6878 21.7837 17.8345 21.7837C17.4931 21.7837 17.2371 21.6515 17.0238 21.3432L14.6771 17.996C14.3358 17.5115 14.4211 16.8508 14.8905 16.4985C15.3598 16.1461 15.9998 16.2342 16.3411 16.7187ZM22.3572 16.0581C22.5279 15.4855 22.2292 14.8689 21.6746 14.6927L17.8772 13.4155C17.3226 13.2393 16.7252 13.5476 16.5546 14.1202C16.3839 14.6927 16.6826 15.3093 17.2372 15.4855L21.0346 16.7627C21.1626 16.8068 21.2052 16.8068 21.3332 16.8068C21.7599 16.8068 22.2292 16.4985 22.3572 16.0581ZM16.5546 11.2133C16.3839 10.6407 16.6826 10.0241 17.2372 9.84797L21.0346 8.57072C21.5892 8.39455 22.1866 8.70285 22.3572 9.27541C22.5279 9.84797 22.2292 10.4646 21.6746 10.6407L17.8772 11.8739C17.8505 11.8831 17.8257 11.8923 17.8019 11.9011L17.8019 11.9011C17.7117 11.9345 17.6372 11.962 17.5359 11.962C17.1092 11.962 16.6826 11.6537 16.5546 11.2133ZM14.6773 7.33758C14.1653 8.04227 14.6346 9.05526 15.488 9.05526C15.8293 9.05526 16.128 8.92313 16.3413 8.61483L18.688 5.26756C19.0293 4.78309 18.944 4.12244 18.4746 3.7701C18.0053 3.41776 17.3653 3.50584 17.024 3.99031L14.6773 7.33758Z" fill="white"/>
                        </svg>
                        <div class="btn-text-modal">Choose Membership Plan</div>
                    </a>
                </div>
            </div>
            <div class="d-none d-lg-block col-lg-5 images-modal">
                <div class="d-flex w-100">
                    <button id="modal-plan-skip-btn" class="btn btn-modal-plan-skip ms-auto">Maybe Later</button>
                </div>
                <div class="my-auto">
                    <img class="w-100" src="{{ asset ('assets/images/UG-images/fourth-section/fourth-section-img.webp') }}" alt="" >
                     <div class="unity-gains mt-3">Your Potential Share</div>
                     <div class="unity-gains-percentage text-center">93%</div>
                </div>
                <div class="mt-auto">
                    <div class="d-flex Sale-text">
                        <div id="membership-days" class="days my-auto fw-bold">
                            0
                        </div>
                        <div class=" my-auto ms-1 text-white">Days :</div>
                        <div id="membership-hours" class="hours my-auto ms-2 fw-bold">
                            0
                        </div>
                        <div class="my-auto ms-1 text-white">Hrs :</div>
                        <div id="membership-seconds" class="seconds my-auto ms-2 fw-bold">
                            0
                        </div>
                        <div class="my-auto ms-1 text-white">Secs</div>
                    </div>
                </div>
            </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal show" id="toggleMyModal-2" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel">
  <div class="modal-dialog modal-dialog-centered modal-lg ">
    <div class="modal-content">
      <div class="modal-body">
        <div class="div w-100">
            <div class="d-flex w-100">
                <button id="modal-skip-btn" class="btn btn-modal-form-skip ms-auto">skip</button>
            </div>
            <div class="modal-text-title">Complete Your Profile</div>
            <div class="modal-text-paragraph">Maximize  your TRU Membership benefits by completing your profile. {Data Privacy Link}</div>
            <div class="row modal-form-div">
                <div class="input-form my-3 row">
                    <label for="modal_displayed_name" class="form-label my-auto col-lg-5">Displayed Name</label>
                    <div class="col-lg-7">
                        <input type="text" class="form-control" id="modal_displayed_name" name="modal_displayed_name" placeholder="Displayed Name" value="{{ $userInfo->displayed_name }}">
                    </div> 
                </div>

                <div class="input-form my-3 row">
                    <label for="modal_first_name" class="form-label my-auto col-lg-5">First Name</label>
                    <div class="col-lg-7">
                        <input type="text" class="form-control" id="modal_first_name" name="modal_first_name" placeholder="First Name" value="{{ $userInfo->first_name }}">
                    </div>
                </div>

                <div class="input-form my-3 row">
                    <label for="modal_last_name" class="form-label my-auto col-lg-5">Last Name</label>
                    <div class="col-lg-7">
                        <input type="text" class="form-control" id="modal_last_name" name="modal_last_name" placeholder="Last Name" value="{{ $userInfo->last_name }}">
                    </div>
                </div>

                <div class="input-form my-3 row" id="phone_modal_div">
                    <label for="phone_modal" class="form-label my-auto col-lg-5">Phone Number</label>
                    <div class="col-lg-7">
                        <input type="tel" class="form-control" id="phone_modal" name="phone_modal" value="{{ $userInfo->phone_number }}">
                    </div>
                </div>

                <div class="input-form my-3 row">
                    <label for="trading_experience" class="form-label my-auto col-lg-5">Trading Experience</label>
                    <div class="col-lg-7">
                        <select class="form-select" id="trading_experience" name="trading_experience">
                            <option value="" selected disabled>Select Trading Experience</option>
                            <option value="1">Less than 1 Month</option>
                            <option value="2">1-3 Months</option>
                            <option value="3">3-6 Months</option>
                            <option value="4">6-12 Months</option>
                            <option value="5">2 Years</option>
                            <option value="6">3 Years</option>
                            <option value="7">4 Years</option>
                            <option value="8">5 Years</option>
                            <option value="9">More than 5 years</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="d-flex w-100">
                <button id="ModalFormSent" class="btn btn-modal-form-confirm m-auto">
                    <svg class="spinner-modal" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M13.2264 2.71304C13.2264 2.09644 12.7997 1.65601 12.2024 1.65601C11.6051 1.65601 11.1357 2.09644 11.1357 2.71304V6.85308C11.1357 7.46968 11.6051 7.95416 12.2024 7.95416C12.7997 7.95416 13.2264 7.46968 13.2264 6.85308V2.71304ZM9.72785 7.33758L7.38119 3.99031C7.03985 3.50584 6.39985 3.41776 5.93052 3.7701C5.46119 4.12244 5.37585 4.78309 5.71719 5.26756L8.06385 8.61483C8.27718 8.92313 8.53318 9.05526 8.87452 9.05526C9.72785 9.05526 10.2399 8.04227 9.72785 7.33758ZM2.73058 10.6407C2.17591 10.4646 1.87725 9.84796 2.04791 9.2754C2.21858 8.70284 2.81592 8.39454 3.37058 8.57071L7.16792 9.84796C7.72259 10.0241 8.02125 10.6407 7.85059 11.2133C7.72259 11.6537 7.25325 11.962 6.82659 11.962C6.73876 11.962 6.69111 11.9413 6.6285 11.914C6.59986 11.9016 6.56809 11.8878 6.52792 11.8739L2.73058 10.6407ZM7.16792 15.4855C7.72259 15.3093 8.02125 14.6927 7.85059 14.1202C7.67992 13.5476 7.08259 13.2393 6.52792 13.4155L2.73058 14.6927C2.17591 14.8689 1.87725 15.4855 2.04791 16.058C2.17591 16.4985 2.60258 16.8068 3.02925 16.8068C3.15725 16.8068 3.24258 16.8068 3.37058 16.7627L7.16792 15.4855ZM9.51448 16.4985C9.98381 16.8508 10.0691 17.5115 9.72781 17.996L7.38115 21.3432C7.16781 21.6515 6.86915 21.7837 6.52782 21.7837C5.67448 21.7837 5.20515 20.7707 5.71715 20.066L8.06381 16.7187C8.40515 16.2342 9.04514 16.1461 9.51448 16.4985ZM13.2264 18.4804C13.2264 17.8638 12.7997 17.3794 12.2024 17.3794C11.6051 17.3794 11.1357 17.8638 11.1357 18.4804V22.5764C11.1357 23.193 11.6051 23.6775 12.2024 23.6775C12.7997 23.6775 13.2264 23.193 13.2264 22.5764V18.4804ZM16.3411 16.7187L18.6878 20.066C19.1998 20.7707 18.6878 21.7837 17.8345 21.7837C17.4931 21.7837 17.2371 21.6515 17.0238 21.3432L14.6771 17.996C14.3358 17.5115 14.4211 16.8508 14.8905 16.4985C15.3598 16.1461 15.9998 16.2342 16.3411 16.7187ZM22.3572 16.0581C22.5279 15.4855 22.2292 14.8689 21.6746 14.6927L17.8772 13.4155C17.3226 13.2393 16.7252 13.5476 16.5546 14.1202C16.3839 14.6927 16.6826 15.3093 17.2372 15.4855L21.0346 16.7627C21.1626 16.8068 21.2052 16.8068 21.3332 16.8068C21.7599 16.8068 22.2292 16.4985 22.3572 16.0581ZM16.5546 11.2133C16.3839 10.6407 16.6826 10.0241 17.2372 9.84797L21.0346 8.57072C21.5892 8.39455 22.1866 8.70285 22.3572 9.27541C22.5279 9.84797 22.2292 10.4646 21.6746 10.6407L17.8772 11.8739C17.8505 11.8831 17.8257 11.8923 17.8019 11.9011L17.8019 11.9011C17.7117 11.9345 17.6372 11.962 17.5359 11.962C17.1092 11.962 16.6826 11.6537 16.5546 11.2133ZM14.6773 7.33758C14.1653 8.04227 14.6346 9.05526 15.488 9.05526C15.8293 9.05526 16.128 8.92313 16.3413 8.61483L18.688 5.26756C19.0293 4.78309 18.944 4.12244 18.4746 3.7701C18.0053 3.41776 17.3653 3.50584 17.024 3.99031L14.6773 7.33758Z" fill="white"/>
                    </svg>
                    <div class="btn-text-modal">Continue</div>
                </button>
            </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal show" id="toggleMyModal-1" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel">
  <div class="modal-dialog modal-dialog-centered modal-lg ">
    <div class="modal-content">
      <div class="modal-body">
        <div class="div w-100">
            <div class="modal-text-title">What drew you to be a TRU member?</div>
            <div class="modal-text-paragraph">We use this information to recommend features and services especially for you.</div>
            <div class="row">
                <div class="col-12 col-sm-6 col-lg-4 modal-content-item-div">
                    <div class="modal-content-item" id="1">
                        <div class="modal-content-item-img-div">
                            <img src="{{ asset ('assets/images/CT-images/landing-section/picture.webp') }}" alt="communiTrade" style="width: 100%"/>
                        </div>
                        <div class="modal-content-item-title text-center">Community</div>
                        <div class="modal-content-item-description text-center">Engage and learn from people with the same goals as you!</div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-4 modal-content-item-div">
                    <div class="modal-content-item" id="2">
                        <div class="modal-content-item-img-div">
                            <img src="{{ asset ('assets/images/Home-images/Third-section/third_card_2.webp') }}" alt="dispute-resolution-support" style="width: 100%"/>
                        </div>
                        <div class="modal-content-item-title text-center">Dispute Resolution</div>
                        <div class="modal-content-item-description text-center">Navigate the online trading scene with unshakable confidence!</div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-4 modal-content-item-div" >
                    <div class="modal-content-item"  id="3">
                        <div class="modal-content-item-img-div">
                            <img src="{{ asset ('assets/images/RPP-images/third-section/third-section-img.webp') }}" alt="communiTrade" style="width: 100%"/>
                        </div>
                        <div class="modal-content-item-title text-center">Trading Education</div>
                        <div class="modal-content-item-description text-center">Imparts vital skills for fostering informed investment decisions.</div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-4 modal-content-item-div">
                    <div class="modal-content-item"  id="4">
                        <div class="modal-content-item-img-div">
                            <img src="{{ asset ('assets/images/UG-images/landing-img.webp') }}" alt="communiTrade" style="width: 100%"/>
                        </div>
                        <div class="modal-content-item-title text-center">Profit Sharing Program</div>
                        <div class="modal-content-item-description text-center">Reward efforts, not just acknowledge them.</div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-4 modal-content-item-div">
                    <div class="modal-content-item"  id="5">
                        <div class="modal-content-item-img-div">
                            <img src="{{ asset ('assets/images/Home-images/fourth-section/fourth_card-2.webp') }}" alt="dispute-resolution-support" style="width: 100%"/>
                        </div>
                        <div class="modal-content-item-title text-center">Membership rewards</div>
                        <div class="modal-content-item-description text-center">Navigate the online trading scene with unshakable confidence!</div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-4 modal-content-item-div">
                    <div class="modal-content-item"  id="6">
                        <div class="modal-content-item-img-div">
                            <img src="{{ asset ('assets/images/about-images/landing-img.webp') }}" alt="communiTrade" style="width: 100%"/>
                        </div>
                        <div class="modal-content-item-title text-center">Affiliate Program</div>
                        <div class="modal-content-item-description text-center">Imparts vital skills for fostering informed investment decisions.</div>
                    </div>
                </div>
            </div>
            <div class="d-flex w-100">
                <button id="continueButton" class="btn btn-modal-category-confirm d-none m-auto">
                    <svg class="spinner-modal" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M13.2264 2.71304C13.2264 2.09644 12.7997 1.65601 12.2024 1.65601C11.6051 1.65601 11.1357 2.09644 11.1357 2.71304V6.85308C11.1357 7.46968 11.6051 7.95416 12.2024 7.95416C12.7997 7.95416 13.2264 7.46968 13.2264 6.85308V2.71304ZM9.72785 7.33758L7.38119 3.99031C7.03985 3.50584 6.39985 3.41776 5.93052 3.7701C5.46119 4.12244 5.37585 4.78309 5.71719 5.26756L8.06385 8.61483C8.27718 8.92313 8.53318 9.05526 8.87452 9.05526C9.72785 9.05526 10.2399 8.04227 9.72785 7.33758ZM2.73058 10.6407C2.17591 10.4646 1.87725 9.84796 2.04791 9.2754C2.21858 8.70284 2.81592 8.39454 3.37058 8.57071L7.16792 9.84796C7.72259 10.0241 8.02125 10.6407 7.85059 11.2133C7.72259 11.6537 7.25325 11.962 6.82659 11.962C6.73876 11.962 6.69111 11.9413 6.6285 11.914C6.59986 11.9016 6.56809 11.8878 6.52792 11.8739L2.73058 10.6407ZM7.16792 15.4855C7.72259 15.3093 8.02125 14.6927 7.85059 14.1202C7.67992 13.5476 7.08259 13.2393 6.52792 13.4155L2.73058 14.6927C2.17591 14.8689 1.87725 15.4855 2.04791 16.058C2.17591 16.4985 2.60258 16.8068 3.02925 16.8068C3.15725 16.8068 3.24258 16.8068 3.37058 16.7627L7.16792 15.4855ZM9.51448 16.4985C9.98381 16.8508 10.0691 17.5115 9.72781 17.996L7.38115 21.3432C7.16781 21.6515 6.86915 21.7837 6.52782 21.7837C5.67448 21.7837 5.20515 20.7707 5.71715 20.066L8.06381 16.7187C8.40515 16.2342 9.04514 16.1461 9.51448 16.4985ZM13.2264 18.4804C13.2264 17.8638 12.7997 17.3794 12.2024 17.3794C11.6051 17.3794 11.1357 17.8638 11.1357 18.4804V22.5764C11.1357 23.193 11.6051 23.6775 12.2024 23.6775C12.7997 23.6775 13.2264 23.193 13.2264 22.5764V18.4804ZM16.3411 16.7187L18.6878 20.066C19.1998 20.7707 18.6878 21.7837 17.8345 21.7837C17.4931 21.7837 17.2371 21.6515 17.0238 21.3432L14.6771 17.996C14.3358 17.5115 14.4211 16.8508 14.8905 16.4985C15.3598 16.1461 15.9998 16.2342 16.3411 16.7187ZM22.3572 16.0581C22.5279 15.4855 22.2292 14.8689 21.6746 14.6927L17.8772 13.4155C17.3226 13.2393 16.7252 13.5476 16.5546 14.1202C16.3839 14.6927 16.6826 15.3093 17.2372 15.4855L21.0346 16.7627C21.1626 16.8068 21.2052 16.8068 21.3332 16.8068C21.7599 16.8068 22.2292 16.4985 22.3572 16.0581ZM16.5546 11.2133C16.3839 10.6407 16.6826 10.0241 17.2372 9.84797L21.0346 8.57072C21.5892 8.39455 22.1866 8.70285 22.3572 9.27541C22.5279 9.84797 22.2292 10.4646 21.6746 10.6407L17.8772 11.8739C17.8505 11.8831 17.8257 11.8923 17.8019 11.9011L17.8019 11.9011C17.7117 11.9345 17.6372 11.962 17.5359 11.962C17.1092 11.962 16.6826 11.6537 16.5546 11.2133ZM14.6773 7.33758C14.1653 8.04227 14.6346 9.05526 15.488 9.05526C15.8293 9.05526 16.128 8.92313 16.3413 8.61483L18.688 5.26756C19.0293 4.78309 18.944 4.12244 18.4746 3.7701C18.0053 3.41776 17.3653 3.50584 17.024 3.99031L14.6773 7.33758Z" fill="white"/>
                    </svg>
                    <div class="btn-text-modal">Continue</div>
                </button>
            </div>
            <!-- <div>{{$user->survey_category}}</div>
            <div>{{$user->Profile_skip}}</div> -->
        </div>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@20.0.5/build/js/intlTelInput.min.js"></script>
<script>
    
    document.addEventListener("DOMContentLoaded", function() {    
        countdown();

        const myModal = new bootstrap.Modal(document.getElementById('toggleMyModal-1'));
        const myModal_2 = new bootstrap.Modal(document.getElementById('toggleMyModal-2'));
        const myModal_3 = new bootstrap.Modal(document.getElementById('toggleMyModal-3'));
        const myModal_4 = new bootstrap.Modal(document.getElementById('toggleMyModal-4'));
        // const myModal_5 = new bootstrap.Modal(document.getElementById('toggleMyModal-5'));
        const modalContentItems = document.querySelectorAll('.modal-content-item');
        const modalSkip = document.getElementById('modal-skip-btn');
        const modalPlanSkip = document.getElementById('modal-plan-skip-btn');
        const modalCommunitrade = document.getElementById('ModalCommunitrade');
        const modalCommunitradeSkip = document.getElementById('modal-communitrade-skip-btn');
        const modalPlanSkip_Confirm = document.getElementById('ModalFormChoosePlan');
        const modalSentInformation = document.getElementById('ModalFormSent');
        const continueButton = document.getElementById('continueButton');

        modalPlanSkip.addEventListener('click', function() {
            myModal_3.hide();
            localStorage.setItem('lastModalShownAt', 1);

            @if(!isset($UserCircle['user_id']))
                myModal_4.show();
                localStorage.setItem('CommunitradeModal', 0);
            @endif
        });

        modalPlanSkip_Confirm.addEventListener('click', function() {
            myModal_3.hide();
            localStorage.setItem('lastModalShownAt', 1);

            @if(!isset($UserCircle['user_id']))
                myModal_4.show();
                localStorage.setItem('CommunitradeModal', 0);
            @endif
        });

        modalCommunitrade.addEventListener('click', function() {
            myModal_4.hide();
            localStorage.setItem('CommunitradeModal', 1);
        });

        modalCommunitradeSkip.addEventListener('click', function() {
            myModal_4.hide();
            localStorage.setItem('CommunitradeModal', 1);
        });




        modalContentItems.forEach(item => {
            item.addEventListener('click', () => {
            modalContentItems.forEach(item => {
                item.classList.remove('active-modal-item');
            });
            item.classList.add('active-modal-item');
            document.getElementById('continueButton').classList.remove('d-none');
            });
        });

        continueButton.addEventListener('click', () => {

            document.querySelector('.btn-modal-category-confirm').disabled = true;
            document.querySelector('.spinner-modal').style.display = 'block';
            document.querySelector('.btn-text-modal').style.display = 'none';

            modalContentItems.forEach(item => {

                if (item.classList.contains('active-modal-item')) {

                    const activeItemId = item.id;

                    fetch(`/user_survey/${activeItemId}`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(data => {

                        if (data == 0) {
                            myModal.hide();
                            myModal_2.show();

                            document.querySelector('.btn-modal-category-confirm').disabled = false;
                            document.querySelector('.spinner-modal').style.display = 'none';
                            document.querySelector('.btn-text-modal').style.display = 'block';
                        }
                    })
                    .catch(error => {
                        alert('Something Went Wrong. Please Try Again Later');
                        window.location.reload();
                    });


                }
            });

        });

        modalSkip.addEventListener('click', () => {
            
            fetch('/user_short_information_update_skip', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data == 0) {
                    myModal_2.hide();
                    
                }
            })
            .catch(error => {
                alert('Something Went Wrong. Please Try Again Later');
            });

        });


        @php
            $phone_code = !empty($userInfo->phone_code) ? $userInfo->phone_code : 'auto';
        @endphp

        const phoneInputModal = document.querySelector("#phone_modal");
        const iti_modal = window.intlTelInput(phoneInputModal, {
            utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@20.0.5/build/js/utils.js",
            initialCountry: '{{ $phone_code }}',
            formatAsYouType: true,
            geoIpLookup: callback => {
                fetch("https://ipapi.co/json")
                .then(res => res.json())
                .then(data => callback(data.country_code))
                .catch(() => callback("us"));
            },
        });  

        const errorMap = ["Invalid number", "Invalid country code", "Too short", "Too long", "Invalid number"];
        phoneInputModal.addEventListener("input", function(event) {
            reset();
            if (!phoneInputModal.value.trim()) {
                showError("Required");
                phoneInputModal.classList.add("is-invalid"); 
            } else if (iti_modal.isValidNumber()) {

                phoneInputModal.classList.add("is-valid"); 
            } else {
                const errorCode = iti_modal.getValidationError();
                const msg = errorMap[errorCode] || "Invalid number";
                showError(msg);
                phoneInputModal.classList.add("is-invalid"); 
            }
        });
        const reset = () => {
            phoneInputModal.classList.remove("error");
            phoneInputModal.classList.remove("is-valid", "is-invalid");
        };
        const showError = (msg) => {
            phoneInputModal.classList.add("is-invalid");
        };
        phoneInputModal.addEventListener('countrychange', () => {
            phoneInputModal.value = '';
            phoneInputModal.classList.remove("is-valid", "is-invalid");
        });
        
        modalSentInformation.addEventListener('click', () => {

            const modal_display_name_value = document.getElementById('modal_displayed_name');
            const modal_first_name_value = document.getElementById('modal_first_name');
            const modal_last_name_value = document.getElementById('modal_last_name');
            const trading_experience_value = document.getElementById('trading_experience').value;

            const itiFlagElement = document.querySelector("#phone_modal_div .iti__flag");
            const classList = itiFlagElement.className.split(' ');
            const lastClass = classList[classList.length - 1];
            const countryCode_modal = lastClass.substring(lastClass.length - 2);

            if (!modal_display_name_value.value.trim()) {
                modal_display_name_value.classList.add("is-invalid");
                modal_display_name_value.classList.remove("is-valid");
                return;
            } else {
                modal_display_name_value.classList.remove("is-invalid");
                modal_display_name_value.classList.add("is-valid");
            }

            if (!modal_first_name_value.value.trim()) {
                modal_first_name_value.classList.add("is-invalid");
                modal_first_name_value.classList.remove("is-valid");
                return;
            } else {
                modal_first_name_value.classList.remove("is-invalid");
                modal_first_name_value.classList.add("is-valid");
            }

            if (!modal_last_name_value.value.trim()) {
                modal_last_name_value.classList.add("is-invalid");
                modal_last_name_value.classList.remove("is-valid");
                return;
            } else {
                modal_last_name_value.classList.remove("is-invalid");
                modal_last_name_value.classList.add("is-valid");
            }

            if (!trading_experience_value) {
                document.getElementById('trading_experience').classList.add("is-invalid");
                return;
            } else {
                document.getElementById('trading_experience').classList.remove("is-invalid");
            }


            reset();
            if (!phoneInputModal.value.trim()) {
                showError("Required");
                phoneInputModal.classList.add("is-invalid"); 
                phoneInputModal.focus();
                return;
            } else if (!iti_modal.isValidNumber()) {
                const errorCode = iti_modal.getValidationError();
                const msg = errorMap[errorCode] || "Invalid number";
                showError(msg);
                phoneInputModal.classList.add("is-invalid"); 
                phoneInputModal.focus();
                return;
            }

            document.querySelector('.btn-modal-form-confirm').disabled = true;
            document.getElementById('modal-skip-btn').disabled = true;
            document.querySelector('.spinner-modal').style.display = 'block';
            document.querySelector('.btn-text-modal').style.display = 'none';

            let formData = new FormData();
            formData.append('displayed_name', modal_display_name_value.value);
            formData.append('first_name', modal_first_name_value.value);
            formData.append('last_name', modal_last_name_value.value);
            formData.append('phone_code', countryCode_modal);
            formData.append('phone_number', phone_modal.value);
            formData.append('trading_experience', trading_experience_value);

            fetch('/user_short_information_update', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data == 0) {
                    window.location.reload();
                }
            })
            .catch(error => {
                alert('Something Went Wrong. Please Try Again Later');
            });

        });

        const trading_experience_value = "{{ $userInfo->trading_experience }}";
        const trading_experience_select = document.getElementById('trading_experience');

        for (let i = 0; i < trading_experience_select.options.length; i++) {
            if (trading_experience_select.options[i].value === trading_experience_value) {
                trading_experience_select.options[i].setAttribute('selected', 'selected');
                break; 
            }
        }

        @php
            $survey_category = $user->survey_category;
        @endphp

        @if ($survey_category == 0)
            myModal.show();
            return;
        @else
            myModal.hide();
        @endif

        @php
            $Profile_skip = $user->Profile_skip;
        @endphp

        @if ($Profile_skip == 0)
            myModal_2.show();
        @else
            myModal_2.hide();
        @endif

        @if($showModal)

            myModal_3.show();
            localStorage.setItem('lastModalShownAt', 0);
        @else
            var lastModalShownAt = localStorage.getItem('lastModalShownAt');
            if (lastModalShownAt !== '0') {
                
                myModal_3.hide();
            } else {
                myModal_3.show();
            }
            var CommunitradeModal = localStorage.getItem('CommunitradeModal');
            if (CommunitradeModal !== '0') {
                myModal_4.hide();
            } else {
                @if(!isset($UserCircle['user_id']))
                    myModal_4.show();
                    localStorage.setItem('CommunitradeModal', 0);
                @endif
            }
        @endif

    });

    function countdown() {
        const countDownDate = new Date("Sep 30, 2024 00:00:00").getTime();
        const x = setInterval(function() {
            const now = new Date().getTime();
            const distance = countDownDate - now;
            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            document.getElementById("membership-days").innerHTML = days;
            document.getElementById("membership-hours").innerHTML = hours;
            document.getElementById("membership-seconds").innerHTML = seconds;

            if (distance < 0) {
                clearInterval(x);
                document.getElementById("membership-days").innerHTML = "0";
                document.getElementById("membership-hours").innerHTML = "0";
                document.getElementById("membership-seconds").innerHTML = "0";
            }

        }, 1000);
    }

    

</script>

