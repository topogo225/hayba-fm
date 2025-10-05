let currentPopupSlide = 0;
const popupSlides = document.querySelectorAll('.popup-slide');
const popupIndicators = document.querySelectorAll('.popup-indicator');
const totalPopupSlides = popupSlides.length;
let popupSlideInterval;
let popupIsHovered = false;

function startPopupAutoSlide() {
    stopPopupAutoSlide();
    popupSlideInterval = setInterval(nextPopupSlide, 2000);
}

function stopPopupAutoSlide() {
    if (popupSlideInterval) {
        clearInterval(popupSlideInterval);
        popupSlideInterval = null;
    }
}

function resetPopupAutoSlide() {
    stopPopupAutoSlide();
    startPopupAutoSlide();
}

function showPopupSlide(n) {
    popupSlides.forEach(slide => slide.classList.remove('active'));
    popupIndicators.forEach(indicator => indicator.classList.remove('active'));
    
    currentPopupSlide = (n + totalPopupSlides) % totalPopupSlides;
    
    popupSlides[currentPopupSlide].classList.add('active');
    popupIndicators[currentPopupSlide].classList.add('active');
}

function nextPopupSlide() {
    showPopupSlide(currentPopupSlide + 1);
}

function prevPopupSlide() {
    showPopupSlide(currentPopupSlide - 1);
}

setTimeout(() => {
    const popupCarousel = document.getElementById('popupCarousel');
    if (popupCarousel) {
        popupCarousel.classList.add('active');
        startPopupAutoSlide();
    }
}, 2000);

const closePopupBtn = document.getElementById('closePopup');
if (closePopupBtn) {
    closePopupBtn.addEventListener('click', function() {
        const popupCarousel = document.getElementById('popupCarousel');
        if (popupCarousel) {
            popupCarousel.classList.remove('active');
            stopPopupAutoSlide();
        }
    });
}

const nextPopupBtn = document.querySelector('.next-popup-slide');
if (nextPopupBtn) {
    nextPopupBtn.addEventListener('click', function() {
        resetPopupAutoSlide();
        nextPopupSlide();
    });
}

const prevPopupBtn = document.querySelector('.prev-popup-slide');
if (prevPopupBtn) {
    prevPopupBtn.addEventListener('click', function() {
        resetPopupAutoSlide();
        prevPopupSlide();
    });
}

popupIndicators.forEach(indicator => {
    indicator.addEventListener('click', function() {
        const slideIndex = parseInt(this.getAttribute('data-slide'));
        resetPopupAutoSlide();
        showPopupSlide(slideIndex);
    });
});

const popupCarousel = document.getElementById('popupCarousel');
if (popupCarousel) {
    popupCarousel.addEventListener('mouseenter', function() {
        popupIsHovered = true;
        stopPopupAutoSlide();
    });
    
    popupCarousel.addEventListener('mouseleave', function() {
        popupIsHovered = false;
        if (this.classList.contains('active')) {
            startPopupAutoSlide();
        }
    });
}