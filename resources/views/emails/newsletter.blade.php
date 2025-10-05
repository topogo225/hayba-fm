<h1>{{ $newsletter->title }}</h1>

<p><strong>Catégorie :</strong> {{ ucfirst($newsletter->category) }}</p>

<hr>

{!! $newsletter->content !!}
