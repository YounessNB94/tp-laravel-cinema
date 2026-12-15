@extends('layouts.app')

@section('title', 'Nouvelle séance')

@section('content')
    <div class="page-header">
        <h1>Nouvelle séance</h1>
        <p>Tous les champs sont obligatoires.</p>
    </div>

    <form class="seance-form" action="{{ route('seances.store') }}" method="POST">
        @csrf

        <fieldset>
            <legend>Projection</legend>
            <label>
                Film
                <select name="film_id" required>
                    <option value="">Choisir un film</option>
                    @foreach ($films as $film)
                        <option value="{{ $film->id }}" @selected(old('film_id') == $film->id)>{{ $film->titre }}</option>
                    @endforeach
                </select>
                @error('film_id') <span role="alert">{{ $message }}</span> @enderror
            </label>
            <div class="seance-time">
                <label>
                    Date
                    <input type="date" name="date" min="1000-01-01" max="9999-12-31" value="{{ is_string(old('date')) ? old('date') : '' }}" required>
                    @error('date') <span role="alert">{{ $message }}</span> @enderror
                </label>
                <label>
                    Heure
                    <input type="time" name="heure" value="{{ is_string(old('heure')) ? old('heure') : '' }}" required>
                    @error('heure') <span role="alert">{{ $message }}</span> @enderror
                </label>
            </div>
            <label>
                Salle
                <input name="salle" maxlength="255" placeholder="Ex. Salle 1" value="{{ is_string(old('salle')) ? old('salle') : '' }}" required>
                @error('salle') <span role="alert">{{ $message }}</span> @enderror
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
                            <option value="{{ $employe->id }}" @selected(old($champ) == $employe->id)>
                                {{ $employe->personne->nom }} {{ $employe->personne->prenom }}
                            </option>
                        @endforeach
                    </select>
                    @error($champ) <span role="alert">{{ $message }}</span> @enderror
                </label>
            @endforeach
        </fieldset>

        <div class="seance-actions">
            <a href="{{ route('seances.index') }}">Annuler</a>
            <button class="seance-button" type="submit">Créer la séance</button>
        </div>
    </form>
@endsection
