@php
    $nom = old('nom', $genre->nom ?? '');
    $description = old('description', $genre->description ?? '');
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

    <label for="description">Description (facultative)</label>
    <textarea id="description" name="description" rows="5"
              @error('description') aria-invalid="true" aria-describedby="description-error" @enderror>{{ is_string($description) ? $description : '' }}</textarea>
    <x-field-error field="description" />

    <div class="resource-actions">
        <a href="{{ route('genres.index') }}">Annuler</a>
        <x-action-button type="submit">{{ isset($genre) ? 'Enregistrer les modifications' : 'Créer le genre' }}</x-action-button>
    </div>
</form>
