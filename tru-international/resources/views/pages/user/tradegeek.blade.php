@extends('header.user_header')

@section('content')
<div class="wrapper">

    <div class="course-nav">
        <div class="course-nav-container">
            <!-- Filter Dropdown -->
            <div class="filter-dropdown">
                <select id="filter-select">
                    <option value="all" {{ $current_filter === 'all' ? 'selected' : '' }}>All Courses</option>
                    <option value="mine" {{ $current_filter === 'mine' ? 'selected' : '' }}>My Courses</option>
                    <option value="beginner" {{ $current_filter === 'beginner' ? 'selected' : '' }}>Beginner</option>
                    <option value="intermediate" {{ $current_filter === 'intermediate' ? 'selected' : '' }}>Intermediate</option>
                    <option value="expert" {{ $current_filter === 'expert' ? 'selected' : '' }}>Expert</option>
                </select>
            </div>
        </div>
    </div>


    <div class="course-list">
        <div class="course-list-container">
            @foreach(($courses ?? []) as $course)
                @include('partials.course-item', ['course' => $course])
            @endforeach
                    </div>
                </div>

    <!-- Pagination -->
    <div class="pagination-container">
        <div class="custom-pagination">
            <!-- Page Numbers -->
            <div class="page-numbers" id="pagination-numbers">
                <!-- Will be populated by JavaScript -->
                    </div>
            
            <!-- Results Text -->
            <div class="results-text" id="results-text">
                <!-- Will be populated by JavaScript -->
            </div>
        </div>
    </div>

</div>

@include('components.tradegeek.dashboard.courses.courses')

@endsection