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

let currentSlide = 0;
const slides = document.querySelectorAll('.slide');
const indicators = document.querySelectorAll('.indicator');
const totalSlides = slides.length;
let slideInterval;

function startAutoSlide() {
    slideInterval = setInterval(nextSlide, 5000);
}

function stopAutoSlide() {
    clearInterval(slideInterval);
}

function resetAutoSlide() {
    stopAutoSlide();
    startAutoSlide();
}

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

startAutoSlide();

document.querySelector('.next-slide').addEventListener('click', function() {
    resetAutoSlide();
    nextSlide();
});

document.querySelector('.prev-slide').addEventListener('click', function() {
    resetAutoSlide();
    prevSlide();
});

indicators.forEach(indicator => {
    indicator.addEventListener('click', function() {
        const slideIndex = parseInt(this.getAttribute('data-slide'));
        resetAutoSlide();
        showSlide(slideIndex);
    });
});

const heroSlider = document.querySelector('.hero-slider');
heroSlider.addEventListener('mouseenter', stopAutoSlide);
heroSlider.addEventListener('mouseleave', startAutoSlide);

window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});

const rubriqueLinks = document.querySelectorAll('.rubrique-link');
const rubriqueContents = document.querySelectorAll('.rubrique-content');

rubriqueLinks.forEach(link => {
    link.addEventListener('click', function(e) {
        e.preventDefault();
        
        rubriqueLinks.forEach(l => l.classList.remove('active'));
        
        this.classList.add('active');
        
        rubriqueContents.forEach(content => content.classList.add('d-none'));

        const targetId = this.querySelector('.rubrique-name').textContent.toLowerCase();
        document.getElementById(targetId).classList.remove('d-none');
    });
});