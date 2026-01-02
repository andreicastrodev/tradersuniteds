<style>
    .reviews-section {
        padding: 16px 0;
    }
    .reviews-header {
        margin-bottom: 24px;
    }
    .reviews-header h2 {
        font-size: 24px;
        font-weight: 700;
        color: #131313;
        margin-bottom: 8px;
        font-family: "Schibsted Grotesk", sans-serif;
    }
    .reviews-header p {
        font-size: 14px;
        color: #878686;
        margin: 0;
        font-family: "Schibsted Grotesk", sans-serif;
    }
    .review-card {
        border: 1px solid #E6E7E7;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 16px;
        background: #fff;
        transition: box-shadow 0.3s ease;
    }
    .review-card:hover {
        box-shadow: 0px 2px 8px rgba(0, 0, 0, 0.1);
    }
    .review-card-header {
        display: flex;
        gap: 12px;
        padding: 12px;
        border-bottom: 1px solid #E6E7E7;
        align-items: center;
    }
    .review-company-info {
        display: flex;
        gap: 12px;
        align-items: center;
        flex: 1;
    }
    .review-company-image {
        width: 50px;
        height: 50px;
        border-radius: 8px;
        overflow: hidden;
        background: #f3f3f3;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .review-company-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .review-company-details {
        display: flex;
        flex-direction: row;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        flex: 1;
    }
    .review-company-details h3 {
        font-size: 16px;
        font-weight: 600;
        color: #131313;
        margin: 0;
        font-family: "Schibsted Grotesk", sans-serif;
        flex: 0 1 auto;
    }
    .review-company-details .review-rating {
        flex-shrink: 0;
        margin: 0;
    }
    .review-company-details a {
        color: #1681C2;
        text-decoration: none;
        font-size: 14px;
        flex: 0 1 auto;
    }
    .review-company-details a:hover {
        text-decoration: underline;
    }
    .review-rating {
        display: flex;
        align-items: center;
        gap: 4px;
        font-size: 14px;
        font-weight: 600;
        color: #131313;
        flex-wrap: nowrap;
        white-space: nowrap;
    }
    .review-rating span {
        white-space: nowrap;
        flex-shrink: 0;
    }
    .review-rating svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }
    .review-time {
        font-size: 12px;
        color: #878686;
        white-space: nowrap;
    }
    .review-card-body {
        padding: 12px;
    }
    .review-title {
        font-size: 16px;
        font-weight: 600;
        color: #1681C2;
        margin-bottom: 8px;
        font-family: "Schibsted Grotesk", sans-serif;
    }
    .review-body {
        font-size: 14px;
        color: #131313;
        line-height: 1.5;
        margin-bottom: 12px;
        font-family: "Schibsted Grotesk", sans-serif;
    }
    .review-dates {
        display: flex;
        gap: 16px;
        font-size: 12px;
        color: #878686;
        margin-top: 8px;
    }
    .review-dates span {
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .review-footer {
        padding: 12px;
        border-top: 1px solid #E6E7E7;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }
    .review-actions {
        display: flex;
        gap: 8px;
        align-items: center;
    }
    .review-action-btn {
        padding: 6px 12px;
        border-radius: 6px;
        border: none;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 4px;
        font-family: "Schibsted Grotesk", sans-serif;
    }
    .review-action-btn.edit {
        background: #1681C2;
        color: #fff;
    }
    .review-action-btn.edit:hover {
        background: #0d6ba3;
    }
    .review-action-btn.delete {
        background: #D34343;
        color: #fff;
    }
    .review-action-btn.delete:hover {
        background: #b83636;
    }
    .review-action-btn.history {
        background: transparent;
        color: #6c757d;
    }
    .review-action-btn.history:hover {
        background: rgba(108, 117, 125, 0.1);
        color: #5a6268;
    }
    .review-action-btn svg {
        width: 14px;
        height: 14px;
    }
    .review-status {
        display: flex;
        gap: 8px;
        align-items: center;
        font-size: 12px;
        color: #878686;
    }
    .review-status-badge {
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 600;
    }
    .review-status-badge.ongoing {
        background: #E6F3FF;
        color: #1681C2;
    }
    .review-status-badge.dispute {
        background: #FFE6E6;
        color: #D34343;
    }
    .review-status-badge.anonymous {
        background: #F3F3F3;
        color: #414141;
    }
    .no-reviews {
        text-align: center;
        padding: 48px 24px;
        color: #878686;
    }
    .no-reviews svg {
        width: 64px;
        height: 64px;
        margin-bottom: 16px;
        opacity: 0.5;
    }
    .no-reviews h3 {
        font-size: 18px;
        font-weight: 600;
        color: #131313;
        margin-bottom: 8px;
        font-family: "Schibsted Grotesk", sans-serif;
    }
    .no-reviews p {
        font-size: 14px;
        margin-bottom: 16px;
    }
    .no-reviews a {
        color: #1681C2;
        text-decoration: none;
        font-weight: 600;
    }
    .no-reviews a:hover {
        text-decoration: underline;
    }
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* Responsive Styles for Mobile */
    @media (max-width: 768px) {
        .reviews-section {
            padding: 12px 0;
        }
        .reviews-header h2 {
            font-size: 20px;
        }
        .reviews-header p {
            font-size: 13px;
        }
        .review-card {
            margin-bottom: 12px;
        }
        .review-card-header {
            flex-direction: column;
            gap: 12px;
            padding: 12px;
        }
        .review-company-info {
            width: 100%;
            gap: 10px;
        }
        .review-card-header > div:not(.review-company-info) {
            width: 100%;
            display: flex;
            justify-content: flex-end;
            align-items: center;

        }
        .review-card-header > div[style*="gap: 12px"] {
            justify-content: flex-end !important;
        }
        .review-company-image {
            width: 40px;
            height: 40px;
            min-width: 40px;
        }
        .review-company-details h3 {
            font-size: 14px;
        }
        .review-company-details a {
            font-size: 12px;
        }
        .review-rating {
            font-size: 13px;
            align-self: flex-start;
            display: inline-flex;
            align-items: center;
            gap: 2px;
            flex-wrap: nowrap;
            white-space: nowrap;
        }
        .review-rating span {
            white-space: nowrap;
            flex-shrink: 0;
            display: inline-block;
        }
        .review-rating svg {
            width: 14px;
            height: 14px;
            flex-shrink: 0;
            display: inline-block;
            vertical-align: middle;
        }
        .review-time {
            font-size: 11px;
        }
        .review-card-body {
            padding: 12px;
        }
        .review-title {
            font-size: 14px;
            margin-bottom: 6px;
        }
        .review-body {
            font-size: 13px;
            margin-bottom: 10px;
        }
        .review-dates {
            flex-direction: column;
            gap: 8px;
            font-size: 11px;
        }
        .review-footer {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
            padding: 12px;
        }
        .review-status {
            width: 100%;
            flex-wrap: wrap;
        }
        .review-actions {
            width: 100%;
            flex-direction: column;
            gap: 8px;
        }
        .review-action-btn {
            width: 100%;
            justify-content: center;
            padding: 8px 12px;
            font-size: 13px;
        }
        /* Broker Reply Section Responsive */
        .review-card > div[style*="border-top: 1px solid"] {
            padding: 10px !important;
            gap: 10px !important;
            flex-direction: column !important;
        }
        .review-user-images {
            width: 40px !important;
            height: 40px !important;
            min-width: 40px !important;
        }
        .review-user-details {
            flex-direction: column !important;
            align-items: flex-start !important;
            gap: 8px !important;
        }
        .review-user-details h2 {
            font-size: 14px !important;
        }
        .review-user-details h3 {
            font-size: 11px !important;
        }
        .review-card > div[style*="border-top: 1px solid"] > div[style*="padding:12px 16px"] {
            padding: 10px 12px !important;
        }
        .review-card > div[style*="border-top: 1px solid"] > div > div[style*="gap:12px"] {
            flex-direction: column !important;
            gap: 10px !important;
        }
        .review-card > div[style*="border-top: 1px solid"] > div > div > div[style*="flex: 1"] {
            width: 100% !important;
        }
        .review-card > div[style*="border-top: 1px solid"] > div > div > div > p {
            font-size: 13px !important;
        }
        /* Modal Responsive */
        #reviewHistoryModal > div,
        #replyHistoryModal > div,
        #editReviewModal > div {
            width: 95% !important;
            max-width: 95% !important;
            padding: 16px !important;
            margin: 10px !important;
        }
        #reviewHistoryModal h2,
        #replyHistoryModal h2,
        #editReviewModal h2 {
            font-size: 18px !important;
        }
        /* Edit Modal Form Responsive */
        #editReviewForm .star-rating-edit {
            flex-wrap: wrap;
            gap: 4px;
        }
        #editReviewForm .star-rating-edit svg {
            width: 28px;
        }
        #editReviewForm > div[style*="grid-template-columns"] {
            grid-template-columns: 1fr !important;
        }
    }

    @media (max-width: 480px) {
        .reviews-header h2 {
            font-size: 18px;
        }
        .review-card-header {
            padding: 10px;
        }
        .review-company-image {
            width: 35px;
            height: 35px;
            min-width: 35px;
        }
        .review-company-details h3 {
            font-size: 13px;
        }
        .review-title {
            font-size: 13px;
        }
        .review-body {
            font-size: 12px;
        }
        .review-action-btn {
            font-size: 12px;
            padding: 7px 10px;
        }
        .review-status-badge {
            font-size: 10px;
            padding: 3px 6px;
        }
        /* Broker Reply Section - Extra Small */
        .review-card > div[style*="border-top: 1px solid"] {
            padding: 8px !important;
        }
        .review-user-images {
            width: 35px !important;
            height: 35px !important;
            min-width: 35px !important;
        }
        .review-card > div[style*="border-top: 1px solid"] > div > div > div > p {
            font-size: 12px !important;
        }
        /* Footer responsive adjustments */
        .review-footer > div[style*="display: flex"] {
            flex-direction: column !important;
            align-items: flex-start !important;
            gap: 8px !important;
            width: 100%;
        }
        .review-footer > div[style*="display: flex"] > div[style*="font-size: 12px"] {
            font-size: 11px !important;
        }
        .review-footer .d-flex[style*="gap: 12px"] {
            gap: 8px !important;
        }
        .review-footer .d-flex[style*="gap: 4px"] svg {
            width: 16px !important;
            height: 16px !important;
        }
        .review-footer .d-flex[style*="gap: 4px"] span {
            font-size: 11px !important;
        }
        /* Header time section responsive - keep date on right */
        .review-card-header > div[style*="gap: 12px"] {
            flex-direction: row !important;
            align-items: center !important;
            justify-content: flex-end !important;
            gap: 8px !important;
            width: 100%;
        }
        .review-card-header > div[style*="gap: 12px"] button {
            flex-shrink: 0;
        }
    }
