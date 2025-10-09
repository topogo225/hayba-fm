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

document.getElementById("audioUpload").addEventListener("click", function () {
    document.getElementById("audioFile").click();
});

document.getElementById("audioFile").addEventListener("change", function (event) {
    const file = event.target.files[0];
    if (file) {
        const preview = document.getElementById("audioPreview");
        const player = document.getElementById("audioPlayer");
        
        preview.src = URL.createObjectURL(file);
        
        player.style.display = "block";
    }
});

document.getElementById("coverUpload").addEventListener("click", function () {
    document.getElementById("coverFile").click();
});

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