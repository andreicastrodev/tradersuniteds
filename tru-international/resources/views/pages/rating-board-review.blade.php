@extends('header.subpage')
@section('additional-head-content')
    @include('pages.components.pages.review_companies_css')
@endsection
@section('content')
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <div class="main">
        <section id="review-landing-section" class="review-landing-section">
            <div class="review-landing-section-container mx-auto" style="padding-top: 100px;">
                <form id="reviewForm" class="rating-second-section-third-content-search-item w-100 row col-12 my-3" 
                    style="padding: 0;border-radius: 12px;border: 1px solid #E6E7E7;box-shadow: 0px 0px 1px 0px #201f2352, 0px 4px 4px 0px #201f230a;overflow:hidden;">
       
                    <div class="col-12 rating-second-section-third-content-search-item-header d-flex" style="padding: 24px;">
                        <div class="d-flex gap-3 m-auto">
                            <div class="rating-second-section-third-content-search-item-header-img my-auto d-flex" 
                                style="border-radius: 12px;border: 2px solid #AFB1B6;width: 100px;height: 100px;overflow: hidden;">
                                <!-- <img 
                                    src="{{ $company['details']['image'] ?? env('DEFAULT_RATING_IMG_URL') }}" 
                                    class="w-100 my-auto" 
                                    alt="Company logo"
                                    onerror="this.onerror=null;this.src='{{ env('DEFAULT_RATING_IMG_URL') }}';"
                                /> -->
                                <img 
                                    src="{{ $company['details']['image'] ? env('IMG_PATH_RATING_URL') . $company['details']['image'] : env('DEFAULT_RATING_IMG_URL') }}" 
                                    class="w-100 my-auto" 
                                    alt="Company logo"
                                    onerror="this.onerror=null;this.src='{{ env('DEFAULT_RATING_IMG_URL') }}';"
                                />

                            </div>
                            <div class="rating-second-section-third-content-search-item-header-details my-auto">
                                <div style="color:#131313;font-size:36px;font-weight:700;">{{ $company['details']['name'] }}</div>
                                <div class="rating-second-section-third-content-search-item-header-details my-auto">
                                 @php $cleanLink = rtrim(preg_replace('/^https?:\/\//', '', $company['company_website'] ?? ''), '/'); @endphp
                                <div style="font-size:18px;">
                                    <a 
                                        href="{{ str_starts_with($cleanLink, 'http') ? $cleanLink : 'https://' . $cleanLink }}"  target="_blank" rel="noopener noreferrer" style="text-decoration:none;color:#007bff;"
                                    >
                                        {{ $cleanLink }}
                                    </a>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12" style="padding:24px;border-top:1px solid #E6E7E7;">
                        <h5 class="text-center" style="font-size:24px;font-weight:700;margin:6px;">How was your experience with this company?</h5>
                        <div class="d-flex gap-2 mx-auto star-rating" style="width:100%;margin:24px;justify-content:center;cursor:pointer;">
                            @for ($i = 1; $i <= 5; $i++)
                                <svg data-star="{{ $i }}" width="42" viewBox="0 0 24 24" fill="#CCCCCC">
                                    <path d="M9.15316 5.40838C10.4198 3.13613 11.0531 2 12 2C12.9469 2 13.5802 3.13612 14.8468 5.40837L15.1745 5.99623C15.5345 6.64193 15.7144 6.96479 15.9951 7.17781C16.2757 7.39083 16.6251 7.4699 17.3241 7.62805L17.9605 7.77203C20.4201 8.32856 21.65 8.60682 21.9426 9.54773C22.2352 10.4886 21.3968 11.4691 19.7199 13.4299L19.2861 13.9372C18.8096 14.4944 18.5713 14.773 18.4641 15.1177C18.357 15.4624 18.393 15.8341 18.465 16.5776L18.5306 17.2544C18.7841 19.8706 18.9109 21.1787 18.1449 21.7602C17.3788 22.3417 16.2273 21.8115 13.9243 20.7512L13.3285 20.4768C12.6741 20.1755 12.3469 20.0248 12 20.0248C11.6531 20.0248 11.3259 20.1755 10.6715 20.4768L10.0757 20.7512C7.77268 21.8115 6.62118 22.3417 5.85515 21.7602C5.08912 21.1787 5.21588 19.8706 5.4694 17.2544L5.53498 16.5776C5.60703 15.8341 5.64305 15.4624 5.53586 15.1177C5.42868 14.773 5.19043 14.4944 4.71392 13.9372L4.2801 13.4299C2.60325 11.4691 1.76482 10.4886 2.05742 9.54773C2.35002 8.60682 3.57986 8.32856 6.03954 7.77203L6.67589 7.62805C7.37485 7.4699 7.72433 7.39083 8.00494 7.17781C8.28555 6.96479 8.46553 6.64194 8.82547 5.99623L9.15316 5.40838Z"></path>
                                </svg>
                            @endfor
                        </div>

                        <input type="hidden" name="rating" id="rating" required>

                        <div class="px-2">
                            <label for="reviewText" class="form-label" style="margin-top:12px;font-size:18px;font-weight:600;color:#1681C2;">Tell us more about your experience</label>
                            <p style="margin-bottom:6px;font-size:12px;font-weight:500;color:#878686;">
                            Provide additional details or context to help others understand your perspective.
                            </p>
                            <textarea id="reviewText" name="reviewText" class="form-control" rows="3" required 
                            style="font-size:14px;overflow:hidden;resize:none;" 
                            oninput="autoResizeAndCount(this); autoFillTitle(this)">
                            </textarea>

                            <p id="reviewTextCountdown" style="display:none;margin-top:6px;font-size:12px;font-weight:500;color:#878686;"></p>

                            <label for="reviewTitle" class="form-label" style="margin-top:12px;font-size:18px;font-weight:600;color:#1681C2;">
                            Add a title for your review
                            </label>
                            <p style="margin-bottom:6px;font-size:12px;font-weight:500;color:#878686;">
                            Summarize your experience in a few words or a short sentence.
                            </p>
                            <input type="text" id="reviewTitle" name="reviewTitle" class="form-control" required style="font-size:14px;">
                            <div class="form-check d-flex gap-2" style="margin-top:12px;">
                                <input type="checkbox" id="isOngoing" name="isOngoing" class="form-check-input my-auto">
                                <label class="form-check-label my-auto" for="isOngoing" style="font-size:14px;">Is this experience ongoing?</label>
                            </div>
                            <p style="font-size:12px;font-weight:500;color:#878686;">If not, please specify your experience period below:</p>

                            <div class="row gap-2" id="dateFields" style="margin-top:12px;">
                                <div class="col" style="padding:0px;margin-top:6px;">
                                    <label for="startDate" class="form-label" style="font-size:18px;font-weight:600;color:#1681C2;">Experience Start Date</label>
                                    <input type="date" id="startDate" name="startDate" class="form-control" required style="font-size:14px;">
                                </div>
                                <div class="col" style="padding:0px;margin-top:6px;">
                                    <label for="endDate" class="form-label" style="font-size:18px;font-weight:600;color:#1681C2;">Experience End Date</label>
                                    <input type="date" id="endDate" name="endDate" class="form-control" required style="font-size:14px;">
                                </div>
                            </div>

                            <div class="form-check d-flex gap-2" style="margin-top:12px;">
                                <input type="checkbox" id="fileDispute" name="fileDispute" class="form-check-input my-auto">
                                <label for="fileDispute" class="form-check-label my-auto" style="font-size:14px;">File a dispute along with this review</label>
                            </div>

                            <div class="form-check d-flex gap-2" style="margin-top:12px;">
                                <input type="checkbox" id="anonymous" name="anonymous" class="form-check-input my-auto">
                                <label for="anonymous" class="form-check-label my-auto" style="font-size:14px;">Keep my identity anonymous to the public</label>
                            </div>

                            <div class="form-check d-flex gap-2" style="margin-top:12px;">
                                <input type="checkbox" id="agreeTerms" name="agreeTerms" class="form-check-input my-auto" required>
                                <label for="agreeTerms" class="form-check-label my-auto" style="font-size:14px;">I agree to the <a href="#">Privacy Policy</a> and <a href="#">Terms of Use</a>.</label>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 rating-second-section-third-content-search-item-description rating-board-submit-review-div" style="padding:24px;border-top: 1px solid #E6E7E7;">
                        <div class="review-submit-result" style="display:none;">
                            <div class="d-flex gap-2">
                                <svg width="35" height="35" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M33.9415 0H6.0585C2.71248 0 0 2.71248 0 6.0585V33.9415C0 37.2875 2.71248 40 6.0585 40H33.9415C37.2875 40 40 37.2875 40 33.9415V6.0585C40 2.71248 37.2875 0 33.9415 0Z" fill="#414141"/>
                                    <path d="M4.34863 14.5328H11.3052V17.3707H4.34863V14.5328ZM6.74284 27.7469C6.16343 27.1182 5.87372 26.1883 5.87372 24.9572V10.4346H9.28073V24.5098C9.28073 24.8544 9.35218 25.119 9.49507 25.3036C9.56643 25.3968 9.66115 25.4714 9.77059 25.5208C9.88002 25.5701 10.0007 25.5926 10.1216 25.5862H11.3052V28.6954H9.48094C8.23496 28.6925 7.32226 28.3763 6.74284 27.7469Z" fill="#E6E7E7"/>
                                    <path d="M13.0444 14.9732H16.3344V28.6958H13.0444V14.9732ZM19.9015 17.985C19.559 17.8602 19.1963 17.7999 18.8318 17.807C18.0393 17.807 17.4248 18.0429 16.9882 18.5146C16.5516 18.9864 16.3333 19.6416 16.3333 20.4803L16.056 17.3746C16.4022 16.6157 16.9365 15.9578 17.6082 15.4635C18.2208 15.0186 18.959 14.7803 19.716 14.7831C20.2696 14.7756 20.82 14.8673 21.3413 15.054C21.8155 15.2283 22.2477 15.5006 22.6097 15.8533L20.6809 18.5114C20.4655 18.2778 20.1986 18.0976 19.9015 17.985Z" fill="#E6E7E7"/>
                                    <path d="M26.6677 23.1205C26.6677 23.9318 26.885 24.5594 27.3197 25.0033C27.7544 25.4472 28.3668 25.6695 29.157 25.6702C29.9465 25.6702 30.5542 25.461 30.9801 25.0426C31.4059 24.6242 31.6178 24.0232 31.6156 23.2395L31.8025 26.1723C31.5379 26.8839 31.0763 27.507 30.471 27.9699C29.8494 28.4545 29.0907 28.6965 28.1949 28.6958C26.6952 28.6958 25.5348 28.2159 24.7138 27.2561C23.8928 26.2963 23.4812 24.94 23.479 23.1871V14.7827H26.6677V23.1205ZM31.6156 14.7827H34.7834V28.4982H31.6156V14.7827Z" fill="#1681C2"/>
                                    <path d="M20.4352 28.6956C21.1556 28.6956 21.7396 28.1116 21.7396 27.3913C21.7396 26.6709 21.1556 26.0869 20.4352 26.0869C19.7148 26.0869 19.1309 26.6709 19.1309 27.3913C19.1309 28.1116 19.7148 28.6956 20.4352 28.6956Z" fill="#E7AA2D"/>
                                </svg>

                                <h5 class="my-auto" style="font-size:24px;font-weight:700;color:#131313;">Thank you!</h5>
                            </div>
                            <p style="font-size:14px;margin: 12px 0px;color:#131313;">Your feedback matters. Thank you for taking the time to share your experience and helping others make informed decisions.</p>
                        </div>
                        <div class="d-flex">
                            <button type="submit" class="d-flex gap-2 m-auto" style="border-radius:6px;border:none;background:#1681C2;color:#FFF;font-size:18px;padding:12px 48px;">
                                <span class="my-auto">Submit&nbsp;Review</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </section>

        <section id="login-section" class="login-section" style="display: none;">
            <div class="review-landing-section-container mx-auto">
                <form id="loginForm" class="rating-second-section-third-content-search-item w-100 row col-12 my-3" 
                    onsubmit="return false;" 
                    style="padding: 0;border-radius: 12px;border: 1px solid #E6E7E7;box-shadow: 0px 0px 1px 0px #201f2352, 0px 4px 4px 0px #201f230a;overflow:hidden;max-width: 768px;margin: auto;">
                    
                    <div class="col-12" style="padding:24px;max-width: 500px; margin:auto;">
                        <h5 class="text-center" style="font-size:24px;font-weight:700;margin:6px;">Login to Continue</h5>
                        <p class="text-center" style="font-size:14px;color:#878686;margin-top:12px;">Please login to submit your review</p>
                        <div class="px-4 mt-4">
                            <div class="mb-3">
                                <label for="email" class="form-label" style="font-size:16px;font-weight:600;color:#1681C2;">Email address</label>
                                <input type="email" id="email" name="email" class="form-control" required style="font-size:14px;">
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label" style="font-size:16px;font-weight:600;color:#1681C2;">Password</label>
                                <input type="password" id="password" name="password" class="form-control" required style="font-size:14px;">
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input type="checkbox" id="remember" name="remember" class="form-check-input">
                                    <label class="form-check-label" for="remember" style="font-size:14px;">Remember me</label>
                                </div>
                                <a href="#" style="font-size:14px;color:#1681C2;text-decoration:none;">Forgot password?</a>
                            </div>

                            <div class="d-flex">
                                <button type="button" onclick="handleLogin()" class="login-btn d-flex gap-2 m-auto" style="border-radius:6px;border:none;background:#1681C2;color:#FFF;font-size:18px;padding:12px 48px;width:100%;">
                                    <span class="m-auto">Login</span>
                                </button>
                            </div>

                            <div class="text-center mt-3">
                                <p style="font-size:14px;color:#878686;">Don't have an account? <a href="#" style="color:#1681C2;text-decoration:none;">Sign up</a></p>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </section>  
    </div>
    
    @include('components.rating-board-review.script.submit_review')
    @include('components.rating-board-review.script.auth')

@endsection