@extends('layouts.app')

@section('content')
<h1>Créer un cadeau</h1>

<form method="POST" action="{{ route('gifts.store') }}">
    @csrf

    <div style="margin-bottom: 10px;">
        <label>Nom :</label>
        <input type="text" name="name" placeholder="Nom" value="{{ old('name') }}">
        @error('name')<div style="color: red;">{{ $message }}</div>@enderror
    </div>
    
    <div style="margin-bottom: 10px;">
        <label>URL :</label>
        <input type="text" name="url" placeholder="https://..." value="{{ old('url') }}">
        @error('url')<div style="color: red;">{{ $message }}</div>@enderror
    </div>
    
    <div style="margin-bottom: 10px;">
        <label>Détails :</label>
        <textarea name="details">{{ old('details') }}</textarea>
        @error('details')<div style="color: red;">{{ $message }}</div>@enderror
    </div>
    
    <div style="margin-bottom: 10px;">
        <label>Prix :</label>
        <input type="text" name="price" placeholder="Prix" value="{{ old('price') }}">
        @error('price')<div style="color: red;">{{ $message }}</div>@enderror
    </div>

    <button type="submit">Créer</button>
</form>
@endsection