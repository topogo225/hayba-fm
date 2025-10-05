const sidebar = document.getElementById('sidebar');
const mobileMenuBtn = document.getElementById('mobileMenuBtn');

// Ouvrir / fermer avec bouton
mobileMenuBtn?.addEventListener('click', (e) => {
    e.stopPropagation(); // évite de fermer directement
    sidebar.classList.toggle('show');
});

// Fermer en cliquant n'importe où ailleurs
document.addEventListener('click', (e) => {
    if (sidebar.classList.contains('show') && !sidebar.contains(e.target) && e.target !== mobileMenuBtn) {
        sidebar.classList.remove('show');
    }
});

// Fermer au scroll
window.addEventListener('scroll', () => {
    if (sidebar.classList.contains('show')) {
        sidebar.classList.remove('show');
    }
});