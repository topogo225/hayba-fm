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
    
    setTimeout(openPopupCarousel, 3000);
});

window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});

let currentSlide = 0;
const slides = document.querySelectorAll('.slide');
const indicators = document.querySelectorAll('.indicator');
const totalSlides = slides.length;

function showSlide(n) {
    slides.forEach(slide => slide.classList.remove('active'));
    indicators.forEach(indicator => indicator.classList.remove('active'));
    
    currentSlide = (n + totalSlides) % totalSlides;

    slides[currentSlide].classList.add('active');
    indicators[currentSlide].classList.add('active');
}

function nextSlide() {
    showSlide(currentSlide + 1);
}

function prevSlide() {
    showSlide(currentSlide - 1);
}

let slideInterval = setInterval(nextSlide, 5000);

const heroSlider = document.querySelector('.hero-slider');
if (heroSlider) {
    heroSlider.addEventListener('mouseenter', () => clearInterval(slideInterval));
    heroSlider.addEventListener('mouseleave', () => {
        slideInterval = setInterval(nextSlide, 5000);
    });
}

document.querySelectorAll('.next-slide').forEach(button => {
    button.addEventListener('click', nextSlide);
});

document.querySelectorAll('.prev-slide').forEach(button => {
    button.addEventListener('click', prevSlide);
});

indicators.forEach((indicator, index) => {
    indicator.addEventListener('click', () => {
        showSlide(index);
    });
});

const playBtn = document.getElementById('playBtn');
const playIcon = document.getElementById('playIcon');
const volumeControl = document.getElementById('volumeControl');
const radioAudio = document.getElementById('radioAudio');

if (playBtn && radioAudio) {
    let isPlaying = false;

    playBtn.addEventListener('click', () => {
        if (!isPlaying) {
            radioAudio.play();
            playIcon.classList.remove('fa-play');
            playIcon.classList.add('fa-pause');
            isPlaying = true;
        } else {
            radioAudio.pause();
            playIcon.classList.remove('fa-pause');
            playIcon.classList.add('fa-play');
            isPlaying = false;
        }
    });

    if (volumeControl) {
        volumeControl.addEventListener('input', () => {
            radioAudio.volume = volumeControl.value / 100;
        });
        radioAudio.volume = volumeControl.value / 100;
    }
}