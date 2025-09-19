window.addEventListener("load", function() {
    var swiper;
    swiper = new Swiper(".mySwiper", {
        effect: "coverflow",
        centeredSlides: true,
        slidesPerView: "auto",
        coverflowEffect: {
            rotate: 0,
            stretch: 0,
            depth: 100,
            modifier: 1,
            slideShadows: false,
        },
    
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
    
        initialSlide: 0,
        spaceBetween: 40,
    });
    
});

function toggleFAQ() {
    var hiddenElements = document.querySelectorAll('.faq-hidden');
    var showMoreButton = document.querySelector('.ct-sixth-section-show-more');

    hiddenElements.forEach(function(element) {
        if (element.style.display === 'none' || element.style.display === '') { // Check for both 'none' and '' (empty string)
            element.style.display = 'block'; // Show the hidden element
            showMoreButton.textContent = 'Show less';
        } else {
            element.style.display = 'none'; // Hide the element
            showMoreButton.textContent = 'Show more';
        }
    });
}

// const popoverTriggerList = document.querySelectorAll('[data-bs-toggle="popover"]')
// popoverTriggerList.forEach(popoverTriggerEl => {
//     const popover = new bootstrap.Popover(popoverTriggerEl);

//     popoverTriggerEl.addEventListener('mouseleave', function () {
//         popover.hide();
//     });
// });

document.addEventListener("DOMContentLoaded", () => {
    const circleBlue = document.querySelector('.circle-blue path');
    const circleGreen = document.querySelector('.circle-green path');
    const circleYellow = document.querySelector('.circle-yellow path');

    circleBlue.style.animation = 'blue-draw 2s linear forwards 1s';
    circleYellow.style.animation = 'yellow-draw 2s linear forwards 1.7s';
    circleGreen.style.animation = 'green-draw 2s linear forwards 2s';
})

