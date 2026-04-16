<h1>{{ $gift->name }}</h1>

@if($gift->price)
    <p>Prix : {{ $gift->price }} €</p>
@endif

@if($gift->url)
    <p><a href="{{ $gift->url }}">Voir le produit</a></p>
@endif

@if($gift->details)
    <p>{{ $gift->details }}</p>
@endif