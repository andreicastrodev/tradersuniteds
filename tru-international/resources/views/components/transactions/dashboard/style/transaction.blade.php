<style>
.Page-transaction-container {
    padding: 0;
}

.transaction-history-card {
    background: #ffffff;
    border-radius: 0;
    border: none;
    box-shadow: none;
    margin-bottom: 0;
    overflow: hidden;
}

.transaction-header {
    background: transparent;
    padding: 24px 24px 0 24px;
    border-bottom: none;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.transaction-header h4 {
    font-size: 18px;
    font-weight: 600;
    color: #111827;
    margin: 0;
    letter-spacing: -0.025em;
    font-family: "Schibsted Grotesk", sans-serif;
    font-optical-sizing: auto;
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
    padding: 0 24px 0 24px;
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
    padding: 16px 20px;
    border-top: 1px solid #e5e7eb;
    text-align: center;
    background: #f8fafc;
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
    .transaction-table-container {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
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
    
    .transaction-filters {
        flex-direction: column;
        width: 100%;
    }
    
    .filter-select {
        width: 100%;
        margin-bottom: 8px;
    }
}
</style>
