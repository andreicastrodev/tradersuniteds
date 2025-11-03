@extends('header.user_header')

@section('content')
<div class="main">
    <div class="Page-transaction-container">
        <!-- Transaction History -->
        <div class="transaction-history-card">
            <div class="transaction-header">
                <h4>Transaction History</h4>
                <div class="transaction-filters">
                    <select id="statusFilter" class="filter-select">
                        <option value="">All Status</option>
                        <option value="completed">Completed</option>
                        <option value="pending">Pending</option>
                        <option value="failed">Failed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
            </div>
            
            <div class="transaction-table-container">
                <table class="transaction-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Plan</th>
                            <th>Duration</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Payment Date</th>
                            <th>Expires</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="transactions-tbody">
                        @include('pages.transactions.partials.table', ['transactions' => $transactions])
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($transactions->count() > 0 || $transactions->hasPages())
                <div class="transaction-footer">
                    @if($transactions->hasPages())
                        <div id="pagination-container">
                            @include('pages.transactions.partials.pagination', ['transactions' => $transactions])
                        </div>
                    @endif
                    <div id="pagination-info-container">
                        @include('pages.transactions.partials.pagination_info', ['transactions' => $transactions])
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@include('components.transactions.dashboard.style.transaction')
@include('components.transactions.dashboard.js.transaction')
@endsection