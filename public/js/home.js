// Smooth scrolling for navigation links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Navbar background change on scroll
window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 50) {
        navbar.style.background = 'rgba(26, 26, 26, 0.98)';
    } else {
        navbar.style.background = 'rgba(26, 26, 26, 0.95)';
    }
});

// Animate elements on scroll
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver(function(entries) {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('animated');
        }
    });
}, observerOptions);

// Observe all elements with animate-on-scroll class
document.querySelectorAll('.animate-on-scroll').forEach(el => {
    observer.observe(el);
});

// Article card interactions
document.querySelectorAll('.article-card, .jeunesse-card').forEach(card => {
    card.addEventListener('click', function() {
        const title = this.querySelector('.article-title, .jeunesse-title').textContent;
        console.log('Article sélectionné:', title);
        // Ici vous pourriez rediriger vers la page complète de l'article
    });
});

// Video card interactions
document.querySelectorAll('.video-card').forEach(card => {
    card.addEventListener('mouseenter', function() {
        const playBtn = this.querySelector('.play-button');
        if (playBtn) {
            playBtn.style.animation = 'pulse 1s infinite';
        }
    });
    
    card.addEventListener('mouseleave', function() {
        const playBtn = this.querySelector('.play-button');
        if (playBtn) {
            playBtn.style.animation = '';
        }
    });
    
    card.addEventListener('click', function() {
        const title = this.querySelector('.video-title').textContent;
        console.log('Vidéo sélectionnée:', title);
        // Ici vous pourriez ouvrir le lecteur vidéo
    });
});

// Rubrique card interactions
document.querySelectorAll('.rubrique-card').forEach(card => {
    card.addEventListener('click', function() {
        const rubrique = this.querySelector('.rubrique-title').textContent;
        console.log('Rubrique sélectionnée:', rubrique);
        // Ici vous pourriez filtrer les articles par rubrique
    });
});

// Search functionality (basic)
function searchArticles(query) {
    const articles = document.querySelectorAll('.article-card, .jeunesse-card');
    articles.forEach(article => {
        const title = article.querySelector('.article-title, .jeunesse-title').textContent.toLowerCase();
        const excerpt = article.querySelector('.article-excerpt, .jeunesse-excerpt').textContent.toLowerCase();
        
        if (title.includes(query.toLowerCase()) || excerpt.includes(query.toLowerCase())) {
            article.style.display = 'block';
        } else {
            article.style.display = 'none';
        }
    });
}