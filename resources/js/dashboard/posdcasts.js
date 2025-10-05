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

// Quand on clique sur le cadre
document.getElementById("audioUpload").addEventListener("click", function () {
    document.getElementById("audioFile").click();
});

// Quand on choisit un fichier audio
document.getElementById("audioFile").addEventListener("change", function (event) {
    const file = event.target.files[0];
    if (file) {
        const preview = document.getElementById("audioPreview");
        const player = document.getElementById("audioPlayer");
        
        // Crée une URL temporaire pour l'audio
        preview.src = URL.createObjectURL(file);
        
        // Affiche le player
        player.style.display = "block";
    }
});

// Quand on clique sur le cadre
document.getElementById("coverUpload").addEventListener("click", function () {
    document.getElementById("coverFile").click();
});

// Quand on choisit une image
document.getElementById("coverFile").addEventListener("change", function (event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function (e) {
            const preview = document.getElementById("coverPreview");
            preview.src = e.target.result;
            preview.style.display = "block";
            preview.style.width = "100%";
        };
        reader.readAsDataURL(file);
    }
});