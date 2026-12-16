@php
    $nom = old('nom', $distributeur->nom ?? '');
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

    @foreach (['telephone' => 'Téléphone', 'adresse' => 'Adresse', 'cpostal' => 'Code postal', 'ville' => 'Ville', 'pays' => 'Pays'] as $champ => $label)
        @php($valeur = old($champ, $distributeur->{$champ} ?? ''))
        <label for="{{ $champ }}">{{ $label }}</label>
        <input id="{{ $champ }}" name="{{ $champ }}" maxlength="255" @required($champ === 'telephone')
               value="{{ is_string($valeur) ? $valeur : '' }}"
               @error($champ) aria-invalid="true" aria-describedby="{{ $champ }}-error" @enderror>
        <x-field-error :field="$champ" />
    @endforeach

    <div class="resource-actions">
        <a href="{{ route('distributeurs.index') }}">Annuler</a>
        <x-action-button type="submit">{{ isset($distributeur) ? 'Enregistrer les modifications' : 'Créer le distributeur' }}</x-action-button>
    </div>
</form>
