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

tinymce.init({
    selector: '#contentEditor',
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

document.getElementById('coverImage').addEventListener('change', function(e) {
    const fileNameDiv = document.getElementById('fileName');
    if (this.files.length > 0) {
        fileNameDiv.textContent = 'Fichier sélectionné : ' + this.files[0].name;
        fileNameDiv.style.display = 'block';
        
        const file = this.files[0];
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                // Créer ou mettre à jour l'aperçu
                let preview = document.getElementById('imagePreview');
                if (!preview) {
                    preview = document.createElement('img');
                    preview.id = 'imagePreview';
                    preview.style.maxWidth = '100%';
                    preview.style.maxHeight = '200px';
                    preview.style.marginTop = '10px';
                    fileNameDiv.parentNode.appendChild(preview);
                }
                preview.src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    } else {
        fileNameDiv.style.display = 'none';
        const preview = document.getElementById('imagePreview');
        if (preview) preview.remove();
    }
});

// Animate cards on scroll
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver(function(entries) {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

// Observe all message cards
document.querySelectorAll('.message-card').forEach(card => {
    card.style.opacity = '0';
    card.style.transform = 'translateY(20px)';
    card.style.transition = 'all 0.6s ease';
    observer.observe(card);
});

// ça c'est pour le modal
document.querySelectorAll('.btn-view').forEach(button => {
    button.addEventListener('click', function () {

        const card = this.closest('.message-card');
        const title = card.querySelector('.message-title').textContent.trim();
        const date = card.querySelector('.message-meta span:first-child').textContent.trim();
        const category = card.dataset.category || 'Non spécifiée';
        const content = card.dataset.fullContent || 'Contenu non disponible';
        const author = card.dataset.author;

        document.getElementById('modalTitle').textContent = title;
        document.getElementById('modalDate').textContent = date;
        document.getElementById('modalCategory').textContent = category;
        document.getElementById('modalContent').innerHTML = content;
        document.getElementById('modalAuthor').textContent = author;

        const modal = new bootstrap.Modal(document.getElementById('newsletterModal'));
        modal.show();
    });
});
