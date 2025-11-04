<script>
    const selectDiv = document.getElementById('customSortSelect');
    const optionsDiv = document.getElementById('customSortOptions');
    const selectedSpan = document.getElementById('selectedSort');
    let lastValue = new URLSearchParams(window.location.search).get('sort_by') || 'tru_rating';
    const initialLabel = {
        'tru_rating': 'TRU Rating',
        'overall_sort': 'Organization Rating',
        'mcr_sort': 'Members Rating'
    }[lastValue] || 'TRU Rating';
    selectedSpan.textContent = initialLabel;
    selectDiv.addEventListener('click', () => {
        optionsDiv.style.display = optionsDiv.style.display === 'none' ? 'block' : 'none';
    });
    document.querySelectorAll('#customSortOptions .dropdown-item').forEach(item => {
        item.addEventListener('click', function () {
            const value = this.getAttribute('data-value');
            const label = this.textContent;
            selectedSpan.textContent = label;
            optionsDiv.style.display = 'none';
            window.location.href = `/rating-board/companies?sort_by=${value}`;
        });
    });
    document.addEventListener('click', (e) => {
        if (!selectDiv.contains(e.target) && !optionsDiv.contains(e.target)) {
            optionsDiv.style.display = 'none';
        }
    });
</script>