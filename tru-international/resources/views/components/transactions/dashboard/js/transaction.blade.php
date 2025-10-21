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
});
</script>
