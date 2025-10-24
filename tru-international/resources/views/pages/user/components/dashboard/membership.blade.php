
<style>
    .gamification-button {
        --tw-text-opacity: 1;
        border-radius: 9999px;
        --tw-bg-opacity: 1;
        background-color: rgb(248 239 221 / var(--tw-bg-opacity));
    }
    .gamification-button-text {
        color: rgb(214 155 41 / var(--tw-text-opacity)) !important;
        font-size: 14px;
        font-style: normal;
        font-weight: 600;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .gamification-next-level-text {
        color: #414141;
        font-size: 12px;
        font-style: normal;
        font-weight: 400;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .gamification-button-border {
        border-left: 1px solid rgb(244 227 193 / var(--tw-bg-opacity));
        height: 75%;
        --tw-bg-opacity: 1;
    }
    .modal-Input:disabled {
        background-color: #f3f3f3;
    }
    .edit-profile-btn {
        background: #ffffff;
        padding: 3px 10px;
        border-radius: 999px;
        box-shadow: rgba(0, 0, 0, 0.05) 0px 0px 0px 1px;
        color: #19283a;
        font-size: 14px;
        font-style: normal;
        font-weight: 600;
        line-height: 20px;
        letter-spacing: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .verification_file {
        padding: 12px 12px;
        background:#F7F7F7;
        text-decoration: none;
        display: flex;
        border-radius: 12px;
        cursor:pointer;
        gap: 12px;
    }
    .file_verification_date {
        color: #19283a;
        font-size: 14px;
        font-style: normal;
        font-weight: 400;
        line-height: 20px;
        letter-spacing: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .verification_file_name {
        color: #19283a;
        font-size: 16px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        letter-spacing: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .verification_file_description {
        color: #19283a;
        font-size: 13px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .verification_file_verified {
        color:#198754;
    }
    .verification_file_declined {
        color: #dc3545;
    }
    @media (max-width: 425px) {
        .verification_file {
            flex-direction: column;
        }
        .verification_img_div {
            margin: auto;
        }
    }
</style>

@if($userInfo->verification_status === 4)
    <div class="Page-Membership-email-div col-12">
        <div>
            <span class="fw-bold">Your verification request was declined due to incomplete requirements.</span> 
            <a id="DeclineDetails" onclick="togglePage('Activity')" style="cursor: pointer;">Click here to resubmit your identity verification request.</a>
        </div>
    </div>
@elseif($userInfo->verification_status === 5)
    <div class="Page-Membership-email-div col-12">
        <div>
            <span class="fw-bold">Your verification request was declined due to inconsistent account information and supporting document information.</span> 
            <a id="DeclineDetails" onclick="togglePage('Activity')" style="cursor: pointer;">Click here to resubmit your identity verification request.</a>
        </div>
    </div>
@elseif($userInfo->verification_status === 6)
    <div class="Page-Membership-email-div col-12">
        <div>
            <span class="fw-bold">Your verification request was declined due to invalid supporting document information.</span> 
            <a id="DeclineDetails" onclick="togglePage('Activity')" style="cursor: pointer;">Click here to resubmit your identity verification request.</a>
        </div>
    </div>
@elseif($userInfo->verification_status === 0)
    <div class="Page-Membership-email-div col-12">
        <div>
            Complete your TRU account information to access your membership benefits. <a id="DeclineDetails" onclick="togglePage('Activity')" style="cursor: pointer;">Click here to update your account details.</a>
        </div>
    </div>
@elseif($userInfo->verification_status === 1)
    <div class="Page-Membership-email-div col-12">
        <div>
            <span class="fw-bold">Your account is not yet fully verified.</span>
            <a id="DeclineDetails" onclick="togglePage('Activity')" style="cursor: pointer;">Click here</a> to proceed with the Identity Verification procedures to enjoy all TRU membership benefits.
        </div>
    </div>
@elseif($userInfo->verification_status === 2)
    <div class="Page-Membership-email-div col-12">
        <div>
            <span class="fw-bold">Your verification request is currently under review.</span>
            You shall receive your verification result within 24 to 48 business hours.
        </div>
    </div>
@endif
@php
    $membershipData = [
        1 => ['color' => '#eee', 'border' => '1px solid #c2c2c2', 'text' => 'Free'],
        2 => ['color' => '#ffe2a6', 'border' => '1px solid #dab05d', 'text' => 'Standard'],
        3 => ['color' => '#a2deff', 'border' => '1px solid #3b89b5', 'text' => 'Prime'],
        4 => ['color' => '#acf7a1', 'border' => '1px solid #3ec32b', 'text' => 'Pro'],
    ];
    $membershipType = $user->membership_type;
    $color = $membershipData[$membershipType]['color'] ?? '#fff'; // Default color
    $border = $membershipData[$membershipType]['border'] ?? 'none'; // Default border
    $text = $membershipData[$membershipType]['text'] ?? 'Unknown'; // Default text
@endphp
<div class="user-info-title">Membership Status</div>
<div class="d-flex mb-3">
    <a class="d-flex px-3 py-1" style="text-decoration: none; border-radius: 999px; background: {{ $color }}; border: {{ $border }};">
        <div class="my-auto gamification-button-text">{{ $text }}</div>
    </a>
    @if(in_array($membershipType, [2, 3, 4]))
        <button id="manageSubscriptionBtn" class="btn btn-outline-primary ms-3" style="font-family: 'Schibsted Grotesk', sans-serif; font-optical-sizing: auto;">
            Manage Subscription
        </button>
    @endif
</div>
@if(in_array($membershipType, [2, 3, 4]) && $user->membership_end)
<div class="user-info-title">Subscription Expires</div>
<div class="d-flex mb-3">
    <div class="user-info-description">
        {{ \Carbon\Carbon::parse($user->membership_end)->format('F j, Y') }}
        @if(\Carbon\Carbon::parse($user->membership_end)->isFuture())
            <span class="text-muted">({{ \Carbon\Carbon::parse($user->membership_end)->diffForHumans() }})</span>
        @else
            <span class="text-danger">(Expired)</span>
        @endif
    </div>
</div>
@endif
<div class="user-info-title">Gamification</div>
<div class="d-flex mb-2">
    <a href="https://communitrade.tradersunited.org/leaderboard/" class="d-flex gamification-button px-3 py-1" style="text-decoration: none;">
        <div class="my-auto me-2">
            🏆
        </div>
       <div class="my-auto gamification-button-text">
            {{ $comunitradeGamification[0]['current_level'] }}
       </div> 
       <div class="my-auto gamification-button-border mx-3"></div>
       <div class="my-auto gamification-button-text">
            {{ $comunitradeGamification[0]['current_level_name'] }}
       </div>
    </a>
</div>
<div class="d-flex">
    <div class="gamification-next-level-text me-1">{{ $comunitradeGamification[0]['points_to_next_level'] }} points to level up</div>
</div>
<hr>
@php
    // Assuming $communityInfo is available and contains the profile fields
    $visibleFields = $communityInfo['profile_fields']['visible'];
    $titles = ['Bio', 'Header', 'Trading Experience'];
@endphp
@foreach($titles as $index => $title)
    {{-- Check if the visible field is available and has a display value --}}
    @if(isset($visibleFields[$index]['community_member_profile_field']['display_value']) && !empty($visibleFields[$index]['community_member_profile_field']['display_value']))
        <div class="mb-3">
            <div class="user-info-title">{{ $title }}</div>
            <div class="user-info-description" id="{{ strtolower(str_replace(' ', '-', $title)) }}-info">
                {{-- Check if display_value is an array --}}
                @if(is_array($visibleFields[$index]['community_member_profile_field']['display_value']))
                    {{ implode(', ', $visibleFields[$index]['community_member_profile_field']['display_value']) }}
                @else
                    {{ $visibleFields[$index]['community_member_profile_field']['display_value'] }}
                @endif
            </div>
        </div>
    @endif
@endforeach
<hr>
@if($userInfo->verification_status != 0)

<div class="mb-3">
    <div class="user-info-title">Full Name</div>
    <div class="d-flex mb-3">
        <div class="user-info-description">{{ $userInfo->first_name }} {{ $userInfo->middle_name }} {{ $userInfo->last_name }}</div>
    </div>
    <div class="user-info-title">Email Address</div>
    <div class="d-flex mb-3">
        <div class="user-info-description">@ {{ $user->email }}</div>
    </div>
    <div class="user-info-title">Birthday</div>
    <div class="d-flex mb-3">
        <div class="user-info-description">
            {{ \Carbon\Carbon::parse($userInfo->birth_date)->format('F j, Y') }}
        </div>
    </div>
    <div class="user-info-title">Phone Number</div>
    <div class="d-flex mb-3">
        <div class="user-info-description">{{ $userInfo->phone_number }}</div>
    </div>
    <div class="user-info-title">Address</div>
    <div class="d-flex mb-3">
        <div class="user-info-description">
            @if($userInfo->address_line_1)
                {{ $userInfo->address_line_1 }}@if($userInfo->state || $userInfo->city || $userInfo->zip_code || $userInfo->country), @endif
            @endif
            @if($userInfo->state)
                {{ $userInfo->state }}@if($userInfo->city || $userInfo->zip_code || $userInfo->country), @endif
            @endif
            @if($userInfo->city)
                {{ $userInfo->city }}@if($userInfo->zip_code || $userInfo->country), @endif
            @endif
            @if($userInfo->zip_code)
                {{ $userInfo->zip_code }}@if($userInfo->country), @endif
            @endif
            @if($userInfo->country)
                {{ $userInfo->country }}
            @endif
        </div>
    </div>
</div>
<div class="d-flex mb-3">
    <button id="UpdateProfile" class="btn edit-profile-btn ms-auto">
        Edit Personal Information
    </button>
</div>  

@if(!empty($verificationFileGrouped) && count($verificationFileGrouped))
<hr>

<div class="mb-3">
    <div class="user-info-title">Identity Verification Files</div>
    <div>
        @foreach($verificationFileGrouped as $uploadDate => $files)
        <div class="file_verification_date mb-3">{{ \Carbon\Carbon::parse($uploadDate)->format('F j, Y') }}</div>
        @foreach($files as $verificationFiles)
            <div class="verification_file_div mb-3">
                <a href="/user/verification/?file={{ $verificationFiles->file_name }}" class="verification_file" target="_blank">
                    <div class="verification_img_div my-auto">
                        @if($verificationFiles->file_name)
                            @php
                                $fileExtension = pathinfo($verificationFiles->file_name, PATHINFO_EXTENSION);
                            @endphp

                            @if(in_array($fileExtension, ['png', 'jpg', 'jpeg', 'svg']))
                                <svg width="75" height="75" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512" xml:space="preserve" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <polygon style="fill:#CEE8FA;" points="39.171,192.008 39.171,187.217 209.852,14.876 209.852,192.008 "></polygon> <g> <path style="fill:#19283a;" d="M472.829,512H39.171c-8.214,0-14.876-6.66-14.876-14.876V286.686 c0-8.216,6.661-14.876,14.876-14.876s14.876,6.66,14.876,14.876v195.562h403.905V291.073c0-8.216,6.661-14.876,14.876-14.876 c8.214,0,14.876,6.66,14.876,14.876v206.051C487.705,505.34,481.043,512,472.829,512z"></path> <path style="fill:#19283a;" d="M472.829,0H209.852c-0.181,0-0.36,0.021-0.541,0.027c-0.168,0.006-0.333,0.013-0.501,0.025 c-0.643,0.045-1.281,0.118-1.907,0.244c-0.012,0.003-0.024,0.007-0.037,0.009c-0.619,0.126-1.224,0.305-1.819,0.509 c-0.155,0.054-0.308,0.109-0.461,0.167c-0.586,0.222-1.162,0.469-1.717,0.763c-0.018,0.009-0.037,0.016-0.055,0.025 c-0.57,0.306-1.113,0.662-1.641,1.043c-0.132,0.095-0.263,0.193-0.393,0.293c-0.524,0.403-1.031,0.829-1.499,1.303L28.602,176.748 c-0.35,0.353-0.678,0.723-0.989,1.105c-0.201,0.247-0.376,0.504-0.558,0.76c-0.098,0.138-0.207,0.271-0.3,0.414 c-0.211,0.32-0.397,0.649-0.582,0.98c-0.049,0.089-0.107,0.174-0.155,0.265c-0.181,0.342-0.339,0.693-0.491,1.046 c-0.039,0.089-0.085,0.176-0.122,0.265c-0.138,0.336-0.253,0.68-0.364,1.023c-0.037,0.116-0.085,0.229-0.119,0.347 c-0.094,0.317-0.167,0.638-0.24,0.959c-0.034,0.152-0.079,0.301-0.109,0.454c-0.058,0.298-0.094,0.598-0.134,0.898 c-0.024,0.18-0.058,0.359-0.074,0.539c-0.028,0.298-0.034,0.597-0.045,0.896c-0.006,0.173-0.025,0.344-0.025,0.518v4.792 c0,8.216,6.661,14.876,14.876,14.876h170.681c8.215,0,14.876-6.66,14.876-14.876V29.752h233.223v159.912 c0,8.216,6.661,14.876,14.876,14.876c8.214,0,14.876-6.66,14.876-14.876V14.876C487.705,6.66,481.043,0,472.829,0z M70.095,177.132 L194.976,51.038v126.094H70.095z"></path> </g> <polygon style="fill:#CEE8FA;" points="302.594,433.878 199.468,270.143 111.226,433.878 "></polygon> <path style="fill:#19283a;" d="M413.913,426.905l-71.439-134.633c-2.535-4.778-7.466-7.805-12.874-7.902 c-5.349-0.067-10.444,2.751-13.149,7.436l-18.254,31.619c-4.109,7.115-1.671,16.213,5.445,20.321 c7.118,4.109,16.215,1.669,20.321-5.445l4.823-8.354l47.255,89.055h-65.232l-98.751-156.786c-2.819-4.475-7.777-7.108-13.092-6.94 c-5.287,0.178-10.081,3.152-12.591,7.81L98.132,426.82c-2.484,4.61-2.362,10.187,0.323,14.684c2.685,4.496,7.535,7.251,12.772,7.251 h142.58h48.789h98.178c5.22,0,10.058-2.736,12.747-7.209C416.211,437.071,416.361,431.515,413.913,426.905z M253.806,419.002 H136.143l64.325-119.359l75.177,119.359H253.806z"></path> <circle style="fill:#CEE8FA;" cx="327.285" cy="189.668" r="51.908"></circle> <path style="fill:#19283a;" d="M327.29,256.448c-36.825,0-66.784-29.959-66.784-66.784s29.959-66.786,66.784-66.786 s66.785,29.96,66.785,66.786S364.115,256.448,327.29,256.448z M327.29,152.632c-20.42,0-37.032,16.612-37.032,37.034 c0,20.42,16.612,37.032,37.032,37.032c20.42,0,37.034-16.612,37.034-37.032C364.322,169.244,347.709,152.632,327.29,152.632z"></path> </g></svg>
                            @elseif($fileExtension == 'pdf')
                                <svg width="75" height="75" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512" xml:space="preserve" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path style="fill:#19283a;" d="M437.456,512H21.212c-8.166,0-14.786-6.621-14.786-14.786V256.915c0-8.165,6.62-14.786,14.786-14.786 s14.786,6.621,14.786,14.786v225.512h386.671v-32.939c0-8.165,6.62-14.786,14.786-14.786s14.786,6.621,14.786,14.786v47.725 C452.242,505.379,445.622,512,437.456,512z"></path> <g> <polygon style="fill:#CEE8FA;" points="21.212,177.092 21.212,172.3 176.068,14.786 176.068,177.092 "></polygon> <rect x="196.524" y="219.426" style="fill:#CEE8FA;" width="294.274" height="163.712"></rect> </g> <g> <path style="fill:#19283a;" d="M490.791,204.634h-38.549V14.786c0-8.165-6.62-14.786-14.786-14.786H176.068 c-0.067,0-0.132,0.009-0.198,0.01c-0.359,0.004-0.717,0.022-1.075,0.053c-0.12,0.01-0.241,0.021-0.361,0.034 c-0.41,0.046-0.816,0.105-1.22,0.185c-0.031,0.006-0.061,0.009-0.092,0.015c-0.432,0.089-0.858,0.2-1.28,0.325 c-0.111,0.033-0.22,0.071-0.33,0.106c-0.322,0.105-0.642,0.22-0.958,0.347c-0.108,0.044-0.217,0.086-0.324,0.132 c-0.807,0.346-1.585,0.766-2.326,1.257c-0.102,0.067-0.2,0.139-0.3,0.207c-0.274,0.191-0.541,0.392-0.803,0.603 c-0.099,0.08-0.198,0.157-0.294,0.24c-0.339,0.287-0.67,0.586-0.985,0.906L10.668,161.935c-0.346,0.352-0.671,0.719-0.977,1.1 c-0.182,0.226-0.342,0.463-0.509,0.696c-0.112,0.157-0.234,0.309-0.34,0.47c-0.194,0.294-0.364,0.599-0.534,0.903 c-0.062,0.112-0.133,0.219-0.192,0.333c-0.166,0.315-0.308,0.639-0.449,0.963c-0.05,0.114-0.108,0.225-0.155,0.34 c-0.126,0.312-0.231,0.628-0.336,0.946c-0.046,0.139-0.099,0.274-0.14,0.413c-0.087,0.294-0.152,0.591-0.22,0.889 c-0.04,0.172-0.087,0.34-0.121,0.515c-0.053,0.274-0.084,0.55-0.121,0.825c-0.027,0.201-0.062,0.399-0.081,0.6 c-0.025,0.268-0.03,0.535-0.04,0.801c-0.007,0.191-0.028,0.38-0.028,0.571v4.792c0,8.165,6.62,14.786,14.786,14.786h154.855 c8.166,0,14.786-6.621,14.786-14.786V29.572h231.816v175.062H196.518c-8.166,0-14.786,6.621-14.786,14.786v163.705 c0,8.165,6.62,14.786,14.786,14.786h294.272c8.166,0,14.786-6.621,14.786-14.786V219.421 C505.577,211.256,498.957,204.634,490.791,204.634z M51.772,162.308l47.938-48.76l61.571-62.63v111.39L51.772,162.308 L51.772,162.308z M476.005,368.339h-264.7V234.207h264.7V368.339z"></path> <path style="fill:#19283a;" d="M246.08,260.736c0-3.2,2.925-6.015,7.375-6.015h26.322c16.785,0,30.008,7.934,30.008,29.433v0.64 c0,21.499-13.733,29.689-31.28,29.689h-12.589v27.641c0,4.096-4.959,6.142-9.919,6.142s-9.919-2.048-9.919-6.142L246.08,260.736 L246.08,260.736z M265.916,272.124v27.002h12.589c7.121,0,11.444-4.096,11.444-12.797v-1.406c0-8.703-4.323-12.797-11.444-12.797 h-12.589V272.124z"></path> <path style="fill:#19283a;" d="M349.586,254.721c17.548,0,31.282,8.19,31.282,30.202v33.145c0,22.011-13.733,30.201-31.282,30.201 h-22.507c-5.214,0-8.647-2.815-8.647-6.014v-81.518c0-3.2,3.433-6.015,8.647-6.015h22.507V254.721z M338.269,272.124v58.739h11.317 c7.121,0,11.444-4.096,11.444-12.796v-33.145c0-8.703-4.323-12.797-11.444-12.797h-11.317V272.124z"></path> <path style="fill:#19283a;" d="M393.458,260.863c0-4.096,4.323-6.142,8.647-6.142h44.125c4.196,0,5.977,4.479,5.977,8.574 c0,4.735-2.162,8.83-5.977,8.83h-32.935v21.628h19.201c3.815,0,5.977,3.711,5.977,7.806c0,3.456-1.78,7.55-5.977,7.55h-19.201 v33.016c0,4.096-4.959,6.142-9.919,6.142c-4.959,0-9.919-2.048-9.919-6.142V260.863z"></path> </g> </g></svg>
                            @elseif($fileExtension == 'docx')
                                <svg width="75" height="75" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512" xml:space="preserve" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path style="fill:#19283a;" d="M438.558,512H19.786c-8.214,0-14.876-6.66-14.876-14.876V256.916c0-8.216,6.661-14.876,14.876-14.876 s14.876,6.66,14.876,14.876v225.332h389.021v-32.833c0-8.216,6.661-14.876,14.876-14.876c8.214,0,14.876,6.66,14.876,14.876v47.709 C453.434,505.34,446.773,512,438.558,512z"></path> <g> <polygon style="fill:#CEE8FA;" points="19.786,177.122 19.786,172.332 175.581,14.876 175.581,177.122 "></polygon> <rect x="196.155" y="219.435" style="fill:#CEE8FA;" width="296.061" height="163.65"></rect> </g> <g> <path style="fill:#19283a;" d="M492.216,204.559h-38.782V14.876C453.434,6.66,446.773,0,438.558,0H175.581 c-0.18,0-0.359,0.021-0.537,0.027c-0.171,0.006-0.341,0.013-0.51,0.025c-0.641,0.046-1.279,0.118-1.904,0.244 c-0.013,0.003-0.025,0.007-0.039,0.01c-0.62,0.126-1.224,0.306-1.821,0.51c-0.153,0.052-0.305,0.107-0.457,0.165 c-0.589,0.223-1.169,0.472-1.727,0.769c-0.015,0.007-0.03,0.013-0.045,0.021c-0.571,0.306-1.114,0.663-1.642,1.044 c-0.132,0.095-0.263,0.193-0.394,0.295c-0.522,0.403-1.029,0.829-1.499,1.303L9.21,161.868c-0.35,0.353-0.678,0.721-0.988,1.104 c-0.207,0.254-0.388,0.521-0.576,0.784c-0.092,0.131-0.195,0.256-0.283,0.388c-0.213,0.323-0.403,0.656-0.588,0.991 c-0.048,0.085-0.103,0.167-0.147,0.253c-0.181,0.344-0.339,0.695-0.491,1.047c-0.039,0.089-0.085,0.174-0.12,0.263 c-0.138,0.338-0.253,0.68-0.364,1.025c-0.037,0.116-0.083,0.229-0.119,0.345c-0.094,0.315-0.165,0.634-0.238,0.954 c-0.036,0.155-0.08,0.305-0.11,0.461c-0.057,0.292-0.091,0.586-0.131,0.881c-0.025,0.186-0.06,0.37-0.077,0.558 c-0.027,0.286-0.031,0.573-0.043,0.86c-0.006,0.183-0.027,0.364-0.027,0.547v4.792c0,8.216,6.661,14.876,14.876,14.876H175.58 c8.214,0,14.876-6.66,14.876-14.876V29.752h233.226v174.807H196.156c-8.214,0-14.876,6.66-14.876,14.876v163.644 c0,8.216,6.661,14.876,14.876,14.876h296.059c8.215,0,14.876-6.66,14.876-14.876V219.435 C507.092,211.219,500.43,204.559,492.216,204.559z M160.705,162.246H50.692l56.297-56.896l53.718-54.29v111.186H160.705z M477.34,368.203H211.032V234.311H477.34V368.203z"></path> <path style="fill:#19283a;" d="M274.984,253.911c17.246,0,30.74,7.997,30.74,29.49v32.364c0,21.493-13.494,29.49-30.74,29.49 h-22.116c-5.123,0-8.497-2.749-8.497-5.873v-79.598c0-3.124,3.374-5.873,8.497-5.873L274.984,253.911L274.984,253.911z M263.863,270.906v57.356h11.121c6.998,0,11.248-3.999,11.248-12.496v-32.364c0-8.497-4.249-12.496-11.248-12.496H263.863z"></path> <path style="fill:#19283a;" d="M317.093,316.515v-33.114c0-21.493,13.37-29.49,30.615-29.49c17.244,0,30.74,7.997,30.74,29.49 v33.114c0,21.493-13.495,29.49-30.74,29.49C330.464,346.005,317.093,338.008,317.093,316.515z M358.956,283.401 c0-8.622-4.249-12.496-11.248-12.496c-6.999,0-11.121,3.874-11.121,12.496v33.114c0,8.622,4.122,12.496,11.121,12.496 c6.999,0,11.248-3.874,11.248-12.496V283.401z"></path> <path style="fill:#19283a;" d="M420.683,270.906c-7.123,0-11.246,3.999-11.246,12.496v33.114c0,8.497,4.122,12.496,11.371,12.496 c9.998,0,10.623-7.622,10.998-12.496c0.375-4.623,4.622-5.873,9.622-5.873c6.748,0,9.872,1.749,9.872,9.247 c0,16.619-13.495,26.116-31.364,26.116c-16.369,0-29.99-7.997-29.99-29.49v-33.114c0-21.493,13.62-29.49,29.99-29.49 c17.869,0,31.364,8.997,31.364,24.867c0,7.497-3.124,9.247-9.747,9.247c-5.248,0-9.497-1.375-9.747-5.873 C431.681,278.903,431.306,270.906,420.683,270.906z"></path> </g> </g></svg>
                            @endif
                        @endif
                    </div>
                    <div class="w-100 h-100 my-auto">
                        <div class="verification_file_name">
                            {{ $verificationFiles->original_file_name }}
                        </div>
                        <div class="verification_file_description">
                            File Type: 
                            @if($verificationFiles->file_type == 1)
                                National ID card
                            @elseif($verificationFiles->file_type == 2)
                                Passport
                            @elseif($verificationFiles->file_type == 3)
                                Residence permit
                            @elseif($verificationFiles->file_type == 4)
                                Driving licence
                            @elseif($verificationFiles->file_type == 5)
                                Other
                            @else
                                Unknown
                            @endif
                        </div>
                        <div class="verification_file_description">
                            File Side: 
                            @if($verificationFiles->file_side == 0)
                                Front
                            @elseif($verificationFiles->file_side == 1)
                                Back
                            @elseif($verificationFiles->file_side == 2)
                                Selfie
                            @endif
                        </div>
                        <div class="verification_file_description">
                            File Status: 
                            <span class="
                                @if($verificationFiles->verification_status == 0)
                                    pending-status
                                @elseif($verificationFiles->verification_status == 1)
                                    verification_file_declined
                                @elseif($verificationFiles->verification_status == 2)
                                    verification_file_verified
                                @else
                                    unknown-status
                                @endif
                            ">
                                @if($verificationFiles->verification_status == 0)
                                    Pending
                                @elseif($verificationFiles->verification_status == 1)
                                    Declined
                                @elseif($verificationFiles->verification_status == 2)
                                    Verified
                                @else
                                    Unknown
                                @endif
                            </span>
                        </div>
                        @if($verificationFiles->comments)
                            <div class="verification_file_description">
                                Comment: {{$verificationFiles->comments}}
                            </div>
                        @endif
                    </div>
                </a>
            </div>
        @endforeach
    @endforeach
    </div>
</div>
@endif

<div class="modal fade" id="staticBackdrop-232" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title" id="staticBackdropLabel">Account Details</h1>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <div class="Input-title">Personal Information</div>
                    <div class="input-form m-3">
                        <label for="first_name" class="modal-Input-title mb-2">First Name</label>
                        <input type="text" class="modal-Input" id="first_name" name="first_name" placeholder="First Name" value="{{ $userInfo->first_name }}" @if($userInfo->verification_status !== 0) disabled @endif>
                        <div class="invalid-feedback">
                            First name is Required.
                        </div>
                    </div>
                    <div class="input-form m-3">
                        <label for="middle_name" class="modal-Input-title mb-2">Middle Name</label>
                        <input type="text" class="modal-Input" id="middle_name" name="middle_name" placeholder="Middle Name" value="{{ $userInfo->middle_name }}" @if($userInfo->verification_status !== 0) disabled @endif>
                        <div class="invalid-feedback">
                            Middle name is Required.
                        </div>
                    </div>
                    <div class="input-form m-3">
                        <label for="last_name" class="modal-Input-title mb-2">Last Name</label>
                        <input type="text" class="modal-Input" id="last_name" name="last_name" placeholder="Last Name" value="{{ $userInfo->last_name }}" @if($userInfo->verification_status !== 0) disabled @endif>
                        <div class="invalid-feedback">
                        Last name is Required.
                        </div>
                    </div>
                    <div class="input-form m-3">
                        <label for="birth_date" class="modal-Input-title mb-2">Birthday</label>
                        <input type="date"  class="modal-Input" id="birth_date" name="birth_date" max="YYYY-MM-DD" value="{{ $userInfo->birth_date }}" @if($userInfo->verification_status !== 0) disabled @endif>
                        <div class="invalid-feedback">
                        Birthday is Required.
                        </div>
                    </div>
                    <div class="input-form m-3" id="phone_div">
                        <label for="phone" class="modal-Input-title mb-2">Phone Number</label>
                        <input type="tel" class="modal-Input d-block" id="phone" name="phone" value="{{ $userInfo->phone_number }}">
                        <div class="invalid-feedback phone-validation-feedback">
                        Phone number is Required.
                        </div>
                    </div>
                </div>
                <div>
                    <div class="Input-title">Address Details</div>
                    <div class="input-form m-3">
                        <label for="country" class="modal-Input-title mb-2">Country</label>
                        <select class="form-select modal-Input" id="address-country" name="address-country"></select>
                        <div class="invalid-feedback">
                        Country is Required.
                        </div>
                    </div>
                    <div class="input-form m-3">
                        <label for="address_line_1" class="modal-Input-title mb-2">Address Line 1</label>
                        <input type="text" class="modal-Input" id="address_line_1" name="address_line_1" placeholder="Address Line 1" value="{{ $userInfo->address_line_1 }}">
                        <div class="invalid-feedback">
                        Address is Required.
                        </div>
                    </div>
                    <div class="input-form m-3">
                        <label for="city" class="modal-Input-title mb-2">City</label>
                        <input type="text" class="modal-Input" id="city" name="city" placeholder="City" value="{{ $userInfo->city }}">
                        <div class="invalid-feedback">
                        City is Required.
                        </div>
                    </div>
                    <div class="input-form m-3">
                        <label for="state" class="modal-Input-title mb-2">State / Region</label>
                        <input type="text" class="modal-Input" id="state" name="state" placeholder="State / Region" value="{{ $userInfo->state }}">
                        <div class="invalid-feedback">
                        State is Required.
                        </div>
                    </div>
                    <div class="input-form m-3">
                        <label for="zip_code" class="modal-Input-title mb-2">Zip Code</label>
                        <input type="text" class="modal-Input" id="zip_code" name="zip_code" placeholder="Zip Code" value="{{ $userInfo->zip_code }}">
                        <div class="invalid-feedback">
                        Zip code is Required.
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer" style="border-top: 1px solid #E4E7EB;">
                <button type="button" class="btn Update-information-btn">Save Changes</button>
            </div>
        </div>
    </div>
</div>
@endif

<script>
    var verificationStatus = {{ $userInfo->verification_status }};
    if (verificationStatus === 4 || verificationStatus === 5 || verificationStatus === 6) {
        document.getElementById('DeclineDetails').addEventListener('click', function() {
            var myModal_1 = new bootstrap.Modal(document.getElementById('staticBackdrop_3'));
            myModal_1.show();
        });
    } else if(verificationStatus === 0) {
        document.getElementById('DeclineDetails').addEventListener('click', function() {
            var myModal_2 = new bootstrap.Modal(document.getElementById('staticBackdrop'));
            myModal_2.show();

        });
    } else {
        document.getElementById('DeclineDetails').addEventListener('click', function() {
            var myModal_2 = new bootstrap.Modal(document.getElementById('staticBackdrop_1'));
            myModal_2.show();

        });
    }
</script>
<script>
    document.getElementById('UpdateProfile').addEventListener('click', function() {
        var myModal_232 = new bootstrap.Modal(document.getElementById('staticBackdrop-232'));
        myModal_232.show();
    });
</script>
<script>
    // Manage Subscription Button
    document.addEventListener('DOMContentLoaded', function() {
        const manageSubscriptionBtn = document.getElementById('manageSubscriptionBtn');
        
        if (manageSubscriptionBtn) {
            manageSubscriptionBtn.addEventListener('click', function() {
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