<style>
.Page-transaction-container {
    padding: 24px;
    background: #ffffff;
    min-height: 100vh;
}

.transaction-page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
    padding-bottom: 16px;
}

.transaction-page-header h1 {
    font-size: 28px;
    font-weight: 700;
    color: #111827;
    margin: 0;
    letter-spacing: -0.025em;
    font-family: "Schibsted Grotesk", sans-serif;
    font-optical-sizing: auto;
}

.transaction-history-card {
    background: #ffffff;
    border-radius: 6px;
    border: 1px solid #e5e7eb;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    margin-bottom: 0;
    overflow: hidden;
}

.transaction-filters {
    display: flex;
    gap: 12px;
}

.filter-select {
    padding: 8px 12px;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    font-size: 14px;
    background: #ffffff;
    color: #374151;
    transition: all 0.2s ease;
    font-family: "Schibsted Grotesk", sans-serif;
    font-optical-sizing: auto;
}

.filter-select:focus {
    outline: none;
    border-color: #0a6ca0;
    box-shadow: 0 0 0 3px rgba(10, 108, 160, 0.1);
}

.transaction-table-container {
    overflow-x: auto;
    padding: 24px;
}

.transaction-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    background: #ffffff;
}

.transaction-table thead th {
    background: transparent;
    padding: 16px 20px;
    text-align: left;
    font-size: 13px;
    font-weight: 700;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    border-bottom: none;
    font-family: "Schibsted Grotesk", sans-serif;
    font-optical-sizing: auto;
}

.transaction-table tbody tr {
    border-bottom: 1px solid #f1f5f9;
    transition: all 0.15s ease;
}

.transaction-table tbody tr:hover {
    background-color: #f1f5f9;
    transform: translateY(-1px);
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
}

.transaction-table tbody tr:last-child {
    border-bottom: none;
}

.transaction-table td {
    padding: 20px;
    font-size: 14px;
    vertical-align: middle;
    text-align: left;
    color: #1e293b;
    font-weight: 400;
    font-family: "Schibsted Grotesk", sans-serif;
    font-optical-sizing: auto;
}

.transaction-id {
    font-family: 'Courier New', monospace;
    font-size: 12px;
    font-weight: 600;
    color: #6b7280;
}

.transaction-plan {
    font-weight: 600;
    color: #0f172a;
}

.transaction-duration {
    color: #6b7280;
    font-size: 13px;
}

.transaction-amount {
    font-size: 16px;
    font-weight: 700;
    color: #0f172a;
}

.transaction-date,
.transaction-expiry {
    color: #6b7280;
    font-size: 13px;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.025em;
    font-family: "Schibsted Grotesk", sans-serif;
    font-optical-sizing: auto;
}

.status-badge.completed {
    background-color: #ecfdf5;
    color: #059669;
    border: 1px solid #a7f3d0;
}

.status-badge.pending {
    background-color: #fffbeb;
    color: #d97706;
    border: 1px solid #fed7aa;
}

.status-badge.failed {
    background-color: #fef2f2;
    color: #dc2626;
    border: 1px solid #fecaca;
}

.status-badge.cancelled {
    background-color: #f8fafc;
    color: #64748b;
    border: 1px solid #e2e8f0;
}

.no-transactions-cell {
    text-align: center;
    padding: 60px 20px !important;
    background: transparent;
    border-radius: 0;
    margin: 0;
}

.no-transactions {
    padding: 40px 20px;
    text-align: center;
}

.empty-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 16px;
}

.empty-state h3 {
    color: #374151;
    font-size: 18px;
    font-weight: 500;
    margin: 0;
    font-family: "Schibsted Grotesk", sans-serif;
    font-optical-sizing: auto;
}

.empty-state p {
    color: #6b7280;
    font-size: 14px;
    margin: 0;
    line-height: 1.5;
    font-family: "Schibsted Grotesk", sans-serif;
    font-optical-sizing: auto;
}

.empty-state h5 {
    font-size: 16px;
    font-weight: 600;
    color: #374151;
    margin: 0;
}

.empty-state p {
    color: #6b7280;
    font-size: 14px;
    margin: 0;
}

