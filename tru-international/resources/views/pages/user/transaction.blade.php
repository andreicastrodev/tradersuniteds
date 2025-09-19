@extends('header.user_header')

@section('content')

<link rel="stylesheet" href="{{ asset ('assets/css/user/transaction.css') }}?v=1.0.1">


<div class="Page-header">
    <h1 class="Page-title">Transaction</h1>

    <div class="Page-Nav row mt-auto">

        <div class="col-6">
                <div class="Page-link Page-Transactions" onclick="togglePage('Transactions')">Transactions</div>
        </div>

        <div class="col-6">
                <div class="Page-link Page-Billing" onclick="togglePage('Billing')">Billing Info</div>
        </div>

    </div>
</div>

<div class="Page-Body m-auto">
    <div class="Page-loader-body">
        @include('pages.user.components.loader')
    </div>  
    <div class="Page-Transactions-body">
        @include('pages.user.components.transaction.transaction')
    </div>  

    <div class="Page-Billing-body">
        @include('pages.user.components.transaction.billing')
    </div>

</div>


<script>

    // Default to Membership page or retrieve the last visited page from local storage
    window.onload = function() {
        const currentPage = localStorage.getItem('currentPage');
        if (currentPage && isValidPage(currentPage)) {
            togglePage(currentPage);
        } else {
            togglePage('Transactions');
        }
    };

    function isValidPage(pageName) {
        // Define an array of valid page names
        const validPages = ['Transactions', 'Billing'];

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