@php
    $titre = old('titre', $film->titre ?? '');
    $resum = old('resum', $film->resum ?? '');
    $duree_minutes = old('duree_minutes', $film->duree_minutes ?? '');
    $annee = old('annee_production', $film->annee_production ?? '');
    $genreId = old('id_genre', $film->id_genre ?? null);
    $distributeurId = old('id_distributeur', $film->id_distributeur ?? null);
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

    <label for="resum">Résumé</label>
    <textarea id="resum" name="resum" rows="5" maxlength="255"
              @error('resum') aria-invalid="true" aria-describedby="resum-error" @enderror>{{ is_string($resum) ? $resum : '' }}</textarea>
    <x-field-error field="resum" />

    <label for="duree_minutes">Durée (en minutes)</label>
    <input id="duree_minutes" name="duree_minutes" type="number" min="1" max="2147483647"
           value="{{ is_scalar($duree_minutes) ? $duree_minutes : '' }}"
           @error('duree_minutes') aria-invalid="true" aria-describedby="duree_minutes-error" @enderror>
    <x-field-error field="duree_minutes" />

    <label for="annee_production">Année de production</label>
    <input id="annee_production" name="annee_production" type="number" value="{{ is_scalar($annee) ? $annee : '' }}">
    <x-field-error field="annee_production" />

    @foreach (['date_debut_affiche' => 'Début d’affiche', 'date_fin_affiche' => 'Fin d’affiche'] as $champ => $label)
        @php($date = old($champ, isset($film) ? $film->{$champ}?->format('Y-m-d') : ''))
        <label for="{{ $champ }}">{{ $label }}</label>
        <input id="{{ $champ }}" name="{{ $champ }}" type="date" min="1000-01-01" max="9999-12-31"
               value="{{ is_string($date) ? $date : '' }}">
        <x-field-error :field="$champ" />
    @endforeach

    <label for="id_genre">Genre</label>
    <select id="id_genre" name="id_genre" @disabled($genres->isEmpty())
            @error('id_genre') aria-invalid="true" aria-describedby="id_genre-error" @enderror>
        <option value="">Choisir un genre</option>
        @foreach ($genres as $genre)
            <option value="{{ $genre->getKey() }}" @selected(is_scalar($genreId) && (string) $genreId === (string) $genre->getKey())>{{ $genre->nom }}</option>
        @endforeach
    </select>
    @if ($genres->isEmpty())
        <p>Aucun genre disponible. <a href="{{ route('genres.create') }}">Créer un genre</a></p>
    @endif
    <x-field-error field="id_genre" />

    <label for="id_distributeur">Distributeur</label>
    <select id="id_distributeur" name="id_distributeur" @disabled($distributeurs->isEmpty())
            @error('id_distributeur') aria-invalid="true" aria-describedby="id_distributeur-error" @enderror>
        <option value="">Choisir un distributeur</option>
        @foreach ($distributeurs as $distributeur)
            <option value="{{ $distributeur->getKey() }}" @selected(is_scalar($distributeurId) && (string) $distributeurId === (string) $distributeur->getKey())>{{ $distributeur->nom }}</option>
        @endforeach
    </select>
    @if ($distributeurs->isEmpty())
        <p>Aucun distributeur disponible. <a href="{{ route('distributeurs.create') }}">Créer un distributeur</a></p>
    @endif
    <x-field-error field="id_distributeur" />

    <div class="resource-actions">
        <a href="{{ route('films.index') }}">Annuler</a>
        <x-action-button type="submit">
            {{ isset($film) ? 'Enregistrer les modifications' : 'Créer le film' }}
        </x-action-button>
    </div>
</form>
