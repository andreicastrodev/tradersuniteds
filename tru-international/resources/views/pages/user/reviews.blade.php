@extends('header.user_header')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<style>
    .main {
        position: relative;
    }
    .reviews-page-container {
        padding: 20px 24px;
        height: 100vh;
        overflow-y: auto;
        background: #fff;
        border-radius: 5px;
        box-shadow: rgba(0, 0, 0, 0.05) 0px 0px 0px 1px;
    }
    @media (max-width: 992px) {
        .reviews-page-container {
            height: 100vh;
        }
    }
</style>

<div class="reviews-page-container">
    @include('pages.user.components.dashboard.reviews')
</div>

@endsection

