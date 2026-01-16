@extends('header.subpage')
@section('additional-head-content')
    @include('components.rating-board-view-company.style.style')
    <style>
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .how-reviews-work-section {
            width: 97%;
        }
        @media (max-width: 991.98px) {
            .how-reviews-work-section {
                width: 100%;
            }
        }
        .reviews-filter-pagination-section {
            width: 97%;
        }
        @media (max-width: 991.98px) {
            .reviews-filter-pagination-section {
                width: 100%;
            }
        }
        .reviews-id {
            width: 103%;
        }
        @media (max-width: 991.98px) {
            .reviews-id {
                width: 100%;
            }
        }
        .empty-reviews {
            width: 103%;
        }
        @media (max-width: 991.98px) {
            .empty-reviews {
                width: 100%;
            }
        }
        #rating-filter-group .rating-row.selected {
            opacity: 1;
        }
        #rating-filter-group .rating-row.dimmed {
            opacity: 0.4;
        }
    </style>

    <meta property="og:title" content="{{ ($company->details['name'] ?? $company->company_name) }} | MCR Score {{ number_format($company->mcr_score, 1) }}">
    <meta property="og:description" content="MCR Score: {{ number_format($company->mcr_score, 1) }} — {{ Str::limit(strip_tags($company->details['overview'] ?? ''), 140) }}">

