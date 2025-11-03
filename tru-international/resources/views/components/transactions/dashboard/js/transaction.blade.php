{{-- Transaction Dashboard JavaScript --}}
<script>
// Print invoice functionality using Stripe API
function printInvoice(transactionId) {
    const button = event.target.closest('.btn-print-invoice');
    const originalText = button.innerHTML;
    
    // Show loading state
    button.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" opacity="0.3"/><path d="M12 2a10 10 0 0 1 10 10" stroke="currentColor" stroke-width="2" stroke-linecap="round"><animateTransform attributeName="transform" type="rotate" dur="1s" repeatCount="indefinite" values="0 12 12;360 12 12"/></path></svg> Generating...';
    button.disabled = true;
    
    // Generate invoice via Stripe API
    fetch('/stripe/generate-invoice', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            transaction_id: transactionId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Open Stripe hosted invoice
            window.open(data.invoice_url, '_blank');
        } else {
            alert('Failed to generate invoice: ' + (data.error || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Error generating invoice:', error);
        alert('Failed to generate invoice. Please try again.');
    })
    .finally(() => {
        // Restore button state
        button.innerHTML = originalText;
        button.disabled = false;
    });
}

// Transaction filtering functionality
document.addEventListener('DOMContentLoaded', function() {
    const statusFilter = document.getElementById('statusFilter');
    const transactionRows = document.querySelectorAll('.transaction-row');
    const filterEmptyStateRow = document.getElementById('filter-empty-state-row');
    const filterEmptyTitle = document.getElementById('filter-empty-title');
    const filterEmptyMessage = document.getElementById('filter-empty-message');
    
    if (statusFilter) {
        statusFilter.addEventListener('change', function() {
            const selectedStatus = this.value;
            let visibleRows = 0;
            
            transactionRows.forEach(row => {
                const rowStatus = row.getAttribute('data-status');
                
                if (selectedStatus === '' || rowStatus === selectedStatus) {
                    row.style.display = 'table-row';
                    visibleRows++;
                } else {
                    row.style.display = 'none';
                }
            });
            
            if (filterEmptyStateRow) {
                if (visibleRows === 0) {
                    if (selectedStatus === '') {
                        filterEmptyTitle.textContent = 'No transactions found';
                        filterEmptyMessage.textContent = 'You haven\'t made any payments yet.';
                    } else {
                        filterEmptyTitle.textContent = `No ${selectedStatus} transactions`;
                        filterEmptyMessage.textContent = `You don't have any ${selectedStatus} payments.`;
                    }
                    filterEmptyStateRow.style.display = 'table-row';
                } else {
                    filterEmptyStateRow.style.display = 'none';
                }
            }
        });
    }
    
    // AJAX Pagination
    function loadTransactions(url, clickedLink) {
        const tbody = document.getElementById('transactions-tbody');
        const paginationContainer = document.getElementById('pagination-container');
        const paginationInfoContainer = document.getElementById('pagination-info-container');
        
        // Store original pagination container height to prevent layout shift
        const originalPaginationHeight = paginationContainer ? paginationContainer.offsetHeight : 0;
        const originalPaginationInfoHeight = paginationInfoContainer ? paginationInfoContainer.offsetHeight : 0;
        
        // Set min-height on containers to prevent layout shift
        if (paginationContainer) {
            paginationContainer.style.minHeight = originalPaginationHeight + 'px';
            paginationContainer.style.opacity = '0.6';
        }
        if (paginationInfoContainer) {
            paginationInfoContainer.style.minHeight = originalPaginationInfoHeight + 'px';
        }
        
        // Show loading state on clicked link if provided
        if (clickedLink) {
            clickedLink.style.opacity = '0.6';
            clickedLink.style.pointerEvents = 'none';
        }
        
        // Create loading overlay for table only
        const loadingOverlay = document.createElement('div');
        loadingOverlay.id = 'pagination-loading';
        loadingOverlay.style.cssText = 'position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(255, 255, 255, 0.9); display: flex; align-items: center; justify-content: center; z-index: 10;';
        loadingOverlay.innerHTML = '<div style="text-align: center;"><div style="border: 4px solid #f3f3f3; border-top: 4px solid #0a6ca0; border-radius: 50%; width: 40px; height: 40px; animation: spin 1s linear infinite; margin: 0 auto 10px;"></div><p style="color: #0a6ca0; font-weight: 500;">Loading transactions...</p></div>';
        
        const tableContainer = document.querySelector('.transaction-table-container');
        if (tableContainer) {
            tableContainer.style.position = 'relative';
            tableContainer.appendChild(loadingOverlay);
        }
        
        // Make AJAX request
        fetch(url, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update table body first
                if (tbody && data.html) {
                    tbody.innerHTML = data.html;
                }
                
                // Update pagination info
                if (paginationInfoContainer && data.pagination_info) {
                    paginationInfoContainer.innerHTML = data.pagination_info;
                }
                
                // Update pagination after a short delay
                setTimeout(() => {
                    if (paginationContainer && data.pagination) {
                        paginationContainer.innerHTML = data.pagination;
                        paginationContainer.style.minHeight = '';
                        paginationContainer.style.opacity = '1';
                    }
                    
                    if (paginationInfoContainer) {
                        paginationInfoContainer.style.minHeight = '';
                    }
                    
                    // Update URL without page reload
                    window.history.pushState({ path: url }, '', url);
                    
                    // Re-initialize transaction rows for filtering
                    const newTransactionRows = document.querySelectorAll('.transaction-row');
                    if (statusFilter) {
                        const selectedStatus = statusFilter.value;
                        let visibleRows = 0;
                        
                        newTransactionRows.forEach(row => {
                            const rowStatus = row.getAttribute('data-status');
                            
                            if (selectedStatus === '' || rowStatus === selectedStatus) {
                                row.style.display = 'table-row';
                                visibleRows++;
                            } else {
                                row.style.display = 'none';
                            }
                        });
                        
                        if (filterEmptyStateRow) {
                            if (visibleRows === 0) {
                                if (selectedStatus === '') {
                                    filterEmptyTitle.textContent = 'No transactions found';
                                    filterEmptyMessage.textContent = 'You haven\'t made any payments yet.';
                                } else {
                                    filterEmptyTitle.textContent = `No ${selectedStatus} transactions`;
                                    filterEmptyMessage.textContent = `You don't have any ${selectedStatus} payments.`;
                                }
                                filterEmptyStateRow.style.display = 'table-row';
                            } else {
                                filterEmptyStateRow.style.display = 'none';
                            }
                        }
                    }
                    
                    // Style pagination after update
                    stylePagination();
                    attachPaginationListeners();
                }, 50);
                
                // Scroll to top of table
                setTimeout(() => {
                    const tableContainer = document.querySelector('.transaction-table-container');
                    if (tableContainer) {
                        tableContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                }, 100);
            } else {
                throw new Error(data.error || 'Failed to load transactions');
            }
        })
        .catch(error => {
            console.error('Error loading transactions:', error);
            alert('Failed to load transactions. Please try again.');
            window.location.href = url;
        })
        .finally(() => {
            if (loadingOverlay.parentNode) {
                loadingOverlay.parentNode.removeChild(loadingOverlay);
            }
            
            if (clickedLink) {
                clickedLink.style.opacity = '';
                clickedLink.style.pointerEvents = '';
            }
        });
    }
    
    // Replace pagination SVG icons with text labels
    function stylePagination() {
        const paginationWrapper = document.querySelector('.pagination-wrapper');
        if (!paginationWrapper) return;
        
        const svgs = paginationWrapper.querySelectorAll('svg');
        svgs.forEach(svg => svg.remove());
        
        const prevElements = paginationWrapper.querySelectorAll('a[rel="prev"], span[aria-label*="Previous"]');
        const nextElements = paginationWrapper.querySelectorAll('a[rel="next"], span[aria-label*="Next"]');
        
        prevElements.forEach(element => {
            const innerSpan = element.querySelector('span');
            if (innerSpan && !innerSpan.textContent.trim()) {
                innerSpan.textContent = 'Previous';
            } else if (!element.textContent.trim() || element.textContent.trim() === '« Previous') {
                element.textContent = 'Previous';
            }
        });
        
        nextElements.forEach(element => {
            const innerSpan = element.querySelector('span');
            if (innerSpan && !innerSpan.textContent.trim()) {
                innerSpan.textContent = 'Next';
            } else if (!element.textContent.trim() || element.textContent.trim() === 'Next »') {
                element.textContent = 'Next';
            }
        });
    }
    
    // Attach pagination listeners
    function attachPaginationListeners() {
        const paginationWrapper = document.querySelector('.pagination-wrapper');
        if (!paginationWrapper) return;
        
        const newWrapper = paginationWrapper.cloneNode(true);
        paginationWrapper.parentNode.replaceChild(newWrapper, paginationWrapper);
        
        newWrapper.querySelectorAll('a[href*="/transactions"]').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const url = this.getAttribute('href');
                if (url) {
                    loadTransactions(url, this);
                }
            });
        });
        
        // Style pagination after attaching listeners
        stylePagination();
    }
    
    // Handle browser back/forward buttons
    window.addEventListener('popstate', function(e) {
        if (e.state && e.state.path) {
            loadTransactions(e.state.path, null);
        } else {
            window.location.reload();
        }
    });
    
    // Attach listeners on page load
    attachPaginationListeners();
});
</script>
