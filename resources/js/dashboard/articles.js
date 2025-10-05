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

tinymce.init({
    selector: '#articleDescription',
    height: 400,
    menubar: false,
    plugins: [
        "advlist", "anchor", "autolink", "charmap", "code", "fullscreen",
        "help", "image", "insertdatetime", "link", "lists", "media",
        "preview", "searchreplace", "table", "visualblocks",
    ],
    toolbar: "undo redo | styles | bold italic underline strikethrough | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image",
    content_style: "body { font-family:Helvetica,Arial,sans-serif; font-size:14px }"
});