<link rel="stylesheet" href="{{ asset('css/translate.css') }}">

{{-- @vite("resources/css/translate.css") --}}

<a href="{{ route('user.index') }}" target="_blank" class="btn btn-sm btn-dark d-flex align-items-center gap-1">
    <i class="fas fa-external-link-alt"></i> Voir le site
</a>

<li class="nav-item nav-link">
    <div id="google_translate_element" class="translate-widget"></div>
</li>

<script type="text/javascript">
    function googleTranslateElementInit() {
        new google.translate.TranslateElement({
            pageLanguage: 'fr',
            includedLanguages: 'en,fr,sw,ar',
            layout: google.translate.TranslateElement.InlineLayout.SIMPLE
        }, 'google_translate_element');
    }
</script>

<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>