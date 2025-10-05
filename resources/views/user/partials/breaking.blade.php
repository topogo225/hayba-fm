@php
    $breakingArticle = $articles->first();
    // @dd($breakingArticle)
@endphp

<div class="breaking-news">
    <div class="container">
        <div class="breaking-news-content">
            @if ($breakingArticle)
                <span class="breaking-label">URGENT</span>
                <span>{{ $breakingArticle->titre }}</span>
            @else
                <span class="breaking-label">INFO</span>
                <span>Restez connectés pour les dernières nouvelles en temps réel.</span>
            @endif
        </div>
    </div>
</div>
