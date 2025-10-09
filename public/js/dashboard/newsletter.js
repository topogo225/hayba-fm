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

$(document).ready(function() {
    $('#contentEditor').summernote({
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
