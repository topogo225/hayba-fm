// Mobile menu toggle
document.getElementById('mobileMenuBtn').addEventListener('click', function() {
    const sidebar = document.getElementById('sidebar');
    sidebar.classList.toggle('show');
});

// Animate stats on page load
function animateStats() {
    const statValues = document.querySelectorAll('.stat-value');
    statValues.forEach(stat => {
        const finalValue = stat.textContent;
        let numericValue = parseFloat(finalValue.replace(/[^\d.]/g, ''));
        
        if (isNaN(numericValue)) return;
        
        let current = 0;
        const increment = numericValue / 50;
        const prefix = finalValue.match(/^[^\d]*/)[0];
        const suffix = finalValue.match(/[^\d]*$/)[0];
        
        const counter = setInterval(() => {
            current += increment;
            if (current >= numericValue) {
                stat.textContent = finalValue;
                clearInterval(counter);
            } else {
                stat.textContent = prefix + Math.floor(current).toLocaleString() + suffix;
            }
        }, 20);
    });
}

// Animate stats when page loads
window.addEventListener('load', animateStats);

// Add loading states to buttons
document.querySelectorAll('.btn').forEach(btn => {
    btn.addEventListener('click', function() {
        if (this.classList.contains('loading')) return;
        
        const originalHTML = this.innerHTML;
        this.classList.add('loading');
        this.innerHTML = '<span class="spinner me-2"></span>Chargement...';
        
        setTimeout(() => {
            this.innerHTML = originalHTML;
            this.classList.remove('loading');
        }, 1500);
    });
});

// Auto-hide mobile sidebar when clicking outside
document.addEventListener('click', function(e) {
    const sidebar = document.getElementById('sidebar');
    const menuBtn = document.getElementById('mobileMenuBtn');
    
    if (window.innerWidth <= 768 && 
        sidebar.classList.contains('show') && 
        !sidebar.contains(e.target) && 
        !menuBtn.contains(e.target)) {
        sidebar.classList.remove('show');
    }
});

// Add smooth transitions for all elements
document.addEventListener('DOMContentLoaded', function() {
    // Add fade-in animation to content sections
    const sections = document.querySelectorAll('.content-section, .stat-card, .quick-action');
    sections.forEach((section, index) => {
        section.style.opacity = '0';
        section.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            section.style.transition = 'all 0.5s ease';
            section.style.opacity = '1';
            section.style.transform = 'translateY(0)';
        }, index * 100);
    });
});