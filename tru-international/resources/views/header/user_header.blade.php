<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $title }}</title>
        <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon"/>
        <link rel="preload" as="image" href="{{ asset ('assets/images/user/user_nav/logo.webp') }}?v=1.0.1">
        <link rel="preload" href="https://tradersunited.org/assets/font/Jqz55SSPQuCQF3t8uOwiUL-taUTtap9Gayo.woff2" as="font" type="font/woff2" crossorigin="anonymous">
        <meta name="ahrefs-site-verification" content="04f3582c57c22b284322904004fefed6215b71a67fa5469227af19845036263c">

        @include('pages.components.bootstrap')
        @include('pages.components.navbar')
       <!--  <link rel="stylesheet" href="{{ asset ('assets/css/user/user_header.css') }}?v=1.0.2"> -->
        <link rel="stylesheet" href="{{ asset ('assets/css/user/user_update.css') }}">
        <link rel="stylesheet" href="{{ asset ('assets/css/user/account_settings.css') }}?v=1.0.2">

        <script>    
            if (window.location.href.endsWith('#')) {       
                window.location.href = window.location.href.slice(0, -1);
            }
        </script>

        <style>
            @font-face{font-family:'Schibsted Grotesk';src:url({{asset('assets/font/Jqz55SSPQuCQF3t8uOwiUL-taUTtap9Gayo.woff2')}}) format('woff2')};
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            body {
                display: flex;
                height: 100vh;
                background: #FBFBFB;
                justify-content: center;
                margin: auto;
                font-family: "Schibsted Grotesk", sans-serif;
                font-optical-sizing: auto;
            }
            .side-navbar {
                display: flex;
                flex-direction: column;
            }
            .side-navbar-img-div {
                max-width: 291px;
                padding: 20px 24px; 
            }
            .side-navbar-nav-link-div {
                padding: 0px 20px;
                max-width: 250px;
                margin: auto;
            }
            .side-navbar-nav-link {
                height: 40px;
                width: auto;
                display: flex;
                text-decoration: none;
                cursor: pointer;
                transition: 0.2s ease-in-out;
            }
            .side-navbar-nav-link-profile {
                margin-bottom: 20px;
                padding: 12px 12px;
                width: auto;
                display: flex;
                text-decoration: none;
                cursor: pointer;
                transition: 0.2s ease-in-out;
                background: #fff;
                border-radius: 10px 10px 5px 5px;
                box-shadow: rgba(0, 0, 0, 0.05) 0px 0px 0px 1px;
                position: inherit !important;
                z-index: 2;
            }
            .side-nav-content {
                padding: 0px 12px;
                border-bottom-left-radius: 9999px;
                border-bottom-right-radius: 9999px;
                border-top-left-radius: 9999px;
                border-top-right-radius: 9999px;
            }
            .side-navbar-nav-link svg {
                fill: #414141;
            }
            .side-navbar-nav-link-text-div {
                margin-left: 10px;
            }
            .side-navbar-nav-link-text {
                color: #414141;
                font-size: 16px;
                font-style: normal;
                font-weight: 500;
                line-height: normal; 
                font-family: "Schibsted Grotesk", sans-serif;
                font-optical-sizing: auto;
            }
            .side-navbar-nav-link:hover .side-nav-content {
                background-color: rgba(15, 20, 25, 0.1);
                color: #000;
            }
            .active-side-nav-link svg {
                fill: #000;
            }
            .active-side-nav-link .side-navbar-nav-link-text {
                font-weight: 700 !important;
                color: #000 !important;
            }
            .user-details {
                margin-top: auto;
                margin-bottom: 20px;
                margin-left: auto;
                margin-right: auto;
            }
            .user-details-img {
                width: 50px;
                aspect-ratio: 1/1;
                background: #F4F4F4;
                border-radius: 50%;
            }
            .user-name {
                color: #414141;
                font-size: 16px;
                font-style: normal;
                font-weight: 600;
                line-height: 24px; 
                font-family: "Schibsted Grotesk", sans-serif;
                font-optical-sizing: auto;
            }
            .status {
                margin-top: auto;
                display: flex;
                margin-bottom: 5px;
            }
            .user-verification {
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 3px;
                text-align: center;
                font-size: 12px;
                font-style: normal;
                font-weight: 700;
                line-height: 24px; 
                font-family: "Schibsted Grotesk", sans-serif;
                font-optical-sizing: auto;
            }
            .nav-h11 {
                font-family: "Schibsted Grotesk", sans-serif;
                font-optical-sizing: auto;
            }
            .verified {
                background-color: #0C81C1;
                color: #FFF; 
            }
            .unverified {
                background-color: #E7AA2E;
                color: #FFF;
            }
            .placeholder {
                color: #0C81C1;
            }
            .user-prime {
                margin-left: 5px;
                display: flex;
                justify-content: center;
                align-items: center;
                text-align: center;
                padding: 3px;
                font-size: 12px;
                font-style: normal;
                font-weight: 700;
                line-height: 24px; 
                font-family: "Schibsted Grotesk", sans-serif;
                font-optical-sizing: auto;
            }
            .primed {
                background-color: #68D25A;
                color: #414141;
            }
            .user-membership {
                margin-left: 5px;
                display: flex;
                justify-content: center;
                align-items: center;
                text-align: center;
                color: #414141;
                font-size: 12px;
                font-style: normal;
                font-weight: 400;
                font-family: "Schibsted Grotesk", sans-serif;
                font-optical-sizing: auto;
            }
            .user-id {
                color: #414141;
                font-size: 12px;
                font-style: normal;
                font-weight: 400;
                line-height: 14px; 
                font-family: "Schibsted Grotesk", sans-serif;
                font-optical-sizing: auto;
            }
            .user-details-info-div {
                margin: 0px 10px;
                display: flex;
                justify-content: center;
                flex-direction: column;
            }
            ::-webkit-scrollbar {
                width: 3px;
            }
            ::-webkit-scrollbar-thumb {
                background-color: rgb(239, 243, 244);
                width: 3px;
            }
            .dropdown-menu {
                width: 100% !important;
                margin-top: -195px !important;
                inset: unset !important;
                transform: none !important;
                border: none;
                background-color: #f7f7f7;
                z-index: 1;
                padding-bottom: 40px;
                border-top-left-radius: 36px;
                border-top-right-radius: 36px;
                box-shadow: rgba(0, 0, 0, 0.05) 0px 0px 0px 1px;
                padding-top: 12px;
            }
            .dropdown-toggle::after {
                display: none;
            }
            .Page-Membership-email-div {
                border-radius: 12px;
                background: #FEC;
                width: 100%;
                padding: 12px 12px;
                margin-bottom: 16px;
                font-size: 12px;
                font-style: normal;
                font-weight: 400;
                line-height: normal;
                letter-spacing: 0.28px;
                font-family: "Schibsted Grotesk", sans-serif;
                font-optical-sizing: auto;
            }
            .Page-Membership-email-div a {
                text-decoration: underline !important;
                color: #414141;
            }
            .notification-pending {
                background: #E7AA2E !important;
                font-family: "Schibsted Grotesk", sans-serif;
                font-optical-sizing: auto;
                font-size: 12px !important;
            }
            .cookies-content {
                flex-wrap: wrap;
                display: flex;
            }
            .cookies-btn-txt {
                color: var(--white, #FFF);
                font-size: 24px;
                font-style: normal;
                font-weight: 500;
                line-height: normal;
                font-family: "Schibsted Grotesk", sans-serif;
                font-optical-sizing: auto;
            }
            .cookies-btn {
                border-radius: 12px;
                background: #E7AA2D;
                padding:  5px 20px;
                cursor: pointer;
            }
            .cookies-description {
                color: #131313;
                font-size: 12px;
                font-style: normal;
                font-weight: 400;
                line-height: normal;
                font-family: "Schibsted Grotesk", sans-serif;
                font-optical-sizing: auto;
            }
            .cookies-title {
                color: #131313;
                font-size: 16px;
                font-style: normal;
                font-weight: 700;
                line-height: normal;
                font-family: "Schibsted Grotesk", sans-serif;
                font-optical-sizing: auto;
            }
            .cookies {
                z-index: 10;
                position: fixed;
                bottom: 5%;
                width: 90%;
                left: 5%;
                height: 100px;
                padding: 8px;
                background: #131313;
                border-radius: 8px;
                background: linear-gradient(90deg, #1681C2 0%, #E7AA2D 100%);
                box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;
                display: none;
            }
            .cookies-container {
                padding: 10px;
                width: 100%;
                height: 100%;
                background: #fff;
                border-radius: 8px;
                box-shadow: 0px 4px 24px 8px rgba(0, 0, 0, 0.25);
            }
            .swal2-title {
                color: #414141;
                font-size: 18px !important;
                font-style: normal;
                font-weight: 600;
                line-height: 24px;
                letter-spacing: 0.4px;
                font-family: "Schibsted Grotesk", sans-serif;
                font-optical-sizing: auto;
            }
            .swal2-html-container {
                color: #414141;
                font-size: 14px !important;
                font-style: normal;
                font-weight: 400;
                line-height: 24px;
                letter-spacing: normal;
                font-family: "Schibsted Grotesk", sans-serif;
                font-optical-sizing: auto;
            }
            .swal2-confirm {
                background-color: #1681C2 !important;
                border-color: #007bff;
                color: white;
                padding: 10px 20px;
                font-size: 16px;
                border-radius: 9999px !important;
                font-size: 14px;
                font-style: normal;
                font-weight: 400;
                line-height: 24px;
                letter-spacing: normal;
                font-family: "Schibsted Grotesk", sans-serif;
                font-optical-sizing: auto;
            }
            .swal2-cancel {
                color: white;
                padding: 10px 20px;
                font-size: 16px;
                border-radius: 9999px !important;
                font-size: 14px;
                font-style: normal;
                font-weight: 400;
                line-height: 24px;
                letter-spacing: normal;
                font-family: "Schibsted Grotesk", sans-serif;
                font-optical-sizing: auto;
            }
            .swal2-confirm:hover {
                background-color: #0056b3;
                border-color: #004085;

            }
            .user_header-ads-space {
                display: none;
            }
            .btn-upgrade-membership {
                margin: 20px 0px;
                padding: 6px 12px;
                text-align: center;
                transition: 0.5s;
                background-size: 200% auto;
                color: white;
                border-radius: 34px;
                display: block;
                border: 0px;
                font-weight: 700;
                text-decoration: none;
                box-shadow: 0px 0px 14px -7px #f09819;
                background-image: linear-gradient(90deg, #ffc400 -1.92%, #f17727 63.45%);;
                cursor: pointer;
                user-select: none;
                -webkit-user-select: none;
                font-size: 15px;
                font-style: normal;
                line-height: 24px; 
                touch-action: manipulation;
                font-family: "Schibsted Grotesk", sans-serif;
                font-optical-sizing: auto;
            }

            .btn-upgrade-membership:hover {
                background-position: right center;
                color: #fff;
                text-decoration: none;
            }

            .btn-upgrade-membership:active {
                transform: scale(0.95);
            }
            .navbar {
                display: none;
            }
            @media (max-width: 992px) {
                .side-navbar-img-div {
                    max-width: 190px;
                    padding: 0px;
                }
                .side-navbar {
                    max-height: 54px;
                    padding: 4px 0px !important;
                }

                body {
                    flex-direction: column;
                    justify-content: start;
                }
                .main-row {
                    margin: 0px !important;
                }
                .side-main-nav {
                    display: none;
                }
                .navbar {
                    display: flex !important;
                    background: #FBFBFB !important;
                    box-shadow: none !important;
                }
                .navbar-toggler .toggler-icon {
                    background-color: #E7E7E7 !important;
                }
                .search-div {
                    background: #F4F4F4;
                    box-shadow: none;
                    border: 1px solid #ccc;
                }
                .search-div-2 {
                    background: #F4F4F4;
                    box-shadow: none;
                    border: 1px solid #ccc;
                }
                .nav-h11 {
                    color: #131313 !important;
                }
            }
        </style>

        <link rel="preload" href="https://cdn.jsdelivr.net/npm/intl-tel-input@20.0.5/build/css/intlTelInput.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
        <link rel="preload" href="https://unpkg.com/aos@2.3.1/dist/aos.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
        <noscript>
            <link href="https://cdn.jsdelivr.net/npm/intl-tel-input@20.0.5/build/css/intlTelInput.css" rel="stylesheet">
            <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
        </noscript>
    </head>
    <body>
        <nav class="navbar navbar-expand-lg ">
            <a class="navbar-brand" href="/" alt="TRU-logo" aria-label="TRU Logo">
                <img class="w-100" src="{{ asset ('assets/images/user/user_nav/logo.webp') }}" alt="">
            </a>
            <div class="nav-menu">   
                <div class="search-div" >
                    <img src="{{ asset ('assets/images/circum_search.webp') }}" alt="" width="24px" height="24px">
                    <input type="text" class="form-control nav-search" id="nav-search" aria-describedby="emailHelp" placeholder="Search on TradersUnited">
                    <div id="suggestions" class="dropdown-suggestions"></div>
                </div>
                <div class="navbar-toggler collapsed" id="offcanvasToggler" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight" style="cursor: pointer;">
                    <span class="toggler-icon top-bar"></span>
                    <span class="toggler-icon middle-bar"></span>
                    <span class="toggler-icon bottom-bar"></span>
                </div>
            </div>
            <div class="navbar-div">
                <ul class="navbar-nav d-flex navbar-link ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-h11 dropdown-toggle active" data-bs-toggle="dropdown" aria-expanded="false" href="#">Organization</a>
                        <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-navs">
                            <li><a class="dropdown-item" href="/about">About TRU</a></li>
                            <li><a class="dropdown-item" href="/alliance">TRU Alliance</a></li>
                            <li><a class="dropdown-item" href="/documents">Documents</a></li>
                            <li><a class="dropdown-item" href="/membership-plans">Membership</a></li>
                            <li><a class="dropdown-item" href="/partnership-program">Partnership Program</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-h11" href="/communitrade">CommuniTrade</a>
                     </li>
                  <li class="nav-item xl-nav-link">
                  <a class="nav-h11" href="/rating-board">Rating&nbsp;Board</a>
               </li>
                    <li class="nav-item">
                        <a class="nav-h11" href="/dispute-resolution">Dispute&nbsp;Resolution</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-h11" href="/unitygains">UnityGains</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-h11 dropdown-toggle active" data-bs-toggle="dropdown" aria-expanded="false" href="#">Resources</a>
                        <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-navs">
                            <li><a class="dropdown-item" href="/tradegeek/forex">TradeGeek</a></li>
                            <li><a class="dropdown-item" href="/blog">Blog</a></li>
                        </ul>
                    </li>
                </ul>
                @guest
                    <ul class="navbar-nav navbar-login ms-auto">
                        <a class="nav-signUp" href="/register">SignUp</a>
                    </ul>
                    <div class="border-line"></div>
                    <a id="loginButton" type="button" class="btn btn-login m-auto" href="/login">Login</a>
                @else
                    <div class="border-line"></div>
                    <div class="dropdown user-dropdown" id="user-dropdown">
                        <a id="UserProfile" class="m-auto dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        </a>
                        <ul class="dropdown-menu user-dropdown-menu">
                            <div class="dropdown-item-divider"></div>
                            <li class="dropdown-item user-link d-flex">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 18" fill="#131313" class="side-nav-svg my-auto">
                                    <path d="M0 18V6L8 0L16 6V18H10V11H6V18H0Z"/>
                                </svg>
                                <a class="user-dropdown-item my-auto" href="/user/dashboard">Dashboard</a>
                            </li>
                            <li class="dropdown-item user-link d-flex">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 20 20" fill="#131313" class="side-nav-svg my-auto">
                                    <path d="M2.85714 2.85714C2.85714 2.09938 3.15816 1.37266 3.69398 0.836838C4.2298 0.30102 4.95652 0 5.71429 0C6.47205 0 7.19877 0.30102 7.73459 0.836838C8.27041 1.37266 8.57143 2.09938 8.57143 2.85714C8.57143 3.6149 8.27041 4.34163 7.73459 4.87745C7.19877 5.41327 6.47205 5.71429 5.71429 5.71429C4.95652 5.71429 4.2298 5.41327 3.69398 4.87745C3.15816 4.34163 2.85714 3.6149 2.85714 2.85714ZM12.5414 5.12L12.6014 5.16571C13.2076 5.61501 13.9668 5.80631 14.7135 5.69787C15.4601 5.58944 16.1336 5.19006 16.5869 4.58691C17.0402 3.98375 17.2365 3.22579 17.133 2.47843C17.0295 1.73107 16.6345 1.05499 16.0344 0.597731C15.4342 0.140475 14.6776 -0.0608335 13.9296 0.0377388C13.1815 0.136311 12.5029 0.526761 12.0416 1.12388C11.5804 1.721 11.3741 2.4763 11.4678 3.22496C11.5614 3.97363 11.9474 4.65486 12.5414 5.12ZM7.52571 7.14286C7.70515 6.80309 7.95127 6.50301 8.24935 6.26056C8.54744 6.01811 8.89136 5.83827 9.26055 5.73181C9.62975 5.62535 10.0166 5.59445 10.398 5.64096C10.7794 5.68747 11.1475 5.81043 11.4803 6.00249C11.8131 6.19455 12.1038 6.45177 12.3348 6.75874C12.5659 7.06572 12.7327 7.41616 12.8253 7.78909C12.9178 8.16201 12.9341 8.54977 12.8733 8.92917C12.8125 9.30856 12.6758 9.6718 12.4714 9.99714C12.0782 10.623 11.4576 11.0722 10.7402 11.2502C10.0228 11.4282 9.26426 11.3212 8.62404 10.9517C7.98382 10.5822 7.51172 9.97898 7.30691 9.26873C7.1021 8.55848 7.18053 7.7965 7.52571 7.14286ZM2.14286 7.14286H5.95714C5.70325 7.86794 5.64804 8.64776 5.79726 9.40138C5.94648 10.155 6.29468 10.8549 6.80571 11.4286H6.42857C5.69205 11.4285 4.9735 11.656 4.37126 12.08C3.76903 12.504 3.31254 13.1037 3.06429 13.7971C2.58476 13.6045 2.13578 13.3432 1.73143 13.0214C0.657143 12.1571 0 10.88 0 9.28571C0 8.71739 0.225765 8.17235 0.627628 7.77049C1.02949 7.36862 1.57454 7.14286 2.14286 7.14286ZM13.5714 11.4286C15.1214 11.4286 16.4414 12.4157 16.9357 13.7971C17.4214 13.5986 17.87 13.34 18.2686 13.0214C19.3429 12.1571 20 10.88 20 9.28571C20 8.71739 19.7742 8.17235 19.3724 7.77049C18.9705 7.36862 18.4255 7.14286 17.8571 7.14286H14.0429C14.2 7.59 14.2857 8.07143 14.2857 8.57143C14.287 9.62588 13.8983 10.6436 13.1943 11.4286H13.5714ZM15.5529 14.1829C15.6571 14.4343 15.7143 14.7114 15.7143 15C15.7143 16.5943 15.0586 17.8714 13.9829 18.7357C12.9243 19.5857 11.5043 20 10 20C8.49571 20 7.07571 19.5857 6.01714 18.7357C4.94286 17.8714 4.28571 16.5943 4.28571 15C4.28496 14.7184 4.33987 14.4394 4.44729 14.1791C4.55472 13.9187 4.71253 13.6822 4.91166 13.4831C5.11079 13.284 5.34732 13.1261 5.60764 13.0187C5.86797 12.9113 6.14696 12.8564 6.42857 12.8571H13.5714C13.9959 12.857 14.4108 12.983 14.7635 13.219C15.1163 13.455 15.391 13.7905 15.5529 14.1829Z"/>
                                </svg>
                                <a class="user-dropdown-item" href="https://communitrade.tradersunited.org/">CommuniTrade</a>
                            </li>
                        </ul>
                    </div>
                @endguest
            </div>
        </nav>
        <div class="container-fluid">
            <div class="row main-row">
                <div class="col-12 col-lg-3 col-xl-3 col-xxl-2 p-2 side-main-nav">
                    <div class="side-navbar py-1">
                        <a href="/" class="side-navbar-img-div me-auto my-auto mx-lg-auto my-lg-0">
                        <img fetchpriority="high" src="{{ asset ('assets/images/user/user_nav/logo.webp') }}?v=1.0.1"  title="Light TradersUnited (TRU) logo set" alt="Logo of TRU TradersUnited with a light background and the text 'tr.u TradersUnited' in light grey and blue" width="200" height="45"/>
                        </a>
                        <div class="side-nav-div">
                            <div class="side-navbar-nav-link-div">
                                <a class="side-navbar-nav-link" href="/user/dashboard">
                                    <div class="d-flex side-nav-content">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 16 18" fill="none" class="side-nav-svg my-auto">
                                            <path d="M0 18V6L8 0L16 6V18H10V11H6V18H0Z"/>
                                        </svg>
                                        <div class="side-navbar-nav-link-text-div d-flex">
                                            <div class="side-navbar-nav-link-text my-auto">
                                                Dashboard
                                            </div>
                                        </div>
                                    </div>
                                </a>
                                <a class="side-navbar-nav-link" href="/transactions">
                                    <div class="d-flex side-nav-content">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" class="side-nav-svg my-auto">
                                            <path d="M14 2H6C5.46957 2 4.96086 2.21071 4.58579 2.58579C4.21071 2.96086 4 3.46957 4 4V20C4 20.5304 4.21071 21.0391 4.58579 21.4142C4.96086 21.7893 5.46957 22 6 22H18C18.5304 22 19.0391 21.7893 19.4142 21.4142C19.7893 21.0391 20 20.5304 20 20V8L14 2Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M14 2V8H20" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M16 13H8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M16 17H8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M10 9H9H8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        <div class="side-navbar-nav-link-text-div d-flex">
                                            <div class="side-navbar-nav-link-text my-auto">
                                                Transactions
                                            </div>
                                        </div>
                                    </div>
                                </a>
                                <a class="side-navbar-nav-link" href="https://communitrade.tradersunited.org/">
                                    <div class="d-flex side-nav-content">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 20 20" fill="none" class="side-nav-svg my-auto">
                                            <path d="M2.85714 2.85714C2.85714 2.09938 3.15816 1.37266 3.69398 0.836838C4.2298 0.30102 4.95652 0 5.71429 0C6.47205 0 7.19877 0.30102 7.73459 0.836838C8.27041 1.37266 8.57143 2.09938 8.57143 2.85714C8.57143 3.6149 8.27041 4.34163 7.73459 4.87745C7.19877 5.41327 6.47205 5.71429 5.71429 5.71429C4.95652 5.71429 4.2298 5.41327 3.69398 4.87745C3.15816 4.34163 2.85714 3.6149 2.85714 2.85714ZM12.5414 5.12L12.6014 5.16571C13.2076 5.61501 13.9668 5.80631 14.7135 5.69787C15.4601 5.58944 16.1336 5.19006 16.5869 4.58691C17.0402 3.98375 17.2365 3.22579 17.133 2.47843C17.0295 1.73107 16.6345 1.05499 16.0344 0.597731C15.4342 0.140475 14.6776 -0.0608335 13.9296 0.0377388C13.1815 0.136311 12.5029 0.526761 12.0416 1.12388C11.5804 1.721 11.3741 2.4763 11.4678 3.22496C11.5614 3.97363 11.9474 4.65486 12.5414 5.12ZM7.52571 7.14286C7.70515 6.80309 7.95127 6.50301 8.24935 6.26056C8.54744 6.01811 8.89136 5.83827 9.26055 5.73181C9.62975 5.62535 10.0166 5.59445 10.398 5.64096C10.7794 5.68747 11.1475 5.81043 11.4803 6.00249C11.8131 6.19455 12.1038 6.45177 12.3348 6.75874C12.5659 7.06572 12.7327 7.41616 12.8253 7.78909C12.9178 8.16201 12.9341 8.54977 12.8733 8.92917C12.8125 9.30856 12.6758 9.6718 12.4714 9.99714C12.0782 10.623 11.4576 11.0722 10.7402 11.2502C10.0228 11.4282 9.26426 11.3212 8.62404 10.9517C7.98382 10.5822 7.51172 9.97898 7.30691 9.26873C7.1021 8.55848 7.18053 7.7965 7.52571 7.14286ZM2.14286 7.14286H5.95714C5.70325 7.86794 5.64804 8.64776 5.79726 9.40138C5.94648 10.155 6.29468 10.8549 6.80571 11.4286H6.42857C5.69205 11.4285 4.9735 11.656 4.37126 12.08C3.76903 12.504 3.31254 13.1037 3.06429 13.7971C2.58476 13.6045 2.13578 13.3432 1.73143 13.0214C0.657143 12.1571 0 10.88 0 9.28571C0 8.71739 0.225765 8.17235 0.627628 7.77049C1.02949 7.36862 1.57454 7.14286 2.14286 7.14286ZM13.5714 11.4286C15.1214 11.4286 16.4414 12.4157 16.9357 13.7971C17.4214 13.5986 17.87 13.34 18.2686 13.0214C19.3429 12.1571 20 10.88 20 9.28571C20 8.71739 19.7742 8.17235 19.3724 7.77049C18.9705 7.36862 18.4255 7.14286 17.8571 7.14286H14.0429C14.2 7.59 14.2857 8.07143 14.2857 8.57143C14.287 9.62588 13.8983 10.6436 13.1943 11.4286H13.5714ZM15.5529 14.1829C15.6571 14.4343 15.7143 14.7114 15.7143 15C15.7143 16.5943 15.0586 17.8714 13.9829 18.7357C12.9243 19.5857 11.5043 20 10 20C8.49571 20 7.07571 19.5857 6.01714 18.7357C4.94286 17.8714 4.28571 16.5943 4.28571 15C4.28496 14.7184 4.33987 14.4394 4.44729 14.1791C4.55472 13.9187 4.71253 13.6822 4.91166 13.4831C5.11079 13.284 5.34732 13.1261 5.60764 13.0187C5.86797 12.9113 6.14696 12.8564 6.42857 12.8571H13.5714C13.9959 12.857 14.4108 12.983 14.7635 13.219C15.1163 13.455 15.391 13.7905 15.5529 14.1829Z"/>
                                        </svg>
                                        <div class="side-navbar-nav-link-text-div d-flex position-relative">
     
                                            <div class="side-navbar-nav-link-text my-auto">
                                                CommuniTrade
                                            </div>
                                        </div>
                                    </div>
                                </a>
                                <a class="side-navbar-nav-link" href="/user/reviews">
                                    <div class="d-flex side-nav-content">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" class="side-nav-svg my-auto">
                                            <path d="M9.15316 5.40838C10.4198 3.13613 11.0531 2 12 2C12.9469 2 13.5802 3.13612 14.8468 5.40837L15.1745 5.99623C15.5345 6.64193 15.7144 6.96479 15.9951 7.17781C16.2757 7.39083 16.6251 7.4699 17.3241 7.62805L17.9605 7.77203C20.4201 8.32856 21.65 8.60682 21.9426 9.54773C22.2352 10.4886 21.3968 11.4691 19.7199 13.4299L19.2861 13.9372C18.8096 14.4944 18.5713 14.773 18.4641 15.1177C18.357 15.4624 18.393 15.8341 18.465 16.5776L18.5306 17.2544C18.7841 19.8706 18.9109 21.1787 18.1449 21.7602C17.3788 22.3417 16.2273 21.8115 13.9243 20.7512L13.3285 20.4768C12.6741 20.1755 12.3469 20.0248 12 20.0248C11.6531 20.0248 11.3259 20.1755 10.6715 20.4768L10.0757 20.7512C7.77268 21.8115 6.62118 22.3417 5.85515 21.7602C5.08912 21.1787 5.21588 19.8706 5.4694 17.2544L5.53498 16.5776C5.60703 15.8341 5.64305 15.4624 5.53586 15.1177C5.42868 14.773 5.19043 14.4944 4.71392 13.9372L4.2801 13.4299C2.60325 11.4691 1.76482 10.4886 2.05742 9.54773C2.35002 8.60682 3.57986 8.32856 6.03954 7.77203L6.67589 7.62805C7.37485 7.4699 7.72433 7.39083 8.00494 7.17781C8.28555 6.96479 8.46553 6.64194 8.82547 5.99623L9.15316 5.40838Z" fill="currentColor"/>
                                        </svg>
                                        <div class="side-navbar-nav-link-text-div d-flex">
                                            <div class="side-navbar-nav-link-text my-auto">
                                                Reviews
                                            </div>
                                        </div>
                                    </div>
                                </a>
                                <a class="side-navbar-nav-link" href="/user/tradegeek">
                                    <div class="d-flex side-nav-content">
                                        <svg fill="none" class="side-nav-svg my-auto" width="24" height="24" version="1.1" id="Icons" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 32 32" xml:space="preserve"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <style type="text/css"> .st0{fill:#FFFFFF;} </style> <g> <g> <path d="M26,7H9C8.4,7,8,6.6,8,6s0.4-1,1-1h17c0.6,0,1,0.4,1,1S26.6,7,26,7z"></path> </g> <path d="M26,8h-9v13l-3-1l-3,1V8H9C7.9,8,7,7.1,7,6s0.9-2,2-2h17c0.6,0,1-0.4,1-1s-0.4-1-1-1H9C6.8,2,5,3.8,5,6v20c0,2.2,1.8,4,4,4 h17c0.6,0,1-0.4,1-1V9C27,8.4,26.6,8,26,8z"></path> </g> </g></svg>
                                        <div class="side-navbar-nav-link-text-div d-flex">
                                            <div class="side-navbar-nav-link-text my-auto">
                                                Tradegeek
                                            </div>
                                        </div>
                                    </div>
                                </a>
                                <a class="side-navbar-nav-link" onclick="DRSModal()">
                                    <div class="d-flex side-nav-content">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 19 16" fill="none" class="my-auto">
                                            <path d="M13.1765 2.82353H15.0588V16H3.76471V2.82353H5.64706V1.88235C5.64706 1.38312 5.84538 0.904338 6.19839 0.551328C6.5514 0.198319 7.03018 0 7.52941 0H11.2941C11.7933 0 12.2721 0.198319 12.6251 0.551328C12.9782 0.904338 13.1765 1.38312 13.1765 1.88235V2.82353ZM16 2.82353H16.9412C17.4404 2.82353 17.9192 3.02185 18.2722 3.37486C18.6252 3.72787 18.8235 4.20665 18.8235 4.70588V14.1176C18.8235 14.6169 18.6252 15.0957 18.2722 15.4487C17.9192 15.8017 17.4404 16 16.9412 16H16V2.82353ZM2.82353 2.82353V16H1.88235C1.38312 16 0.904338 15.8017 0.551328 15.4487C0.198319 15.0957 0 14.6169 0 14.1176V4.70588C0 3.67059 0.847059 2.82353 1.88235 2.82353H2.82353ZM7.52941 1.88235V2.82353H11.2941V1.88235H7.52941Z"/>
                                        </svg>
                                        <div class="side-navbar-nav-link-text-div d-flex">
                                            <div class="side-navbar-nav-link-text my-auto">Disputes</div>
                                        </div>
                                    </div>
                                </a>
                                <a class="side-navbar-nav-link" onclick="UGModal()">
                                    <div class="d-flex side-nav-content">
                                            <svg class="my-auto" width="24" height="24" fill="none" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 28.989 28.988" xml:space="preserve"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g> <path d="M6.364,12.188l0.238,0.069l-0.037,2.379c-0.154-0.061-0.232-0.088-0.242-0.091C5.356,14.23,4.88,13.67,4.889,12.863 C4.898,12.096,5.39,11.869,6.364,12.188z M26.485,0.897L26.045,0L14.493,5.648L2.941,0L2.503,0.897l11.99,5.864L26.485,0.897z M7.643,16.484l-0.046,2.568l0.233,0.076c1.043,0.344,1.574,0.062,1.594-0.838c0.011-0.497-0.098-0.859-0.327-1.094 S8.382,16.725,7.643,16.484z M28.226,1.647v20.626l-13.733,6.715L0.762,22.273V1.647l13.731,6.716L28.226,1.647z M11.075,18.807 c0.023-0.953-0.174-1.68-0.591-2.174c-0.419-0.5-1.235-0.979-2.45-1.445l-0.365-0.133l0.043-2.427l0.26,0.084 c0.902,0.293,1.346,0.799,1.33,1.521l0.003,0.178l1.587,0.52l0.007-0.226c0.021-0.952-0.188-1.678-0.635-2.176 c-0.447-0.499-1.289-0.947-2.525-1.348l0.019-0.945L6.643,9.873l-0.016,0.944c-1.295-0.419-2.184-0.524-2.664-0.312 c-0.48,0.21-0.726,0.812-0.734,1.806c-0.008,1.024,0.223,1.802,0.689,2.332c0.467,0.526,1.342,1,2.627,1.422l-0.041,2.631 l-0.239-0.084c-0.655-0.217-1.076-0.441-1.263-0.68c-0.188-0.234-0.277-0.65-0.271-1.25l0.003-0.168l-1.629-0.535l-0.013,0.328 c-0.008,0.979,0.22,1.746,0.682,2.295c0.46,0.547,1.264,1.012,2.402,1.388l0.306,0.11l-0.017,1.086l1.091,0.36l0.021-1.086 l0.334,0.101c1.145,0.381,1.952,0.438,2.424,0.18C10.8,20.473,11.048,19.83,11.075,18.807z"></path> </g> </g></svg>
                                        <div class="side-navbar-nav-link-text-div d-flex">
                                            <div class="side-navbar-nav-link-text my-auto">UnityGains</div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            @php
                                // Check if user has Pro Two Year plan
                                $hasProTwoYear = false;
                                if ($user && $user->membership_type == 4) {
                                    $latestTransaction = \App\Models\Transaction::where('user_id', $user->id)
                                        ->where('status', 'completed')
                                        ->orderBy('created_at', 'desc')
                                        ->first();
                                    
                                    if ($latestTransaction && $latestTransaction->plan_duration === 'two_year') {
                                        $hasProTwoYear = true;
                                    }
                                }
                            @endphp
                            
                            @if(!$hasProTwoYear)
                            <div class="d-flex w-100">
                                <button id="upgradeMembershipBtn" class="btn-upgrade-membership mx-auto">Upgrade Membership</button>
                            </div>
                            @endif
                            <div class="side-nav-div">
                                <div class="side-navbar-nav-link-div">
                                    <a class="side-navbar-nav-link" onclick="HelpModal()">
                                        <div class="d-flex side-nav-content">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 16 16" class="my-auto">
                                                <path d="M7.96 12.8C8.24 12.8 8.4768 12.7032 8.6704 12.5096C8.864 12.316 8.96053 12.0795 8.96 11.8C8.96 11.52 8.86347 11.2832 8.6704 11.0896C8.47733 10.896 8.24053 10.7995 7.96 10.8C7.68 10.8 7.44347 10.8968 7.2504 11.0904C7.05733 11.284 6.96053 11.5205 6.96 11.8C6.96 12.08 7.0568 12.3168 7.2504 12.5104C7.444 12.704 7.68053 12.8005 7.96 12.8ZM7.24 9.72H8.72C8.72 9.28 8.77013 8.93333 8.8704 8.68C8.97067 8.42667 9.25387 8.08 9.72 7.64C10.0667 7.29333 10.34 6.9632 10.54 6.6496C10.74 6.336 10.84 5.95947 10.84 5.52C10.84 4.77333 10.5667 4.2 10.02 3.8C9.47333 3.4 8.82667 3.2 8.08 3.2C7.32 3.2 6.70347 3.4 6.2304 3.8C5.75733 4.2 5.4272 4.68 5.24 5.24L6.56 5.76C6.62667 5.52 6.7768 5.26 7.0104 4.98C7.244 4.7 7.60053 4.56 8.08 4.56C8.50667 4.56 8.82667 4.6768 9.04 4.9104C9.25333 5.144 9.36 5.40053 9.36 5.68C9.36 5.94667 9.28 6.1968 9.12 6.4304C8.96 6.664 8.76 6.88053 8.52 7.08C7.93333 7.6 7.57333 7.99333 7.44 8.26C7.30667 8.52667 7.24 9.01333 7.24 9.72ZM8 16C6.89333 16 5.85333 15.7901 4.88 15.3704C3.90667 14.9507 3.06 14.3805 2.34 13.66C1.62 12.94 1.05013 12.0933 0.6304 11.12C0.210667 10.1467 0.000533333 9.10667 0 8C0 6.89333 0.210133 5.85333 0.6304 4.88C1.05067 3.90667 1.62053 3.06 2.34 2.34C3.06 1.62 3.90667 1.05013 4.88 0.6304C5.85333 0.210667 6.89333 0.000533333 8 0C9.10667 0 10.1467 0.210133 11.12 0.6304C12.0933 1.05067 12.94 1.62053 13.66 2.34C14.38 3.06 14.9501 3.90667 15.3704 4.88C15.7907 5.85333 16.0005 6.89333 16 8C16 9.10667 15.7899 10.1467 15.3696 11.12C14.9493 12.0933 14.3795 12.94 13.66 13.66C12.94 14.38 12.0933 14.9501 11.12 15.3704C10.1467 15.7907 9.10667 16.0005 8 16Z"/>
                                            </svg>
                                            <div class="side-navbar-nav-link-text-div d-flex">
                                                <div class="side-navbar-nav-link-text my-auto">
                                                    Help
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                    <a class="side-navbar-nav-link" href="/documents">
                                        <div class="d-flex side-nav-content d-flex">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 13 16" fill="none" class="my-auto">
                                                <path d="M12.4286 6.85714H7.42857C6.97391 6.85714 6.53788 6.67653 6.21639 6.35504C5.8949 6.03355 5.71429 5.59751 5.71429 5.14286V0.142857C5.71429 0.104969 5.69923 0.0686328 5.67244 0.0418419C5.64565 0.015051 5.60932 0 5.57143 0H2.28571C1.6795 0 1.09812 0.240816 0.66947 0.66947C0.240816 1.09812 0 1.67951 0 2.28571V13.7143C0 14.3205 0.240816 14.9019 0.66947 15.3305C1.09812 15.7592 1.6795 16 2.28571 16H10.2857C10.8919 16 11.4733 15.7592 11.902 15.3305C12.3306 14.9019 12.5714 14.3205 12.5714 13.7143V7C12.5714 6.96211 12.5564 6.92578 12.5296 6.89898C12.5028 6.87219 12.4665 6.85714 12.4286 6.85714Z"/>
                                                <path d="M12.115 5.59239L6.97896 0.456318C6.96898 0.446389 6.95628 0.439634 6.94246 0.436903C6.92864 0.434172 6.91433 0.435586 6.90131 0.440967C6.8883 0.446349 6.87716 0.455458 6.86931 0.467149C6.86146 0.47884 6.85724 0.492592 6.85718 0.506676V5.14275C6.85718 5.2943 6.91738 5.43964 7.02454 5.54681C7.13171 5.65397 7.27705 5.71418 7.42861 5.71418H12.0647C12.0788 5.71412 12.0925 5.7099 12.1042 5.70204C12.1159 5.69419 12.125 5.68306 12.1304 5.67004C12.1358 5.65703 12.1372 5.64271 12.1345 5.62889C12.1317 5.61508 12.125 5.60238 12.115 5.59239Z"/>
                                            </svg>
                                            <div class="side-navbar-nav-link-text-div d-flex">
                                                <div class="side-navbar-nav-link-text my-auto">Documentation</div>
                                            </div>
                                        </div>
                                    </a>
                                    <a class="side-navbar-nav-link" href="https://login.circle.so/destroy?clear_session_only=true&redirect_back_url=https%3A%2F%2Fcommunitrade.tradersunited.org%2Fusers%2Fsign_in%23email">
                                        <div class="d-flex side-nav-content d-flex">
                                            <svg width="20" height="20" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" class="my-auto">
                                                <path d="M1.77778 16C1.28889 16 0.870519 15.8261 0.522667 15.4782C0.174815 15.1304 0.000592593 14.7117 0 14.2222V1.77778C0 1.28889 0.174222 0.870519 0.522667 0.522667C0.871111 0.174815 1.28948 0.000592593 1.77778 0H8V1.77778H1.77778V14.2222H8V16H1.77778ZM11.5556 12.4444L10.3333 11.1556L12.6 8.88889H5.33333V7.11111H12.6L10.3333 4.84444L11.5556 3.55556L16 8L11.5556 12.4444Z"/>
                                            </svg>
                                            <div class="side-navbar-nav-link-text-div d-flex">
                                                <div class="side-navbar-nav-link-text my-auto">Sign out</div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-9 col-xl-9 col-xxl-8 p-lg-2 p-0 main-div">
                    <div class="main">
                    @yield('content')
                    </div>
                </div>
                <div class="col-2 p-2 user_header-ads-space"></div>
            </div>
        </div>

        <div class="offcanvas offcanvas-end offcanvas-dark" data-bs-scroll="true" data-bs-backdrop="false" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel" style="margin-top: 64px;background: #FBFBFB !important;">
            <div class="offcanvas-header">
                <div class="search-div-2 m-auto" style="z-index: 3">
                    <img src="{{ asset ('assets/images/circum_search.webp') }}" alt="" width="24px" height="24px">
                    <input type="text" class="form-control nav-search" id="nav-search-2" aria-describedby="emailHelp" placeholder="Search on TradersUnited">
                    <div id="suggestions-2" class="dropdown-suggestions" style="padding: 12px; border: none"></div>
                </div>
            </div>
            <div class="offcanvas-body" style="padding-top: 0px">
                <div>
                    @guest
                    <div class="d-flex mb-3"  style="max-width: 200px;margin: auto;justify-content: space-between;">
                        <div class=" d-flex">
                            <ul class="navbar-nav navbar-login m-auto">
                                <a class="nav-signUp" href="/register">SignUp</a>
                            </ul>
                        </div>

                        <div class="border-line my-auto"></div>

                        <div class="col-4">
                            <a id="loginButton" type="button" class="btn btn-login m-auto" href="/login">Login</a>
                        </div>
                    </div>
                    @else
                    <div class="d-flex mb-3"  style="max-width: 150px;margin: auto;flex-direction: column"></div>
                    @endguest
                    <ul class="navbar-nav d-flex navbar-link ms-auto" style="padding: 12px">
                        @guest

                        @else
                        <li class="nav-item d-block" >
                            <div class="nav-h11 fw-bold mb-2">User Menu</div>
                            <div style="border-left: 1px solid #E6E7E7">
                                <a class="nav-h11 mb-2 d-block ms-3" href="/user/dashboard">Dashboard</a>
                                <a class="nav-h11 mb-2 d-block ms-3" href="/user/notification">Notification</a>
                                <a class="nav-h11 mb-2 d-block ms-3" href="https://communitrade.tradersunited.org/">CommuniTrade</a>
                                <a class="nav-h11 mb-2 d-block ms-3" href="/user/reviews">Reviews</a>
                                <a class="nav-h11 mb-2 d-block ms-3" onclick="DRSModal()">Dispute</a>
                                <a class="nav-h11 mb-2 d-block ms-3" onclick="UGModal()">UnityGains</a>
                                <a class="nav-h11 mb-2 d-block ms-3" onclick="HelpModal()">Help</a>
                                <a class="nav-h11 mb-2 d-block ms-3" href="https://login.circle.so/destroy?clear_session_only=true&redirect_back_url=https%3A%2F%2Fcommunitrade.tradersunited.org%2Fusers%2Fsign_in%23email">Sign out</a>
                            </div>
                        </li>
                        @endguest
                        <li class="nav-item d-block" >
                            <div class="nav-h11 fw-bold mb-2">Organization</div>
                            <div style="border-left: 1px solid #E6E7E7">
                                <a class="nav-h11 mb-2 d-block ms-3" href="/about">About TRU</a>
                                <a class="nav-h11 mb-2 d-block ms-3" href="/alliance">TRU Alliance</a>
                                <a class="nav-h11 mb-2 d-block ms-3" href="/documents">Documents</a>
                                <a class="nav-h11 mb-2 d-block ms-3" href="/membership-plans">Membership</a>
                                <a class="nav-h11 mb-2 d-block ms-3" href="/partnership-program">Partnership Program</a>
                            </div>
                        </li>
                        <li class="nav-item d-block">
                            <a class="nav-h11 fw-bold" href="/communitrade">CommuniTrade</a>
                        </li>
                        <li class="nav-item d-block">
                            <a class="nav-h11 fw-bold" href="/dispute-resolution">Dispute Resolution</a>
                        </li>
                        <li class="nav-item d-block">
                        <a class="nav-h11 fw-bold" href="/unitygains">UnityGains</a>
                        </li>
                        <li class="nav-item d-block">
                            <div class="nav-h11 fw-bold mb-2">Resources</div>
                            <div style="border-left: 1px solid #E6E7E7">
                                <a class="nav-h11 mb-2 d-block ms-3" href="/tradegeek/forex">TradeGeek</a>
                                <a class="nav-h11 mb-2 d-block ms-3" href="/blog">Blog</a>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        
        <script src="{{ asset ('assets/js/bootstrap.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>

        <script>
            document.addEventListener("DOMContentLoaded", function() {  
                window.addEventListener('load', highlightCurrentPage);
            });
            function highlightCurrentPage() {
                var currentPage = window.location.pathname; 
                var sidenavLinks = document.querySelectorAll('.side-navbar-nav-link-div a');
                sidenavLinks.forEach(function(link) {
                    link.classList.remove('active-side-nav-link');
                });
                sidenavLinks.forEach(function(link) {
                    var linkHref = link.getAttribute('href');
                    // Exact match
                    if (linkHref === currentPage) {
                        link.classList.add('active-side-nav-link');
                    }
                    // Special case for TradeGeek - match any tradegeek subpages
                    else if (linkHref === '/user/tradegeek' && currentPage.startsWith('/user/tradegeek')) {
                        link.classList.add('active-side-nav-link');
                    }
                });
            }
        </script>
    </body>
    @include('pages.components.script.bootstrap_js')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function redirectToSearch(){const searchValue=document.getElementById('nav-search').value.trim();if(searchValue){window.location.href=`/search?value=${encodeURIComponent(searchValue)}`}}
        document.getElementById('nav-search').addEventListener('keypress',function(event){if(event.key==='Enter'){redirectToSearch()}});
        function UGModal() {
            Swal.fire({
                title: "You're just one step away from UnityGains!",
                html: "TradersUnited reimagines profit-sharing through UnityGains—an exclusive benefit for Standard, Prime, and Pro members. Discover all the amazing features, support, and benefits once you upgrade your membership.",
                imageUrl: `{{ asset ('assets/images/about-images/third-section/card-1-img.webp') }}`,
                imageWidth: 200,
                imageHeight: "auto", 
                confirmButtonText: "Explore Plans",
                showCloseButton: true
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "/membership-plans";
                } else if (result.isDenied) {
                    console.error("The user denied the action.");
                } else {
                    console.error("An unexpected error occurred.");
                }
            }).catch((error) => {
                console.error("An error occurred while showing the Swal modal:", error);
            });
        }
    </script>

    
    <script>
        function getQueryParam(name) {
        const urlParams = new URLSearchParams(window.location.search);
        return urlParams.get(name);
        }
        const afsrcValue = getQueryParam('afsrc');
        if (afsrcValue) {
            document.cookie = `afsrc=${afsrcValue}; path=/; max-age=86400`;
        } else {
        }
    </script>

    <script>
        document.addEventListener('gesturestart', function (e) {
        e.preventDefault();
        });
        document.addEventListener('gesturechange', function (e) {
        e.preventDefault();
        });
        document.addEventListener('gestureend', function (e) {
        e.preventDefault();
        });
    </script>
    <!-- <script>
        window.$zoho = window.$zoho || {};
        $zoho.salesiq = $zoho.salesiq || {
            ready: function () {
                $zoho.salesiq.chat.defaultdepartment("Traders United");
            }
        };
    </script>
    <script id="zsiqscript" src="https://salesiq.zohopublic.com/widget?wc=siqf582a778b58cb4b073625c4258b58c3dacbcf64db7c4207130c3746ad1aa3d1e" defer></script>
    <script type="text/javascript" id="zsiqchat">
        var $zoho = $zoho || {};
        $zoho.salesiq = $zoho.salesiq || {
            widgetcode: "siqf582a778b58cb4b073625c4258b58c3dacbcf64db7c4207130c3746ad1aa3d1e", 
            values: {}, 
            ready: function() {}
        };
        var d = document;
        var s = d.createElement("script");
        s.type = "text/javascript";
        s.id = "zsiqscript";
        s.defer = true;
        s.src = "https://salesiq.zohopublic.com/widget";
        var t = d.getElementsByTagName("script")[0];
        t.parentNode.insertBefore(s, t);
    </script>
    <script>
            $zoho.salesiq.ready = function() {
            $zoho.salesiq.privacy.trackingbannercontent({
                'description': 'TRU uses cookies to ensure a smooth browsing experience, analyze site traffic, and automate necessary processes.',
                'acceptbutton': 'Accept All',
                'declinebutton': 'Preferences',
                'policytextandlink': {
                    'text': 'Check Cookie Policy',
                    'link': 'https://tradersunited.org/cookie-policy'
                }
            });
            $zoho.salesiq.floatbutton.visible("hide");
            $zoho.salesiq.chatwindow.visible("hide");
            if (window.location.href === "https://tradersunited.org/dispute-resolution") {
                $zoho.salesiq.floatbutton.visible("show");
                $zoho.salesiq.chatwindow.visible("show");
                $zoho.salesiq.chat.defaultdepartment("TRU Dispute Resolution");
            } else if (
                window.location.href.startsWith("https://tradersunited.org/user/") || 
                window.location.href.startsWith("https://communitrade.tradersunited.org")
            ) {
                $zoho.salesiq.floatbutton.visible("show");
                $zoho.salesiq.chatwindow.visible("show");

                $zoho.salesiq.chat.defaultdepartment("TradersUnited");
            }
        };
    </script> -->

    <!-- <script>
        window.$zoho = window.$zoho || {};
        $zoho.salesiq = $zoho.salesiq || {
            ready: function() {
                setTimeout(function() {
                    $zoho.salesiq.chat.defaultdepartment("Traders United");
                }, 1000); // 1-second delay
            }
        };
    </script>

    <script id="zsiqscript" src="https://salesiq.zohopublic.com/widget?wc=siqf582a778b58cb4b073625c4258b58c3dacbcf64db7c4207130c3746ad1aa3d1e" defer></script>


    <script>
        window.addEventListener('load', function() {
            (function(c,l,a,r,i,t,y){
                c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
                t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
                y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
            })(window, document, "clarity", "script", "mywl6r6dwz");

            (function(w,d,s,l,i){
                w[l]=w[l]||[];
                w[l].push({'gtm.start': new Date().getTime(),event:'gtm.js'});
                var f=d.getElementsByTagName(s)[0], j=d.createElement(s), dl=l!='dataLayer'?'&l='+l:'';
                j.async=true;
                j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;
                f.parentNode.insertBefore(j,f);
            })(window,document,'script','dataLayer','GTM-5LRR3TGP');
        });
    </script> -->

    <!-- <script>
        !function(f,b,e,v,n,t,s)
        {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
        n.callMethod.apply(n,arguments):n.queue.push(arguments)};
        if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
        n.queue=[];t=b.createElement(e);t.async=!0;
        t.src=v;s=b.getElementsByTagName(e)[0];
        s.parentNode.insertBefore(t,s)}(window, document,'script',
        'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '953003186568550');
        fbq('track', 'PageView');
    </script>

    <noscript>
        <img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=953003186568550&ev=PageView&noscript=1"/>
    </noscript>


    <noscript>
        <iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5LRR3TGP" height="0" width="0" style="display:none;visibility:hidden"></iframe>
    </noscript> -->

    <script>
        // Upgrade Membership Button Handler
        document.addEventListener('DOMContentLoaded', function() {
            const upgradeMembershipBtn = document.getElementById('upgradeMembershipBtn');
            
            if (upgradeMembershipBtn) {
                upgradeMembershipBtn.addEventListener('click', function() {
                    const button = this;
                    const originalText = button.textContent;
                    
                    // Show loading state
                    button.textContent = 'Opening...';
                    button.disabled = true;
                    
                    // Create customer portal session
                    fetch('/stripe/customer-portal', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Redirect to Stripe Customer Portal
                            window.location.href = data.url;
                        } else {
                            alert('Failed to open subscription management: ' + (data.error || 'Unknown error'));
                            button.textContent = originalText;
                            button.disabled = false;
                        }
                    })
                    .catch(error => {
                        console.error('Error opening customer portal:', error);
                        alert('Failed to open subscription management. Please try again.');
                        button.textContent = originalText;
                        button.disabled = false;
                    });
                });
            }
        });
    </script>

</html>