@endsection
@section('content')
    {{-- ✅ Overall COR Score --}}
    @php
        $cor = $company->cor_score ?? 0;
        $mcr = $company->mcr_score ?? 0;

        // Always calculate TRU as 50% COR + 50% MCR
        if (($cor > 0 || $mcr > 0)) {
            $tru = ($cor + $mcr) / 2;
        } else {
            $tru = null; // N/A if both missing
        }

        // Function to get rating color
        $ratingColor = function ($value) {
            if (empty($value) || $value <= 0) return '#ccccccff'; // N/A
            if ($value >= 9) return '#008f4c';
            if ($value >= 7) return '#7fcf3f';
            if ($value >= 5) return '#e6d12a';
            if ($value >= 3) return '#ef8a00';
            if ($value >= 1) return '#d34343';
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
        style="">
        <div class="fixed-banner-div gap-3 my-auto ms-auto">
            <div class="fixed-banner-content d-flex gap-2">
                <div class="rating-view-landing-section-header-details-img-fixed my-auto d-flex">
                    @php
                        $companyImage = (!empty($company->details) && !empty($company->details['image']))
                            ? "https://tradersunited.s3.af-south-1.amazonaws.com/company_images/test/{$company->details['image']}"
                            : env('DEFAULT_RATING_IMG_URL');
                    @endphp

                    <img src="{{ $companyImage }}" class="w-100 my-auto" alt="{{ ($company->details['name'] ?? $company->company_name) }} logo"/>
                </div>
                <div class="my-auto">
                    <div class="d-flex gap-2">
                        <svg width="18" viewBox="0 0 24 24" fill="none">
                            <path d="M9.15316 5.40838C10.4198 3.13613 11.0531 2 12 2C12.9469 2 13.5802 3.13612 14.8468 5.40837L15.1745 5.99623C15.5345 6.64193 15.7144 6.96479 15.9951 7.17781C16.2757 7.39083 16.6251 7.4699 17.3241 7.62805L17.9605 7.77203C20.4201 8.32856 21.65 8.60682 21.9426 9.54773C22.2352 10.4886 21.3968 11.4691 19.7199 13.4299L19.2861 13.9372C18.8096 14.4944 18.5713 14.773 18.4641 15.1177C18.357 15.4624 18.393 15.8341 18.465 16.5776L18.5306 17.2544C18.7841 19.8706 18.9109 21.1787 18.1449 21.7602C17.3788 22.3417 16.2273 21.8115 13.9243 20.7512L13.3285 20.4768C12.6741 20.1755 12.3469 20.0248 12 20.0248C11.6531 20.0248 11.3259 20.1755 10.6715 20.4768L10.0757 20.7512C7.77268 21.8115 6.62118 22.3417 5.85515 21.7602C5.08912 21.1787 5.21588 19.8706 5.4694 17.2544L5.53498 16.5776C5.60703 15.8341 5.64305 15.4624 5.53586 15.1177C5.42868 14.773 5.19043 14.4944 4.71392 13.9372L4.2801 13.4299C2.60325 11.4691 1.76482 10.4886 2.05742 9.54773C2.35002 8.60682 3.57986 8.32856 6.03954 7.77203L6.67589 7.62805C7.37485 7.4699 7.72433 7.39083 8.00494 7.17781C8.28555 6.96479 8.46553 6.64194 8.82547 5.99623L9.15316 5.40838Z" fill="{{ $truColor }}"></path>
                        </svg>
                        <h3 class="text-center" style="font-size: 27px; font-weight:700;">
                            {{ $tru !== null ? number_format($tru, 2) : '0.0' }}
                        </h3>
                    </div>
                    <div>
                        <h4 class="text-center" style="font-size: 12px; font-weight:600;">TRU Rating</h4>
                    </div>
                </div>
            </div>

            <div class="my-auto">
                <a href="/rating-board/companies/review/{{ $company->company_directory}}" target="__blank"
                    class="d-flex gap-2 write-review-btn-2">
                    <svg class="my-auto" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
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
                    <span class="my-auto">Write&nbsp;Review</span>
                </a>
            </div>

            <!-- <div class=" w-100 justify-content-center m-d-n">
                <a href="#overview"  
                    class="d-flex gap-1 " style="text-decoration:none;">
                    <svg class="animate-updown" width="20px" height="20px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M17 15L12 10L7 15" stroke="#111111ff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path> </g></svg>
                  
                    <span class="my-auto" style="font-size: 14px;">Go to&nbsp;Top</span>
                </a>
            </div> -->
        </div>
    </div>

    <section id="overview" class="rating-view-landing-section">
        <div class="rating-view-landing-section-container row mx-auto">
            <div class="rating-view-landing-section-header w-100" style="padding:0;overflow:hidden;">
                <div class="row">
                    <div class="rating-view-landing-section-header-details d-flex col-12 col-lg-9" style="padding:24px;overflow:hideen;position: relative;">
                            <div class="rating-view-landing-section-header-details-content d-flex gap-3 my-auto">
                                <div class="rating-view-landing-section-header-details-img m-auto d-flex">
                                    @php
                                        $companyImage = (!empty($company->details) && !empty($company->details['image']))
                                            ? "https://tradersunited.s3.af-south-1.amazonaws.com/company_images/test/{$company->details['image']}" : env('DEFAULT_RATING_IMG_URL');
                                    @endphp
                                    <img src="{{ $companyImage }}" class="w-100 my-auto" alt="{{ ($company->details['name'] ?? $company->company_name) }} logo"/>
                                </div>
                                <div class="rating-view-landing-section-header-details-information my-auto">
                                    <div class="claimed-wrap d-flex">
                                        <div class="d-flex gap-1 align-content-center"
                                            style="border: 1px solid #E6E7E7; padding: 3px 6px; border-radius: 6px;">
                                            @if(!empty($company->details) && !empty($company->details['claimed']) && $company->details['claimed'] == 1)
                                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <mask id="mask0_claimed" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="4" y="2" width="17" height="21">
                                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M4.00024 2.0004H20.9671V22.356H4.00024V2.0004Z" fill="white"/>
                                                    </mask>
                                                    <g mask="url(#mask0_claimed)">
                                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M12.4837 3.5C11.6357 3.5 6.28566 5.384 5.66866 5.899C5.48666 6.082 5.47966 6.4 5.51866 8.529C5.53666 9.555 5.56166 10.949 5.56166 12.879C5.56166 18.08 11.2837 20.389 12.4827 20.814C13.6807 20.387 19.4057 18.065 19.4057 12.879C19.4057 10.947 19.4307 9.552 19.4497 8.526C19.4877 6.399 19.4807 6.081 19.2877 5.889C18.6827 5.384 13.3317 3.5 12.4837 3.5ZM12.4837 22.356C12.4107 22.356 12.3377 22.346 12.2667 22.324C11.9317 22.223 4.06166 19.761 4.06166 12.879C4.06166 10.962 4.03666 9.575 4.01866 8.557C3.97266 6.014 3.96266 5.484 4.61966 4.828C5.40466 4.041 11.3497 2 12.4837 2C13.6167 2 19.5617 4.041 20.3487 4.828C21.0047 5.484 20.9947 6.014 20.9487 8.554C20.9307 9.572 20.9057 10.959 20.9057 12.879C20.9057 19.761 13.0357 22.223 12.7007 22.324C12.6297 22.346 12.5567 22.356 12.4837 22.356Z" fill="#E7AA2D"/>
                                                    </g>
                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M11.7771 14.5195C11.5781 14.5195 11.3871 14.4405 11.2461 14.2995L9.35413 12.4055C9.06213 12.1125 9.06213 11.6365 9.35513 11.3445C9.64713 11.0515 10.1231 11.0515 10.4161 11.3445L11.7771 12.7075L15.1451 9.3395C15.4381 9.0465 15.9121 9.0465 16.2051 9.3395C16.4981 9.6325 16.4981 10.1075 16.2051 10.4005L12.3071 14.2995C12.1671 14.4405 11.9761 14.5195 11.7771 14.5195Z" fill="#E7AA2D"/>
                                                </svg>
                                                <div class="my-auto" style="font-weight: 600; font-size: 14px;">Claimed</div>
                                            @else
                                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <mask id="mask0_unclaimed" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="4" y="2" width="17" height="21">
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M4.00024 2.00037H20.9671V22.356H4.00024V2.00037Z" fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_unclaimed)">
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M12.4837 3.5C11.6357 3.5 6.28566 5.384 5.66866 5.899C5.48666 6.082 5.47966 6.4 5.51866 8.529C5.53666 9.555 5.56166 10.949 5.56166 12.879C5.56166 18.08 11.2837 20.389 12.4827 20.814C13.6807 20.387 19.4057 18.065 19.4057 12.879C19.4057 10.947 19.4307 9.552 19.4497 8.526C19.4877 6.399 19.4807 6.081 19.2877 5.889C18.6827 5.384 13.3317 3.5 12.4837 3.5ZM12.4837 22.356C12.4107 22.356 12.3377 22.346 12.2667 22.324C11.9317 22.223 4.06166 19.761 4.06166 12.879C4.06166 10.962 4.03666 9.575 4.01866 8.557C3.97266 6.014 3.96266 5.484 4.61966 4.828C5.40466 4.041 11.3497 2 12.4837 2C13.6167 2 19.5617 4.041 20.3487 4.828C21.0047 5.484 20.9947 6.014 20.9487 8.554C20.9307 9.572 20.9057 10.959 20.9057 12.879C20.9057 19.761 13.0357 22.223 12.7007 22.324C12.6297 22.346 12.5567 22.356 12.4837 22.356Z"
                                                            fill="#878686" />
                                                    </g>
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M11.7771 14.5195C11.5781 14.5195 11.3871 14.4405 11.2461 14.2995L9.35413 12.4055C9.06213 12.1125 9.06213 11.6365 9.35513 11.3445C9.64713 11.0515 10.1231 11.0515 10.4161 11.3445L11.7771 12.7075L15.1451 9.3395C15.4381 9.0465 15.9121 9.0465 16.2051 9.3395C16.4981 9.6325 16.4981 10.1075 16.2051 10.4005L12.3071 14.2995C12.1671 14.4405 11.9761 14.5195 11.7771 14.5195Z"
                                                            fill="#878686" />
                                                </svg>
                                                <div class="my-auto" style="font-weight: 600; font-size: 14px;">Unclaimed</div>
                                            @endif
                                        </div>
                                    </div>
                                    <h1 class="rating-view-landing-section-header-details-information-Name">
                                        {{ $company->details['name'] ?? $company->company_name }}</h1>

                                    <div class="d-flex gap-3 d-flx-m">
                                        <a href="/rating-board/companies/review/{{$company->company_directory}}"
                                            target="__blank" class="d-flex gap-2 write-review-btn-2">
                                            <svg class="my-auto" width="20" height="20" viewBox="0 0 24 24" fill="none"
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
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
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
                    <div class="col-12 col-lg-3 rating-view-landing-section-header-rating d-flex" style="position: relative;     padding: 0px !important;">
                        <div class="shimmer-box" style="padding: 20px;background-color:#fafafa;position: sticky;top:75px;max-height: 200px; display:flex; width:100%;     display: flex; flex-direction: column; justify-content: center;" >
                            <div class="d-flex mx-auto flex-column">
                                <div class="d-flex gap-2 mx-auto">
                                    <div class="rainbow-border ">
                                        <div class="d-flex gap-2">
                                         <svg class="jumping-star " width="30" viewBox="0 0 24 24" fill="none">
                                            <path d="M9.15316 5.40838C10.4198 3.13613 11.0531 2 12 2C12.9469 2 13.5802 3.13612 14.8468 5.40837L15.1745 5.99623C15.5345 6.64193 15.7144 6.96479 15.9951 7.17781C16.2757 7.39083 16.6251 7.4699 17.3241 7.62805L17.9605 7.77203C20.4201 8.32856 21.65 8.60682 21.9426 9.54773C22.2352 10.4886 21.3968 11.4691 19.7199 13.4299L19.2861 13.9372C18.8096 14.4944 18.5713 14.773 18.4641 15.1177C18.357 15.4624 18.393 15.8341 18.465 16.5776L18.5306 17.2544C18.7841 19.8706 18.9109 21.1787 18.1449 21.7602C17.3788 22.3417 16.2273 21.8115 13.9243 20.7512L13.3285 20.4768C12.6741 20.1755 12.3469 20.0248 12 20.0248C11.6531 20.0248 11.3259 20.1755 10.6715 20.4768L10.0757 20.7512C7.77268 21.8115 6.62118 22.3417 5.85515 21.7602C5.08912 21.1787 5.21588 19.8706 5.4694 17.2544L5.53498 16.5776C5.60703 15.8341 5.64305 15.4624 5.53586 15.1177C5.42868 14.773 5.19043 14.4944 4.71392 13.9372L4.2801 13.4299C2.60325 11.4691 1.76482 10.4886 2.05742 9.54773C2.35002 8.60682 3.57986 8.32856 6.03954 7.77203L6.67589 7.62805C7.37485 7.4699 7.72433 7.39083 8.00494 7.17781C8.28555 6.96479 8.46553 6.64194 8.82547 5.99623L9.15316 5.40838Z" fill="{{ $truColor }}"></path>
                                        </svg>
                                        <h3 class="text-center tru-shine " style="font-size: 36px; font-weight:800; ">
                                            {{ $tru !== null ? number_format($tru, 2) : '0.0' }}
                                        </h3>
                                        </div>
                                        <h2 class="text-center" style="font-size: 14px; font-weight: 600;">
                                            TRU Rating
                                        </h2>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex mx-auto" style="flex-direction: column;">
                                <div class="bg33" style="">
                                    <div class="mx-auto d-flex rating-view-landing-section-header-rating-content gap-2"
                                        style="">
                                        <span
                                            style="min-width: 67px;font-size:18px;font-weight:700;border-radius:8px;color:{{ $corColor }};padding:3px 10px;text-align: center;">
                                            {{ ($cor ?? 0) != 0 ? number_format($cor, 2) : '0.0' }}
                                        </span>
                                        <a href="#cor_section" class="my-auto ms-auto"
                                            style="width: 110px;text-decoration: none;">
                                            Comprehensive Organization Rating
                                        </a>
                                    </div>
                                    <div class="mx-auto d-flex rating-view-landing-section-header-rating-content gap-2">
                                        <span
                                            style="min-width: 67px;font-size:18px;font-weight:700;border-radius:8px;color:{{ $mcrColor }};padding:3px 10px;text-align: center;">
                                            {{ ($mcr ?? 0) != 0 ? number_format($mcr, 2) : '0.0' }}
                                        </span>
                                        <div type="button" class="my-auto ms-auto" style="width: 110px;cursor:pointer;" data-bs-toggle="modal" data-bs-target="#exampleModalToggle">
                                            Members Collective Ratings ⓘ
                                        </div>
                                    </div>
                            </div>
                        </div>
                    </div>
                </div>
                @php
                    $isPublished = (!empty($company->details) && ($company->details['publish_status'] ?? 0) == 1)
                @endphp
                @if($isPublished)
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
                        {{-- <h3 style="font-size: 24px;font-weight: 700;margin-bottom:12px;">Overview</h3> --}}
                        @if (!empty($company->details) && !empty($company->details['overview']))
                            <div class="px-2" style="margin-bottom:12px;">
                                <h4 style="font-size: 18px;font-weight: 600;color:#1681C2;margin-top: 12px;">
                                    About {{ $company->details['name'] ?? $company->company_name }}
                                </h4>
                                <p class="overview-content" style="font-size:14px;margin-top: 12px;">
                                    {{ $company->details['overview'] }}
                                </p>
                            </div>
                        @endif
                        @if (!empty($company->details) && !empty($company->details['countries']) && count($company->details['countries']) > 0)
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
                        @if (!empty($company->details) && !empty($company->details['regulatory_reputation']) && count($company->details['regulatory_reputation']) > 0)
                            <div class="px-2" style="margin-bottom:12px;">
                                <h4 style="font-size: 18px;font-weight: 600;color:#1681C2;margin-top: 12px;">Regulatory Reputation
                                </h4>
                                <div class="overview-content d-flex gap-2 flex-wrap" style="font-size:14px;margin-top: 12px;">
                                    @foreach ($company->details['regulatory_reputation'] as $regulator)
                                     <a style="text-decoration: none;" href="/rating-board/companies?regulatory_body={{ $regulator['acronym']}}">
                                        <button class="d-flex align-items-center gap-2"
                                            style="padding: 6px 12px; background:none; border-radius:8px;border:1px solid #E6E7E7; font-size: 14px; font-weight:500;">
                                            <span>{{ $regulator['acronym'] }}</span>
                                            @if (!empty($regulator['acronym']))
                                            @endif
                                        </button>
                                    </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                        @if (!empty($company->details) && !empty($company->details['support']) && count($company->details['support']) > 0)
                            @php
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
                        @if (!empty($company->details) && !empty($company->details['registered_address']))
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


    {{-- <div style="padding: 0px 24px;max-width:1000px;margin:auto;background:#FFFFFF;">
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
            </div> --}}

    
    <section id="mcr_section" class="rating-view-mcr-section">
        
        <div class="rating-view-mcr-section-container m-auto">
            @if(empty($company->details) || empty($company->details['claimed']) || $company->details['claimed'] != 1)
                <div class="container" style="border: 1px solid #E6E7E7;border-radius: 12px;--tw-shadow: 0px 0px 1px 0px #201f2352, 0px 4px 4px 0px #201f230a;--tw-shadow-colored: 0px 0px 1px 0px var(--tw-shadow-color), 0px 4px 4px 0px var(--tw-shadow-color);box-shadow: var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow);padding:48px;background:
  linear-gradient(
    135deg,
    rgb(0 0 0 / 0.6) -17.26%,
    rgb(22 129 194 / 0.65) 104.11%
  ),
  linear-gradient(
    0deg,
    #9AD9FF -16.97%,
    #45A0D8 19.73%,
    #1681C2 51.67%
  );;margin-bottom:48px;">
                    <h3 style="color: rgb(255 255 255 / .7);font-size:14px;font-style: normal;font-weight: 500;margin-bottom:6px;">Is this your company?</h3>
                    <p style="color: #fff;font-size:24px;font-style: normal;font-weight: 600;max-width: 500px;')">Claim this profile to manage your company information and respond to reviews.</p>
                    <a href="#" class="d-flex gap-2 claim-company-btn" data-company-id="{{ $company->company_directory }}" data-company-url="{{ $company->company_website ?? '' }}" style="margin-top:12px;text-decoration:none;cursor:pointer;">
                        <span class="my-auto" style="color: #EDB84F;font-size:14px;font-style: normal;font-weight: 600;">
                            Claim This Company
                        </span>
                        <svg class="my-auto" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M14.4301 5.92993L20.5001 11.9999L14.4301 18.0699" stroke="#EDB84F" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M3.5 12H20.33" stroke="#EDB84F" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                </div>
            @endif
            <h3 style="font-size:24px;font-weight:700;margin-bottom:12px;">Member Collective Rating</h3>
            
            <div class="rating-view-mcr-section-header row" style="padding:0;">
                <div class="col-12 col-lg-9 order-2 order-lg-1 d-flex flex-column" style="padding:0;">
                    {{-- Review Filter and Pagination Controls --}}
                    <div id="reviews-filter-container" class="reviews-filter-pagination-section" style="margin-bottom: 24px; display: none;">
                        <div id="reviews-pagination" style="display: none;">
                            <div class="d-flex align-items-center justify-content-between" style="margin-bottom: 12px;">
                                <div class="d-flex flex-wrap align-items-center gap-3">
                                    <label style="font-size: 14px; font-weight: 600; color: #131313; margin: 0;">Filter Reviews:</label>
                                    <select id="review-filter-dropdown" class="review-filter-dropdown" style="padding: 8px 16px; border: 1px solid #E6E7E7; border-radius: 8px; background: #fff; color: #131313; font-size: 14px; font-weight: 500; cursor: pointer; transition: all 0.2s; min-width: 200px;">
                                        <option value="all">All</option>
                                        <option value="verified">Verified</option>
                                        <option value="partially-verified">Partially Verified</option>
                                        <option value="unverified">Unverified</option>
                                        <option value="anonymous">Anonymous</option>
                                        <option value="non-anonymous">Non-anonymous</option>
                                    </select>
                                </div>
                                <div class="d-flex gap-2">
                                    <button type="button" id="reviews-prev-btn" style="padding: 8px 16px; border: 1px solid #E6E7E7; border-radius: 8px; background: #fff; color: #131313; font-size: 14px; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; justify-content: center;" disabled>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M15 18L9 12L15 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </button>
                                    <button type="button" id="reviews-next-btn" style="padding: 8px 16px; border: 1px solid #E6E7E7; border-radius: 8px; background: #fff; color: #131313; font-size: 14px; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; justify-content: center;" disabled>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M9 18L15 12L9 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <div style="font-size: 14px; color: #878686; text-align: right;">
                                Showing <span id="reviews-showing-start">0</span> - <span id="reviews-showing-end">0</span> of <span id="reviews-total">0</span> reviews
                            </div>
                        </div>
                    </div>
                    <div class="rating-view-mcr-section-header-details d-flex flex-column reviews-filter-pagination-section" id="reviews-container">
                        {{-- Loading Spinner --}}
                        <div id="reviews-loading" style="padding: 48px; text-align: center; border: 1px solid #E6E7E7; border-radius: 12px; background: #fafafa;">
                            <div class="spinner-border" role="status" style="width: 3rem; height: 3rem; border-color: #1681C2; border-right-color: transparent;">
                                <span class="visually-hidden">Loading...</span>
                                                </div>
                            <p style="font-size: 16px; color: #878686; margin: 12px 0 0 0;">Loading reviews...</p>
                                            </div>
                        {{-- Reviews will be loaded here via JavaScript --}}
                        <div class="empty-reviews" style="display: none; padding: 48px; text-align: center; border: 1px solid #E6E7E7; border-radius: 12px; background: #fafafa;">
                            <p style="font-size: 16px; color: #878686; margin: 0;">No reviews found for this company.</p>
                                        </div>
                                    </div>

                    {{-- How Reviews Work on TradersUnited Section --}}
                    <div class="how-reviews-work-section" style="margin-top: 24px; border: 1px solid #E6E7E7;border-radius: 12px;--tw-shadow: 0px 0px 1px 0px #201f2352, 0px 4px 4px 0px #201f230a;--tw-shadow-colored: 0px 0px 1px 0px var(--tw-shadow-color), 0px 4px 4px 0px var(--tw-shadow-color);box-shadow: var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow);overflow:hidden;">
                            <div style="padding:24px;background:#fafafa;width:100%;display:flex;justify-content: center;">
                                <h2 style="color: var(--black, #131313);font-size:18px;font-style: normal;font-weight: 600;">How Reviews Work on TradersUnited</h2>
                            </div>
                            
                            <div style="padding: 24px;border-top: 1px solid #E6E7E7;">
                                <div class="gap-3 d-flex" style="margin-bottom: 20px;">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M9.16006 10.87C9.06006 10.86 8.94006 10.86 8.83006 10.87C6.45006 10.79 4.56006 8.84 4.56006 6.44C4.56006 3.99 6.54006 2 9.00006 2C11.4501 2 13.4401 3.99 13.4401 6.44C13.4301 8.84 11.5401 10.79 9.16006 10.87Z" stroke="#292D32" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M16.41 4C18.35 4 19.91 5.57 19.91 7.5C19.91 9.39 18.41 10.93 16.54 11C16.46 10.99 16.37 10.99 16.28 11" stroke="#292D32" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M4.15997 14.56C1.73997 16.18 1.73997 18.82 4.15997 20.43C6.90997 22.27 11.42 22.27 14.17 20.43C16.59 18.81 16.59 16.17 14.17 14.56C11.43 12.73 6.91997 12.73 4.15997 14.56Z" stroke="#292D32" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M18.3401 20C19.0601 19.85 19.7401 19.56 20.3001 19.13C21.8601 17.96 21.8601 16.03 20.3001 14.86C19.7501 14.44 19.0801 14.16 18.3701 14" stroke="#292D32" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                   <p> Anyone can freely share, edit, or remove their reviews on TradersUnited at any time.</p>
                                </div>

                                <div class="gap-3 d-flex" style="margin-bottom: 20px;">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M9 22H15C20 22 22 20 22 15V9C22 4 20 2 15 2H9C4 2 2 4 2 9V15C2 20 4 22 9 22Z" stroke="#292D32" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M7.75 12L10.58 14.83L16.25 9.17004" stroke="#292D32" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                   <p>Verified reviews come from real users invited through authenticated broker requests.</p>
                                </div>
                                <div class="gap-3 d-flex" style="margin-bottom: 20px;">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M17 22H7C3 22 2 21 2 17V15C2 11 3 10 7 10H17C21 10 22 11 22 15V17C22 21 21 22 17 22Z" stroke="#292D32" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M6 10V8C6 4.69 7 2 12 2C16.5 2 18 4 18 7" stroke="#292D32" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M12 18.5C13.3807 18.5 14.5 17.3807 14.5 16C14.5 14.6193 13.3807 13.5 12 13.5C10.6193 13.5 9.5 14.6193 9.5 16C9.5 17.3807 10.6193 18.5 12 18.5Z" stroke="#292D32" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                   <p>We use strong monitoring and detection systems to stop fake or manipulated reviews.</p>
                                </div>
                                <div class="gap-3 d-flex" style="margin-bottom: 20px;">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M21.6601 10.44L20.6801 14.62C19.8401 18.23 18.1801 19.69 15.0601 19.39C14.5601 19.35 14.0201 19.26 13.4401 19.12L11.7601 18.72C7.59006 17.73 6.30006 15.67 7.28006 11.49L8.26006 7.30001C8.46006 6.45001 8.70006 5.71001 9.00006 5.10001C10.1701 2.68001 12.1601 2.03001 15.5001 2.82001L17.1701 3.21001C21.3601 4.19001 22.6401 6.26001 21.6601 10.44Z" stroke="#292D32" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M15.06 19.39C14.44 19.81 13.66 20.16 12.71 20.47L11.13 20.99C7.15998 22.27 5.06997 21.2 3.77997 17.23L2.49997 13.28C1.21997 9.30998 2.27997 7.20998 6.24997 5.92998L7.82997 5.40998C8.23997 5.27998 8.62997 5.16998 8.99997 5.09998C8.69997 5.70998 8.45997 6.44998 8.25997 7.29998L7.27997 11.49C6.29997 15.67 7.58998 17.73 11.76 18.72L13.44 19.12C14.02 19.26 14.56 19.35 15.06 19.39Z" stroke="#292D32" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M12.64 8.53003L17.49 9.76003" stroke="#292D32" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M11.66 12.4L14.56 13.14" stroke="#292D32" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                   <p>TradersUnited always surfaces the newest and most relevant reviews first.</p>
                                </div>
                                <div class="gap-3 d-flex">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M3 22H21" stroke="#292D32" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M5.59998 8.37988H4C3.45 8.37988 3 8.82988 3 9.37988V17.9999C3 18.5499 3.45 18.9999 4 18.9999H5.59998C6.14998 18.9999 6.59998 18.5499 6.59998 17.9999V9.37988C6.59998 8.82988 6.14998 8.37988 5.59998 8.37988Z" stroke="#292D32" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M12.7999 5.18994H11.2C10.65 5.18994 10.2 5.63994 10.2 6.18994V17.9999C10.2 18.5499 10.65 18.9999 11.2 18.9999H12.7999C13.3499 18.9999 13.7999 18.5499 13.7999 17.9999V6.18994C13.7999 5.63994 13.3499 5.18994 12.7999 5.18994Z" stroke="#292D32" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M19.9999 2H18.3999C17.8499 2 17.3999 2.45 17.3999 3V18C17.3999 18.55 17.8499 19 18.3999 19H19.9999C20.5499 19 20.9999 18.55 20.9999 18V3C20.9999 2.45 20.5499 2 19.9999 2Z" stroke="#292D32" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                   <p>We encourage clear, constructive reviews that help traders make better decisions.</p>
                                </div>

                                <div class="gap-3 d-flex" style="margin-top: 12px;">
                                    <a href="/rating-board/companies/review/{{ $company->company_directory}}" target="__blank" class="d-flex gap-2 write-review-btn-2 w-100" style="height:auto;padding:12px;marign:0px;">
                                        <svg class="my-auto" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M20.7508 21.9397H13.4978C13.0838 21.9397 12.7478 21.6037 12.7478 21.1897C12.7478 20.7757 13.0838 20.4397 13.4978 20.4397H20.7508C21.1648 20.4397 21.5008 20.7757 21.5008 21.1897C21.5008 21.6037 21.1648 21.9397 20.7508 21.9397Z" fill="white"></path>
                                            <mask id="mask0_6122_3846" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="2" y="3" width="18" height="19">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M2.00024 3.00016H19.1808V21.9397H2.00024V3.00016Z" fill="white"></path>
                                            </mask>
                                            <g mask="url(#mask0_6122_3846)">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M13.1105 5.0168L3.69552 16.7918C3.52452 17.0058 3.46152 17.2818 3.52452 17.5468L4.20552 20.4318L7.24452 20.3938C7.53352 20.3908 7.80052 20.2618 7.97752 20.0418C11.1945 16.0168 17.3275 8.3428 17.5015 8.1178C17.6655 7.8518 17.7295 7.4758 17.6435 7.1138C17.5555 6.7428 17.3245 6.4278 16.9915 6.2268C16.9205 6.1778 15.2355 4.8698 15.1835 4.8288C14.5495 4.3208 13.6245 4.4088 13.1105 5.0168ZM3.61352 21.9398C3.26652 21.9398 2.96452 21.7018 2.88352 21.3628L2.06452 17.8918C1.89552 17.1728 2.06352 16.4308 2.52452 15.8548L11.9445 4.0728C11.9485 4.0688 11.9515 4.0638 11.9555 4.0598C12.9885 2.8248 14.8565 2.6428 16.1165 3.6538C16.1665 3.6928 17.8395 4.9928 17.8395 4.9928C18.4475 5.3548 18.9225 6.0018 19.1025 6.7678C19.2815 7.5258 19.1515 8.3078 18.7345 8.9688C18.7035 9.0178 18.6765 9.0598 9.14852 20.9798C8.68952 21.5518 8.00152 21.8848 7.26252 21.8938L3.62352 21.9398H3.61352Z" fill="white"></path>
                                            </g>
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M16.2234 11.6848C16.0634 11.6848 15.9034 11.6338 15.7664 11.5298L10.3144 7.34181C9.98642 7.08981 9.92442 6.61981 10.1764 6.28981C10.4294 5.96181 10.8994 5.90081 11.2284 6.15281L16.6814 10.3398C17.0094 10.5918 17.0714 11.0628 16.8184 11.3918C16.6714 11.5838 16.4484 11.6848 16.2234 11.6848Z" fill="white"></path>
                                        </svg>
                                        <span>Write&nbsp;Review</span>
                                    </a>
                            </div>
                        </div>
                    </div>
                </div>

                @php
                    $mcr = $company->mcr_score ?? 0;
                    $stops = [
                        ['offset' => 0,   'color' => '#ff4e4e'],
                        ['offset' => 25,  'color' => '#ffb347'],
                        ['offset' => 50,  'color' => '#ffe53b'],
                        ['offset' => 75,  'color' => '#7fcf3f'],
                        ['offset' => 100, 'color' => '#008f4c'],
                    ];
                    $cutoff = min(($mcr / 10) * 100, 100);
                    $filteredStops = collect($stops)
                        ->filter(fn($s) => $s['offset'] <= $cutoff)
                        ->values()
                        ->all();
                    if (count($filteredStops) > 0 && end($filteredStops)['offset'] < $cutoff) {
                        $prev = end($filteredStops);
                        $next = collect($stops)->first(fn($s) => $s['offset'] > $cutoff);
                        if ($next) {
                            $t = ($cutoff - $prev['offset']) / ($next['offset'] - $prev['offset']);
                            $lerp = fn($a, $b, $t) => round($a + ($b - $a) * $t);
                            [$r1, $g1, $b1] = sscanf($prev['color'], "#%02x%02x%02x");
                            [$r2, $g2, $b2] = sscanf($next['color'], "#%02x%02x%02x");
                            $midColor = sprintf("#%02x%02x%02x",
                                $lerp($r1, $r2, $t),
                                $lerp($g1, $g2, $t),
                                $lerp($b1, $b2, $t)
                            );
                            $filteredStops[] = ['offset' => $cutoff, 'color' => $midColor];
                        }
                    }
                @endphp
                
                <div class="col-12 col-lg-3 order-1 order-lg-2 rating-view-mcr-section-header-rating d-flex"
                    style="position: relative;padding: 0px;">
                    <div class="mx-auto rating-view-mcr-section-header-rating-content">
                        <div class="rating-container text-center mx-auto" style="width: 200px;">
                            <svg viewBox="0 0 200 120" style="width: 100%; height: auto;">
                                <defs>
                                    <linearGradient id="mcrGradient" x1="0%" y1="100%" x2="100%" y2="0%">
                                        @foreach ($filteredStops as $stop)
                                            <stop offset="{{ $stop['offset'] }}%" stop-color="{{ $stop['color'] }}" />
                                        @endforeach
                                    </linearGradient>
                                </defs>
                                <path d="M 10 100 A 90 90 0 0 1 190 100" stroke="#e5e5e5" stroke-width="10" fill="none" stroke-linecap="round"></path>
                                <path
                                    id="mcrArc"
                                    d="M 10 100 A 90 90 0 0 1 190 100"
                                    fill="none"
                                    stroke="url(#mcrGradient)"
                                    stroke-width="10"
                                    stroke-linecap="round"
                                    stroke-dasharray="283"
                                    stroke-dashoffset="283"
                                    style="transition: stroke-dashoffset 1s;"
                                />
                                <text
                                    id="mcrValue"
                                    x="100"
                                    y="75"
                                    text-anchor="middle"
                                    font-size="36"
                                    font-weight="700"
                                    fill="#131313"
                                >
                                    {{ number_format($mcr, 2) }}
                                </text>
                                <text
                                    x="100"
                                    y="100"
                                    text-anchor="middle"
                                    font-size="12"
                                    font-weight="500"
                                    fill="#878686"
                                >
                                    MCR SCORE
                                </text>
                            </svg>
                        </div>
                        <div style="margin:12px 0;width: 100%;" id="rating-filter-group">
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
                    </div>
                </div>
            </div>

                    </div>
                </div>
            </div>
            <div class="fixed-pageup">
                <a href="#overview">
                    <div class="page-up-button animate-updown" >
                        <svg class="animate-updown" width="40px" height="40px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M17 15L12 10L7 15" stroke="#111111ff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path> </g></svg>
                        
                    </div>
                </a>
            </div>
        </div>
    </section>

    {{-- COR Section with loading state - loaded asynchronously --}}
        @if($isPublished)
        <section id="cor_section" class="rating-view-cor-section" style="scroll-margin-top:120px;">
            <div class="rating-view-cor-section-container row mx-auto">
                <h3 class="cor-title">Comprehensive Organization Rating</h3>
                <div class="dis2 rating-view-landing-section-header w-100 row col-12" style="padding:0;">
                    <div class="col-12 col-lg-9 order-2 order-lg-1" style="padding:0;">
                        <div class="rating-view-landing-section-header-details cor-section" id="cor_content_area" style="min-height: 400px; display: flex; align-items: center; justify-content: center;">
                            <div class="text-center" style="padding: 40px;">
                                <div class="spinner-border" role="status" style="width: 3rem; height: 3rem; border-color: #1681C2; border-right-color: transparent;">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <p class="mt-3" style="color: #666;">Loading Comprehensive Organization Rating...</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-3 order-1 order-lg-2 mx-auto rating-view-cor-section-header-rating d-flex">
                        <div class="mx-auto rating-view-cor-section-header-rating-content" id="cor_rating_area" style="min-height: 200px; display: flex; align-items: center; justify-content: center;">
                            <div class="spinner-border" role="status" style="width: 2rem; height: 2rem; border-color: #1681C2; border-right-color: transparent;">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @endif


    
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.progress.rating-progress > div').forEach((bar) => {
                const width = bar.style.width;
                bar.style.width = '0';
                setTimeout(() => { bar.style.width = width; }, 200);
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const score = {{ $cor ?? 0 }};
            const maxScore = 10;
            const percent = Math.min(score / maxScore, 1);
            const arc = document.getElementById("ratingArc");
            if (arc && arc.style) {
                const totalLength = 283; // full semicircle length
                arc.style.strokeDashoffset = totalLength - (totalLength * percent);
            }
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const score = {{ $mcr ?? 0 }};
            const maxScore = 10;
            const percent = Math.min(score / maxScore, 1);
            const arc = document.getElementById("mcrArc");
            if (arc && arc.style) {
                const totalLength = 283; // full semicircle length
                arc.style.strokeDashoffset = totalLength - (totalLength * percent);
            }
        });
    </script>
    <script>
        // Rating filter functionality - integrated with review filtering
        document.addEventListener('DOMContentLoaded', () => {
            const buttons = document.querySelectorAll('#rating-filter-group .rating-row');
            buttons.forEach(btn => {
                btn.addEventListener('click', () => {
                    const star = parseInt(btn.dataset.star);
                    // Toggle: if same rating is clicked, clear the filter
                    if (currentRatingFilter === star) {
                        currentRatingFilter = null;
                    } else {
                        currentRatingFilter = star;
                    }
                    // Apply filters (both category and rating)
                    applyFilter();
                });
            });
        });
    </script>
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
              const fixedTop = document.querySelector('.fixed-pageup');
            function getScrollThreshold() {
                return window.matchMedia("(max-width: 575.98px)").matches ? 500 : 200;
            }
            window.addEventListener('scroll', function () {
                const threshold = getScrollThreshold();
                if (window.scrollY > threshold) {
                    fixedBanner.style.display = 'flex';
                    fixedTop.style.display = 'flex';
                } else {
                    fixedBanner.style.display = 'none';
                      fixedTop.style.display = 'none';
                }
            });
        });
    </script>

    {{-- Like and Share Functionality --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Load COR section asynchronously
            loadCorSection();

            document.querySelectorAll('.like-btn').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    const reviewId = this.getAttribute('data-review-id');
                    toggleLike(reviewId, this);
                });
            });

            document.querySelectorAll('.share-btn').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    const reviewId = this.getAttribute('data-review-id');
                    shareReview(reviewId, this);
                });
            });
        });

        // Define accordion initialization function globally before async load
        window.initializeCorAccordion = function() {
            const accordion = document.getElementById('corAccordion');
            if (!accordion) {
                setTimeout(() => {
                    if (document.getElementById('corAccordion')) {
                        window.initializeCorAccordion();
                    }
                }, 100);
                return;
            }

            if (typeof bootstrap === 'undefined') {
                console.warn('Bootstrap is not loaded. Accordion functionality may not work properly.');
                return;
            }

            const accordionButtons = accordion.querySelectorAll('.accordion-button');
            const ratioItems = document.querySelectorAll('.cor-ratio[data-ratio-name]');
            
            function normalizeText(text) {
                if (!text) return '';
                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = text;
                const decoded = tempDiv.textContent || tempDiv.innerText || '';
                return decoded.toLowerCase()
                    .replace(/&amp;/g, 'and')
                    .replace(/&/g, 'and')
                    .replace(/[^a-z0-9\s]/g, '')
                    .replace(/\s+/g, ' ')
                    .trim();
            }

            let corRatioDiv = document.querySelector('.cor-ratio-div');
            
            if (corRatioDiv) {
                const newDiv = corRatioDiv.cloneNode(true);
                corRatioDiv.parentNode.replaceChild(newDiv, corRatioDiv);
                corRatioDiv = newDiv;
            }
            
            if (corRatioDiv) {
                corRatioDiv.addEventListener('click', function(e) {
                    const ratioItem = e.target.closest('.cor-ratio[data-ratio-name]');
                    
                    if (!ratioItem) {
                        return;
                    }
                    
                    e.preventDefault();
                    e.stopPropagation();
                    
                    const ratioName = ratioItem.getAttribute('data-ratio-name');
                    if (!ratioName) {
                        console.warn('No data-ratio-name attribute found');
                        return;
                    }
                    
                    const accordion = document.getElementById('corAccordion');
                    if (!accordion) {
                        return;
                    }
                    const currentAccordionButtons = accordion.querySelectorAll('.accordion-button');
                    
                    let targetButton = null;
                    currentAccordionButtons.forEach(button => {
                        const sectionTitle = button.getAttribute('data-section-title');
                        if (!sectionTitle) {
                            return;
                        }
                        const normalizedRatio = normalizeText(ratioName);
                        const normalizedTitle = normalizeText(sectionTitle);
                        
                        if (normalizedRatio === normalizedTitle) {
                            targetButton = button;
                        }
                    });

                    if (targetButton) {
                        const targetId = targetButton.getAttribute('data-bs-target');
                        const targetCollapse = document.querySelector(targetId);
                        
                        if (targetCollapse) {
                            const isOpen = targetCollapse.classList.contains('show');
                            
                            // Get all ratio items for immediate highlight update
                            const allRatioItems = document.querySelectorAll('.cor-ratio[data-ratio-name]');
                            
                            if (isOpen) {
                                // Closing - remove highlight immediately
                                allRatioItems.forEach(item => {
                                    item.classList.remove('active');
                                    item.style.removeProperty('background-color');
                                    item.style.removeProperty('border');
                                    item.style.removeProperty('box-shadow');
                                });
                                
                                const bsCollapse = bootstrap.Collapse.getInstance(targetCollapse);
                                if (bsCollapse) {
                                    bsCollapse.hide();
                                }
                            } else {
                                // Opening - highlight immediately
                                allRatioItems.forEach(item => {
                                    item.classList.remove('active');
                                    item.style.removeProperty('background-color');
                                    item.style.removeProperty('border');
                                    item.style.removeProperty('box-shadow');
                                });
                                
                                // Highlight clicked ratio immediately
                                ratioItem.classList.add('active');
                                
                                // Close other sections
                                currentAccordionButtons.forEach(btn => {
                                    const btnTargetId = btn.getAttribute('data-bs-target');
                                    const btnTarget = document.querySelector(btnTargetId);
                                    if (btnTarget && btnTarget !== targetCollapse) {
                                        const bsCollapse = bootstrap.Collapse.getInstance(btnTarget);
                                        if (bsCollapse && btnTarget.classList.contains('show')) {
                                            bsCollapse.hide();
                                        }
                                    }
                                });

                                const bsCollapse = bootstrap.Collapse.getOrCreateInstance(targetCollapse, { toggle: false });
                                bsCollapse.show();
                                
                                // Final sync after animation completes
                                setTimeout(() => {
                                    updateActiveRatio();
                                }, 350);
                                
                                // Scroll to the h2 heading (accordion-header)
                                setTimeout(() => {
                                    const accordionButton = accordion.querySelector(`[data-bs-target="#${targetCollapse.id}"]`);
                                    if (accordionButton) {
                                        // Find the parent h2 (accordion-header)
                                        const accordionHeader = accordionButton.closest('h2.accordion-header');
                                        if (accordionHeader) {
                                            // Get the position and account for sticky header
                                            const headerRect = accordionHeader.getBoundingClientRect();
                                            const scrollOffset = window.pageYOffset + headerRect.top - 120; // 120px for sticky header
                                            window.scrollTo({ top: scrollOffset, behavior: 'smooth' });
                                        } else {
                                            // Fallback to button if h2 not found
                                            const buttonRect = accordionButton.getBoundingClientRect();
                                            const scrollOffset = window.pageYOffset + buttonRect.top - 120;
                                            window.scrollTo({ top: scrollOffset, behavior: 'smooth' });
                                        }
                                    }
                                }, 350);
                            }
                        }
                    }
                });
            }

            // Function to update active state of ratio items
            function updateActiveRatio() {
                // Remove active class from all ratio items
                const allRatioItems = document.querySelectorAll('.cor-ratio[data-ratio-name]');
                allRatioItems.forEach(item => {
                    item.classList.remove('active');
                    // Clear all inline styles
                    item.style.removeProperty('background-color');
                    item.style.removeProperty('border');
                    item.style.removeProperty('box-shadow');
                });

                // Find the open accordion section
                const openCollapse = accordion.querySelector('.accordion-collapse.show');
                if (openCollapse) {
                    const openButton = accordion.querySelector(`[data-bs-target="#${openCollapse.id}"]`);
                    if (openButton) {
                        const sectionTitle = openButton.getAttribute('data-section-title');
                        if (sectionTitle) {
                            // Find matching ratio item
                            allRatioItems.forEach(ratioItem => {
                                const ratioName = ratioItem.getAttribute('data-ratio-name');
                                if (normalizeText(ratioName) === normalizeText(sectionTitle)) {
                                    ratioItem.classList.add('active');
                                }
                            });
                        }
                    }
                }
            }
            
            // Function to clear all highlights
            function clearAllHighlights() {
                const allRatioItems = document.querySelectorAll('.cor-ratio[data-ratio-name]');
                allRatioItems.forEach(item => {
                    item.classList.remove('active');
                    item.style.removeProperty('background-color');
                    item.style.removeProperty('border');
                    item.style.removeProperty('box-shadow');
                });
            }

            // Listen to Bootstrap collapse events to update highlights
            accordion.addEventListener('shown.bs.collapse', function(e) {
                updateActiveRatio();
            });

            accordion.addEventListener('hidden.bs.collapse', function(e) {
                updateActiveRatio();
            });

            // Update highlights immediately when accordion buttons are clicked
            accordionButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const targetId = this.getAttribute('data-bs-target');
                    const targetCollapse = document.querySelector(targetId);
                    const sectionTitle = this.getAttribute('data-section-title');
                    
                    // Update highlight immediately based on which button was clicked
                    const allRatioItems = document.querySelectorAll('.cor-ratio[data-ratio-name]');
                    
                    // Check if this section will be open or closed
                    const willBeOpen = targetCollapse && !targetCollapse.classList.contains('show');
                    
                    if (willBeOpen && sectionTitle) {
                        // Immediately highlight the corresponding ratio item
                        allRatioItems.forEach(item => {
                            item.classList.remove('active');
                            item.style.removeProperty('background-color');
                            item.style.removeProperty('border');
                            item.style.removeProperty('box-shadow');
                            
                            const ratioName = item.getAttribute('data-ratio-name');
                            if (normalizeText(ratioName) === normalizeText(sectionTitle)) {
                                item.classList.add('active');
                            }
                        });
                    } else {
                        // Section is closing, remove all highlights immediately
                        allRatioItems.forEach(item => {
                            item.classList.remove('active');
                            item.style.removeProperty('background-color');
                            item.style.removeProperty('border');
                            item.style.removeProperty('box-shadow');
                        });
                    }
                    
                    if (targetCollapse) {
                        accordionButtons.forEach(btn => {
                            if (btn !== this) {
                                const btnTargetId = btn.getAttribute('data-bs-target');
                                const btnTarget = document.querySelector(btnTargetId);
                                if (btnTarget && btnTarget !== targetCollapse) {
                                    const bsCollapse = bootstrap.Collapse.getInstance(btnTarget);
                                    if (bsCollapse && btnTarget.classList.contains('show')) {
                                        bsCollapse.hide();
                                    }
                                }
                            }
                        });
                    }
                    
                    // Update active state again after collapse animation completes
                    setTimeout(updateActiveRatio, 350);
                    
                    // Scroll to the h2 heading (accordion-header)
                    if (targetCollapse) {
                        setTimeout(() => {
                            // Find the parent h2 (accordion-header)
                            const accordionHeader = this.closest('h2.accordion-header');
                            if (accordionHeader) {
                                // Get the position and account for sticky header
                                const headerRect = accordionHeader.getBoundingClientRect();
                                const scrollOffset = window.pageYOffset + headerRect.top - 120; // 120px for sticky header
                                window.scrollTo({ top: scrollOffset, behavior: 'smooth' });
                            } else {
                                // Fallback to button if h2 not found
                                const buttonRect = this.getBoundingClientRect();
                                const scrollOffset = window.pageYOffset + buttonRect.top - 120;
                                window.scrollTo({ top: scrollOffset, behavior: 'smooth' });
                            }
                        }, 350);
                    }
                });
            });

            // Update active state initially if any section is open
            updateActiveRatio();

            // Remove highlight when clicking outside accordion or ratio items
            document.addEventListener('click', function(e) {
                const clickedAccordion = e.target.closest('#corAccordion');
                const clickedRatio = e.target.closest('.cor-ratio[data-ratio-name]');
                const clickedCorSection = e.target.closest('#cor_section');
                const clickedAccordionButton = e.target.closest('.accordion-button');
                
                // If click is outside the COR section, remove all highlights
                if (!clickedCorSection) {
                    clearAllHighlights();
                    return;
                }
                
                // If clicking on accordion button, update after collapse animation
                if (clickedAccordionButton) {
                    setTimeout(updateActiveRatio, 350);
                    return;
                }
                
                // If click is on ratio item, it will be handled by the ratio click handler
                // Otherwise, if clicking elsewhere in COR section, check if any section is open
                if (!clickedRatio && !clickedAccordion) {
                    setTimeout(updateActiveRatio, 50);
                }
            });
        };

        // Async load COR section
        function loadCorSection() {
            const contentArea = document.getElementById('cor_content_area');
            const ratingArea = document.getElementById('cor_rating_area');
            
            if (!contentArea || !ratingArea) return;

            // Get company directory from URL
            const pathParts = window.location.pathname.split('/');
            const companyDirectory = pathParts[pathParts.length - 1];
            
            if (!companyDirectory) return;

            // Fetch COR section
            fetch(`/api/rating-board/companies/${companyDirectory}/cor-section`)
                .then(response => response.json())
                .then(data => {
                    if (data.available && data.html) {
                        // Create a temporary container to parse the HTML
                        const tempDiv = document.createElement('div');
                        tempDiv.innerHTML = data.html;
                        
                        // Extract content area from loaded HTML
                        const loadedContentArea = tempDiv.querySelector('.rating-view-landing-section-header-details.cor-section');
                        const loadedRatingArea = tempDiv.querySelector('.rating-view-cor-section-header-rating-content');
                        
                        if (loadedContentArea) {
                            // Replace only the inner content, keeping the wrapper structure
                            contentArea.innerHTML = loadedContentArea.innerHTML;
                            // Remove loading styles
                            contentArea.style.minHeight = '';
                            contentArea.style.display = '';
                            contentArea.style.alignItems = '';
                            contentArea.style.justifyContent = '';
                        }
                        
                        if (loadedRatingArea) {
                            // Clone the entire rating area to preserve SVG structure and gradients
                            const clonedRatingArea = loadedRatingArea.cloneNode(true);
                            // Clear and replace
                            ratingArea.innerHTML = '';
                            while (clonedRatingArea.firstChild) {
                                ratingArea.appendChild(clonedRatingArea.firstChild);
                            }
                            
                            // Remove loading styles
                            ratingArea.style.minHeight = '';
                            ratingArea.style.display = '';
                            ratingArea.style.alignItems = '';
                            ratingArea.style.justifyContent = '';
                            
                            // Trigger animation for rating arc after content is loaded
                            setTimeout(() => {
                                const ratingArc = ratingArea.querySelector('[id^="ratingArc-"]');
                                if (ratingArc && ratingArc.style) {
                                    const ratingValue = ratingArea.querySelector('[id^="ratingValue-"]');
                                    if (ratingValue) {
                                        const cor = parseFloat(ratingValue.textContent.trim());
                                        if (!isNaN(cor)) {
                                            // Convert to 0-100 scale
                                            let cutoff = (cor / 10) * 100;

                                            // Round to 2 decimals as a number
                                            cutoff = Math.round(cutoff * 100) / 100;

                                            // Calculate dash offset
                                            const dashOffset = 283 - (283 * cutoff / 100);

                                            ratingArc.style.strokeDashoffset = dashOffset;
                                        }
                                    }
                                }
                            }, 100);
                            
                            // Re-initialize accordion after rating area is loaded (ratio div is now in DOM)
                            setTimeout(() => {
                                if (typeof window.initializeCorAccordion === 'function') {
                                    window.initializeCorAccordion();
                                }
                            }, 150);
                        }
                        
                        // Re-initialize any scripts that need to run after COR section loads
                        initializeCorSection();
                        
                        // Initialize accordion after a short delay to ensure DOM is ready
                        setTimeout(() => {
                            if (typeof window.initializeCorAccordion === 'function') {
                                window.initializeCorAccordion();
                            } else {
                                console.error('initializeCorAccordion function not found!');
                            }
                        }, 500);
                    } else {
                        // COR section not available, show error message
                        contentArea.innerHTML = '<div class="text-center p-4"><p style="color: #999;">Comprehensive Organization Rating is not available</p></div>';
                        ratingArea.innerHTML = '';
                    }
                })
                .catch(error => {
                    console.error('Error loading COR section:', error);
                    contentArea.innerHTML = '<div class="text-center p-4"><p style="color: #999;">Unable to load Comprehensive Organization Rating</p></div>';
                    ratingArea.innerHTML = '';
                });
        }

        function initializeCorSection() {
            // Show more functionality removed - accordion handles content display
            // This function is kept for compatibility but does nothing
        }

        function toggleLike(reviewId, buttonElement) {
            fetch(`/user/reviews/${reviewId}/like`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const likeIcons = buttonElement.querySelectorAll('.like-icon path');
                    const likeCountSpan = buttonElement.querySelector('.like-count-number');
                    const likeText = buttonElement.querySelector('.like-count');
                    
                    // Update like count FIRST, before any other changes
                    if (likeCountSpan) {
                        const newCount = data.like_count || 0;
                        likeCountSpan.textContent = newCount;
                        likeCountSpan.innerText = newCount; // Also update innerText as fallback
                    } else {
                        // Try alternative selector
                        const altCountSpan = buttonElement.querySelector('span.like-count span');
                        if (altCountSpan) {
                            altCountSpan.textContent = data.like_count || 0;
                            altCountSpan.innerText = data.like_count || 0;
                        }
                    }
                    
                    if (data.liked) {
                        // User liked the review
                        likeIcons.forEach(icon => {
                            icon.setAttribute('fill', '#1681C2');
                        });
                        if (likeText) {
                            likeText.style.color = '#1681C2';
                        }
                    } else {
                        // User unliked the review
                        likeIcons.forEach(icon => {
                            icon.setAttribute('fill', '#B6AFAF');
                        });
                        if (likeText) {
                            likeText.style.color = '#131313';
                        }
                    }
                } else {
                    if (data.message && data.message.includes('log in')) {
                        alert('Please log in to like reviews');
                    } else {
                        alert('Failed to like review: ' + (data.message || 'Unknown error'));
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to like review. Please log in first.');
            });
        }

        function shareReview(reviewId, buttonElement) {
            const reviewUrl = window.location.href;
            
            // Check if Web Share API is available
            if (navigator.share) {
                navigator.share({
                    title: 'Review',
                    text: 'Check out this review',
                    url: reviewUrl
                })
                .then(() => {
                    // Share was successful, record it
                    recordShare(reviewId, buttonElement);
                })
                .catch((error) => {
                    // User cancelled or error occurred
                    if (error.name !== 'AbortError') {
                        // Fallback: copy to clipboard
                        copyToClipboard(reviewUrl, reviewId, buttonElement);
                    }
                });
            } else {
                // Fallback: copy to clipboard
                copyToClipboard(reviewUrl, reviewId, buttonElement);
            }
        }

        function copyToClipboard(text, reviewId, buttonElement) {
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(() => {
                    alert('Link copied to clipboard!');
                    recordShare(reviewId, buttonElement);
                }).catch(() => {
                    // Fallback for older browsers
                    const textarea = document.createElement('textarea');
                    textarea.value = text;
                    document.body.appendChild(textarea);
                    textarea.select();
                    try {
                        document.execCommand('copy');
                        alert('Link copied to clipboard!');
                        recordShare(reviewId, buttonElement);
                    } catch (err) {
                        alert('Failed to copy link. Please copy manually: ' + text);
                    }
                    document.body.removeChild(textarea);
                });
            } else {
                // Fallback for older browsers
                const textarea = document.createElement('textarea');
                textarea.value = text;
                document.body.appendChild(textarea);
                textarea.select();
                try {
                    document.execCommand('copy');
                    alert('Link copied to clipboard!');
                    recordShare(reviewId, buttonElement);
                } catch (err) {
                    alert('Failed to copy link. Please copy manually: ' + text);
                }
                document.body.removeChild(textarea);
            }
        }

        function recordShare(reviewId, buttonElement) {
            fetch(`/user/reviews/${reviewId}/share`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                body: JSON.stringify({ share_type: 'link' })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const shareCountSpan = buttonElement.querySelector('.share-count-number');
                    const shareIcon = buttonElement.querySelector('.share-icon');
                    const shareText = buttonElement.querySelector('.share-text');
                    const sharePaths = shareIcon ? shareIcon.querySelectorAll('path') : [];
                    
                    if (shareCountSpan) {
                        shareCountSpan.textContent = data.share_count || 0;
                    }
                    
                    // Highlight share button in blue
                    sharePaths.forEach(path => {
                        path.setAttribute('fill', '#1681C2');
                    });
                    
                    if (shareText) {
                        shareText.style.color = '#1681C2';
                    }
                }
            })
            .catch(error => {
                console.error('Error recording share:', error);
            });
        }

        function showReviewHistory(reviewId, companyDirectory) {
            const modal = document.getElementById('reviewHistoryModal');
            const historyContent = document.getElementById('historyContent');
            
            // Show modal
            modal.style.display = 'flex';
            modal.classList.add('d-flex');
            
            // Show loading spinner
            historyContent.innerHTML = '<div style="text-align: center; padding: 40px;"><div style="display: inline-block; width: 40px; height: 40px; border: 4px solid #f3f3f3; border-top: 4px solid #1681C2; border-radius: 50%; animation: spin 1s linear infinite;"></div><p style="margin-top: 16px; color: #878686; font-size: 14px;">Loading history...</p></div>';
            
            // Fetch history
            fetch(`/rating-board/companies/${companyDirectory}/${reviewId}/history`, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    if (data.history && data.history.length > 0) {
                        let historyHtml = '<div style="display: flex; flex-direction: column; gap: 16px;">';
                        
                        data.history.forEach((entry, index) => {
                            const editDate = new Date(entry.edited_date);
                            const formattedDate = editDate.toLocaleString('en-US', { 
                                year: 'numeric', 
                                month: 'short', 
                                day: 'numeric', 
                                hour: '2-digit', 
                                minute: '2-digit' 
                            });
                            
                            const bodyPreview = entry.review_body ? 
                                (entry.review_body.length > 150 ? entry.review_body.substring(0, 150) + '...' : entry.review_body) : 
                                'No review body';
                            
                            const ratingColor = entry.rating >= 5 ? '#008f4c' : 
                                               entry.rating >= 4 ? '#7fcf3f' : 
                                               entry.rating >= 3 ? '#e6d12a' : 
                                               entry.rating >= 2 ? '#ef8a00' : '#d34343';
                            
                            // Create card
                            historyHtml += '<div style="border: 1px solid #E6E7E7; border-radius: 12px; padding: 20px; background: #fff; box-shadow: 0px 1px 3px rgba(0, 0, 0, 0.1); transition: box-shadow 0.2s;">';
                            
                            // Card Header
                            historyHtml += '<div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid #E6E7E7;">';
                            historyHtml += '<div style="flex: 1;">';
                            historyHtml += '<div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px;">';
                            historyHtml += '<span style="display: inline-flex; align-items: center; gap: 4px; color: ' + ratingColor + '; font-weight: 600; font-size: 16px;">' + (entry.rating || 0) + ' <svg width="16" height="16" viewBox="0 0 24 24" fill="' + ratingColor + '"><path d="M9.15316 5.40838C10.4198 3.13613 11.0531 2 12 2C12.9469 2 13.5802 3.13612 14.8468 5.40837L15.1745 5.99623C15.5345 6.64193 15.7144 6.96479 15.9951 7.17781C16.2757 7.39083 16.6251 7.4699 17.3241 7.62805L17.9605 7.77203C20.4201 8.32856 21.65 8.60682 21.9426 9.54773C22.2352 10.4886 21.3968 11.4691 19.7199 13.4299L19.2861 13.9372C18.8096 14.4944 18.5713 14.773 18.4641 15.1177C18.357 15.4624 18.393 15.8341 18.465 16.5776L18.5306 17.2544C18.7841 19.8706 18.9109 21.1787 18.1449 21.7602C17.3788 22.3417 16.2273 21.8115 13.9243 20.7512L13.3285 20.4768C12.6741 20.1755 12.3469 20.0248 12 20.0248C11.6531 20.0248 11.3259 20.1755 10.6715 20.4768L10.0757 20.7512C7.77268 21.8115 6.62118 22.3417 5.85515 21.7602C5.08912 21.1787 5.21588 19.8706 5.4694 17.2544L5.53498 16.5776C5.60703 15.8341 5.64305 15.4624 5.53586 15.1177C5.42868 14.773 5.19043 14.4944 4.71392 13.9372L4.2801 13.4299C2.60325 11.4691 1.76482 10.4886 2.05742 9.54773C2.35002 8.60682 3.57986 8.32856 6.03954 7.77203L6.67589 7.62805C7.37485 7.4699 7.72433 7.39083 8.00494 7.17781C8.28555 6.96479 8.46553 6.64194 8.82547 5.99623L9.15316 5.40838Z"/></svg></span>';
                            
                            let statusBadges = '';
                            if (entry.is_ongoing) statusBadges += '<span style="padding: 4px 10px; border-radius: 6px; background: #E6F3FF; color: #1681C2; font-size: 11px; font-weight: 600; margin-right: 6px;">Ongoing</span>';
                            if (entry.file_dispute) statusBadges += '<span style="padding: 4px 10px; border-radius: 6px; background: #FFE6E6; color: #D34343; font-size: 11px; font-weight: 600; margin-right: 6px;">Dispute</span>';
                            if (entry.is_anonymous) statusBadges += '<span style="padding: 4px 10px; border-radius: 6px; background: #F3F3F3; color: #414141; font-size: 11px; font-weight: 600;">Anonymous</span>';
                            
                            historyHtml += statusBadges;
                            historyHtml += '</div>';
                            historyHtml += '<h3 style="font-size: 18px; font-weight: 600; color: #1681C2; margin: 0; font-family: \'Schibsted Grotesk\', sans-serif;">' + (entry.review_title || 'No Title') + '</h3>';
                            historyHtml += '</div>';
                            historyHtml += '<div style="text-align: right;">';
                            historyHtml += '<div style="font-size: 12px; color: #878686; font-family: \'Schibsted Grotesk\', sans-serif;">' + formattedDate + '</div>';
                            historyHtml += '</div>';
                            historyHtml += '</div>';
                            
                            // Card Body
                            historyHtml += '<div style="margin-bottom: 12px;">';
                            historyHtml += '<p style="font-size: 14px; color: #131313; line-height: 1.6; margin: 0; font-family: \'Schibsted Grotesk\', sans-serif;">' + bodyPreview + '</p>';
                            historyHtml += '</div>';
                            
                            // Card Footer - Experience Dates
                            if (entry.experience_start || entry.experience_end) {
                                historyHtml += '<div style="display: flex; gap: 16px; padding-top: 12px; border-top: 1px solid #E6E7E7; font-size: 12px; color: #878686; font-family: \'Schibsted Grotesk\', sans-serif;">';
                                if (entry.experience_start) {
                                    const startDate = new Date(entry.experience_start);
                                    historyHtml += '<span><strong>Start:</strong> ' + startDate.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' }) + '</span>';
                                }
                                if (entry.experience_end && !entry.is_ongoing) {
                                    const endDate = new Date(entry.experience_end);
                                    historyHtml += '<span><strong>End:</strong> ' + endDate.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' }) + '</span>';
                                }
                                historyHtml += '</div>';
                            }
                            
                            historyHtml += '</div>'; // Close card
                        });
                        
                        historyHtml += '</div>'; // Close container
                        historyContent.innerHTML = historyHtml;
                    } else {
                        historyContent.innerHTML = '<div style="text-align: center; padding: 40px; color: #878686;"><p>No edit history found for this review.</p></div>';
                    }
                } else {
                    historyContent.innerHTML = '<div style="text-align: center; padding: 40px; color: #D34343;"><p>Failed to load history: ' + (data.message || 'Unknown error') + '</p></div>';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                historyContent.innerHTML = '<div style="text-align: center; padding: 40px; color: #D34343;"><p>Failed to load review history. Please try again.</p><p style="font-size: 12px; margin-top: 8px;">Error: ' + error.message + '</p></div>';
            });
        }

        function closeHistoryModal() {
            const modal = document.getElementById('reviewHistoryModal');
            modal.style.display = 'none';
            modal.classList.remove('d-flex');
        }

        function showReplyHistory(replyId, reviewId, companyDirectory) {
            const modal = document.getElementById('replyHistoryModal');
            const historyContent = document.getElementById('replyHistoryContent');
            
            // Show modal
            modal.style.display = 'flex';
            modal.classList.add('d-flex');
            
            // Show loading spinner
            historyContent.innerHTML = '<div style="text-align: center; padding: 40px;"><div style="display: inline-block; width: 40px; height: 40px; border: 4px solid #f3f3f3; border-top: 4px solid #1681C2; border-radius: 50%; animation: spin 1s linear infinite;"></div><p style="margin-top: 16px; color: #878686; font-size: 14px;">Loading history...</p></div>';
            
            // Fetch history
            fetch(`/rating-board/companies/${companyDirectory}/${reviewId}/reply/${replyId}/history`, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    if (data.history && data.history.length > 0) {
                        let historyHtml = '<div style="display: flex; flex-direction: column; gap: 16px;">';
                        
                        data.history.forEach((entry, index) => {
                            const editDate = new Date(entry.edited_date);
                            const formattedDate = editDate.toLocaleString('en-US', { 
                                year: 'numeric', 
                                month: 'short', 
                                day: 'numeric', 
                                hour: '2-digit', 
                                minute: '2-digit' 
                            });
                            
                            const replyText = entry.reply_text ? 
                                (entry.reply_text.length > 300 ? entry.reply_text.substring(0, 300) + '...' : entry.reply_text) : 
                                'No reply text';
                            
                            // Create card
                            historyHtml += '<div style="border: 1px solid #E6E7E7; border-radius: 12px; padding: 20px; background: #fff; box-shadow: 0px 1px 3px rgba(0, 0, 0, 0.1); transition: box-shadow 0.2s;">';
                            
                            // Card Header
                            historyHtml += '<div style="display: flex; justify-content: flex-end; align-items: flex-start; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid #E6E7E7;">';
                            historyHtml += '<div style="text-align: right;">';
                            historyHtml += '<div style="font-size: 12px; color: #878686; font-family: \'Schibsted Grotesk\', sans-serif;">' + formattedDate + '</div>';
                            historyHtml += '</div>';
                            historyHtml += '</div>';
                            
                            // Card Body
                            historyHtml += '<div style="margin-bottom: 12px;">';
                            historyHtml += '<p style="font-size: 14px; color: #131313; line-height: 1.6; margin: 0; font-family: \'Schibsted Grotesk\', sans-serif;">' + replyText + '</p>';
                            historyHtml += '</div>';
                            
                            historyHtml += '</div>'; // Close card
                        });
                        
                        historyHtml += '</div>'; // Close container
                        historyContent.innerHTML = historyHtml;
                    } else {
                        historyContent.innerHTML = '<div style="text-align: center; padding: 40px; color: #878686;"><p>No edit history found for this reply.</p></div>';
                    }
                } else {
                    historyContent.innerHTML = '<div style="text-align: center; padding: 40px; color: #D34343;"><p>Failed to load history: ' + (data.message || 'Unknown error') + '</p></div>';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                historyContent.innerHTML = '<div style="text-align: center; padding: 40px; color: #D34343;"><p>Failed to load reply history. Please try again.</p><p style="font-size: 12px; margin-top: 8px;">Error: ' + error.message + '</p></div>';
            });
        }

        function closeReplyHistoryModal() {
            const modal = document.getElementById('replyHistoryModal');
            modal.style.display = 'none';
            modal.classList.remove('d-flex');
        }
    </script>

    <!-- Review History Modal -->
    <div id="reviewHistoryModal" style="display: none !important; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); z-index: 9999; align-items: center; justify-content: center;">
        <div style="background: #fff; border-radius: 12px; padding: 24px; max-width: 800px; width: 90%; max-height: 90vh; overflow-y: auto;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                <h2 style="font-size: 24px; font-weight: 700; color: #131313; margin: 0; font-family: 'Schibsted Grotesk', sans-serif;">Review Edit History</h2>
                <button type="button" onclick="closeHistoryModal()" style="background: none; border: none; font-size: 24px; cursor: pointer; color: #878686;">&times;</button>
            </div>
            <div id="historyContent">
                <div style="text-align: center; padding: 40px;">
                    <div style="display: inline-block; width: 40px; height: 40px; border: 4px solid #f3f3f3; border-top: 4px solid #1681C2; border-radius: 50%; animation: spin 1s linear infinite;"></div>
                    <p style="margin-top: 16px; color: #878686; font-size: 14px;">Loading history...</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Reply History Modal -->
    <div id="replyHistoryModal" style="display: none !important; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); z-index: 9999; align-items: center; justify-content: center;">
        <div style="background: #fff; border-radius: 12px; padding: 24px; max-width: 800px; width: 90%; max-height: 90vh; overflow-y: auto;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                <h2 style="font-size: 24px; font-weight: 700; color: #131313; margin: 0; font-family: 'Schibsted Grotesk', sans-serif;">Reply Edit History</h2>
                <button type="button" onclick="closeReplyHistoryModal()" style="background: none; border: none; font-size: 24px; cursor: pointer; color: #878686;">&times;</button>
            </div>
            <div id="replyHistoryContent">
                <div style="text-align: center; padding: 40px;">
                    <div style="display: inline-block; width: 40px; height: 40px; border: 4px solid #f3f3f3; border-top: 4px solid #1681C2; border-radius: 50%; animation: spin 1s linear infinite;"></div>
                    <p style="margin-top: 16px; color: #878686; font-size: 14px;">Loading history...</p>
                </div>
            </div>
        </div>
    </div>

    @include('components.rating-board-modal.views.mcr-content-modal')
    @include('components.rating-board-modal.login-modal')

    <!-- Claim Company Modal -->
    <div id="claimCompanyModal" style="display: none !important; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); z-index: 9999; align-items: center; justify-content: center;">
        <div style="background: #fff; border-radius: 12px; padding: 24px; max-width: 500px; width: 90%;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                <h2 style="font-size: 24px; font-weight: 700; color: #131313; margin: 0; font-family: 'Schibsted Grotesk', sans-serif;">Claim This Company</h2>
                <button type="button" onclick="closeClaimModal()" style="background: none; border: none; font-size: 24px; cursor: pointer; color: #878686;">&times;</button>
            </div>
            
            <!-- Success Message -->
            <div id="claimSuccessMessage" style="display: none; text-align: center; padding: 40px 20px;">
                <div style="margin-bottom: 20px;">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin: 0 auto;">
                        <circle cx="12" cy="12" r="10" fill="#569E4C" opacity="0.1"/>
                        <path d="M9 12L11 14L15 10" stroke="#569E4C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="12" cy="12" r="10" stroke="#569E4C" stroke-width="2"/>
                    </svg>
                </div>
                <h3 style="font-size: 20px; font-weight: 700; color: #131313; margin-bottom: 12px; font-family: 'Schibsted Grotesk', sans-serif;">Claim Request Successfully Submitted</h3>
                <p style="font-size: 14px; color: #878686; margin-bottom: 24px;">Thank you for your request. We will process it and get back to you soon.</p>
                <button type="button" onclick="closeClaimModal()" style="padding: 12px 24px; border: none; border-radius: 8px; background: #1681C2; color: #fff; font-size: 14px; font-weight: 600; cursor: pointer;">Close</button>
            </div>
            
            <!-- Logged In Form -->
            <form id="claimCompanyForm">
                <div style="margin-bottom: 20px;">
                    <label for="user_email" style="display: block; margin-bottom: 8px; font-size: 14px; font-weight: 600; color: #131313;">Email Address <span style="color: #D34343;">*</span></label>
                    <input type="email" id="user_email" name="user_email" required style="width: 100%; padding: 12px; border: 1px solid #E6E7E7; border-radius: 8px; font-size: 14px; color: #131313;" placeholder="Enter your email address">
                    <div id="email_error" style="color: #D34343; font-size: 12px; margin-top: 4px; display: none;"></div>
                </div>
                <div style="display: flex; gap: 12px; justify-content: flex-end;">
                    <button type="button" onclick="closeClaimModal()" style="padding: 12px 24px; border: 1px solid #E6E7E7; border-radius: 8px; background: #fff; color: #131313; font-size: 14px; font-weight: 600; cursor: pointer;">Cancel</button>
                    <button type="submit" id="claimSubmitBtn" style="padding: 12px 24px; border: none; border-radius: 8px; background: #1681C2; color: #fff; font-size: 14px; font-weight: 600; cursor: pointer;">Submit</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Claim Company Modal Functions
        document.addEventListener('DOMContentLoaded', function() {
            const claimButtons = document.querySelectorAll('.claim-company-btn');
            claimButtons.forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    openClaimModal(this);
                });
            });
        });

        function openClaimModal(button) {
            const companyId = button.getAttribute('data-company-id');
            const companyUrl = button.getAttribute('data-company-url');
            
            if (!companyId) {
                console.error('Company ID not found');
                return;
            }
            
            // Check if user is logged in
            const isLoggedIn = {{ auth()->check() ? 'true' : 'false' }};
            
            if (!isLoggedIn) {
                // Show login modal first, with callback to open claim modal after login
                openLoginModal(function() {
                    // This callback will be executed after successful login
                    // The page will reload, so we need to store the claim intent
                    sessionStorage.setItem('pendingClaimCompanyId', companyId);
                    sessionStorage.setItem('pendingClaimCompanyUrl', companyUrl || '');
                });
            } else {
                // User is logged in, open claim modal directly
                const modal = document.getElementById('claimCompanyModal');
                if (!modal) {
                    console.error('Claim modal not found');
                    return;
                }
                
                modal.setAttribute('data-company-id', companyId);
                modal.setAttribute('data-company-url', companyUrl || '');
                modal.style.display = 'flex';
                modal.classList.add('d-flex');
                
                // Show form (user is logged in)
                const formDiv = document.getElementById('claimCompanyForm');
                if (formDiv) {
                    formDiv.style.display = 'block';
                    // Reset form
                    formDiv.reset();
                    const errorDiv = document.getElementById('email_error');
                    if (errorDiv) {
                        errorDiv.style.display = 'none';
                        errorDiv.textContent = '';
                    }
                }
            }
        }
        
        // Check for pending claim request after page load (after login)
        document.addEventListener('DOMContentLoaded', function() {
            const pendingCompanyId = sessionStorage.getItem('pendingClaimCompanyId');
            const pendingCompanyUrl = sessionStorage.getItem('pendingClaimCompanyUrl');
            
            if (pendingCompanyId) {
                // Clear the stored values
                sessionStorage.removeItem('pendingClaimCompanyId');
                sessionStorage.removeItem('pendingClaimCompanyUrl');
                
                // Find the claim button and trigger it
                const claimButton = document.querySelector(`.claim-company-btn[data-company-id="${pendingCompanyId}"]`);
                if (claimButton) {
                    // Small delay to ensure page is fully loaded
                    setTimeout(function() {
                        openClaimModal(claimButton);
                    }, 500);
                }
            }
        });

        function closeClaimModal() {
            const modal = document.getElementById('claimCompanyModal');
            if (!modal) return;
            
            modal.style.display = 'none';
            modal.classList.remove('d-flex');
            
            // Reset form
            const form = document.getElementById('claimCompanyForm');
            if (form) {
                form.reset();
                form.style.display = 'block';
            }
            const errorDiv = document.getElementById('email_error');
            if (errorDiv) {
                errorDiv.style.display = 'none';
                errorDiv.textContent = '';
            }
            
            // Hide success message
            const successMessage = document.getElementById('claimSuccessMessage');
            if (successMessage) successMessage.style.display = 'none';
        }

        // Handle form submission
        const claimForm = document.getElementById('claimCompanyForm');
        if (claimForm) {
            claimForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const modal = document.getElementById('claimCompanyModal');
                if (!modal) return;
                
                const companyId = modal.getAttribute('data-company-id');
                const companyUrl = modal.getAttribute('data-company-url');
                const emailInput = document.getElementById('user_email');
                const errorDiv = document.getElementById('email_error');
                const submitBtn = document.getElementById('claimSubmitBtn');
                
                if (!emailInput || !errorDiv || !submitBtn) return;
                
                const email = emailInput.value.trim();
                
                // Reset error
                errorDiv.style.display = 'none';
                errorDiv.textContent = '';
                
                // Validate email
                if (!email) {
                    errorDiv.textContent = 'Email is required';
                    errorDiv.style.display = 'block';
                    emailInput.focus();
                    return;
                }
                
                // Basic email validation
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(email)) {
                    errorDiv.textContent = 'Please enter a valid email address';
                    errorDiv.style.display = 'block';
                    emailInput.focus();
                    return;
                }
                
                if (!companyId) {
                    errorDiv.textContent = 'Company information is missing';
                    errorDiv.style.display = 'block';
                    return;
                }
                
                // Disable submit button and show spinner
                submitBtn.disabled = true;
                const originalText = submitBtn.textContent;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="width: 1rem; height: 1rem; border-width: 2px;"></span>';
                
                // Submit form
                fetch('/api/rating-board/claim-request', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    body: JSON.stringify({
                        user_email: email,
                        company_id: companyId,
                        company_url: companyUrl || ''
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Hide form and show success message
                        const form = document.getElementById('claimCompanyForm');
                        const successMessage = document.getElementById('claimSuccessMessage');
                        if (form) form.style.display = 'none';
                        if (successMessage) successMessage.style.display = 'block';
                    } else {
                        errorDiv.textContent = data.message || 'Failed to submit claim request';
                        errorDiv.style.display = 'block';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    errorDiv.textContent = 'An error occurred. Please try again.';
                    errorDiv.style.display = 'block';
                })
                .finally(() => {
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalText;
                });
            });
        }

        // Close modal when clicking outside
        const claimModal = document.getElementById('claimCompanyModal');
        if (claimModal) {
            claimModal.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeClaimModal();
                }
            });
        }
    </script>

    {{-- Reviews Filtering and Pagination JavaScript --}}
    <script>
        const PER_PAGE = 3;
        let allReviews = [];
        let filteredReviews = [];
        let currentPage = 1;
        let currentFilter = 'all';
        let currentRatingFilter = null; // null means no rating filter, or a number 1-5
        const companyId = '{{ $company->company_directory }}';

        // Show loading spinner
        function showLoadingSpinner() {
            const container = document.getElementById('reviews-container');
            const loadingSpinner = document.getElementById('reviews-loading');
            const emptyReviews = container?.querySelector('.empty-reviews');
            if (container && loadingSpinner) {
                // Hide empty state if visible
                if (emptyReviews) {
                    emptyReviews.style.display = 'none';
                }
                // Clear any existing reviews
                const existingReviews = container.querySelectorAll('.reviews-id');
                existingReviews.forEach(review => review.remove());
                // Show loading spinner
                loadingSpinner.style.display = 'block';
            }
        }

        // Hide loading spinner
        function hideLoadingSpinner() {
            const loadingSpinner = document.getElementById('reviews-loading');
            if (loadingSpinner) {
                loadingSpinner.style.display = 'none';
            }
        }

        // Fetch reviews on page load
        async function fetchCompanyReviews(companyIdOrUrl) {
            try {
                showLoadingSpinner();
                const response = await fetch(`/api/rating-board/companies/${companyIdOrUrl}/reviews`);
                const data = await response.json();
                
                hideLoadingSpinner();
                
                if (data.success && data.reviews) {
                    allReviews = data.reviews;
                    // Show filter container if there are reviews
                    const filterContainer = document.getElementById('reviews-filter-container');
                    if (filterContainer && allReviews.length > 0) {
                        filterContainer.style.display = 'block';
                    }
                    applyFilter();
                } else {
                    showEmptyState(currentFilter);
                }
            } catch (error) {
                console.error('Error fetching reviews:', error);
                hideLoadingSpinner();
                showEmptyState(currentFilter);
            }
        }

        // Filter reviews based on selected filter
        function applyFilter() {
            filteredReviews = allReviews.filter(review => {
                // Apply category filter (verified, unverified, etc.)
                let passesCategoryFilter = true;
                if (currentFilter === "verified") passesCategoryFilter = review.email_verified === 1;
                else if (currentFilter === "partially-verified") passesCategoryFilter = review.verification_status === "Partially Verified";
                else if (currentFilter === "unverified") passesCategoryFilter = review.email_verified === 0;
                else if (currentFilter === "anonymous") passesCategoryFilter = review.is_anonymouse === 1;
                else if (currentFilter === "non-anonymous") passesCategoryFilter = review.is_anonymouse === 0;
                
                if (!passesCategoryFilter) return false;
                
                // Apply rating filter if set
                if (currentRatingFilter !== null) {
                    const reviewRating = Math.round(review.rating || 0);
                    return reviewRating === currentRatingFilter;
                }
                
                return true;
            });

            currentPage = 1; // Reset to page 1 when filter changes
            renderReviews();
            updatePagination();
            updateRatingFilterUI();
        }
        
        // Update rating filter button UI
        function updateRatingFilterUI() {
            const buttons = document.querySelectorAll('#rating-filter-group .rating-row');
            if (buttons.length === 0) return;
            
            buttons.forEach(btn => {
                const star = parseInt(btn.dataset.star);
                if (currentRatingFilter === star) {
                    btn.classList.add('selected');
                    btn.classList.remove('dimmed');
                    // Dim other buttons
                    buttons.forEach(b => {
                        if (b !== btn) b.classList.add('dimmed');
                    });
                } else {
                    btn.classList.remove('selected');
                    if (currentRatingFilter !== null) {
                        btn.classList.add('dimmed');
                    } else {
                        btn.classList.remove('dimmed');
                    }
                }
            });
        }

        // Render reviews for current page
        function renderReviews() {
            const container = document.getElementById('reviews-container');
            if (!container) return;

            hideLoadingSpinner();

            // Remove existing review elements first (before checking if we have reviews)
            const existingReviews = container.querySelectorAll('.reviews-id');
            existingReviews.forEach(review => review.remove());

            const startIndex = (currentPage - 1) * PER_PAGE;
            const endIndex = startIndex + PER_PAGE;
            const paginatedReviews = filteredReviews.slice(startIndex, endIndex);

            if (paginatedReviews.length === 0) {
                showEmptyState(currentFilter);
                return;
            }

            // Hide empty state if visible
            const emptyDiv = container.querySelector('.empty-reviews');
            if (emptyDiv) {
                emptyDiv.style.display = 'none';
            }

            // Create a temporary div to parse HTML
            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = paginatedReviews.map(review => renderReview(review)).join('');
            
            // Append each review to container
            while (tempDiv.firstChild) {
                container.appendChild(tempDiv.firstChild);
            }
            
            // Re-attach event listeners for like/share buttons
            attachReviewEventListeners();
        }

        // Render a single review
        function renderReview(review) {
            const isAnonymous = review.is_anonymouse === 1;
            const reviewerName = isAnonymous ? 'TRU Member' : (review.user?.full_name || 'Anonymous');
            const avatarPath = review.user?.communiTrade_avatar || 'default-avatar.png';
            const userImage = `https://communitrade.tradersunited.org/${avatarPath}`;
            const country = review.user?.country || '';
            const timeAgo = formatTimeAgo(review.created_date);
            const rating = review.rating || 0;
            const ratingColor = getRatingColor(rating);
            const badgeColor = getBadgeColor(review.verification_status);
            const bgColors = ['#1681C2', '#EF8A00', '#008F4C', '#7FCF3F', '#D34343', '#5C5CE7'];
            const randomBg = bgColors[Math.floor(Math.random() * bgColors.length)];
            const firstLetter = isAnonymous ? 'T' : (review.user?.first_name?.[0]?.toUpperCase() || 'T');

            let avatarHtml = '';
            if (isAnonymous) {
                avatarHtml = `
                    <div class="review-user-images d-flex" style="width:50px; height:50px; border-radius:50px; overflow:hidden; background:${randomBg};">
                        <svg class="m-auto" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M4.6138 8.54479L4.1875 10.25H2C1.58579 10.25 1.25 10.5858 1.25 11C1.25 11.4142 1.58579 11.75 2 11.75H22C22.4142 11.75 22.75 11.4142 22.75 11C22.75 10.5858 22.4142 10.25 22 10.25H19.8125L19.3862 8.54479C18.8405 6.36211 18.5677 5.27077 17.7539 4.63538C16.9401 4 15.8152 4 13.5653 4H10.4347C8.1848 4 7.05988 4 6.24609 4.63538C5.43231 5.27077 5.15947 6.36211 4.6138 8.54479ZM6.5 21C8.12316 21 9.48826 19.8951 9.88417 18.3963L10.9938 17.8415C11.6272 17.5248 12.3728 17.5248 13.0062 17.8415L14.1158 18.3963C14.5117 19.8951 15.8768 21 17.5 21C19.433 21 21 19.433 21 17.5C21 15.567 19.433 14 17.5 14C15.8399 14 14.4498 15.1558 14.0903 16.7065L13.6771 16.4999C12.6213 15.972 11.3787 15.972 10.3229 16.4999L9.90967 16.7065C9.55023 15.1558 8.16009 14 6.5 14C4.567 14 3 15.567 3 17.5C3 19.433 4.567 21 6.5 21Z" fill="#fff" />
                        </svg>
                    </div>
                `;
            } else if (!review.user?.communiTrade_avatar) {
                avatarHtml = `
                    <div class="review-user-images d-flex" style="width:50px; height:50px; border-radius:50px; overflow:hidden; background:${randomBg}; justify-content:center; align-items:center;">
                        <span style="font-size:24px; font-weight:700; color:#fff;">${firstLetter}</span>
                    </div>
                `;
            } else {
                avatarHtml = `
                    <div class="review-user-images d-flex" style="width:50px; height:50px; border-radius:50px; overflow:hidden; background:#131313; border: 1px solid var(--subtle-light, #AFB1B6);">
                        <img class="w-100 m-auto" src="${userImage}" alt="${reviewerName}"/>
                    </div>
                `;
            }

            const repliesHtml = review.replies && review.replies.length > 0 
                ? review.replies.map(reply => `
                    <div class="d-flex" style="padding: 12px; gap: 12px;border-top: 1px solid #E6E7E7;border-left:3px solid #1681C2;background:#F8F9FA;">
                        <div class="w-100">
                            <div style="padding:12px 16px; border-radius:8px;">
                                <div class="w-100 d-flex" style="gap:12px;margin-bottom:12px;">
                                    <div class="review-user-images d-flex" style="width: 50px;height: 50px;border-radius: 7px;overflow: hidden;box-shadow: 0 0px 5px rgba(0, 0, 0, 0.16);">
                                        <img src="{{ (!empty($company->details) && !empty($company->details['image'])) ? "https://tradersunited.s3.af-south-1.amazonaws.com/company_images/test/{$company->details['image']}" : env('DEFAULT_RATING_IMG_URL') }}" alt="{{ ($company->details['name'] ?? $company->company_name) }} logo" class="w-100 my-auto">
                                    </div>
                                    <div class="review-user-details my-auto" style="flex: 1; display: flex; align-items: center; justify-content: space-between;">
                                        <h2 style="font-size:16px; font-weight:600; color:#1681C2; margin-bottom:0;">
                                            {{ $company->details['name'] ?? $company->company_name }}
                                        </h2>
                                        <div class="d-flex align-items-center" style="gap: 12px;">
                                            <h3 style="margin-bottom:0;font-size:12px;font-weight:500;color:#878686;">${formatTimeAgo(reply.created_date)}</h3>
                                        </div>
                                    </div>
                                </div>
                                <p style="font-size:14px; color:#333;">${escapeHtml(reply.reply_text)}</p>
                            </div>
                        </div>
                    </div>
                `).join('')
                : '';

            return `
                <a class="reviews-id" data-rating="${rating}" href="/rating-board/companies/${companyId}/${review.id}" style="border: 1px solid #E6E7E7; border-radius: 12px; overflow:hidden; margin-bottom:12px; display:block; text-decoration:none;">
                    <div class="d-flex" style="gap:12px; padding: 12px; border-bottom: 1px solid #E6E7E7;">
                        ${avatarHtml}
                        <div class="review-user-details my-auto">
                            <h3 style="font-size:18px; font-weight:600; margin-bottom:3px;color:#131313;display:flex; align-items:center; gap:6px;">
                                ${escapeHtml(reviewerName)}
                                <span class="badge" style="font-size:10px;line-height:normal;background:${badgeColor};color:#fff;font-weight:500;">${review.verification_status}</span>
                            </h3>
                            <div style="font-size:14px; color:#878686; margin-bottom:3px; display:flex; align-items:center; gap:6px;">
                                ${country ? `<span>${country}</span><span>·</span>` : ''}
                                <span style="display:flex; align-items:center; gap:3px;">
                                    ${rating.toFixed(1)}
                                    <svg width="14" viewBox="0 0 24 24" fill="${ratingColor}" stroke="${ratingColor}" stroke-width="1.5" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M9.15316 5.40838C10.4198 3.13613 11.0531 2 12 2C12.9469 2 13.5802 3.13612 14.8468 5.40837L15.1745 5.99623C15.5345 6.64193 15.7144 6.96479 15.9951 7.17781C16.2757 7.39083 16.6251 7.4699 17.3241 7.62805L17.9605 7.77203C20.4201 8.32856 21.65 8.60682 21.9426 9.54773C22.2352 10.4886 21.3968 11.4691 19.7199 13.4299L19.2861 13.9372C18.8096 14.4944 18.5713 14.773 18.4641 15.1177C18.357 15.4624 18.393 15.8341 18.465 16.5776L18.5306 17.2544C18.7841 19.8706 18.9109 21.1787 18.1449 21.7602C17.3788 22.3417 16.2273 21.8115 13.9243 20.7512L13.3285 20.4768C12.6741 20.1755 12.3469 20.0248 12 20.0248C11.6531 20.0248 11.3259 20.1755 10.6715 20.4768L10.0757 20.7512C7.77268 21.8115 6.62118 22.3417 5.85515 21.7602C5.08912 21.1787 5.21588 19.8706 5.4694 17.2544L5.53498 16.5776C5.60703 15.8341 5.64305 15.4624 5.53586 15.1177C5.42868 14.773 5.19043 14.4944 4.71392 13.9372L4.2801 13.4299C2.60325 11.4691 1.76482 10.4886 2.05742 9.54773C2.35002 8.60682 3.57986 8.32856 6.03954 7.77203L6.67589 7.62805C7.37485 7.4699 7.72433 7.39083 8.00494 7.17781C8.28555 6.96479 8.46553 6.64194 8.82547 5.99623L9.15316 5.40838Z" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center ms-auto" style="gap: 12px;">
                            <div class="review-time-ago" style="font-size:14px; color:#878686;">${timeAgo}</div>
                        </div>
                    </div>
                    <div class="d-flex" style="padding: 12px; gap: 24px;">
                        <div>
                            <h2 style="font-size:16px; font-weight:500; color:#1681C2; margin-bottom:6px;">${escapeHtml(review.review_title)}</h2>
                            <p style="font-size:14px;">${escapeHtml(review.review_body)}</p>
                        </div>
                    </div>
                    <div class="d-flex" style="padding: 12px; gap: 24px; border-top: 1px solid #E6E7E7;">
                        <div class="d-flex" style="gap:24px;">
                            <button type="button" class="d-flex gap-2 like-btn" data-review-id="${review.id}" style="border:none;background:none;cursor:pointer;padding:4px 8px;border-radius:4px;transition:background 0.2s;" onmouseover="this.style.background='rgba(0,0,0,0.05)'" onmouseout="this.style.background='none'">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M3.82371 12.1231C5.22571 16.4851 10.7647 20.0121 12.2367 20.8851C13.7137 20.0031 19.2927 16.4371 20.6497 12.1271C21.5407 9.34112 20.7137 5.81212 17.4277 4.75312C15.8357 4.24212 13.9787 4.55312 12.6967 5.54512C12.4287 5.75112 12.0567 5.75512 11.7867 5.55112C10.4287 4.53012 8.65471 4.23112 7.03771 4.75312C3.75671 5.81112 2.93271 9.34012 3.82371 12.1231ZM12.2377 22.5011C12.1137 22.5011 11.9907 22.4711 11.8787 22.4101C11.5657 22.2391 4.19271 18.1751 2.39571 12.5811C2.39471 12.5811 2.39471 12.5801 2.39471 12.5801C1.26671 9.05812 2.52271 4.63212 6.57771 3.32512C8.48171 2.70912 10.5567 2.98012 12.2347 4.03912C13.8607 3.01112 16.0207 2.72712 17.8867 3.32512C21.9457 4.63412 23.2057 9.05912 22.0787 12.5801C20.3397 18.1101 12.9127 22.2351 12.5977 22.4081C12.4857 22.4701 12.3617 22.5011 12.2377 22.5011Z" fill="${review.user_liked ? '#1681C2' : '#B6AFAF'}" />
                                </svg>
                                <span class="my-auto like-count" style="font-size:16px;color:${review.user_liked ? '#1681C2' : '#131313'};">
                                    Helpful (<span class="like-count-number">${review.like_count || 0}</span>)
                                </span>
                            </button>
                            <button type="button" class="d-flex gap-2 share-btn" data-review-id="${review.id}" style="border:none;background:none;cursor:pointer;padding:4px 8px;border-radius:4px;transition:background 0.2s;" onmouseover="this.style.background='rgba(0,0,0,0.05)'" onmouseout="this.style.background='none'">
                                <svg class="my-auto" width="22" height="22" viewBox="-1 0 26 26" fill="#AFB1B6">
                                    <path d="M331,750 C329.343,750 328,748.657 328,747 C328,745.343 329.343,744 331,744 C332.657,744 334,745.343 334,747 C334,748.657 332.657,750 331,750 L331,750 Z M317,742 C315.343,742 314,740.657 314,739 C314,737.344 315.343,736 317,736 C318.657,736 320,737.344 320,739 C320,740.657 318.657,742 317,742 L317,742 Z M331,728 C332.657,728 334,729.343 334,731 C334,732.657 332.657,734 331,734 C329.343,734 328,732.657 328,731 C328,729.343 329.343,728 331,728 L331,728 Z M331,742 C329.23,742 327.685,742.925 326.796,744.312 L321.441,741.252 C321.787,740.572 322,739.814 322,739 C322,738.497 321.903,738.021 321.765,737.563 L327.336,734.38 C328.249,735.37 329.547,736 331,736 C333.762,736 336,733.762 336,731 C336,728.238 333.762,726 331,726 C328.238,726 326,728.238 326,731 C326,731.503 326.097,731.979 326.235,732.438 L320.664,735.62 C319.751,734.631 318.453,734 317,734 C314.238,734 312,736.238 312,739 C312,741.762 314.238,744 317,744 C318.14,744 319.179,743.604 320.02,742.962 L320,743 L326.055,746.46 C326.035,746.64 326,746.814 326,747 C326,749.762 328.238,752 331,752 C333.762,752 336,749.762 336,747 C336,744.238 333.762,742 331,742 L331,742 Z" />
                                </svg>
                                <span class="my-auto share-text" style="font-size:16px;color:#131313;">Share</span>
                            </button>
                        </div>
                    </div>
                    ${repliesHtml}
                </a>
            `;
        }

        // Helper functions
        function formatTimeAgo(dateString) {
            const date = new Date(dateString);
            const now = new Date();
            const diffInSeconds = Math.floor((now - date) / 1000);
            
            if (diffInSeconds < 60) return 'just now';
            if (diffInSeconds < 3600) return `${Math.floor(diffInSeconds / 60)} minutes ago`;
            if (diffInSeconds < 86400) return `${Math.floor(diffInSeconds / 3600)} hours ago`;
            if (diffInSeconds < 2592000) return `${Math.floor(diffInSeconds / 86400)} days ago`;
            return `${Math.floor(diffInSeconds / 2592000)} months ago`;
        }

        function getRatingColor(rating) {
            if (rating >= 5) return '#008f4c';
            if (rating >= 4) return '#7fcf3f';
            if (rating >= 3) return '#e6d12a';
            if (rating >= 2) return '#ef8a00';
            return '#d34343';
        }

        function getBadgeColor(status) {
            const colors = {
                'Unverified': '#d34343',
                'Partially Verified': '#e7aa2d',
                'Fully Verified': '#008f4c'
            };
            return colors[status] || '#d34343';
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function showEmptyState(filter = 'all') {
            const container = document.getElementById('reviews-container');
            if (container) {
                hideLoadingSpinner();
                
                let message = 'No reviews found for this company.';
                
                // Build message based on active filters
                let filterParts = [];
                
                // Add rating filter if active
                if (currentRatingFilter !== null) {
                    filterParts.push(`${currentRatingFilter}-star`);
                }
                
                // Add category filter
                switch(filter) {
                    case 'verified':
                        filterParts.push('verified');
                        break;
                    case 'partially-verified':
                        filterParts.push('partially verified');
                        break;
                    case 'unverified':
                        filterParts.push('unverified');
                        break;
                    case 'anonymous':
                        filterParts.push('anonymous');
                        break;
                    case 'non-anonymous':
                        filterParts.push('non-anonymous');
                        break;
                }
                
                if (filterParts.length > 0) {
                    const filterText = filterParts.join(' ');
                    message = `No ${filterText} reviews found for this company.`;
                } else {
                    message = 'No reviews found for this company.';
                }
                
                // Find or create empty state div
                let emptyDiv = container.querySelector('.empty-reviews');
                if (!emptyDiv) {
                    emptyDiv = document.createElement('div');
                    emptyDiv.className = 'empty-reviews';
                    emptyDiv.style.cssText = 'padding: 48px; text-align: center; border: 1px solid #E6E7E7; border-radius: 12px; background: #fafafa;';
                    container.appendChild(emptyDiv);
                }
                emptyDiv.innerHTML = `<p style="font-size: 16px; color: #878686; margin: 0;">${message}</p>`;
                emptyDiv.style.display = 'block';
            }
        }

        function updatePagination() {
            const totalPages = Math.ceil(filteredReviews.length / PER_PAGE);
            const startIndex = (currentPage - 1) * PER_PAGE;
            const endIndex = Math.min(startIndex + PER_PAGE, filteredReviews.length);

            // Update pagination info
            document.getElementById('reviews-showing-start').textContent = filteredReviews.length > 0 ? startIndex + 1 : 0;
            document.getElementById('reviews-showing-end').textContent = endIndex;
            document.getElementById('reviews-total').textContent = filteredReviews.length;

            // Show/hide pagination
            const paginationEl = document.getElementById('reviews-pagination');
            if (paginationEl) {
                paginationEl.style.display = totalPages > 1 ? 'block' : 'none';
            }

            // Update buttons with disabled state styling
            const prevBtn = document.getElementById('reviews-prev-btn');
            const nextBtn = document.getElementById('reviews-next-btn');
            
            const isPrevDisabled = currentPage === 1;
            const isNextDisabled = currentPage >= totalPages;
            
            if (prevBtn) {
                prevBtn.disabled = isPrevDisabled;
                if (isPrevDisabled) {
                    prevBtn.style.opacity = '0.5';
                    prevBtn.style.cursor = 'not-allowed';
                    prevBtn.style.pointerEvents = 'none';
                } else {
                    prevBtn.style.opacity = '1';
                    prevBtn.style.cursor = 'pointer';
                    prevBtn.style.pointerEvents = 'auto';
                }
            }
            
            if (nextBtn) {
                nextBtn.disabled = isNextDisabled;
                if (isNextDisabled) {
                    nextBtn.style.opacity = '0.5';
                    nextBtn.style.cursor = 'not-allowed';
                    nextBtn.style.pointerEvents = 'none';
                } else {
                    nextBtn.style.opacity = '1';
                    nextBtn.style.cursor = 'pointer';
                    nextBtn.style.pointerEvents = 'auto';
                }
            }
        }

        function attachReviewEventListeners() {
            // Like button handlers
            document.querySelectorAll('.like-btn').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    // Add your like functionality here
                });
            });

            // Share button handlers
            document.querySelectorAll('.share-btn').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    // Add your share functionality here
                });
            });
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Filter dropdown handler
            const filterDropdown = document.getElementById('review-filter-dropdown');
            if (filterDropdown) {
                filterDropdown.addEventListener('change', function() {
                    // Update filter and apply
                    currentFilter = this.value;
                    applyFilter();
                });
            }

            // Pagination button handlers
            document.getElementById('reviews-prev-btn')?.addEventListener('click', function() {
                if (currentPage > 1) {
                    currentPage--;
                    renderReviews();
                    updatePagination();
                }
            });

            document.getElementById('reviews-next-btn')?.addEventListener('click', function() {
                const totalPages = Math.ceil(filteredReviews.length / PER_PAGE);
                if (currentPage < totalPages) {
                    currentPage++;
                    renderReviews();
                    updatePagination();
                }
            });

            // Initialize rating filter UI
            updateRatingFilterUI();
            
            // Fetch reviews
            if (companyId) {
                fetchCompanyReviews(companyId);
            }
        });
    </script>
@endsection