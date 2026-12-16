@php
    $titre = old('titre', $film->titre ?? '');
    $synopsis = old('synopsis', $film->synopsis ?? '');
    $duree = old('duree', $film->duree ?? '');
    $dateSortie = old('date_sortie', isset($film) ? $film->date_sortie->format('Y-m-d') : '');
    $genreId = old('genre_id', $film->genre_id ?? null);
    $distributeurId = old('distributeur_id', $film->distributeur_id ?? null);
@endphp

<form class="resource-form" method="POST"
      action="{{ isset($film) ? route('films.update', $film) : route('films.store') }}">
    @csrf
    @isset($film)
        @method('PUT')
    @endisset

    <label for="titre">Titre</label>
    <input id="titre" name="titre" value="{{ is_string($titre) ? $titre : '' }}" maxlength="255" required
           @error('titre') aria-invalid="true" aria-describedby="titre-error" @enderror>
    <x-field-error field="titre" />

    <label for="synopsis">Synopsis</label>
    <textarea id="synopsis" name="synopsis" rows="5" required
              @error('synopsis') aria-invalid="true" aria-describedby="synopsis-error" @enderror>{{ is_string($synopsis) ? $synopsis : '' }}</textarea>
    <x-field-error field="synopsis" />

    <label for="duree">Durée (en minutes)</label>
    <input id="duree" name="duree" type="number" min="1" max="65535" required
           value="{{ is_scalar($duree) ? $duree : '' }}"
           @error('duree') aria-invalid="true" aria-describedby="duree-error" @enderror>
    <x-field-error field="duree" />

    <label for="date_sortie">Date de sortie</label>
    <input id="date_sortie" name="date_sortie" type="date" min="1000-01-01" max="9999-12-31" required
           value="{{ is_string($dateSortie) ? $dateSortie : '' }}"
           @error('date_sortie') aria-invalid="true" aria-describedby="date_sortie-error" @enderror>
    <x-field-error field="date_sortie" />

    <label for="genre_id">Genre</label>
    <select id="genre_id" name="genre_id" required @disabled($genres->isEmpty())
            @error('genre_id') aria-invalid="true" aria-describedby="genre_id-error" @enderror>
        <option value="">Choisir un genre</option>
        @foreach ($genres as $genre)
            <option value="{{ $genre->id }}" @selected($genreId == $genre->id)>{{ $genre->nom }}</option>
        @endforeach
    </select>
    @if ($genres->isEmpty())
        <p>Aucun genre disponible. <a href="{{ route('genres.create') }}">Créer un genre</a></p>
    @endif
    <x-field-error field="genre_id" />

    <label for="distributeur_id">Distributeur</label>
    <select id="distributeur_id" name="distributeur_id" required @disabled($distributeurs->isEmpty())
            @error('distributeur_id') aria-invalid="true" aria-describedby="distributeur_id-error" @enderror>
        <option value="">Choisir un distributeur</option>
        @foreach ($distributeurs as $distributeur)
            <option value="{{ $distributeur->id }}" @selected($distributeurId == $distributeur->id)>{{ $distributeur->nom }}</option>
        @endforeach
    </select>
    @if ($distributeurs->isEmpty())
        <p>Aucun distributeur disponible. <a href="{{ route('distributeurs.create') }}">Créer un distributeur</a></p>
    @endif
    <x-field-error field="distributeur_id" />

    <div class="resource-actions">
        <a href="{{ route('films.index') }}">Annuler</a>
        <x-action-button type="submit" :disabled="$genres->isEmpty() || $distributeurs->isEmpty()">
            {{ isset($film) ? 'Enregistrer les modifications' : 'Créer le film' }}
        </x-action-button>
    </div>
</form>
