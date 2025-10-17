<script defer>
function toggleFAQ() {
    const hiddenElements = document.querySelectorAll('.faq-hidden');
    const showMoreButton = document.querySelector('.fifth-section-show-more');

    hiddenElements.forEach(element => {
        const isHidden = element.style.display === 'none' || element.style.display === '';
        element.style.display = isHidden ? 'block' : 'none';
    });

    showMoreButton.textContent =
        showMoreButton.textContent === 'Show more' ? 'Show less' : 'Show more';
}
</script>
