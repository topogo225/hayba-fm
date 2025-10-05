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

// Animate stats on page load
function animateStats() {
    const statValues = document.querySelectorAll('.stat-value');
    
    statValues.forEach(stat => {
        const finalValue = stat.textContent;
        const isEuro = finalValue.includes('€');
        const numValue = parseFloat(finalValue.replace(/[€K]/g, ''));
        
        let currentValue = 0;
        const increment = numValue / 30;
        const timer = setInterval(() => {
            currentValue += increment;
            if (currentValue >= numValue) {
                currentValue = numValue;
                clearInterval(timer);
            }
            
            let displayValue;
            if (isEuro) {
                if (finalValue.includes('K')) {
                    displayValue = '€' + (currentValue).toFixed(1) + 'K';
                } else {
                    displayValue = '€' + Math.floor(currentValue);
                }
            } else {
                displayValue = Math.floor(currentValue);
            }
            
            stat.textContent = displayValue;
        }, 50);
    });
}

// Add hover effect to donation cards
document.querySelectorAll('.donation-card').forEach(card => {
    card.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-4px)';
    });
    
    card.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(-2px)';
    });
});

// Add CSS animation for pulse effect
const style = document.createElement('style');
style.textContent = `
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.2); }
        100% { transform: scale(1); }
    }
`;
document.head.appendChild(style);