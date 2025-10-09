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

// Transitions douces
document.addEventListener('DOMContentLoaded', function() {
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

    // Cover image preview
    const coverUpload = document.getElementById("coverUpload");
    const coverFile = document.getElementById("coverFile");
    const coverPreview = document.getElementById("coverPreview");

    if (coverUpload && coverFile && coverPreview) {
        coverUpload.addEventListener("click", () => coverFile.click());
        coverFile.addEventListener("change", function (event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    coverPreview.src = e.target.result;
                    coverPreview.style.display = "block";
                    coverPreview.style.width = "100%";
                };
                reader.readAsDataURL(file);
            }
        });
    }
});

// Lecture d'un lecteur embarqué Radio France
window.playAudio = (embedUrl, title = 'Lecture audio') => {
    const popup = document.getElementById('audioPopup');
    const iframe = document.getElementById('audioIframe');
    const titleEl = document.getElementById('audioPopupTitle');

    if (!embedUrl || !iframe) return;

    // Mise à jour du titre
    if (titleEl) titleEl.textContent = title;

    // Charger le lecteur Radio France
    iframe.src = embedUrl;

    // Afficher le popup centré
    popup.style.display = 'flex';
};

// Fermeture du popup
document.getElementById('closeAudioPopup')?.addEventListener('click', function() {
    const popup = document.getElementById('audioPopup');
    const iframe = document.getElementById('audioIframe');

    iframe.src = ''; // stoppe la lecture
    popup.style.display = 'none';
});

// summernote pour description audio
$(document).ready(function() {
  $('#audioDescription').summernote({
    height: 400,
    minHeight: null,
    maxHeight: null,
    focus: true,
    toolbar: [
      ['style', ['style']],
      ['font', ['bold', 'italic', 'underline', 'strikethrough', 'clear']],
      ['para', ['ul', 'ol', 'paragraph']],
      ['insert', ['link', 'picture', 'video', 'table', 'hr']],
      ['view', ['fullscreen', 'codeview', 'help']],
    ],
    styleTags: ['p', 'blockquote', 'pre', 'h1', 'h2', 'h3', 'h4'],
    placeholder: 'Écris ici la description de ton article...',
    fontNames: ['Helvetica', 'Arial', 'sans-serif'],
    fontSizes: ['10', '12', '14', '16', '18', '24', '36']
  });
});