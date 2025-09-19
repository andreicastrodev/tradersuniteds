@extends('header.user_header')

@section('content')

<link rel="stylesheet" href="{{ asset ('assets/css/user/notification.css') }}?v=1.0.1">


<div class="Page-header">
    <h1 class="Page-title">Notification</h1>

    <div class="Page-Nav row mt-auto">

        <div class="col-4">
                <div class="Page-link Page-All" onclick="togglePage('All')">All</div>
        </div>

        <div class="col-4">
                <div class="Page-link Page-Account" onclick="togglePage('Account')">Account</div>
        </div>
        <div class="col-4">
                <div class="Page-link Page-Announcement" onclick="togglePage('Announcement')">Announcement</div>
        </div>
    </div>
</div>

<div class="Page-Body m-auto">
    <div class="Page-loader-body">
        @include('pages.user.components.loader')
    </div>  
    <div class="Page-All-body">
        @include('pages.user.components.notification.all')
    </div>  

    <div class="Page-Account-body">
        @include('pages.user.components.notification.account')
    </div>

    <div class="Page-Announcement-body">
        @include('pages.user.components.notification.announcement')
    </div>
</div>



<script>
    // Define your category data (image, title, description)
    var categories = [
        {
            image: 'image1.jpg',
            title: 'Category 1',
            description: 'Description for Category 1'
        },
        {
            image: 'image2.jpg',
            title: 'Category 2',
            description: 'Description for Category 2'
        },
        // Add more categories as needed
    ];

</script>


<script>

    // Default to Membership page or retrieve the last visited page from local storage
    window.onload = function() {
        const currentPage = localStorage.getItem('currentPage');
        if (currentPage && isValidPage(currentPage)) {
            togglePage(currentPage);
        } else {
            togglePage('All');
        }
    };

    function isValidPage(pageName) {
        // Define an array of valid page names
        const validPages = ['All', 'Account', 'Announcement'];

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