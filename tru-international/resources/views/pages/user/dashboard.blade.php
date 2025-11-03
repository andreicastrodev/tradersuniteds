@extends('header.user_header')

@section('content')
<style>
    .main {
        position: relative;
    }
    .Page-header {
    min-height: 252.4px;
    width: 100%;
    background-color: #fff;
    display: flex;
    flex-direction: column;
    border-radius: 5px 5px 0px 0px;
    box-shadow: rgba(0, 0, 0, 0.05) 0px 0px 0px 1px;
    }
    .Page-Nav {
        height: 40px;
        padding-left: 5px;
        padding-right: 5px;
    }
    .Page-Membership,
    .Page-Activity {
        padding: 10px 0px;
        text-align: center;
        color: #414141;
        font-size: 14px;
        font-style: normal;
        font-weight: 600;
        line-height: normal; 
        letter-spacing: 0.4px;
        cursor: pointer;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .Page-link:hover {
        background-color: rgba(15, 20, 25, 0.1);
    }
    .active-page-link {
        transition: 0.3s ease-in-out;
        border-bottom: 5px solid #1681C2;
    }
    .Page-loader-body {
        padding: 20px 24px ;
        height: calc(100vh - 268.4px);
        overflow-y: auto;
        background: #fff;
        border-radius: 0px 0px 5px 5px;
        box-shadow: rgba(0, 0, 0, 0.05) 0px 0px 0px 1px;
    }
    .Page-Membership-body,
    .Page-Activity-body {
        padding: 16px 12px ;
        height: calc(100vh - 268.4px);
        overflow-y: auto;
        display: none;
        background: #fff;
        border-radius: 0px 0px 5px 5px;
        box-shadow: rgba(0, 0, 0, 0.05) 0px 0px 0px 1px;

    }
    .user-name-profile {
        color: #414141;
        font-size: 18px;
        font-style: normal;
        font-weight: 600;
        line-height: 24px; 
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .user-id-profile {
        color: #19283a;
        font-size: 14px;
        font-style: normal;
        font-weight: 400;
        line-height: 24px; 
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;  
    }
    .user-info-title {
        color: #19283a;
        font-size: 14px;
        font-style: normal;
        font-weight: 700;
        line-height: 24px; 
        letter-spacing: 0.28px;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .user-info-description {
        color: #19283a;
        font-size: 12px;
        font-style: normal;
        font-weight: 400;
        line-height: 20px; 
        letter-spacing: normal;

        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .dashboard_header {
        display: flex;
        flex-direction: column;
        margin-top: 12px;
    }
    .communitrade_img {
        width: 96px;
        height: 96px;
        overflow: hidden;
        border-radius: 50%;
        box-shadow: rgba(0, 0, 0, 0.05) 0px 0px 0px 1px;
        margin-bottom: 12px;
    }
    .tag-name {
        width: auto;
        height: 22.4px;
        color: #131313;
        padding: 2.7px 10px;
        border-radius: 10px;
        text-align: center;
        font-size: 12px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    @media (max-width: 992px) {
        .Page-Membership-body, .Page-Activity-body {
            height: calc(100vh - 325px);
            max-height: 100vh;
            
        }
        .main {
            height: 100%;

        }
    }
    @media (max-width: 500px) {
        .Page-Membership, .Page-Activity {
            font-size: 10px;
        }
    }
    .swal2-footer {
        color: #414141;
        font-size: 14px !important;
        font-style: normal;
        font-weight: 400;
        line-height: 24px;
        letter-spacing: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .Page-transaction-notification-div {
        border-radius: 12px;
        background: #F3F3F3;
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
</style>

<div class="alert-pop-up d-flex">
    <div class="d-flex alert-pop-up-btn">
        <span class="my-auto">
            <svg id="loading-circle" width="18" height="18" viewBox="0 0 18 18">
                <circle class="text-lightest" opacity="0.5" stroke-width="1.75" stroke="currentColor" fill="transparent" r="8.125" cx="9" cy="9"></circle>
                <circle class="text-light !text-circle-button" stroke-width="1.75" stroke-dasharray="51.050880620834135" stroke-dashoffset="51.050880620834135" stroke-linecap="round" transform="rotate(-90 9 9)" stroke="currentColor" fill="transparent" r="8.125" cx="9" cy="9"></circle>
            </svg>
            <svg fill="#000000" width="20" height="20" viewBox="0 0 24 24" id="check-mark-circle" data-name="Flat Color" xmlns="http://www.w3.org/2000/svg" class="icon flat-color">
                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                <g id="SVGRepo_iconCarrier">
                    <circle id="primary" cx="12" cy="12" r="10" style="fill: #ffffff;"></circle>
                    <path id="secondary" d="M11,15.5a1,1,0,0,1-.71-.29l-3-3a1,1,0,1,1,1.42-1.42L11,13.09l4.29-4.3a1,1,0,0,1,1.42,1.42l-5,5A1,1,0,0,1,11,15.5Z" style="fill: #2B2E33;"></path>
                </g>
            </svg>
        </span>
        <span class="my-auto ms-2 alert-pop-up-txt"></span>
    </div>
</div>

<div class="Page-header">
    <div class="dashboard_header">
        <div class="communitrade_img mx-auto">
            @if(!empty($communityInfo['avatar_url']))
                <img class="w-100" src="{{ !empty($communityInfo['avatar_url']) ? 'https://communitrade.tradersunited.org/' . $communityInfo['avatar_url'] : asset('assets/images/user/user/default_person.webp') }}" alt="">
            @else
                <img class="w-100" src="{{ asset('assets/images/user/user/default_person.webp') }}" alt="Default Avatar">
            @endif
        </div>
        <div>
            <div class="user-name-profile text-center">{{ $communityInfo['first_name'] }} {{ $communityInfo['last_name'] }}</div>
            <div class="user-id-profile text-center">TRU ID: {{ $user_id }}</div>
        </div>
        <div class="container-communitrade-member-tags d-flex justify-content-center" style="flex-wrap: wrap;">
        @foreach ($communityInfo['member_tags'] as $tag)
            @php
                // Determine text color based on background color
                $textColor = $tag['color'] === '#ffffff' ? '#414141' : '#ffffff'; // Assuming you want white text for any color other than white
            @endphp
            <div id="{{ $tag['id'] }}" class="m-2 communitrade-member-tag d-flex" style="background: {{ $tag['color'] }}; padding: 3px 10px; border-radius: 999px; box-shadow: rgba(0, 0, 0, 0.05) 0px 0px 0px 1px;">
                <div class="tag-image d-flex">
                    @if ($tag['custom_emoji_url'])
                        <img class="my-auto" src="{{ $tag['custom_emoji_url'] }}" alt="" width="14">
                    @else
                        <img class="my-auto" src="default-image-url.png" alt="" width="14">
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>

    <div class="Page-Nav row mt-auto">
        <div class="col-6">
            <div class="Page-link Page-Membership" onclick="togglePage('Membership')">Membership</div>
        </div>
        <div class="col-6">
            <div class="Page-link Page-Activity" onclick="togglePage('Activity')">Verification</div>
        </div>
    </div>
</div>

<div class="Page-Body m-auto">
    <div class="Page-loader-body">
        @include('pages.user.components.loader')
    </div>  
    <div class="Page-Membership-body">
        @include('pages.user.components.dashboard.membership')
    </div>  

    <div class="Page-Activity-body">
        @include('pages.user.components.dashboard.verification')
    </div>
</div>


<script>
    window.onload = function() {
        // Check for tab parameter in URL (e.g., ?tab=Membership)
        const urlParams = new URLSearchParams(window.location.search);
        const tabParam = urlParams.get('tab');
        
        let pageToShow = 'Membership'; // Default to Membership
        
        if (tabParam && isValidPage(tabParam)) {
            pageToShow = tabParam;
        } else {
            const currentPage = localStorage.getItem('currentPage');
            if (currentPage && isValidPage(currentPage)) {
                pageToShow = currentPage;
            }
        }
        
        togglePage(pageToShow);
        
        // Show success message if present
        @if(session('success'))
            showSuccessMessage('{{ session('success') }}');
        @endif
    };
    
    function isValidPage(pageName) {
        const validPages = ['Membership', 'Activity'];
        return validPages.includes(pageName);
    }
    
    function togglePage(pageName) {
        const pageLinks = document.querySelectorAll('.Page-link');
        pageLinks.forEach(link => {
            link.classList.remove('active-page-link');
        });
        document.querySelector('.Page-' + pageName).classList.add('active-page-link');
        const pageBodies = document.querySelectorAll('.Page-Body > div');
        pageBodies.forEach(body => {
            body.style.display = 'none';
        });
        document.querySelector('.Page-' + pageName + '-body').style.display = 'block';
        localStorage.setItem('currentPage', pageName);
    }
    
    function showSuccessMessage(message) {
        const alertPopUp = document.querySelector('.alert-pop-up');
        const alertPopUpBtn = document.querySelector('.alert-pop-up-btn');
        const alertPopUpTxt = document.querySelector('.alert-pop-up-txt');
        
        if (alertPopUp && alertPopUpBtn && alertPopUpTxt) {
            // Show check mark, hide loading circle
            const loadingCircle = document.getElementById('loading-circle');
            const checkMark = document.getElementById('check-mark-circle');
            
            if (loadingCircle) loadingCircle.style.display = 'none';
            if (checkMark) {
                checkMark.style.display = 'block';
                // Update check mark colors for white checkmark on green background
                const circle = checkMark.querySelector('#primary');
                const path = checkMark.querySelector('#secondary');
                if (circle) circle.style.fill = '#10B981'; // Green circle
                if (path) path.style.fill = '#ffffff'; // White checkmark
            }
            
            alertPopUpTxt.textContent = message;
            alertPopUp.style.display = 'flex';
            alertPopUp.style.background = '#10B981';
            alertPopUp.style.color = '#ffffff';
            
            // Hide after 5 seconds
            setTimeout(() => {
                alertPopUp.style.display = 'none';
                if (loadingCircle) loadingCircle.style.display = 'block';
                if (checkMark) {
                    checkMark.style.display = 'none';
                    // Reset check mark colors to original
                    const circle = checkMark.querySelector('#primary');
                    const path = checkMark.querySelector('#secondary');
                    if (circle) circle.style.fill = '#ffffff';
                    if (path) path.style.fill = '#2B2E33';
                }
            }, 5000);
        }
    }
    
    // Initialize: hide check mark on page load
    document.addEventListener('DOMContentLoaded', function() {
        const checkMark = document.getElementById('check-mark-circle');
        if (checkMark) {
            checkMark.style.display = 'none';
        }
    });
</script>


@endsection