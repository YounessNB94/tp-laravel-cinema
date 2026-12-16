@php
    $date = old('date', isset($seance) ? $seance->debut_seance->format('Y-m-d') : '');
    $heure = old('heure', isset($seance) ? $seance->debut_seance->format('H:i') : '');
@endphp

<form class="seance-form" action="{{ isset($seance) ? route('seances.update', $seance) : route('seances.store') }}" method="POST">
    @csrf
    @isset($seance)
        @method('PUT')
    @endisset

    <fieldset>
        <legend>Projection</legend>
        <label>
            Film
            <select name="id_film" required>
                <option value="">Choisir un film</option>
                @foreach ($films as $film)
                    <option value="{{ $film->id_film }}" @selected(old('id_film', $seance->id_film ?? null) == $film->id_film)>{{ $film->titre }}</option>
                @endforeach
            </select>
            <x-field-error field="id_film" />
        </label>
        <div class="seance-time">
            <label>
                Date
                <input type="date" name="date" min="1000-01-01" max="9999-12-31" value="{{ is_string($date) ? $date : '' }}" required>
                <x-field-error field="date" />
            </label>
            <label>
                Heure
                <input type="time" name="heure" value="{{ is_string($heure) ? $heure : '' }}" required>
                <x-field-error field="heure" />
            </label>
        </div>
        <label>
            Salle
            <select name="id_salle" required>
                <option value="">Choisir une salle</option>
                @foreach ($salles as $salle)
                    <option value="{{ $salle->id_salle }}" @selected(old('id_salle', $seance->id_salle ?? null) == $salle->id_salle)>{{ $salle->libelle() }}</option>
                @endforeach
            </select>
            <x-field-error field="id_salle" />
        </label>
    </fieldset>

    <fieldset>
        <legend>Équipe</legend>
        @foreach ($postes as $champ => [$label, $fonction])
            <label>
                {{ $label }}
                <select name="{{ $champ }}" required>
                    <option value="">Choisir une personne</option>
                    @foreach ($employes->get($fonction, []) as $employe)
                        <option value="{{ $employe->id_personne }}" @selected(old($champ, $seance->{$champ} ?? null) == $employe->id_personne)>
                            {{ $employe->personne->nom }} {{ $employe->personne->prenom }}
                        </option>
                    @endforeach
                </select>
                <x-field-error :field="$champ" />
            </label>
        @endforeach
    </fieldset>

    <div class="seance-actions">
        <a href="{{ route('seances.index') }}">Annuler</a>
        <x-action-button type="submit">{{ isset($seance) ? 'Enregistrer les modifications' : 'Créer la séance' }}</x-action-button>
    </div>
</form>
