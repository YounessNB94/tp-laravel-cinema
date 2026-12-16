@php
    $nom = old('nom', $genre->nom ?? '');
@endphp

<form class="resource-form" method="POST"
      action="{{ isset($genre) ? route('genres.update', $genre) : route('genres.store') }}">
    @csrf
    @isset($genre)
        @method('PUT')
    @endisset

    <label for="nom">Nom du genre</label>
    <input id="nom" name="nom" maxlength="255" required value="{{ is_string($nom) ? $nom : '' }}"
           @error('nom') aria-invalid="true" aria-describedby="nom-error" @enderror>
    <x-field-error field="nom" />

    <div class="resource-actions">
        <a href="{{ route('genres.index') }}">Annuler</a>
        <x-action-button type="submit">{{ isset($genre) ? 'Enregistrer les modifications' : 'Créer le genre' }}</x-action-button>
    </div>
</form>
