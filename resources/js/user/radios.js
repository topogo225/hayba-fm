window.addEventListener('load', function() {
    let progress = 0;
    const progressBar = document.getElementById('loadingProgress');
    const loader = document.getElementById('loader');
    
    const interval = setInterval(() => {
        progress += 5;
        progressBar.style.width = progress + '%';
        
        if (progress >= 100) {
            clearInterval(interval);
            setTimeout(() => {
                loader.style.opacity = '0';
                setTimeout(() => {
                    loader.style.display = 'none';
                }, 500);
            }, 200);
        }
    }, 30); 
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

const playButton = document.getElementById('playButton');
const playIconBtn = document.getElementById('playIconBtn');
const volumeSlider = document.getElementById('volumeSlider');
const liveRadio = document.getElementById('liveRadio');
const songTitle = document.getElementById('songTitle');

let isPlaying = false;

playButton.addEventListener('click', () => {
    if (!isPlaying) {
        liveRadio.play();
        playIconBtn.classList.remove('fa-play');
        playIconBtn.classList.add('fa-pause');
        isPlaying = true;
    } else {
        liveRadio.pause();
        playIconBtn.classList.remove('fa-pause');
        playIconBtn.classList.add('fa-play');
        isPlaying = false;
    }
});

volumeSlider.addEventListener('input', () => {
    liveRadio.volume = volumeSlider.value / 100;
});

liveRadio.volume = volumeSlider.value / 100;

liveRadio.addEventListener('playing', () => {
    songTitle.textContent = "Émission spéciale - Musiques du monde"; // texte par défaut
});

let currentAudio = null;
let currentButton = null;

document.querySelectorAll('.play-podcast').forEach(button => {
    button.addEventListener('click', function() {
        const card = this.closest('.podcast-card');
        const url = card.dataset.url;

        // Si un audio est déjà en cours et qu’on reclique sur le même bouton
        if (currentAudio && currentButton === this) {
            if (!currentAudio.paused) {
                currentAudio.pause();
                this.innerHTML = '<i class="fas fa-play"></i>';
            } else {
                currentAudio.play();
                this.innerHTML = '<i class="fas fa-pause"></i>';
            }
            return;
        }

        // Si un autre audio jouait déjà → on l’arrête
        if (currentAudio) {
            currentAudio.pause();
            currentButton.innerHTML = '<i class="fas fa-play"></i>';
        }

        // Nouveau son
        currentAudio = new Audio(url);
        currentAudio.play();

        // Mettre l’icône pause sur le bouton actuel
        this.innerHTML = '<i class="fas fa-pause"></i>';
        currentButton = this;

        // Quand le son se termine → remettre bouton Play
        currentAudio.addEventListener('ended', () => {
            this.innerHTML = '<i class="fas fa-play"></i>';
        });
    });
});