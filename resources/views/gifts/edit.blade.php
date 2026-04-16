@extends('layouts.app')

@section('content')
<h1>Modifier le cadeau</h1>

<form method="POST" action="{{ route('gifts.update', $gift) }}">
    @csrf
    @method('PUT')

    <div style="margin-bottom: 10px;">
        <label>Nom :</label>
        <input type="text" name="name" value="{{ old('name', $gift->name) }}">
        @error('name')<div style="color: red;">{{ $message }}</div>@enderror
    </div>

    <div style="margin-bottom: 10px;">
        <label>URL :</label>
        <input type="text" name="url" value="{{ old('url', $gift->url) }}">
        @error('url')<div style="color: red;">{{ $message }}</div>@enderror
    </div>

    <div style="margin-bottom: 10px;">
        <label>Détails :</label>
        <textarea name="details">{{ old('details', $gift->details) }}</textarea>
        @error('details')<div style="color: red;">{{ $message }}</div>@enderror
    </div>

    <div style="margin-bottom: 10px;">
        <label>Prix :</label>
        <input type="text" name="price" value="{{ old('price', $gift->price) }}">
        @error('price')<div style="color: red;">{{ $message }}</div>@enderror
    </div>

    <button type="submit">Modifier</button>
</form>
@endsection