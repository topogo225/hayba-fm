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

const amountButtons = document.querySelectorAll('.amount-btn');
amountButtons.forEach(button => {
    button.addEventListener('click', function() {
        amountButtons.forEach(btn => btn.classList.remove('active'));
        this.classList.add('active');
        
        const amount = this.getAttribute('data-amount');
        document.getElementById('customAmount').value = amount;
    });
});

const customAmountInput = document.getElementById('customAmount');
customAmountInput.addEventListener('input', function() {
    amountButtons.forEach(btn => btn.classList.remove('active'));
});

// Payment buttons functionality
const paymentButtons = document.querySelectorAll('.payment-btn');
paymentButtons.forEach(button => {
    button.addEventListener('click', function() {
        paymentButtons.forEach(btn => btn.classList.remove('active'));
        this.classList.add('active');
    });
});

// Navbar scroll effect
window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});

const paymentRadios = document.querySelectorAll('input[name="paymentMethod"]');
const cardPaymentInfo = document.getElementById('cardPaymentInfo');

paymentRadios.forEach(radio => {
    radio.addEventListener('change', function() {
        if (this.value === 'card') {
            cardPaymentInfo.style.display = 'block';
            cardPaymentInfo.querySelectorAll('input').forEach(input => {
                input.required = true;
            });
        } else {
            cardPaymentInfo.style.display = 'none';
            cardPaymentInfo.querySelectorAll('input').forEach(input => {
                input.required = false;
            });
        }
    });
});

document.addEventListener('DOMContentLoaded', function() {
    const selectedPayment = document.querySelector('input[name="paymentMethod"]:checked');
    if (selectedPayment && selectedPayment.value === 'card') {
        cardPaymentInfo.style.display = 'block';
    }
});