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
    $('#sondageDescription').summernote({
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

var pollModal = document.getElementById('pollModal');
pollModal.addEventListener('show.bs.modal', function (event) {
    var button = event.relatedTarget;

    var title = button.getAttribute('data-title');
    var description = button.getAttribute('data-description');
    var options = [
        button.getAttribute('data-option1'),
        button.getAttribute('data-option2'),
        button.getAttribute('data-option3'),
        button.getAttribute('data-option4')
    ].filter(opt => opt); // On enlève les options vides

    var date = button.getAttribute('data-date');
    var author = button.getAttribute('data-author');
    var status = button.getAttribute('data-status');

    pollModal.querySelector('#modalTitle').innerText = title;
    pollModal.querySelector('#modalDescription').innerHTML = description;
    pollModal.querySelector('#modalDate').innerText = date;
    pollModal.querySelector('#modalAuthor').innerText = author;

    var statusBadge = pollModal.querySelector('#modalStatus');
    statusBadge.innerText = status;
    statusBadge.className = 'badge ' + (status === 'En cours' ? 'bg-success' : 'bg-secondary');

    var optionsList = pollModal.querySelector('#modalOptionsList');
    optionsList.innerHTML = '';
    options.forEach((opt, index) => {
        var li = document.createElement('li');
        li.className = 'list-group-item d-flex justify-content-between align-items-center';
        li.innerHTML = `<span>Option ${index + 1}</span> <span>0 vote</span>`;
        li.insertAdjacentHTML('afterbegin', `<strong>${opt}</strong> `);
        optionsList.appendChild(li);
    });
});