.btn-view-plans {
    background: #0a6ca0;
    color: #ffffff;
    padding: 12px 24px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
    transition: all 0.2s ease;
    display: inline-block;
    border: none;
    cursor: pointer;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.btn-view-plans:hover {
    background: #085a8a;
    color: #ffffff;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(10, 108, 160, 0.3);
}

.transaction-footer {
    padding: 24px;
    border-top: 1px solid #e5e7eb;
    text-align: center;
    background: #f8fafc;
    display: flex;
    flex-direction: column;
    gap: 16px;
    align-items: center;
}

.pagination-info {
    color: #6b7280;
    font-size: 14px;
    font-weight: 400;
    margin-top: 8px;
    font-family: "Schibsted Grotesk", sans-serif;
}

.pagination-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100%;
    margin: 0;
}

/* Target the nav element inside pagination wrapper */
.pagination-wrapper nav {
    width: 100%;
}

/* Hide all SVG icons in pagination */
.pagination-wrapper svg {
    display: none !important;
    visibility: hidden !important;
    width: 0 !important;
    height: 0 !important;
    opacity: 0 !important;
}

/* Remove all pseudo-elements */
.pagination-wrapper *::before,
.pagination-wrapper *::after {
    display: none !important;
    content: '' !important;
    visibility: hidden !important;
}

/* Style pagination buttons and links - Mobile and Desktop */
.pagination-wrapper a,
.pagination-wrapper span[aria-disabled],
.pagination-wrapper span[aria-current] {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    padding: 10px 16px !important;
    text-decoration: none !important;
    color: #374151 !important;
    background: #ffffff !important;
    border: 1px solid #e5e7eb !important;
    border-radius: 8px !important;
    font-size: 14px !important;
    font-weight: 500 !important;
    min-width: 44px !important;
    height: 44px !important;
    text-align: center !important;
    transition: all 0.2s ease !important;
    font-family: "Schibsted Grotesk", sans-serif !important;
    line-height: 1.5 !important;
    box-sizing: border-box !important;
    margin: 0 !important;
    margin-left: 0 !important;
    margin-right: 0 !important;
    box-shadow: none !important;
    position: relative !important;
    z-index: auto !important;
    cursor: pointer !important;
    gap: 0 !important;
}

/* Remove rounded-l-md and rounded-r-md classes effects */
.pagination-wrapper [class*="rounded-l-md"],
.pagination-wrapper [class*="rounded-r-md"] {
    border-radius: 8px !important;
}

/* Override negative margin classes */
.pagination-wrapper [class*="-ml-px"],
.pagination-wrapper [class*="-mr-px"] {
    margin-left: 0 !important;
    margin-right: 0 !important;
}

/* Ensure proper spacing between buttons using gap */
.pagination-wrapper nav > div:last-child > div:last-child {
    display: flex !important;
    gap: 8px !important;
}

.pagination-wrapper nav > div:last-child > div:last-child > * {
    margin-left: 0 !important;
    margin-right: 0 !important;
}

/* Inner spans - remove nested styling */
.pagination-wrapper span[aria-disabled] > span,
.pagination-wrapper span[aria-current] > span,
.pagination-wrapper a > span {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    padding: 0 !important;
    border: none !important;
    background: transparent !important;
    color: inherit !important;
    font-size: inherit !important;
    font-weight: inherit !important;
    width: 100% !important;
    height: 100% !important;
    gap: 0 !important;
}

/* Active page */
.pagination-wrapper span[aria-current="page"] {
    background: #0a6ca0 !important;
    color: #ffffff !important;
    border-color: #0a6ca0 !important;
    font-weight: 600 !important;
    box-shadow: 0 2px 4px rgba(10, 108, 160, 0.2) !important;
}

.pagination-wrapper span[aria-current="page"] > span {
    background: transparent !important;
    color: #ffffff !important;
}

/* Clickable links */
.pagination-wrapper a {
    cursor: pointer !important;
}

.pagination-wrapper a:hover {
    background: #0a6ca0 !important;
    color: #ffffff !important;
    border-color: #0a6ca0 !important;
    transform: translateY(-1px) !important;
    box-shadow: 0 2px 4px rgba(10, 108, 160, 0.2) !important;
    text-decoration: none !important;
}

.pagination-wrapper a:hover > span {
    color: #ffffff !important;
}

/* Disabled state */
.pagination-wrapper span[aria-disabled="true"] {
    color: #9ca3af !important;
    background: #f3f4f6 !important;
    cursor: not-allowed !important;
    border-color: #e5e7eb !important;
    opacity: 0.6 !important;
    pointer-events: none !important;
}

.pagination-wrapper span[aria-disabled="true"] > span {
    color: #9ca3af !important;
    cursor: not-allowed !important;
}

