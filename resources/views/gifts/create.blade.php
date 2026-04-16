<h1>Créer un cadeau</h1>

@if ($errors->any())
    <div style="color: red; margin-bottom: 15px;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('gifts.store') }}">
    @csrf

    <div>
        <label>Nom :</label>
        <input type="text" name="name" placeholder="Nom" value="{{ old('name') }}">
    </div>
    
    <div>
        <label>URL :</label>
        <input type="text" name="url" placeholder="https://..." value="{{ old('url') }}">
    </div>
    
    <div>
        <label>Détails :</label>
        <textarea name="details">{{ old('details') }}</textarea>
    </div>
    
    <div>
        <label>Prix :</label>
        <input type="text" name="price" placeholder="Prix" value="{{ old('price') }}">
    </div>

    <button type="submit">Créer</button>
</form>