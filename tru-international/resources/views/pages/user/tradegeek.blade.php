@extends('header.user_header')

@section('content')

<style>
    .wrapper {
        min-height: 100vh;
        width: 100%;
        background-color: #fff;
        display: flex;
        flex-direction: column;
        border-radius: 5px 5px 0px 0px;
        box-shadow: rgba(0, 0, 0, 0.05) 0px 0px 0px 1px;
        font-family: "Schibsted Grotesk", sans-serif;

    }


    .course-nav {
        padding: 1rem 2rem;
    }

    .course-nav-container {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .filter-dropdown {
        display: block;
    }

    .filter-dropdown select {
        width: 200px;
        padding: 0.75rem 1rem 0.75rem 1rem;
        padding-right: 2.5rem;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        background-color: white;
        font-size: 1rem;
        font-family: "Schibsted Grotesk", sans-serif;
        font-weight: 600;
        color: #414141;
        cursor: pointer;
        transition: all 0.3s ease;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
        background-position: right 0.75rem center;
        background-repeat: no-repeat;
        background-size: 1.5em 1.5em;
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
    }

    .filter-dropdown select:hover {
        border-color: #333;
    }

    .filter-dropdown select:focus {
        outline: none;
        border-color: #333;
        box-shadow: 0 0 0 3px rgba(51, 51, 51, 0.1);
    }


    .course-list {
        margin-top: 2rem;
        padding: 1rem 2rem;
    }

    .course-list-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 1rem;
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
        justify-content: start;
    }

    .course-list-item-container {
        display: flex;
        gap: .5rem;
        justify-content: space-around;
        width: 100%;
    }

    .course-list-item {
        display: flex;
        flex-direction: column;
        gap: .5rem;
        align-items: center;
        width: 100%;
        max-width: 400px;
        background-color: #f4f4f4;
        border-radius: 10px;
        padding: 1rem;
        cursor: pointer;
        user-select: none;
        transition: 0.3s ease-in-out;
        min-height: 200px;
        justify-content: space-between;
    }

    .course-list-item:hover {
        background-color: #e0e0e0;
    }

    .course-list-item-img {
        width: 100px;
        height: 100px;
        flex-basis: 30%;
        object-fit: cover;
        border-radius: 8px;
    }

    .course-list-item-block {
        margin-left: .5rem;
        display: flex;
        flex-direction: column;
        gap: .5rem;
        align-items: center;
        flex-basis: 70%;
    }

    .course-list-item-title {
        font-size: 1rem;
        font-weight: 600;
        color: #414141;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        align-self: start;
    }

    .course-list-item-description {
        font-size: .9rem;
        font-weight: 600;
        color: #414141;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        align-self: start;
    }

    .course-progress {
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: .5rem;
        margin-top: .5rem;
    }

    .course-progress .progress-bar {
        background: linear-gradient(90deg, #28a745, #20c997);
    }

    .course-progress-text {
        font-size: 0.875rem;
        font-weight: 600;
        color: #374151;
        font-family: "Schibsted Grotesk", sans-serif;
        text-align: center;
        margin-top: 0.25rem;
    }

    /* .course-progress-info intentionally left for future styles */

    .pagination-container {
        display: flex;
        justify-content: center;
        margin-top: 2rem;
        padding: 1rem;
    }

    .pagination {
        display: flex;
        list-style: none;
        padding: 0;
        margin: 0;
        gap: 0.5rem;
        align-items: center;
        background-color: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        padding: 0.5rem;
    }

    .pagination li {
        display: inline-block;
    }

    .pagination a, .pagination span {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0.75rem 1rem;
        text-decoration: none;
        color: #414141;
        background-color: transparent;
        border: 2px solid transparent;
        border-radius: 8px;
        transition: all 0.3s ease;
        font-weight: 500;
        font-family: "Schibsted Grotesk", sans-serif;
        min-width: 44px;
        min-height: 44px;
        font-size: 0.95rem;
    }

    .pagination a:hover {
        background-color: #f8f9fa;
        border-color: #e9ecef;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    .pagination .active span {
        background-color: #333;
        color: #fff;
        border-color: #333;
        font-weight: 600;
        box-shadow: 0 2px 8px rgba(51,51,51,0.3);
    }

    .pagination .disabled span {
        background-color: transparent;
        color: #adb5bd;
        border-color: transparent;
        cursor: not-allowed;
        opacity: 0.5;
    }

    .pagination .disabled span:hover {
        background-color: transparent;
        transform: none;
        box-shadow: none;
    }

    .pagination-container {
        display: flex;
        justify-content: center;
        margin-top: 2rem;
        padding: 1rem;
    }

    .pagination {
        display: flex;
        list-style: none;
        padding: 0;
        margin: 0;
        gap: 0.5rem;
        align-items: center;
    }

    .pagination li {
        display: inline-block;
    }

    .pagination a, .pagination span {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0.75rem 1rem;
        text-decoration: none;
        color: #666;
        background-color: #fff;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        transition: all 0.2s ease;
        font-weight: 500;
        font-family: "Schibsted Grotesk", sans-serif;
        min-width: 44px;
        min-height: 44px;
        font-size: 0.9rem;
    }

    .pagination a:hover {
        background-color: #f8f9fa;
        border-color: #333;
        color: #333;
    }

    .pagination .active span {
        background-color: #333;
        color: #fff;
        border-color: #333;
        font-weight: 600;
    }

    .pagination .disabled span {
        background-color: #f8f9fa;
        color: #ccc;
        border-color: #e0e0e0;
        cursor: not-allowed;
    }

    /* Completely remove SVG elements */
    .pagination-container svg {
        display: none !important;
    }

    /* Hide mobile Previous/Next buttons */
    .pagination-container .sm\\:hidden {
        display: none !important;
    }

    /* Hide desktop Previous/Next arrows */
    .pagination-container span[aria-disabled="true"],
    .pagination-container a[rel="next"] {
        display: none !important;
    }

    /* Hide the entire mobile pagination section */
    .pagination-container .flex.justify-between.flex-1.sm\\:hidden {
        display: none !important;
    }

    /* Hide desktop Previous arrow */
    .pagination-container span[aria-disabled="true"] {
        display: none !important;
    }

    /* Hide desktop Next arrow */
    .pagination-container a[rel="next"] {
        display: none !important;
    }

    /* Hide any span with aria-label containing Previous */
    .pagination-container span[aria-label*="Previous"] {
        display: none !important;
    }

    /* Hide any a with aria-label containing Next */
    .pagination-container a[aria-label*="Next"] {
        display: none !important;
    }

    /* Reorder layout - page numbers above results text */
    .pagination-container nav {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
    }

    /* Target the desktop pagination container and reverse order */
    .pagination-container .hidden.sm\\:flex-1.sm\\:flex.sm\\:items-center.sm\\:justify-between {
        display: flex !important;
        flex-direction: column-reverse !important;
        align-items: center !important;
        width: 100% !important;
    }

    /* Move results text to bottom */
    .pagination-container .hidden.sm\\:flex-1.sm\\:flex.sm\\:items-center.sm\\:justify-between > div:first-child {
        order: 2 !important;
        margin-top: 1rem !important;
    }

    /* Move pagination buttons to top */
    .pagination-container .hidden.sm\\:flex-1.sm\\:flex.sm\\:items-center.sm\\:justify-between > div:last-child {
        order: 1 !important;
    }

    /* Custom Pagination Styles */
    .custom-pagination {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 1rem;
    }

    .page-numbers {
        display: flex;
        gap: 0.5rem;
        align-items: center;
    }

    .page-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        text-decoration: none;
        color: #374151;
        font-size: 0.875rem;
        font-weight: 500;
        transition: all 0.2s ease;
        background: white;
    }

    .page-btn:hover {
        background-color: #f3f4f6;
        border-color: #d1d5db;
        color: #111827;
    }

    .page-btn.active {
        background-color: #333;
        color: white;
        border-color: #333;
    }

    .results-text {
        font-size: 0.875rem;
        color: #6b7280;
        text-align: center;
    }

    /* Loading and transition styles */
    .course-list-container {
        transition: opacity 0.3s ease-in-out;
    }

    .course-list-container.loading {
        opacity: 0.6;
    }

    .filter-link {
        transition: all 0.2s ease;
        position: relative;
    }

    .filter-link.loading {
        opacity: 0.7;
        pointer-events: none;
    }

    .filter-link.loading::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 12px;
        height: 12px;
        margin: -6px 0 0 -6px;
        border: 2px solid #ccc;
        border-top-color: #333;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    .page-btn {
        transition: all 0.2s ease;
    }

    .page-btn.loading {
        opacity: 0.7;
        pointer-events: none;
    }

    /* Responsive Design */
    @media (max-width: 1200px) {
        .course-list-container {
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        }
    }

    @media (max-width: 768px) {
        .wrapper {
            padding: 0;
        }

        .course-nav {
            padding: 1rem;
        }

        .filter-dropdown select {
            width: 100%;
            max-width: 300px;
            padding-right: 2.5rem;
            background-position: right 0.75rem center;
        }

        .course-list {
            padding: 1rem;
        }

        .course-list-container {
            grid-template-columns: 1fr;
            gap: 1rem;
        }

        .course-list-item {
            min-height: auto;
            padding: 1rem;
            max-width: 100%;
            box-sizing: border-box;
        }

        .course-list-item-container {
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .course-list-item-img {
            display: none;
        }

        .course-list-item-block {
            width: 100%;
            text-align: center;
        }

        .course-list-item-title {
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .course-list-item-description {
            font-size: 0.8rem;
            line-height: 1.4;
            margin-bottom: 0.5rem;
            text-align: left;
        }

        .course-progress {
            width: 100%;
            margin-top: 0.5rem;
        }

        .pagination-container {
            padding: 0.5rem;
        }

        .page-btn {
            width: 35px;
            height: 35px;
            font-size: 0.8rem;
        }
    }

    @media (max-width: 480px) {
        .course-nav {
            padding: 0.5rem;
        }

        .filter-dropdown select {
            padding: 0.5rem;
            padding-right: 2.5rem;
            font-size: 0.9rem;
            background-position: right 0.5rem center;
        }
    }
</style>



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

<script>
document.addEventListener('DOMContentLoaded', () => {
    let currentFilter = '{{ $current_filter ?? 'all' }}';
    let currentPage = {{ $courses_pagination->currentPage() }};
    let totalPages = {{ $courses_pagination->lastPage() }};
    
    // Fix: Ensure currentFilter is never 'null' string
    if (currentFilter === 'null' || currentFilter === null) {
        currentFilter = 'all';
    }
    
    console.log('Blade template values:', {
        raw_current_filter: '{{ $current_filter }}',
        processed_current_filter: currentFilter,
        currentPage,
        totalPages
    });
    
    const filterSelect = document.getElementById('filter-select');
    const courseContainer = document.querySelector('.course-list-container');
    const paginationNumbers = document.getElementById('pagination-numbers');
    const resultsText = document.getElementById('results-text');
    
    // Initialize pagination on page load
    updatePagination();
    
    // Handle filter dropdown change
    if (filterSelect) {
        filterSelect.addEventListener('change', (e) => {
            const filter = e.target.value;
            if (filter === currentFilter) return;
            
            // Reset to page 1 when filtering
            currentFilter = filter;
            currentPage = 1;
            
            // Load courses
            loadCourses();
        });
    }
    
    // Function to load courses via AJAX
    function loadCourses() {
        console.log('Loading courses with filter:', currentFilter, 'page:', currentPage);
        
        // Show loading state
        courseContainer.classList.add('loading');
        
        // Build URL with parameters
        const url = new URL(window.location.href);
        url.searchParams.set('filter', currentFilter);
        url.searchParams.set('page', currentPage);
        url.searchParams.set('ajax', '1');
        
        console.log('AJAX URL:', url.toString());
        
        // Update browser URL without page reload
        updateBrowserURL(currentFilter, currentPage);
        
        // Make AJAX request
        fetch(url.toString(), {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            }
        })
        .then(response => {
            console.log('Response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('AJAX response:', data);
            
            // Update course list
            courseContainer.innerHTML = data.courses_html;
            
            // Update pagination
            currentPage = data.current_page;
            totalPages = data.last_page;
            updatePagination();
            
            // Update results text
            resultsText.textContent = `Showing ${data.first_item} to ${data.last_item} of ${data.total} results`;
            
            // Remove loading state
            courseContainer.classList.remove('loading');
        })
        .catch(error => {
            console.error('Error loading courses:', error);
            courseContainer.classList.remove('loading');
        });
    }
    
    // Function to update browser URL without page reload
    function updateBrowserURL(filter, page) {
        const url = new URL(window.location.href);
        url.searchParams.set('filter', filter);
        url.searchParams.set('page', page);
        
        // Update URL without triggering page reload
        window.history.pushState(
            { filter: filter, page: page }, 
            '', 
            url.toString()
        );
    }
    
    // Handle browser back/forward buttons
    window.addEventListener('popstate', (event) => {
        if (event.state) {
            currentFilter = event.state.filter || 'all';
            currentPage = event.state.page || 1;
            
            // Update dropdown selection
            if (filterSelect) {
                filterSelect.value = currentFilter;
            }
            
            // Load courses
            loadCourses();
        }
    });
    
    // Function to update pagination
    function updatePagination() {
        let paginationHTML = '';
        
        // Previous button
        if (currentPage > 1) {
            paginationHTML += `<a href="#" class="page-btn" data-page="${currentPage - 1}">‹</a>`;
        }
        
        // Page numbers
        const startPage = Math.max(1, currentPage - 2);
        const endPage = Math.min(totalPages, currentPage + 2);
        
        for (let i = startPage; i <= endPage; i++) {
            if (i === currentPage) {
                paginationHTML += `<span class="page-btn active">${i}</span>`;
            } else {
                paginationHTML += `<a href="#" class="page-btn" data-page="${i}">${i}</a>`;
            }
        }
        
        // Next button
        if (currentPage < totalPages) {
            paginationHTML += `<a href="#" class="page-btn" data-page="${currentPage + 1}">›</a>`;
        }
        
        paginationNumbers.innerHTML = paginationHTML;
        
        // Add click handlers to pagination buttons
        paginationNumbers.querySelectorAll('.page-btn[data-page]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const page = parseInt(btn.getAttribute('data-page'));
                if (page !== currentPage) {
                    currentPage = page;
                    loadCourses();
                }
            });
        });
    }
});

// Function to open course lessons
function openCourseLessons(courseId) {
    window.location.href = `/user/tradegeek/lessons/${courseId}`;
}
</script>

@endsection