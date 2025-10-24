@extends('header.subpage')

@section('content')
<div class="main">
    <section class="transactions-section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="transactions-header">
                        <h1 class="transactions-title">Transaction History</h1>
                        <p class="transactions-subtitle">View all your payment transactions and subscription details</p>
                    </div>

                    <!-- Current Subscription Status -->
                    <div class="current-subscription-card">
                        <div class="subscription-status">
                            <h3>Current Subscription</h3>
                            @if($user->membership_type && $user->membership_end && $user->membership_end > now())
                                <div class="status-active">
                                    <span class="status-badge active">{{ ucfirst($user->membership_type) }} Plan</span>
                                    <p>Expires: {{ $user->membership_end->format('M d, Y') }}</p>
                                </div>
                            @else
                                <div class="status-inactive">
                                    <span class="status-badge inactive">No Active Subscription</span>
                                    <p>Subscribe to access premium features</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Transactions Table -->
                    <div class="transactions-table-card">
                        <div class="table-header">
                            <h3>Transaction History</h3>
                            <div class="table-filters">
                                <select id="statusFilter" class="filter-select">
                                    <option value="">All Status</option>
                                    <option value="completed">Completed</option>
                                    <option value="pending">Pending</option>
                                    <option value="failed">Failed</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                                <select id="planFilter" class="filter-select">
                                    <option value="">All Plans</option>
                                    <option value="standard">Standard</option>
                                    <option value="prime">Prime</option>
                                    <option value="pro">Pro</option>
                                </select>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="transactions-table">
                                <thead>
                                    <tr>
                                        <th>Transaction ID</th>
                                        <th>Plan</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Payment Date</th>
                                        <th>Duration</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($transactions as $transaction)
                                        <tr>
                                            <td>
                                                <span class="transaction-id">#{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</span>
                                            </td>
                                            <td>
                                                <span class="plan-name">{{ $transaction->getPlanDisplayName() }}</span>
                                            </td>
                                            <td>
                                                <span class="amount">{{ $transaction->getFormattedAmount() }}</span>
                                            </td>
                                            <td>
                                                <span class="status-badge {{ $transaction->status }}">{{ ucfirst($transaction->status) }}</span>
                                            </td>
                                            <td>
                                                <span class="payment-date">
                                                    {{ $transaction->payment_date ? $transaction->payment_date->format('M d, Y') : 'N/A' }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="duration">{{ $transaction->getDurationDisplayName() }}</span>
                                            </td>
                                            <td>
                                                <a href="{{ route('transactions.show', $transaction->id) }}" class="btn-view">View Details</a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="no-transactions">
                                                <div class="empty-state">
                                                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <circle cx="12" cy="12" r="10" stroke="#9ca3af" stroke-width="2"/>
                                                        <path d="M12 8v4l3 3" stroke="#9ca3af" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                    </svg>
                                                    <h4>No transactions found</h4>
                                                    <p>You haven't made any payments yet.</p>
                                                    <a href="/membership-plans" class="btn btn-primary">View Plans</a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if($transactions->hasPages())
                            <div class="pagination-wrapper">
                                {{ $transactions->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
.transactions-section {
    padding: 40px 0;
    background: #f8fafc;
    min-height: 80vh;
}

.transactions-header {
    text-align: center;
    margin-bottom: 40px;
}

.transactions-title {
    font-size: 32px;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 8px;
}

.transactions-subtitle {
    font-size: 18px;
    color: #6b7280;
    margin: 0;
}

.current-subscription-card {
    background: #ffffff;
    border-radius: 12px;
    border: 1px solid #e5e7eb;
    padding: 24px;
    margin-bottom: 32px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.subscription-status h3 {
    font-size: 20px;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 16px;
}

.status-active, .status-inactive {
    display: flex;
    align-items: center;
    gap: 16px;
}

.status-badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.status-badge.active {
    background: #dcfce7;
    color: #166534;
}

.status-badge.inactive {
    background: #fef2f2;
    color: #dc2626;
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

.transactions-table-card {
    background: #ffffff;
    border-radius: 12px;
    border: 1px solid #e5e7eb;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.table-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 24px;
    border-bottom: 1px solid #e5e7eb;
    background: #f8fafc;
}

.table-header h3 {
    font-size: 20px;
    font-weight: 700;
    color: #0f172a;
    margin: 0;
}

.table-filters {
    display: flex;
    gap: 12px;
}

.filter-select {
    padding: 8px 12px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 14px;
    background: #ffffff;
}

.transactions-table {
    width: 100%;
    border-collapse: collapse;
}

.transactions-table th {
    background: #f8fafc;
    padding: 16px 24px;
    text-align: left;
    font-weight: 600;
    color: #374151;
    border-bottom: 1px solid #e5e7eb;
}

.transactions-table td {
    padding: 16px 24px;
    border-bottom: 1px solid #f3f4f6;
    vertical-align: middle;
}

.transactions-table tr:hover {
    background: #f8fafc;
}

.transaction-id {
    font-family: 'Courier New', monospace;
    font-weight: 600;
    color: #0f172a;
}

.plan-name {
    font-weight: 600;
    color: #0f172a;
}

.amount {
    font-weight: 700;
    color: #0f172a;
    font-size: 16px;
}

.payment-date {
    color: #6b7280;
}

.duration {
    color: #6b7280;
}

.btn-view {
    background: #0a6ca0;
    color: #ffffff;
    padding: 6px 12px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.2s ease;
}

.btn-view:hover {
    background: #085a8a;
    color: #ffffff;
}

.no-transactions {
    text-align: center;
    padding: 60px 24px;
}

.empty-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 16px;
}

.empty-state h4 {
    font-size: 20px;
    font-weight: 600;
    color: #374151;
    margin: 0;
}

.empty-state p {
    color: #6b7280;
    margin: 0;
}

.pagination-wrapper {
    padding: 24px;
    display: flex;
    justify-content: center;
}

/* Responsive Design */
@media (max-width: 768px) {
    .table-header {
        flex-direction: column;
        gap: 16px;
        align-items: flex-start;
    }
    
    .table-filters {
        width: 100%;
        justify-content: space-between;
    }
    
    .transactions-table {
        font-size: 14px;
    }
    
    .transactions-table th,
    .transactions-table td {
        padding: 12px 16px;
    }
    
    .transactions-table th:nth-child(1),
    .transactions-table td:nth-child(1) {
        display: none;
    }
}
</style>
@endsection
