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
                        {{-- <th>Actions</th> --}}
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $transaction)
                        <tr class="transaction-row" data-status="{{ $transaction->status }}">
                            <td class="transaction-id">#{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</td>
                            <td class="transaction-plan">{{ ucfirst($transaction->plan_name) }} Plan</td>
                            <td class="transaction-duration">{{ $transaction->plan_duration === 'two_year' ? 'Two Years' : 'Annual' }}</td>
                            <td class="transaction-amount">${{ number_format($transaction->amount, 2) }}</td>
                            <td class="transaction-status">
                                <span class="status-badge {{ $transaction->status }}">{{ ucfirst($transaction->status) }}</span>
                            </td>
                            <td class="transaction-date">{{ $transaction->payment_date ? $transaction->payment_date->format('M d, Y') : 'N/A' }}</td>
                            <td class="transaction-expiry">
                                @if($transaction->status === 'changed' || ($loop->index > 0 && $transactions[$loop->index - 1]->status === 'completed'))
                                    ---
                                @else
                                    {{ $transaction->subscription_end ? $transaction->subscription_end->format('M d, Y') : 'N/A' }}
                                @endif
                            </td>
                            {{-- <td class="transaction-actions">
                                @if($transaction->status === 'completed' || $transaction->status === 'cancelled')
                                    <button class="btn-print-invoice" onclick="printInvoice({{ $transaction->id }})" title="Print Invoice">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6 9V2H18V9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M6 18H4C3.46957 18 2.96086 17.7893 2.58579 17.4142C2.21071 17.0391 2 16.5304 2 16V11C2 10.4696 2.21071 9.96086 2.58579 9.58579C2.96086 9.21071 3.46957 9 4 9H20C20.5304 9 21.0391 9.21071 21.4142 9.58579C21.7893 9.96086 22 10.4696 22 11V16C22 16.5304 21.7893 17.0391 21.4142 17.4142C21.0391 17.7893 20.5304 18 20 18H18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M18 14H6V22H18V14Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        Print
                                    </button>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td> --}}
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="no-transactions-cell" id="empty-state-row">
                                <div class="empty-state">
                                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <circle cx="12" cy="12" r="10" stroke="#9ca3af" stroke-width="2"/>
                                        <path d="M12 8v4l3 3" stroke="#9ca3af" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <h5 id="empty-title">No transactions found</h5>
                                    <p id="empty-message">You haven't made any payments yet.</p>
                                    <a href="/membership-plans" class="btn-view-plans">View Plans</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    
                    <!-- Dynamic empty state for filtering -->
                    <tr id="filter-empty-state-row" style="display: none;">
                        <td colspan="7" class="no-transactions-cell">
                            <div class="empty-state">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="12" cy="12" r="10" stroke="#9ca3af" stroke-width="2"/>
                                    <path d="M12 8v4l3 3" stroke="#9ca3af" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <h5 id="filter-empty-title">No transactions found</h5>
                                <p id="filter-empty-message">No transactions match the selected filter.</p>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        @if($transactions->count() > 0)
            <div class="transaction-footer">
                <a href="/transactions" class="view-all-transactions">View All Transactions</a>
            </div>
        @endif
    </div>
</div>

@include('components.transactions.dashboard.style.transaction')
@include('components.transactions.dashboard.js.transaction')
