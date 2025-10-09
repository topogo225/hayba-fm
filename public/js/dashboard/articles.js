const sidebar = document.getElementById('sidebar');
const mobileMenuBtn = document.getElementById('mobileMenuBtn');

mobileMenuBtn?.addEventListener('click', (e) => {
    e.stopPropagation(); // évite de fermer directement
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

document.getElementById("imageUpload").addEventListener("click", function () {
    document.getElementById("imageFile").click();
});

document.getElementById("imageFile").addEventListener("change", function (event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function (e) {
            const preview = document.getElementById("imagePreview");
            preview.src = e.target.result;
            preview.style.display = "block";
            preview.style.width = "100%";
        };
        reader.readAsDataURL(file);
    }
});

$(document).ready(function() {
  $('#articleDescription').summernote({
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