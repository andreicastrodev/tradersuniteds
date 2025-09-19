 
<?php $__env->startSection('additional-head-content'); ?>
    <?php echo $__env->make('pages.components.pages.rating_view_company_css', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <!-- Link Swiper's CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <!-- Demo styles -->
  <style>
    .rating-view-second-section-first-div-slider {
      position: relative;
      height: 100%;
    }

    .swiper-wrapper {
    align-items: stretch; /* Ensures all slides stretch to the tallest one */
    }

    .swiper {
      width: 100%;
      height: 100%;
      min-height: 100%;

    }

    .swiper-wrapper {
        align-items: stretch; /* 🔑 This ensures equal slide height */
    }

    .swiper-slide {
        display: flex;
        flex-direction: column;
        /* justify-content: space-between; */
        padding: 24px;
        font-size: 16px;
        border-radius: 8px;
        border: 1px solid #D9D9D9;
        background: #fff;
        /* height: 100%; */
        height: 231px;
    }

    .comment-user-img {
        border-radius: 999px;
    }

    .comment-user-name {
        font-weight: 600;
        font-size: 14px;
    }

    .comment-user-date {
        font-size: 12px;
        line-height:24px;
    }

    .swiper-button-next,
    .swiper-button-prev {
      color: #1681C2;
    }

    .swiper-button-prev {
        left: -2px;
    }

    .swiper-button-next{
        right: -2px;
    }


    .swiper-button-next:after, .swiper-button-prev:after {
        font-size: 24px;
    }
    .comment-container {
        position: relative;
    }

    .comment-text {
        overflow: hidden;
        text-overflow: ellipsis;
        display: -webkit-box;
        -webkit-line-clamp: 5;
        -webkit-box-orient: vertical;
        transition: max-height 0.3s ease;
        font-size: 14px;
    }

    .comment-text.expanded {
        -webkit-line-clamp: unset;
        display: block;
        comment-text
    }

    .see-more-btn {
        background: none;
        border: none;
        color: #007bff;
        padding: 0;
        cursor: pointer;
        font-weight: bold;
        margin-top: 8px;
        font-size: 14px;
    }
  </style>
<?php $__env->stopSection(); ?> 
<?php $__env->startSection('content'); ?> 
    
    <section id="overview" class="rating-view-landing-section">
        <div class="rating-view-landing-section-container row mx-auto">
            <div class="rating-view-landing-section-first-div row">
                <div class="col-9 rating-view-landing-section-first-content">
                    <div class=" d-flex">
                        <div class="rating-view-landing-section-first-content-item-header-img my-auto">
                            <img width="175" height="175" src="" alt="" style="border-radius: 8px;border: 2px solid var(--subtle-light, #AFB1B6);">
                        </div>
                        <div class="rating-view-landing-section-first-content-item-header-details my-auto">
                            <div class="rating-view-landing-section-first-content-item-Name">ICMarkets</div>
                            <!-- <div class="d-flex gap-2">
                                <div class="d-flex gap-1">
                                    <svg class="rating-view-landing-section-first-content-item-tag" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <mask id="mask0_6122_3768" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="4" y="2" width="17" height="21">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M4.00024 2.0004H20.9671V22.356H4.00024V2.0004Z" fill="white"/>
                                        </mask>
                                        <g mask="url(#mask0_6122_3768)">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M12.4837 3.5C11.6357 3.5 6.28566 5.384 5.66866 5.899C5.48666 6.082 5.47966 6.4 5.51866 8.529C5.53666 9.555 5.56166 10.949 5.56166 12.879C5.56166 18.08 11.2837 20.389 12.4827 20.814C13.6807 20.387 19.4057 18.065 19.4057 12.879C19.4057 10.947 19.4307 9.552 19.4497 8.526C19.4877 6.399 19.4807 6.081 19.2877 5.889C18.6827 5.384 13.3317 3.5 12.4837 3.5ZM12.4837 22.356C12.4107 22.356 12.3377 22.346 12.2667 22.324C11.9317 22.223 4.06166 19.761 4.06166 12.879C4.06166 10.962 4.03666 9.575 4.01866 8.557C3.97266 6.014 3.96266 5.484 4.61966 4.828C5.40466 4.041 11.3497 2 12.4837 2C13.6167 2 19.5617 4.041 20.3487 4.828C21.0047 5.484 20.9947 6.014 20.9487 8.554C20.9307 9.572 20.9057 10.959 20.9057 12.879C20.9057 19.761 13.0357 22.223 12.7007 22.324C12.6297 22.346 12.5567 22.356 12.4837 22.356Z" fill="#E7AA2D"/>
                                        </g>
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M11.7771 14.5195C11.5781 14.5195 11.3871 14.4405 11.2461 14.2995L9.35413 12.4055C9.06213 12.1125 9.06213 11.6365 9.35513 11.3445C9.64713 11.0515 10.1231 11.0515 10.4161 11.3445L11.7771 12.7075L15.1451 9.3395C15.4381 9.0465 15.9121 9.0465 16.2051 9.3395C16.4981 9.6325 16.4981 10.1075 16.2051 10.4005L12.3071 14.2995C12.1671 14.4405 11.9761 14.5195 11.7771 14.5195Z" fill="#E7AA2D"/>
                                    </svg>
                                    <div class="my-auto rating-view-landing-section-first-content-item-tag-name">
                                        Claimed
                                    </div>
                                </div>
                                <div class="d-flex gap-1">
                                    <svg class="my-auto" width="79" height="19" viewBox="0 0 79 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="0.5" y="0.5" width="78" height="18" rx="6.5" stroke="url(#paint0_linear_6503_1881)"/>
                                        <path d="M8.31055 6.17773H9.70508V14H8.31055V6.17773ZM5.94336 5.48047H12.0723V6.82227H5.94336V5.48047ZM13.4727 9.14258H16.4082C16.6035 9.14258 16.7754 9.0957 16.9238 9.00195C17.0762 8.9043 17.1934 8.76758 17.2754 8.5918C17.3574 8.41602 17.4004 8.21094 17.4043 7.97656C17.4043 7.74609 17.3633 7.54297 17.2812 7.36719C17.1992 7.19141 17.082 7.05664 16.9297 6.96289C16.7812 6.86523 16.6074 6.81641 16.4082 6.81641H13.4727V5.47461H16.4492C16.9297 5.47461 17.3516 5.57812 17.7148 5.78516C18.0781 5.99219 18.3594 6.28516 18.5586 6.66406C18.7617 7.04297 18.8633 7.48047 18.8633 7.97656C18.8633 8.47656 18.7617 8.91602 18.5586 9.29492C18.3594 9.67383 18.0762 9.9668 17.709 10.1738C17.3457 10.3809 16.9258 10.4844 16.4492 10.4844H13.4727V9.14258ZM12.8926 5.47461H14.293V14H12.8926V5.47461ZM15.5293 10.2207L16.9824 9.95117L19.2207 14H17.5391L15.5293 10.2207ZM23.6504 14.0879C23.0098 14.0879 22.4609 13.9648 22.0039 13.7188C21.5469 13.4688 21.1992 13.1074 20.9609 12.6348C20.7227 12.1582 20.6035 11.5859 20.6035 10.918V5.48047H22.0039V10.959C22.0039 11.5137 22.1465 11.9434 22.4316 12.248C22.7207 12.5527 23.127 12.7051 23.6504 12.7051C24.1777 12.7051 24.5859 12.5527 24.875 12.248C25.1641 11.9434 25.3086 11.5137 25.3086 10.959V5.48047H26.709V10.918C26.709 11.5859 26.5879 12.1582 26.3457 12.6348C26.1074 13.1074 25.7598 13.4688 25.3027 13.7188C24.8457 13.9648 24.2949 14.0879 23.6504 14.0879ZM33.0137 5.48047H34.0332L37.2324 14H35.7266L33.5234 7.6543L31.3203 14H29.8145L33.0137 5.48047ZM31.3203 11.041H35.8027V12.3828H31.3203V11.041ZM39.6875 12.2129C39.6875 12.3613 39.7246 12.4766 39.7988 12.5586C39.873 12.6367 39.9785 12.6758 40.1152 12.6758H40.5312V14.0176H39.7695C39.3008 14.0176 38.9355 13.877 38.6738 13.5957C38.416 13.3145 38.2871 12.918 38.2871 12.4062V5.48047H39.6875V12.2129ZM43.168 12.2129C43.168 12.3613 43.2051 12.4766 43.2793 12.5586C43.3535 12.6367 43.459 12.6758 43.5957 12.6758H44.0117V14.0176H43.25C42.7812 14.0176 42.416 13.877 42.1543 13.5957C41.8965 13.3145 41.7676 12.918 41.7676 12.4062V5.48047H43.168V12.2129ZM45.207 5.48047H46.6016V6.88086H45.207V5.48047ZM45.207 7.91797H46.6016V14H45.207V7.91797ZM51.6523 10.1445C51.6523 9.80469 51.5508 9.54102 51.3477 9.35352C51.1484 9.16602 50.8652 9.07227 50.498 9.07227C50.2637 9.07227 50.0332 9.10938 49.8066 9.18359C49.5801 9.25781 49.377 9.36133 49.1973 9.49414L48.2656 8.70898C48.5039 8.43164 48.8164 8.2168 49.2031 8.06445C49.5898 7.9082 50.0195 7.83008 50.4922 7.83008C51.0078 7.83008 51.4492 7.91992 51.8164 8.09961C52.1836 8.27539 52.4629 8.5332 52.6543 8.87305C52.8496 9.20898 52.9473 9.61523 52.9473 10.0918V14H51.6523V10.1445ZM50.0586 14.0879C49.3594 14.0879 48.8359 13.9336 48.4883 13.625C48.1406 13.3125 47.9668 12.8398 47.9668 12.207C47.9668 11.6055 48.1426 11.1543 48.4941 10.8535C48.8457 10.5527 49.373 10.4023 50.0762 10.4023H51.7051L51.7871 11.4922H50.082C49.8047 11.4922 49.5957 11.5508 49.4551 11.668C49.3184 11.7852 49.25 11.9648 49.25 12.207C49.25 12.4609 49.3398 12.6504 49.5195 12.7754C49.6992 12.8965 49.9707 12.957 50.334 12.957C50.7793 12.957 51.1094 12.9082 51.3242 12.8105C51.543 12.7129 51.6523 12.5605 51.6523 12.3535L51.7754 13.2207C51.709 13.4121 51.5918 13.5723 51.4238 13.7012C51.2598 13.8301 51.0605 13.9277 50.8262 13.9941C50.5918 14.0566 50.3359 14.0879 50.0586 14.0879ZM54.6465 7.91797H56.0469V14H54.6465V7.91797ZM58.25 10.3145C58.25 9.95117 58.1523 9.66992 57.957 9.4707C57.7617 9.27148 57.4844 9.17188 57.125 9.17188C56.7812 9.17188 56.5156 9.26562 56.3281 9.45312C56.1406 9.63672 56.0469 9.89844 56.0469 10.2383L55.9238 8.97852C56.1074 8.60352 56.3379 8.31836 56.6152 8.12305C56.8965 7.92773 57.2266 7.83008 57.6055 7.83008C58.2539 7.83008 58.7559 8.04688 59.1113 8.48047C59.4707 8.91016 59.6504 9.51953 59.6504 10.3086V14H58.25V10.3145ZM63.8633 14.0879C63.2969 14.0879 62.8125 13.9824 62.4102 13.7715C62.0078 13.5566 61.7012 13.2461 61.4902 12.8398C61.2793 12.4297 61.1738 11.9355 61.1738 11.3574V10.5312C61.1738 9.96094 61.2793 9.47461 61.4902 9.07227C61.7012 8.66602 62.0078 8.35742 62.4102 8.14648C62.8125 7.93555 63.2969 7.83008 63.8633 7.83008C64.1875 7.83008 64.4922 7.86914 64.7773 7.94727C65.0664 8.02148 65.3242 8.13086 65.5508 8.27539C65.7812 8.41992 65.9727 8.5957 66.125 8.80273L65.1758 9.69336C65.0156 9.52539 64.8281 9.39648 64.6133 9.30664C64.3984 9.2168 64.1738 9.17188 63.9395 9.17188C63.5059 9.17188 63.1699 9.29102 62.9316 9.5293C62.6934 9.76367 62.5742 10.0977 62.5742 10.5312V11.3574C62.5742 11.8027 62.6914 12.1465 62.9258 12.3887C63.1641 12.627 63.502 12.7461 63.9395 12.7461C64.1777 12.7461 64.4043 12.6973 64.6191 12.5996C64.834 12.502 65.0195 12.3633 65.1758 12.1836L66.125 13.1328C65.9688 13.3359 65.7754 13.5098 65.5449 13.6543C65.3184 13.7949 65.0605 13.9023 64.7715 13.9766C64.4863 14.0508 64.1836 14.0879 63.8633 14.0879ZM69.875 14.0879C69.3008 14.0879 68.8105 13.9824 68.4043 13.7715C67.998 13.5605 67.6875 13.252 67.4727 12.8457C67.2578 12.4355 67.1504 11.9414 67.1504 11.3633V10.6777C67.1504 10.0762 67.252 9.5625 67.4551 9.13672C67.6621 8.71094 67.9609 8.38672 68.3516 8.16406C68.7461 7.94141 69.2188 7.83008 69.7695 7.83008C70.2891 7.83008 70.7324 7.96094 71.0996 8.22266C71.4707 8.48047 71.752 8.85547 71.9434 9.34766C72.1387 9.83984 72.2363 10.4336 72.2363 11.1289V11.5273H68.1055V10.502H70.9355L70.9297 10.4375C70.8906 10.0117 70.7715 9.68164 70.5723 9.44727C70.373 9.21289 70.1055 9.0957 69.7695 9.0957C69.3477 9.0957 69.0215 9.22852 68.791 9.49414C68.5605 9.75586 68.4453 10.1289 68.4453 10.6133V11.3867C68.4453 11.8477 68.5703 12.2031 68.8203 12.4531C69.0703 12.6992 69.4219 12.8223 69.875 12.8223C70.1055 12.8223 70.332 12.7793 70.5547 12.6934C70.7812 12.6035 70.9844 12.4805 71.1641 12.3242L72.0781 13.1797C71.7695 13.4688 71.4219 13.6934 71.0352 13.8535C70.6523 14.0098 70.2656 14.0879 69.875 14.0879Z" fill="url(#paint1_radial_6503_1881)"/>
                                        <defs>
                                            <linearGradient id="paint0_linear_6503_1881" x1="39.5" y1="0" x2="39.5" y2="19" gradientUnits="userSpaceOnUse">
                                                <stop stop-color="#0881C1"/>
                                                <stop offset="1" stop-color="#E6A92D"/>
                                            </linearGradient>
                                            <radialGradient id="paint1_radial_6503_1881" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(39.5 9) rotate(90) scale(6 35.5)">
                                                <stop offset="0.100962" stop-color="#E6A92D"/>
                                                <stop offset="0.927885" stop-color="#1681C2"/>
                                            </radialGradient>
                                        </defs>
                                    </svg>
                                </div>
                            </div> -->
                            <div class="d-flex gap-2 my-3">
                                <button class="d-flex gap-2 rating-view-landing-section-first-content-item-leave-review-btn">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M20.7508 21.9397H13.4978C13.0838 21.9397 12.7478 21.6037 12.7478 21.1897C12.7478 20.7757 13.0838 20.4397 13.4978 20.4397H20.7508C21.1648 20.4397 21.5008 20.7757 21.5008 21.1897C21.5008 21.6037 21.1648 21.9397 20.7508 21.9397Z" fill="white"/>
                                        <mask id="mask0_6122_3846" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="2" y="3" width="18" height="19">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M2.00024 3.00016H19.1808V21.9397H2.00024V3.00016Z" fill="white"/>
                                        </mask>
                                        <g mask="url(#mask0_6122_3846)">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M13.1105 5.0168L3.69552 16.7918C3.52452 17.0058 3.46152 17.2818 3.52452 17.5468L4.20552 20.4318L7.24452 20.3938C7.53352 20.3908 7.80052 20.2618 7.97752 20.0418C11.1945 16.0168 17.3275 8.3428 17.5015 8.1178C17.6655 7.8518 17.7295 7.4758 17.6435 7.1138C17.5555 6.7428 17.3245 6.4278 16.9915 6.2268C16.9205 6.1778 15.2355 4.8698 15.1835 4.8288C14.5495 4.3208 13.6245 4.4088 13.1105 5.0168ZM3.61352 21.9398C3.26652 21.9398 2.96452 21.7018 2.88352 21.3628L2.06452 17.8918C1.89552 17.1728 2.06352 16.4308 2.52452 15.8548L11.9445 4.0728C11.9485 4.0688 11.9515 4.0638 11.9555 4.0598C12.9885 2.8248 14.8565 2.6428 16.1165 3.6538C16.1665 3.6928 17.8395 4.9928 17.8395 4.9928C18.4475 5.3548 18.9225 6.0018 19.1025 6.7678C19.2815 7.5258 19.1515 8.3078 18.7345 8.9688C18.7035 9.0178 18.6765 9.0598 9.14852 20.9798C8.68952 21.5518 8.00152 21.8848 7.26252 21.8938L3.62352 21.9398H3.61352Z" fill="white"/>
                                        </g>
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M16.2234 11.6848C16.0634 11.6848 15.9034 11.6338 15.7664 11.5298L10.3144 7.34181C9.98642 7.08981 9.92442 6.61981 10.1764 6.28981C10.4294 5.96181 10.8994 5.90081 11.2284 6.15281L16.6814 10.3398C17.0094 10.5918 17.0714 11.0628 16.8184 11.3918C16.6714 11.5838 16.4484 11.6848 16.2234 11.6848Z" fill="white"/>
                                    </svg>
                                    <span class="my-auto">
                                        Leave Review
                                    </span>
                                </button>
                                <button class="d-flex gap-2 rating-view-landing-section-first-content-item-visit-website-btn">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M11.3192 22H6.43324C3.98924 22 2.00024 20.011 2.00024 17.565V6.436C2.00024 3.99 3.98924 2 6.43324 2H11.3082C13.7542 2 15.7442 3.99 15.7442 6.436V7.368C15.7442 7.782 15.4082 8.118 14.9942 8.118C14.5802 8.118 14.2442 7.782 14.2442 7.368V6.436C14.2442 4.816 12.9272 3.5 11.3082 3.5H6.43324C4.81624 3.5 3.50024 4.816 3.50024 6.436V17.565C3.50024 19.184 4.81624 20.5 6.43324 20.5H11.3192C12.9312 20.5 14.2442 19.188 14.2442 17.576V16.633C14.2442 16.219 14.5802 15.883 14.9942 15.883C15.4082 15.883 15.7442 16.219 15.7442 16.633V17.576C15.7442 20.016 13.7582 22 11.3192 22Z" fill="#878686"/>
                                        <mask id="mask0_6122_3857" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="8" y="11" width="15" height="2">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M8.99609 11.25H22.537V12.75H8.99609V11.25Z" fill="white"/>
                                        </mask>
                                        <g mask="url(#mask0_6122_3857)">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M21.7871 12.75H9.74609C9.33209 12.75 8.99609 12.414 8.99609 12C8.99609 11.586 9.33209 11.25 9.74609 11.25H21.7871C22.2011 11.25 22.5371 11.586 22.5371 12C22.5371 12.414 22.2011 12.75 21.7871 12.75Z" fill="#878686"/>
                                        </g>
                                        <mask id="mask1_6122_3857" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="18" y="8" width="5" height="8">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M18.1096 8.33525H22.537V15.666H18.1096V8.33525Z" fill="white"/>
                                        </mask>
                                        <g mask="url(#mask1_6122_3857)">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M18.8594 15.666C18.6674 15.666 18.4744 15.593 18.3284 15.445C18.0364 15.151 18.0374 14.677 18.3304 14.385L20.7244 12L18.3304 9.616C18.0374 9.324 18.0354 8.85 18.3284 8.556C18.6204 8.262 19.0944 8.262 19.3884 8.554L22.3164 11.469C22.4584 11.609 22.5374 11.801 22.5374 12C22.5374 12.199 22.4584 12.391 22.3164 12.531L19.3884 15.447C19.2424 15.593 19.0504 15.666 18.8594 15.666Z" fill="#878686"/>
                                        </g>
                                    </svg>
                                    <span class="my-auto">
                                        Visit Website
                                    </span>
                                </button>
                            </div>
                            <!-- <div>
                                <ul class="nav rating-view-landing-section-nav" id="ratingTabs">
                                    <li class="nav-item">
                                        <div class="nav-link active" data-tab="overview">Overview</div>
                                    </li>
                                    <li class="nav-item">
                                        <div class="nav-link" data-tab="comprehensive-rating">Comprehensive Rating</div>
                                    </li>
                                    <li class="nav-item">
                                        <div class="nav-link" data-tab="reviews">Members Reviews</div>
                                    </li>
                                </ul>
                            </div> -->
                        </div>
                    </div>
                    <!-- <div class="rating-view-second-section-first-div-first-content-div">
                        <div class="rating-view-second-section-first-div-first-content">
                            <span class="rating-view-second-section-first-div-first-content-title"> Overview</span>
                        </div>
                        <div class="rating-view-second-section-first-div-padding">
                            <div class="rating-view-second-section-first-div-first-content-about-title mb-2">About Avatrade</div>
                            <div class="rating-view-second-section-first-div-first-content-overview-txt">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus ut nisl fringilla, at vehicula libero finibus. Phasellus congue, tortor in bibendum accumsan, elit nulla malesuada ex, ac condimentum libero diam sit amet nisl. Suspendisse vitae ipsum lorem. Nunc non mollis risus.
                            </div>
                        </div>
                    </div>
                    <div class="rating-view-second-section-first-div-first-content">
                        <div class="rating-view-second-section-first-div-second-content">
                            <span class="rating-view-second-section-first-div-second-content-title">Recent Reviews</span>
                        </div>
                        <div class="rating-view-second-section-first-div-slider rating-view-second-section-first-div-padding d-flex gap-2">
                            <div class="swiper mySwiper">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <div class="d-flex gap-2">
                                            <div class="my-auto">
                                                <img class="comment-user-img" alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" src="https://promo.tradersunited.org/assets/dispute_images/fifth-section/faq-images/sariwati.webp?v=5.0.0">
                                            </div>
                                            <div class="my-auto">
                                                <div class="comment-user-name">
                                                    Sariwati Yuliana Damanyanti
                                                </div>
                                                <div class="comment-user-date">
                                                    Sep 4, 2023
                                                </div>
                                                <div class="comment-user-rating d-flex gap-1">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 28 28" fill="none">
                                                        <path d="M12.5732 2.00879C13.0223 0.626827 14.9777 0.62682 15.4268 2.00879L17.3408 7.90137C17.6755 8.93138 18.6357 9.62886 19.7188 9.62891H25.915C27.3679 9.62918 27.9714 11.4878 26.7959 12.3418L21.7842 15.9844C20.908 16.621 20.5413 17.7492 20.876 18.7793L22.79 24.6719C23.239 26.0537 21.658 27.2025 20.4824 26.3486L15.4697 22.707C14.5935 22.0704 13.4065 22.0704 12.5303 22.707L7.51758 26.3486C6.34205 27.2025 4.76102 26.0537 5.20996 24.6719L7.12402 18.7793C7.45871 17.7492 7.09204 16.621 6.21582 15.9844L1.20312 12.3418C0.0283308 11.4876 0.632322 9.62919 2.08496 9.62891H8.28125C9.36427 9.62886 10.3245 8.93138 10.6592 7.90137L12.5732 2.00879Z" fill="#FFC400" stroke="#AFB1B6"/>
                                                    </svg>
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 28 28" fill="none">
                                                        <path d="M12.5732 2.00879C13.0223 0.626827 14.9777 0.62682 15.4268 2.00879L17.3408 7.90137C17.6755 8.93138 18.6357 9.62886 19.7188 9.62891H25.915C27.3679 9.62918 27.9714 11.4878 26.7959 12.3418L21.7842 15.9844C20.908 16.621 20.5413 17.7492 20.876 18.7793L22.79 24.6719C23.239 26.0537 21.658 27.2025 20.4824 26.3486L15.4697 22.707C14.5935 22.0704 13.4065 22.0704 12.5303 22.707L7.51758 26.3486C6.34205 27.2025 4.76102 26.0537 5.20996 24.6719L7.12402 18.7793C7.45871 17.7492 7.09204 16.621 6.21582 15.9844L1.20312 12.3418C0.0283308 11.4876 0.632322 9.62919 2.08496 9.62891H8.28125C9.36427 9.62886 10.3245 8.93138 10.6592 7.90137L12.5732 2.00879Z" fill="#FFC400" stroke="#AFB1B6"/>
                                                    </svg>
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 28 28" fill="none">
                                                        <path d="M12.5732 2.00879C13.0223 0.626827 14.9777 0.62682 15.4268 2.00879L17.3408 7.90137C17.6755 8.93138 18.6357 9.62886 19.7188 9.62891H25.915C27.3679 9.62918 27.9714 11.4878 26.7959 12.3418L21.7842 15.9844C20.908 16.621 20.5413 17.7492 20.876 18.7793L22.79 24.6719C23.239 26.0537 21.658 27.2025 20.4824 26.3486L15.4697 22.707C14.5935 22.0704 13.4065 22.0704 12.5303 22.707L7.51758 26.3486C6.34205 27.2025 4.76102 26.0537 5.20996 24.6719L7.12402 18.7793C7.45871 17.7492 7.09204 16.621 6.21582 15.9844L1.20312 12.3418C0.0283308 11.4876 0.632322 9.62919 2.08496 9.62891H8.28125C9.36427 9.62886 10.3245 8.93138 10.6592 7.90137L12.5732 2.00879Z" fill="#FFC400" stroke="#AFB1B6"/>
                                                    </svg>
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 28 28" fill="none">
                                                        <path d="M12.5732 2.00879C13.0223 0.626827 14.9777 0.62682 15.4268 2.00879L17.3408 7.90137C17.6755 8.93138 18.6357 9.62886 19.7188 9.62891H25.915C27.3679 9.62918 27.9714 11.4878 26.7959 12.3418L21.7842 15.9844C20.908 16.621 20.5413 17.7492 20.876 18.7793L22.79 24.6719C23.239 26.0537 21.658 27.2025 20.4824 26.3486L15.4697 22.707C14.5935 22.0704 13.4065 22.0704 12.5303 22.707L7.51758 26.3486C6.34205 27.2025 4.76102 26.0537 5.20996 24.6719L7.12402 18.7793C7.45871 17.7492 7.09204 16.621 6.21582 15.9844L1.20312 12.3418C0.0283308 11.4876 0.632322 9.62919 2.08496 9.62891H8.28125C9.36427 9.62886 10.3245 8.93138 10.6592 7.90137L12.5732 2.00879Z" fill="white" stroke="#D9D9D9"/>
                                                    </svg>
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 28 28" fill="none">
                                                        <path d="M12.5732 2.00879C13.0223 0.626827 14.9777 0.62682 15.4268 2.00879L17.3408 7.90137C17.6755 8.93138 18.6357 9.62886 19.7188 9.62891H25.915C27.3679 9.62918 27.9714 11.4878 26.7959 12.3418L21.7842 15.9844C20.908 16.621 20.5413 17.7492 20.876 18.7793L22.79 24.6719C23.239 26.0537 21.658 27.2025 20.4824 26.3486L15.4697 22.707C14.5935 22.0704 13.4065 22.0704 12.5303 22.707L7.51758 26.3486C6.34205 27.2025 4.76102 26.0537 5.20996 24.6719L7.12402 18.7793C7.45871 17.7492 7.09204 16.621 6.21582 15.9844L1.20312 12.3418C0.0283308 11.4876 0.632322 9.62919 2.08496 9.62891H8.28125C9.36427 9.62886 10.3245 8.93138 10.6592 7.90137L12.5732 2.00879Z" fill="white" stroke="#D9D9D9"/>
                                                    </svg>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="comment-container mt-2">
                                            <div class="comment-text">
                                                Gcash is easy but why does it have to be so cumbersome to reach support or give a feedback suggestion
                                                <br><br>
                                                spent 10 min deleting spam emails they should be sorted and 3 clicks to delete the spam email
                                            </div>
                                            <button class="see-more-btn">See more</button>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="d-flex gap-2">
                                            <div class="my-auto">
                                                <img class="comment-user-img" alt="Decoration Images" loading="lazy" decoding="async" width="60" height="60" src="https://promo.tradersunited.org/assets/dispute_images/fifth-section/faq-images/sariwati.webp?v=5.0.0">
                                            </div>
                                            <div class="my-auto">
                                                <div class="comment-user-name">
                                                    Sariwati Yuliana Damanyanti
                                                </div>
                                                <div class="comment-user-date">
                                                    Sep 4, 2023
                                                </div>
                                                <div class="comment-user-rating d-flex gap-1">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 28 28" fill="none">
                                                        <path d="M12.5732 2.00879C13.0223 0.626827 14.9777 0.62682 15.4268 2.00879L17.3408 7.90137C17.6755 8.93138 18.6357 9.62886 19.7188 9.62891H25.915C27.3679 9.62918 27.9714 11.4878 26.7959 12.3418L21.7842 15.9844C20.908 16.621 20.5413 17.7492 20.876 18.7793L22.79 24.6719C23.239 26.0537 21.658 27.2025 20.4824 26.3486L15.4697 22.707C14.5935 22.0704 13.4065 22.0704 12.5303 22.707L7.51758 26.3486C6.34205 27.2025 4.76102 26.0537 5.20996 24.6719L7.12402 18.7793C7.45871 17.7492 7.09204 16.621 6.21582 15.9844L1.20312 12.3418C0.0283308 11.4876 0.632322 9.62919 2.08496 9.62891H8.28125C9.36427 9.62886 10.3245 8.93138 10.6592 7.90137L12.5732 2.00879Z" fill="#FFC400" stroke="#AFB1B6"/>
                                                    </svg>
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 28 28" fill="none">
                                                        <path d="M12.5732 2.00879C13.0223 0.626827 14.9777 0.62682 15.4268 2.00879L17.3408 7.90137C17.6755 8.93138 18.6357 9.62886 19.7188 9.62891H25.915C27.3679 9.62918 27.9714 11.4878 26.7959 12.3418L21.7842 15.9844C20.908 16.621 20.5413 17.7492 20.876 18.7793L22.79 24.6719C23.239 26.0537 21.658 27.2025 20.4824 26.3486L15.4697 22.707C14.5935 22.0704 13.4065 22.0704 12.5303 22.707L7.51758 26.3486C6.34205 27.2025 4.76102 26.0537 5.20996 24.6719L7.12402 18.7793C7.45871 17.7492 7.09204 16.621 6.21582 15.9844L1.20312 12.3418C0.0283308 11.4876 0.632322 9.62919 2.08496 9.62891H8.28125C9.36427 9.62886 10.3245 8.93138 10.6592 7.90137L12.5732 2.00879Z" fill="white" stroke="#D9D9D9"/>
                                                    </svg>
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 28 28" fill="none">
                                                        <path d="M12.5732 2.00879C13.0223 0.626827 14.9777 0.62682 15.4268 2.00879L17.3408 7.90137C17.6755 8.93138 18.6357 9.62886 19.7188 9.62891H25.915C27.3679 9.62918 27.9714 11.4878 26.7959 12.3418L21.7842 15.9844C20.908 16.621 20.5413 17.7492 20.876 18.7793L22.79 24.6719C23.239 26.0537 21.658 27.2025 20.4824 26.3486L15.4697 22.707C14.5935 22.0704 13.4065 22.0704 12.5303 22.707L7.51758 26.3486C6.34205 27.2025 4.76102 26.0537 5.20996 24.6719L7.12402 18.7793C7.45871 17.7492 7.09204 16.621 6.21582 15.9844L1.20312 12.3418C0.0283308 11.4876 0.632322 9.62919 2.08496 9.62891H8.28125C9.36427 9.62886 10.3245 8.93138 10.6592 7.90137L12.5732 2.00879Z" fill="white" stroke="#D9D9D9"/>
                                                    </svg>
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 28 28" fill="none">
                                                        <path d="M12.5732 2.00879C13.0223 0.626827 14.9777 0.62682 15.4268 2.00879L17.3408 7.90137C17.6755 8.93138 18.6357 9.62886 19.7188 9.62891H25.915C27.3679 9.62918 27.9714 11.4878 26.7959 12.3418L21.7842 15.9844C20.908 16.621 20.5413 17.7492 20.876 18.7793L22.79 24.6719C23.239 26.0537 21.658 27.2025 20.4824 26.3486L15.4697 22.707C14.5935 22.0704 13.4065 22.0704 12.5303 22.707L7.51758 26.3486C6.34205 27.2025 4.76102 26.0537 5.20996 24.6719L7.12402 18.7793C7.45871 17.7492 7.09204 16.621 6.21582 15.9844L1.20312 12.3418C0.0283308 11.4876 0.632322 9.62919 2.08496 9.62891H8.28125C9.36427 9.62886 10.3245 8.93138 10.6592 7.90137L12.5732 2.00879Z" fill="white" stroke="#D9D9D9"/>
                                                    </svg>
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 28 28" fill="none">
                                                        <path d="M12.5732 2.00879C13.0223 0.626827 14.9777 0.62682 15.4268 2.00879L17.3408 7.90137C17.6755 8.93138 18.6357 9.62886 19.7188 9.62891H25.915C27.3679 9.62918 27.9714 11.4878 26.7959 12.3418L21.7842 15.9844C20.908 16.621 20.5413 17.7492 20.876 18.7793L22.79 24.6719C23.239 26.0537 21.658 27.2025 20.4824 26.3486L15.4697 22.707C14.5935 22.0704 13.4065 22.0704 12.5303 22.707L7.51758 26.3486C6.34205 27.2025 4.76102 26.0537 5.20996 24.6719L7.12402 18.7793C7.45871 17.7492 7.09204 16.621 6.21582 15.9844L1.20312 12.3418C0.0283308 11.4876 0.632322 9.62919 2.08496 9.62891H8.28125C9.36427 9.62886 10.3245 8.93138 10.6592 7.90137L12.5732 2.00879Z" fill="white" stroke="#D9D9D9"/>
                                                    </svg>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="comment-container mt-2">
                                            <div class="comment-text">
                                                Gcash is no longer accessible if you are using wifi on a non local or private DNS server. It seems that Gcash is now GeoBlocked. It may cause inconvenience to most users specifically those using VPN f
                                            </div>
                                            <button class="see-more-btn">See more</button>
                                        </div>
                                    </div>
                                    
                                    <div class="swiper-slide">Slide 3</div>
                                    <div class="swiper-slide">Slide 4</div>
                                    <div class="swiper-slide">Slide 5</div>
                                    <div class="swiper-slide">Slide 6</div>
                                    <div class="swiper-slide">Slide 7</div>
                                    <div class="swiper-slide">Slide 8</div>
                                    <div class="swiper-slide">Slide 9</div>
                                </div>

                                
                            </div>
                            
                            <div class="swiper-button-next"></div>
                                 <div class="swiper-button-prev"></div>
                            
                        </div>
                    </div> -->
                </div>
                <!-- <div class="col-3 rating-view-landing-section-second-content">
                    <div class="rating-view-landing-section-second-content-div d-flex">
                        <div class="rating-view-landing-section-second-content-div-content m-auto">
                            <div class="rating-view-landing-section-second-content-div-content-header">TRU Rating</div>
                            <div class="rating-view-landing-section-second-content-div-content-rating my-2">9.85</div>
                            <div class="rating-view-landing-section-second-content-div-content-organization-rating">Organization Rating: <span style="font-size: 16.5px;color: #08C165;border-radius: 8px;border: 0.1px solid #08C165;padding: 3px 10px;">9.82</span></div>
                            <div class="rating-view-landing-section-second-content-div-content-member-rating">Members Rating: <span style="font-size: 16.5px;color: #08C165;border-radius: 8px;border: 0.1px solid #08C165;padding: 3px 10px;">9.82</span></div>
                            
                        </div>
                    </div>
                </div> -->
            </div>
        </div>
    </section>
    
    <style>
        .toggle-header {
            cursor: pointer;
            display: flex;
            align-items: center;
        }

        .toggle-icon {
            margin-right: 10px;
            font-weight: bold;
            transition: transform 0.2s;
        }

        .toggle-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.7s ease, padding 0.7s ease;
            padding: 0 15px;
            border-top: none;
        }

        .toggle-content.open {
            max-height: 2000px;

        }
    </style>

    <!-- <section id="comprehensive-rating" class="rating-view-second-section">
        <div class="rating-view-second-section-container row mx-auto">
            <div class="rating-view-second-section-first-div row">
                <div class="col-9 rating-view-second-section-first-div-first-content mt-2">
                    <div class="rating-view-second-section-first-div-first-content">
                        <span class="rating-view-second-section-first-div-first-content-title"> Comprehensive Organization Rating</span>
                    </div>
                    <div class="rating-view-second-section-first-div-padding">
                        <div class="rating-view-second-section-first-div-body">
                            <div class="collapsible-section">
                                <div class="rating-view-second-section-first-div-first-content-about-title toggle-header">
                                    <span class="toggle-icon">+</span>
                                    Legal and Compliance
                                </div>
                                <div class="toggle-content">
                                    <br>
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus ut nisl fringilla, at vehicula libero finibus. Phasellus congue, tortor in bibendum accumsan, elit nulla malesuada ex, ac condimentum libero diam sit amet nisl. Suspendisse vitae ipsum lorem. Nunc non mollis risus.
                                    <br><br>
                                    Company Registration
                                    <br><br>
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus 
                                    <br><br>
                                    Registration Jurisdiction
                                    <br><br>
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus 
                                    <br><br>
                                    Regulatory Licenses
                                    <br><br>
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus 
                                    <br><br>
                                    Regulatory Reputation
                                    <br><br>
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus 
                                    <br><br>
                                    Compliance Record
                                    <br><br>
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus 
                                    <br><br>
                                </div>
                            </div>
                            
                            <div class="collapsible-section">
                                <div class="rating-view-second-section-first-div-first-content-about-title toggle-header">
                                    <span class="toggle-icon">+</span>
                                    Security and Risk Management
                                </div>
                                <div class="toggle-content">
                                    <br>
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus ut nisl fringilla, at vehicula libero finibus. Phasellus congue, tortor in bibendum accumsan, elit nulla malesuada ex, ac condimentum libero diam sit amet nisl. Suspendisse vitae ipsum lorem. Nunc non mollis risus.
                                    <br><br>
                                    Cybersecurity and IT Safety
                                    <br><br>
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus 
                                    <br><br>
                                    Client Fund Protection
                                    <br><br>
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus 
                                    <br><br>
                                </div>
                            </div>

                            <div class="collapsible-section">
                                <div class="rating-view-second-section-first-div-first-content-about-title toggle-header">
                                    <span class="toggle-icon">+</span>
                                    Product Range and Offering
                                </div>
                                <div class="toggle-content">
                                    <br>
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus ut nisl fringilla, at vehicula libero finibus. Phasellus congue, tortor in bibendum accumsan, elit nulla malesuada ex, ac condimentum libero diam sit amet nisl. Suspendisse vitae ipsum lorem. Nunc non mollis risus.
                                    <br><br>
                                    Asset Classes Available
                                    <br><br>
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus 
                                    <br><br>
                                    Number and Diversity of Instruments
                                    <br><br>
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus 
                                    <br><br>
                                    Account Types and Accessibility
                                    <br><br>
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus 
                                    <br><br>
                                    Additional Services
                                    <br><br>
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus 
                                    <br><br>
                                </div>
                            </div>

                            <div class="collapsible-section">
                                <div class="rating-view-second-section-first-div-first-content-about-title toggle-header">
                                    <span class="toggle-icon">+</span>
                                    Company Stability, Integrity and Transparency
                                </div>
                                <div class="toggle-content">
                                    <br>
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus ut nisl fringilla, at vehicula libero finibus. Phasellus congue, tortor in bibendum accumsan, elit nulla malesuada ex, ac condimentum libero diam sit amet nisl. Suspendisse vitae ipsum lorem. Nunc non mollis risus.
                                    <br><br>
                                    Corporate Structure and Ownership
                                    <br><br>
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus 
                                    <br><br>
                                    Geo Presence and Reach
                                    <br><br>
                                    Terms of Service and other Documentations
                                    <br><br>
                                </div>
                            </div>

                            <div class="collapsible-section">
                                <div class="rating-view-second-section-first-div-first-content-about-title toggle-header">
                                    <span class="toggle-icon">+</span>
                                    Fees & Pricing
                                </div>
                                <div class="toggle-content">
                                    <br>
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus ut nisl fringilla, at vehicula libero finibus. Phasellus congue, tortor in bibendum accumsan, elit nulla malesuada ex, ac condimentum libero diam sit amet nisl. Suspendisse vitae ipsum lorem. Nunc non mollis risus.
                                    <br><br>
                                    Trading Fees
                                    <br><br>
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus 
                                    <br><br>
                                    Deposit and Withdrawal Fees
                                    <br><br>
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus 
                                    <br><br>
                                    Non-trading Fees
                                    <br><br>
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus 
                                    <br><br>
                                </div>
                            </div>

                            <div class="collapsible-section">
                                <div class="rating-view-second-section-first-div-first-content-about-title toggle-header">
                                    <span class="toggle-icon">+</span>
                                    Trading Platform & Technology
                                </div>
                                <div class="toggle-content">
                                    <br>
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus ut nisl fringilla, at vehicula libero finibus. Phasellus congue, tortor in bibendum accumsan, elit nulla malesuada ex, ac condimentum libero diam sit amet nisl. Suspendisse vitae ipsum lorem. Nunc non mollis risus.
                                    <br><br>
                                    Platform Availability & Quality
                                    <br><br>
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus 
                                    <br><br>
                                    Execution and Order Quality
                                    <br><br>
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus 
                                    <br><br>
                                    Tools and Analytics
                                    <br><br>
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus 
                                    <br><br>
                                    Innovation and Integrations
                                    <br><br>
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus 
                                    <br><br>
                                </div>
                            </div>

                            <div class="collapsible-section">
                                <div class="rating-view-second-section-first-div-first-content-about-title toggle-header">
                                    <span class="toggle-icon">+</span>
                                    Customer Experience and Support
                                </div>
                                <div class="toggle-content">
                                    <br>
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus ut nisl fringilla, at vehicula libero finibus. Phasellus congue, tortor in bibendum accumsan, elit nulla malesuada ex, ac condimentum libero diam sit amet nisl. Suspendisse vitae ipsum lorem. Nunc non mollis risus.
                                    <br><br>
                                    Customer Support Quality
                                    <br><br>
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus 
                                    <br><br>
                                    Educational Resources
                                    <br><br>
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus 
                                    <br><br>
                                    Community and Other Services
                                    <br><br>
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus 
                                    <br><br>
                                    Account Setup and Management
                                    <br><br>
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus 
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-3 rating-view-landing-section-second-content">
                    <div class="rating-view-landing-section-second-content-div d-flex">
                        <div class="rating-view-landing-section-second-content-div-content m-auto">
                            <div class="rating-view-landing-section-second-content-div-content-rating-2">9.40</div> 
                            <div class="rating-view-landing-section-second-content-div-content-sub-header-2 ">COMPREHENSIVE ORGANIZATION RATING </div>
                            <div class="mt-3">
                                <div class="d-flex rating-view-landing-section-second-content-div-content-category">
                                    <div class="rating-view-landing-section-second-content-div-content-title my-auto">Legal and Compliance</div>
                                    <div class="rating-view-landing-section-second-content-div-content-rate ms-auto my-auto">9</div>
                                </div>
                                <div class="d-flex rating-view-landing-section-second-content-div-content-category">
                                    <div class="rating-view-landing-section-second-content-div-content-title my-auto">Security & Risk Management</div>
                                    <div class="rating-view-landing-section-second-content-div-content-rate ms-auto my-auto">8</div>
                                </div>
                                <div class="d-flex rating-view-landing-section-second-content-div-content-category">
                                    <div class="rating-view-landing-section-second-content-div-content-title my-auto">Product Range & Offering</div>
                                    <div class="rating-view-landing-section-second-content-div-content-rate ms-auto my-auto">7</div>
                                </div>
                                <div class="d-flex rating-view-landing-section-second-content-div-content-category">
                                    <div class="rating-view-landing-section-second-content-div-content-title my-auto">Company Stability, Integrity and Transparency</div>
                                    <div class="rating-view-landing-section-second-content-div-content-rate ms-auto my-auto">6</div>
                                </div>
                                <div class="d-flex rating-view-landing-section-second-content-div-content-category">
                                    <div class="rating-view-landing-section-second-content-div-content-title my-auto">Fees & Pricing</div>
                                    <div class="rating-view-landing-section-second-content-div-content-rate ms-auto my-auto">5</div>
                                </div>
                                <div class="d-flex rating-view-landing-section-second-content-div-content-category">
                                    <div class="rating-view-landing-section-second-content-div-content-title my-auto">Trading Platform & Technology</div>
                                    <div class="rating-view-landing-section-second-content-div-content-rate ms-auto my-auto">4</div>
                                </div>
                                <div class="d-flex rating-view-landing-section-second-content-div-content-category">
                                    <div class="rating-view-landing-section-second-content-div-content-title my-auto">Customer Experience & Support</div>
                                    <div class="rating-view-landing-section-second-content-div-content-rate ms-auto my-auto">3</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->

    <section id="reviews" class="rating-view-third-section pt-3">
        <div class="rating-view-third-section-container row mx-auto">
                        <hr>
            <div class="rating-view-third-section-first-div row">
                <div class="col-9 rating-view-second-section-first-div-first-content mt-2 d-flex">
                    <div class="rating-view-third-section-first-div-first-content">
                        <span class="rating-view-third-section-first-div-first-content-title"> Members Collective Rating</span>
                    </div>
                    <!-- <div class="rating-view-second-section-first-div-first-content-filter-div d-flex">
                        <div class="d-flex gap-2 my-auto">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <mask id="mask0_6550_42" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="2" y="2" width="16" height="16">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M2.00049 2H21.5001V21.5007H2.00049V2Z" fill="white"/>
                                </mask>
                                <g mask="url(#mask0_6550_42)">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M8.77349 11.5985C8.79149 11.6145 8.80849 11.6295 8.82549 11.6475C9.90449 12.7535 10.4995 14.2185 10.4995 15.7735V19.7575L12.7355 18.5395C12.9115 18.4435 13.0205 18.2555 13.0205 18.0485V15.7615C13.0205 14.2125 13.6095 12.7525 14.6785 11.6525L19.5155 6.50751C19.8285 6.17451 20.0005 5.73751 20.0005 5.27651V4.34051C20.0005 3.87651 19.6345 3.49951 19.1865 3.49951H4.31549C3.86649 3.49951 3.50049 3.87651 3.50049 4.34051V5.27651C3.50049 5.73751 3.67249 6.17451 3.98549 6.50651L8.77349 11.5985ZM10.1465 21.5005C9.94449 21.5005 9.74449 21.4465 9.56249 21.3385C9.21049 21.1285 8.99949 20.7575 8.99949 20.3455V15.7735C8.99949 14.6385 8.57649 13.5695 7.80549 12.7505C7.78249 12.7315 7.75949 12.7105 7.73949 12.6885L2.89349 7.53551C2.31749 6.92351 2.00049 6.12051 2.00049 5.27651V4.34051C2.00049 3.04951 3.03949 1.99951 4.31549 1.99951H19.1865C20.4615 1.99951 21.5005 3.04951 21.5005 4.34051V5.27651C21.5005 6.11951 21.1835 6.92151 20.6095 7.53451L15.7625 12.6885C14.9595 13.5165 14.5205 14.6055 14.5205 15.7615V18.0485C14.5205 18.8045 14.1115 19.4965 13.4535 19.8565L10.6925 21.3605C10.5205 21.4535 10.3335 21.5005 10.1465 21.5005Z" fill="black"/>
                                </g>
                            </svg>
                            <div class="rating-view-second-section-first-div-first-content-filter-label">Filter:</div>
                        </div>
                        <div class="d-flex my-auto">
                            <select class="form-select rating-search-category" aria-label="Default select example">
                                <option selected="">Ratings</option>
                                <option value="1">One</option>
                                <option value="2">Two</option>
                                <option value="3">Three</option>
                            </select>
                        </div>
                        <div class="d-flex my-auto">
                            <select class="form-select rating-search-category" aria-label="Default select example">
                                <option selected="">User Verification</option>
                                <option value="1">One</option>
                                <option value="2">Two</option>
                                <option value="3">Three</option>
                            </select>
                        </div>
                        <div class="d-flex my-auto">
                            <select class="form-select rating-search-category" aria-label="Default select example">
                                <option selected="">Review Verification</option>
                                <option value="1">One</option>
                                <option value="2">Two</option>
                                <option value="3">Three</option>
                            </select>
                        </div>
                        <div class="d-flex my-auto">
                            <select class="form-select rating-search-category" aria-label="Default select example">
                                <option selected="">Company Response</option>
                                <option value="1">One</option>
                                <option value="2">Two</option>
                                <option value="3">Three</option>
                            </select>
                        </div>
                    </div>
                    <div class="rating-view-second-section-first-div-first-content-filter-div d-flex">
                        <div class="ms-auto d-flex">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <label for="rating-search-sort" class="col-form-label">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"> <path d="M16.8396 5.79639C17.2193 5.79639 17.5331 6.07854 17.5828 6.44462L17.5896 6.54639V20.1642C17.5896 20.5784 17.2538 20.9142 16.8396 20.9142C16.4599 20.9142 16.1461 20.632 16.0964 20.2659L16.0896 20.1642V6.54639C16.0896 6.13217 16.4254 5.79639 16.8396 5.79639Z" fill="black"/> <path d="M20.3857 15.5393C20.6779 15.2457 21.1528 15.2446 21.4464 15.5368C21.7133 15.8025 21.7384 16.2191 21.5213 16.5132L21.4488 16.5975L17.3711 20.6941C17.1045 20.9619 16.6863 20.9862 16.3922 20.7672L16.3079 20.6941L12.2302 16.5975C11.9379 16.3039 11.939 15.829 12.2326 15.5368C12.4995 15.2712 12.9162 15.2479 13.2093 15.4664L13.2933 15.5393L16.8391 19.1012L20.3857 15.5393Z" fill="black"/> <path d="M6.91113 3.08301C7.29083 3.08301 7.60462 3.36516 7.65429 3.73124L7.66113 3.83301V17.4508C7.66113 17.865 7.32535 18.2008 6.91113 18.2008C6.53144 18.2008 6.21764 17.9186 6.16798 17.5526L6.16113 17.4508V3.83301C6.16113 3.41879 6.49692 3.08301 6.91113 3.08301Z" fill="black"/> <path d="M6.37972 3.30342C6.64624 3.03566 7.06449 3.01132 7.3586 3.23039L7.44283 3.30342L11.5206 7.40008C11.8128 7.69365 11.8117 8.16852 11.5182 8.46074C11.2513 8.72639 10.8346 8.74963 10.5414 8.5311L10.4575 8.45829L6.91105 4.89519L3.36505 8.45829C3.0994 8.72517 2.68279 8.75034 2.38868 8.53316L2.30439 8.46074C2.03751 8.19509 2.01234 7.77848 2.22952 7.48437L2.30194 7.40008L6.37972 3.30342Z" fill="black"/> </svg>
                                    </label>
                                </div>
                                <div class="col-auto">
                                    <select id="rating-search-sort" class="form-select rating-search-sort" aria-label="Default select example">
                                        <option selected>Newest First</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div> -->

                    <div class="rating-view-third-section-first-div-first-content-no-comment-div d-flex m-auto">
                        <div class="rating-view-third-section-first-div-first-content-no-comment-text m-auto text-center">
                            <span>No reviews</span> <br>
                            This company hasn’t received any reviews yet.  
                        </div>
 
                    </div>
                        <!-- <div class="rating-view-third-section-first-div-first-content-comment-div">
                            <div class="rating-view-third-section-first-div-first-content-comment-div-header d-flex gap-3">
                                <div class="rating-view-third-section-first-div-first-content-comment-div-header-profile-img d-flex">
                                    <img width="60" height="60" src="https://promo.tradersunited.org/assets/dispute_images/fifth-section/faq-images/renzo.webp?v=5.0.0" alt="">
                                </div>
                                <div class="rating-view-third-section-first-div-first-content-comment-div-header-profile-details my-auto">
                                    <div class="rating-view-third-section-first-div-first-content-comment-div-header-profile-name">
                                        Rajiv Kapoor
                                    </div>
                                    <div class="rating-view-third-section-first-div-first-content-comment-div-header-profile-bio">Happy FX Trader</div>
                                </div>
                                <div class="rating-view-third-section-first-div-first-content-comment-div-header-tags my-auto ms-auto d-flex gap-1">
                                    <div class="d-flex ms-auto">
                                        <div class="rating-view-third-section-first-div-first-content-comment-div-header-tag" style="color:#08C165">
                                        Verified
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex ms-auto">
                                        <div class="rating-view-third-section-first-div-first-content-comment-div-header-tag" style="color:#878686">
                                            Company Responded
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="rating-view-third-section-first-div-first-content-comment-div-body d-flex">
                                <div class="rating-view-third-section-first-div-first-content-comment-date-div">
                                    <div class="rating-view-third-section-first-div-first-content-comment-date">
                                        2025-05-22 08:51
                                    </div>
                                </div>
                                <div>
                                    <div class="rating-view-third-section-first-div-first-content-comment-header d-flex">
                                        <div class="rating-view-third-section-first-div-first-content-comment-title">
                                            Lorem ipsum dolor sit amet
                                        </div>  
                                    </div>  
                                    <div class="rating-view-third-section-first-div-first-content-comment-description">
                                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus 
                                    </div>
                                </div>
                            </div>
                            <div class="rating-view-third-section-first-div-first-content-comment-div-option d-flex">
                                <div class="rating-view-third-section-first-div-first-content-comment-date-div">
                                    <div class="rating-view-third-section-first-div-first-content-comment-date">
                                    </div>
                                </div>
                                <div class="d-flex gap-4">
                                    <div class="d-flex s gap-2">
                                        <svg class="my-auto" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"> <mask id="mask0_6142_3955" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="2" y="3" width="21" height="16"> <path fill-rule="evenodd" clip-rule="evenodd" d="M2 3H22.4725V22.501H2V3Z" fill="white"/> </mask> <g mask="url(#mask0_6142_3955)"> <path fill-rule="evenodd" clip-rule="evenodd" d="M3.82371 12.1231C5.22571 16.4851 10.7647 20.0121 12.2367 20.8851C13.7137 20.0031 19.2927 16.4371 20.6497 12.1271C21.5407 9.34112 20.7137 5.81212 17.4277 4.75312C15.8357 4.24212 13.9787 4.55312 12.6967 5.54512C12.4287 5.75112 12.0567 5.75512 11.7867 5.55112C10.4287 4.53012 8.65471 4.23112 7.03771 4.75312C3.75671 5.81112 2.93271 9.34012 3.82371 12.1231ZM12.2377 22.5011C12.1137 22.5011 11.9907 22.4711 11.8787 22.4101C11.5657 22.2391 4.19271 18.1751 2.39571 12.5811C2.39471 12.5811 2.39471 12.5801 2.39471 12.5801C1.26671 9.05812 2.52271 4.63212 6.57771 3.32512C8.48171 2.70912 10.5567 2.98012 12.2347 4.03912C13.8607 3.01112 16.0207 2.72712 17.8867 3.32512C21.9457 4.63412 23.2057 9.05912 22.0787 12.5801C20.3397 18.1101 12.9127 22.2351 12.5977 22.4081C12.4857 22.4701 12.3617 22.5011 12.2377 22.5011Z" fill="#B6AFAF"/> </g> <path fill-rule="evenodd" clip-rule="evenodd" d="M18.1537 10.6248C17.7667 10.6248 17.4387 10.3278 17.4067 9.93578C17.3407 9.11378 16.7907 8.41978 16.0077 8.16678C15.6127 8.03878 15.3967 7.61578 15.5237 7.22278C15.6527 6.82878 16.0717 6.61478 16.4677 6.73878C17.8307 7.17978 18.7857 8.38678 18.9027 9.81378C18.9357 10.2268 18.6287 10.5888 18.2157 10.6218C18.1947 10.6238 18.1747 10.6248 18.1537 10.6248Z" fill="#B6AFAF"/> </svg>
                                        <div class="my-auto">(1,000+) Helpful</div>
                                    </div>
                                    <div class="d-flex rating-view-third-section-first-div-first-content-comment-div-option-txt gap-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"> <path fill-rule="evenodd" clip-rule="evenodd" d="M11.3192 22H6.43324C3.98924 22 2.00024 20.011 2.00024 17.565V6.436C2.00024 3.99 3.98924 2 6.43324 2H11.3082C13.7542 2 15.7442 3.99 15.7442 6.436V7.368C15.7442 7.782 15.4082 8.118 14.9942 8.118C14.5802 8.118 14.2442 7.782 14.2442 7.368V6.436C14.2442 4.816 12.9272 3.5 11.3082 3.5H6.43324C4.81624 3.5 3.50024 4.816 3.50024 6.436V17.565C3.50024 19.184 4.81624 20.5 6.43324 20.5H11.3192C12.9312 20.5 14.2442 19.188 14.2442 17.576V16.633C14.2442 16.219 14.5802 15.883 14.9942 15.883C15.4082 15.883 15.7442 16.219 15.7442 16.633V17.576C15.7442 20.016 13.7582 22 11.3192 22Z" fill="#AFB1B6"/> <mask id="mask0_6550_837" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="8" y="11" width="15" height="2"> <path fill-rule="evenodd" clip-rule="evenodd" d="M8.99609 11.25H22.537V12.75H8.99609V11.25Z" fill="white"/> </mask> <g mask="url(#mask0_6550_837)"> <path fill-rule="evenodd" clip-rule="evenodd" d="M21.7871 12.75H9.74609C9.33209 12.75 8.99609 12.414 8.99609 12C8.99609 11.586 9.33209 11.25 9.74609 11.25H21.7871C22.2011 11.25 22.5371 11.586 22.5371 12C22.5371 12.414 22.2011 12.75 21.7871 12.75Z" fill="#AFB1B6"/> </g> <mask id="mask1_6550_837" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="18" y="8" width="5" height="8"> <path fill-rule="evenodd" clip-rule="evenodd" d="M18.1096 8.33545H22.537V15.6662H18.1096V8.33545Z" fill="white"/> </mask> <g mask="url(#mask1_6550_837)"> <path fill-rule="evenodd" clip-rule="evenodd" d="M18.8594 15.6662C18.6674 15.6662 18.4744 15.5932 18.3284 15.4452C18.0364 15.1512 18.0374 14.6772 18.3304 14.3852L20.7244 12.0002L18.3304 9.6162C18.0374 9.3242 18.0354 8.8502 18.3284 8.5562C18.6204 8.2622 19.0944 8.2622 19.3884 8.5542L22.3164 11.4692C22.4584 11.6092 22.5374 11.8012 22.5374 12.0002C22.5374 12.1992 22.4584 12.3912 22.3164 12.5312L19.3884 15.4472C19.2424 15.5932 19.0504 15.6662 18.8594 15.6662Z" fill="#AFB1B6"/> </g> </svg>
                                        <div class="my-auto">(143) Share</div>
                                    </div>
                                </div>
                            </div>

                            <div class="rating-view-third-section-first-div-first-content-comment-div-body-response d-flex">
                                <div class="rating-view-third-section-first-div-first-content-comment-date-div">
                                    <div class="rating-view-third-section-first-div-first-content-comment-date">
                                        2025-05-22 08:51
                                    </div>
                                </div>
                                <div>
                                    <div class="rating-view-third-section-first-div-first-content-comment-header d-flex gap-3">
                                        <div class="rating-view-third-section-first-div-first-content-comment-div-header-profile-img d-flex">
                                            <img width="60" height="60" src="https://tradersunited.org/assets/images/RPP-images/sixth-section/logo.webp" alt="">
                                        </div>
                                        <div class="rating-view-third-section-first-div-first-content-comment-div-header-profile-details my-auto">
                                        <div class="rating-view-third-section-first-div-first-content-comment-div-header-profile-company">
                                            ICMarkets
                                        </div>
                                    </div>
                                    </div>  
                                    <div class="rating-view-third-section-first-div-first-content-comment-description">
                                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus 
                                    </div>
                                </div>
                            </div>
                        </div> -->

                    <!-- <div class="rating-view-third-section-first-div-first-content-comment-div">
                        <div class="rating-view-third-section-first-div-first-content-comment-div-header d-flex gap-3">
                            <div class="rating-view-third-section-first-div-first-content-comment-div-header-profile-img d-flex">
                                <img width="60" height="60" src="https://promo.tradersunited.org/assets/dispute_images/fifth-section/faq-images/renzo.webp?v=5.0.0" alt="">
                            </div>
                            <div class="rating-view-third-section-first-div-first-content-comment-div-header-profile-details my-auto">
                                <div class="rating-view-third-section-first-div-first-content-comment-div-header-profile-name">
                                    Rajiv Kapoor
                                </div>
                                <div class="rating-view-third-section-first-div-first-content-comment-div-header-profile-bio">Happy FX Trader</div>
                            </div>
                            <div class="rating-view-third-section-first-div-first-content-comment-div-header-tags my-auto ms-auto d-flex gap-1">
                                <div class="d-flex ms-auto">
                                    <div class="rating-view-third-section-first-div-first-content-comment-div-header-tag" style="color:#08C165">
                                    Verified
                                    </div>
                                </div>
                                
                                <div class="d-flex ms-auto">
                                    <div class="rating-view-third-section-first-div-first-content-comment-div-header-tag" style="color:#878686">
                                        Awaiting Company Response
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="rating-view-third-section-first-div-first-content-comment-div-body d-flex">
                            <div class="rating-view-third-section-first-div-first-content-comment-date-div">
                                <div class="rating-view-third-section-first-div-first-content-comment-date">
                                    2025-05-22 08:51
                                </div>
                            </div>
                            <div>
                                <div class="rating-view-third-section-first-div-first-content-comment-header d-flex">
                                    <div class="rating-view-third-section-first-div-first-content-comment-title">
                                        Lorem ipsum dolor sit amet
                                    </div>  
                                </div>  
                                <div class="rating-view-third-section-first-div-first-content-comment-description">
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. Vivamus dapibus risus 
                                </div>
                            </div>
                        </div>
                        <div class="rating-view-third-section-first-div-first-content-comment-div-option d-flex">
                            <div class="rating-view-third-section-first-div-first-content-comment-date-div">
                                <div class="rating-view-third-section-first-div-first-content-comment-date">
                                </div>
                            </div>
                            <div class="d-flex gap-4">
                                <div class="d-flex rating-view-third-section-first-div-first-content-comment-div-option-txt gap-2">
                                    <svg class="my-auto" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"> <mask id="mask0_6142_3955" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="2" y="3" width="21" height="16"> <path fill-rule="evenodd" clip-rule="evenodd" d="M2 3H22.4725V22.501H2V3Z" fill="white"/> </mask> <g mask="url(#mask0_6142_3955)"> <path fill-rule="evenodd" clip-rule="evenodd" d="M3.82371 12.1231C5.22571 16.4851 10.7647 20.0121 12.2367 20.8851C13.7137 20.0031 19.2927 16.4371 20.6497 12.1271C21.5407 9.34112 20.7137 5.81212 17.4277 4.75312C15.8357 4.24212 13.9787 4.55312 12.6967 5.54512C12.4287 5.75112 12.0567 5.75512 11.7867 5.55112C10.4287 4.53012 8.65471 4.23112 7.03771 4.75312C3.75671 5.81112 2.93271 9.34012 3.82371 12.1231ZM12.2377 22.5011C12.1137 22.5011 11.9907 22.4711 11.8787 22.4101C11.5657 22.2391 4.19271 18.1751 2.39571 12.5811C2.39471 12.5811 2.39471 12.5801 2.39471 12.5801C1.26671 9.05812 2.52271 4.63212 6.57771 3.32512C8.48171 2.70912 10.5567 2.98012 12.2347 4.03912C13.8607 3.01112 16.0207 2.72712 17.8867 3.32512C21.9457 4.63412 23.2057 9.05912 22.0787 12.5801C20.3397 18.1101 12.9127 22.2351 12.5977 22.4081C12.4857 22.4701 12.3617 22.5011 12.2377 22.5011Z" fill="#B6AFAF"/> </g> <path fill-rule="evenodd" clip-rule="evenodd" d="M18.1537 10.6248C17.7667 10.6248 17.4387 10.3278 17.4067 9.93578C17.3407 9.11378 16.7907 8.41978 16.0077 8.16678C15.6127 8.03878 15.3967 7.61578 15.5237 7.22278C15.6527 6.82878 16.0717 6.61478 16.4677 6.73878C17.8307 7.17978 18.7857 8.38678 18.9027 9.81378C18.9357 10.2268 18.6287 10.5888 18.2157 10.6218C18.1947 10.6238 18.1747 10.6248 18.1537 10.6248Z" fill="#B6AFAF"/> </svg>
                                    <div class="my-auto">Helpful</div>
                                </div>
                                <div class="d-flex rating-view-third-section-first-div-first-content-comment-div-option-txt gap-2">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"> <path fill-rule="evenodd" clip-rule="evenodd" d="M11.3192 22H6.43324C3.98924 22 2.00024 20.011 2.00024 17.565V6.436C2.00024 3.99 3.98924 2 6.43324 2H11.3082C13.7542 2 15.7442 3.99 15.7442 6.436V7.368C15.7442 7.782 15.4082 8.118 14.9942 8.118C14.5802 8.118 14.2442 7.782 14.2442 7.368V6.436C14.2442 4.816 12.9272 3.5 11.3082 3.5H6.43324C4.81624 3.5 3.50024 4.816 3.50024 6.436V17.565C3.50024 19.184 4.81624 20.5 6.43324 20.5H11.3192C12.9312 20.5 14.2442 19.188 14.2442 17.576V16.633C14.2442 16.219 14.5802 15.883 14.9942 15.883C15.4082 15.883 15.7442 16.219 15.7442 16.633V17.576C15.7442 20.016 13.7582 22 11.3192 22Z" fill="#AFB1B6"/> <mask id="mask0_6550_837" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="8" y="11" width="15" height="2"> <path fill-rule="evenodd" clip-rule="evenodd" d="M8.99609 11.25H22.537V12.75H8.99609V11.25Z" fill="white"/> </mask> <g mask="url(#mask0_6550_837)"> <path fill-rule="evenodd" clip-rule="evenodd" d="M21.7871 12.75H9.74609C9.33209 12.75 8.99609 12.414 8.99609 12C8.99609 11.586 9.33209 11.25 9.74609 11.25H21.7871C22.2011 11.25 22.5371 11.586 22.5371 12C22.5371 12.414 22.2011 12.75 21.7871 12.75Z" fill="#AFB1B6"/> </g> <mask id="mask1_6550_837" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="18" y="8" width="5" height="8"> <path fill-rule="evenodd" clip-rule="evenodd" d="M18.1096 8.33545H22.537V15.6662H18.1096V8.33545Z" fill="white"/> </mask> <g mask="url(#mask1_6550_837)"> <path fill-rule="evenodd" clip-rule="evenodd" d="M18.8594 15.6662C18.6674 15.6662 18.4744 15.5932 18.3284 15.4452C18.0364 15.1512 18.0374 14.6772 18.3304 14.3852L20.7244 12.0002L18.3304 9.6162C18.0374 9.3242 18.0354 8.8502 18.3284 8.5562C18.6204 8.2622 19.0944 8.2622 19.3884 8.5542L22.3164 11.4692C22.4584 11.6092 22.5374 11.8012 22.5374 12.0002C22.5374 12.1992 22.4584 12.3912 22.3164 12.5312L19.3884 15.4472C19.2424 15.5932 19.0504 15.6662 18.8594 15.6662Z" fill="#AFB1B6"/> </g> </svg>
                                    <div class="my-auto">Share</div>
                                </div>
                            </div>
                        </div>
                    </div> -->

                    <div class="d-flex mt-3">
                        <nav class="mx-auto" aria-label="...">
                            <ul class="pagination">
                                <li class="page-item disabled">
                                <a class="page-link">Previous</a>
                                </li>
                                <li class="page-item"><a class="page-link" href="">1</a></li>
                                <li class="page-item active">
                                <a class="page-link" href="" aria-current="page">2</a>
                                </li>
                                <li class="page-item"><a class="page-link" href="">3</a></li>
                                <li class="page-item">
                                <a class="page-link" href="">Next</a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
                <div class="col-3 rating-view-landing-section-second-content">
                    <div class="rating-view-landing-section-second-content-div d-flex">
                        <div class="rating-view-landing-section-second-content-div-content m-auto">
                            <div class="rating-view-landing-section-second-content-div-content-rating-2">8.5</div> 
                            <div class="rating-view-landing-section-second-content-div-content-sub-header-2 cor-sub-header-2">MEMBERS COLLECTIVE RATING </div>
                            <div class="mt-3">
                                <div class="rating-view-landing-section-second-content-div-content-rating-comment">
                                    <div class="rating-view-third-section-rating-comment-txt">
                                        5-stars
                                    </div>
                                    <div class="progress five-star" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                                        <div class="progress-bar" style="width: 0%;background:#06E173;border-radius:999px;">100%</div>
                                    </div>
                                </div>

                                <div class="rating-view-landing-section-second-content-div-content-rating-comment">
                                    <div class="rating-view-third-section-rating-comment-txt">
                                        4-stars
                                    </div>
                                    <div class="progress four-star" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                                        <div class="progress-bar" style="width: 0%;background:#8AF10B;border-radius:999px;">75%</div>
                                    </div>
                                </div>

                                <div class="rating-view-landing-section-second-content-div-content-rating-comment">
                                    <div class="rating-view-third-section-rating-comment-txt">
                                        3-stars
                                    </div>
                                    <div class="progress three-star" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                                        <div class="progress-bar" style="width: 0%;background:#E0F405;border-radius:999px;">50%</div>
                                    </div>
                                </div>

                                <div class="rating-view-landing-section-second-content-div-content-rating-comment">
                                    <div class="rating-view-third-section-rating-comment-txt">
                                        2-stars
                                    </div>
                                    <div class="progress two-star" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                                        <div class="progress-bar" style="width: 0%;background:#F3AB0F;border-radius:999px;">25%</div>
                                    </div>
                                </div>

                                <div class="rating-view-landing-section-second-content-div-content-rating-comment">
                                    <div class="rating-view-third-section-rating-comment-txt">
                                        3-stars
                                    </div>
                                    <div class="progress one-star" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                                        <div class="progress-bar" style="width: 0%;background:#C10808;border-radius:999px;">0%</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="rating-view-fourth-section">
            <div class="rating-view-fourth-section-container row mx-auto">
                <div class="rating-view-fourth-section-first-div row">
                    <div class="rating-view-fourth-section-first-content d-flex col-12">
                        <div class="my-auto w-100">
                            <h1 class="rating-view-fourth-section-first-content-title text-center">
                                How was your experience with <br>{company name}?
                            </h1>
                            <!-- <div class="rating-view-fourth-section-first-content-description text-center">
                                Add it to TRU Rating Board and write its first review!    
                            </div> -->
                            <div class="d-flex">
                                <a class="mx-auto rating-view-fourth-section-first-content-btn">Write a Review</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    <!-- <script>
        function toggleFAQ(){var hiddenElements=document.querySelectorAll('.faq-hidden');var showMoreButton=document.querySelector('.fifth-section-show-more');hiddenElements.forEach(function(element){if(element.style.display==='none'||element.style.display===''){element.style.display='block';showMoreButton.textContent='Show less'}else{element.style.display='none';showMoreButton.textContent='Show more'}})}
    </script> -->

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.rating-view-landing-section-nav .nav-link').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();

                    // Update active class
                    document.querySelectorAll('.rating-view-landing-section-nav .nav-link')
                        .forEach(el => el.classList.remove('active'));
                    this.classList.add('active');

                    const targetId = this.getAttribute('data-tab');
                    const targetSection = document.getElementById(targetId);
                    if (targetSection) {
                        const rect = targetSection.getBoundingClientRect();
                        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
                        const targetPosition = rect.top + scrollTop - 100;
                        lenis.scrollTo(targetPosition, {
                            offset: 0,
                            duration: 2,
                            easing: (t) => 1 - Math.pow(1 - t, 4)
                        });
                    }
                });
            });
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
        var swiper = new Swiper(".mySwiper", {
            slidesPerView: 2,
            spaceBetween: 30,
            navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
            },
        });
    </script>

  
    <script>
        document.querySelectorAll('.toggle-header').forEach(header => {
            header.addEventListener('click', () => {
                const content = header.nextElementSibling;
                const icon = header.querySelector('.toggle-icon');

                content.classList.toggle('open');
                icon.textContent = content.classList.contains('open') ? '−' : '+';
            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('header.subpage', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Support Manager\Desktop\tru-international\james - TRU\tru-international\Website - Test\tru-international\resources\views/pages/rating-view-company.blade.php ENDPATH**/ ?>