@php
    $nom = old('nom', $distributeur->nom ?? '');
    $description = old('description', $distributeur->description ?? '');
@endphp

<form class="resource-form" method="POST"
      action="{{ isset($distributeur) ? route('distributeurs.update', $distributeur) : route('distributeurs.store') }}">
    @csrf
    @isset($distributeur)
        @method('PUT')
    @endisset

    <label for="nom">Nom du distributeur</label>
    <input id="nom" name="nom" maxlength="255" required value="{{ is_string($nom) ? $nom : '' }}"
           @error('nom') aria-invalid="true" aria-describedby="nom-error" @enderror>
    <x-field-error field="nom" />

    <label for="description">Description (facultative)</label>
    <textarea id="description" name="description" rows="5"
              @error('description') aria-invalid="true" aria-describedby="description-error" @enderror>{{ is_string($description) ? $description : '' }}</textarea>
    <x-field-error field="description" />

    <div class="resource-actions">
        <a href="{{ route('distributeurs.index') }}">Annuler</a>
        <x-action-button type="submit">{{ isset($distributeur) ? 'Enregistrer les modifications' : 'Créer le distributeur' }}</x-action-button>
    </div>
</form>
