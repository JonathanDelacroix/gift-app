@extends('layouts.app')

@section('content')
<h1>Liste des cadeaux</h1>

<a href="{{ route('gifts.create') }}">Ajouter un cadeau</a>

@foreach ($gifts as $gift)
    <div>
        <strong>{{ $gift->name }}</strong> - {{ $gift->price }} €

        <a href="{{ route('gifts.show', $gift) }}">Voir</a>
        <a href="{{ route('gifts.edit', $gift) }}">Modifier</a>

        <form action="{{ route('gifts.destroy', $gift) }}" method="POST" style="display:inline-block;">
            @csrf
            @method('DELETE')
            <button type="submit">Supprimer</button>
        </form>
    </div>
@endforeach
@endsection