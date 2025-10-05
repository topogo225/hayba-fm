document.addEventListener('DOMContentLoaded', function() {
    
    // ===== LOADER OPTIMISÉ =====
    const loader = document.getElementById('loader');
    const progressBar = document.getElementById('loadingProgress');
    
    if (loader && progressBar) {
        let progress = 0;
        const interval = setInterval(() => {
            progress += 5; // Augmenter de 10 au lieu de 5 pour aller plus vite
            progressBar.style.width = progress + '%';
            
            if (progress >= 100) {
                clearInterval(interval);
                setTimeout(() => {
                    loader.style.opacity = '0';
                    setTimeout(() => {
                        loader.style.display = 'none';
                        loader.remove(); // Supprimer du DOM pour libérer la mémoire
                    }, 500);
                }, 150); // Réduire le délai
            }
        }, 30); // Réduire l'intervalle de 30ms à 20ms
    }
    
});

window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});

setTimeout(() => {
    document.getElementById('popupCarousel').classList.add('active');
}, 2000);

document.getElementById('closePopup').addEventListener('click', function() {
    document.getElementById('popupCarousel').classList.remove('active');
});

let currentPopupSlide = 0;
const popupSlides = document.querySelectorAll('.popup-slide');
const popupIndicators = document.querySelectorAll('.popup-indicator');
const totalPopupSlides = popupSlides.length;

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

document.querySelector('.next-popup-slide').addEventListener('click', nextPopupSlide);
document.querySelector('.prev-popup-slide').addEventListener('click', prevPopupSlide);

popupIndicators.forEach(indicator => {
    indicator.addEventListener('click', function() {
        const slideIndex = parseInt(this.getAttribute('data-slide'));
        showPopupSlide(slideIndex);
    });
});

setInterval(nextPopupSlide, 4000);