@extends('header.subpage') 
@section('additional-head-content')
<link rel="preload" as="image" href="{{ asset ('assets/images/RPP-images/landing-section/landing-page-img.webp') }}">
@include('pages.components.pages.dispute_css')
<style>
    .ct-sixth-section-show-more{cursor:pointer;}.faq-profiles{border-radius:60px;}.sign-up-input-btn{border:none}.btn-get-started,.sign-up-input-btn{font-weight:700;color:#fff;text-align:center}.spinner{display:none;animation:1s linear infinite spin}.rpp-landing-section-first-content-title{text-align:center}@media (min-width:768px){.rpp-landing-section-first-content-title{text-align:start}}@keyframes spin{0%{transform:rotate(0)}100%{transform:rotate(360deg)}}.swal2-title{padding:0 1em!important;font-weight:700}.swal2-footer,.swal2-html-container{font-weight:400}.swal2-cancel,.swal2-confirm{border:none;border-radius:64px!important;background-color:#1681c2!important;background:#1681c2;color:#fff;text-align:center;font-size:15px!important;font-weight:700;box-shadow:none}.swal2-cancel:hover:not(:disabled),.swal2-confirm:hover:not(:disabled){background-color:#9ad9ff!important;color:#fff}.swal2-cancel:focus:not(:disabled),.swal2-confirm:focus:not(:disabled){background-color:#1681c2!important;color:#fff;border:2px solid #1681c2;box-shadow:none}

    .email-input-section {
        margin-bottom: 24px;
    }
    .email-input-div {
        border-radius: 32px;
        display: flex;
        padding: 6px 0 6px 10px;
        align-items: center;
        position: relative;
        padding: 4px;
        padding-left: 12px;
        background: #fff;
        border: 1px solid #E5E5E5;
        gap: 12px;
        max-width: 425px;
    }
    .landing-section-email-input {
        box-shadow: none !important;
        border: none !important;
        color: #414141;
        font-size: 16px !important;
        font-weight: 500 !important;
    }

    @media (max-width: 600px) {
        .email-input-div {
            background: none;
            display: block;
            border: none !important;
            padding: 0px;
            margin: auto;
        }
    }

    @media (max-width: 600px) {
        .landing-section-email-input {
            background: #fff !important;
            width: 100%;
            border-radius: 16px;
            padding: 12px 16px;
            border: 2px solid #f3f3f3 !important;
            margin-bottom: 12px;
        }
    }

    @media (max-width: 600px) {
        .Be_a_TRU {
            width: 100%;
        }
    }
    </style>
@endsection 
@section('content')
        <div class="main">
        <section id="rpp-landing-section" class="rpp-landing-section">
            <div class="rpp-landing-section-container row mx-auto">
                <div class="rpp-landing-section-first-div row">
                    <div class="rpp-landing-section-first-content d-flex col-12 col-md-6">
                        <div class="m-auto rpp-landing-section-first-content-txt d-flex">
                            <h1 class="rpp-landing-section-first-content-title">
                                Dispute Resolution System
                            </h1>
                            <h2 class="rpp-landing-section-first-content-description">
                                Resolve, Recover, Realize
                            </h2>
                            @guest
                            {{-- <div class="email-input-section">
                                <div class="email-input-div">
                                    <input type="text" class="form-control landing-section-email-input" id="landing-email" aria-describedby="emailHelp" placeholder="Enter your Email">
                                    <button class="save-email-button sign-up-input-btn Be_a_TRU d-flex" onclick="saveEmail()">
                                        <img loading="lazy" decoding="async" class="spinner m-auto" height="24" width="24" src="{{ asset ('assets/images/Home-images/landing-section/spinner.webp') }}?v=1.0.8" title="Loading spinner for waiting of response" alt="spinner">
                                        <span class="save-email-button-txt m-auto sign-up-input-btn-txt">Sign Up for FREE</span>
                                    </button>
                                </div>
                            </div> --}}

                            <style>

                            </style>


                            <div class="email-input-section">
                                <div class="email-input-div">
                                    <input type="text" class="form-control landing-section-email-input" id="landing-email" aria-describedby="emailHelp" placeholder="Enter your Email Address">
                                    <button class="save-email-button Be_a_TRU d-flex" onclick="saveEmail()">
                                        <img loading="lazy" decoding="async" class="spinner m-auto" height="24" width="24" src="http://localhost:8000/assets/images/Home-images/landing-section/spinner.webp?v=1.0.8" title="Loading spinner for waiting of response" alt="spinner">
                                        <span class="save-email-button-txt m-auto">Sign&nbsp;Up&nbsp;for&nbsp;FREE</span>
                                    </button>
                                </div>
                            </div>
                            @else
                            {{-- <div class="mb-3 px-2 d-flex">
                                <a class="btn-content" href="/register">
                                    @if(!empty($communityInfo))
                                        <span class="btn-title text-center my-auto">
                                            Hi {{ $communityInfo['first_name'] }} {{ $communityInfo['last_name'] }}, Explore your TRU Dashboard
                                        </span>
                                    @else
                                        <span class="btn-title text-center my-auto">
                                            Hi Guest, Explore your TRU Dashboard
                                        </span>
                                    @endif
                                </a>
                            </div> --}}
                            @endguest
                        </div>
                    </div>
                    <div class="rpp-landing-section-second-content d-flex col-12 col-md-6">
                        <div class="mx-auto mt-auto">
                            <div class="rpp-landing-section-first-content-img">
                                <img title="Systematic Dispute Resolution Approach" alt="An illustration of a man using a magnifying glass to analyze a set of trading data" fetchpriority="high" decoding="async" src="{{ asset ('assets/images/RPP-images/landing-section/landing-page-img.webp') }}" width="350" height="252" style="height:100%;width:100%;" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="rpp-second-section" class="rpp-second-section">
            <div class="rpp-second-section-container row mx-auto">
                <div class="rpp-second-section-first-div row">
                    <div class="rpp-second-section-first-content d-flex col-12 col-sm-7">
                        <div class="m-auto">
                            <h2 class="rpp-second-section-first-content-title my-3">
                                Every Trader Deserves a Reliable Support
                            </h2>
                            <p class="rpp-second-section-first-content-description my-3">
                                TradersUnited dedicates 10% of its profit for continuous and effective operation of the Dispute Resolution System. This dedicated trader-centric service aims to support and resolve disputes against unscrupulous brokers and service providers.
                            </p>
                        </div>
                    </div>

                    <div class="rpp-section-second-content d-flex col-12 col-sm-5">
                        <div class="m-auto">
                            <div class="rpp-second-section-content-img">
                                <svg xmlns="http://www.w3.org/2000/svg" width="196" height="349" viewBox="0 0 196 349" fill="none" class="circle-blue">
                                    <path d="M169.326 26.2806C82.9894 34.3071 19.5068 110.803 27.5333 197.14C32.6998 252.712 66.2336 298.815 112.5 322.475" stroke="url(#paint0_linear_570_2600)" stroke-width="52" stroke-linecap="round" />
                                    <defs>
                                        <linearGradient id="paint0_linear_570_2600" x1="108.531" y1="4.31384" x2="48" y2="353" gradientUnits="userSpaceOnUse">
                                            <stop stop-color="#9AD9FF" />
                                            <stop offset="1" stop-color="#1681C2" />
                                        </linearGradient>
                                    </defs>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="337" height="254" viewBox="0 0 337 254" fill="none" class="circle-green">
                                    <path d="M20.3213 103.679C60.9703 27.0886 156.011 -2.04743 232.602 38.6016C303.652 76.3104 333.865 160.827 305.413 234" stroke="url(#paint0_linear_570_2599)" stroke-width="40" stroke-linecap="round" />
                                    <defs>
                                        <linearGradient id="paint0_linear_570_2599" x1="314.5" y1="221.5" x2="196" y2="29.0001" gradientUnits="userSpaceOnUse">
                                            <stop stop-color="#8ECB86" />
                                            <stop offset="1" stop-color="#569E4C" />
                                        </linearGradient>
                                    </defs>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="320" height="320" viewBox="0 0 314 314" fill="none" class="circle-yellow">
                                    <defs>
                                        <linearGradient id="paint0_linear_1_6105" x1="174.913" y1="270.165" x2="245.523" y2="163.17" gradientUnits="userSpaceOnUse">
                                            <stop stop-color="#FFC501" />
                                            <stop offset="1" stop-color="#B17B0D" />
                                        </linearGradient>
                                    </defs>
                                    <path d="M157 2
                                a 155 155 0 0 1 0 310
                                a 155 155 0 0 1 0 -310" stroke="url(#paint0_linear_1_6105)" stroke-width="28" stroke-linecap="round" />
                                </svg>

                                <svg width="105" height="119" viewBox="0 0 105 119" fill="none" xmlns="http://www.w3.org/2000/svg" class="circle-logo">
                                    <path d="M91.8546 96.921C80.9886 106.983 67.9323 114.369 53.7262 118.502C52.6987 118.801 51.6072 118.801 50.5797 118.502C36.3737 114.369 23.3174 106.983 12.4514 96.921C8.48268 93.0905 5.3329 88.4943 3.19279 83.4109C1.05267 78.3275 -0.0332312 72.8626 0.000838574 67.3472L0.52586 20.0491C0.528688 19.539 0.6886 19.0422 0.983842 18.6262C1.27908 18.2102 1.69532 17.8953 2.17593 17.7242L51.3029 0.149914C51.8521 -0.0499714 52.4541 -0.0499714 53.0032 0.149914L102.13 17.7242C102.611 17.8953 103.027 18.2102 103.322 18.6262C103.617 19.0422 103.777 19.539 103.78 20.0491L104.305 67.4222C104.336 72.9261 103.249 78.3789 101.109 83.4498C98.9685 88.5206 95.8201 93.1038 91.8546 96.921Z"
                                    fill="#131313" />
                                    <path d="M18.872 43.8H28.412C36.224 43.8 40.328 48.228 40.328 56.4C40.328 64.572 36.224 69 28.412 69H18.872V43.8ZM24.272 64.32H27.872C32.948 64.32 34.82 62.016 34.82 56.4C34.82 50.784 32.948 48.48 27.872 48.48H24.272V64.32ZM63.5685 69H58.2405L53.4525 60.612H48.9165V69H43.5165V43.8H53.7045C60.1485 43.8 63.3165 47.04 63.3165 52.224C63.3165 55.932 61.6965 58.632 58.2765 59.892L63.5685 69ZM48.9165 48.48V55.932H53.5245C56.4045 55.932 57.7725 54.528 57.7725 52.224C57.7725 49.884 56.4045 48.48 53.5245 48.48H48.9165ZM75.8839 69.36C69.3679 69.36 65.3359 66.228 65.3359 60.756H70.9159C71.0239 63.204 72.6439 64.896 75.9199 64.896C78.7999 64.896 80.3839 63.672 80.3839 61.62C80.3839 59.928 79.2679 59.028 76.9639 58.596L73.3279 57.912C68.8279 57.012 66.0199 54.96 66.0199 50.748C66.0199 46.032 69.7639 43.476 75.5599 43.476C81.4999 43.476 85.4239 46.212 85.4239 51.216H79.8799C79.9159 49.056 78.2239 47.94 75.6319 47.94C72.9319 47.94 71.6719 49.236 71.6719 50.964C71.6719 52.296 72.4999 53.34 74.5519 53.736L77.9359 54.384C83.7319 55.5 86.1079 57.696 86.1079 61.584C86.1079 64.176 85.1719 66.12 83.2999 67.416C81.3919 68.712 78.9439 69.36 75.8839 69.36Z"
                                    fill="white" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="rpp-second-section-third-content row d-flex col-12">
                        <div class="col-12 col-md-4 p-2">
                            <div class="rpp-second-section-graph-1" data-aos="flip-up" data-aos-duration="1000" data-bs-placement="right" data-bs-custom-class="closed-case-popover" data-bs-toggle="popover" data-bs-trigger="hover focus" data-bs-title="Closed" data-bs-content='Disputes marked as "Closed" have been successfully accommodated and resolved.'>
                                <svg xmlns="http://www.w3.org/2000/svg" width="31" height="36" viewBox="0 0 31 36" fill="none">
                                    <path opacity="0.48" d="M25.2864 0.75H5.33483C2.39563 0.75 0.0129395 3.13269 0.0129395 6.07189V29.9281C0.0129395 32.8673 2.39563 35.25 5.33483 35.25H25.2864C28.2256 35.25 30.6083 32.8673 30.6083 29.9281V6.07189C30.6083 3.13269 28.2256 0.75 25.2864 0.75Z"
                                    fill="white" />
                                    <path d="M11.5571 24.5105C11.5299 24.906 11.3536 25.2764 11.0638 25.5469C10.7741 25.8174 10.3924 25.9679 9.99598 25.9679C9.59956 25.9679 9.2179 25.8174 8.92813 25.5469C8.63835 25.2764 8.46205 24.906 8.43484 24.5105V18.48C8.42012 18.2659 8.44956 18.0512 8.52135 17.849C8.59313 17.6468 8.70573 17.4615 8.85214 17.3047C8.99854 17.1479 9.17563 17.0229 9.37241 16.9374C9.56918 16.8519 9.78144 16.8077 9.99598 16.8077C10.2105 16.8077 10.4228 16.8519 10.6196 16.9374C10.8163 17.0229 10.9934 17.1479 11.1398 17.3047C11.2862 17.4615 11.3988 17.6468 11.4706 17.849C11.5424 18.0512 11.5718 18.2659 11.5571 18.48V24.5105ZM16.8716 24.5105C16.8716 24.9235 16.7075 25.3197 16.4155 25.6117C16.1234 25.9038 15.7272 26.0679 15.3142 26.0679C14.9004 26.0679 14.5035 25.9041 14.2103 25.6122C13.917 25.3203 13.7513 24.9242 13.7493 24.5105V9.3346C13.7513 8.92018 13.9168 8.52329 14.2098 8.23025C14.5029 7.9372 14.8998 7.77172 15.3142 7.76978C15.7279 7.77173 16.124 7.93745 16.4159 8.2307C16.7078 8.52395 16.8716 8.92086 16.8716 9.3346V24.5105ZM22.1861 24.5105C22.1589 24.906 21.9826 25.2764 21.6928 25.5469C21.4031 25.8174 21.0214 25.9679 20.625 25.9679C20.2286 25.9679 19.8469 25.8174 19.5571 25.5469C19.2674 25.2764 19.0911 24.906 19.0639 24.5105V14.9148C19.0658 14.5011 19.2315 14.105 19.5248 13.8131C19.818 13.5212 20.2149 13.3574 20.6287 13.3574C21.0434 13.3594 21.4408 13.5237 21.7359 13.815C21.8796 13.9597 21.9933 14.1313 22.0706 14.3201C22.1478 14.5088 22.1871 14.7109 22.1861 14.9148V24.5105Z"
                                    fill="#1681C2" />
                                </svg>
                                <p class="rpp-second-section-graph-text">
                                    Closed
                                </p>
                                <p class="rpp-second-section-graph-percent ms-auto">
                                    43%
                                </p>
                                <svg class="ms-2" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none">
                                    <path d="M12.8365 10.8836C12.8365 10.4212 12.4617 10.0464 11.9993 10.0464C11.537 10.0464 11.1621 10.4212 11.1621 10.8836V17.5813C11.1621 18.0436 11.537 18.4185 11.9993 18.4185C12.4617 18.4185 12.8365 18.0436 12.8365 17.5813V10.8836Z" fill="#131313" />
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M12 0C5.37258 0 0 5.37258 0 12C0 18.6275 5.37258 24 12 24C18.6275 24 24 18.6275 24 12C24 5.37258 18.6275 0 12 0ZM1.67442 12C1.67442 6.29734 6.29734 1.67442 12 1.67442C17.7026 1.67442 22.3256 6.29734 22.3256 12C22.3256 17.7026 17.7026 22.3256 12 22.3256C6.29734 22.3256 1.67442 17.7026 1.67442 12Z"
                                    fill="#131313" />
                                    <path d="M13.1163 7.53474C13.1163 8.15123 12.6166 8.65102 12.0001 8.65102C11.3835 8.65102 10.8838 8.15123 10.8838 7.53474C10.8838 6.91824 11.3835 6.41846 12.0001 6.41846C12.6166 6.41846 13.1163 6.91824 13.1163 7.53474Z" fill="#131313" />
                                </svg>
                            </div>
                        </div>
                        <div class="col-12 col-md-4 p-2">
                            <div class="rpp-second-section-graph-3" data-aos="flip-up" data-aos-duration="2000" data-bs-placement="right" data-bs-custom-class="open-case-popover" data-bs-toggle="popover" data-bs-trigger="hover focus" data-bs-title="Open" data-bs-content='Disputes flagged as "Open" are currently in the process of resolution.'>
                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="36" viewBox="0 0 32 36" fill="none">
                                    <path opacity="0.48" d="M26.0234 0.75H6.07189C3.13269 0.75 0.75 3.13269 0.75 6.07189V29.9281C0.75 32.8673 3.13269 35.25 6.07189 35.25H26.0234C28.9626 35.25 31.3453 32.8673 31.3453 29.9281V6.07189C31.3453 3.13269 28.9626 0.75 26.0234 0.75Z" fill="white"
                                    />
                                    <path d="M12.2942 24.5105C12.267 24.906 12.0907 25.2764 11.8009 25.5469C11.5111 25.8174 11.1295 25.9679 10.733 25.9679C10.3366 25.9679 9.95497 25.8174 9.66519 25.5469C9.37541 25.2764 9.19911 24.906 9.1719 24.5105V18.48C9.15718 18.2659 9.18662 18.0512 9.25841 17.849C9.33019 17.6468 9.44279 17.4615 9.5892 17.3047C9.7356 17.1479 9.91269 17.0229 10.1095 16.9374C10.3062 16.8519 10.5185 16.8077 10.733 16.8077C10.9476 16.8077 11.1598 16.8519 11.3566 16.9374C11.5534 17.0229 11.7305 17.1479 11.8769 17.3047C12.0233 17.4615 12.1359 17.6468 12.2077 17.849C12.2795 18.0512 12.3089 18.2659 12.2942 18.48V24.5105ZM17.6087 24.5105C17.6087 24.9235 17.4446 25.3197 17.1525 25.6117C16.8604 25.9038 16.4643 26.0679 16.0512 26.0679C15.6375 26.0679 15.2406 25.9041 14.9473 25.6122C14.6541 25.3203 14.4884 24.9242 14.4864 24.5105V9.3346C14.4884 8.92018 14.6538 8.52329 14.9469 8.23025C15.2399 7.9372 15.6368 7.77172 16.0512 7.76978C16.465 7.77173 16.8611 7.93745 17.153 8.2307C17.4448 8.52395 17.6087 8.92086 17.6087 9.3346V24.5105ZM22.9232 24.5105C22.896 24.906 22.7197 25.2764 22.4299 25.5469C22.1401 25.8174 21.7585 25.9679 21.3621 25.9679C20.9656 25.9679 20.584 25.8174 20.2942 25.5469C20.0044 25.2764 19.8281 24.906 19.8009 24.5105V14.9148C19.8029 14.5011 19.9686 14.105 20.2618 13.8131C20.5551 13.5212 20.952 13.3574 21.3657 13.3574C21.7804 13.3594 22.1778 13.5237 22.4729 13.815C22.6166 13.9597 22.7304 14.1313 22.8076 14.3201C22.8849 14.5088 22.9242 14.7109 22.9232 14.9148V24.5105Z"
                                    fill="#B17B0D" />
                                </svg>
                                <p class="rpp-second-section-graph-text">
                                    Open
                                </p>
                                <p class="rpp-second-section-graph-percent ms-auto">
                                    24%
                                </p>
                                <svg class="ms-2" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none">
                                    <path d="M12.8365 10.8836C12.8365 10.4212 12.4617 10.0464 11.9993 10.0464C11.537 10.0464 11.1621 10.4212 11.1621 10.8836V17.5813C11.1621 18.0436 11.537 18.4185 11.9993 18.4185C12.4617 18.4185 12.8365 18.0436 12.8365 17.5813V10.8836Z" fill="#131313" />
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M12 0C5.37258 0 0 5.37258 0 12C0 18.6275 5.37258 24 12 24C18.6275 24 24 18.6275 24 12C24 5.37258 18.6275 0 12 0ZM1.67442 12C1.67442 6.29734 6.29734 1.67442 12 1.67442C17.7026 1.67442 22.3256 6.29734 22.3256 12C22.3256 17.7026 17.7026 22.3256 12 22.3256C6.29734 22.3256 1.67442 17.7026 1.67442 12Z"
                                    fill="#131313" />
                                    <path d="M13.1163 7.53474C13.1163 8.15123 12.6166 8.65102 12.0001 8.65102C11.3835 8.65102 10.8838 8.15123 10.8838 7.53474C10.8838 6.91824 11.3835 6.41846 12.0001 6.41846C12.6166 6.41846 13.1163 6.91824 13.1163 7.53474Z" fill="#131313" />
                                </svg>
                            </div>
                        </div>

                        <div class="col-12 col-md-4 p-2">
                            <div class="rpp-second-section-graph-2" data-aos="flip-up" data-aos-duration="3000" data-bs-placement="right" data-bs-custom-class="Released-popover" data-bs-toggle="popover" data-bs-trigger="hover focus" data-bs-title="Recovered" data-bs-content='Disputes tagged as &quot;Recovered&quot; are cases in which the broker or service provider has covered the complainant&apos;s disputed funds.'>
                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="36" viewBox="0 0 32 36" fill="none">
                                    <path opacity="0.48" d="M26.0234 0.75H6.07189C3.13269 0.75 0.75 3.13269 0.75 6.07189V29.9281C0.75 32.8673 3.13269 35.25 6.07189 35.25H26.0234C28.9626 35.25 31.3453 32.8673 31.3453 29.9281V6.07189C31.3453 3.13269 28.9626 0.75 26.0234 0.75Z" fill="white"
                                    />
                                    <path d="M12.2942 24.5105C12.267 24.906 12.0907 25.2764 11.8009 25.5469C11.5111 25.8174 11.1295 25.9679 10.733 25.9679C10.3366 25.9679 9.95497 25.8174 9.66519 25.5469C9.37541 25.2764 9.19911 24.906 9.1719 24.5105V18.48C9.15718 18.2659 9.18662 18.0512 9.25841 17.849C9.33019 17.6468 9.44279 17.4615 9.5892 17.3047C9.7356 17.1479 9.91269 17.0229 10.1095 16.9374C10.3062 16.8519 10.5185 16.8077 10.733 16.8077C10.9476 16.8077 11.1598 16.8519 11.3566 16.9374C11.5534 17.0229 11.7305 17.1479 11.8769 17.3047C12.0233 17.4615 12.1359 17.6468 12.2077 17.849C12.2795 18.0512 12.3089 18.2659 12.2942 18.48V24.5105ZM17.6087 24.5105C17.6087 24.9235 17.4446 25.3197 17.1525 25.6117C16.8604 25.9038 16.4643 26.0679 16.0512 26.0679C15.6375 26.0679 15.2406 25.9041 14.9473 25.6122C14.6541 25.3203 14.4884 24.9242 14.4864 24.5105V9.3346C14.4884 8.92018 14.6538 8.52329 14.9469 8.23025C15.2399 7.9372 15.6368 7.77172 16.0512 7.76978C16.465 7.77173 16.8611 7.93745 17.153 8.2307C17.4448 8.52395 17.6087 8.92086 17.6087 9.3346V24.5105ZM22.9232 24.5105C22.896 24.906 22.7197 25.2764 22.4299 25.5469C22.1401 25.8174 21.7585 25.9679 21.3621 25.9679C20.9656 25.9679 20.584 25.8174 20.2942 25.5469C20.0044 25.2764 19.8281 24.906 19.8009 24.5105V14.9148C19.8029 14.5011 19.9686 14.105 20.2618 13.8131C20.5551 13.5212 20.952 13.3574 21.3657 13.3574C21.7804 13.3594 22.1778 13.5237 22.4729 13.815C22.6166 13.9597 22.7304 14.1313 22.8076 14.3201C22.8849 14.5088 22.9242 14.7109 22.9232 14.9148V24.5105Z"
                                    fill="#569E4C" />
                                </svg>
                                <p class="rpp-second-section-graph-text">
                                    Recovered
                                </p>
                                <p class="rpp-second-section-graph-percent ms-auto">
                                    33%
                                </p>
                                <svg class="ms-2" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none">
                                    <path d="M12.8365 10.8836C12.8365 10.4212 12.4617 10.0464 11.9993 10.0464C11.537 10.0464 11.1621 10.4212 11.1621 10.8836V17.5813C11.1621 18.0436 11.537 18.4185 11.9993 18.4185C12.4617 18.4185 12.8365 18.0436 12.8365 17.5813V10.8836Z" fill="#131313" />
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M12 0C5.37258 0 0 5.37258 0 12C0 18.6275 5.37258 24 12 24C18.6275 24 24 18.6275 24 12C24 5.37258 18.6275 0 12 0ZM1.67442 12C1.67442 6.29734 6.29734 1.67442 12 1.67442C17.7026 1.67442 22.3256 6.29734 22.3256 12C22.3256 17.7026 17.7026 22.3256 12 22.3256C6.29734 22.3256 1.67442 17.7026 1.67442 12Z"
                                    fill="#131313" />
                                    <path d="M13.1163 7.53474C13.1163 8.15123 12.6166 8.65102 12.0001 8.65102C11.3835 8.65102 10.8838 8.15123 10.8838 7.53474C10.8838 6.91824 11.3835 6.41846 12.0001 6.41846C12.6166 6.41846 13.1163 6.91824 13.1163 7.53474Z" fill="#131313" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="rpp-third-section" class="rpp-third-section">
            <div class="rpp-third-section-container row mx-auto">
                <div class="rpp-third-section-first-div row" data-aos="zoom-in-up" data-aos-duration="2000">
                    <div class="rpp-third-section-first-content d-flex col-12 col-md-6">
                        <div class="m-auto">
                            <h2 class="rpp-third-section-first-content-title my-3">We got you <span>covered!</span></h2>
                            <p class="rpp-third-section-first-content-description my-3">
                                Recover as much as 100% of your losses! The Dispute Resolution System (DRS) is an online trader protection initiative of TRU for all its members that gives them safety net against unfair and unethical activities of brokers or service providers.
                            </p>
                            <div class="my-3">
                                <a class="btn-content d-flex" href="/register">
                                    <span class="btn-title my-auto">Be a TRU member</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="rpp-third-section-second-content d-flex col-12 col-md-6" data-aos="flip-right" data-aos-duration="1000">
                        <div class="m-auto">
                            <div class="rpp-third-section-first-content-img">
                                <img title="Two-way Dispute Resolution Approach" alt="A cartoon of two individuals working collaboratively on trading data to resolve a dispute" loading="lazy" decoding="async" src="{{ asset ('assets/images/RPP-images/third-section/third-section-img.webp') }}" width="350" height="243" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="rpp-fourth-section" class="rpp-fourth-section">
            <div class="rpp-section-container row mx-auto">
                <h2 class="rpp-fourth-section-title text-center mx-auto" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                    Hassle-free Disputes Processing.
                </h2>
                <div class="rpp-fourth-section-first-div row justify-content-center">
                    <div class="rpp-section-first-content-padding d-flex col-12 col-md-6 col-lg-4 mb-3" data-aos="flip-left" data-aos-easing="ease-out-cubic" data-aos-duration="1000">
                        <div class="rpp-section-first-content-1">
                            <div class="rpp-section-first-content-1-svg-container">
                                <svg xmlns="http://www.w3.org/2000/svg" width="44" height="43" viewBox="0 0 44 43" fill="none" class="m-auto">
                                    <g clip-path="url(#clip0_570_2924)">
                                        <path d="M35.248 27.8532V6.7876C35.248 4.94396 33.7482 3.44385 31.9042 3.44385H11.3496C9.50598 3.44385 8.00586 4.94396 8.00586 6.7876V36.2126C8.00586 38.0562 9.50598 39.5563 11.3496 39.5563H31.9045C33.7482 39.5563 35.2483 38.0562 35.2483 36.2126C35.2483 35.2891 35.9967 34.5407 36.9202 34.5407C37.8433 34.5407 38.592 35.2891 38.592 36.2126C38.592 39.9002 35.5918 42.9001 31.9045 42.9001H11.3496C7.66201 42.9001 4.66211 39.9002 4.66211 36.2126V6.7876C4.66211 3.1 7.66201 0.100098 11.3496 0.100098H31.9045C35.5918 0.100098 38.592 3.1 38.592 6.7876V27.8532C38.592 28.7767 37.8433 29.5251 36.9202 29.5251C35.9967 29.5251 35.248 28.7767 35.248 27.8532ZM13.0215 31.8657C12.098 31.8657 11.3496 32.6141 11.3496 33.5376C11.3496 34.461 12.098 35.2095 13.0215 35.2095H23.5543C24.4777 35.2095 25.2262 34.461 25.2262 33.5376C25.2262 32.6141 24.4777 31.8657 23.5543 31.8657H13.0215ZM31.9137 27.2681C31.9137 26.3446 31.1652 25.5962 30.2418 25.5962H13.0215C12.098 25.5962 11.3496 26.3446 11.3496 27.2681C11.3496 28.1915 12.098 28.9399 13.0215 28.9399H30.2418C31.1652 28.9399 31.9137 28.1915 31.9137 27.2681ZM17.1499 14.4034C16.552 13.5776 16.198 12.5641 16.198 11.4688C16.198 8.70307 18.4479 6.45322 21.2137 6.45322C23.9791 6.45322 26.2293 8.70307 26.2293 11.4688C26.2293 12.5314 25.8962 13.5169 25.3303 14.3287C26.7077 15.2169 27.7875 16.555 28.3413 18.1818C28.6607 19.1203 28.5072 20.1613 27.9302 20.9672C27.3542 21.7721 26.4193 22.2524 25.4293 22.2524H17.1653C16.1752 22.2524 15.2403 21.7721 14.664 20.9672C14.0873 20.1613 13.9335 19.1203 14.2532 18.1818C14.7916 16.6001 15.8274 15.291 17.1499 14.4034ZM25.0384 18.9087C24.385 17.4445 22.9257 16.4845 21.2973 16.4845C19.6688 16.4845 18.2095 17.4445 17.5561 18.9087H25.0384ZM19.5418 11.4688C19.5418 12.3907 20.2919 13.1407 21.2137 13.1407C22.1355 13.1407 22.8855 12.3907 22.8855 11.4688C22.8855 10.547 22.1355 9.79697 21.2137 9.79697C20.2919 9.79697 19.5418 10.547 19.5418 11.4688Z"
                                        fill="#131313" />
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_570_2924">
                                            <rect width="42.8" height="42.8" fill="white" transform="translate(0.231445 0.100098)" />
                                        </clipPath>
                                    </defs>
                                </svg>
                            </div>
                            <h3 class="rpp-fourth-section-card-title">
                                Who
                                <br /> Is Eligible
                            </h3>
                            <p class="rpp-fourth-section-card-description">
                                You must be a TRU member to be able to file a dispute through the Dispute Resolution System (DRS) system. Once registered, you will gain access to the DRS chatbot and be eligible for filing your disputes to the DRS Team.
                            </p>
                        </div>
                    </div>
                    <div class="rpp-section-content-padding d-flex col-12 col-md-6 col-lg-4 mb-3" data-aos="flip-left" data-aos-easing="ease-out-cubic" data-aos-duration="2000">
                        <div class="rpp-section-first-content-2">
                            <div class="rpp-section-first-content-2-svg-container">
                                <svg xmlns="http://www.w3.org/2000/svg" width="107" height="107" viewBox="0 0 107 107" fill="none">
                                    <rect opacity="0.5" width="107" height="107" rx="53.5" fill="#1681C2" />
                                    <path d="M64.2425 50.3906C64.2425 49.4672 63.494 48.7188 62.5707 48.7188H45.3503C44.427 48.7188 43.6785 49.4672 43.6785 50.3906C43.6785 51.314 44.427 52.0625 45.3503 52.0625H62.5707C63.494 52.0625 64.2425 51.314 64.2425 50.3906Z" fill="#131313" />
                                    <path d="M45.3503 55.4062C44.427 55.4062 43.6785 56.1547 43.6785 57.0781C43.6785 58.0015 44.427 58.75 45.3503 58.75H55.8088C56.7322 58.75 57.4807 58.0015 57.4807 57.0781C57.4807 56.1547 56.7322 55.4062 55.8088 55.4062H45.3503Z" fill="#131313" />
                                    <path d="M49.279 71.4562H43.6875C41.8438 71.4562 40.3437 69.9562 40.3437 68.1125V38.6875C40.3437 36.8438 41.8438 35.3438 43.6875 35.3438H64.2423C66.086 35.3438 67.586 36.8438 67.586 38.6875V48.9695C67.586 49.8929 68.3345 50.6414 69.2579 50.6414C70.1813 50.6414 70.9298 49.8929 70.9298 48.9695V38.6875C70.9298 35 67.9298 32 64.2423 32H43.6875C40 32 37 35 37 38.6875V68.1125C37 71.8 40 74.8 43.6875 74.8H49.279C50.2024 74.8 50.9509 74.0515 50.9509 73.1281C50.9509 72.2047 50.2024 71.4562 49.279 71.4562Z"
                                    fill="#131313" />
                                    <path d="M73.8916 56.2066C71.936 54.251 68.754 54.251 66.7997 56.2053L57.6209 65.3638C57.4259 65.5584 57.2821 65.7979 57.2021 66.0614L55.2031 72.6423C55.0259 73.2258 55.1803 73.8594 55.6061 74.2958C55.9251 74.6228 56.3584 74.8002 56.8029 74.8002C56.9516 74.8002 57.1017 74.7803 57.2491 74.7395L63.9972 72.8702C64.2749 72.7933 64.528 72.6459 64.732 72.4423L73.8916 63.2999C75.8472 61.3443 75.8472 58.1624 73.8916 56.2066ZM62.681 69.7652L59.2861 70.7056L60.2796 67.4347L66.4729 61.255L68.8378 63.6199L62.681 69.7652ZM71.5284 60.9345L71.2045 61.2578L68.8401 58.8933L69.1629 58.5712C69.8148 57.9193 70.8754 57.9193 71.5273 58.5712C72.1791 59.223 72.1791 60.2837 71.5284 60.9345Z"
                                    fill="#131313" />
                                    <path d="M62.5707 42.0312H45.3503C44.427 42.0312 43.6785 42.7797 43.6785 43.7031C43.6785 44.6265 44.427 45.375 45.3503 45.375H62.5707C63.494 45.375 64.2425 44.6265 64.2425 43.7031C64.2425 42.7797 63.494 42.0312 62.5707 42.0312Z" fill="#131313" />
                                </svg>
                            </div>
                            <h3 class="rpp-fourth-section-card-title">
                                What
                                <br /> It Does
                            </h3>
                            <p class="rpp-fourth-section-card-description">
                                With Dispute Resolution System, you enjoy systematic, swift, and effective resolution for disputes related to brokers or service providers. File your case and our dedicated team will work with you to resolve it.
                            </p>
                        </div>
                    </div>
                    <div class="rpp-section-content-padding d-flex col-12 col-md-6 col-lg-4 mb-3" data-aos="flip-left" data-aos-easing="ease-out-cubic" data-aos-duration="3000">
                        <div class="rpp-section-first-content-3">
                            <div class="rpp-section-first-content-3-svg-container">
                                <svg xmlns="http://www.w3.org/2000/svg" width="107" height="107" viewBox="0 0 107 107" fill="none">
                                    <rect opacity="0.6" width="107" height="107" rx="53.5" fill="#569E4C" />
                                    <mask id="mask0_572_5183" style="mask-type: luminance;" maskUnits="userSpaceOnUse" x="32" y="32" width="43" height="43">
                                        <path d="M74.8 32H32V74.8H74.8V32Z" fill="white" />
                                    </mask>
                                    <g mask="url(#mask0_572_5183)">
                                        <mask id="mask1_572_5183" style="mask-type: luminance;" maskUnits="userSpaceOnUse" x="32" y="32" width="43" height="43">
                                            <path d="M32 32H74.8V74.8H32V32Z" fill="white" />
                                        </mask>
                                        <g mask="url(#mask1_572_5183)">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M51.5221 56.4719C51.5221 56.4719 51.5221 56.4719 51.5221 56.4719L35.0302 46.2797C34.2462 45.7952 33.2154 46.0341 32.7279 46.8133C32.2404 47.5925 32.4807 48.6169 33.2647 49.1014L49.7567 59.2936L49.7568 59.2936C51.9188 60.6297 54.6565 60.6297 56.8185 59.2936L56.8185 59.2936L73.0598 49.2564C73.8438 48.7718 74.0841 47.7474 73.5966 46.9682C73.1091 46.189 72.0783 45.9501 71.2943 46.4347L55.0532 56.4719C53.9721 57.1399 52.6032 57.1399 51.5221 56.4719Z"
                                            fill="#131313" />
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M73.1228 61.4844C74.0492 61.4844 74.8001 60.736 74.8001 59.8128V48.1704C74.8001 45.8911 73.635 43.7687 71.709 42.5396L71.7089 42.5395L67.1577 39.6351C66.3776 39.1373 65.3402 39.364 64.8407 40.1414C64.3411 40.9189 64.5686 41.9527 65.3487 42.4506L69.8999 45.355C69.8999 45.355 69.9 45.355 69.9 45.355C70.863 45.9696 71.4455 47.0308 71.4455 48.1704V59.8128C71.4455 60.736 72.1965 61.4844 73.1228 61.4844Z"
                                            fill="#131313" />
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M32 68.0949C32 71.798 34.9941 74.8 38.6875 74.8H68.1125C71.8059 74.8 74.8 71.798 74.8 68.0949C74.8 67.1691 74.0515 66.4186 73.1281 66.4186C72.2048 66.4186 71.4563 67.1691 71.4563 68.0949C71.4563 69.9464 69.9592 71.4474 68.1125 71.4474H38.6875C36.8408 71.4474 35.3438 69.9464 35.3438 68.0949V48.0285C35.3438 46.8851 35.925 45.8205 36.8857 45.2044L41.5357 42.222C42.3136 41.7231 42.5408 40.6865 42.0432 39.9066C41.5456 39.1267 40.5117 38.8989 39.7339 39.3978L35.084 42.3801C35.084 42.3801 35.0839 42.3802 35.0839 42.3802C33.1625 43.6124 32 45.7417 32 48.0285V68.0949Z"
                                            fill="#131313" />
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M65.998 53.1624C66.9196 53.1624 67.6666 52.4192 67.6666 51.5026V33.6599C67.6666 32.7432 66.9196 32.0001 65.998 32.0001H40.8019C39.8804 32.0001 39.1333 32.7432 39.1333 33.6599V51.3781C39.1333 52.2948 39.8804 53.0379 40.8019 53.0379C41.7235 53.0379 42.4705 52.2948 42.4705 51.3781V35.3197H64.3294V51.5026C64.3294 52.4192 65.0765 53.1624 65.998 53.1624Z"
                                            fill="#131313" />
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M45.791 41.2733C45.791 42.1925 46.5397 42.9377 47.4633 42.9377H59.3365C60.2601 42.9377 61.0088 42.1925 61.0088 41.2733C61.0088 40.3541 60.2601 39.6089 59.3365 39.6089H47.4633C46.5397 39.6089 45.791 40.3541 45.791 41.2733Z"
                                            fill="#131313" />
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M45.791 47.9313C45.791 48.8505 46.5407 49.5957 47.4655 49.5957H56.0054C56.9302 49.5957 57.6799 48.8505 57.6799 47.9313C57.6799 47.012 56.9302 46.2668 56.0054 46.2668H47.4655C46.5407 46.2668 45.791 47.012 45.791 47.9313Z"
                                            fill="#131313" />
                                        </g>
                                    </g>
                                </svg>
                            </div>
                            <h3 class="rpp-fourth-section-card-title">
                                How
                                <br /> It Works
                            </h3>
                            <p class="rpp-fourth-section-card-description">
                                Once you have an open ticket, the DRS team will keep you updated on the status of your dispute. You will be notified of any developments and provided with a detailed resolution timeline.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="rpp-fifth-section" class="rpp-fifth-section" style="overflow: hidden;" data-aos="fade-up" data-aos-duration="2000">
            <div class="rpp-fifth-section-container row mx-auto">
                <div class="rpp-section-fifth-first-div row">
                    <div class="rpp-section-first-content row col-12 col-xl-6" data-aos="fade-right" data-aos-duration="1000">
                        <div>
                            <h2 class="rpp-fifth-section-first-content-title my-3">
                                Recent
                                <br /> Disputes Update
                            </h2>
                            <div class="rpp-fifth-section-second-content-1">
                                <p class="rpp-fifth-section-first-content-description my-3">
                                    Do you have a dispute due to possible unscrupulous activities of your broker or service provider?
                                </p>
                                <div class="my-3">
                                    <a class="btn-content d-flex" href="/register">
                                        <span class="btn-title my-auto">File a Dispute Now</span>
                                    </a>
                                </div>
                                <p class="rpp-fifth-section-first-content-sub-description my-3">
                                    *All posted disputes were publicized with the consent of the members who filed them. TRU updates these posts as soon as they are addressed and resolved.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="rpp-section-fifth-content d-flex col-12 col-xl-6" data-aos="zoom-in-left" data-aos-duration="1000">
                        <div class="mx-auto" style="position: relative;">
                            <!-- Swiper -->
                            <div class="swiper mySwiper">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide my-auto">
                                        <div class="row">
                                            <div class="col-12">
                                                <h4 class="rrp-slider-descriptions">Name: <span class="rrp-slider-info name">W****** A******</span></h4>
                                                <h4 class="rrp-slider-descriptions">Broker: <span class="rrp-slider-info broker">*****</span></h4>
                                                <h4 class="rrp-slider-descriptions">Dispute Amount: <span class="rrp-slider-info claim">$13,000</span></h4>
                                                <h4 class="rrp-slider-descriptions">Severity: <span class="rrp-slider-info severity">Misquotes - Major</span></h4>
                                                <h4 class="rrp-slider-descriptions">
                                                    Description:
                                                </h4>
                                            </div>

                                            <p class="rrp-slider-description col-12">
                                                ***** gave me the wrong market price of Apple and I lost $13,000 because of *****’s misqoute. Earlier today (5 PM), I was closely monitoring the market and I noticed the unusual drop of Apple's price. Immediately, I decided to go short to avoid losing
                                                profits. But then, I crossed check the news and saw that the Apple's stock continue to rise until now! ***** made me lose my potential profit because I would never sell my position if the market is in my favor.
                                                I think I lost almost $13,000 of potential profit bacuase of it.
                                            </p>

                                            <div class="rrp-slider-date_time col-12 d-flex mt-3">
                                                <div class="ms-auto mb-auto rrp-slider-date_time-div" style="align-items: center; display: flex;">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M1.89474 9C1.89474 5.07587 5.07587 1.89474 9 1.89474C12.9241 1.89474 16.1053 5.07587 16.1053 9C16.1053 12.9241 12.9241 16.1053 9 16.1053C5.07587 16.1053 1.89474 12.9241 1.89474 9ZM9 0C4.02944 0 0 4.02944 0 9C0 13.9706 4.02944 18 9 18C13.9706 18 18 13.9706 18 9C18 4.02944 13.9706 0 9 0ZM9.47368 6.63157C9.47368 6.10836 9.04953 5.6842 8.52632 5.6842C8.0031 5.6842 7.57895 6.10836 7.57895 6.63157V9.71052C7.57895 10.0246 7.70371 10.3258 7.92579 10.5479C8.14788 10.77 8.44909 10.8947 8.76316 10.8947H12.7895C13.3127 10.8947 13.7368 10.4706 13.7368 9.94736C13.7368 9.42414 13.3127 8.99999 12.7895 8.99999H9.47368V6.63157Z"
                                                        fill="#1681C2" />
                                                    </svg>

                                                    <p class="rrp-slider-date_time">2024/01/23. 09:39 PM</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="swiper-slide my-auto">
                                        <div class="row">
                                            <div class="col-12">
                                                <h4 class="rrp-slider-descriptions">Name: <span class="rrp-slider-info name">M****** G***** </span></h4>
                                                <h4 class="rrp-slider-descriptions">Broker: <span class="rrp-slider-info broker">*****</span></h4>
                                                <h4 class="rrp-slider-descriptions">Dispute Amount: <span class="rrp-slider-info claim">$5,000</span></h4>
                                                <h4 class="rrp-slider-descriptions">Severity: <span class="rrp-slider-info severity">Refund Issues - Minor</span></h4>
                                                <h4 class="rrp-slider-descriptions">
                                                    Description:
                                                </h4>
                                            </div>

                                            <p class="rrp-slider-description col-12">
                                                I was trying to deposit 5 grand into my trading account through the *****'s client portal (Monday, January 03). However, my deposit didn't reflect in my account for some reason. The account manager told me that my deposit should be credited to my account
                                                last Wednesday (January 05), but upon checking, my money was not yet in there. I requested a refund amounting to $5,000 on that exact date but they haven't got back to me until now.
                                            </p>

                                            <div class="rrp-slider-date_time col-12 d-flex mt-3">
                                                <div class="ms-auto mb-auto rrp-slider-date_time-div" style="align-items: center; display: flex;">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M1.89474 9C1.89474 5.07587 5.07587 1.89474 9 1.89474C12.9241 1.89474 16.1053 5.07587 16.1053 9C16.1053 12.9241 12.9241 16.1053 9 16.1053C5.07587 16.1053 1.89474 12.9241 1.89474 9ZM9 0C4.02944 0 0 4.02944 0 9C0 13.9706 4.02944 18 9 18C13.9706 18 18 13.9706 18 9C18 4.02944 13.9706 0 9 0ZM9.47368 6.63157C9.47368 6.10836 9.04953 5.6842 8.52632 5.6842C8.0031 5.6842 7.57895 6.10836 7.57895 6.63157V9.71052C7.57895 10.0246 7.70371 10.3258 7.92579 10.5479C8.14788 10.77 8.44909 10.8947 8.76316 10.8947H12.7895C13.3127 10.8947 13.7368 10.4706 13.7368 9.94736C13.7368 9.42414 13.3127 8.99999 12.7895 8.99999H9.47368V6.63157Z"
                                                        fill="#1681C2" />
                                                    </svg>

                                                    <p class="rrp-slider-date_time">2024/01/10. 11:13 AM</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="swiper-slide my-auto">
                                        <div class="row">
                                            <div class="col-12">
                                                <h4 class="rrp-slider-descriptions">Name: <span class="rrp-slider-info name">A**** S****** </span></h4>
                                                <h4 class="rrp-slider-descriptions">Broker: <span class="rrp-slider-info broker">*****</span></h4>
                                                <h4 class="rrp-slider-descriptions">Dispute Amount: <span class="rrp-slider-info claim">$12,000 </span></h4>
                                                <h4 class="rrp-slider-descriptions">Severity: <span class="rrp-slider-info severity">Slippage - Major </span></h4>
                                                <h4 class="rrp-slider-descriptions">
                                                    Description:
                                                </h4>
                                            </div>

                                            <p class="rrp-slider-description col-12">
                                                Position experienced slippage when exiting the trade using *****. This broker markets fast-execution, which is the main reason why I used their service. However, their service is not as advertised! My position has been experiencing losses, but ***** just
                                                added salts to it! I've been victim of their platforms late execution more than twice and I think I've more than $12,000 because of *****‘s false marketing! I tried my luck with their dispute team, but they
                                                denied my claim request.
                                            </p>

                                            <div class="rrp-slider-date_time col-12 mt-3 d-flex">
                                                <div class="ms-auto mb-auto rrp-slider-date_time-div" style="align-items: center; display: flex;">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M1.89474 9C1.89474 5.07587 5.07587 1.89474 9 1.89474C12.9241 1.89474 16.1053 5.07587 16.1053 9C16.1053 12.9241 12.9241 16.1053 9 16.1053C5.07587 16.1053 1.89474 12.9241 1.89474 9ZM9 0C4.02944 0 0 4.02944 0 9C0 13.9706 4.02944 18 9 18C13.9706 18 18 13.9706 18 9C18 4.02944 13.9706 0 9 0ZM9.47368 6.63157C9.47368 6.10836 9.04953 5.6842 8.52632 5.6842C8.0031 5.6842 7.57895 6.10836 7.57895 6.63157V9.71052C7.57895 10.0246 7.70371 10.3258 7.92579 10.5479C8.14788 10.77 8.44909 10.8947 8.76316 10.8947H12.7895C13.3127 10.8947 13.7368 10.4706 13.7368 9.94736C13.7368 9.42414 13.3127 8.99999 12.7895 8.99999H9.47368V6.63157Z"
                                                        fill="#1681C2" />
                                                    </svg>

                                                    <p class="rrp-slider-date_time">2024/01/05. 06:55 PM</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="swiper-slide my-auto">
                                        <div class="row">
                                            <div class="col-12">
                                                <h4 class="rrp-slider-descriptions">Name: <span class="rrp-slider-info name">K***** Q****** </span></h4>
                                                <h4 class="rrp-slider-descriptions">Broker: <span class="rrp-slider-info broker">*****</span></h4>
                                                <h4 class="rrp-slider-descriptions">Dispute Amount: <span class="rrp-slider-info claim">$70,000 </span></h4>
                                                <h4 class="rrp-slider-descriptions">Severity: <span class="rrp-slider-info severity">Unauthorized Trades - Critical</span></h4>
                                                <h4 class="rrp-slider-descriptions">
                                                    Description:
                                                </h4>
                                            </div>

                                            <p class="rrp-slider-description col-12">
                                                I logged into my trading account and discovered a suspicious trade from December 14, resulting in a loss of nearly $70,000. This trade doesn't match my usual pattern, and after investigation, it was confirmed as unauthorized access. Despite this, *****
                                                declined to compensate, citing security lapses.
                                            </p>

                                            <div class="rrp-slider-date_time col-12 d-flex mt-3 d-flex">
                                                <div class="ms-auto mb-auto rrp-slider-date_time-div" style="align-items: center; display: flex;">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M1.89474 9C1.89474 5.07587 5.07587 1.89474 9 1.89474C12.9241 1.89474 16.1053 5.07587 16.1053 9C16.1053 12.9241 12.9241 16.1053 9 16.1053C5.07587 16.1053 1.89474 12.9241 1.89474 9ZM9 0C4.02944 0 0 4.02944 0 9C0 13.9706 4.02944 18 9 18C13.9706 18 18 13.9706 18 9C18 4.02944 13.9706 0 9 0ZM9.47368 6.63157C9.47368 6.10836 9.04953 5.6842 8.52632 5.6842C8.0031 5.6842 7.57895 6.10836 7.57895 6.63157V9.71052C7.57895 10.0246 7.70371 10.3258 7.92579 10.5479C8.14788 10.77 8.44909 10.8947 8.76316 10.8947H12.7895C13.3127 10.8947 13.7368 10.4706 13.7368 9.94736C13.7368 9.42414 13.3127 8.99999 12.7895 8.99999H9.47368V6.63157Z"
                                                        fill="#1681C2" />
                                                    </svg>

                                                    <div class="rrp-slider-date_time">2023/12/27. 01:20 AM</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="swiper-slide my-auto">
                                        <div class="row">
                                            <div class="col-12">
                                                <h4 class="rrp-slider-descriptions">Name: <span class="rrp-slider-info name">S***** C********</span></h4>
                                                <h4 class="rrp-slider-descriptions">Broker: <span class="rrp-slider-info broker">*****</span></h4>
                                                <h4 class="rrp-slider-descriptions">Dispute Amount: <span class="rrp-slider-info claim">$200,000 </span></h4>
                                                <h4 class="rrp-slider-descriptions">Severity: <span class="rrp-slider-info severity">Withdrawal Delays or Restrictions - Critical</span></h4>
                                                <h4 class="rrp-slider-descriptions">
                                                    Description:
                                                </h4>
                                            </div>

                                            <p class="rrp-slider-description col-12">
                                                I can't withdraw my funds from my ***** trading account. I tried withdrawing $200,000 but it always end up unsuccessful. I reached out to *****’s support team but he told me to try withdrawing again. I've been trying since last week but my withdrawal
                                                requests are not pushing through. I needed the money for my mortgage but it seems like I won't be getting it any time soon. Please help me reach *****.
                                            </p>

                                            <div class="rrp-slider-date_time col-12 d-flex mt-3">
                                                <div class="ms-auto mb-auto rrp-slider-date_time-div" style="align-items: center; display: flex;">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M1.89474 9C1.89474 5.07587 5.07587 1.89474 9 1.89474C12.9241 1.89474 16.1053 5.07587 16.1053 9C16.1053 12.9241 12.9241 16.1053 9 16.1053C5.07587 16.1053 1.89474 12.9241 1.89474 9ZM9 0C4.02944 0 0 4.02944 0 9C0 13.9706 4.02944 18 9 18C13.9706 18 18 13.9706 18 9C18 4.02944 13.9706 0 9 0ZM9.47368 6.63157C9.47368 6.10836 9.04953 5.6842 8.52632 5.6842C8.0031 5.6842 7.57895 6.10836 7.57895 6.63157V9.71052C7.57895 10.0246 7.70371 10.3258 7.92579 10.5479C8.14788 10.77 8.44909 10.8947 8.76316 10.8947H12.7895C13.3127 10.8947 13.7368 10.4706 13.7368 9.94736C13.7368 9.42414 13.3127 8.99999 12.7895 8.99999H9.47368V6.63157Z"
                                                        fill="#1681C2" />
                                                    </svg>

                                                    <p class="rrp-slider-date_time">2023/12/25 . 08:46 PM</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="swiper-slide my-auto">
                                        <div class="row">
                                            <div class="col-12">
                                                <h4 class="rrp-slider-descriptions">Name: <span class="rrp-slider-info name">K***** J** C*** S******</span></h4>
                                                <h4 class="rrp-slider-descriptions">Broker: <span class="rrp-slider-info broker">*****</span></h4>
                                                <h4 class="rrp-slider-descriptions">Dispute Amount: <span class="rrp-slider-info claim">$30,000 </span></h4>
                                                <h4 class="rrp-slider-descriptions">Severity: <span class="rrp-slider-info severity">Withdrawal Delays or Restrictions - Major</span></h4>
                                                <h4 class="rrp-slider-descriptions">
                                                    Description:
                                                </h4>
                                            </div>

                                            <p class="rrp-slider-description col-12">
                                                ***** locked my account after I tried withdrawing my funds. I tried requesting for the same withdrawal thrice, but all are unsuccessful. Now, I can’t withdraw my funds at all because my account is now closed.
                                            </p>

                                            <div class="rrp-slider-date_time col-12 d-flex mt-3">
                                                <div class="ms-auto mb-auto rrp-slider-date_time-div" style="align-items: center; display: flex;">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M1.89474 9C1.89474 5.07587 5.07587 1.89474 9 1.89474C12.9241 1.89474 16.1053 5.07587 16.1053 9C16.1053 12.9241 12.9241 16.1053 9 16.1053C5.07587 16.1053 1.89474 12.9241 1.89474 9ZM9 0C4.02944 0 0 4.02944 0 9C0 13.9706 4.02944 18 9 18C13.9706 18 18 13.9706 18 9C18 4.02944 13.9706 0 9 0ZM9.47368 6.63157C9.47368 6.10836 9.04953 5.6842 8.52632 5.6842C8.0031 5.6842 7.57895 6.10836 7.57895 6.63157V9.71052C7.57895 10.0246 7.70371 10.3258 7.92579 10.5479C8.14788 10.77 8.44909 10.8947 8.76316 10.8947H12.7895C13.3127 10.8947 13.7368 10.4706 13.7368 9.94736C13.7368 9.42414 13.3127 8.99999 12.7895 8.99999H9.47368V6.63157Z"
                                                        fill="#1681C2" />
                                                    </svg>

                                                    <p class="rrp-slider-date_time">2023/12/15. 06:27 AM</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="swiper-slide my-auto">
                                        <div class="row">
                                            <div class="col-12">
                                                <h4 class="rrp-slider-descriptions">Name: <span class="rrp-slider-info name">E**** M** U******</span></h4>
                                                <h4 class="rrp-slider-descriptions">Broker: <span class="rrp-slider-info broker">*****</span></h4>
                                                <h4 class="rrp-slider-descriptions">Dispute Amount: <span class="rrp-slider-info claim">$8,000</span></h4>
                                                <h4 class="rrp-slider-descriptions">Severity: <span class="rrp-slider-info severity">Algorithmic Trading Glitches - Minor</span></h4>
                                                <h4 class="rrp-slider-descriptions">
                                                    Description:
                                                </h4>
                                            </div>

                                            <p class="rrp-slider-description col-12">
                                                I've been using *****'s algo trading for almost a year without issues until last week. I experienced significant losses due to erroneous executions by the automated strategies I set up. ***** is reviewing the incident, and they mentioned a 30-day processing
                                                time for the refund. I'm requesting an expedited process to retrieve my funds sooner.
                                            </p>

                                            <div class="rrp-slider-date_time col-12 d-flex mt-3">
                                                <div class="ms-auto mb-auto rrp-slider-date_time-div" style="align-items: center; display: flex;">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M1.89474 9C1.89474 5.07587 5.07587 1.89474 9 1.89474C12.9241 1.89474 16.1053 5.07587 16.1053 9C16.1053 12.9241 12.9241 16.1053 9 16.1053C5.07587 16.1053 1.89474 12.9241 1.89474 9ZM9 0C4.02944 0 0 4.02944 0 9C0 13.9706 4.02944 18 9 18C13.9706 18 18 13.9706 18 9C18 4.02944 13.9706 0 9 0ZM9.47368 6.63157C9.47368 6.10836 9.04953 5.6842 8.52632 5.6842C8.0031 5.6842 7.57895 6.10836 7.57895 6.63157V9.71052C7.57895 10.0246 7.70371 10.3258 7.92579 10.5479C8.14788 10.77 8.44909 10.8947 8.76316 10.8947H12.7895C13.3127 10.8947 13.7368 10.4706 13.7368 9.94736C13.7368 9.42414 13.3127 8.99999 12.7895 8.99999H9.47368V6.63157Z"
                                                        fill="#1681C2" />
                                                    </svg>

                                                    <p class="rrp-slider-date_time">2023/12/12. 08:25 AM</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide my-auto">
                                        <div class="row">
                                            <div class="col-12">
                                                <h4 class="rrp-slider-descriptions">Name: <span class="rrp-slider-info name">J**** E******** </span></h4>
                                                <h4 class="rrp-slider-descriptions">Broker: <span class="rrp-slider-info broker">*****</span></h4>
                                                <h4 class="rrp-slider-descriptions">Dispute Amount: <span class="rrp-slider-info claim">$130,000</span></h4>
                                                <h4 class="rrp-slider-descriptions">Severity: <span class="rrp-slider-info severity">Withdrawal Delays or Restrictions - Major</span></h4>
                                                <h4 class="rrp-slider-descriptions">
                                                    Description:
                                                </h4>
                                            </div>

                                            <p class="rrp-slider-description col-12">
                                                ***** is holding my withdrawn amount and the requested amount is already deducted to my account. I opted for the instant withdrawal to my debit card, but until now, I haven’t received it. It’s been 2 weeks now and no one from ***** replied to my emails.
                                            </p>

                                            <div class="rrp-slider-date_time col-12 d-flex mt-3">
                                                <div class="ms-auto mb-auto rrp-slider-date_time-div" style="align-items: center; display: flex;">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M1.89474 9C1.89474 5.07587 5.07587 1.89474 9 1.89474C12.9241 1.89474 16.1053 5.07587 16.1053 9C16.1053 12.9241 12.9241 16.1053 9 16.1053C5.07587 16.1053 1.89474 12.9241 1.89474 9ZM9 0C4.02944 0 0 4.02944 0 9C0 13.9706 4.02944 18 9 18C13.9706 18 18 13.9706 18 9C18 4.02944 13.9706 0 9 0ZM9.47368 6.63157C9.47368 6.10836 9.04953 5.6842 8.52632 5.6842C8.0031 5.6842 7.57895 6.10836 7.57895 6.63157V9.71052C7.57895 10.0246 7.70371 10.3258 7.92579 10.5479C8.14788 10.77 8.44909 10.8947 8.76316 10.8947H12.7895C13.3127 10.8947 13.7368 10.4706 13.7368 9.94736C13.7368 9.42414 13.3127 8.99999 12.7895 8.99999H9.47368V6.63157Z"
                                                        fill="#1681C2" />
                                                    </svg>

                                                    <p class="rrp-slider-date_time">2023/12/02. 04:40 AM</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide my-auto">
                                        <div class="row">
                                            <div class="col-12">
                                                <h4 class="rrp-slider-descriptions">Name: <span class="rrp-slider-info name">J*** S*****</span></h4>
                                                <h4 class="rrp-slider-descriptions">Broker: <span class="rrp-slider-info broker">*****</span></h4>
                                                <h4 class="rrp-slider-descriptions">Dispute Amount: <span class="rrp-slider-info claim">$1000</span></h4>
                                                <h4 class="rrp-slider-descriptions">Severity: <span class="rrp-slider-info severity">Bonus Disputes - Minor</span></h4>
                                                <h4 class="rrp-slider-descriptions">
                                                    Description:
                                                </h4>
                                            </div>

                                            <p class="rrp-slider-description col-12">
                                                ***** doesn't credit my all trading rebate into my balance. I worked on my notional volume trade and reached 400 milion. My rebate tier is at level 5 and I'm expecting to get a $10,000 rebate. However, they only credited $9,000 into my balance. I contacted
                                                my account manager, and they advised me the notional value doesn't meet 10 grand rabate. I calculated all my trades and it showed that I've reached the notional value of 400 million, which makes me a tier 5
                                                and eligiblle to receive $25 per million traded.
                                            </p>

                                            <div class="rrp-slider-date_time col-12 d-flex mt-3">
                                                <div class="ms-auto mb-auto rrp-slider-date_time-div" style="align-items: center; display: flex;">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M1.89474 9C1.89474 5.07587 5.07587 1.89474 9 1.89474C12.9241 1.89474 16.1053 5.07587 16.1053 9C16.1053 12.9241 12.9241 16.1053 9 16.1053C5.07587 16.1053 1.89474 12.9241 1.89474 9ZM9 0C4.02944 0 0 4.02944 0 9C0 13.9706 4.02944 18 9 18C13.9706 18 18 13.9706 18 9C18 4.02944 13.9706 0 9 0ZM9.47368 6.63157C9.47368 6.10836 9.04953 5.6842 8.52632 5.6842C8.0031 5.6842 7.57895 6.10836 7.57895 6.63157V9.71052C7.57895 10.0246 7.70371 10.3258 7.92579 10.5479C8.14788 10.77 8.44909 10.8947 8.76316 10.8947H12.7895C13.3127 10.8947 13.7368 10.4706 13.7368 9.94736C13.7368 9.42414 13.3127 8.99999 12.7895 8.99999H9.47368V6.63157Z"
                                                        fill="#1681C2" />
                                                    </svg>

                                                    <p class="rrp-slider-date_time">2023/11/25. 09:07 AM</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-pagination"></div>
                                <div class="swiper-button-prev"></div>
                                <div class="swiper-button-next"></div>
                            </div>
                        </div>
                    </div>
                    <div class="rpp-fifth-section-second-content-2 col-12">
                        <p class="rpp-fifth-section-first-content-description my-3">
                            Do you have a claim due to possible unscrupulous activities of your broker/service provider?
                        </p>
                        <div class="rpp-landing-section-Btn-div my-3 d-flex">
                            <a class="btn-content" href="/register">
                                <span class="btn-title my-auto">File a Dispute Now</span>
                            </a>
                        </div>
                        <p class="rpp-fifth-section-first-content-sub-description my-3">
                            *All posted claims were publicized with the consent of the members who filed them. TRU updates these posts as soon as they are addressed and resolved.
                        </p>
                    </div>
                </div>
            </div>
        </section>
        <section id="ct-sixth-section" class="ct-sixth-section">
            <div class="ct-section-container row mx-auto">
                <h2 class="ct-sixth-section-title text-center mx-auto" data-aos="fade-down" data-aos-easing="linear" data-aos-duration="1000">You may also be asking…</h2>
                <div class="ct-section-first-div">
                    <div class="accordion accordion-flush mx-auto" id="accordionFlushExample">
                        <div class="accordion-item" data-aos="fade-right" data-aos-duration="1000">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-1" aria-expanded="false" aria-controls="flush-1">
                                <img class="faq-profiles" alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" src="{{ asset ('assets/images/RPP-images/faq-images/zara.webp') }}" />
                                <div class="faq-send">
                                    <h4 class="faq-name"><span>Zara Al-Farsi</span>, Windhoek, Namibia</h4>
                                    <p class="faq-comment">
                                        Where do I send my disputes? Do I have to email them to you?
                                    </p>
                                </div>
                            </button>
                            <div id="flush-1" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    <div class="faq-response faq-response-lg" style="">
                                        <h4 class="faq-response-name">
                                            <span>TradersUnited</span>
                                        </h4>
                                        <p class="faq-respponse-comment">
                                            TRU provides members with a first-level dispute resolution chatbot integrated into our website. You can simply start a conversation with the chatbot, communicate your dispute, and the chatbot will help you resolve these disputes.
                                            <br
                                            />
                                            <br /> To learn more about the types of disputes we cater to, check our Terms of Service.
                                        </p>
                                    </div>
                                    <img alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" class="faq-response-img" src="{{ asset ('assets/images/RPP-images/sixth-section/logo.webp') }}" />
                                    <div class="faq-response faq-response-sm">
                                        <h4 class="faq-response-name">
                                            <span>TradersUnited</span>
                                        </h4>
                                        <p class="faq-respponse-comment">
                                            TRU provides members with a first-level dispute resolution chatbot integrated into our website. You can simply start a conversation with the chatbot, communicate your dispute, and the chatbot will help you resolve these disputes.
                                            <br
                                            />
                                            <br /> To learn more about the types of disputes we cater to, check our Terms of Service.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item" data-aos="fade-right" data-aos-duration="1000">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-2" aria-expanded="false" aria-controls="flush-1">
                            <img class="faq-profiles" alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" src="{{ asset ('assets/images/RPP-images/faq-images/jabulani.webp') }}" />
                                <div class="faq-send">
                                    <h4 class="faq-name"><span>Jabulani Khumalo</span>, Cape Town, South Africa</h4>
                                    <p class="faq-comment">
                                        Do I need to be a member first before I can use the DRS?
                                    </p>
                                </div>
                            </button>
                            <div id="flush-2" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    <div class="faq-response faq-response-lg" style="">
                                        <h4 class="faq-response-name">
                                            <span>TradersUnited</span>
                                        </h4>
                                        <p class="faq-respponse-comment">
                                            The Dispute Resolution System is available for all active TRU members. Verified members can use our dispute resolution chatbot to raise their concerns or grievances against their brokers.
                                            <br />
                                            <br /> To learn more about the types of disputes we cater to, check our Terms of Service.
                                        </p>
                                    </div>
                                    <img alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" class="faq-response-img" src="{{ asset ('assets/images/RPP-images/sixth-section/logo.webp') }}" />
                                    <div class="faq-response faq-response-sm">
                                        <h4 class="faq-response-name">
                                            <span>TradersUnited</span>
                                        </h4>
                                        <p class="faq-respponse-comment">
                                            The Dispute Resolution System is available for all active TRU members. Verified members can use our dispute resolution chatbot to raise their concerns or grievances against their brokers.
                                            <br />
                                            <br /> To learn more about the types of disputes we cater to, check our Terms of Service.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item" data-aos="fade-right" data-aos-duration="1000">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-3" aria-expanded="false" aria-controls="flush-1">
                            <img class="faq-profiles" alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" src="{{ asset ('assets/images/RPP-images/faq-images/rajiv.webp') }}" />
                                <div class="faq-send">
                                    <h4 class="faq-name"><span>Rajiv Kapoor</span>, Singapore, Singapore</h4>
                                    <p class="faq-comment">
                                        How long do I have to wait before you fix the issue with my broker?
                                    </p>
                                </div>
                            </button>
                            <div id="flush-3" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    <div class="faq-response faq-response-lg" style="">
                                        <h4 class="faq-response-name">
                                            <span>TradersUnited</span>
                                        </h4>
                                        <p class="faq-respponse-comment">
                                            TRU strives to resolve all members’ disputes in a timely manner consistent with industry standards. The complexity of your disputes affect the timeframe for providing satisfactory resolutions.
                                            <br />
                                            <br /> For a more detailed explanation regarding dispute resolution timelines, check our Terms of Service.
                                        </p>
                                    </div>
                                    <img alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" class="faq-response-img" src="{{ asset ('assets/images/RPP-images/sixth-section/logo.webp') }}" />

                                    <div class="faq-response faq-response-sm">
                                        <h4 class="faq-response-name">
                                            <span>TradersUnited</span>
                                        </h4>
                                        <p class="faq-respponse-comment">
                                            TRU strives to resolve all members’ disputes in a timely manner consistent with industry standards. The complexity of your disputes affect the timeframe for providing satisfactory resolutions.
                                            <br />
                                            <br /> For a more detailed explanation regarding dispute resolution timelines, check our Terms of Service.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item faq-hidden" data-aos="fade-right" data-aos-duration="1000">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-4" aria-expanded="false" aria-controls="flush-1">
                            <img class="faq-profiles" alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" src="{{ asset ('assets/images/RPP-images/faq-images/santiago.webp') }}" />
                                <div class="faq-send">
                                    <h4 class="faq-name"><span>Santiago Vargas</span>, Tijuana, Mexico</h4>
                                    <p class="faq-comment">
                                        What if my dispute involves losing money, can you help me get it back?
                                    </p>
                                </div>
                            </button>
                            <div id="flush-4" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    <div class="faq-response faq-response-lg" style="">
                                        <h4 class="faq-response-name">
                                            <span>TradersUnited</span>
                                        </h4>
                                        <p class="faq-respponse-comment">
                                            We strive to resolve all members’ disputes regardless of magnitude or complexity.
                                            <br />
                                            <br /> For a more detailed explanation of how we can help you in this matter, read our Terms of Service.
                                        </p>
                                    </div>
                                    <img alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" class="faq-response-img" src="{{ asset ('assets/images/RPP-images/sixth-section/logo.webp') }}" />
                                    <div class="faq-response faq-response-sm">
                                        <h4 class="faq-response-name">
                                            <span>TradersUnited</span>
                                        </h4>
                                        <p class="faq-respponse-comment">
                                            We strive to resolve all members’ disputes regardless of magnitude or complexity.
                                            <br />
                                            <br /> For a more detailed explanation of how we can help you in this matter, read our Terms of Service.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item faq-hidden" data-aos="fade-right" data-aos-duration="1000">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-5" aria-expanded="false" aria-controls="flush-1">
                            <img class="faq-profiles" alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" src="{{ asset ('assets/images/RPP-images/faq-images/edith.webp') }}" />
                                <div class="faq-send">
                                    <h4 class="faq-name"><span>Edith Santiago</span>, Taguig, Philippines</h4>
                                    <p class="faq-comment">
                                        Who is handling my disputes when I give them to you?
                                    </p>
                                </div>
                            </button>
                            <div id="flush-5" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    <div class="faq-response faq-response-lg" style="">
                                        <h4 class="faq-response-name">
                                            <span>TradersUnited</span>
                                        </h4>
                                        <p class="faq-respponse-comment">
                                            If the first-level dispute resolution chatbot is not able to help resolve your dispute, you will be transferred to our Dispute Resolution System Team.
                                            <br />
                                            <br /> Escalated client disputes with legal implications will be handled by TRU’s in-house legal experts.
                                            <br />
                                            <br /> You can visit this page for a more detailed explanation of the DRS.
                                        </p>
                                    </div>
                                    <img alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" class="faq-response-img" src="{{ asset ('assets/images/RPP-images/sixth-section/logo.webp') }}" />
                                    <div class="faq-response faq-response-sm">
                                        <h4 class="faq-response-name">
                                            <span>TradersUnited</span>
                                        </h4>
                                        <p class="faq-respponse-comment">
                                            If the first-level dispute resolution chatbot is not able to help resolve your dispute, you will be transferred to our Dispute Resolution System Team.
                                            <br />
                                            <br /> Escalated client disputes with legal implications will be handled by TRU’s in-house legal experts.
                                            <br />
                                            <br /> You can visit this page for a more detailed explanation of the DRS.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item faq-hidden" data-aos="fade-right" data-aos-duration="1000">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-6" aria-expanded="false" aria-controls="flush-1">
                            <img class="faq-profiles" alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" src="{{ asset ('assets/images/RPP-images/faq-images/leila.webp') }}" />
                                <div class="faq-send">
                                    <h4 class="faq-name"><span>Leila Souza</span>, Johannesburg, South Africa</h4>
                                    <p class="faq-comment">
                                        Why do I have to go through a chatbot, can I just go straight to an agent?
                                    </p>
                                </div>
                            </button>
                            <div id="flush-6" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    <div class="faq-response faq-response-lg" style="">
                                        <h4 class="faq-response-name">
                                            <span>TradersUnited</span>
                                        </h4>
                                        <p class="faq-respponse-comment">
                                            Our dispute resolution chatbot is a first-level troubleshooting mechanism designed to help members attempt to resolve issues with self-initiated steps before escalating these to live agents, if needed.
                                            <br />
                                            <br /> If you find that your dispute cannot be resolved with our chatbot’s help, it will be transferred to a live agent.
                                            <br />
                                            <br /> For more details about our dispute resolution process, head over to this page.
                                        </p>
                                    </div>
                                    <img alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" class="faq-response-img" src="{{ asset ('assets/images/RPP-images/sixth-section/logo.webp') }}" />

                                    <div class="faq-response faq-response-sm">
                                        <h4 class="faq-response-name">
                                            <span>TradersUnited</span>
                                        </h4>
                                        <p class="faq-respponse-comment">
                                            Our dispute resolution chatbot is a first-level troubleshooting mechanism designed to help members attempt to resolve issues with self-initiated steps before escalating these to live agents, if needed.
                                            <br />
                                            <br /> If you find that your dispute cannot be resolved with our chatbot’s help, it will be transferred to a live agent.
                                            <br />
                                            <br /> For more details about our dispute resolution process, head over to this page.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item faq-hidden" data-aos="fade-right" data-aos-duration="1000">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-7" aria-expanded="false" aria-controls="flush-1">
                            <img class="faq-profiles" alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" src="{{ asset ('assets/images/RPP-images/faq-images/tariro.webp') }}" />
                                <div class="faq-send">
                                    <h4 class="faq-name"><span>Tariro Moyo</span>, Harare, Zimbabwe</h4>
                                    <p class="faq-comment">
                                        How are you able to resolve our disputes, are you partners with my broker?
                                    </p>
                                </div>
                            </button>
                            <div id="flush-7" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    <div class="faq-response faq-response-lg" style="">
                                        <h4 class="faq-response-name">
                                            <span>TradersUnited</span>
                                        </h4>
                                        <p class="faq-respponse-comment">
                                            TRU is not affiliated with any brokers or financial services providers. We are an independent organization providing support and assistance to online traders worldwide.
                                            <br />
                                            <br /> We are able to resolve our members’ disputes by reaching out to their brokers and acting as a liaison between the two parties.
                                            <br />
                                            <br /> For a more detailed explanation of how the DRS process works, check this page.
                                        </p>
                                    </div>
                                    <img alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" class="faq-response-img" src="{{ asset ('assets/images/RPP-images/sixth-section/logo.webp') }}" />

                                    <div class="faq-response faq-response-sm">
                                        <h4 class="faq-response-name">
                                            <span>TradersUnited</span>
                                        </h4>
                                        <p class="faq-respponse-comment">
                                            TRU is not affiliated with any brokers or financial services providers. We are an independent organization providing support and assistance to online traders worldwide.
                                            <br />
                                            <br /> We are able to resolve our members’ disputes by reaching out to their brokers and acting as a liaison between the two parties.
                                            <br />
                                            <br /> For a more detailed explanation of how the DRS process works, check this page.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <a class="ct-sixth-section-show-more text-center mx-auto" data-aos="fade-up" data-aos-duration="1000" onclick="toggleFAQ()">Show more</a>
            </div>
        </section>
        <section id="rpp-seventh-section" class="rpp-seventh-section">
            <div class="rpp-seventh-section-container row mx-auto" data-aos="zoom-in-up" data-aos-duration="2000">
                <div class="rpp-seventh-section-first-div row">
                    <div class="rpp-seventh-section-first-content d-flex col-12 col-md-6 order-2 order-md-1">
                        <div class="my-auto w-100">
                            <h2 class="rpp-seventh-section-first-content-title my-3">Protect
                                <br/>your trading
                                <br/>account.</h2>
                            <div class="rpp-section-Btn-div my-3 d-flex">
                                <a class="btn-content" href="/register">
                                    <span class="btn-title my-auto">Be a TRU Member</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="rpp-seventh-section-second-content d-flex col-12 col-md-6 order-1 order-md-2" data-aos="flip-right" data-aos-duration="1000">
                        <div class="m-auto">
                            <div class="rpp-seventh-section-first-content-img">
                                <img title="Data Analysts" alt="An illustration of a person analyzing a bar chart and line graph, representing the systematic approach of TRU for dispute resolution system." width="350" height="190" loading="lazy" decoding="async" src="{{ asset ('assets/images/RPP-images/seventh-section/picture.webp') }}" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <script>
         document.addEventListener("DOMContentLoaded",()=>{const circleBlue=document.querySelector('.circle-blue path');const circleGreen=document.querySelector('.circle-green path');const circleYellow=document.querySelector('.circle-yellow path');circleBlue.style.animation='blue-draw 2s linear forwards 1s';circleYellow.style.animation='yellow-draw 2s linear forwards 1.7s';circleGreen.style.animation='green-draw 2s linear forwards 2s'})
        function saveEmail(){var email=document.getElementById("landing-email").value;document.querySelector(".sign-up-input-btn").disabled=!0;document.getElementById("landing-email").disabled=!0;document.querySelector(".spinner").style.display="block";document.querySelector(".sign-up-input-btn-txt").style.display="none";if(validateEmail(email)){fetch("/api/user-save-email",{method:"POST",headers:{"Content-Type":"application/json","X-CSRF-TOKEN":"{{ csrf_token() }}"},body:JSON.stringify({email:email})}).then(response=>{if(!response.ok)throw new Error("Network response was not ok");return response.json()}).then(data=>{switch(data){case 0:localStorage.setItem("signupEmail",email);window.location.href="/register";break;case 1:Swal.fire({title: "Verify your Email",text: `Please confirm your email address to log into TradersUnited. We've sent the verification link to ${email}.`,footer: 'Can’t find us? We might be in your email spam.',confirmButtonText: 'Okay',imageUrl:"{{ asset('assets/images/auth/register/alert_1.webp') }}"}).then(()=>{window.location.reload()});break;case 2:Swal.fire({title:"Welcome Back!",text:"You've already registered with TradersUnited. Please proceed to log in to get started with TRU.",footer:'Forgot your password? <a href="/forgot-password">Reset it here.</a>',confirmButtonText:"Proceed to Log-In",imageUrl:"{{ asset('assets/images/auth/register/alert_1.webp') }}",showCloseButton:!0}).then(result=>{if(result.value){window.location.href="/login"}else{document.getElementById("landing-email").value="";document.querySelector(".sign-up-input-btn").disabled=!1;document.getElementById("landing-email").disabled=!1;document.querySelector(".spinner").style.display="none";document.querySelector(".sign-up-input-btn-txt").style.display="block"}});break;case 3:alert("You can't use this Email. Please provide another email.");break;default:alert("Unexpected response from the server.")}}).catch(error=>{Swal.fire({title:"Please try again",text:"Oh, snap! An unexpected error occurred while we were verifying your registration. Please register again.",footer:'If this happens again, please try registering again at a later time. Got a question? Contact our Support Team at <a href="mailto:support@tradersunited.org">support@tradersunited.org</a>',confirmButtonText:"Confirm",imageUrl:"{{ asset('assets/images/auth/error.webp') }}",imageAlt:"Custom image"});document.querySelector(".sign-up-input-btn").disabled=!1;document.getElementById("landing-email").disabled=!1;document.querySelector(".spinner").style.display="none";document.querySelector(".sign-up-input-btn-txt").style.display="block"})}else{alert("Please enter a valid email address.");document.querySelector(".sign-up-input-btn").disabled=!1;document.getElementById("landing-email").disabled=!1;document.querySelector(".spinner").style.display="none";document.querySelector(".sign-up-input-btn-txt").style.display="block"}}
        function validateEmail(email){return/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(String(email).toLowerCase())}
    </script>
    <script>
        window.addEventListener("load",function(){var swiper;swiper=new Swiper(".mySwiper",{effect:"coverflow",centeredSlides:!0,slidesPerView:"auto",coverflowEffect:{rotate:0,stretch:0,depth:100,modifier:1,slideShadows:!1,},navigation:{nextEl:".swiper-button-next",prevEl:".swiper-button-prev",},initialSlide:0,spaceBetween:40,})});function toggleFAQ(){var hiddenElements=document.querySelectorAll('.faq-hidden');var showMoreButton=document.querySelector('.ct-sixth-section-show-more');hiddenElements.forEach(function(element){if(element.style.display==='none'||element.style.display===''){element.style.display='block';showMoreButton.textContent='Show less'}else{element.style.display='none';showMoreButton.textContent='Show more'}})}
    </script>

    <!-- <script>
        window.$zoho = window.$zoho || {};
        $zoho.salesiq = $zoho.salesiq || {
            ready: function () {
                $zoho.salesiq.chat.logo("https://css.zohocdn.com/salesiq/RESOURCE_BUNDLES/embedcw/ASSETS_V6/images/svg/siq_bot_DDiWYKIS3DYGjSxjjm3NMlCun86jdk9o992-hdDGGonDGcZv6z0-4DW-8-Gk57FG_.svg");
            }
        };
    </script>
    <script id="zsiqscript" src="https://salesiq.zohopublic.com/widget?wc=siqf582a778b58cb4b073625c4258b58c3dacbcf64db7c4207130c3746ad1aa3d1e" defer></script> -->

@endsection