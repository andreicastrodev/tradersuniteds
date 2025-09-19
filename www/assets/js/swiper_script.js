var swiperScript = document.createElement('script');
swiperScript.src = "https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js";
swiperScript.async = true;
swiperScript.onload = function() {
    initializeSwiper();
};
document.head.appendChild(swiperScript);

function initializeSwiper() {
var swiper;
function initSwiper() {
    var allowTouchMove = window.innerWidth <= 1500;
    var centeredSlides = window.innerWidth <= 1500;
    swiper = new Swiper(".mySwiper", {
        slidesPerView: 4,
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
        allowTouchMove: allowTouchMove,
        centeredSlides: centeredSlides,
        initialSlide: 1
    });
}
function updateSwiper() {
    var allowTouchMove = window.innerWidth <= 1500;
    var centeredSlides = window.innerWidth <= 1400;
    swiper.allowTouchMove = allowTouchMove;
    swiper.params.centeredSlides = centeredSlides;
    swiper.update();
    swiper.slideTo(1);
}
initSwiper();
window.addEventListener("resize", function() {
        updateSwiper();
});
}