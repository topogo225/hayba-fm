// Mobile menu toggle
document.getElementById('mobileMenuBtn').addEventListener('click', function() {
    const sidebar = document.getElementById('sidebar');
    sidebar.classList.toggle('show');
});

// Close sidebar when clicking outside on mobile
document.addEventListener('click', function(e) {
    const sidebar = document.getElementById('sidebar');
    const mobileBtn = document.getElementById('mobileMenuBtn');
    
    if (window.innerWidth <= 768 && !sidebar.contains(e.target) && !mobileBtn.contains(e.target)) {
        sidebar.classList.remove('show');
    }
});

// Toggle new plan form
function toggleNewPlanForm() {
    const form = document.getElementById('newPlanForm');
    const isVisible = form.style.display !== 'none';
    form.style.display = isVisible ? 'none' : 'block';
    
    // Update button text
    const btn = document.querySelector('.btn-primary');
    if (!isVisible) {
        btn.innerHTML = '<i class="fas fa-times me-2"></i>Annuler';
        btn.onclick = toggleNewPlanForm;
    } else {
        btn.innerHTML = '<i class="fas fa-plus me-2"></i>Nouveau Plan';
        btn.onclick = toggleNewPlanForm;
    }
}

// Add click event to "Nouveau Plan" button
document.querySelector('.top-nav-actions .btn-primary').addEventListener('click', toggleNewPlanForm);

// Animate stats on page load
function animateStats() {
    const statValues = document.querySelectorAll('.stat-value');
    
    statValues.forEach(stat => {
        const finalValue = stat.textContent;
        const isEuro = finalValue.includes('€');
        const isPercentage = finalValue.includes('%');
        const numValue = parseFloat(finalValue.replace(/[€%,K]/g, ''));
        
        let currentValue = 0;
        const increment = numValue / 30;
        const timer = setInterval(() => {
            currentValue += increment;
            if (currentValue >= numValue) {
                currentValue = numValue;
                clearInterval(timer);
            }
            
            let displayValue = Math.floor(currentValue);
            if (isEuro) {
                displayValue = '€' + (currentValue / 1000).toFixed(1) + 'K';
            } else if (isPercentage) {
                displayValue = currentValue.toFixed(1) + '%';
            } else if (finalValue.includes('K')) {
                displayValue = (currentValue / 1000).toFixed(1) + 'K';
            } else if (finalValue.includes(',')) {
                displayValue = currentValue.toLocaleString();
            }
            
            stat.textContent = displayValue;
        }, 50);
    });
}

// Run animation when page loads
window.addEventListener('load', function() {
    setTimeout(animateStats, 500);
});