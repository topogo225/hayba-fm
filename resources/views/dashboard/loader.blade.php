<div id="admin-loader" style="background-color:#0d6efd; position:fixed; top:0; left:0; width:100%; height:100%; z-index:9999; display:flex; align-items:center; justify-content:center;">
    <div class="loader-content text-center text-white">
        <div class="loader-icon mb-3">
            @if (file_exists(public_path('storage/haybalogo.png')))
                <img src="{{ asset('storage/haybalogo.png') }}" alt="Logo Hayba" style="width:150px; height:60px; object-fit:contain;">
            @else
                <i class="fas fa-cogs fa-3x"></i>
            @endif
        </div>

        <div class="loader-subtext fw-light">
            Chargement du tableau de bord...
            <br><small>Merci de patienter</small>
        </div>

        <div class="progress-bar mt-4" style="height:6px; background-color:rgba(255,255,255,0.3); border-radius:3px; overflow:hidden;">
            <div class="progress" id="loadingProgress" style="width:0%; height:100%; background-color:#fff;"></div>
        </div>
    </div>
</div>


<script>
    document.addEventListener("DOMContentLoaded", function () {
        const loader = document.getElementById('admin-loader');
        const progress = document.getElementById('loadingProgress');
        let width = 0;

        const interval = setInterval(() => {
            width += 2;
            progress.style.width = width + '%';
            if (width >= 100) {
                clearInterval(interval);
                setTimeout(() => {
                    loader.style.opacity = '0';
                    loader.style.transition = 'opacity 0.5s ease';
                    setTimeout(() => loader.style.display = 'none', 500);
                }, 300);
            }
        }, 30); 
    });
</script>
