function animateStats() {
    const stats = document.querySelectorAll('.stat-mini-value');
    stats.forEach((stat, index) => {
        const finalValue = parseInt(stat.textContent);
        let currentValue = 0;
        const increment = finalValue / 50;

        const timer = setInterval(() => {
            currentValue += increment;
            if (currentValue >= finalValue) {
                currentValue = finalValue;
                clearInterval(timer);
            }
            stat.textContent = Math.floor(currentValue);
        }, 20 + (index * 10));
    });
}

setTimeout(animateStats, 500);

function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

function handleResize() {
    const sidebar = document.getElementById('sidebar');
    if (sidebar && window.innerWidth > 768) {
        sidebar.classList.remove('show');
    }
}

window.addEventListener('resize', debounce(handleResize, 250));

const sidebar = document.getElementById('sidebar');
const mobileMenuBtn = document.getElementById('mobileMenuBtn');

mobileMenuBtn?.addEventListener('click', (e) => {
    e.stopPropagation();
    sidebar?.classList.toggle('show');
});

document.addEventListener('click', (e) => {
    if (sidebar?.classList.contains('show') && !sidebar.contains(e.target) && e.target !== mobileMenuBtn) {
        sidebar.classList.remove('show');
    }
});

window.addEventListener('scroll', () => {
    if (sidebar?.classList.contains('show')) {
        sidebar.classList.remove('show');
    }
});

document.addEventListener('DOMContentLoaded', function () {
    const coverUpload = document.getElementById("coverUpload");
    const coverFile = document.getElementById("coverFile");

    if (coverUpload && coverFile) {
        coverUpload.addEventListener("click", function () {
            coverFile.click();
        });
    }
});

function convertYouTubeUrl(url) {
    const match = url.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^\s&]+)/);
    return match ? `https://www.youtube.com/embed/${match[1]}` : url;
}

window.openMedia = (url, type) => {
    const modal = document.getElementById('mediaModal');
    const content = document.getElementById('mediaContent');
    modal.style.display = 'flex';

    if (type === 'video') {
        const embedUrl = convertYouTubeUrl(url);
        content.innerHTML = `<iframe src="${embedUrl}" frameborder="0" allowfullscreen 
                             style="width:100%; height:100%; border-radius:8px;"></iframe>`;
    } else if (type === 'audio') {
        content.innerHTML = `<audio controls style="width:100%; height:50px;">
                                <source src="${url}" type="audio/mpeg">
                                Votre navigateur ne supporte pas l’audio.
                             </audio>`;
    } else {
        content.innerHTML = `<p style="color:white;">Type de média non pris en charge.</p>`;
    }
};

window.closeMedia = () => {
    const modal = document.getElementById('mediaModal');
    const content = document.getElementById('mediaContent');
    modal.style.display = 'none';
    content.innerHTML = '';
};

document.getElementById('mediaModal')?.addEventListener('click', function(e) {
    if (e.target === this) closeMedia();
});

tinymce.init({
    selector: '#videoDescription',
    height: 300,
    menubar: false,
    plugins: [
        'advlist autolink lists link image charmap preview anchor',
        'searchreplace visualblocks code fullscreen',
        'insertdatetime media table paste code help wordcount'
    ],
    toolbar: "undo redo | styles | bold italic underline strikethrough | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image",
    content_style: "body { font-family:Helvetica,Arial,sans-serif; font-size:14px }"
});
