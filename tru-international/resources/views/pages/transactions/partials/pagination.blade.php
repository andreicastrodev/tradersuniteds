@if($transactions->hasPages())
    <div class="pagination-wrapper">
        {{ $transactions->appends(request()->query())->links() }}
    </div>
@endif
