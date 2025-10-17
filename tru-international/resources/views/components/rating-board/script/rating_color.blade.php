<script defer>
const getRatingColor = rating => {
    const value = parseFloat(rating);
    if (isNaN(value) || value <= 0) return '#CCCCCC';
    if (value >= 9) return '#08C165';
    if (value >= 7) return '#7FE100';
    if (value >= 5) return '#D9E600';
    if (value >= 3) return '#F3A600';
    if (value >= 1) return '#D12020';
    return '#CCCCCC';
};
</script>