</style>

<div class="reviews-section">
    <div class="reviews-header">
        <h2>My Reviews</h2>
        <p>View and manage all your company reviews</p>
    </div>

    @if($reviews->isEmpty())
        <div class="no-reviews">
            <svg width="75" height="75" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg" fill="none">
                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                <g id="SVGRepo_iconCarrier">
                    <g fill="#1681C2" fill-rule="evenodd" clip-rule="evenodd">
                        <path d="M8.302 3.288A3.633 3.633 0 002.756 7.76c.124.237.112.49.102.61a2.984 2.984 0 01-.084.468 7.853 7.853 0 01-.2.655c.26-.09.52-.17.75-.223a.7.7 0 11.312 1.365c-.34.078-.837.258-1.278.434a23.211 23.211 0 00-.701.295l-.042.018-.01.005-.003.001a.7.7 0 01-.925-.927v-.001l.002-.004.008-.018.03-.07a21.252 21.252 0 00.43-1.047c.113-.3.211-.592.27-.822.021-.09.034-.157.041-.205a5.033 5.033 0 017.74-6.082.7.7 0 01-.896 1.076zM1.463 8.226v0z"></path>
                        <path d="M4.75 9.333a5.083 5.083 0 119.657 2.221c.006.033.015.077.029.133.05.197.14.453.248.734.087.223.178.443.262.646l.06.146c.049.118.094.23.131.326.03.082.074.2.097.306a.75.75 0 01-.734.905c-.169 0-.332-.04-.447-.072a4.867 4.867 0 01-.394-.134c-.188-.072-.402-.162-.606-.248l-.216-.09a7.634 7.634 0 00-.705-.265 1.739 1.739 0 00-.095-.026A5.083 5.083 0 014.75 9.333zm1.5 0a3.583 3.583 0 116.763 1.654c-.124.239-.12.485-.11.614.01.155.043.313.08.456.054.214.132.448.216.676a7.37 7.37 0 00-.643-.231 2.456 2.456 0 00-.443-.093 1.113 1.113 0 00-.626.104 3.583 3.583 0 01-5.237-3.18zm8.15 2.16l-.001-.012v.013z"></path>
                    </g>
                </g>
            </svg>
            <h3>No Reviews Yet</h3>
            <p>You haven't written any reviews yet. Start sharing your experiences with companies!</p>
            <a href="/rating-board">Browse Companies →</a>
        </div>
    @else
        @foreach($reviews as $review)
            @php
                $rating = $review->rating ?? 0;
                $timeAgo = \Carbon\Carbon::parse($review->created_date)->diffForHumans();
                
                if ($rating >= 5) {
                    $ratingColor = '#008f4c';
                } elseif ($rating >= 4) {
                    $ratingColor = '#7fcf3f';
                } elseif ($rating >= 3) {
                    $ratingColor = '#e6d12a';
                } elseif ($rating >= 2) {
                    $ratingColor = '#ef8a00';
                } else {
                    $ratingColor = '#d34343';
                }
                
                $companyImage = !empty($review->company['image'])
                    ? "https://tradersunited.s3.af-south-1.amazonaws.com/company_images/test/{$review->company['image']}"
                    : env('DEFAULT_RATING_IMG_URL');
            @endphp

            <div class="review-card">
                <div class="review-card-header">
                    <div class="review-company-info">
                        <div class="review-company-image">
                            @if(!empty($review->company['image']))
                                <img src="{{ $companyImage }}" alt="{{ $review->company['name'] }}">
                            @else
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12 2L2 7L12 12L22 7L12 2Z" stroke="#878686" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M2 17L12 22L22 17" stroke="#878686" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M2 12L12 17L22 12" stroke="#878686" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            @endif
                        </div>
                        <div class="review-company-details">

                        <div>
                                                 <h3>{{ $review->company['name'] }}</h3>

                            @if(!empty($review->company['directory']))
                                <a href="/rating-board/companies/{{ $review->company['directory'] }}" target="_blank">
                                    View Company →
                                </a>
                            @endif       
                        </div>


                            <div class="review-rating" style="color: {{ $ratingColor }}">
                                <span>{{ number_format($rating, 1) }}</span>
                                <svg viewBox="0 0 24 24" fill="{{ $ratingColor }}" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9.15316 5.40838C10.4198 3.13613 11.0531 2 12 2C12.9469 2 13.5802 3.13612 14.8468 5.40837L15.1745 5.99623C15.5345 6.64193 15.7144 6.96479 15.9951 7.17781C16.2757 7.39083 16.6251 7.4699 17.3241 7.62805L17.9605 7.77203C20.4201 8.32856 21.65 8.60682 21.9426 9.54773C22.2352 10.4886 21.3968 11.4691 19.7199 13.4299L19.2861 13.9372C18.8096 14.4944 18.5713 14.773 18.4641 15.1177C18.357 15.4624 18.393 15.8341 18.465 16.5776L18.5306 17.2544C18.7841 19.8706 18.9109 21.1787 18.1449 21.7602C17.3788 22.3417 16.2273 21.8115 13.9243 20.7512L13.3285 20.4768C12.6741 20.1755 12.3469 20.0248 12 20.0248C11.6531 20.0248 11.3259 20.1755 10.6715 20.4768L10.0757 20.7512C7.77268 21.8115 6.62118 22.3417 5.85515 21.7602C5.08912 21.1787 5.21588 19.8706 5.4694 17.2544L5.53498 16.5776C5.60703 15.8341 5.64305 15.4624 5.53586 15.1177C5.42868 14.773 5.19043 14.4944 4.71392 13.9372L4.2801 13.4299C2.60325 11.4691 1.76482 10.4886 2.05742 9.54773C2.35002 8.60682 3.57986 8.32856 6.03954 7.77203L6.67589 7.62805C7.37485 7.4699 7.72433 7.39083 8.00494 7.17781C8.28555 6.96479 8.46553 6.64194 8.82547 5.99623L9.15316 5.40838Z"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center" style="gap: 12px;">
                        <div class="review-time">{{ $timeAgo }}</div>
                        @if(isset($review->has_history) && $review->has_history)
                        <span style="padding: 2px 8px; border-radius: 4px; background: #E6F3FF; color: #1681C2; font-size: 11px; font-weight: 600; font-family: 'Schibsted Grotesk', sans-serif;">Edited</span>
                        <button type="button" onclick="showReviewHistory({{ numhash($review->id) }})" title="View Edit History" style="border:none;background:transparent;color:#6c757d;cursor:pointer;padding:4px;border-radius:4px;transition:all 0.2s;display:flex;align-items:center;justify-content:center;" onmouseover="this.style.background='rgba(108, 117, 125, 0.1)'; this.style.color='#5a6268'" onmouseout="this.style.background='transparent'; this.style.color='#6c757d'">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:18px;height:18px;">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                        </button>
                        @endif
                    </div>
                </div>

                <div class="review-card-body">
                    <div class="review-title">{{ $review->review_title }}</div>
                    <div class="review-body">{{ $review->review_body }}</div>
                    
                    @if($review->experience_start || $review->experience_end)
                        <div class="review-dates">
                            @if($review->experience_start)
                                <span>
                                    <strong>Start:</strong> {{ \Carbon\Carbon::parse($review->experience_start)->format('M d, Y') }}
                                </span>
                            @endif
                            @if($review->experience_end && !$review->is_ongoing)
                                <span>
                                    <strong>End:</strong> {{ \Carbon\Carbon::parse($review->experience_end)->format('M d, Y') }}
                                </span>
                            @endif
                        </div>
                    @endif
                </div>

                <div class="review-footer">
                    <div class="review-status">
                        @if($review->is_ongoing)
                            <span class="review-status-badge ongoing">Ongoing</span>
                        @endif
                        @if($review->file_dispute)
                            <span class="review-status-badge dispute">Dispute Filed</span>
                        @endif
                        @if($review->is_anonymous)
                            <span class="review-status-badge anonymous">Anonymous</span>
                        @endif
                    </div>
                    <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                        <div style="font-size: 12px; color: #878686;">
                            Submitted {{ \Carbon\Carbon::parse($review->created_date)->format('M d, Y') }}
                        </div>
                        <div class="d-flex align-items-center" style="gap: 12px;">
                            <div class="d-flex align-items-center" style="gap: 4px;" title="Likes: {{ $review->like_count ?? 0 }}">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <mask id="mask0_like_icon_{{ $review->id }}" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="2" y="3" width="21" height="20">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M2 3H22.4725V22.501H2V3Z" fill="white"></path>
                                    </mask>
                                    <g mask="url(#mask0_like_icon_{{ $review->id }})">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M3.82371 12.1231C5.22571 16.4851 10.7647 20.0121 12.2367 20.8851C13.7137 20.0031 19.2927 16.4371 20.6497 12.1271C21.5407 9.34112 20.7137 5.81212 17.4277 4.75312C15.8357 4.24212 13.9787 4.55312 12.6967 5.54512C12.4287 5.75112 12.0567 5.75512 11.7867 5.55112C10.4287 4.53012 8.65471 4.23112 7.03771 4.75312C3.75671 5.81112 2.93271 9.34012 3.82371 12.1231ZM12.2377 22.5011C12.1137 22.5011 11.9907 22.4711 11.8787 22.4101C11.5657 22.2391 4.19271 18.1751 2.39571 12.5811C2.39471 12.5811 2.39471 12.5801 2.39471 12.5801C1.26671 9.05812 2.52271 4.63212 6.57771 3.32512C8.48171 2.70912 10.5567 2.98012 12.2347 4.03912C13.8607 3.01112 16.0207 2.72712 17.8867 3.32512C21.9457 4.63412 23.2057 9.05912 22.0787 12.5801C20.3397 18.1101 12.9127 22.2351 12.5977 22.4081C12.4857 22.4701 12.3617 22.5011 12.2377 22.5011Z" fill="#1681C2"></path>
                                    </g>
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M18.1537 10.6248C17.7667 10.6248 17.4387 10.3278 17.4067 9.93578C17.3407 9.11378 16.7907 8.41978 16.0077 8.16678C15.6127 8.03878 15.3967 7.61578 15.5237 7.22278C15.6527 6.82878 16.0717 6.61478 16.4677 6.73878C17.8307 7.17978 18.7857 8.38678 18.9027 9.81378C18.9357 10.2268 18.6287 10.5888 18.2157 10.6218C18.1947 10.6238 18.1747 10.6248 18.1537 10.6248Z" fill="#1681C2"></path>
                                </svg>
                                <span style="font-size: 12px; color: #1681C2;">{{ $review->like_count ?? 0 }}</span>
                            </div>
                            <div class="d-flex align-items-center" style="gap: 4px;" title="Shares: {{ $review->share_count ?? 0 }}">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M11.3192 22H6.43324C3.98924 22 2.00024 20.011 2.00024 17.565V6.436C2.00024 3.99 3.98924 2 6.43324 2H11.3082C13.7542 2 15.7442 3.99 15.7442 6.436V7.368C15.7442 7.782 15.4082 8.118 14.9942 8.118C14.5802 8.118 14.2442 7.782 14.2442 7.368V6.436C14.2442 4.816 12.9272 3.5 11.3082 3.5H6.43324C4.81624 3.5 3.50024 4.816 3.50024 6.436V17.565C3.50024 19.184 4.81624 20.5 6.43324 20.5H11.3192C12.9312 20.5 14.2442 19.188 14.2442 17.576V16.633C14.2442 16.219 14.5802 15.883 14.9942 15.883C15.4082 15.883 15.7442 16.219 15.7442 16.633V17.576C15.7442 20.016 13.7582 22 11.3192 22Z" fill="#1681C2"></path>
                                    <mask id="mask0_share_icon_{{ $review->id }}" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="8" y="11" width="15" height="2">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M8.99609 11.25H22.537V12.75H8.99609V11.25Z" fill="white"></path>
                                    </mask>
                                    <g mask="url(#mask0_share_icon_{{ $review->id }})">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M21.7871 12.75H9.74609C9.33209 12.75 8.99609 12.414 8.99609 12C8.99609 11.586 9.33209 11.25 9.74609 11.25H21.7871C22.2011 11.25 22.5371 11.586 22.5371 12C22.5371 12.414 22.2011 12.75 21.7871 12.75Z" fill="#1681C2"></path>
                                    </g>
                                    <mask id="mask1_share_icon_{{ $review->id }}" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="18" y="8" width="5" height="8">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M18.1096 8.33545H22.537V15.6662H18.1096V8.33545Z" fill="white"></path>
                                    </mask>
                                    <g mask="url(#mask1_share_icon_{{ $review->id }})">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M18.8594 15.6662C18.6674 15.6662 18.4744 15.5932 18.3284 15.4452C18.0364 15.1512 18.0374 14.6772 18.3304 14.3852L20.7244 12.0002L18.3304 9.6162C18.0374 9.3242 18.0354 8.8502 18.3284 8.5562C18.6204 8.2622 19.0944 8.2622 19.3884 8.5542L22.3164 11.4692C22.4584 11.6092 22.5374 11.8012 22.5374 12.0002C22.5374 12.1992 22.4584 12.3912 22.3164 12.5312L19.3884 15.4472C19.2424 15.5932 19.0504 15.6662 18.8594 15.6662Z" fill="#1681C2"></path>
                                    </g>
                                </svg>
                                <span style="font-size: 12px; color: #1681C2;">{{ $review->share_count ?? 0 }}</span>
                            </div>
                        </div>
                        <div class="review-actions">
                            <button type="button" class="review-action-btn edit" onclick="editReview({{ numhash($review->id) }})">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                </svg>
                                Edit
                            </button>
                            <button type="button" class="review-action-btn delete" onclick="deleteReview({{ numhash($review->id) }})">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="3 6 5 6 21 6"></polyline>
                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                </svg>
                                Delete
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Broker Reply Section --}}
                @if($review->replies && count($review->replies) > 0)
                    @foreach($review->replies as $reply)
                        @php
                            $replyCompanyImage = !empty($review->company['image'])
                                ? "https://tradersunited.s3.af-south-1.amazonaws.com/company_images/test/{$review->company['image']}"
                                : env('DEFAULT_RATING_IMG_URL');
                        @endphp
                        <div class="d-flex" style="padding: 12px; gap: 12px;border-top: 1px solid #E6E7E7;border-left:3px solid #1681C2;background:#F8F9FA;">
                            <div class="w-100">
                                <div style="padding:12px 16px; border-radius:8px;">
                                    <div class="w-100 d-flex" style="gap:12px;margin-bottom:12px;">
                                        <div class="review-user-images d-flex" style="width: 50px;height: 50px;border-radius: 7px;overflow: hidden;box-shadow: 0 0px 5px rgba(0, 0, 0, 0.16);">
                                            <img src="{{ $replyCompanyImage }}" alt="{{ $review->company['name'] }} logo" class="w-100 my-auto">
                                        </div>
                                        <div class="review-user-details my-auto" style="flex: 1; display: flex; align-items: center; justify-content: space-between;">
                                            <h2 style="font-size:16px; font-weight:600; color:#1681C2; margin-bottom:0;">
                                                {{ $review->company['name'] }}
                                            </h2>
                                            <div class="d-flex align-items-center" style="gap: 12px;">
                                                <h3 style="margin-bottom:0;font-size:12px;font-weight:500;color:#878686;">
                                                    {{ \Carbon\Carbon::parse($reply['created_date'])->diffForHumans() }}
                                                </h3>
                                                @if(isset($reply['has_history']) && $reply['has_history'])
                                                <span style="padding: 2px 8px; border-radius: 4px; background: #E6F3FF; color: #1681C2; font-size: 11px; font-weight: 600; font-family: 'Schibsted Grotesk', sans-serif;">Edited</span>
                                                <button type="button" onclick="showReplyHistory('{{ numhash($reply['id']) }}', '{{ numhash($review->id) }}', '{{ $review->company['directory'] ?? '' }}')" title="View Reply Edit History" style="border:none;background:transparent;color:#6c757d;cursor:pointer;padding:4px;border-radius:4px;transition:all 0.2s;display:flex;align-items:center;justify-content:center;" onmouseover="this.style.background='rgba(108, 117, 125, 0.1)'; this.style.color='#5a6268'" onmouseout="this.style.background='transparent'; this.style.color='#6c757d'">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:16px;height:16px;">
                                                        <circle cx="12" cy="12" r="10"></circle>
                                                        <polyline points="12 6 12 12 16 14"></polyline>
                                                    </svg>
                                                </button>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <p style="font-size:14px; color:#333;">
                                        {{ $reply['reply_text'] }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        @endforeach
    @endif
</div>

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

<!-- Edit Review Modal -->
<div id="editReviewModal" style="display: none !important; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); z-index: 9999; align-items: center; justify-content: center;">
    <div style="background: #fff; border-radius: 12px; padding: 24px; max-width: 600px; width: 90%; max-height: 90vh; overflow-y: auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <h2 style="font-size: 24px; font-weight: 700; color: #131313; margin: 0; font-family: 'Schibsted Grotesk', sans-serif;">Edit Review</h2>
            <button type="button" onclick="closeEditModal()" style="background: none; border: none; font-size: 24px; cursor: pointer; color: #878686;">&times;</button>
        </div>
        <form id="editReviewForm" onsubmit="return false;">
            <input type="hidden" id="editReviewId" name="review_id">
            
            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 16px; font-weight: 600; color: #1681C2; margin-bottom: 8px; font-family: 'Schibsted Grotesk', sans-serif;">Rating</label>
                <div class="star-rating-edit" style="display: flex; gap: 8px; cursor: pointer;">
                    @for ($i = 1; $i <= 5; $i++)
                        <svg data-star="{{ $i }}" width="32" viewBox="0 0 24 24" fill="#CCCCCC" class="edit-star">
                            <path d="M9.15316 5.40838C10.4198 3.13613 11.0531 2 12 2C12.9469 2 13.5802 3.13612 14.8468 5.40837L15.1745 5.99623C15.5345 6.64193 15.7144 6.96479 15.9951 7.17781C16.2757 7.39083 16.6251 7.4699 17.3241 7.62805L17.9605 7.77203C20.4201 8.32856 21.65 8.60682 21.9426 9.54773C22.2352 10.4886 21.3968 11.4691 19.7199 13.4299L19.2861 13.9372C18.8096 14.4944 18.5713 14.773 18.4641 15.1177C18.357 15.4624 18.393 15.8341 18.465 16.5776L18.5306 17.2544C18.7841 19.8706 18.9109 21.1787 18.1449 21.7602C17.3788 22.3417 16.2273 21.8115 13.9243 20.7512L13.3285 20.4768C12.6741 20.1755 12.3469 20.0248 12 20.0248C11.6531 20.0248 11.3259 20.1755 10.6715 20.4768L10.0757 20.7512C7.77268 21.8115 6.62118 22.3417 5.85515 21.7602C5.08912 21.1787 5.21588 19.8706 5.4694 17.2544L5.53498 16.5776C5.60703 15.8341 5.64305 15.4624 5.53586 15.1177C5.42868 14.773 5.19043 14.4944 4.71392 13.9372L4.2801 13.4299C2.60325 11.4691 1.76482 10.4886 2.05742 9.54773C2.35002 8.60682 3.57986 8.32856 6.03954 7.77203L6.67589 7.62805C7.37485 7.4699 7.72433 7.39083 8.00494 7.17781C8.28555 6.96479 8.46553 6.64194 8.82547 5.99623L9.15316 5.40838Z"></path>
                        </svg>
                    @endfor
                </div>
                <input type="hidden" id="editRating" name="rating" required>
            </div>

            <div style="margin-bottom: 16px;">
                <label for="editReviewTitle" style="display: block; font-size: 16px; font-weight: 600; color: #1681C2; margin-bottom: 8px; font-family: 'Schibsted Grotesk', sans-serif;">Review Title</label>
                <input type="text" id="editReviewTitle" name="review_title" class="form-control" required style="font-size: 14px; padding: 8px 12px; border: 1px solid #E6E7E7; border-radius: 6px; width: 100%;">
            </div>

            <div style="margin-bottom: 16px;">
                <label for="editReviewBody" style="display: block; font-size: 16px; font-weight: 600; color: #1681C2; margin-bottom: 8px; font-family: 'Schibsted Grotesk', sans-serif;">Review Body</label>
                <textarea id="editReviewBody" name="review_body" class="form-control" rows="5" required style="font-size: 14px; padding: 8px 12px; border: 1px solid #E6E7E7; border-radius: 6px; width: 100%; resize: vertical;"></textarea>
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                    <input type="checkbox" id="editIsOngoing" name="is_ongoing" style="width: 18px; height: 18px;">
                    <span style="font-size: 14px; color: #131313; font-family: 'Schibsted Grotesk', sans-serif;">Is this experience ongoing?</span>
                </label>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                <div>
                    <label for="editExperienceStart" style="display: block; font-size: 14px; font-weight: 600; color: #1681C2; margin-bottom: 8px; font-family: 'Schibsted Grotesk', sans-serif;">Start Date</label>
                    <input type="date" id="editExperienceStart" name="experience_start" class="form-control" required style="font-size: 14px; padding: 8px 12px; border: 1px solid #E6E7E7; border-radius: 6px; width: 100%;">
                </div>
                <div>
                    <label for="editExperienceEnd" style="display: block; font-size: 14px; font-weight: 600; color: #1681C2; margin-bottom: 8px; font-family: 'Schibsted Grotesk', sans-serif;">End Date</label>
                    <input type="date" id="editExperienceEnd" name="experience_end" class="form-control" style="font-size: 14px; padding: 8px 12px; border: 1px solid #E6E7E7; border-radius: 6px; width: 100%;">
                </div>
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                    <input type="checkbox" id="editFileDispute" name="file_dispute" style="width: 18px; height: 18px;">
                    <span style="font-size: 14px; color: #131313; font-family: 'Schibsted Grotesk', sans-serif;">File a dispute along with this review</span>
                </label>
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                    <input type="checkbox" id="editIsAnonymous" name="is_anonymous" style="width: 18px; height: 18px;">
                    <span style="font-size: 14px; color: #131313; font-family: 'Schibsted Grotesk', sans-serif;">Keep my identity anonymous</span>
                </label>
            </div>

            <div style="display: flex; gap: 12px; justify-content: flex-end;">
                <button type="button" onclick="closeEditModal()" style="padding: 10px 24px; border-radius: 6px; border: 1px solid #E6E7E7; background: #fff; color: #131313; font-size: 14px; font-weight: 600; cursor: pointer; font-family: 'Schibsted Grotesk', sans-serif;">Cancel</button>
                <button type="submit" style="padding: 10px 24px; border-radius: 6px; border: none; background: #1681C2; color: #fff; font-size: 14px; font-weight: 600; cursor: pointer; font-family: 'Schibsted Grotesk', sans-serif;">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
    let currentEditReviewId = null;
    let selectedEditRating = 0;
    const editColorMap = { 0:'#CCCCCC', 1:'#d34343', 2:'#ef8a00', 3:'#e6d12a', 4:'#7fcf3f', 5:'#008f4c' };

    function updateEditStars(rating) {
        document.querySelectorAll('.edit-star').forEach(star => {
            const n = parseInt(star.getAttribute('data-star'), 10);
            const path = star.querySelector('path');
            if (path) path.setAttribute('fill', n <= rating ? editColorMap[rating] : editColorMap[0]);
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Ensure modal is hidden on page load
        const modal = document.getElementById('editReviewModal');
        if (modal) {
            modal.style.display = 'none';
            modal.classList.remove('d-flex');
        }

        // Initialize star rating
        const editStars = document.querySelectorAll('.edit-star');
        if (editStars.length > 0) {
            editStars.forEach(star => {
                star.addEventListener('click', function() {
                    const val = parseInt(this.getAttribute('data-star'), 10);
                    selectedEditRating = val;
                    document.getElementById('editRating').value = val;
                    updateEditStars(selectedEditRating);
                });
                star.addEventListener('mouseenter', function() {
                    const val = parseInt(this.getAttribute('data-star'), 10);
                    updateEditStars(val);
                });
            });

            const starRatingEdit = document.querySelector('.star-rating-edit');
            if (starRatingEdit) {
                starRatingEdit.addEventListener('mouseleave', function() {
                    updateEditStars(selectedEditRating);
                });
            }
        }

        // Initialize ongoing checkbox
        const editIsOngoing = document.getElementById('editIsOngoing');
        if (editIsOngoing) {
            editIsOngoing.addEventListener('change', function() {
                const endDate = document.getElementById('editExperienceEnd');
                if (this.checked) {
                    endDate.value = '';
                    endDate.disabled = true;
                    endDate.required = false;
                } else {
                    endDate.disabled = false;
                    endDate.required = true;
                }
            });
        }
    });

    function editReview(reviewId) {
        currentEditReviewId = reviewId;
        fetch(`/user/reviews/${reviewId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const review = data.review;
                    document.getElementById('editReviewId').value = reviewId;
                    document.getElementById('editReviewTitle').value = review.review_title || '';
                    document.getElementById('editReviewBody').value = review.review_body || '';
                    document.getElementById('editRating').value = review.rating || 0;
                    document.getElementById('editIsOngoing').checked = review.is_ongoing == 1;
                    document.getElementById('editExperienceStart').value = review.experience_start || '';
                    document.getElementById('editExperienceEnd').value = review.experience_end || '';
                    document.getElementById('editFileDispute').checked = review.file_dispute == 1;
                    document.getElementById('editIsAnonymous').checked = review.is_anonymous == 1;
                    
                    selectedEditRating = parseInt(review.rating || 0);
                    updateEditStars(selectedEditRating);
                    
                    const endDate = document.getElementById('editExperienceEnd');
                    if (review.is_ongoing == 1) {
                        endDate.disabled = true;
                        endDate.required = false;
                    } else {
                        endDate.disabled = false;
                        endDate.required = true;
                    }
                    
                    const modal = document.getElementById('editReviewModal');
                    modal.style.display = 'flex';
                    modal.classList.add('d-flex');
                } else {
                    alert('Failed to load review: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to load review');
            });
    }

    function closeEditModal() {
        const modal = document.getElementById('editReviewModal');
        modal.style.display = 'none';
        modal.classList.remove('d-flex');
        currentEditReviewId = null;
        document.getElementById('editReviewForm').reset();
        selectedEditRating = 0;
        updateEditStars(0);
    }

    document.getElementById('editReviewForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        if (!document.getElementById('editRating').value) {
            alert('Please select a rating');
            return;
        }

        const formData = {
            review_id: document.getElementById('editReviewId').value,
            rating: document.getElementById('editRating').value,
            review_title: document.getElementById('editReviewTitle').value,
            review_body: document.getElementById('editReviewBody').value,
            is_ongoing: document.getElementById('editIsOngoing').checked ? 1 : 0,
            experience_start: document.getElementById('editExperienceStart').value,
            experience_end: document.getElementById('editIsOngoing').checked ? null : document.getElementById('editExperienceEnd').value,
            file_dispute: document.getElementById('editFileDispute').checked ? 1 : 0,
            is_anonymous: document.getElementById('editIsAnonymous').checked ? 1 : 0
        };

        fetch('/user/reviews/update', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(formData)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Review updated successfully!');
                closeEditModal();
                location.reload();
            } else {
                alert('Failed to update review: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to update review');
        });
    });

    function deleteReview(reviewId) {
        if (!confirm('Are you sure you want to delete this review? This action cannot be undone.')) {
            return;
        }

        fetch(`/user/reviews/delete/${reviewId}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Review deleted successfully!');
                location.reload();
            } else {
                alert('Failed to delete review: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to delete review');
        });
    }

    function showReviewHistory(reviewId) {
        const modal = document.getElementById('reviewHistoryModal');
        const historyContent = document.getElementById('historyContent');
        
        // Show modal
        modal.style.display = 'flex';
        modal.classList.add('d-flex');
        
        // Show loading spinner
        historyContent.innerHTML = '<div style="text-align: center; padding: 40px;"><div style="display: inline-block; width: 40px; height: 40px; border: 4px solid #f3f3f3; border-top: 4px solid #1681C2; border-radius: 50%; animation: spin 1s linear infinite;"></div><p style="margin-top: 16px; color: #878686; font-size: 14px;">Loading history...</p></div>';
        
        // Fetch history
        fetch(`/user/reviews/${reviewId}/history`, {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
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
            historyContent.innerHTML = '<div style="text-align: center; padding: 40px; color: #D34343;"><p>Failed to load review history. Please try again.</p></div>';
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
        
        if (!modal || !historyContent) {
            console.error('Reply history modal elements not found');
            return;
        }
        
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
        if (!modal) {
            console.error('Reply history modal not found');
            return;
        }
        modal.style.display = 'none';
        modal.classList.remove('d-flex');
    }

</script>

