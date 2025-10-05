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
        const numValue = parseFloat(finalValue.replace(/[K]/g, '')) * (finalValue.includes('K') ? 1000 : 1);
        
        let currentValue = 0;
        const increment = numValue / 30;
        const timer = setInterval(() => {
            currentValue += increment;
            if (currentValue >= numValue) {
                currentValue = numValue;
                clearInterval(timer);
            }
            
            let displayValue;
            if (finalValue.includes('K')) {
                displayValue = (currentValue / 1000).toFixed(1) + 'K';
            } else {
                displayValue = Math.floor(currentValue).toString();
            }
            
            stat.textContent = displayValue;
        }, 50);
    });
}

document.addEventListener("DOMContentLoaded", function () {
    const modal = document.getElementById("transactionModal");

    modal.addEventListener("show.bs.modal", function (event) {
        const button = event.relatedTarget; 
        const transaction = JSON.parse(button.getAttribute("data-transaction"));

        document.getElementById("modalReference").textContent = transaction.reference;
        document.getElementById("modalClient").textContent = transaction.client.user.nom + " " + transaction.client.user.prenom;
        document.getElementById("modalEmail").textContent = transaction.client.user.email;
        document.getElementById("modalMontant").textContent = transaction.montant + " FCFA";
        document.getElementById("modalMethode").textContent = transaction.moyen_paiement;
        document.getElementById("modalStatut").textContent = transaction.statut;
        document.getElementById("modalDate").textContent = new Date(transaction.date_validation).toLocaleString("fr-FR");
    });
});