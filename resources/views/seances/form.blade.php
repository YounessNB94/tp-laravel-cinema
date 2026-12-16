@php
    $date = old('date', isset($seance) ? $seance->date_heure->format('Y-m-d') : '');
    $heure = old('heure', isset($seance) ? $seance->date_heure->format('H:i') : '');
    $salle = old('salle', $seance->salle ?? '');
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
            <select name="film_id" required>
                <option value="">Choisir un film</option>
                @foreach ($films as $film)
                    <option value="{{ $film->id }}" @selected(old('film_id', $seance->film_id ?? null) == $film->id)>{{ $film->titre }}</option>
                @endforeach
            </select>
            <x-field-error field="film_id" />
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
            <input name="salle" maxlength="255" placeholder="Ex. Salle 1" value="{{ is_string($salle) ? $salle : '' }}" required>
            <x-field-error field="salle" />
        </label>
    </fieldset>

    <fieldset>
        <legend>Équipe</legend>
        @foreach ($postes as $champ => $fonction)
            <label>
                {{ $fonction }}
                <select name="{{ $champ }}" required>
                    <option value="">Choisir une personne</option>
                    @foreach ($employes->get($fonction, []) as $employe)
                        <option value="{{ $employe->id }}" @selected(old($champ, $seance->{$champ} ?? null) == $employe->id)>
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
