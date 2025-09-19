<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no, maximum-scale=1, minimum-scale=1">
      <title><?php echo e($title); ?></title>
      <link rel="shortcut icon" href="<?php echo e(asset('favicon.ico')); ?>" type="image/x-icon"/>
      <link rel="preload" href="<?php echo e(asset ('assets/font/Jqz55SSPQuCQF3t8uOwiUL-taUTtap9Gayo.woff2')); ?>" as="font" type="font/woff2" crossorigin="anonymous">
      <link rel="preload" as="image" href="<?php echo e(asset('assets/images/logo.webp')); ?>?v=1.0.3">
      <link rel="preload" as="image" href="<?php echo e(asset('assets/images/circum_search.webp')); ?>">
      <link rel="preload" as="image" href="<?php echo e(asset ('assets/images/Home-images/landing-section/card-1.webp')); ?>?v=1.0.9">
      <link rel="preload" as="image" href="<?php echo e(asset ('assets/images/Home-images/landing-section/card-2.webp')); ?>?v=1.09">
      <link rel="preload" as="image" href="<?php echo e(asset ('assets/images/Home-images/landing-section/card-3.webp')); ?>?v=1.0.9">
      <link rel="preload" as="image" href="<?php echo e(asset ('assets/images/Home-images/landing-section/card-4.webp')); ?>?v=1.1.0">
      <meta name="ahrefs-site-verification" content="04f3582c57c22b284322904004fefed6215b71a67fa5469227af19845036263c">
      <?php if(!empty($meta_description)): ?>
         <meta name="description" content="<?php echo e($meta_description); ?>">
         <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
      <?php endif; ?>
      <style>
         p {
               margin: 0px;
         }
      </style>
      <?php echo $__env->make('pages.components.bootstrap', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php echo $__env->make('pages.components.navbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php echo $__env->make('pages.components.swiper', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php echo $__env->make('pages.components.aos', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php echo $__env->make('pages.components.pages.button_css', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php echo $__env->yieldContent('additional-css'); ?>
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
   <body>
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
                        <h3 class="user-dropdown-item my-auto">Dashboard</h3>
                     </a>
                  </li>
                  <li class="dropdown-item user-link d-flex">
                     <a class="d-flex user-dropdown-items" href="https://communitrade.tradersunited.org/">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 20 20" fill="#131313" class="side-nav-svg my-auto">
                           <path d="M2.85714 2.85714C2.85714 2.09938 3.15816 1.37266 3.69398 0.836838C4.2298 0.30102 4.95652 0 5.71429 0C6.47205 0 7.19877 0.30102 7.73459 0.836838C8.27041 1.37266 8.57143 2.09938 8.57143 2.85714C8.57143 3.6149 8.27041 4.34163 7.73459 4.87745C7.19877 5.41327 6.47205 5.71429 5.71429 5.71429C4.95652 5.71429 4.2298 5.41327 3.69398 4.87745C3.15816 4.34163 2.85714 3.6149 2.85714 2.85714ZM12.5414 5.12L12.6014 5.16571C13.2076 5.61501 13.9668 5.80631 14.7135 5.69787C15.4601 5.58944 16.1336 5.19006 16.5869 4.58691C17.0402 3.98375 17.2365 3.22579 17.133 2.47843C17.0295 1.73107 16.6345 1.05499 16.0344 0.597731C15.4342 0.140475 14.6776 -0.0608335 13.9296 0.0377388C13.1815 0.136311 12.5029 0.526761 12.0416 1.12388C11.5804 1.721 11.3741 2.4763 11.4678 3.22496C11.5614 3.97363 11.9474 4.65486 12.5414 5.12ZM7.52571 7.14286C7.70515 6.80309 7.95127 6.50301 8.24935 6.26056C8.54744 6.01811 8.89136 5.83827 9.26055 5.73181C9.62975 5.62535 10.0166 5.59445 10.398 5.64096C10.7794 5.68747 11.1475 5.81043 11.4803 6.00249C11.8131 6.19455 12.1038 6.45177 12.3348 6.75874C12.5659 7.06572 12.7327 7.41616 12.8253 7.78909C12.9178 8.16201 12.9341 8.54977 12.8733 8.92917C12.8125 9.30856 12.6758 9.6718 12.4714 9.99714C12.0782 10.623 11.4576 11.0722 10.7402 11.2502C10.0228 11.4282 9.26426 11.3212 8.62404 10.9517C7.98382 10.5822 7.51172 9.97898 7.30691 9.26873C7.1021 8.55848 7.18053 7.7965 7.52571 7.14286ZM2.14286 7.14286H5.95714C5.70325 7.86794 5.64804 8.64776 5.79726 9.40138C5.94648 10.155 6.29468 10.8549 6.80571 11.4286H6.42857C5.69205 11.4285 4.9735 11.656 4.37126 12.08C3.76903 12.504 3.31254 13.1037 3.06429 13.7971C2.58476 13.6045 2.13578 13.3432 1.73143 13.0214C0.657143 12.1571 0 10.88 0 9.28571C0 8.71739 0.225765 8.17235 0.627628 7.77049C1.02949 7.36862 1.57454 7.14286 2.14286 7.14286ZM13.5714 11.4286C15.1214 11.4286 16.4414 12.4157 16.9357 13.7971C17.4214 13.5986 17.87 13.34 18.2686 13.0214C19.3429 12.1571 20 10.88 20 9.28571C20 8.71739 19.7742 8.17235 19.3724 7.77049C18.9705 7.36862 18.4255 7.14286 17.8571 7.14286H14.0429C14.2 7.59 14.2857 8.07143 14.2857 8.57143C14.287 9.62588 13.8983 10.6436 13.1943 11.4286H13.5714ZM15.5529 14.1829C15.6571 14.4343 15.7143 14.7114 15.7143 15C15.7143 16.5943 15.0586 17.8714 13.9829 18.7357C12.9243 19.5857 11.5043 20 10 20C8.49571 20 7.07571 19.5857 6.01714 18.7357C4.94286 17.8714 4.28571 16.5943 4.28571 15C4.28496 14.7184 4.33987 14.4394 4.44729 14.1791C4.55472 13.9187 4.71253 13.6822 4.91166 13.4831C5.11079 13.284 5.34732 13.1261 5.60764 13.0187C5.86797 12.9113 6.14696 12.8564 6.42857 12.8571H13.5714C13.9959 12.857 14.4108 12.983 14.7635 13.219C15.1163 13.455 15.391 13.7905 15.5529 14.1829Z"/>
                        </svg>
                        <h3 class="user-dropdown-item">CommuniTrade</h3>
                     </a>
                  </li>
                  <li class="dropdown-item user-link d-flex">
                     <a class="d-flex user-dropdown-items" href="https://login.circle.so/destroy?clear_session_only=true&redirect_back_url=https%3A%2F%2Fcommunitrade.tradersunited.org%2Fusers%2Fsign_in%23email">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" class="side-nav-svg my-auto" fill="#131313">
                           <path d="M1.77778 16C1.28889 16 0.870519 15.8261 0.522667 15.4782C0.174815 15.1304 0.000592593 14.7117 0 14.2222V1.77778C0 1.28889 0.174222 0.870519 0.522667 0.522667C0.871111 0.174815 1.28948 0.000592593 1.77778 0H8V1.77778H1.77778V14.2222H8V16H1.77778ZM11.5556 12.4444L10.3333 11.1556L12.6 8.88889H5.33333V7.11111H12.6L10.3333 4.84444L11.5556 3.55556L16 8L11.5556 12.4444Z" fill="#131313" />
                        </svg>
                        <h3 class="user-dropdown-item">Sign out</h3>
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
               <div class="col-12 col-xl-4 my-2">
                  <div class="footer-logo">
                    <img loading="lazy"  decoding="async" width="200" height="45" src="<?php echo e(asset ('assets/images/footer_logo.webp')); ?>"  title="Dark and light TradersUnited (TRU) logo set" alt="A combination of dark TradersUnited (TRU) logo and a wordmark 'TradersUnited' in blue and dark grey"/>
                  </div>
                  <div>
                     <p class="footer-details">
                        <span class="fw-bold">TRU Innovations PTE. LTD.</span><br>
                        Singapore Registration UEN: 202448712D <br>
                        Address: 7500A Beach Road, #09-324 The Plaza, Singapore 199591
                     </p>
                  </div>
                  <div class="d-flex footer-socials">
                     <a class="footer-socials-logo" href="https://www.facebook.com/TradersUnitedOrg" aria-label="Visit our Facebook page">
                        <img loading="lazy"  decoding="async" width="28" height="28" src="<?php echo e(asset ('assets/images/footer/light_fb.webp')); ?>"  title="Facebook Logo" alt="A logo of Facebook, the leading social networking platform"/>
                     </a>
                     <a class="footer-socials-logo" href="https://www.instagram.com/tradersunitedorg/" aria-label="Visit our Instagram page">
                        <img loading="lazy"  decoding="async" width="28" height="28" src="<?php echo e(asset ('assets/images/footer/light_instagram.webp')); ?>"  title="Instagram Logo" alt="A logo of Instagram, a popular photo- and video-sharing social media platform"/>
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
                  <a class="footer-nav-link" href="/tradegeek">TradeGeek</a>
                  <a class="footer-nav-link" href="/contact-us">Contact Us</a>
                  <a class="footer-nav-link" href="https://blog.tradersunited.org/">Blog</a>
               </div>
            </div>
            <div class="row col-12 small-screen">
               <div class="d-flex justify-content-center footer-socials-1 my-2">
                  <a class="footer-socials-logo" href="https://www.facebook.com/TradersUnitedOrg" aria-label="Visit our Facebook page">
                     <img loading="lazy"  decoding="async" width="28" height="28" src="<?php echo e(asset ('assets/images/footer/light_fb.webp')); ?>"  title="Facebook Logo" alt="A logo of Facebook, the leading social networking platform"/>
                  </a>
                  <a class="footer-socials-logo" href="https://www.instagram.com/tradersunitedorg/" aria-label="Visit our Instagram page">
                     <img loading="lazy"  decoding="async" width="28" height="28" src="<?php echo e(asset ('assets/images/footer/light_instagram.webp')); ?>"  title="Instagram Logo" alt="A logo of Instagram, a popular photo- and video-sharing social media platform"/>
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
                     <a id="loginButton-canvas" type="button" class="btn btn-login m-auto" href="/login">Login</a>
                  </div>
               </div>
               <?php else: ?>
               <div class="d-flex mb-3"  style="max-width: 150px;margin: auto;flex-direction: column">
                  <img src='https://communitrade.tradersunited.org/<?php echo e($communityInfo["avatar_url"]); ?>' alt="" class="preview-4 w-100">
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
                        <a class="nav-h11 mb-2 d-block ms-3" href="https://communitrade.tradersunited.org/">CommuniTrade</a>
                        <a class="nav-h11 mb-2 d-block ms-3" href="">Dispute</a>
                        <a class="nav-h11 mb-2 d-block ms-3" href="">UnityGains</a>
                        <a class="nav-h11 mb-2 d-block ms-3" href="">Help</a>
                        <a class="nav-h11 mb-2 d-block ms-3" href="https://login.circle.so/destroy?clear_session_only=true&redirect_back_url=https%3A%2F%2Fcommunitrade.tradersunited.org%2Fusers%2Fsign_in%23email">Sign out</a>
                     </div>
                  </li>
                  <?php endif; ?>
                  <li class="nav-item d-block" >
                     <h3 class="nav-h11 fw-bold mb-2">Organization</h3>
                     <div style="border-left: 1px solid #E6E7E7">
                        <a class="nav-h11 mb-2 d-block ms-3" href="/about">About TRU</a>
                        <a class="nav-h11 mb-2 d-block ms-3" href="/alliance">TRU Alliance</a>
                        <a class="nav-h11 mb-2 d-block ms-3" href="/documents">Documents</a>
                        <a class="nav-h11 mb-2 d-block ms-3" href="/membership-plans">Membership</a>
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
      <?php echo $__env->make('pages.components.script.homepage_js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php echo $__env->make('pages.components.script.typed_js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php echo $__env->make('pages.components.script.aos_js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php echo $__env->make('pages.components.script.sweet_alert_js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php echo $__env->make('pages.components.script.intel_phone_js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php echo $__env->yieldContent('additional-script'); ?>

      <script async>
         setTimeout(function(){var swiperScript=document.createElement('script');swiperScript.src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js";swiperScript.async=!0;function initializeSwiper(){var swiper;function initSwiper(){var allowTouchMove=window.innerWidth<=1500;var centeredSlides=window.innerWidth<=1500;swiper=new Swiper(".mySwiper",{slidesPerView:4,pagination:{el:".swiper-pagination",clickable:!0,},allowTouchMove:allowTouchMove,centeredSlides:centeredSlides,initialSlide:1})}
         function updateSwiper(){var allowTouchMove=window.innerWidth<=1500;var centeredSlides=window.innerWidth<=1400;swiper.allowTouchMove=allowTouchMove;swiper.params.centeredSlides=centeredSlides;swiper.update();swiper.slideTo(1)}
         initSwiper();var resizeTimeout;window.addEventListener("resize",function(){clearTimeout(resizeTimeout);resizeTimeout=setTimeout(updateSwiper,200)})}
         swiperScript.onload=function(){initializeSwiper()};swiperScript.onerror=function(){console.error('Failed to load Swiper script.')};document.head.appendChild(swiperScript)},3000)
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
      <script>
         window.$zoho = window.$zoho || {};
         $zoho.salesiq = $zoho.salesiq || {
               ready: function () {
                  $zoho.salesiq.chatwindow.visible("hide");
                  $zoho.salesiq.floatbutton.visible("hide");   
                  $zoho.salesiq.chat.logo("https://css.zohocdn.com/salesiq/RESOURCE_BUNDLES/embedcw/ASSETS_V6/images/svg/siq_bot_DDiWYKIS3DYGjSxjjm3NMlCun86jdk9o992-hdDGGonDGcZv6z0-4DW-8-Gk57FG_.svg");
               }
         };
      </script>
      <script id="zsiqscript" src="https://salesiq.zohopublic.com/widget?wc=siqf582a778b58cb4b073625c4258b58c3dacbcf64db7c4207130c3746ad1aa3d1e" defer></script>
      <script type="text/javascript" id="zsiqchat" async>
         setTimeout(function(){
            var $zoho = $zoho || {};
            $zoho.salesiq = $zoho.salesiq || { widgetcode: "siqf582a778b58cb4b073625c4258b58c3dacbcf64db7c4207130c3746ad1aa3d1e", values: {}, ready: function() {} };
            var d = document;
            var s = d.createElement("script");
            s.type = "text/javascript";
            s.id = "zsiqscript";
            s.defer = !0;
            s.src = "https://salesiq.zohopublic.com/widget";
            var t = d.getElementsByTagName("script")[0];
            t.parentNode.insertBefore(s, t);
            $zoho.salesiq.ready = function() {
               $zoho.salesiq.privacy.trackingbannercontent({
                  'description': 'TRU uses cookies to ensure a smooth browsing experience, analyze site traffic, and automate necessary processes.',
                  'acceptbutton': 'Accept All',
                  'declinebutton': 'Preferences',
                  'policytextandlink': { 'text': 'Check Cookie Policy', 'link': 'https://tradersunited.org/cookie-policy' }
               });
               $zoho.salesiq.floatbutton.visible("hide");
               $zoho.salesiq.chatwindow.visible("hide");
               if (window.location.href === "https://tradersunited.org/dispute-resolution") {
                  $zoho.salesiq.floatbutton.visible("show");
                  $zoho.salesiq.chatwindow.visible("show");
                  $zoho.salesiq.chat.defaultdepartment("TRU Dispute Resolution");
                  $zoho.salesiq.reset();
               } else if (window.location.href.startsWith("https://tradersunited.org/user/") || window.location.href.startsWith("https://communitrade.tradersunited.org")) {
                  $zoho.salesiq.floatbutton.visible("show");
                  $zoho.salesiq.chatwindow.visible("show");
                  $zoho.salesiq.chat.defaultdepartment("TradersUnited");
                  $zoho.salesiq.reset();
               }
            }
         }, 3000);
      </script>
      <script async>
         window.addEventListener('load', function() {
            (function(c, l, a, r, i, t, y) {
               c[a] = c[a] || function() { (c[a].q = c[a].q || []).push(arguments); };
               t = l.createElement(r);
               t.async = 1;
               t.src = "https://www.clarity.ms/tag/" + i;
               y = l.getElementsByTagName(r)[0];
               y.parentNode.insertBefore(t, y);
            })(window, document, "clarity", "script", "mywl6r6dwz");

            (function(w, d, s, l, i) {
               w[l] = w[l] || [];
               w[l].push({ 'gtm.start': new Date().getTime(), event: 'gtm.js' });
               var f = d.getElementsByTagName(s)[0],
                  j = d.createElement(s),
                  dl = l != 'dataLayer' ? '&l=' + l : '';
               j.async = !0;
               j.src = 'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
               f.parentNode.insertBefore(j, f);
            })(window, document, 'script', 'dataLayer', 'GTM-5LRR3TGP');
            var gaScript = document.createElement("script");
            gaScript.src = "https://www.googletagmanager.com/gtag/js?id=G-LX8KZKTZSR";
            gaScript.async = !0;
            document.head.appendChild(gaScript);
            gaScript.onload = function() {
               window.dataLayer = window.dataLayer || [];
               function gtag() {
                  dataLayer.push(arguments);
               }
               gtag('js', new Date());
               gtag('config', 'G-LX8KZKTZSR');
            }
         })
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
</html>
<?php /**PATH C:\Users\Support Manager\Desktop\tru-international\james - TRU\tru-international\Website - Test\TRU Main Website\tru-international\resources\views/header/header.blade.php ENDPATH**/ ?>