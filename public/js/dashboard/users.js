// Mobile menu toggle
const sidebar = document.getElementById('sidebar');
const mobileMenuBtn = document.getElementById('mobileMenuBtn');

mobileMenuBtn?.addEventListener('click', (e) => {
    e.stopPropagation();
    sidebar.classList.toggle('show');
});

document.addEventListener('click', (e) => {
    if (sidebar.classList.contains('show') && !sidebar.contains(e.target) && e.target !== mobileMenuBtn) {
        sidebar.classList.remove('show');
    }
});

window.addEventListener('scroll', () => {
    if (sidebar.classList.contains('show')) {
        sidebar.classList.remove('show');
    }
});
