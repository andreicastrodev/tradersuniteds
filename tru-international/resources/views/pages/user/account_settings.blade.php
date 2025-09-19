@extends('header.user_header')

@section('content')


<div class="Page-header">
    <h1 class="Page-title">Account Settings</h1>
    <div class="Page-Nav row mt-auto">
        <div class="col-4">
            <div class="Page-link Page-Profile" onclick="togglePage('Profile')">Profile</div>
        </div>
        <div class="col-4">
            <div class="Page-link Page-Verification" onclick="togglePage('Verification')">Verification</div>
        </div>
        <div class="col-4">
            <div class="Page-link Page-Security" onclick="togglePage('Security')">Security</div>
        </div>
    </div>
</div>

<div class="Page-Body m-auto">
    <div class="Page-loader-body">
        @include('pages.user.components.loader')
    </div>  

    <div class="Page-Profile-body">
        @include('pages.user.components.account-settings.profile')
    </div> 
    <div class="Page-Verification-body">
        @include('pages.user.components.account-settings.verification')
    </div>
    <div class="Page-Security-body">
        @include('pages.user.components.account-settings.security')
    </div>
</div>



<script>
      // Default to Membership page or retrieve the last visited page from local storage
      window.onload = function() {
        const currentPage = localStorage.getItem('currentPage');
        if (currentPage && isValidPage(currentPage)) {
            togglePage(currentPage);
        } else {
            togglePage('Profile');
        }
    };

    function isValidPage(pageName) {
        // Define an array of valid page names
        const validPages = ['Profile', 'Verification', 'Security'];

        // Check if the provided page name is in the array of valid page names
        return validPages.includes(pageName);
    }

    function togglePage(pageName) {
        // Toggle active class for Page-link
        const pageLinks = document.querySelectorAll('.Page-link');
        pageLinks.forEach(link => {
            link.classList.remove('active-page-link');
        });
        document.querySelector('.Page-' + pageName).classList.add('active-page-link');

        // Toggle display for Page-body
        const pageBodies = document.querySelectorAll('.Page-Body > div');
        pageBodies.forEach(body => {
            body.style.display = 'none';
        });
        document.querySelector('.Page-' + pageName + '-body').style.display = 'block';

        // Save the current page state to local storage
        localStorage.setItem('currentPage', pageName);
    }
    
</script>

@endsection