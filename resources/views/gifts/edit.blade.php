<h1>Modifier le cadeau</h1>

@if ($errors->any())
    <div style="color: red; margin-bottom: 15px;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('gifts.update', $gift) }}">
    @csrf
    @method('PUT')

    <div>
        <label>Nom :</label>
        <input type="text" name="name" value="{{ old('name', $gift->name) }}">
    </div>

    <div>
        <label>URL :</label>
        <input type="text" name="url" value="{{ old('url', $gift->url) }}">
    </div>

    <div>
        <label>Détails :</label>
        <textarea name="details">{{ old('details', $gift->details) }}</textarea>
    </div>

    <div>
        <label>Prix :</label>
        <input type="text" name="price" value="{{ old('price', $gift->price) }}">
    </div>

    <button type="submit">Modifier</button>
</form>