<div id="loader">
    <div class="loader-content">
        <div class="loader-icon">

            @if (file_exists(public_path('storage/haybalogo.png')))
                <img src="{{  asset('storage/haybalogo.png') }}" alt="Logo Hayba" style="width:150px; height:60px; object-fit:contain;">
                @else
                <i class="fas fa-broadcast-tower"></i>
            @endif

        </div>
        {{-- <div class="loader-text">HAYBA FM</div> --}}
        <div class="loader-subtext">La radio qui informe éduque et divertit. 
            <br>HAYBA FM la radio Moronienne du Monde.</div>
        <div class="progress-bar">
            <div class="progress" id="loadingProgress"></div>
        </div>
    </div>
</div>