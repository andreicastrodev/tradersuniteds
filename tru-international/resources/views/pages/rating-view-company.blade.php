@extends('header.subpage')
@section('additional-head-content')
    @include('pages.components.pages.rating_view_company_css')
    <style>
        .rating-view-second-section-first-div-slider {
            position: relative;
            height: 100%;
        }

        .swiper-wrapper {
            align-items: stretch;
        }

        .swiper {
            width: 100%;
            height: 100%;
            min-height: 100%;
        }

        .swiper-wrapper {
            align-items: stretch;
        }

        .swiper-slide {
            display: flex;
            flex-direction: column;
            padding: 24px;
            font-size: 16px;
            border-radius: 8px;
            border: 1px solid #D9D9D9;
            background: #fff;
            height: 231px;
        }

        .comment-user-img {
            border-radius: 12px;
        }

        .comment-user-name {
            font-weight: 600;
            font-size: 16px;
        }

        .comment-user-date {
            font-size: 14px;
            line-height: 24px;
        }

        .swiper-button-next,
        .swiper-button-prev {
            color: #1681C2;
        }

        .swiper-button-prev {
            left: -2px;
        }

        .swiper-button-next {
            right: -2px;
        }

        .swiper-button-next:after,
        .swiper-button-prev:after {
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

    <style>
        .rating-view-landing-section-header-details {
            overflow: hidden;
            position: relative;

        }

        .company-information.collapsed {
            max-height: 300px;
            padding-bottom: 75px;
        }

        .cor-section.collapsed {
            max-height: 625px;
            padding-bottom: 75px;
        }

        .rating-view-landing-section-header-details.expanded {
            max-height: 100%;
            padding-bottom: 75px;
        }

        .show-more-overlay {
            background: linear-gradient(to top,
                    rgba(255, 255, 255, 1) 30%,
                    rgba(255, 255, 255, 0.7) 80%,
                    rgba(255, 255, 255, 0) 100%);
            display: none;
            border-radius: 0 0 12px 12px;
            padding: 24px;
            width: 100%;
            height: 75px;
            position: absolute;
            bottom: 0;
            left: 0;
            z-index: 1;
        }

        .show-button.rotate svg {
            transform: rotate(180deg);
        }
    </style>


    <style>
        .cor-content h2 {
            font-size: 18px;
            font-weight: 600;
            color: #1681C2;
            margin-top: 12px;
        }

        .cor-content h3 {
            font-size: 16px;
            font-weight: 500;
            margin-top: 12px;
        }

        .cor-content p {
            font-size: 14px;
            margin-top: 12px;
        }
    </style>
@endsection
@section('content')

    {{-- ✅ Overall COR Score --}}
    @php
        $cor = $company->cor_score ?? 0;
        $mcr = $company->mcr_score ?? 0;

        // ✅ TRU Rating Logic
        // Normalize nulls and handle cases where only one metric is present.
        // Treat missing (null) metrics differently from explicit zero values.
        $hasCor = isset($company->cor_score) && $company->cor_score !== null && $company->cor_score !== '';
        $hasMcr = isset($company->mcr_score) && $company->mcr_score !== null && $company->mcr_score !== '';

        if ($hasCor && $hasMcr) {
            // Both available -> simple average
            $tru = ($cor + $mcr) / 2;
        } elseif ($hasCor) {
            // Only COR available -> use COR as TRU
            $tru = $cor;
        } elseif ($hasMcr) {
            // Only MCR available -> use MCR as TRU
            $tru = $mcr;
        } else {
            // Neither available -> leave TRU null so the view can show N/A
            $tru = null;
        }


        $ratingColor = function ($value) {
            // N/A / base background uses #eee
            if ($value <= 0)
                return '#eeeeee';

            // Rebalanced stops (designed to read well on a #eee background)
            if ($value >= 9)
                return '#008f4c'; // excellent — deep green
            if ($value >= 7)
                return '#7fcf3f'; // good — lime
            if ($value >= 5)
                return '#e6d12a'; // fair — warm yellow (not too bright)
            if ($value >= 3)
                return '#ef8a00'; // poor — orange
            if ($value >= 1)
                return '#d34343'; // bad — strong red
        };

        $truColor = $ratingColor($tru);
        $corColor = $ratingColor($cor);
        $mcrColor = $ratingColor($mcr);
    @endphp


    @php
        $mcr = $company->mcr_score ?? 0;
        $maxStars = 5;
        $fullStars = floor($mcr / 2); // convert 0-10 scale to 0-5 stars
        $emptyStars = $maxStars - $fullStars;
    @endphp

    @php
        $reviews = $company->reviews ?? collect();

        // Count reviews per star rating (1–5)
        $ratingCounts = [
            5 => $reviews->where('rating', 5)->count(),
            4 => $reviews->where('rating', 4)->count(),
            3 => $reviews->where('rating', 3)->count(),
            2 => $reviews->where('rating', 2)->count(),
            1 => $reviews->where('rating', 1)->count(),
        ];

        $totalReviews = $reviews->count();

        // Compute percentages (avoid division by zero)
        $ratingPercentages = [];
        foreach ($ratingCounts as $stars => $count) {
            $ratingPercentages[$stars] = $totalReviews > 0
                ? round(($count / $totalReviews) * 100, 1)
                : 0;
        }
    @endphp

    @php
        $factorNames = [
            'Legal and Compliance',
            'Security & Risk Management',
            'Product Range & Offering',
            'Company Stability, Integrity and Transparency',
            'Fees & Pricing',
            'Trading Platform & Technology',
            'Customer Experience & Support'
        ];

        $factorScores = $company->factors->pluck('score')->toArray() ?? [];
    @endphp

    <div class="fixed-banner"
        style="position: fixed; top:70px;z-index:10;padding:12px 0px;display:none;left:50%; transform:translateX(-50%);max-width:1200px;width:100%;">
        <div class="d-flex gap-3 my-auto ms-auto" style="background: rgba(255,255,255,0.05); /* very light */
                    padding:12px 16px; 
                    border-radius:12px; 
                    border:1px solid #E6E7E7;
                    backdrop-filter: blur(6px); /* subtle blur */ 
                    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
                    margin-right: -15px;">
            <div class="rating-view-landing-section-header-details-img-fixed my-auto d-flex">
                @php
                    $companyImage = !empty($company->details['image'])
                        ? "https://tradersunited.s3.af-south-1.amazonaws.com/company_images/test/{$company->details['image']}"
                        : env('DEFAULT_RATING_IMG_URL');
                @endphp

                <img 
                    src="{{ $companyImage }}" 
                    class="w-100 my-auto" 
                    alt="{{ $company->company_name }} logo"
                />
            </div>
            <div class="my-auto">
                <a href="/rating-board/companies/review/{{ $company->company_directory}}" target="__blank"
                    class="d-flex gap-2 write-review-btn" style="">
                    <svg class="my-auto" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M20.7508 21.9397H13.4978C13.0838 21.9397 12.7478 21.6037 12.7478 21.1897C12.7478 20.7757 13.0838 20.4397 13.4978 20.4397H20.7508C21.1648 20.4397 21.5008 20.7757 21.5008 21.1897C21.5008 21.6037 21.1648 21.9397 20.7508 21.9397Z"
                            fill="white" />
                        <mask id="mask0_6122_3846" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="2" y="3"
                            width="18" height="19">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M2.00024 3.00016H19.1808V21.9397H2.00024V3.00016Z" fill="white" />
                        </mask>
                        <g mask="url(#mask0_6122_3846)">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M13.1105 5.0168L3.69552 16.7918C3.52452 17.0058 3.46152 17.2818 3.52452 17.5468L4.20552 20.4318L7.24452 20.3938C7.53352 20.3908 7.80052 20.2618 7.97752 20.0418C11.1945 16.0168 17.3275 8.3428 17.5015 8.1178C17.6655 7.8518 17.7295 7.4758 17.6435 7.1138C17.5555 6.7428 17.3245 6.4278 16.9915 6.2268C16.9205 6.1778 15.2355 4.8698 15.1835 4.8288C14.5495 4.3208 13.6245 4.4088 13.1105 5.0168ZM3.61352 21.9398C3.26652 21.9398 2.96452 21.7018 2.88352 21.3628L2.06452 17.8918C1.89552 17.1728 2.06352 16.4308 2.52452 15.8548L11.9445 4.0728C11.9485 4.0688 11.9515 4.0638 11.9555 4.0598C12.9885 2.8248 14.8565 2.6428 16.1165 3.6538C16.1665 3.6928 17.8395 4.9928 17.8395 4.9928C18.4475 5.3548 18.9225 6.0018 19.1025 6.7678C19.2815 7.5258 19.1515 8.3078 18.7345 8.9688C18.7035 9.0178 18.6765 9.0598 9.14852 20.9798C8.68952 21.5518 8.00152 21.8848 7.26252 21.8938L3.62352 21.9398H3.61352Z"
                                fill="white" />
                        </g>
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M16.2234 11.6848C16.0634 11.6848 15.9034 11.6338 15.7664 11.5298L10.3144 7.34181C9.98642 7.08981 9.92442 6.61981 10.1764 6.28981C10.4294 5.96181 10.8994 5.90081 11.2284 6.15281L16.6814 10.3398C17.0094 10.5918 17.0714 11.0628 16.8184 11.3918C16.6714 11.5838 16.4484 11.6848 16.2234 11.6848Z"
                            fill="white" />
                    </svg>
                    <span class="my-auto">Write&nbsp;Review</span>
                </a>
            </div>

            <div class="my-auto">
                <div class="d-flex gap-2">
                    <svg width="18" viewBox="0 0 24 24" fill="none">
                        <path
                            d="M9.15316 5.40838C10.4198 3.13613 11.0531 2 12 2C12.9469 2 13.5802 3.13612 14.8468 5.40837L15.1745 5.99623C15.5345 6.64193 15.7144 6.96479 15.9951 7.17781C16.2757 7.39083 16.6251 7.4699 17.3241 7.62805L17.9605 7.77203C20.4201 8.32856 21.65 8.60682 21.9426 9.54773C22.2352 10.4886 21.3968 11.4691 19.7199 13.4299L19.2861 13.9372C18.8096 14.4944 18.5713 14.773 18.4641 15.1177C18.357 15.4624 18.393 15.8341 18.465 16.5776L18.5306 17.2544C18.7841 19.8706 18.9109 21.1787 18.1449 21.7602C17.3788 22.3417 16.2273 21.8115 13.9243 20.7512L13.3285 20.4768C12.6741 20.1755 12.3469 20.0248 12 20.0248C11.6531 20.0248 11.3259 20.1755 10.6715 20.4768L10.0757 20.7512C7.77268 21.8115 6.62118 22.3417 5.85515 21.7602C5.08912 21.1787 5.21588 19.8706 5.4694 17.2544L5.53498 16.5776C5.60703 15.8341 5.64305 15.4624 5.53586 15.1177C5.42868 14.773 5.19043 14.4944 4.71392 13.9372L4.2801 13.4299C2.60325 11.4691 1.76482 10.4886 2.05742 9.54773C2.35002 8.60682 3.57986 8.32856 6.03954 7.77203L6.67589 7.62805C7.37485 7.4699 7.72433 7.39083 8.00494 7.17781C8.28555 6.96479 8.46553 6.64194 8.82547 5.99623L9.15316 5.40838Z"
                            fill="{{ $truColor }}"></path>
                    </svg>
                    <h3 class="text-center" style="font-size: 24px; font-weight:700;">
                        {{ $tru !== null ? number_format($tru, 2) : 'N/A' }}
                    </h3>
                </div>

                <div>
                    <h4 class="text-center" style="font-size: 12px; font-weight:500;">
                        TRU Rating
                    </h4>
                </div>

            </div>

        </div>
    </div>

    <section id="overview" class="rating-view-landing-section">

        <div class="rating-view-landing-section-container row mx-auto pt-120-d">
            <div class="rating-view-landing-section-header w-100 row col-12" style="padding:0;">
                <div class="dis" style="display: flex;">
                    <div class="col-9 m-col-r" style="padding:0;border-right: 1px solid #E6E7E7;overf">
                        <div class="rating-view-landing-section-header-details">
                            <div class="d-flex gap-2 my-auto">
                                <div class="rating-view-landing-section-header-details-img my-auto d-flex">
                               @php
                                    $companyImage = !empty($company->details['image'])
                                        ? "https://tradersunited.s3.af-south-1.amazonaws.com/company_images/test/{$company->details['image']}"
                                        : env('DEFAULT_RATING_IMG_URL');
                                @endphp

                                <img 
                                    src="{{ $companyImage }}" 
                                    class="w-100 my-auto" 
                                    alt="{{ $company->company_name }} logo"
                                />
                                </div>
                                <div class="rating-view-landing-section-header-details-information my-auto">
                                    <div class="claimed-wrap">
                                        <div class="d-flex gap-1 align-content-center"
                                            style="border: 1px solid #E6E7E7;padding: 3px 6px;border-radius: 6px;">
                                            <!-- <svg class="rating-view-landing-section-first-content-item-tag" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <mask id="mask0_6122_3768" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="4" y="2" width="17" height="21">
                                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M4.00024 2.0004H20.9671V22.356H4.00024V2.0004Z" fill="white"/>
                                                    </mask>
                                                    <g mask="url(#mask0_6122_3768)">
                                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M12.4837 3.5C11.6357 3.5 6.28566 5.384 5.66866 5.899C5.48666 6.082 5.47966 6.4 5.51866 8.529C5.53666 9.555 5.56166 10.949 5.56166 12.879C5.56166 18.08 11.2837 20.389 12.4827 20.814C13.6807 20.387 19.4057 18.065 19.4057 12.879C19.4057 10.947 19.4307 9.552 19.4497 8.526C19.4877 6.399 19.4807 6.081 19.2877 5.889C18.6827 5.384 13.3317 3.5 12.4837 3.5ZM12.4837 22.356C12.4107 22.356 12.3377 22.346 12.2667 22.324C11.9317 22.223 4.06166 19.761 4.06166 12.879C4.06166 10.962 4.03666 9.575 4.01866 8.557C3.97266 6.014 3.96266 5.484 4.61966 4.828C5.40466 4.041 11.3497 2 12.4837 2C13.6167 2 19.5617 4.041 20.3487 4.828C21.0047 5.484 20.9947 6.014 20.9487 8.554C20.9307 9.572 20.9057 10.959 20.9057 12.879C20.9057 19.761 13.0357 22.223 12.7007 22.324C12.6297 22.346 12.5567 22.356 12.4837 22.356Z" fill="#E7AA2D"/>
                                                    </g>
                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M11.7771 14.5195C11.5781 14.5195 11.3871 14.4405 11.2461 14.2995L9.35413 12.4055C9.06213 12.1125 9.06213 11.6365 9.35513 11.3445C9.64713 11.0515 10.1231 11.0515 10.4161 11.3445L11.7771 12.7075L15.1451 9.3395C15.4381 9.0465 15.9121 9.0465 16.2051 9.3395C16.4981 9.6325 16.4981 10.1075 16.2051 10.4005L12.3071 14.2995C12.1671 14.4405 11.9761 14.5195 11.7771 14.5195Z" fill="#E7AA2D"/>
                                                </svg> -->
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <mask id="mask0_6157_4206" style="mask-type:luminance"
                                                    maskUnits="userSpaceOnUse" x="4" y="2" width="17" height="21">
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M4.00024 2.00037H20.9671V22.356H4.00024V2.00037Z" fill="white" />
                                                </mask>
                                                <g mask="url(#mask0_6157_4206)">
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M12.4837 3.5C11.6357 3.5 6.28566 5.384 5.66866 5.899C5.48666 6.082 5.47966 6.4 5.51866 8.529C5.53666 9.555 5.56166 10.949 5.56166 12.879C5.56166 18.08 11.2837 20.389 12.4827 20.814C13.6807 20.387 19.4057 18.065 19.4057 12.879C19.4057 10.947 19.4307 9.552 19.4497 8.526C19.4877 6.399 19.4807 6.081 19.2877 5.889C18.6827 5.384 13.3317 3.5 12.4837 3.5ZM12.4837 22.356C12.4107 22.356 12.3377 22.346 12.2667 22.324C11.9317 22.223 4.06166 19.761 4.06166 12.879C4.06166 10.962 4.03666 9.575 4.01866 8.557C3.97266 6.014 3.96266 5.484 4.61966 4.828C5.40466 4.041 11.3497 2 12.4837 2C13.6167 2 19.5617 4.041 20.3487 4.828C21.0047 5.484 20.9947 6.014 20.9487 8.554C20.9307 9.572 20.9057 10.959 20.9057 12.879C20.9057 19.761 13.0357 22.223 12.7007 22.324C12.6297 22.346 12.5567 22.356 12.4837 22.356Z"
                                                        fill="#878686" />
                                                </g>
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                    d="M11.7771 14.5195C11.5781 14.5195 11.3871 14.4405 11.2461 14.2995L9.35413 12.4055C9.06213 12.1125 9.06213 11.6365 9.35513 11.3445C9.64713 11.0515 10.1231 11.0515 10.4161 11.3445L11.7771 12.7075L15.1451 9.3395C15.4381 9.0465 15.9121 9.0465 16.2051 9.3395C16.4981 9.6325 16.4981 10.1075 16.2051 10.4005L12.3071 14.2995C12.1671 14.4405 11.9761 14.5195 11.7771 14.5195Z"
                                                    fill="#878686" />
                                            </svg>
                                            <div class="my-auto rating-view-landing-section-first-content-item-tag-name"
                                                style="font-weight: 600;font-size: 14px;">
                                                Unclaimed
                                            </div>
                                        </div>
                                    </div>
                                    <h1 class="rating-view-landing-section-header-details-information-Name">
                                        {{ $company->company_name }}</h1>

                                    <div class="d-flex gap-2 d-flx-m">
                                        <a href="/rating-board/companies/review/{{$company->company_directory}}"
                                            target="__blank" class="d-flex gap-2 write-review-btn-2" style="">
                                            <svg class="my-auto" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                    d="M20.7508 21.9397H13.4978C13.0838 21.9397 12.7478 21.6037 12.7478 21.1897C12.7478 20.7757 13.0838 20.4397 13.4978 20.4397H20.7508C21.1648 20.4397 21.5008 20.7757 21.5008 21.1897C21.5008 21.6037 21.1648 21.9397 20.7508 21.9397Z"
                                                    fill="white" />
                                                <mask id="mask0_6122_3846" style="mask-type:luminance"
                                                    maskUnits="userSpaceOnUse" x="2" y="3" width="18" height="19">
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M2.00024 3.00016H19.1808V21.9397H2.00024V3.00016Z"
                                                        fill="white" />
                                                </mask>
                                                <g mask="url(#mask0_6122_3846)">
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M13.1105 5.0168L3.69552 16.7918C3.52452 17.0058 3.46152 17.2818 3.52452 17.5468L4.20552 20.4318L7.24452 20.3938C7.53352 20.3908 7.80052 20.2618 7.97752 20.0418C11.1945 16.0168 17.3275 8.3428 17.5015 8.1178C17.6655 7.8518 17.7295 7.4758 17.6435 7.1138C17.5555 6.7428 17.3245 6.4278 16.9915 6.2268C16.9205 6.1778 15.2355 4.8698 15.1835 4.8288C14.5495 4.3208 13.6245 4.4088 13.1105 5.0168ZM3.61352 21.9398C3.26652 21.9398 2.96452 21.7018 2.88352 21.3628L2.06452 17.8918C1.89552 17.1728 2.06352 16.4308 2.52452 15.8548L11.9445 4.0728C11.9485 4.0688 11.9515 4.0638 11.9555 4.0598C12.9885 2.8248 14.8565 2.6428 16.1165 3.6538C16.1665 3.6928 17.8395 4.9928 17.8395 4.9928C18.4475 5.3548 18.9225 6.0018 19.1025 6.7678C19.2815 7.5258 19.1515 8.3078 18.7345 8.9688C18.7035 9.0178 18.6765 9.0598 9.14852 20.9798C8.68952 21.5518 8.00152 21.8848 7.26252 21.8938L3.62352 21.9398H3.61352Z"
                                                        fill="white" />
                                                </g>
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                    d="M16.2234 11.6848C16.0634 11.6848 15.9034 11.6338 15.7664 11.5298L10.3144 7.34181C9.98642 7.08981 9.92442 6.61981 10.1764 6.28981C10.4294 5.96181 10.8994 5.90081 11.2284 6.15281L16.6814 10.3398C17.0094 10.5918 17.0714 11.0628 16.8184 11.3918C16.6714 11.5838 16.4484 11.6848 16.2234 11.6848Z"
                                                    fill="white" />
                                            </svg>
                                            <span>Write&nbsp;Review</span>
                                        </a>
                                        <a href="{{ $company->company_website }}" target="__blank"
                                            class="d-flex gap-2 visit-website-btn">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                    d="M11.3192 22H6.43324C3.98924 22 2.00024 20.011 2.00024 17.565V6.436C2.00024 3.99 3.98924 2 6.43324 2H11.3082C13.7542 2 15.7442 3.99 15.7442 6.436V7.368C15.7442 7.782 15.4082 8.118 14.9942 8.118C14.5802 8.118 14.2442 7.782 14.2442 7.368V6.436C14.2442 4.816 12.9272 3.5 11.3082 3.5H6.43324C4.81624 3.5 3.50024 4.816 3.50024 6.436V17.565C3.50024 19.184 4.81624 20.5 6.43324 20.5H11.3192C12.9312 20.5 14.2442 19.188 14.2442 17.576V16.633C14.2442 16.219 14.5802 15.883 14.9942 15.883C15.4082 15.883 15.7442 16.219 15.7442 16.633V17.576C15.7442 20.016 13.7582 22 11.3192 22Z"
                                                    fill="#878686" />
                                                <mask id="mask0_6122_3857" style="mask-type:luminance"
                                                    maskUnits="userSpaceOnUse" x="8" y="11" width="15" height="2">
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M8.99609 11.25H22.537V12.75H8.99609V11.25Z" fill="white" />
                                                </mask>
                                                <g mask="url(#mask0_6122_3857)">
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M21.7871 12.75H9.74609C9.33209 12.75 8.99609 12.414 8.99609 12C8.99609 11.586 9.33209 11.25 9.74609 11.25H21.7871C22.2011 11.25 22.5371 11.586 22.5371 12C22.5371 12.414 22.2011 12.75 21.7871 12.75Z"
                                                        fill="#878686" />
                                                </g>
                                                <mask id="mask1_6122_3857" style="mask-type:luminance"
                                                    maskUnits="userSpaceOnUse" x="18" y="8" width="5" height="8">
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M18.1096 8.33525H22.537V15.666H18.1096V8.33525Z" fill="white" />
                                                </mask>
                                                <g mask="url(#mask1_6122_3857)">
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M18.8594 15.666C18.6674 15.666 18.4744 15.593 18.3284 15.445C18.0364 15.151 18.0374 14.677 18.3304 14.385L20.7244 12L18.3304 9.616C18.0374 9.324 18.0354 8.85 18.3284 8.556C18.6204 8.262 19.0944 8.262 19.3884 8.554L22.3164 11.469C22.4584 11.609 22.5374 11.801 22.5374 12C22.5374 12.199 22.4584 12.391 22.3164 12.531L19.3884 15.447C19.2424 15.593 19.0504 15.666 18.8594 15.666Z"
                                                        fill="#878686" />
                                                </g>
                                            </svg>
                                            <span>Visit&nbsp;Website</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="m-col-r col-3 rating-view-landing-section-header-rating d-flex" style="position: relative">
                        <div class="mx-auto" style="padding: 24px;position: sticky;top:75px;max-height: 200px;" style="">
                            <div class="d-flex mx-auto flex-column">
                                <div class="d-flex gap-2 mx-auto">
                                    <svg width="24" viewBox="0 0 24 24" fill="none">
                                        <path
                                            d="M9.15316 5.40838C10.4198 3.13613 11.0531 2 12 2C12.9469 2 13.5802 3.13612 14.8468 5.40837L15.1745 5.99623C15.5345 6.64193 15.7144 6.96479 15.9951 7.17781C16.2757 7.39083 16.6251 7.4699 17.3241 7.62805L17.9605 7.77203C20.4201 8.32856 21.65 8.60682 21.9426 9.54773C22.2352 10.4886 21.3968 11.4691 19.7199 13.4299L19.2861 13.9372C18.8096 14.4944 18.5713 14.773 18.4641 15.1177C18.357 15.4624 18.393 15.8341 18.465 16.5776L18.5306 17.2544C18.7841 19.8706 18.9109 21.1787 18.1449 21.7602C17.3788 22.3417 16.2273 21.8115 13.9243 20.7512L13.3285 20.4768C12.6741 20.1755 12.3469 20.0248 12 20.0248C11.6531 20.0248 11.3259 20.1755 10.6715 20.4768L10.0757 20.7512C7.77268 21.8115 6.62118 22.3417 5.85515 21.7602C5.08912 21.1787 5.21588 19.8706 5.4694 17.2544L5.53498 16.5776C5.60703 15.8341 5.64305 15.4624 5.53586 15.1177C5.42868 14.773 5.19043 14.4944 4.71392 13.9372L4.2801 13.4299C2.60325 11.4691 1.76482 10.4886 2.05742 9.54773C2.35002 8.60682 3.57986 8.32856 6.03954 7.77203L6.67589 7.62805C7.37485 7.4699 7.72433 7.39083 8.00494 7.17781C8.28555 6.96479 8.46553 6.64194 8.82547 5.99623L9.15316 5.40838Z"
                                            fill="{{ $truColor }}"></path>
                                    </svg>
                                    <h3 class="text-center" style="font-size: 36px; font-weight:700;">
                                        {{ $tru !== null ? number_format($tru, 2) : 'N/A' }}
                                    </h3>
                                </div>
                                <h2 class="text-center" style="font-size: 16px; font-weight: 600; margin-bottom: 12px;">
                                    TRU Rating
                                </h2>
                            </div>

                            <div class="d-flex mx-auto" style="flex-direction: column;">
                                <div class="bg33">
                                    <div class="mx-auto d-flex rating-view-landing-section-header-rating-content gap-2"
                                        style="margin-bottom:6px;">
                                        <span
                                            style="font-size:24px;font-weight:700;border-radius:8px;color:{{ $corColor }};padding:3px 10px;">
                                            {{ ($cor ?? 0) != 0 ? number_format($cor, 2) : 'N/A' }}
                                        </span>
                                        <a href="#cor_section" class="my-auto ms-auto"
                                            style="width: 110px;text-decoration: none;">
                                            Comprehensive Organization Rating
                                        </a>
                                    </div>
                                    <div class="mx-auto d-flex rating-view-landing-section-header-rating-content gap-2">
                                        <span
                                            style="font-size:24px;font-weight:700;border-radius:8px;color:{{ $mcrColor }};padding:3px 10px;">
                                            {{ ($mcr ?? 0) != 0 ? number_format($mcr, 2) : 'N/A' }}
                                        </span>
                                        <div class="my-auto ms-auto" style="width: 110px;">
                                            Members Collective Rating
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @php
                    $hasContent =
                        !empty($company->details['overview']) ||
                        (!empty($company->details['countries']) && count($company->details['countries']) > 0) ||
                        (!empty($company->details['regulatory_reputation']) && count($company->details['regulatory_reputation']) > 0) ||
                        (!empty($company->details['support']) && collect($company->details['support'])->pluck('email')->filter()->count() > 0) ||
                        !empty($company->details['registered_address']);
                @endphp

                @if($hasContent)

                    <div class="col-12 rating-view-landing-section-header-details company-information"
                        style="overflow:hidden;position: relative;border-top: 1px solid #E6E7E7;">
                        <div class="gap-2 show-more-overlay">
                            <button class="mt-auto d-flex gap-2 show-button"
                                style="border:none;background:none;font-size: 18px;font-weight:600;color:#e7aa2d;">
                                <span class="my-auto show-text">Show more</span>
                                <svg class="my-auto" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M5.70711 9.71069C5.31658 10.1012 5.31658 10.7344 5.70711 11.1249L10.5993 16.0123C11.3805 16.7927 12.6463 16.7924 13.4271 16.0117L18.3174 11.1213C18.708 10.7308 18.708 10.0976 18.3174 9.70708C17.9269 9.31655 17.2937 9.31655 16.9032 9.70708L12.7176 13.8927C12.3271 14.2833 11.6939 14.2832 11.3034 13.8927L7.12132 9.71069C6.7308 9.32016 6.09763 9.32016 5.70711 9.71069Z"
                                        fill="#e7aa2d"></path>
                                </svg>
                            </button>
                        </div>
                        <h3 style="font-size: 24px;font-weight: 700;margin-bottom:12px;">Overview</h3>

                        @if (!empty($company->details['overview']))
                            <div class="px-2" style="margin-bottom:12px;">
                                <h4 style="font-size: 18px;font-weight: 600;color:#1681C2;margin-top: 12px;">
                                    About {{ $company->company_name }}
                                </h4>
                                <p class="overview-content" style="font-size:14px;margin-top: 12px;">
                                    {{ $company->details['overview'] }}
                                </p>
                            </div>
                        @endif

                        @if (!empty($company->details['countries']) && count($company->details['countries']) > 0)
                            <div class="px-2" style="margin-bottom:12px;">
                                <h4 style="font-size: 18px;font-weight: 600;color:#1681C2;margin-top: 12px;">Country Availability
                                </h4>
                                <div class="overview-content d-flex gap-2 flex-wrap" style="font-size:14px;margin-top: 12px;">
                                    @foreach ($company->details['countries'] as $country)
                                    <a  style="text-decoration: none;"  href="/rating-board/companies?country={{$country['country_code'] }}">
                                        <button class="d-flex align-items-center gap-2"
                                            style="padding: 6px 12px; background:none; border-radius:8px;border:1px solid #E6E7E7; font-size: 14px; font-weight:500;">
                                            <img src="{{ $country['flag'] }}" alt="{{ $country['name'] }} flag"
                                                style="width:20px; height:14px; object-fit:cover;">
                                            <span>{{ $country['name'] }}</span>
                                        </button>
                                    </a>    
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        {{-- ✅ Regulatory Reputation --}}
                        @if (!empty($company->details['regulatory_reputation']) && count($company->details['regulatory_reputation']) > 0)
                            <div class="px-2" style="margin-bottom:12px;">
                                <h4 style="font-size: 18px;font-weight: 600;color:#1681C2;margin-top: 12px;">Regulatory Reputation
                                </h4>
                                <div class="overview-content d-flex gap-2 flex-wrap" style="font-size:14px;margin-top: 12px;">
                                    @foreach ($company->details['regulatory_reputation'] as $regulator)
                                     <a style="text-decoration: none;" href="/rating-board/companies?regulatory_body={{ $regulator['acronym']}}">
                                        <button class="d-flex align-items-center gap-2"
                                            style="padding: 6px 12px; background:none; border-radius:8px;border:1px solid #E6E7E7; font-size: 14px; font-weight:500;">
                                            <span>{{ $regulator['name'] }}</span>
                                            @if (!empty($regulator['acronym']))
                                            @endif
                                        </button>
                                    </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        {{-- ✅ Support --}}
                        @if (!empty($company->details['support']) && count($company->details['support']) > 0)
                            @php
                                // Collect valid emails
                                $emails = collect($company->details['support'])
                                    ->pluck('email')
                                    ->filter()
                                    ->toArray();
                            @endphp

                            @if (count($emails) > 0)
                                <div class="px-2" style="margin-bottom:12px;">
                                    <h4 style="font-size: 18px;font-weight: 600;color:#1681C2;margin-top: 12px;">Support</h4>
                                    <div class="overview-content" style="font-size:14px;margin-top: 12px;">
                                        @foreach ($emails as $index => $email)
                                            <a href="mailto:{{ $email }}"
                                                style="background:none; border-radius:8px; font-size:14px; font-weight:500; color:#131313;">
                                                {{ $email }}
                                            </a>@if ($index < count($emails) - 1),@endif
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endif

                        {{-- ✅ Registered Address --}}
                        @if (!empty($company->details['registered_address']))
                            <div class="px-2" style="margin-bottom:12px;">
                                <h4 style="font-size: 18px;font-weight: 600;color:#1681C2;margin-top: 12px;">Registered Address</h4>
                                <p class="overview-content" style="font-size:14px;margin-top: 12px;">
                                    {{ $company->details['registered_address'] }}
                                </p>
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            <!-- <div style="margin-top: 24px;padding: 0px 24px;">
                    <h2 style="font-size: 24px;font-weight: 700;margin-bottom: 12px;">You might also be interested in</h2>
                    <div class="d-flex" style="gap:24px;">
                        <div style="border-radius:12px;padding:10px;border: 1px solid #E6E7E7;max-width:330px;">
                            <div class="d-flex gap-2" style="border-bottom: 1px solid #E6E7E7;padding-bottom: 12px;width:100%;">
                                <div class="my-auto" style="border-radius: 12px;border: 2px solid var(--subtle-light, #AFB1B6);width: 120px;height: 120px;overflow: hidden;">
                                    <img class="comment-user-img w-100" alt="Decoration Images" src="http://localhost:4000/company_images/1760676937_68f1cc49d038a.png">
                                </div>
                                <div class="my-auto mx-auto">
                                    <div class="d-flex mx-auto flex-column">
                                        <div class="d-flex gap-2 mx-auto">
                                            <svg width="16" viewBox="0 0 24 24" fill="none">
                                                <path d="M9.15316 5.40838C10.4198 3.13613 11.0531 2 12 2C12.9469 2 13.5802 3.13612 14.8468 5.40837L15.1745 5.99623C15.5345 6.64193 15.7144 6.96479 15.9951 7.17781C16.2757 7.39083 16.6251 7.4699 17.3241 7.62805L17.9605 7.77203C20.4201 8.32856 21.65 8.60682 21.9426 9.54773C22.2352 10.4886 21.3968 11.4691 19.7199 13.4299L19.2861 13.9372C18.8096 14.4944 18.5713 14.773 18.4641 15.1177C18.357 15.4624 18.393 15.8341 18.465 16.5776L18.5306 17.2544C18.7841 19.8706 18.9109 21.1787 18.1449 21.7602C17.3788 22.3417 16.2273 21.8115 13.9243 20.7512L13.3285 20.4768C12.6741 20.1755 12.3469 20.0248 12 20.0248C11.6531 20.0248 11.3259 20.1755 10.6715 20.4768L10.0757 20.7512C7.77268 21.8115 6.62118 22.3417 5.85515 21.7602C5.08912 21.1787 5.21588 19.8706 5.4694 17.2544L5.53498 16.5776C5.60703 15.8341 5.64305 15.4624 5.53586 15.1177C5.42868 14.773 5.19043 14.4944 4.71392 13.9372L4.2801 13.4299C2.60325 11.4691 1.76482 10.4886 2.05742 9.54773C2.35002 8.60682 3.57986 8.32856 6.03954 7.77203L6.67589 7.62805C7.37485 7.4699 7.72433 7.39083 8.00494 7.17781C8.28555 6.96479 8.46553 6.64194 8.82547 5.99623L9.15316 5.40838Z" fill="#D12020"></path>
                                            </svg>
                                            <h3 class="text-center" style="font-size: 24px; font-weight:700;">2.80</h3>
                                        </div>
                                        <h2 class="text-center" style="margin-bottom: 6px;font-size: 12px; font-weight: 600;">TRU Rating</h2>
                                    </div>
                                    <div class="d-flex ms-auto" style="flex-direction: column;">
                                        <div>
                                            <div class="mx-auto d-flex rating-view-landing-section-header-rating-content gap-2" style="margin-bottom:6px;">
                                                <span style="font-size:18px;font-weight:700;border-radius:8px;color:#D9E600;padding:3px 10px;">5.60</span>
                                                <a href="#cor_section" class="my-auto ms-auto" style="width: 110px;text-decoration: none;font-size:10px">Comprehensive Organization Rating</a>
                                            </div>
                                            <div class="mx-auto d-flex rating-view-landing-section-header-rating-content gap-2">
                                                <span style="font-size:18px;font-weight:700;border-radius:8px;color:#eee;padding:3px 10px;">N/A</span>
                                                <div class="my-auto ms-auto" style="width: 110px;text-decoration: none;font-size:10px">Members Collective Rating</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div style="padding: 12px 6px;">
                                <div class="d-flex">
                                    <div class="d-flex gap-1 align-content-center" style="border: 1px solid #E6E7E7;padding: 3px 6px;border-radius: 6px;margin-bottom: 6px;">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <mask id="mask0_6157_4206" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="4" y="2" width="17" height="21">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M4.00024 2.00037H20.9671V22.356H4.00024V2.00037Z" fill="white"></path>
                                            </mask>
                                            <g mask="url(#mask0_6157_4206)">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M12.4837 3.5C11.6357 3.5 6.28566 5.384 5.66866 5.899C5.48666 6.082 5.47966 6.4 5.51866 8.529C5.53666 9.555 5.56166 10.949 5.56166 12.879C5.56166 18.08 11.2837 20.389 12.4827 20.814C13.6807 20.387 19.4057 18.065 19.4057 12.879C19.4057 10.947 19.4307 9.552 19.4497 8.526C19.4877 6.399 19.4807 6.081 19.2877 5.889C18.6827 5.384 13.3317 3.5 12.4837 3.5ZM12.4837 22.356C12.4107 22.356 12.3377 22.346 12.2667 22.324C11.9317 22.223 4.06166 19.761 4.06166 12.879C4.06166 10.962 4.03666 9.575 4.01866 8.557C3.97266 6.014 3.96266 5.484 4.61966 4.828C5.40466 4.041 11.3497 2 12.4837 2C13.6167 2 19.5617 4.041 20.3487 4.828C21.0047 5.484 20.9947 6.014 20.9487 8.554C20.9307 9.572 20.9057 10.959 20.9057 12.879C20.9057 19.761 13.0357 22.223 12.7007 22.324C12.6297 22.346 12.5567 22.356 12.4837 22.356Z" fill="#eee"></path>
                                            </g>
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M11.7771 14.5195C11.5781 14.5195 11.3871 14.4405 11.2461 14.2995L9.35413 12.4055C9.06213 12.1125 9.06213 11.6365 9.35513 11.3445C9.64713 11.0515 10.1231 11.0515 10.4161 11.3445L11.7771 12.7075L15.1451 9.3395C15.4381 9.0465 15.9121 9.0465 16.2051 9.3395C16.4981 9.6325 16.4981 10.1075 16.2051 10.4005L12.3071 14.2995C12.1671 14.4405 11.9761 14.5195 11.7771 14.5195Z" fill="#eee"></path>
                                        </svg>
                                        <div class="my-auto rating-view-landing-section-first-content-item-tag-name" style="font-weight: 600;font-size: 12px;">
                                            Unclaimed
                                        </div>
                                    </div>
                                </div>
                                <div class="comment-user-title" style="margin-bottom: 6px;font-size:18px;font-weight:700;">Indopremier</div>
                                <div class="comment-user-text" style="font-size:14px;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;text-overflow:ellipsis;">
                                    PT Indo Premier Sekuritas adalah perusahaan penyedia jasa keuangan terintegrasi di bidang pasar modal yang melayani klien individu maupun korporasi berdasarkan ijin Badan Pengawas Pasar Modal/Otoritas Jasa Keuangan (OJK) nomor KEP-11/PM/PEE/1996. Pada tahun 2002, founders dari Indo Premier membeli perusahaan efek ini dan dinamakan PT Indo Premier Securities yang kemudian berubah menjadi PT Indo
                                </div>
                            </div>
                        </div>
                    </div>
                </div> -->

            <!-- <div style="margin-top: 24px;padding: 0px 24px;">
                    <h2 style="font-size: 24px;font-weight: 700;margin-bottom: 12px;">Recent Review</h2>
                    <div class="d-flex" style="gap:24px;">
                        <div style="border-radius:12px;padding:10px;border: 1px solid #E6E7E7;max-width:376px;">
                            <div class="d-flex gap-3" style="border-bottom: 1px solid #E6E7E7;padding-bottom: 12px;width:100%;">
                                <div class="my-auto">
                                    <img class="comment-user-img" alt="Decoration Images" loading="lazy" decoding="async" width="75" height="75" src="https://promo.tradersunited.org/assets/dispute_images/fifth-section/faq-images/sariwati.webp?v=5.0.0">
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
                            <div class="omment-user-text" style="padding: 6px;font-size:14px;">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam molestie libero vel dapibus vulputate. Suspendisse feugiat pellentesque ante ac ornare. Praesent finibus mauris nisl, a faucibus ipsum porta eu. 
                            </div>
                        </div>
                    </div>
                </div> -->
        </div>
    </section>

    @if(!empty($cor) && $cor > 0 && !empty($company->details['rich_text']))
        <section id="cor_section" class="rating-view-landing-section" style="scroll-margin-top:120px;">
            <div class="rating-view-landing-section-container row mx-auto">
                <div class="dis2 rating-view-landing-section-header w-100 row col-12" style="padding:0;">
                    <div class="col-9 m-col-r" style="padding:0;border-right: 1px solid #E6E7E7;">
                        <div class="rating-view-landing-section-header-details cor-section">
                            <div class="gap-2 show-more-overlay">
                                <button class="mt-auto d-flex gap-2 show-button"
                                    style="border:none;background:none;font-size:18px;font-weight:600;color:#e7aa2d;">
                                    <span class="my-auto show-text">Show more</span>
                                    <svg class="my-auto" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M5.70711 9.71069C5.31658 10.1012 5.31658 10.7344 5.70711 11.1249L10.5993 16.0123C11.3805 16.7927 12.6463 16.7924 13.4271 16.0117L18.3174 11.1213C18.708 10.7308 18.708 10.0976 18.3174 9.70708C17.9269 9.31655 17.2937 9.31655 16.9032 9.70708L12.7176 13.8927C12.3271 14.2833 11.6939 14.2832 11.3034 13.8927L7.12132 9.71069C6.7308 9.32016 6.09763 9.32016 5.70711 9.71069Z"
                                            fill="#e7aa2d"></path>
                                    </svg>
                                </button>
                            </div>
                            <h3 style="font-size:24px;font-weight:700;margin-bottom:12px;">Comprehensive Organization Rating
                            </h3>
                            <div class="cor-content">{!! $company->details['rich_text'] !!}</div>
                        </div>
                    </div>
                    <div class="col-3 m-col-r rating-view-landing-section-header-rating d-flex" style="position: relative">
                        <div class="mx-auto" style="padding:24px; position:sticky; top:145px; max-height:675px;">
                            <div class="d-flex mx-auto flex-column">
                                <div class="d-flex gap-2 mx-auto">
                                    <h3 class="text-center" style="font-size:36px; font-weight:700; color: {{ $corColor }};">
                                        {{ number_format($cor, 2) }}</h3>
                                </div>
                                <h2 class="text-center mx-auto"
                                    style="max-width:200px; font-size:16px; font-weight:600; margin-bottom:12px;">Comprehensive
                                    Organization Rating</h2>
                            </div>

                            {{-- ✅ Static factor names + loop only scores --}}


                            @foreach ($factorNames as $index => $name)
                                @php
                                    $score = $factorScores[$index] ?? 0;

                                    if ($score <= 0)
                                        $color = '#eee';
                                    elseif ($score >= 9)
                                        $color = '#08C165';
                                    elseif ($score >= 7)
                                        $color = '#7FE100';
                                    elseif ($score >= 5)
                                        $color = '#D9E600';
                                    elseif ($score >= 3)
                                        $color = '#F3A600';
                                    elseif ($score >= 1)
                                        $color = '#D12020';
                                    else
                                        $color = '#eeeeeeff';
                                @endphp

                                <div class="d-flex rating-view-landing-section-second-content-div-content-category">
                                    <div class="rating-view-landing-section-second-content-div-content-title my-auto">
                                        {{ $name }}
                                    </div>
                                    <div class="rating-view-landing-section-second-content-div-content-rate ms-auto my-auto"
                                        style="color: {{ $color }}; font-weight:600;">
                                        {{ number_format($score, 2) }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <section id="mcr_section" class="rating-view-landing-section" style="scroll-margin-top:120px;">
        <div class="rating-view-landing-section-container row mx-auto" style="padding: 0px; padding-left:12px; padding-right: 12px;">
            <div class="dis2 rating-view-landing-section-header w-100 row col-12" style="padding:0;">
                <div class=" m-col-r col-9" style="padding:0;border-right: 1px solid #E6E7E7;">
                    <div class="rating-view-landing-section-header-details d-flex flex-column" style="min-height:350px;">
                        <h3 style="font-size:24px;font-weight:700;margin-bottom:12px;">Member Collective Rating</h3>

                        @foreach ($company->reviews as $review)
                            @php
                                // Determine display name based on anonymity
                                if ($review->is_anonymous) {
                                    $reviewerName = 'TRU Member';
                                } elseif (!empty($review->user['full_name'])) {
                                    $reviewerName = $review->user['full_name'];
                                } else {
                                    $reviewerName = 'Anonymous';
                                }

                                $avatarPath = $review->user['communiTrade_avatar'] ?? 'default-avatar.png';
                                $userImage = "https://communitrade.tradersunited.org/{$avatarPath}";
                                $country = $review->user['country'] ?? '';
                                $timeAgo = \Carbon\Carbon::parse($review->created_date)->diffForHumans();
                                $rating = $review->rating ?? 0;

                                // ✅ Rating color logic
                                if ($rating >= 5) {
                                    $ratingColor = '#008f4c'; // excellent — deep green
                                } elseif ($rating >= 4) {
                                    $ratingColor = '#7fcf3f'; // good — lime
                                } elseif ($rating >= 3) {
                                    $ratingColor = '#e6d12a'; // fair — warm yellow
                                } elseif ($rating >= 2) {
                                    $ratingColor = '#ef8a00'; // poor — orange
                                } else {
                                    $ratingColor = '#d34343'; // bad — strong red
                                }
                            @endphp

                            <a class="reviews-id" data-rating="{{ $review->rating ?? 0 }}"
                                style="border: 1px solid #E6E7E7; border-radius: 12px; overflow:hidden; margin-bottom:24px; display:block; text-decoration:none;">
                                {{-- Header --}}
                                <div class="d-flex" style="gap:12px; padding: 24px; border-bottom: 1px solid #E6E7E7;">
                                    @php
                                        // Random soft background colors (contrasts white)
                                        $bgColors = ['#1681C2', '#EF8A00', '#008F4C', '#7FCF3F', '#D34343', '#5C5CE7'];
                                        $randomBg = $bgColors[array_rand($bgColors)];

                                        $firstLetter = strtoupper(substr($review->user['first_name'] ?? 'T', 0, 1));
                                    @endphp

                                    @if ($review->is_anonymous)
                                        {{-- 🟢 Anonymous user avatar --}}
                                        <div class="review-user-images d-flex"
                                            style="width:75px; height:75px; border-radius:12px; overflow:hidden; background:{{ $randomBg }};">
                                            <svg class="m-auto" width="50" height="50" viewBox="0 0 24 24" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                    d="M4.6138 8.54479L4.1875 10.25H2C1.58579 10.25 1.25 10.5858 1.25 11C1.25 11.4142 1.58579 11.75 2 11.75H22C22.4142 11.75 22.75 11.4142 22.75 11C22.75 10.5858 22.4142 10.25 22 10.25H19.8125L19.3862 8.54479C18.8405 6.36211 18.5677 5.27077 17.7539 4.63538C16.9401 4 15.8152 4 13.5653 4H10.4347C8.1848 4 7.05988 4 6.24609 4.63538C5.43231 5.27077 5.15947 6.36211 4.6138 8.54479ZM6.5 21C8.12316 21 9.48826 19.8951 9.88417 18.3963L10.9938 17.8415C11.6272 17.5248 12.3728 17.5248 13.0062 17.8415L14.1158 18.3963C14.5117 19.8951 15.8768 21 17.5 21C19.433 21 21 19.433 21 17.5C21 15.567 19.433 14 17.5 14C15.8399 14 14.4498 15.1558 14.0903 16.7065L13.6771 16.4999C12.6213 15.972 11.3787 15.972 10.3229 16.4999L9.90967 16.7065C9.55023 15.1558 8.16009 14 6.5 14C4.567 14 3 15.567 3 17.5C3 19.433 4.567 21 6.5 21Z"
                                                    fill="#fff" />
                                            </svg>
                                        </div>
                                    @elseif(empty($review->user['communiTrade_avatar']))
                                        {{-- 🟡 No avatar but not anonymous → show first letter --}}
                                        <div class="review-user-images d-flex"
                                            style="width:75px; height:75px; border-radius:12px; overflow:hidden; background:{{ $randomBg }}; justify-content:center; align-items:center;">
                                            <span style="font-size:42px; font-weight:700; color:#fff;">{{ $firstLetter }}</span>
                                        </div>
                                    @else
                                        {{-- 🔵 Regular user with avatar --}}
                                        <div class="review-user-images d-flex"
                                            style="width:75px; height:75px; border-radius:12px; overflow:hidden; background:#131313; border: 2px solid var(--subtle-light, #AFB1B6);">
                                            <img class="w-100 m-auto"
                                                src="{{ !empty($userImage) ? env('IMG_PATH_RATING_URL') . $userImage : env('DEFAULT_RATING_IMG_URL') }}"
                                                alt="{{ $reviewerName }}"
                                                onerror="this.onerror=null;this.src='{{ env('DEFAULT_RATING_IMG_URL') }}';" />
                                        </div>
                                    @endif


                                    <div class="review-user-details my-auto">
                                        <h3 style="font-size:18px; font-weight:600; margin-bottom:3px;color:#131313">
                                            {{ $reviewerName }}</h3>
                                        <h4 style="font-size:14px; color:#878686; margin-bottom:3px;">{{ $country }}</h4>

                                        {{-- ⭐ Stars --}}
                                        <div class="review-rating d-flex gap-1">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <svg width="16" viewBox="0 0 24 24"
                                                    fill="{{ $i <= $rating ? $ratingColor : 'none' }}" stroke="{{ $ratingColor }}"
                                                    stroke-width="1.5" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M9.15316 5.40838C10.4198 3.13613 11.0531 2 12 2C12.9469 2 13.5802 3.13612 14.8468 5.40837L15.1745 5.99623C15.5345 6.64193 15.7144 6.96479 15.9951 7.17781C16.2757 7.39083 16.6251 7.4699 17.3241 7.62805L17.9605 7.77203C20.4201 8.32856 21.65 8.60682 21.9426 9.54773C22.2352 10.4886 21.3968 11.4691 19.7199 13.4299L19.2861 13.9372C18.8096 14.4944 18.5713 14.773 18.4641 15.1177C18.357 15.4624 18.393 15.8341 18.465 16.5776L18.5306 17.2544C18.7841 19.8706 18.9109 21.1787 18.1449 21.7602C17.3788 22.3417 16.2273 21.8115 13.9243 20.7512L13.3285 20.4768C12.6741 20.1755 12.3469 20.0248 12 20.0248C11.6531 20.0248 11.3259 20.1755 10.6715 20.4768L10.0757 20.7512C7.77268 21.8115 6.62118 22.3417 5.85515 21.7602C5.08912 21.1787 5.21588 19.8706 5.4694 17.2544L5.53498 16.5776C5.60703 15.8341 5.64305 15.4624 5.53586 15.1177C5.42868 14.773 5.19043 14.4944 4.71392 13.9372L4.2801 13.4299C2.60325 11.4691 1.76482 10.4886 2.05742 9.54773C2.35002 8.60682 3.57986 8.32856 6.03954 7.77203L6.67589 7.62805C7.37485 7.4699 7.72433 7.39083 8.00494 7.17781C8.28555 6.96479 8.46553 6.64194 8.82547 5.99623L9.15316 5.40838Z" />
                                                </svg>
                                            @endfor
                                        </div>
                                    </div>
                                </div>

                                {{-- Body --}}
                                <div class="d-flex" style="padding: 24px; gap: 24px;">
                                    <div>
                                        <h2 style="font-size:16px; font-weight:500; color:#1681C2; margin-bottom:6px;">
                                            {{ $review->review_title }}
                                        </h2>
                                        <h3 style="margin-bottom:12px; font-size:12px; font-weight:500; color:#878686;">
                                            {{ $timeAgo }}</h3>
                                        <p style="font-size:14px;">{{ $review->review_body }}</p>
                                    </div>
                                </div>

                                {{-- Footer --}}
                                <div class="d-flex" style="padding: 12px; gap: 24px; border-top: 1px solid #E6E7E7;">
                                    <div class="d-flex" style="gap:24px;">
                                        <button class="d-flex gap-2" style="border:none;background:none;">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <mask id="mask0_6142_3955" style="mask-type:luminance"
                                                    maskUnits="userSpaceOnUse" x="2" y="3" width="21" height="20">
                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M2 3H22.4725V22.501H2V3Z"
                                                        fill="white" />
                                                </mask>
                                                <g mask="url(#mask0_6142_3955)">
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M3.82371 12.1231C5.22571 16.4851 10.7647 20.0121 12.2367 20.8851C13.7137 20.0031 19.2927 16.4371 20.6497 12.1271C21.5407 9.34112 20.7137 5.81212 17.4277 4.75312C15.8357 4.24212 13.9787 4.55312 12.6967 5.54512C12.4287 5.75112 12.0567 5.75512 11.7867 5.55112C10.4287 4.53012 8.65471 4.23112 7.03771 4.75312C3.75671 5.81112 2.93271 9.34012 3.82371 12.1231ZM12.2377 22.5011C12.1137 22.5011 11.9907 22.4711 11.8787 22.4101C11.5657 22.2391 4.19271 18.1751 2.39571 12.5811C2.39471 12.5811 2.39471 12.5801 2.39471 12.5801C1.26671 9.05812 2.52271 4.63212 6.57771 3.32512C8.48171 2.70912 10.5567 2.98012 12.2347 4.03912C13.8607 3.01112 16.0207 2.72712 17.8867 3.32512C21.9457 4.63412 23.2057 9.05912 22.0787 12.5801C20.3397 18.1101 12.9127 22.2351 12.5977 22.4081C12.4857 22.4701 12.3617 22.5011 12.2377 22.5011Z"
                                                        fill="#B6AFAF" />
                                                </g>
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                    d="M18.1537 10.6248C17.7667 10.6248 17.4387 10.3278 17.4067 9.93578C17.3407 9.11378 16.7907 8.41978 16.0077 8.16678C15.6127 8.03878 15.3967 7.61578 15.5237 7.22278C15.6527 6.82878 16.0717 6.61478 16.4677 6.73878C17.8307 7.17978 18.7857 8.38678 18.9027 9.81378C18.9357 10.2268 18.6287 10.5888 18.2157 10.6218C18.1947 10.6238 18.1747 10.6248 18.1537 10.6248Z"
                                                    fill="#B6AFAF" />
                                            </svg>
                                            <span class="my-auto" style="font-size:16px;">Helpful</span>
                                        </button>

                                        <button class="d-flex gap-2" style="border:none;background:none;">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                    d="M11.3192 22H6.43324C3.98924 22 2.00024 20.011 2.00024 17.565V6.436C2.00024 3.99 3.98924 2 6.43324 2H11.3082C13.7542 2 15.7442 3.99 15.7442 6.436V7.368C15.7442 7.782 15.4082 8.118 14.9942 8.118C14.5802 8.118 14.2442 7.782 14.2442 7.368V6.436C14.2442 4.816 12.9272 3.5 11.3082 3.5H6.43324C4.81624 3.5 3.50024 4.816 3.50024 6.436V17.565C3.50024 19.184 4.81624 20.5 6.43324 20.5H11.3192C12.9312 20.5 14.2442 19.188 14.2442 17.576V16.633C14.2442 16.219 14.5802 15.883 14.9942 15.883C15.4082 15.883 15.7442 16.219 15.7442 16.633V17.576C15.7442 20.016 13.7582 22 11.3192 22Z"
                                                    fill="#AFB1B6" />
                                                <mask id="mask0_6143_3972" style="mask-type:luminance"
                                                    maskUnits="userSpaceOnUse" x="8" y="11" width="15" height="2">
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M8.99609 11.25H22.537V12.75H8.99609V11.25Z" fill="white" />
                                                </mask>
                                                <g mask="url(#mask0_6143_3972)">
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M21.7871 12.75H9.74609C9.33209 12.75 8.99609 12.414 8.99609 12C8.99609 11.586 9.33209 11.25 9.74609 11.25H21.7871C22.2011 11.25 22.5371 11.586 22.5371 12C22.5371 12.414 22.2011 12.75 21.7871 12.75Z"
                                                        fill="#AFB1B6" />
                                                </g>
                                                <mask id="mask1_6143_3972" style="mask-type:luminance"
                                                    maskUnits="userSpaceOnUse" x="18" y="8" width="5" height="8">
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M18.1096 8.33545H22.537V15.6662H18.1096V8.33545Z" fill="white" />
                                                </mask>
                                                <g mask="url(#mask1_6143_3972)">
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M18.8594 15.6662C18.6674 15.6662 18.4744 15.5932 18.3284 15.4452C18.0364 15.1512 18.0374 14.6772 18.3304 14.3852L20.7244 12.0002L18.3304 9.6162C18.0374 9.3242 18.0354 8.8502 18.3284 8.5562C18.6204 8.2622 19.0944 8.2622 19.3884 8.5542L22.3164 11.4692C22.4584 11.6092 22.5374 11.8012 22.5374 12.0002C22.5374 12.1992 22.4584 12.3912 22.3164 12.5312L19.3884 15.4472C19.2424 15.5932 19.0504 15.6662 18.8594 15.6662Z"
                                                        fill="#AFB1B6" />
                                                </g>
                                            </svg>
                                            <span class="my-auto" style="font-size:16px;">Share</span>
                                        </button>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
                <div class="m-col-r col-3 rating-view-landing-section-header-rating d-flex"
                    style="position: relative;padding: 0px; ">
                    <div class="mx-auto" style="padding:24px; position:sticky; top:145px;height:350px;width: 100%;">
                        <div class="d-flex mx-auto flex-column" style="margin-bottom:12px;">
                            <div class="d-flex gap-2 mx-auto">
                                <h3 class="text-center" style="font-size:36px; font-weight:700; color: #131313;">
                                    {{ $mcr !== null ? number_format($mcr, 2) : 'N/A' }}</h3>
                            </div>
                            <div class="d-flex gap-1 mx-auto">
                                {{-- Full Stars --}}
                                @for ($i = 0; $i < $fullStars; $i++)
                                    <svg width="24" viewBox="0 0 24 24" fill="{{ $mcrColor }}" stroke="{{ $mcrColor }}"
                                        stroke-width="1.5" xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M9.15316 5.40838C10.4198 3.13613 11.0531 2 12 2C12.9469 2 13.5802 3.13612 14.8468 5.40837L15.1745 5.99623C15.5345 6.64193 15.7144 6.96479 15.9951 7.17781C16.2757 7.39083 16.6251 7.4699 17.3241 7.62805L17.9605 7.77203C20.4201 8.32856 21.65 8.60682 21.9426 9.54773C22.2352 10.4886 21.3968 11.4691 19.7199 13.4299L19.2861 13.9372C18.8096 14.4944 18.5713 14.773 18.4641 15.1177C18.357 15.4624 18.393 15.8341 18.465 16.5776L18.5306 17.2544C18.7841 19.8706 18.9109 21.1787 18.1449 21.7602C17.3788 22.3417 16.2273 21.8115 13.9243 20.7512L13.3285 20.4768C12.6741 20.1755 12.3469 20.0248 12 20.0248C11.6531 20.0248 11.3259 20.1755 10.6715 20.4768L10.0757 20.7512C7.77268 21.8115 6.62118 22.3417 5.85515 21.7602C5.08912 21.1787 5.21588 19.8706 5.4694 17.2544L5.53498 16.5776C5.60703 15.8341 5.64305 15.4624 5.53586 15.1177C5.42868 14.773 5.19043 14.4944 4.71392 13.9372L4.2801 13.4299C2.60325 11.4691 1.76482 10.4886 2.05742 9.54773C2.35002 8.60682 3.57986 8.32856 6.03954 7.77203L6.67589 7.62805C7.37485 7.4699 7.72433 7.39083 8.00494 7.17781C8.28555 6.96479 8.46553 6.64194 8.82547 5.99623L9.15316 5.40838Z" />
                                    </svg>
                                @endfor
                                {{-- Empty Stars --}}
                                @for ($i = 0; $i < $emptyStars; $i++)
                                    <svg width="24" viewBox="0 0 24 24" fill="none" stroke="{{ $mcrColor }}" stroke-width="1.5"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M9.15316 5.40838C10.4198 3.13613 11.0531 2 12 2C12.9469 2 13.5802 3.13612 14.8468 5.40837L15.1745 5.99623C15.5345 6.64193 15.7144 6.96479 15.9951 7.17781C16.2757 7.39083 16.6251 7.4699 17.3241 7.62805L17.9605 7.77203C20.4201 8.32856 21.65 8.60682 21.9426 9.54773C22.2352 10.4886 21.3968 11.4691 19.7199 13.4299L19.2861 13.9372C18.8096 14.4944 18.5713 14.773 18.4641 15.1177C18.357 15.4624 18.393 15.8341 18.465 16.5776L18.5306 17.2544C18.7841 19.8706 18.9109 21.1787 18.1449 21.7602C17.3788 22.3417 16.2273 21.8115 13.9243 20.7512L13.3285 20.4768C12.6741 20.1755 12.3469 20.0248 12 20.0248C11.6531 20.0248 11.3259 20.1755 10.6715 20.4768L10.0757 20.7512C7.77268 21.8115 6.62118 22.3417 5.85515 21.7602C5.08912 21.1787 5.21588 19.8706 5.4694 17.2544L5.53498 16.5776C5.60703 15.8341 5.64305 15.4624 5.53586 15.1177C5.42868 14.773 5.19043 14.4944 4.71392 13.9372L4.2801 13.4299C2.60325 11.4691 1.76482 10.4886 2.05742 9.54773C2.35002 8.60682 3.57986 8.32856 6.03954 7.77203L6.67589 7.62805C7.37485 7.4699 7.72433 7.39083 8.00494 7.17781C8.28555 6.96479 8.46553 6.64194 8.82547 5.99623L9.15316 5.40838Z" />
                                    </svg>
                                @endfor
                            </div>

                            <h2 class="text-center mx-auto"
                                style="max-width:200px; font-size:16px; font-weight:600;margin:6px;">Member <br> Collective
                                Rating</h2>
                            <p style="font-size:12px;margin:auto;color:#878686;">{{ number_format($totalReviews) ?? N / A }}
                                Reviews</p>
                        </div>
                        <style>
                            .rating-row {
                                transition: all 0.2s ease;
                                transform-origin: center;
                                opacity: 1;
                            }

                            .rating-row:hover {
                                transform: scale(1.03);
                                background-color: #f9f9f9;
                                border-radius: 8px;
                            }

                            .rating-row.dimmed {
                                opacity: 0.6;
                                transform: scale(1);
                            }

                            .rating-row.selected {
                                opacity: 1;
                                transform: scale(1.03);
                                background-color: #f5f8ff;
                                border-radius: 8px;
                            }
                        </style>

                        <div style="margin:12px 0;" id="rating-filter-group">
                            @foreach ([5, 4, 3, 2, 1] as $star)
                                @php
                                    $percent = $ratingPercentages[$star];
                                    $count = $ratingCounts[$star];
                                    $color = match ($star) {
                                        5 => '#008f4c',
                                        4 => '#7fcf3f',
                                        3 => '#e6d12a',
                                        2 => '#ef8a00',
                                        1 => '#d34343',
                                        default => '#adb5bd',
                                    };
                                @endphp
                                <button class="rating-row w-100 d-flex gap-2 align-content-center" data-star="{{ $star }}"
                                    style="border:none;background:none;margin-bottom:6px;height:25px;cursor:pointer;">
                                    <div class="d-flex gap-1"
                                        style="border:1px solid #adb5bd;padding:0px 6px;border-radius:6px;min-width:41px;">
                                        <h4 class="m-auto" style="font-size:16px;font-weight:600;color:#131313;">{{ $star }}
                                        </h4>
                                        <svg class="my-auto" width="14" viewBox="0 0 24 24" fill="none">
                                            <path
                                                d="M9.15316 5.40838C10.4198 3.13613 11.0531 2 12 2C12.9469 2 13.5802 3.13612 14.8468 5.40837L15.1745 5.99623C15.5345 6.64193 15.7144 6.96479 15.9951 7.17781C16.2757 7.39083 16.6251 7.4699 17.3241 7.62805L17.9605 7.77203C20.4201 8.32856 21.65 8.60682 21.9426 9.54773C22.2352 10.4886 21.3968 11.4691 19.7199 13.4299L19.2861 13.9372C18.8096 14.4944 18.5713 14.773 18.4641 15.1177C18.357 15.4624 18.393 15.8341 18.465 16.5776L18.5306 17.2544C18.7841 19.8706 18.9109 21.1787 18.1449 21.7602C17.3788 22.3417 16.2273 21.8115 13.9243 20.7512L13.3285 20.4768C12.6741 20.1755 12.3469 20.0248 12 20.0248C11.6531 20.0248 11.3259 20.1755 10.6715 20.4768L10.0757 20.7512C7.77268 21.8115 6.62118 22.3417 5.85515 21.7602C5.08912 21.1787 5.21588 19.8706 5.4694 17.2544L5.53498 16.5776C5.60703 15.8341 5.64305 15.4624 5.53586 15.1177C5.42868 14.773 5.19043 14.4944 4.71392 13.9372L4.2801 13.4299C2.60325 11.4691 1.76482 10.4886 2.05742 9.54773C2.35002 8.60682 3.57986 8.32856 6.03954 7.77203L6.67589 7.62805C7.37485 7.4699 7.72433 7.39083 8.00494 7.17781C8.28555 6.96479 8.46553 6.64194 8.82547 5.99623L9.15316 5.40838Z"
                                                fill="{{ $color }}"></path>
                                        </svg>
                                    </div>

                                    <div class="progress rating-progress w-100 my-auto"
                                        style="background:#eee;height:10px;border-radius:6px;overflow:hidden;">
                                        <div class="progress-bar" role="progressbar"
                                            style="width: {{ $percent }}%; background:{{ $color }};"></div>
                                    </div>

                                    <h5 class="my-auto" style="font-size:14px;font-weight:500;width:55px;color:#878686;">
                                        {{ $count > 0 ? $count : 0 }}
                                    </h5>
                                </button>
                            @endforeach
                        </div>

                        <script>
                            document.addEventListener('DOMContentLoaded', () => {
                                const buttons = document.querySelectorAll('#rating-filter-group .rating-row');
                                const reviews = document.querySelectorAll('.reviews-id');
                                let activeStar = null; // track selected star filter

                                buttons.forEach(btn => {
                                    btn.addEventListener('click', () => {
                                        const star = btn.dataset.star;

                                        // Toggle selection (click again to clear filter)
                                        if (activeStar === star) {
                                            activeStar = null;
                                            buttons.forEach(b => b.classList.remove('selected', 'dimmed'));
                                            reviews.forEach(r => r.style.display = 'block');
                                            return;
                                        }

                                        activeStar = star;

                                        // Apply button states
                                        buttons.forEach(b => b.classList.remove('selected', 'dimmed'));
                                        btn.classList.add('selected');
                                        buttons.forEach(b => {
                                            if (b !== btn) b.classList.add('dimmed');
                                        });

                                        // Filter reviews by star
                                        reviews.forEach(review => {
                                            const rating = parseInt(review.dataset.rating);
                                            if (rating === parseInt(star)) {
                                                review.style.display = 'block';
                                            } else {
                                                review.style.display = 'none';
                                            }
                                        });
                                    });
                                });
                            });
                        </script>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.progress.rating-progress > div').forEach((bar) => {
                const width = bar.style.width;
                bar.style.width = '0';
                setTimeout(() => { bar.style.width = width; }, 200);
            });
        });
    </script>

    <!-- <a classs="reviews-id" style="border: 1px solid #E6E7E7;border-radius: 12px;overflow:hidden;margin-bottom:24px;">
        <div class="d-flex" style="gap:24px;padding: 12px;border-bottom: 1px solid #E6E7E7;">
            <div class="review-user-images d-flex" style="width:100px;height:100px;border-radius: 12px;overflow:hidden;background:#131313;">
                <svg class="m-auto" width="75" height="75" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path fill-rule="evenodd" clip-rule="evenodd" d="M4.6138 8.54479L4.1875 10.25H2C1.58579 10.25 1.25 10.5858 1.25 11C1.25 11.4142 1.58579 11.75 2 11.75H22C22.4142 11.75 22.75 11.4142 22.75 11C22.75 10.5858 22.4142 10.25 22 10.25H19.8125L19.3862 8.54479C18.8405 6.36211 18.5677 5.27077 17.7539 4.63538C16.9401 4 15.8152 4 13.5653 4H10.4347C8.1848 4 7.05988 4 6.24609 4.63538C5.43231 5.27077 5.15947 6.36211 4.6138 8.54479ZM6.5 21C8.12316 21 9.48826 19.8951 9.88417 18.3963L10.9938 17.8415C11.6272 17.5248 12.3728 17.5248 13.0062 17.8415L14.1158 18.3963C14.5117 19.8951 15.8768 21 17.5 21C19.433 21 21 19.433 21 17.5C21 15.567 19.433 14 17.5 14C15.8399 14 14.4498 15.1558 14.0903 16.7065L13.6771 16.4999C12.6213 15.972 11.3787 15.972 10.3229 16.4999L9.90967 16.7065C9.55023 15.1558 8.16009 14 6.5 14C4.567 14 3 15.567 3 17.5C3 19.433 4.567 21 6.5 21Z" fill="#ffffff"></path> </g></svg>
            </div>
            <div class="review-user-details my-auto">
                <h3 style="font-size:24px;font-weight:700;margin-bottom: 3px;">TRU Member</h3>
                <h4 style="font-size:16px;color:#878686;margin-bottom: 6px;">Philippines • 1 review</h4>
                <div class="review-rating d-flex gap-1">
                    <svg width="16" viewBox="0 0 24 24" fill="{{ $mcrColor }}" stroke="{{ $mcrColor }}" stroke-width="1.5" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.15316 5.40838C10.4198 3.13613 11.0531 2 12 2C12.9469 2 13.5802 3.13612 14.8468 5.40837L15.1745 5.99623C15.5345 6.64193 15.7144 6.96479 15.9951 7.17781C16.2757 7.39083 16.6251 7.4699 17.3241 7.62805L17.9605 7.77203C20.4201 8.32856 21.65 8.60682 21.9426 9.54773C22.2352 10.4886 21.3968 11.4691 19.7199 13.4299L19.2861 13.9372C18.8096 14.4944 18.5713 14.773 18.4641 15.1177C18.357 15.4624 18.393 15.8341 18.465 16.5776L18.5306 17.2544C18.7841 19.8706 18.9109 21.1787 18.1449 21.7602C17.3788 22.3417 16.2273 21.8115 13.9243 20.7512L13.3285 20.4768C12.6741 20.1755 12.3469 20.0248 12 20.0248C11.6531 20.0248 11.3259 20.1755 10.6715 20.4768L10.0757 20.7512C7.77268 21.8115 6.62118 22.3417 5.85515 21.7602C5.08912 21.1787 5.21588 19.8706 5.4694 17.2544L5.53498 16.5776C5.60703 15.8341 5.64305 15.4624 5.53586 15.1177C5.42868 14.773 5.19043 14.4944 4.71392 13.9372L4.2801 13.4299C2.60325 11.4691 1.76482 10.4886 2.05742 9.54773C2.35002 8.60682 3.57986 8.32856 6.03954 7.77203L6.67589 7.62805C7.37485 7.4699 7.72433 7.39083 8.00494 7.17781C8.28555 6.96479 8.46553 6.64194 8.82547 5.99623L9.15316 5.40838Z"/>
                    </svg>
                    <svg width="18" viewBox="0 0 24 24" fill="{{ $mcrColor }}" stroke="{{ $mcrColor }}" stroke-width="1.5" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.15316 5.40838C10.4198 3.13613 11.0531 2 12 2C12.9469 2 13.5802 3.13612 14.8468 5.40837L15.1745 5.99623C15.5345 6.64193 15.7144 6.96479 15.9951 7.17781C16.2757 7.39083 16.6251 7.4699 17.3241 7.62805L17.9605 7.77203C20.4201 8.32856 21.65 8.60682 21.9426 9.54773C22.2352 10.4886 21.3968 11.4691 19.7199 13.4299L19.2861 13.9372C18.8096 14.4944 18.5713 14.773 18.4641 15.1177C18.357 15.4624 18.393 15.8341 18.465 16.5776L18.5306 17.2544C18.7841 19.8706 18.9109 21.1787 18.1449 21.7602C17.3788 22.3417 16.2273 21.8115 13.9243 20.7512L13.3285 20.4768C12.6741 20.1755 12.3469 20.0248 12 20.0248C11.6531 20.0248 11.3259 20.1755 10.6715 20.4768L10.0757 20.7512C7.77268 21.8115 6.62118 22.3417 5.85515 21.7602C5.08912 21.1787 5.21588 19.8706 5.4694 17.2544L5.53498 16.5776C5.60703 15.8341 5.64305 15.4624 5.53586 15.1177C5.42868 14.773 5.19043 14.4944 4.71392 13.9372L4.2801 13.4299C2.60325 11.4691 1.76482 10.4886 2.05742 9.54773C2.35002 8.60682 3.57986 8.32856 6.03954 7.77203L6.67589 7.62805C7.37485 7.4699 7.72433 7.39083 8.00494 7.17781C8.28555 6.96479 8.46553 6.64194 8.82547 5.99623L9.15316 5.40838Z"/>
                    </svg>
                    <svg width="18" viewBox="0 0 24 24" fill="{{ $mcrColor }}" stroke="{{ $mcrColor }}" stroke-width="1.5" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.15316 5.40838C10.4198 3.13613 11.0531 2 12 2C12.9469 2 13.5802 3.13612 14.8468 5.40837L15.1745 5.99623C15.5345 6.64193 15.7144 6.96479 15.9951 7.17781C16.2757 7.39083 16.6251 7.4699 17.3241 7.62805L17.9605 7.77203C20.4201 8.32856 21.65 8.60682 21.9426 9.54773C22.2352 10.4886 21.3968 11.4691 19.7199 13.4299L19.2861 13.9372C18.8096 14.4944 18.5713 14.773 18.4641 15.1177C18.357 15.4624 18.393 15.8341 18.465 16.5776L18.5306 17.2544C18.7841 19.8706 18.9109 21.1787 18.1449 21.7602C17.3788 22.3417 16.2273 21.8115 13.9243 20.7512L13.3285 20.4768C12.6741 20.1755 12.3469 20.0248 12 20.0248C11.6531 20.0248 11.3259 20.1755 10.6715 20.4768L10.0757 20.7512C7.77268 21.8115 6.62118 22.3417 5.85515 21.7602C5.08912 21.1787 5.21588 19.8706 5.4694 17.2544L5.53498 16.5776C5.60703 15.8341 5.64305 15.4624 5.53586 15.1177C5.42868 14.773 5.19043 14.4944 4.71392 13.9372L4.2801 13.4299C2.60325 11.4691 1.76482 10.4886 2.05742 9.54773C2.35002 8.60682 3.57986 8.32856 6.03954 7.77203L6.67589 7.62805C7.37485 7.4699 7.72433 7.39083 8.00494 7.17781C8.28555 6.96479 8.46553 6.64194 8.82547 5.99623L9.15316 5.40838Z"/>
                    </svg>
                    <svg width="18" viewBox="0 0 24 24" fill="none" stroke="{{ $mcrColor }}" stroke-width="1.5" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.15316 5.40838C10.4198 3.13613 11.0531 2 12 2C12.9469 2 13.5802 3.13612 14.8468 5.40837L15.1745 5.99623C15.5345 6.64193 15.7144 6.96479 15.9951 7.17781C16.2757 7.39083 16.6251 7.4699 17.3241 7.62805L17.9605 7.77203C20.4201 8.32856 21.65 8.60682 21.9426 9.54773C22.2352 10.4886 21.3968 11.4691 19.7199 13.4299L19.2861 13.9372C18.8096 14.4944 18.5713 14.773 18.4641 15.1177C18.357 15.4624 18.393 15.8341 18.465 16.5776L18.5306 17.2544C18.7841 19.8706 18.9109 21.1787 18.1449 21.7602C17.3788 22.3417 16.2273 21.8115 13.9243 20.7512L13.3285 20.4768C12.6741 20.1755 12.3469 20.0248 12 20.0248C11.6531 20.0248 11.3259 20.1755 10.6715 20.4768L10.0757 20.7512C7.77268 21.8115 6.62118 22.3417 5.85515 21.7602C5.08912 21.1787 5.21588 19.8706 5.4694 17.2544L5.53498 16.5776C5.60703 15.8341 5.64305 15.4624 5.53586 15.1177C5.42868 14.773 5.19043 14.4944 4.71392 13.9372L4.2801 13.4299C2.60325 11.4691 1.76482 10.4886 2.05742 9.54773C2.35002 8.60682 3.57986 8.32856 6.03954 7.77203L6.67589 7.62805C7.37485 7.4699 7.72433 7.39083 8.00494 7.17781C8.28555 6.96479 8.46553 6.64194 8.82547 5.99623L9.15316 5.40838Z"/>
                    </svg>
                    <svg width="18" viewBox="0 0 24 24" fill="none" stroke="{{ $mcrColor }}" stroke-width="1.5" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.15316 5.40838C10.4198 3.13613 11.0531 2 12 2C12.9469 2 13.5802 3.13612 14.8468 5.40837L15.1745 5.99623C15.5345 6.64193 15.7144 6.96479 15.9951 7.17781C16.2757 7.39083 16.6251 7.4699 17.3241 7.62805L17.9605 7.77203C20.4201 8.32856 21.65 8.60682 21.9426 9.54773C22.2352 10.4886 21.3968 11.4691 19.7199 13.4299L19.2861 13.9372C18.8096 14.4944 18.5713 14.773 18.4641 15.1177C18.357 15.4624 18.393 15.8341 18.465 16.5776L18.5306 17.2544C18.7841 19.8706 18.9109 21.1787 18.1449 21.7602C17.3788 22.3417 16.2273 21.8115 13.9243 20.7512L13.3285 20.4768C12.6741 20.1755 12.3469 20.0248 12 20.0248C11.6531 20.0248 11.3259 20.1755 10.6715 20.4768L10.0757 20.7512C7.77268 21.8115 6.62118 22.3417 5.85515 21.7602C5.08912 21.1787 5.21588 19.8706 5.4694 17.2544L5.53498 16.5776C5.60703 15.8341 5.64305 15.4624 5.53586 15.1177C5.42868 14.773 5.19043 14.4944 4.71392 13.9372L4.2801 13.4299C2.60325 11.4691 1.76482 10.4886 2.05742 9.54773C2.35002 8.60682 3.57986 8.32856 6.03954 7.77203L6.67589 7.62805C7.37485 7.4699 7.72433 7.39083 8.00494 7.17781C8.28555 6.96479 8.46553 6.64194 8.82547 5.99623L9.15316 5.40838Z"/>
                    </svg>
                </div>
            </div>
            <div class="review-user-tags"></div>
        </div>

        <div class="d-flex" style="padding: 24px; gap: 24px;">
            <div>
                <h2 style="font-size:18px; font-weight:600; color:#1681C2; margin-bottom:6px;">
                    Excellent Trading Experience with XM
                </h2>
                <h3 style="margin-bottom:12px;font-size:12px;font-weight:500;color:#878686;">4 months ago</h3>
                <p style="font-size:14px;">
                    I’ve been trading with XM for over a year and the platform is incredibly reliable. Execution is fast, spreads are tight, and the customer support is always responsive. I feel confident placing trades here.
                </p>
            </div>
        </div>

        <div class="d-flex" style="padding: 12px; gap: 12px;border-top: 1px solid #E6E7E7;border-left:3px solid #1681C2;background:#F8F9FA;">
            <div class="w-100">
                <div style="padding:12px 16px;   border-radius:8px;">
                    <div class="w-100 d-flex" style="gap:12px;margin-bottom:12px;">
                        <div class="review-user-images d-flex" style="width:75px;height:75px;border-radius: 12px;overflow:hidden;border:2px solid var(--subtle-light, #AFB1B6);">
                            <img src="{{ $company->details['image'] }}" class="w-100 my-auto" alt="{{ $company->company_name }} logo">
                        </div>
                        <div class="review-user-details my-auto">
                            <h2 style="font-size:16px; font-weight:600; color:#1681C2; margin-bottom:6px;">
                                Response from XM Team
                            </h2>
                            <h3 style="margin-bottom:12px;font-size:12px;font-weight:500;color:#878686;">1 week ago</h3>
                        </div>
                    </div>
                    <p style="font-size:14px; color:#333;">
                        Thank you for your kind feedback! We’re glad to hear that you’ve had a great trading experience with XM.
                        Our team is always here to provide reliable support and ensure smooth trading for all clients.
                    </p>
                </div>
            </div>
        </div>
        <div class="d-flex" style="padding: 12px; gap: 24px;border-top: 1px solid #E6E7E7;">
            <div class="d-flex" style="gap:24px;">
                <button class="d-flex gap-2" style="border:none;background:none;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <mask id="mask0_6142_3955" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="2" y="3" width="21" height="20">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M2 3H22.4725V22.501H2V3Z" fill="white"/>
                        </mask>
                        <g mask="url(#mask0_6142_3955)">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M3.82371 12.1231C5.22571 16.4851 10.7647 20.0121 12.2367 20.8851C13.7137 20.0031 19.2927 16.4371 20.6497 12.1271C21.5407 9.34112 20.7137 5.81212 17.4277 4.75312C15.8357 4.24212 13.9787 4.55312 12.6967 5.54512C12.4287 5.75112 12.0567 5.75512 11.7867 5.55112C10.4287 4.53012 8.65471 4.23112 7.03771 4.75312C3.75671 5.81112 2.93271 9.34012 3.82371 12.1231ZM12.2377 22.5011C12.1137 22.5011 11.9907 22.4711 11.8787 22.4101C11.5657 22.2391 4.19271 18.1751 2.39571 12.5811C2.39471 12.5811 2.39471 12.5801 2.39471 12.5801C1.26671 9.05812 2.52271 4.63212 6.57771 3.32512C8.48171 2.70912 10.5567 2.98012 12.2347 4.03912C13.8607 3.01112 16.0207 2.72712 17.8867 3.32512C21.9457 4.63412 23.2057 9.05912 22.0787 12.5801C20.3397 18.1101 12.9127 22.2351 12.5977 22.4081C12.4857 22.4701 12.3617 22.5011 12.2377 22.5011Z" fill="#B6AFAF"/>
                        </g>
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M18.1537 10.6248C17.7667 10.6248 17.4387 10.3278 17.4067 9.93578C17.3407 9.11378 16.7907 8.41978 16.0077 8.16678C15.6127 8.03878 15.3967 7.61578 15.5237 7.22278C15.6527 6.82878 16.0717 6.61478 16.4677 6.73878C17.8307 7.17978 18.7857 8.38678 18.9027 9.81378C18.9357 10.2268 18.6287 10.5888 18.2157 10.6218C18.1947 10.6238 18.1747 10.6248 18.1537 10.6248Z" fill="#B6AFAF"/>
                    </svg>
                    <span class="my-auto" style="font-size:16px;font-size:500;">Helpful</span>
                </button>

                <button class="d-flex gap-2" style="border:none;background:none;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"> <path fill-rule="evenodd" clip-rule="evenodd" d="M11.3192 22H6.43324C3.98924 22 2.00024 20.011 2.00024 17.565V6.436C2.00024 3.99 3.98924 2 6.43324 2H11.3082C13.7542 2 15.7442 3.99 15.7442 6.436V7.368C15.7442 7.782 15.4082 8.118 14.9942 8.118C14.5802 8.118 14.2442 7.782 14.2442 7.368V6.436C14.2442 4.816 12.9272 3.5 11.3082 3.5H6.43324C4.81624 3.5 3.50024 4.816 3.50024 6.436V17.565C3.50024 19.184 4.81624 20.5 6.43324 20.5H11.3192C12.9312 20.5 14.2442 19.188 14.2442 17.576V16.633C14.2442 16.219 14.5802 15.883 14.9942 15.883C15.4082 15.883 15.7442 16.219 15.7442 16.633V17.576C15.7442 20.016 13.7582 22 11.3192 22Z" fill="#AFB1B6"/> <mask id="mask0_6143_3972" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="8" y="11" width="15" height="2"> <path fill-rule="evenodd" clip-rule="evenodd" d="M8.99609 11.25H22.537V12.75H8.99609V11.25Z" fill="white"/> </mask> <g mask="url(#mask0_6143_3972)"> <path fill-rule="evenodd" clip-rule="evenodd" d="M21.7871 12.75H9.74609C9.33209 12.75 8.99609 12.414 8.99609 12C8.99609 11.586 9.33209 11.25 9.74609 11.25H21.7871C22.2011 11.25 22.5371 11.586 22.5371 12C22.5371 12.414 22.2011 12.75 21.7871 12.75Z" fill="#AFB1B6"/> </g> <mask id="mask1_6143_3972" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="18" y="8" width="5" height="8"> <path fill-rule="evenodd" clip-rule="evenodd" d="M18.1096 8.33545H22.537V15.6662H18.1096V8.33545Z" fill="white"/> </mask> <g mask="url(#mask1_6143_3972)"> <path fill-rule="evenodd" clip-rule="evenodd" d="M18.8594 15.6662C18.6674 15.6662 18.4744 15.5932 18.3284 15.4452C18.0364 15.1512 18.0374 14.6772 18.3304 14.3852L20.7244 12.0002L18.3304 9.6162C18.0374 9.3242 18.0354 8.8502 18.3284 8.5562C18.6204 8.2622 19.0944 8.2622 19.3884 8.5542L22.3164 11.4692C22.4584 11.6092 22.5374 11.8012 22.5374 12.0002C22.5374 12.1992 22.4584 12.3912 22.3164 12.5312L19.3884 15.4472C19.2424 15.5932 19.0504 15.6662 18.8594 15.6662Z" fill="#AFB1B6"/> </g> </svg>
                    <span class="my-auto" style="font-size:16px;font-size:500;">Share</span>
                </button>
            </div>
        </div>
        </a> -->

    <!-- <a classs="reviews-id" style="border: 1px solid #E6E7E7;border-radius: 12px;overflow:hidden;">
        <div class="d-flex" style="gap:24px;padding: 12px;border-bottom: 1px solid #E6E7E7;">
            <div class="review-user-images d-flex" style="width:100px;height:100px;border-radius: 12px;overflow:hidden;background:#131313;">
                <svg class="m-auto" width="75" height="75" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path fill-rule="evenodd" clip-rule="evenodd" d="M4.6138 8.54479L4.1875 10.25H2C1.58579 10.25 1.25 10.5858 1.25 11C1.25 11.4142 1.58579 11.75 2 11.75H22C22.4142 11.75 22.75 11.4142 22.75 11C22.75 10.5858 22.4142 10.25 22 10.25H19.8125L19.3862 8.54479C18.8405 6.36211 18.5677 5.27077 17.7539 4.63538C16.9401 4 15.8152 4 13.5653 4H10.4347C8.1848 4 7.05988 4 6.24609 4.63538C5.43231 5.27077 5.15947 6.36211 4.6138 8.54479ZM6.5 21C8.12316 21 9.48826 19.8951 9.88417 18.3963L10.9938 17.8415C11.6272 17.5248 12.3728 17.5248 13.0062 17.8415L14.1158 18.3963C14.5117 19.8951 15.8768 21 17.5 21C19.433 21 21 19.433 21 17.5C21 15.567 19.433 14 17.5 14C15.8399 14 14.4498 15.1558 14.0903 16.7065L13.6771 16.4999C12.6213 15.972 11.3787 15.972 10.3229 16.4999L9.90967 16.7065C9.55023 15.1558 8.16009 14 6.5 14C4.567 14 3 15.567 3 17.5C3 19.433 4.567 21 6.5 21Z" fill="#ffffff"></path> </g></svg>
            </div>
            <div class="review-user-details my-auto">
                <h3 style="font-size:24px;font-weight:700;margin-bottom: 3px;">TRU Member</h3>
                <h4 style="font-size:16px;color:#878686;margin-bottom: 6px;">Philippines • 1 review</h4>
                <div class="review-rating d-flex gap-1">
                    <svg width="16" viewBox="0 0 24 24" fill="{{ $mcrColor }}" stroke="{{ $mcrColor }}" stroke-width="1.5" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.15316 5.40838C10.4198 3.13613 11.0531 2 12 2C12.9469 2 13.5802 3.13612 14.8468 5.40837L15.1745 5.99623C15.5345 6.64193 15.7144 6.96479 15.9951 7.17781C16.2757 7.39083 16.6251 7.4699 17.3241 7.62805L17.9605 7.77203C20.4201 8.32856 21.65 8.60682 21.9426 9.54773C22.2352 10.4886 21.3968 11.4691 19.7199 13.4299L19.2861 13.9372C18.8096 14.4944 18.5713 14.773 18.4641 15.1177C18.357 15.4624 18.393 15.8341 18.465 16.5776L18.5306 17.2544C18.7841 19.8706 18.9109 21.1787 18.1449 21.7602C17.3788 22.3417 16.2273 21.8115 13.9243 20.7512L13.3285 20.4768C12.6741 20.1755 12.3469 20.0248 12 20.0248C11.6531 20.0248 11.3259 20.1755 10.6715 20.4768L10.0757 20.7512C7.77268 21.8115 6.62118 22.3417 5.85515 21.7602C5.08912 21.1787 5.21588 19.8706 5.4694 17.2544L5.53498 16.5776C5.60703 15.8341 5.64305 15.4624 5.53586 15.1177C5.42868 14.773 5.19043 14.4944 4.71392 13.9372L4.2801 13.4299C2.60325 11.4691 1.76482 10.4886 2.05742 9.54773C2.35002 8.60682 3.57986 8.32856 6.03954 7.77203L6.67589 7.62805C7.37485 7.4699 7.72433 7.39083 8.00494 7.17781C8.28555 6.96479 8.46553 6.64194 8.82547 5.99623L9.15316 5.40838Z"/>
                    </svg>
                    <svg width="18" viewBox="0 0 24 24" fill="{{ $mcrColor }}" stroke="{{ $mcrColor }}" stroke-width="1.5" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.15316 5.40838C10.4198 3.13613 11.0531 2 12 2C12.9469 2 13.5802 3.13612 14.8468 5.40837L15.1745 5.99623C15.5345 6.64193 15.7144 6.96479 15.9951 7.17781C16.2757 7.39083 16.6251 7.4699 17.3241 7.62805L17.9605 7.77203C20.4201 8.32856 21.65 8.60682 21.9426 9.54773C22.2352 10.4886 21.3968 11.4691 19.7199 13.4299L19.2861 13.9372C18.8096 14.4944 18.5713 14.773 18.4641 15.1177C18.357 15.4624 18.393 15.8341 18.465 16.5776L18.5306 17.2544C18.7841 19.8706 18.9109 21.1787 18.1449 21.7602C17.3788 22.3417 16.2273 21.8115 13.9243 20.7512L13.3285 20.4768C12.6741 20.1755 12.3469 20.0248 12 20.0248C11.6531 20.0248 11.3259 20.1755 10.6715 20.4768L10.0757 20.7512C7.77268 21.8115 6.62118 22.3417 5.85515 21.7602C5.08912 21.1787 5.21588 19.8706 5.4694 17.2544L5.53498 16.5776C5.60703 15.8341 5.64305 15.4624 5.53586 15.1177C5.42868 14.773 5.19043 14.4944 4.71392 13.9372L4.2801 13.4299C2.60325 11.4691 1.76482 10.4886 2.05742 9.54773C2.35002 8.60682 3.57986 8.32856 6.03954 7.77203L6.67589 7.62805C7.37485 7.4699 7.72433 7.39083 8.00494 7.17781C8.28555 6.96479 8.46553 6.64194 8.82547 5.99623L9.15316 5.40838Z"/>
                    </svg>
                    <svg width="18" viewBox="0 0 24 24" fill="{{ $mcrColor }}" stroke="{{ $mcrColor }}" stroke-width="1.5" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.15316 5.40838C10.4198 3.13613 11.0531 2 12 2C12.9469 2 13.5802 3.13612 14.8468 5.40837L15.1745 5.99623C15.5345 6.64193 15.7144 6.96479 15.9951 7.17781C16.2757 7.39083 16.6251 7.4699 17.3241 7.62805L17.9605 7.77203C20.4201 8.32856 21.65 8.60682 21.9426 9.54773C22.2352 10.4886 21.3968 11.4691 19.7199 13.4299L19.2861 13.9372C18.8096 14.4944 18.5713 14.773 18.4641 15.1177C18.357 15.4624 18.393 15.8341 18.465 16.5776L18.5306 17.2544C18.7841 19.8706 18.9109 21.1787 18.1449 21.7602C17.3788 22.3417 16.2273 21.8115 13.9243 20.7512L13.3285 20.4768C12.6741 20.1755 12.3469 20.0248 12 20.0248C11.6531 20.0248 11.3259 20.1755 10.6715 20.4768L10.0757 20.7512C7.77268 21.8115 6.62118 22.3417 5.85515 21.7602C5.08912 21.1787 5.21588 19.8706 5.4694 17.2544L5.53498 16.5776C5.60703 15.8341 5.64305 15.4624 5.53586 15.1177C5.42868 14.773 5.19043 14.4944 4.71392 13.9372L4.2801 13.4299C2.60325 11.4691 1.76482 10.4886 2.05742 9.54773C2.35002 8.60682 3.57986 8.32856 6.03954 7.77203L6.67589 7.62805C7.37485 7.4699 7.72433 7.39083 8.00494 7.17781C8.28555 6.96479 8.46553 6.64194 8.82547 5.99623L9.15316 5.40838Z"/>
                    </svg>
                    <svg width="18" viewBox="0 0 24 24" fill="none" stroke="{{ $mcrColor }}" stroke-width="1.5" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.15316 5.40838C10.4198 3.13613 11.0531 2 12 2C12.9469 2 13.5802 3.13612 14.8468 5.40837L15.1745 5.99623C15.5345 6.64193 15.7144 6.96479 15.9951 7.17781C16.2757 7.39083 16.6251 7.4699 17.3241 7.62805L17.9605 7.77203C20.4201 8.32856 21.65 8.60682 21.9426 9.54773C22.2352 10.4886 21.3968 11.4691 19.7199 13.4299L19.2861 13.9372C18.8096 14.4944 18.5713 14.773 18.4641 15.1177C18.357 15.4624 18.393 15.8341 18.465 16.5776L18.5306 17.2544C18.7841 19.8706 18.9109 21.1787 18.1449 21.7602C17.3788 22.3417 16.2273 21.8115 13.9243 20.7512L13.3285 20.4768C12.6741 20.1755 12.3469 20.0248 12 20.0248C11.6531 20.0248 11.3259 20.1755 10.6715 20.4768L10.0757 20.7512C7.77268 21.8115 6.62118 22.3417 5.85515 21.7602C5.08912 21.1787 5.21588 19.8706 5.4694 17.2544L5.53498 16.5776C5.60703 15.8341 5.64305 15.4624 5.53586 15.1177C5.42868 14.773 5.19043 14.4944 4.71392 13.9372L4.2801 13.4299C2.60325 11.4691 1.76482 10.4886 2.05742 9.54773C2.35002 8.60682 3.57986 8.32856 6.03954 7.77203L6.67589 7.62805C7.37485 7.4699 7.72433 7.39083 8.00494 7.17781C8.28555 6.96479 8.46553 6.64194 8.82547 5.99623L9.15316 5.40838Z"/>
                    </svg>
                    <svg width="18" viewBox="0 0 24 24" fill="none" stroke="{{ $mcrColor }}" stroke-width="1.5" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.15316 5.40838C10.4198 3.13613 11.0531 2 12 2C12.9469 2 13.5802 3.13612 14.8468 5.40837L15.1745 5.99623C15.5345 6.64193 15.7144 6.96479 15.9951 7.17781C16.2757 7.39083 16.6251 7.4699 17.3241 7.62805L17.9605 7.77203C20.4201 8.32856 21.65 8.60682 21.9426 9.54773C22.2352 10.4886 21.3968 11.4691 19.7199 13.4299L19.2861 13.9372C18.8096 14.4944 18.5713 14.773 18.4641 15.1177C18.357 15.4624 18.393 15.8341 18.465 16.5776L18.5306 17.2544C18.7841 19.8706 18.9109 21.1787 18.1449 21.7602C17.3788 22.3417 16.2273 21.8115 13.9243 20.7512L13.3285 20.4768C12.6741 20.1755 12.3469 20.0248 12 20.0248C11.6531 20.0248 11.3259 20.1755 10.6715 20.4768L10.0757 20.7512C7.77268 21.8115 6.62118 22.3417 5.85515 21.7602C5.08912 21.1787 5.21588 19.8706 5.4694 17.2544L5.53498 16.5776C5.60703 15.8341 5.64305 15.4624 5.53586 15.1177C5.42868 14.773 5.19043 14.4944 4.71392 13.9372L4.2801 13.4299C2.60325 11.4691 1.76482 10.4886 2.05742 9.54773C2.35002 8.60682 3.57986 8.32856 6.03954 7.77203L6.67589 7.62805C7.37485 7.4699 7.72433 7.39083 8.00494 7.17781C8.28555 6.96479 8.46553 6.64194 8.82547 5.99623L9.15316 5.40838Z"/>
                    </svg>
                </div>
            </div>
            <div class="review-user-tags"></div>
        </div>

        <div class="d-flex" style="padding: 24px; gap: 24px;">
            <div>
                <h2 style="font-size:18px; font-weight:600; color:#1681C2; margin-bottom:6px;">
                    Excellent Trading Experience with XM
                </h2>
                <h3 style="margin-bottom:12px;font-size:12px;font-weight:500;color:#878686;">4 months ago</h3>
                <p style="font-size:14px;">
                    I’ve been trading with XM for over a year and the platform is incredibly reliable. Execution is fast, spreads are tight, and the customer support is always responsive. I feel confident placing trades here.
                </p>
            </div>
        </div>
        <div class="d-flex" style="padding: 12px; gap: 12px;border-top: 1px solid #E6E7E7;border-left:3px solid #1681C2;background:#F8F9FA;">
            <div class="w-100">
                <div style="padding:12px 16px;   border-radius:8px;">
                    <div class="w-100 d-flex" style="gap:12px;margin-bottom:12px;">
                        <div class="review-user-images d-flex" style="width:75px;height:75px;border-radius: 12px;overflow:hidden;border:2px solid var(--subtle-light, #AFB1B6);">
                            <img src="{{ $company->details['image'] }}" class="w-100 my-auto" alt="{{ $company->company_name }} logo">
                        </div>
                        <div class="review-user-details my-auto">
                            <h2 style="font-size:16px; font-weight:600; color:#1681C2; margin-bottom:6px;">
                                Response from XM Team
                            </h2>
                            <h3 style="margin-bottom:12px;font-size:12px;font-weight:500;color:#878686;">1 week ago</h3>
                        </div>
                    </div>
                    <p style="font-size:14px; color:#333;">
                        Thank you for your kind feedback! We’re glad to hear that you’ve had a great trading experience with XM.
                        Our team is always here to provide reliable support and ensure smooth trading for all clients.
                    </p>
                </div>
            </div>
        </div>

        <div class="d-flex" style="padding: 24px; gap: 12px;border-top: 1px solid #E6E7E7;">
            <div class="w-100">
                <div class="w-100 d-flex" style="gap:12px;margin-bottom:12px;">
                    <div class="review-user-images d-flex" style="width:75px;height:75px;border-radius: 12px;overflow:hidden;background:#131313;">
                        <svg class="m-auto" width="50" height="50" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path fill-rule="evenodd" clip-rule="evenodd" d="M4.6138 8.54479L4.1875 10.25H2C1.58579 10.25 1.25 10.5858 1.25 11C1.25 11.4142 1.58579 11.75 2 11.75H22C22.4142 11.75 22.75 11.4142 22.75 11C22.75 10.5858 22.4142 10.25 22 10.25H19.8125L19.3862 8.54479C18.8405 6.36211 18.5677 5.27077 17.7539 4.63538C16.9401 4 15.8152 4 13.5653 4H10.4347C8.1848 4 7.05988 4 6.24609 4.63538C5.43231 5.27077 5.15947 6.36211 4.6138 8.54479ZM6.5 21C8.12316 21 9.48826 19.8951 9.88417 18.3963L10.9938 17.8415C11.6272 17.5248 12.3728 17.5248 13.0062 17.8415L14.1158 18.3963C14.5117 19.8951 15.8768 21 17.5 21C19.433 21 21 19.433 21 17.5C21 15.567 19.433 14 17.5 14C15.8399 14 14.4498 15.1558 14.0903 16.7065L13.6771 16.4999C12.6213 15.972 11.3787 15.972 10.3229 16.4999L9.90967 16.7065C9.55023 15.1558 8.16009 14 6.5 14C4.567 14 3 15.567 3 17.5C3 19.433 4.567 21 6.5 21Z" fill="#ffffff"></path> </g></svg>
                    </div>
                    <div class="review-user-details my-auto">
                        <h2 style="font-size:16px; font-weight:600; color:#131313; margin-bottom:6px;">
                            TRU Member
                        </h2>
                        <h3 style="margin-bottom:12px;font-size:12px;font-weight:500;color:#878686;">1 week ago</h3>
                    </div>
                </div>

                <p style="font-size:14px;width:100%;">
                    Thank you so much for your kind words! We’re thrilled to hear that Jada has made your experiences with DuGood so easy and enjoyable. She truly loves helping our members, and we’ll be sure to share your wonderful feedback with her. We appreciate your loyalty and are grateful to be your go-to credit union in Southeast Texas.
                </p>
            </div>
        </div>

        <div class="d-flex" style="padding: 12px; gap: 24px;border-top: 1px solid #E6E7E7;">
            <div class="d-flex" style="gap:24px;">
                <button class="d-flex gap-2" style="border:none;background:none;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <mask id="mask0_6142_3955" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="2" y="3" width="21" height="20">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M2 3H22.4725V22.501H2V3Z" fill="white"/>
                        </mask>
                        <g mask="url(#mask0_6142_3955)">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M3.82371 12.1231C5.22571 16.4851 10.7647 20.0121 12.2367 20.8851C13.7137 20.0031 19.2927 16.4371 20.6497 12.1271C21.5407 9.34112 20.7137 5.81212 17.4277 4.75312C15.8357 4.24212 13.9787 4.55312 12.6967 5.54512C12.4287 5.75112 12.0567 5.75512 11.7867 5.55112C10.4287 4.53012 8.65471 4.23112 7.03771 4.75312C3.75671 5.81112 2.93271 9.34012 3.82371 12.1231ZM12.2377 22.5011C12.1137 22.5011 11.9907 22.4711 11.8787 22.4101C11.5657 22.2391 4.19271 18.1751 2.39571 12.5811C2.39471 12.5811 2.39471 12.5801 2.39471 12.5801C1.26671 9.05812 2.52271 4.63212 6.57771 3.32512C8.48171 2.70912 10.5567 2.98012 12.2347 4.03912C13.8607 3.01112 16.0207 2.72712 17.8867 3.32512C21.9457 4.63412 23.2057 9.05912 22.0787 12.5801C20.3397 18.1101 12.9127 22.2351 12.5977 22.4081C12.4857 22.4701 12.3617 22.5011 12.2377 22.5011Z" fill="#B6AFAF"/>
                        </g>
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M18.1537 10.6248C17.7667 10.6248 17.4387 10.3278 17.4067 9.93578C17.3407 9.11378 16.7907 8.41978 16.0077 8.16678C15.6127 8.03878 15.3967 7.61578 15.5237 7.22278C15.6527 6.82878 16.0717 6.61478 16.4677 6.73878C17.8307 7.17978 18.7857 8.38678 18.9027 9.81378C18.9357 10.2268 18.6287 10.5888 18.2157 10.6218C18.1947 10.6238 18.1747 10.6248 18.1537 10.6248Z" fill="#B6AFAF"/>
                    </svg>
                    <span class="my-auto" style="font-size:16px;font-size:500;">Helpful</span>
                </button>

                <button class="d-flex gap-2" style="border:none;background:none;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"> <path fill-rule="evenodd" clip-rule="evenodd" d="M11.3192 22H6.43324C3.98924 22 2.00024 20.011 2.00024 17.565V6.436C2.00024 3.99 3.98924 2 6.43324 2H11.3082C13.7542 2 15.7442 3.99 15.7442 6.436V7.368C15.7442 7.782 15.4082 8.118 14.9942 8.118C14.5802 8.118 14.2442 7.782 14.2442 7.368V6.436C14.2442 4.816 12.9272 3.5 11.3082 3.5H6.43324C4.81624 3.5 3.50024 4.816 3.50024 6.436V17.565C3.50024 19.184 4.81624 20.5 6.43324 20.5H11.3192C12.9312 20.5 14.2442 19.188 14.2442 17.576V16.633C14.2442 16.219 14.5802 15.883 14.9942 15.883C15.4082 15.883 15.7442 16.219 15.7442 16.633V17.576C15.7442 20.016 13.7582 22 11.3192 22Z" fill="#AFB1B6"/> <mask id="mask0_6143_3972" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="8" y="11" width="15" height="2"> <path fill-rule="evenodd" clip-rule="evenodd" d="M8.99609 11.25H22.537V12.75H8.99609V11.25Z" fill="white"/> </mask> <g mask="url(#mask0_6143_3972)"> <path fill-rule="evenodd" clip-rule="evenodd" d="M21.7871 12.75H9.74609C9.33209 12.75 8.99609 12.414 8.99609 12C8.99609 11.586 9.33209 11.25 9.74609 11.25H21.7871C22.2011 11.25 22.5371 11.586 22.5371 12C22.5371 12.414 22.2011 12.75 21.7871 12.75Z" fill="#AFB1B6"/> </g> <mask id="mask1_6143_3972" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="18" y="8" width="5" height="8"> <path fill-rule="evenodd" clip-rule="evenodd" d="M18.1096 8.33545H22.537V15.6662H18.1096V8.33545Z" fill="white"/> </mask> <g mask="url(#mask1_6143_3972)"> <path fill-rule="evenodd" clip-rule="evenodd" d="M18.8594 15.6662C18.6674 15.6662 18.4744 15.5932 18.3284 15.4452C18.0364 15.1512 18.0374 14.6772 18.3304 14.3852L20.7244 12.0002L18.3304 9.6162C18.0374 9.3242 18.0354 8.8502 18.3284 8.5562C18.6204 8.2622 19.0944 8.2622 19.3884 8.5542L22.3164 11.4692C22.4584 11.6092 22.5374 11.8012 22.5374 12.0002C22.5374 12.1992 22.4584 12.3912 22.3164 12.5312L19.3884 15.4472C19.2424 15.5932 19.0504 15.6662 18.8594 15.6662Z" fill="#AFB1B6"/> </g> </svg>
                    <span class="my-auto" style="font-size:16px;font-size:500;">Share</span>
                </button>
            </div>
        </div>
        </a> -->


    <!-- <div class="no-reviews text-center m-auto" style="padding: 24px;">
        <h4 style="font-weight: 700; font-size: 18px;">No reviews</h4>
        <p style="font-size: 14px; color: #666; margin-bottom: 16px;">
            This company hasn’t received any reviews yet.
        </p>
        <a href="" 
        class="btn btn-warning" 
        style="background-color:#e7aa2d; border:none; font-weight:600;">
            Be the first to review this company
        </a>
        </div> -->


    <!--     <section class="rating-view-fourth-section">
                <div class="rating-view-fourth-section-container row mx-auto">
                    <div class="rating-view-fourth-section-first-div row">
                        <div class="rating-view-fourth-section-first-content d-flex col-12">
                            <div class="my-auto w-100">
                                <h1 class="rating-view-fourth-section-first-content-title text-center">
                                    How was your experience with <br>{company name}?
                                </h1>
                                <div class="rating-view-fourth-section-first-content-description text-center">
                                    Add it to TRU Rating Board and write its first review!    
                                </div>
                                <div class="d-flex">
                                    <a class="mx-auto rating-view-fourth-section-first-content-btn">Write a Review</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section> -->

    <!-- <script>
            function toggleFAQ(){var hiddenElements=document.querySelectorAll('.faq-hidden');var showMoreButton=document.querySelector('.fifth-section-show-more');hiddenElements.forEach(function(element){if(element.style.display==='none'||element.style.display===''){element.style.display='block';showMoreButton.textContent='Show less'}else{element.style.display='none';showMoreButton.textContent='Show more'}})}
        </script> -->
    <!-- 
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

        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script> -->

    <!-- <script>
            var swiper = new Swiper(".mySwiper", {
                slidesPerView: 2,
                spaceBetween: 30,
                navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
                },
            });
        </script> -->


    <!-- <script>
            document.querySelectorAll('.toggle-header').forEach(header => {
                header.addEventListener('click', () => {
                    const content = header.nextElementSibling;
                    const icon = header.querySelector('.toggle-icon');

                    content.classList.toggle('open');
                    icon.textContent = content.classList.contains('open') ? '−' : '+';
                });
            });
        </script> -->

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const containers = document.querySelectorAll('.rating-view-landing-section-header-details');
            containers.forEach(container => {
                const button = container.querySelector('.show-button');
                const overlay = container.querySelector('.show-more-overlay');
                const spanText = container.querySelector('.show-text');
                if (!button || !overlay || !spanText) return;
                const fullHeight = container.scrollHeight;
                if (fullHeight > 350) {
                    container.classList.add('collapsed');
                    overlay.style.display = 'flex';
                    button.addEventListener('click', () => {
                        const isCollapsed = container.classList.contains('collapsed');
                        if (isCollapsed) {
                            container.classList.remove('collapsed');
                            container.classList.add('expanded');
                            button.classList.add('rotate');
                            spanText.textContent = 'Show less';
                        } else {
                            container.classList.remove('expanded');
                            container.classList.add('collapsed');
                            button.classList.remove('rotate');
                            spanText.textContent = 'Show more';
                        }
                    });
                } else {
                    overlay.style.display = 'none';
                }
            });
        });
    </script>

    <script>
        const company = @json($company);
        console.log(company);
    </script>

    <script>
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    const offset = 120; // height of navbar
                    const topPos = target.getBoundingClientRect().top + window.scrollY - offset;
                    window.scrollTo({ top: topPos, behavior: 'smooth' });
                }
            });
        });

    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const fixedBanner = document.querySelector('.fixed-banner');

            window.addEventListener('scroll', function () {
                if (window.scrollY > 200) {
                    fixedBanner.style.display = 'flex';
                } else {
                    fixedBanner.style.display = 'none';
                }
            });
        });
    </script>
@endsection