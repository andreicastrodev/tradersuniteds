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
let faqBatch = 0;
function toggleMoreFaq() {
    const hiddenItems = document.querySelectorAll('.faq-hidden');
    const showMoreButton = document.querySelector('.fifth-section-show-more');
    const scrollTarget = document.getElementById('faq2');

    const total = hiddenItems.length;
    const batchSize = 3;

    if (faqBatch === 0) {
        for (let i = 0; i < batchSize && i < total; i++) {
            hiddenItems[i].style.display = "block";
        }
        faqBatch = 1;
        showMoreButton.textContent = "Show more";

    } else if (faqBatch === 1) {
        for (let i = batchSize; i < batchSize * 2 && i < total; i++) {
            hiddenItems[i].style.display = "block";
        }
        faqBatch = 2;
        showMoreButton.textContent = "Show less";

    } else {
        hiddenItems.forEach(item => {
            item.style.display = "none";
        });

        faqBatch = 0;
        showMoreButton.textContent = "Show more";

            if (scrollTarget) {
            scrollTarget.scrollIntoView({ behavior: "smooth" });

            setTimeout(() => {
                window.scrollBy({
                    top: -120,
                    behavior: "smooth"
                });
            }, 400);
        }
    }
}
</script>
