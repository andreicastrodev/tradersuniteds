<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, maximum-scale=1, minimum-scale=1">
        <title><?php echo e($title); ?></title>
        <link rel="shortcut icon" href="<?php echo e(asset('favicon.ico')); ?>" type="image/x-icon"/>
        <link rel="preload" href="https://tradersunited.org/assets/font/Jqz55SSPQuCQF3t8uOwiUL-taUTtap9Gayo.woff2" as="font" type="font/woff2" crossorigin="anonymous">
        <link rel="preload" as="image" href="<?php echo e(asset('assets/images/logo.webp')); ?>?v=1.0.1">
        <link rel="preload" as="image" href="<?php echo e(asset('assets/images/circum_search.webp')); ?>">
        <meta name="ahrefs-site-verification" content="04f3582c57c22b284322904004fefed6215b71a67fa5469227af19845036263c">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
        <?php if(!empty($meta_description)): ?>
            <meta name="description" content="<?php echo e($meta_description); ?>">
        <?php endif; ?>
        <?php echo $__env->make('pages.components.bootstrap', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->make('pages.components.navbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->make('pages.components.swiper', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->make('pages.components.aos', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->make('pages.components.pages.button_css', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->make('pages.components.subpage_footer_css', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->yieldContent('additional-head-content'); ?>
        <style>
            *, .row {
                margin: 0;
            }
            .row>* {
                max-width: 100%;
                padding-right: calc(var(--bs-gutter-x)* .5);
                padding-left: calc(var(--bs-gutter-x)* .5);
            }
            p {
                margin: 0px;
            }
        </style>
        <style>
            html,body{margin:0;padding:0}html.lenis{height:auto}.lenis.lenis-smooth{scroll-behavior:auto}.lenis.lenis-smooth [data-lenis-prevent]{overscroll-behavior:contain}.lenis.lenis-stopped{overflow:hidden}.lenis.lenis-scrolling iframe{pointer-events:none}.no-select{user-select:none}html{scrollbar-width:none;-ms-overflow-style:none}html::-webkit-scrollbar{width:0;height:0}@media (max-width:767px){.scroll-indicator{display:none}}
        </style>
        <link rel="preload" href="https://cdn.jsdelivr.net/npm/intl-tel-input@20.0.5/build/css/intlTelInput.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
        <noscript>
            <link href="https://cdn.jsdelivr.net/npm/intl-tel-input@20.0.5/build/css/intlTelInput.css" rel="stylesheet">
        </noscript>

        <script>    
            if (window.location.href.endsWith('#')) {       
                window.location.href = window.location.href.slice(0, -1);
            }
        </script>
    </head>
    <body style="background: #131313">
        <div class="scroll-indicator" style="z-index: 9999;position: fixed; width: 6px; height: calc(var(--vh, 1vh) * 20); top: calc(var(--vh, 1vh) * 40); background-color: #0000001a; border-radius: 3px; right: 16px;">
            <div class="scroll-indicator-bar" style="cursor: grab;position: absolute; width: 100%; height: 43.2px; background-color: #131313; transform-origin: 0 0; border-radius: 3px;"></div>
        </div>
        <nav class="navbar navbar-expand-lg fixed-top">
            <a class="navbar-brand" href="/" alt="TRU-logo" aria-label="TRU Logo">
                <img fetchpriority="high" src="<?php echo e(asset ('assets/images/logo.webp')); ?>?v=1.0.3"  title="Dark TradersUnited (TRU) logo set" alt="Logo of TRU TradersUnited with a dark background and the text 'tr.u TradersUnited' in light grey and blue" width="200" height="45"/>
            </a>
            <div class="nav-menu">
                <div class="search-div" >
                <img fetchpriority="high" src="<?php echo e(asset ('assets/images/circum_search.webp')); ?>" alt="An icon of a magnifying glass represents search engine" width="24" height="24">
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
                    <a class="nav-h11 dropdown-toggle active navbar-dropdown" data-bs-toggle="dropdown" aria-expanded="false" href="#">Organization</a>
                    <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-navs">
                        <li><a class="dropdown-item" href="/about">About TRU</a></li>
                        <li><a class="dropdown-item" href="/alliance">TRU Alliance</a></li>
                        <li><a class="dropdown-item" href="/documents">Documents</a></li>
                        <li><a class="dropdown-item" href="/membership-plans">Membership</a></li>
                        <li><a class="dropdown-item" href="/partnership-program">Partnership Program</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown lg-nav-link">
                    <a class="nav-h11 dropdown-toggle active navbar-dropdown" data-bs-toggle="dropdown" aria-expanded="false" href="#">Solutions</a>
                    <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-navs">
                        <li><a class="dropdown-item" href="/communitrade">CommuniTrade</a></li>
                        <li><a class="dropdown-item" href="/dispute-resolution">Dispute&nbsp;Resolution</a></li>
                        <li><a class="dropdown-item" href="/unitygains">UnityGains</a></li>
                    </ul>
                </li>
                <li class="nav-item xl-nav-link">
                    <a class="nav-h11" href="/communitrade">CommuniTrade</a>
                </li>
                <li class="nav-item xl-nav-link">
                    <a class="nav-h11" href="/dispute-resolution">Dispute&nbsp;Resolution</a>
                </li>
                <li class="nav-item xl-nav-link">
                    <a class="nav-h11" href="/unitygains">UnityGains</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-h11 dropdown-toggle active navbar-dropdown" data-bs-toggle="dropdown" aria-expanded="false" href="#">Resources</a>
                    <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-navs">
                        <li><a class="dropdown-item" href="/tradegeek/forex">TradeGeek</a></li>
                        <li><a class="dropdown-item" href="https://blog.tradersunited.org/">Blog</a></li>
                    </ul>
                </li>
                </ul>
                <?php if(auth()->guard()->guest()): ?>
                <div class="navbar-nav navbar-login ms-auto">
                <a class="nav-signUp" href="/register">Sign&nbsp;Up</a>
                </div>
                <div class="border-line"></div>
                <a id="loginButton" type="button" class="btn btn-login m-auto" href="/login">Login</a>
                <?php else: ?>
                <div class="border-line"></div>
                <div class="dropdown user-dropdown" id="user-dropdown">
                <a id="UserProfile" class="m-auto dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                <img src="<?php echo e(!empty($communityInfo['avatar_url']) ? 'https://communitrade.tradersunited.org/' . $communityInfo['avatar_url'] : asset('assets/images/user/user/default_person.webp')); ?>" alt="" class="preview-4">
                </a>
                <ul class="dropdown-menu user-dropdown-menu">
                    <img src="<?php echo e(!empty($communityInfo['avatar_url']) ? 'https://communitrade.tradersunited.org/' . $communityInfo['avatar_url'] : asset('assets/images/user/user/default_person.webp')); ?>" alt="" class="user-dropdown-img d-flex">
                    <h3 class="User-dropdown-name"><?php echo e($communityInfo['first_name']); ?> <?php echo e($communityInfo['last_name']); ?></h3>
                    <div class="dropdown-item-divider"></div>
                    <li class="dropdown-item user-link">
                        <a class="d-flex user-dropdown-items" href="/user/dashboard">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 18" fill="#131313" class="side-nav-svg my-auto">
                            <path d="M0  18V6L8 0L16 6V18H10V11H6V18H0Z"/>
                            </svg>
                            <span class="user-dropdown-item my-auto">Dashboard</span>
                        </a>
                    </li>
                    <li class="dropdown-item user-link d-flex">
                        <a class="d-flex user-dropdown-items" href="https://communitrade.tradersunited.org/">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 20 20" fill="#131313" class="side-nav-svg my-auto">
                            <path d="M2.85714 2.85714C2.85714 2.09938 3.15816 1.37266 3.69398 0.836838C4.2298 0.30102 4.95652 0 5.71429 0C6.47205 0 7.19877 0.30102 7.73459 0.836838C8.27041 1.37266 8.57143 2.09938 8.57143 2.85714C8.57143 3.6149 8.27041 4.34163 7.73459 4.87745C7.19877 5.41327 6.47205 5.71429 5.71429 5.71429C4.95652 5.71429 4.2298 5.41327 3.69398 4.87745C3.15816 4.34163 2.85714 3.6149 2.85714 2.85714ZM12.5414 5.12L12.6014 5.16571C13.2076 5.61501 13.9668 5.80631 14.7135 5.69787C15.4601 5.58944 16.1336 5.19006 16.5869 4.58691C17.0402 3.98375 17.2365 3.22579 17.133 2.47843C17.0295 1.73107 16.6345 1.05499 16.0344 0.597731C15.4342 0.140475 14.6776 -0.0608335 13.9296 0.0377388C13.1815 0.136311 12.5029 0.526761 12.0416 1.12388C11.5804 1.721 11.3741 2.4763 11.4678 3.22496C11.5614 3.97363 11.9474 4.65486 12.5414 5.12ZM7.52571 7.14286C7.70515 6.80309 7.95127 6.50301 8.24935 6.26056C8.54744 6.01811 8.89136 5.83827 9.26055 5.73181C9.62975 5.62535 10.0166 5.59445 10.398 5.64096C10.7794 5.68747 11.1475 5.81043 11.4803 6.00249C11.8131 6.19455 12.1038 6.45177 12.3348 6.75874C12.5659 7.06572 12.7327 7.41616 12.8253 7.78909C12.9178 8.16201 12.9341 8.54977 12.8733 8.92917C12.8125 9.30856 12.6758 9.6718 12.4714 9.99714C12.0782 10.623 11.4576 11.0722 10.7402 11.2502C10.0228 11.4282 9.26426 11.3212 8.62404 10.9517C7.98382 10.5822 7.51172 9.97898 7.30691 9.26873C7.1021 8.55848 7.18053 7.7965 7.52571 7.14286ZM2.14286 7.14286H5.95714C5.70325 7.86794 5.64804 8.64776 5.79726 9.40138C5.94648 10.155 6.29468 10.8549 6.80571 11.4286H6.42857C5.69205 11.4285 4.9735 11.656 4.37126 12.08C3.76903 12.504 3.31254 13.1037 3.06429 13.7971C2.58476 13.6045 2.13578 13.3432 1.73143 13.0214C0.657143 12.1571 0 10.88 0 9.28571C0 8.71739 0.225765 8.17235 0.627628 7.77049C1.02949 7.36862 1.57454 7.14286 2.14286 7.14286ZM13.5714 11.4286C15.1214 11.4286 16.4414 12.4157 16.9357 13.7971C17.4214 13.5986 17.87 13.34 18.2686 13.0214C19.3429 12.1571 20 10.88 20 9.28571C20 8.71739 19.7742 8.17235 19.3724 7.77049C18.9705 7.36862 18.4255 7.14286 17.8571 7.14286H14.0429C14.2 7.59 14.2857 8.07143 14.2857 8.57143C14.287 9.62588 13.8983 10.6436 13.1943 11.4286H13.5714ZM15.5529 14.1829C15.6571 14.4343 15.7143 14.7114 15.7143 15C15.7143 16.5943 15.0586 17.8714 13.9829 18.7357C12.9243 19.5857 11.5043 20 10 20C8.49571 20 7.07571 19.5857 6.01714 18.7357C4.94286 17.8714 4.28571 16.5943 4.28571 15C4.28496 14.7184 4.33987 14.4394 4.44729 14.1791C4.55472 13.9187 4.71253 13.6822 4.91166 13.4831C5.11079 13.284 5.34732 13.1261 5.60764 13.0187C5.86797 12.9113 6.14696 12.8564 6.42857 12.8571H13.5714C13.9959 12.857 14.4108 12.983 14.7635 13.219C15.1163 13.455 15.391 13.7905 15.5529 14.1829Z"/>
                            </svg>
                            <span class="user-dropdown-item">CommuniTrade</span>
                        </a>
                    </li>
                    <li class="dropdown-item user-link d-flex">
                     <a class="d-flex user-dropdown-items" href="https://login.circle.so/destroy?clear_session_only=true&redirect_back_url=https%3A%2F%2Fcommunitrade.tradersunited.org%2Fusers%2Fsign_in%23email">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" class="side-nav-svg my-auto" fill="#131313">
                           <path d="M1.77778 16C1.28889 16 0.870519 15.8261 0.522667 15.4782C0.174815 15.1304 0.000592593 14.7117 0 14.2222V1.77778C0 1.28889 0.174222 0.870519 0.522667 0.522667C0.871111 0.174815 1.28948 0.000592593 1.77778 0H8V1.77778H1.77778V14.2222H8V16H1.77778ZM11.5556 12.4444L10.3333 11.1556L12.6 8.88889H5.33333V7.11111H12.6L10.3333 4.84444L11.5556 3.55556L16 8L11.5556 12.4444Z" fill="#131313" />
                        </svg>
                        <span class="user-dropdown-item">Sign out</span>
                     </a>
                  </li>
                </ul>
                </div>
                <?php endif; ?>
            </div>
        </nav>
        <?php echo $__env->yieldContent('content'); ?>
        <footer id="footer-section" class="footer-section">
            <div class="footer-section-container row">
                <div class="col-12 footer-nav row">
                    <div class=" col-12 col-xl-4 my-2">
                        <div class="footer-logo">
                            <svg xmlns="http://www.w3.org/2000/svg" width="200" height="45" viewBox="0 0 200 42" fill="none">
                                <path d="M35.6386 0H6.36142C2.84811 0 0 2.84811 0 6.36142V35.6386C0 39.1519 2.84811 42 6.36142 42H35.6386C39.1519 42 42 39.1519 42 35.6386V6.36142C42 2.84811 39.1519 0 35.6386 0Z" fill="#414141"/>
                                <path d="M4.56592 15.2597H11.8703V18.2395H4.56592V15.2597ZM7.07984 29.1344C6.47145 28.4744 6.16726 27.498 6.16726 26.2053V10.9565H9.74462V25.7355C9.74462 26.0973 9.81964 26.3752 9.96968 26.569C10.0446 26.6668 10.1441 26.7452 10.259 26.7971C10.3739 26.8489 10.5006 26.8725 10.6275 26.8657H11.8703V30.1305H9.95484C8.64656 30.1273 7.68823 29.7953 7.07984 29.1344Z" fill="#E6E7E7"/>
                                <path d="M13.6963 15.7219H17.1507V30.1307H13.6963V15.7219ZM20.8962 18.8844C20.5366 18.7533 20.1558 18.69 19.773 18.6975C18.9409 18.6975 18.2957 18.9452 17.8372 19.4405C17.3788 19.9359 17.1496 20.6238 17.1496 21.5045L16.8584 18.2434C17.222 17.4466 17.783 16.7558 18.4882 16.2368C19.1314 15.7696 19.9066 15.5194 20.7014 15.5224C21.2827 15.5145 21.8607 15.6108 22.408 15.8068C22.9059 15.9898 23.3598 16.2758 23.7398 16.6461L21.7146 19.4371C21.4884 19.1918 21.2082 19.0026 20.8962 18.8844Z" fill="#E6E7E7"/>
                                <path d="M28.0009 24.2766C28.0009 25.1285 28.2291 25.7875 28.6856 26.2536C29.142 26.7196 29.785 26.9531 30.6147 26.9538C31.4437 26.9538 32.0817 26.7342 32.5289 26.2948C32.9761 25.8555 33.1986 25.2244 33.1962 24.4016L33.3925 27.481C33.1146 28.2282 32.63 28.8824 31.9944 29.3685C31.3417 29.8774 30.5451 30.1314 29.6045 30.1307C28.0298 30.1307 26.8114 29.6268 25.9494 28.619C25.0873 27.6113 24.6551 26.1871 24.6528 24.3466V15.522H28.0009V24.2766ZM33.1962 15.522H36.5224V29.9232H33.1962V15.522Z" fill="#1681C2"/>
                                <path d="M21.4575 30.1302C22.2138 30.1302 22.827 29.5171 22.827 28.7607C22.827 28.0043 22.2138 27.3911 21.4575 27.3911C20.7011 27.3911 20.0879 28.0043 20.0879 28.7607C20.0879 29.5171 20.7011 30.1302 21.4575 30.1302Z" fill="#E7AA2D"/>
                                <path d="M121.33 19.8079C120.88 18.4807 119.766 17.9356 118.155 17.9356C116.282 17.9356 115.239 18.8125 115.239 19.9738C115.239 21.0403 115.903 21.6091 117.491 21.9883L119.458 22.4386C121.757 22.9838 123.155 23.4815 123.155 25.6856C123.155 28.2215 120.809 29.2169 118.273 29.2169C115.595 29.2169 113.533 28.0793 113.201 25.496H114.789C115.168 27.2972 116.614 27.8897 118.273 27.8897C120.003 27.8897 121.473 27.2024 121.473 25.6856C121.473 24.3584 120.596 24.0266 119.174 23.6948L116.97 23.1734C114.789 22.6519 113.651 21.6565 113.651 19.9501C113.651 17.8645 115.453 16.6084 118.155 16.6084C120.619 16.6084 122.373 17.6986 122.871 19.8079H121.33Z" fill="#1681C2"/>
                                <path d="M111.322 16.6084C111.583 16.6084 111.844 16.6084 112.152 16.6558V18.1726C111.844 18.1489 111.607 18.1489 111.441 18.1489C108.905 18.1489 107.435 19.5235 107.009 21.7513V29.051H105.326V16.7269H107.009V19.8316C107.364 18.1489 108.858 16.6084 111.322 16.6084Z" fill="#1681C2"/>
                                <path d="M103.165 22.9364C103.165 23.126 103.165 23.3156 103.142 23.5289H93.6854C93.875 26.5862 95.5103 27.8897 97.8566 27.8897C99.3971 27.8897 100.369 27.5105 101.151 26.3966H102.739C101.72 28.3874 100.156 29.2169 97.7618 29.2169C94.6808 29.2169 92.0264 27.1787 92.0264 22.9127C92.0264 18.5992 94.7993 16.6084 97.7144 16.6084C100.677 16.6084 103.165 18.5992 103.165 22.9364ZM93.6854 22.3438H101.554C101.506 19.4287 99.9422 17.9356 97.7144 17.9356C95.5814 17.9356 93.875 19.3339 93.6854 22.3438Z" fill="#1681C2"/>
                                <path d="M83.9154 16.6086C85.7877 16.6086 87.3756 17.5329 88.1814 19.1208V12.3188H89.8642V29.0512H88.1814V26.4679C87.4704 28.0558 86.001 29.2171 83.9628 29.2171C81.2373 29.2171 78.4644 27.2737 78.4644 22.8891C78.4644 18.552 81.261 16.6086 83.9154 16.6086ZM84.1998 27.7951C86.3091 27.7951 88.2525 26.2072 88.2525 22.8891C88.2525 19.4763 86.3091 18.0306 84.1998 18.0306C82.0431 18.0306 80.0997 19.5237 80.0997 22.8891C80.0997 26.2783 82.0431 27.7951 84.1998 27.7951Z" fill="#1681C2"/>
                                <path d="M76.2986 27.0839C76.2986 27.7238 76.5356 27.9845 77.2229 27.9608V29.0273C76.9859 29.1221 76.7963 29.1458 76.5119 29.1458C75.398 29.1458 74.7581 28.7192 74.7581 27.4157V26.444C74.4263 27.155 73.0043 29.2169 69.9707 29.2169C67.6717 29.2169 65.9653 27.9608 65.9653 25.5671C65.9653 23.4578 67.3399 22.3912 70.2788 21.9646C71.7719 21.7276 73.739 21.4906 74.6159 21.0166V20.827C74.6159 18.6229 73.5731 17.9119 71.4875 17.9119C69.4967 17.9119 68.5487 18.6229 68.3591 19.8079H66.7474C67.0081 17.6749 68.7383 16.6084 71.5112 16.6084C74.7107 16.6084 76.2986 17.8408 76.2986 21.2299V27.0839ZM74.6159 25.1168V22.1305C73.9523 22.5097 72.1985 22.7942 70.4921 23.0549C68.3354 23.4104 67.648 24.1688 67.648 25.5197C67.648 26.9891 68.6435 27.9371 70.3262 27.9371C73.0043 27.9371 74.3078 25.7804 74.6159 25.1168Z" fill="#1681C2"/>
                                <path d="M64.3843 16.6084C64.645 16.6084 64.9057 16.6084 65.2138 16.6558V18.1726C64.9057 18.1489 64.6687 18.1489 64.5028 18.1489C61.9669 18.1489 60.4975 19.5235 60.0709 21.7513V29.051H58.3882V16.7269H60.0709V19.8316C60.4264 18.1489 61.9195 16.6084 64.3843 16.6084Z" fill="#1681C2"/>
                                <path d="M57.9887 12.4609V14.0252H52.7035V29.0511H50.9497V14.0252H45.6646V12.4609H57.9887Z" fill="#1681C2"/>
                                <path d="M193.345 16.9548C195.021 16.9548 196.215 17.8999 196.606 18.5914V12.7827H199.957V29.0561H196.606V27.2352C196.606 27.5118 195.71 29.2175 193.414 29.2175C191.187 29.2175 188.088 27.5579 188.088 23.0631C188.088 18.6605 191.164 16.9548 193.345 16.9548ZM194.08 26.4976C195.549 26.4976 196.743 25.3912 196.743 23.0631C196.743 20.7581 195.549 19.6747 194.08 19.6747C192.542 19.6747 191.325 20.6889 191.325 23.0631C191.325 25.4603 192.542 26.4976 194.08 26.4976Z" fill="#fff"/>
                                <path d="M186.262 23.6845C186.262 23.9076 186.262 24.0861 186.238 24.2869H177.706C177.965 26.0718 178.928 26.8081 180.597 26.8081C181.89 26.8081 182.595 26.4065 182.948 25.7372H185.933C185.227 28.0798 183.371 29.2177 180.409 29.2177C177.636 29.2177 174.392 27.589 174.392 23.3275C174.392 18.9992 177.612 17.3481 180.433 17.3481C183.465 17.3481 186.262 18.9992 186.262 23.6845ZM177.73 22.2789H182.995C182.948 20.7618 182.054 19.7578 180.433 19.7578C178.928 19.7578 177.988 20.5833 177.73 22.2789Z" fill="#fff"/>
                                <path d="M172.182 26.5438C172.542 26.5438 172.951 26.4965 173.479 26.3782V28.8626C172.951 29.0756 172.134 29.2175 171.197 29.2175C169.034 29.2175 167.328 28.626 167.328 25.6684V19.4691H165.262V16.7718H167.328V13.6958H170.836V16.7718H173.359V19.4691H170.836V25.2898C170.836 26.0469 171.172 26.5438 172.182 26.5438Z" fill="#fff"/>
                                <path d="M159.784 17.3481H163.436V29.2177H159.784V17.3481Z" fill="#fff"/>
                                <path d="M153.548 17.3481C156.098 17.3481 157.957 18.569 157.957 22.1412V29.2177H154.478V22.3221C154.478 20.6942 153.5 20.0838 152.261 20.0838C150.521 20.0838 149.687 21.5308 149.568 22.2768V29.2177H146.088V17.4612H149.568V19.7899C149.925 18.976 151.26 17.3481 153.548 17.3481Z" fill="#fff"/>
                                <path d="M143.349 22.727C143.349 26.8995 140.548 29.2175 136.513 29.2175C132.43 29.2175 129.653 26.8995 129.653 22.727V12.7827H133.285V22.588C133.285 24.9987 134.495 26.1577 136.513 26.1577C138.531 26.1577 139.717 24.9987 139.717 22.588V12.7827H143.349V22.727Z" fill="#fff"/>
                                <path d="M161.61 15.5218C162.618 15.5218 163.436 14.7042 163.436 13.6957C163.436 12.6872 162.618 11.8696 161.61 11.8696C160.601 11.8696 159.784 12.6872 159.784 13.6957C159.784 14.7042 160.601 15.5218 161.61 15.5218Z" fill="#E7AA2D"/>
                            </svg>
                        </div>
                        <div>
                            <p class="footer-details">
                                <span class="fw-bold">TRU Innovations PTE. LTD.</span><br>
                                Singapore Registration UEN: 202448712D <br>
                                Address: 7500A Beach Road, #09-324 The Plaza, Singapore 199591
                            </p>
                        </div>
                        <div class="d-flex footer-socials">
                            <a class="footer-socials-logo" href="https://www.facebook.com/TradersUnitedOrg" aria-label="TradersUnited on Facebook" title="TradersUnited on Facebook">
                                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none">
                                    <path d="M15.1199 5.32003H16.9999V2.14003C16.0896 2.04538 15.175 1.99865 14.2599 2.00003C11.5399 2.00003 9.67986 3.66003 9.67986 6.70003V9.32003H6.60986V12.88H9.67986V22H13.3599V12.88H16.4199L16.8799 9.32003H13.3599V7.05003C13.3599 6.00003 13.6399 5.32003 15.1199 5.32003Z" fill="#fff"/>
                                </svg>
                            </a>
                            <a class="footer-socials-logo" href="https://www.instagram.com/tradersunitedorg/" aria-label="TradersUnited on Instagram" title="TradersUnited on Instagram">
                                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none">
                                    <path d="M17.34 5.46C17.1027 5.46 16.8707 5.53038 16.6733 5.66224C16.476 5.79409 16.3222 5.98151 16.2313 6.20078C16.1405 6.42005 16.1168 6.66133 16.1631 6.89411C16.2094 7.12689 16.3236 7.34071 16.4915 7.50853C16.6593 7.67635 16.8731 7.79064 17.1059 7.83694C17.3387 7.88324 17.5799 7.85948 17.7992 7.76866C18.0185 7.67783 18.2059 7.52402 18.3378 7.32668C18.4696 7.12935 18.54 6.89734 18.54 6.66C18.54 6.34174 18.4136 6.03652 18.1885 5.81147C17.9635 5.58643 17.6583 5.46 17.34 5.46ZM21.94 7.88C21.9206 7.0503 21.7652 6.2294 21.48 5.45C21.2257 4.78313 20.83 4.17928 20.32 3.68C19.8248 3.16743 19.2196 2.77418 18.55 2.53C17.7727 2.23616 16.9508 2.07721 16.12 2.06C15.06 2 14.72 2 12 2C9.28 2 8.94 2 7.88 2.06C7.04915 2.07721 6.22734 2.23616 5.45 2.53C4.78168 2.77665 4.17693 3.16956 3.68 3.68C3.16743 4.17518 2.77418 4.78044 2.53 5.45C2.23616 6.22734 2.07721 7.04915 2.06 7.88C2 8.94 2 9.28 2 12C2 14.72 2 15.06 2.06 16.12C2.07721 16.9508 2.23616 17.7727 2.53 18.55C2.77418 19.2196 3.16743 19.8248 3.68 20.32C4.17693 20.8304 4.78168 21.2234 5.45 21.47C6.22734 21.7638 7.04915 21.9228 7.88 21.94C8.94 22 9.28 22 12 22C14.72 22 15.06 22 16.12 21.94C16.9508 21.9228 17.7727 21.7638 18.55 21.47C19.2196 21.2258 19.8248 20.8326 20.32 20.32C20.8322 19.8226 21.2283 19.2182 21.48 18.55C21.7652 17.7706 21.9206 16.9497 21.94 16.12C21.94 15.06 22 14.72 22 12C22 9.28 22 8.94 21.94 7.88ZM20.14 16C20.1327 16.6348 20.0178 17.2637 19.8 17.86C19.6403 18.2952 19.3839 18.6884 19.05 19.01C18.7256 19.3405 18.3332 19.5964 17.9 19.76C17.3037 19.9778 16.6748 20.0927 16.04 20.1C15.04 20.15 14.67 20.16 12.04 20.16C9.41 20.16 9.04 20.16 8.04 20.1C7.38089 20.1123 6.72459 20.0109 6.1 19.8C5.68578 19.6281 5.31136 19.3728 5 19.05C4.66809 18.7287 4.41484 18.3352 4.26 17.9C4.01586 17.2952 3.88044 16.6519 3.86 16C3.86 15 3.8 14.63 3.8 12C3.8 9.37 3.8 9 3.86 8C3.86448 7.35106 3.98295 6.70795 4.21 6.1C4.38605 5.67791 4.65627 5.30166 5 5C5.30381 4.65617 5.67929 4.3831 6.1 4.2C6.70955 3.98004 7.352 3.86508 8 3.86C9 3.86 9.37 3.8 12 3.8C14.63 3.8 15 3.8 16 3.86C16.6348 3.86728 17.2637 3.98225 17.86 4.2C18.3144 4.36865 18.7223 4.64285 19.05 5C19.3777 5.30718 19.6338 5.68273 19.8 6.1C20.0223 6.70893 20.1373 7.35178 20.14 8C20.19 9 20.2 9.37 20.2 12C20.2 14.63 20.19 15 20.14 16ZM12 6.87C10.9858 6.87198 9.99496 7.17453 9.15265 7.73942C8.31035 8.30431 7.65438 9.1062 7.26763 10.0438C6.88089 10.9813 6.78072 12.0125 6.97979 13.0069C7.17886 14.0014 7.66824 14.9145 8.38608 15.631C9.10392 16.3474 10.018 16.835 11.0129 17.0321C12.0077 17.2293 13.0387 17.1271 13.9755 16.7385C14.9123 16.35 15.7129 15.6924 16.2761 14.849C16.8394 14.0056 17.14 13.0142 17.14 12C17.1413 11.3251 17.0092 10.6566 16.7512 10.033C16.4933 9.40931 16.1146 8.84281 15.6369 8.36605C15.1592 7.88929 14.5919 7.51168 13.9678 7.25493C13.3436 6.99818 12.6749 6.86736 12 6.87ZM12 15.33C11.3414 15.33 10.6976 15.1347 10.15 14.7688C9.60234 14.4029 9.17552 13.8828 8.92348 13.2743C8.67144 12.6659 8.6055 11.9963 8.73398 11.3503C8.86247 10.7044 9.17963 10.111 9.64533 9.64533C10.111 9.17963 10.7044 8.86247 11.3503 8.73398C11.9963 8.6055 12.6659 8.67144 13.2743 8.92348C13.8828 9.17552 14.4029 9.60234 14.7688 10.15C15.1347 10.6976 15.33 11.3414 15.33 12C15.33 12.4373 15.2439 12.8703 15.0765 13.2743C14.9092 13.6784 14.6639 14.0454 14.3547 14.3547C14.0454 14.6639 13.6784 14.9092 13.2743 15.0765C12.8703 15.2439 12.4373 15.33 12 15.33Z" fill="#fff"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                    <div class="col-6 col-md-3 col-xl-2 my-2">
                        <h3 class="footer-nav-title">Documents</h3>
                        <a class="footer-nav-link" href="/cookie-policy">Cookie Policy</a>
                        <a class="footer-nav-link" href="/privacy-policy">Privacy Policy</a>
                        <a class="footer-nav-link" href="/terms-of-use">Terms of Use</a>
                        <a class="footer-nav-link" href="/disclaimer">Disclaimers</a>
                    </div>
                    <div class="col-6 col-md-3 col-xl-2 my-2">
                        <h3 class="footer-nav-title">Organization</h3>
                        <a class="footer-nav-link" href="/about">About TRU</a>
                        <a class="footer-nav-link" href="/alliance">TRU Alliance</a>
                        <a class="footer-nav-link" href="/membership-plans">Membership Plans</a>
                        <a class="footer-nav-link" href="/partnership-program">Partnership Program</a>
                    </div>
                    <div class="col-6 col-md-3 col-xl-2 my-2">
                        <h3 class="footer-nav-title">Advantages</h3>
                        <a class="footer-nav-link" href="/communitrade">CommuniTrade</a>
                        <a class="footer-nav-link" href="/dispute-resolution">Dispute Resolution</a>
                        <a class="footer-nav-link" href="/unitygains">UnityGains</a>
                    </div>
                    <div class="col-6 col-md-3 col-xl-2 my-2">
                        <h3 class="footer-nav-title">Resources</h3>
                        <a class="footer-nav-link" href="/tradegeek/forex">TradeGeek</a>
                        <a class="footer-nav-link" href="/contact-us">Contact Us</a>
                        <a class="footer-nav-link" href="https://blog.tradersunited.org/">Blog</a>
                    </div>
                </div>
                <div class="row col-12 small-screen">
                    <div class="d-flex justify-content-center footer-socials-1 my-2">
                    <a class="footer-socials-logo" href="https://www.facebook.com/TradersUnitedOrg" aria-label="Facebook page of TradersUnited" title="Facebook page of TradersUnited">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none">
                                <path d="M15.1199 5.32003H16.9999V2.14003C16.0896 2.04538 15.175 1.99865 14.2599 2.00003C11.5399 2.00003 9.67986 3.66003 9.67986 6.70003V9.32003H6.60986V12.88H9.67986V22H13.3599V12.88H16.4199L16.8799 9.32003H13.3599V7.05003C13.3599 6.00003 13.6399 5.32003 15.1199 5.32003Z" fill="#fff"/>
                            </svg>
                        </a>
                        <a class="footer-socials-logo" href="https://www.instagram.com/tradersunitedorg/" aria-label="Instagram page of TradersUnited" title="Instagram page of TradersUnited">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none">
                                <path d="M17.34 5.46C17.1027 5.46 16.8707 5.53038 16.6733 5.66224C16.476 5.79409 16.3222 5.98151 16.2313 6.20078C16.1405 6.42005 16.1168 6.66133 16.1631 6.89411C16.2094 7.12689 16.3236 7.34071 16.4915 7.50853C16.6593 7.67635 16.8731 7.79064 17.1059 7.83694C17.3387 7.88324 17.5799 7.85948 17.7992 7.76866C18.0185 7.67783 18.2059 7.52402 18.3378 7.32668C18.4696 7.12935 18.54 6.89734 18.54 6.66C18.54 6.34174 18.4136 6.03652 18.1885 5.81147C17.9635 5.58643 17.6583 5.46 17.34 5.46ZM21.94 7.88C21.9206 7.0503 21.7652 6.2294 21.48 5.45C21.2257 4.78313 20.83 4.17928 20.32 3.68C19.8248 3.16743 19.2196 2.77418 18.55 2.53C17.7727 2.23616 16.9508 2.07721 16.12 2.06C15.06 2 14.72 2 12 2C9.28 2 8.94 2 7.88 2.06C7.04915 2.07721 6.22734 2.23616 5.45 2.53C4.78168 2.77665 4.17693 3.16956 3.68 3.68C3.16743 4.17518 2.77418 4.78044 2.53 5.45C2.23616 6.22734 2.07721 7.04915 2.06 7.88C2 8.94 2 9.28 2 12C2 14.72 2 15.06 2.06 16.12C2.07721 16.9508 2.23616 17.7727 2.53 18.55C2.77418 19.2196 3.16743 19.8248 3.68 20.32C4.17693 20.8304 4.78168 21.2234 5.45 21.47C6.22734 21.7638 7.04915 21.9228 7.88 21.94C8.94 22 9.28 22 12 22C14.72 22 15.06 22 16.12 21.94C16.9508 21.9228 17.7727 21.7638 18.55 21.47C19.2196 21.2258 19.8248 20.8326 20.32 20.32C20.8322 19.8226 21.2283 19.2182 21.48 18.55C21.7652 17.7706 21.9206 16.9497 21.94 16.12C21.94 15.06 22 14.72 22 12C22 9.28 22 8.94 21.94 7.88ZM20.14 16C20.1327 16.6348 20.0178 17.2637 19.8 17.86C19.6403 18.2952 19.3839 18.6884 19.05 19.01C18.7256 19.3405 18.3332 19.5964 17.9 19.76C17.3037 19.9778 16.6748 20.0927 16.04 20.1C15.04 20.15 14.67 20.16 12.04 20.16C9.41 20.16 9.04 20.16 8.04 20.1C7.38089 20.1123 6.72459 20.0109 6.1 19.8C5.68578 19.6281 5.31136 19.3728 5 19.05C4.66809 18.7287 4.41484 18.3352 4.26 17.9C4.01586 17.2952 3.88044 16.6519 3.86 16C3.86 15 3.8 14.63 3.8 12C3.8 9.37 3.8 9 3.86 8C3.86448 7.35106 3.98295 6.70795 4.21 6.1C4.38605 5.67791 4.65627 5.30166 5 5C5.30381 4.65617 5.67929 4.3831 6.1 4.2C6.70955 3.98004 7.352 3.86508 8 3.86C9 3.86 9.37 3.8 12 3.8C14.63 3.8 15 3.8 16 3.86C16.6348 3.86728 17.2637 3.98225 17.86 4.2C18.3144 4.36865 18.7223 4.64285 19.05 5C19.3777 5.30718 19.6338 5.68273 19.8 6.1C20.0223 6.70893 20.1373 7.35178 20.14 8C20.19 9 20.2 9.37 20.2 12C20.2 14.63 20.19 15 20.14 16ZM12 6.87C10.9858 6.87198 9.99496 7.17453 9.15265 7.73942C8.31035 8.30431 7.65438 9.1062 7.26763 10.0438C6.88089 10.9813 6.78072 12.0125 6.97979 13.0069C7.17886 14.0014 7.66824 14.9145 8.38608 15.631C9.10392 16.3474 10.018 16.835 11.0129 17.0321C12.0077 17.2293 13.0387 17.1271 13.9755 16.7385C14.9123 16.35 15.7129 15.6924 16.2761 14.849C16.8394 14.0056 17.14 13.0142 17.14 12C17.1413 11.3251 17.0092 10.6566 16.7512 10.033C16.4933 9.40931 16.1146 8.84281 15.6369 8.36605C15.1592 7.88929 14.5919 7.51168 13.9678 7.25493C13.3436 6.99818 12.6749 6.86736 12 6.87ZM12 15.33C11.3414 15.33 10.6976 15.1347 10.15 14.7688C9.60234 14.4029 9.17552 13.8828 8.92348 13.2743C8.67144 12.6659 8.6055 11.9963 8.73398 11.3503C8.86247 10.7044 9.17963 10.111 9.64533 9.64533C10.111 9.17963 10.7044 8.86247 11.3503 8.73398C11.9963 8.6055 12.6659 8.67144 13.2743 8.92348C13.8828 9.17552 14.4029 9.60234 14.7688 10.15C15.1347 10.6976 15.33 11.3414 15.33 12C15.33 12.4373 15.2439 12.8703 15.0765 13.2743C14.9092 13.6784 14.6639 14.0454 14.3547 14.3547C14.0454 14.6639 13.6784 14.9092 13.2743 15.0765C12.8703 15.2439 12.4373 15.33 12 15.33Z" fill="#fff"/>
                            </svg>
                        </a>
                    </div>
                </div>
                <div class="col-12 disclaimer">
                    <p class="disclaimer-text">
                        Risk Disclaimer: Trading financial instruments may not be suitable for all investors and always involve high risks, including, but not limited to, losing all or part of your investments. Some financial instruments and/or assets may also carry more risks than others. 70% to 90% of traders worldwide lose money annually when trading. Users are advised by TRU that any trading information and data found on the Site is not necessarily accurate or in real time. The educational content on the Site is not necessarily provided by market experts or should be taken as professional trading advice. Moreover, while said contents may be representative of current trends and/or sentiments at the time of writing, markets are subject to constant changes and fluctuations and can make some of these contents obsolete, misleading, or inaccurate. Users are advised always to verify the accuracy of the content they are reading. All content on the Site, including, but not limited to, articles, charts, tables, and images, are intellectual properties of TRU. The distribution, reproduction, and/or modification of these, in any way or form, without prior and express permission from TRU, is strictly prohibited. TRU may generate revenues through advertisements on the Site, selling trading resources, membership subscriptions, and acting as a third-party intermediary between traders and other service providers. It may also receive commissions from external companies if users sign up to them using TRU’s portal.
                    </p>
                </div>
                <p class="footer-credits text-center">© 2025 TRU Innovations PTE. LTD.</p>
            </div>
        </footer>
        <div class="offcanvas offcanvas-end offcanvas-dark" data-bs-scroll="true" data-bs-backdrop="false" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel" style="margin-top: 64px;">
            <div class="offcanvas-header">
                <div class="search-div-2 m-auto" style="z-index: 3">
                    <img src="<?php echo e(asset ('assets/images/circum_search.webp')); ?>" alt="" width="24px" height="24px">
                    <input type="text" class="form-control nav-search" id="nav-search-2" aria-describedby="emailHelp" placeholder="Search on TradersUnited">
                    <div id="suggestions-2" class="dropdown-suggestions" style="padding: 12px; border: none"></div>
                </div>
            </div>
            <div class="offcanvas-body" style="padding-top: 0px">
                <div>
                    <?php if(auth()->guard()->guest()): ?>
                    <div class="d-flex mb-3"  style="max-width: 200px;margin: auto;justify-content: space-between;">
                        <div class=" d-flex">
                            <div class="navbar-nav navbar-login m-auto">
                                <a class="nav-signUp" href="/register">Sign&nbsp;Up</a>
                            </div>
                        </div>

                        <div class="border-line my-auto"></div>

                        <div class="col-4">
                            <a id="loginButton" type="button" class="btn btn-login m-auto" href="/login">Login</a>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="d-flex mb-3"  style="max-width: 150px;margin: auto;flex-direction: column">

                        <img src="<?php echo e(!empty($communityInfo['avatar_url']) ? 'https://communitrade.tradersunited.org/' . $communityInfo['avatar_url'] : asset('assets/images/user/user/default_person.webp')); ?>" alt="" class="preview-4 w-100">
                    </div>
                    <div>
                        <h3 class="nav-h11 mt-3 fw-bold text-center" style="font-size:24px"><?php echo e($communityInfo['first_name']); ?> <?php echo e($communityInfo['last_name']); ?></h3>
                    </div>
                    <?php endif; ?>
                    <ul class="navbar-nav d-flex navbar-link ms-auto" style="padding: 12px">
                        <?php if(auth()->guard()->guest()): ?>

                        <?php else: ?>
                        <li class="nav-item d-block" >
                            <h3 class="nav-h11 fw-bold mb-2">User Menu</h3>
                            <div style="border-left: 1px solid #E6E7E7">
                                <a class="nav-h11 mb-2 d-block ms-3" href="/user/dashboard">Dashboard</a>
                                <a class="nav-h11 mb-2 d-block ms-3" href="/user/notification">Notification</a>
                                <a class="nav-h11 mb-2 d-block ms-3" href="https://communitrade.tradersunited.org/">CommuniTrade</a>
                                <a class="nav-h11 mb-2 d-block ms-3" href="">Dispute</a>
                                <a class="nav-h11 mb-2 d-block ms-3" href="">UnityGains</a>
                                <a class="nav-h11 mb-2 d-block ms-3" href="">Help</a>
                            </div>
                        </li>
                        <?php endif; ?>
                        <li class="nav-item d-block" >
                            <h3 class="nav-h11 fw-bold mb-2">Organization</h3>
                            <div style="border-left: 1px solid #E6E7E7">
                                <a class="nav-h11 mb-2 d-block ms-3" href="/about">About TRU</a>
                                <a class="nav-h11 mb-2 d-block ms-3" href="/alliance">TRU Alliance</a>
                                <a class="nav-h11 mb-2 d-block ms-3" href="/documents">Documents</a>
                                <a class="nav-h11 mb-2 d-block ms-3" href="/membership-plans">Membership Plans</a>
                                <a class="nav-h11 mb-2 d-block ms-3"  href="/partnership-program">Partnership Program</a>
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
                            <h3 class="nav-h11 fw-bold mb-2">Resources</h3>
                            <div style="border-left: 1px solid #E6E7E7">
                                <a class="nav-h11 mb-2 d-block ms-3" href="/tradegeek/forex">TradeGeek</a>
                                <a class="nav-h11 mb-2 d-block ms-3" href="/contact-us">Contact Us</a>
                                <a class="nav-h11 mb-2 d-block ms-3" href="https://blog.tradersunited.org/">Blog</a>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        
        <?php echo $__env->make('pages.components.script.bootstrap_js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->make('pages.components.script.lenis_js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->make('pages.components.script.subpage_js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->make('pages.components.script.aos_js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->make('pages.components.script.sweet_alert_js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->make('pages.components.script.intel_phone_js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <script>
            const lenis=new Lenis({smooth:!0,duration:1.5,});let isDragging=!1;let startY;let startTop;function updateScrollIndicator(){const indicatorBar=document.querySelector('.scroll-indicator-bar');const scrollTop=lenis.scroll;const documentHeight=document.documentElement.scrollHeight-window.innerHeight;const scrollPercentage=(scrollTop/documentHeight)*100;const maxTop=document.querySelector('.scroll-indicator').offsetHeight-indicatorBar.offsetHeight;const topPosition=(maxTop*scrollPercentage)/100;indicatorBar.style.top=`${topPosition}px`}
            function raf(time){lenis.raf(time);updateScrollIndicator();requestAnimationFrame(raf)}
            function onMouseDown(event){isDragging=!0;startY=event.clientY;startTop=parseFloat(window.getComputedStyle(document.querySelector('.scroll-indicator-bar')).top);document.body.classList.add('no-select');document.addEventListener('mousemove',onMouseMove);document.addEventListener('mouseup',onMouseUp)}
            function onMouseMove(event){if(!isDragging)return;const deltaY=event.clientY-startY;const indicatorBar=document.querySelector('.scroll-indicator-bar');const newTop=Math.max(0,Math.min(indicatorBar.parentElement.offsetHeight-indicatorBar.offsetHeight,startTop+deltaY));indicatorBar.style.top=`${newTop}px`;const maxTop=indicatorBar.parentElement.offsetHeight-indicatorBar.offsetHeight;const scrollPercentage=(newTop/maxTop)*100;const documentHeight=document.documentElement.scrollHeight-window.innerHeight;const newScrollTop=(scrollPercentage/100)*documentHeight;lenis.scrollTo(newScrollTop)}
            function onMouseUp(){isDragging=!1;document.body.classList.remove('no-select');document.removeEventListener('mousemove',onMouseMove);document.removeEventListener('mouseup',onMouseUp)}
            document.querySelector('.scroll-indicator-bar').addEventListener('mousedown',onMouseDown);requestAnimationFrame(raf);
        </script>
        <script async src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js" defer></script>

        <?php echo $__env->yieldContent('additional-alliance-script'); ?>
        <?php echo $__env->yieldContent('additional-alliance-offers-script'); ?>
        <?php echo $__env->yieldContent('additional-about-script'); ?>
        <?php echo $__env->yieldContent('additional-communitrade-script'); ?>

        <script defer>
            const popoverTriggerList = document.querySelectorAll('[data-bs-toggle="popover"]')
            popoverTriggerList.forEach(popoverTriggerEl => {
                const popover = new bootstrap.Popover(popoverTriggerEl);

                popoverTriggerEl.addEventListener('mouseleave', function () {
                    popover.hide();
                });
            });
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
            window.$zoho = window.$zoho || {};
            $zoho.salesiq = $zoho.salesiq || {
                ready: function () {
                    const currentUrl = window.location.pathname;
                    $zoho.salesiq.chatwindow.visible("hide");
                    $zoho.salesiq.floatbutton.visible("hide");
                    $zoho.salesiq.chat.logo("https://css.zohocdn.com/salesiq/RESOURCE_BUNDLES/embedcw/ASSETS_V6/images/svg/siq_bot_DDiWYKIS3DYGjSxjjm3NMlCun86jdk9o992-hdDGGonDGcZv6z0-4DW-8-Gk57FG_.svg");
                    if (currentUrl === "/dispute-resolution") {
                        $zoho.salesiq.floatbutton.visible("show");
                    }
                }
            };
        </script>
        <script id="zsiqscript" src="https://salesiq.zohopublic.com/widget?wc=siqf582a778b58cb4b073625c4258b58c3dacbcf64db7c4207130c3746ad1aa3d1e" defer></script>
        <script async>
            window.addEventListener('load',function(){(function(c,l,a,r,i,t,y){c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y)})(window,document,"clarity","script","mywl6r6dwz");(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=!0;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f)})(window,document,'script','dataLayer','GTM-5LRR3TGP');var gaScript=document.createElement("script");gaScript.src="https://www.googletagmanager.com/gtag/js?id=G-LX8KZKTZSR";gaScript.async=!0;document.head.appendChild(gaScript);gaScript.onload=function(){window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}
            gtag('js',new Date());gtag('config','G-LX8KZKTZSR')}})
        </script>
        <script>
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
        </noscript>
    </body>
</html><?php /**PATH C:\Users\Support Manager\Desktop\tru-international\james - TRU\tru-international\Website - Test\TRU Main Website\tru-international\resources\views/header/subpage.blade.php ENDPATH**/ ?>