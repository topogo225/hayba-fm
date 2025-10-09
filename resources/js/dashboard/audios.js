// Animation des statistiques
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
window.addEventListener('load', animateStats);

// Menu mobile
document.getElementById('mobileMenuBtn')?.addEventListener('click', function() {
    const sidebar = document.getElementById('sidebar');
    sidebar?.classList.toggle('show');
});
document.addEventListener('click', function(e) {
    const sidebar = document.getElementById('sidebar');
    const menuBtn = document.getElementById('mobileMenuBtn');
    if (window.innerWidth <= 768 && sidebar?.classList.contains('show') &&
        !sidebar.contains(e.target) && !menuBtn.contains(e.target)) {
        sidebar.classList.remove('show');
    }
});

// Tooltips Bootstrap
const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
tooltipTriggerList.map(el => new bootstrap.Tooltip(el));

// Fermeture du popup
document.getElementById('closeAudioPopup')?.addEventListener('click', function() {
    const popup = document.getElementById('audioPopup');
    const iframe = document.getElementById('audioIframe');

    iframe.src = ''; // stoppe la lecture
    popup.style.display = 'none';
});

ClassicEditor
.create(document.querySelector('#audioDescription'), {
    toolbar: [
        'undo', 'redo', '|',
        'heading', '|',
        'bold', 'italic', 'underline', 'strikethrough', '|',
        'alignment', '|',
        'bulletedList', 'numberedList', 'outdent', 'indent', '|',
        'link', 'imageUpload', 'insertTable', 'mediaEmbed', '|',
        'blockQuote', 'codeBlock', 'preview'
    ],
})
.then(editor => {
    console.log('CKEditor initialized', editor);
})
.catch(error => {
    console.error('CKEditor error:', error);
});