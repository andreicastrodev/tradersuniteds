<style>
.Page-transaction-container {
    padding: 0;
}

.transaction-history-card {
    background: #ffffff;
    border-radius: 8px;
    border: 1px solid #e5e7eb;
    margin-bottom: 16px;
    overflow: hidden;
}

.transaction-header {
    background: #f8fafc;
    padding: 16px 20px;
    border-bottom: 1px solid #e5e7eb;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.transaction-header h4 {
    font-size: 16px;
    font-weight: 700;
    color: #0f172a;
    margin: 0;
}

.transaction-filters {
    display: flex;
    gap: 8px;
}

.filter-select {
    padding: 6px 10px;
    border: 1px solid #d1d5db;
    border-radius: 4px;
    font-size: 12px;
    background: #ffffff;
}

.transaction-table-container {
    overflow-x: auto;
}

.transaction-table {
    width: 100%;
    border-collapse: collapse;
    background: #ffffff;
}

.transaction-table thead th {
    background: #f8fafc;
    padding: 12px 16px;
    text-align: center;
    font-size: 12px;
    font-weight: 600;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 1px solid #e5e7eb;
}

.transaction-table tbody tr {
    border-bottom: 1px solid #f3f4f6;
    transition: background-color 0.2s ease;
}

.transaction-table tbody tr:hover {
    background: #f8fafc;
}

.transaction-table tbody tr:last-child {
    border-bottom: none;
}

.transaction-table td {
    padding: 16px;
    font-size: 14px;
    vertical-align: middle;
    text-align: center;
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
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.status-badge.completed {
    background: #dcfce7;
    color: #166534;
}

.status-badge.pending {
    background: #fef3c7;
    color: #d97706;
}

.status-badge.failed {
    background: #fef2f2;
    color: #dc2626;
}

.status-badge.cancelled {
    background: #f3f4f6;
    color: #6b7280;
}

.no-transactions-cell {
    text-align: center;
    padding: 40px 20px !important;
}

.no-transactions {
    padding: 40px 20px;
    text-align: center;
}

.empty-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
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
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    transition: all 0.2s ease;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.btn-print-invoice:hover {
    background: #085a8a;
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(10, 108, 160, 0.3);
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
