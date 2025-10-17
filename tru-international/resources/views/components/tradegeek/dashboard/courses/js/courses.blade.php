{{-- TradeGeek Courses JavaScript --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    const filterSelect = document.getElementById('filter-select');
    const courseContainer = document.querySelector('.course-list-container');
    const paginationNumbers = document.getElementById('pagination-numbers');
    const resultsText = document.getElementById('results-text');
    
    let currentFilter = '{{ $current_filter ?? "all" }}';
    let currentPage = {{ $courses_pagination->currentPage() ?? 1 }};
    let totalPages = {{ $courses_pagination->lastPage() ?? 1 }};
    
    // Initialize pagination
    updatePagination();
    
    // Filter change event
    filterSelect.addEventListener('change', (e) => {
        currentFilter = e.target.value;
        currentPage = 1; // Reset to first page when filter changes
        loadCourses();
    });
    
    // Handle browser back/forward buttons
    window.addEventListener('popstate', (e) => {
        if (e.state) {
            currentFilter = e.state.filter || 'all';
            currentPage = e.state.page || 1;
            filterSelect.value = currentFilter;
            loadCourses();
        }
    });
    
    // Function to update pagination display
    function updatePagination() {
        if (!paginationNumbers) return;
        
        paginationNumbers.innerHTML = '';
        
        // Previous button
        const prevButton = createPageButton('←', currentPage - 1, currentPage === 1);
        paginationNumbers.appendChild(prevButton);
        
        // Page numbers
        const startPage = Math.max(1, currentPage - 2);
        const endPage = Math.min(totalPages, currentPage + 2);
        
        if (startPage > 1) {
            paginationNumbers.appendChild(createPageButton('1', 1));
            if (startPage > 2) {
                paginationNumbers.appendChild(createPageButton('...', null, true));
            }
        }
        
        for (let i = startPage; i <= endPage; i++) {
            paginationNumbers.appendChild(createPageButton(i.toString(), i, false, i === currentPage));
        }
        
        if (endPage < totalPages) {
            if (endPage < totalPages - 1) {
                paginationNumbers.appendChild(createPageButton('...', null, true));
            }
            paginationNumbers.appendChild(createPageButton(totalPages.toString(), totalPages));
        }
        
        // Next button
        const nextButton = createPageButton('→', currentPage + 1, currentPage === totalPages);
        paginationNumbers.appendChild(nextButton);
    }
    
    // Function to create page button
    function createPageButton(text, page, disabled = false, active = false) {
        const button = document.createElement('a');
        button.href = '#';
        button.textContent = text;
        button.className = 'page-number';
        
        if (disabled || page === null) {
            button.classList.add('disabled');
            button.style.pointerEvents = 'none';
        } else if (active) {
            button.classList.add('active');
        }
        
        if (!disabled && page !== null) {
            button.addEventListener('click', (e) => {
                e.preventDefault();
                currentPage = page;
                loadCourses();
            });
        }
        
        return button;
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
        
        // Update URL without page reload
        history.pushState({ filter, page }, '', url.toString());
    }
    
    // Function to handle course navigation
    function openCourseLessons(courseId) {
        window.location.href = `/user/tradegeek/lessons/${courseId}`;
    }
    
    // Make the function globally available
    window.openCourseLessons = openCourseLessons;
});
</script>