/* Desktop pagination controls wrapper */
.pagination-wrapper nav > div:last-child {
    display: flex !important;
    gap: 8px !important;
    align-items: center !important;
    justify-content: center !important;
}

.pagination-wrapper nav > div:last-child > div:last-child {
    display: flex !important;
    gap: 8px !important;
    align-items: center !important;
    justify-content: center !important;
}

/* Remove shadow and rounded-md from outer span */
.pagination-wrapper [class*="shadow-sm"],
.pagination-wrapper [class*="rounded-md"]:not(a):not(span[aria-disabled]):not(span[aria-current]) {
    box-shadow: none !important;
    border-radius: 0 !important;
}

/* Ensure text is visible and properly styled */
.pagination-wrapper a,
.pagination-wrapper span {
    text-indent: 0 !important;
    white-space: nowrap !important;
}

/* Mobile pagination - hide on desktop, show on mobile */
.pagination-wrapper nav > div:first-child {
    display: flex !important;
    gap: 8px !important;
    justify-content: space-between !important;
    width: 100% !important;
}

/* Desktop pagination - hide on mobile, show on desktop */
.pagination-wrapper nav > div:last-child {
    display: none !important;
}

/* Hide duplicate "Showing X to Y of Z results" text from Laravel pagination */
.pagination-wrapper nav > div:last-child > div:first-child {
    display: none !important;
}

@media (min-width: 640px) {
    /* Hide mobile pagination on desktop */
    .pagination-wrapper nav > div:first-child {
        display: none !important;
    }
    
    /* Show desktop pagination on desktop */
    .pagination-wrapper nav > div:last-child {
        display: flex !important;
        width: 100% !important;
        align-items: center !important;
        justify-content: center !important;
    }
    
    /* Center the pagination controls */
    .pagination-wrapper nav > div:last-child > div:last-child {
        margin: 0 auto !important;
    }
}

.view-all-transactions {
    color: #0a6ca0;
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
}

.view-all-transactions:hover {
    color: #085a8a;
}

.transaction-actions {
    text-align: center;
}

.btn-print-invoice {
    background: #0a6ca0;
    color: #ffffff;
    border: none;
    padding: 8px 16px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.2s ease;
    box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    font-family: "Schibsted Grotesk", sans-serif;
    font-optical-sizing: auto;
}

.btn-print-invoice:hover {
    background: #085a8a;
    transform: translateY(-1px);
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
}

.btn-print-invoice:disabled {
    background: #9ca3af;
    cursor: not-allowed;
    transform: none;
    box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
}

.btn-print-invoice svg {
    width: 14px;
    height: 14px;
}

.text-muted {
    color: #9ca3af;
    font-size: 12px;
}

/* Responsive Design */
@media (max-width: 768px) {
    .Page-transaction-container {
        padding: 16px;
    }
    
    .transaction-page-header {
        flex-direction: column;
        gap: 16px;
        align-items: flex-start;
        margin-bottom: 16px;
        padding-bottom: 12px;
    }
    
    .transaction-page-header h1 {
        font-size: 24px;
    }
    
    .transaction-filters {
        flex-direction: column;
        width: 100%;
    }
    
    .filter-select {
        width: 100%;
        margin-bottom: 8px;
    }
    
    .transaction-table-container {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        padding: 16px;
    }
    
    .transaction-table {
        min-width: 600px;
    }
    
    .transaction-table th,
    .transaction-table td {
        padding: 12px 8px;
        font-size: 13px;
    }
    
    .transaction-table thead th {
        font-size: 11px;
        padding: 10px 8px;
    }
    
    .transaction-footer {
        padding: 16px;
        gap: 12px;
    }
    
    .pagination-wrapper {
        width: 100%;
    }
    
    .pagination-wrapper .pagination {
        gap: 6px !important;
        flex-wrap: wrap !important;
    }
    
    .pagination-wrapper .pagination li a,
    .pagination-wrapper .pagination li span {
        padding: 8px 12px !important;
        font-size: 13px !important;
        min-width: 38px !important;
        height: 38px !important;
    }
    
    .pagination-info {
        font-size: 12px;
    }
}

/* Prevent layout shift during AJAX pagination */
#pagination-container {
    transition: opacity 0.2s ease;
    min-height: 60px; /* Prevent layout shift */
}

#pagination-info-container {
    transition: opacity 0.2s ease;
    min-height: 24px; /* Prevent layout shift */
}
</style>
