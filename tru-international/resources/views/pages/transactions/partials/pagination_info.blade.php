<div class="pagination-info">
    @if($transactions->total() > 0)
        Showing {{ $transactions->firstItem() }} to {{ $transactions->lastItem() }} of {{ $transactions->total() }} transaction{{ $transactions->total() !== 1 ? 's' : '' }}
    @else
        No transactions found
    @endif
</div>
