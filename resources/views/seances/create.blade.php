@extends('layouts.app')

@section('title', 'Nouvelle séance')

@section('content')
    <div class="page-header">
        <h1>Nouvelle séance</h1>
        <p>Tous les champs sont obligatoires. L'heure de fin est calculée avec la durée du film.</p>
    </div>

    <form class="seance-form" action="{{ route('seances.store') }}" method="POST">
        @csrf

        <fieldset>
            <legend>Projection</legend>
            <label>
                Film
                <select name="id_film" required>
                    <option value="">Choisir un film</option>
                    @foreach ($films as $film)
                        <option value="{{ $film->id_film }}" @selected(old('id_film') == $film->id_film)>{{ $film->titre }}</option>
                    @endforeach
                </select>
                @error('id_film') <span role="alert">{{ $message }}</span> @enderror
            </label>
            <div class="seance-time">
                <label>
                    Date
                    <input type="date" name="date" min="1000-01-01" max="9999-12-31" value="{{ is_string(old('date')) ? old('date') : '' }}" required>
                    @error('date') <span role="alert">{{ $message }}</span> @enderror
                </label>
                <label>
                    Heure de début
                    <input type="time" name="heure" value="{{ is_string(old('heure')) ? old('heure') : '' }}" required>
                    @error('heure') <span role="alert">{{ $message }}</span> @enderror
                </label>
            </div>
            <label>
                Salle
                <select name="id_salle" required>
                    <option value="">Choisir une salle</option>
                    @foreach ($salles as $salle)
                        <option value="{{ $salle->id_salle }}" @selected(old('id_salle') == $salle->id_salle)>
                            {{ $salle->libelle() }} ({{ $salle->places }} places)
                        </option>
                    @endforeach
                </select>
                @error('id_salle') <span role="alert">{{ $message }}</span> @enderror
            </label>
        </fieldset>

        <fieldset>
            <legend>Équipe</legend>
            @foreach ($postes as $champ => [$libelle, $fonction])
                <label>
                    {{ $libelle }}
                    <select name="{{ $champ }}" required>
                        <option value="">Choisir une personne</option>
                        @foreach ($employes->get($fonction, []) as $employe)
                            <option value="{{ $employe->id_personne }}" @selected(old($champ) == $employe->id_personne)>
                                {{ $employe->personne->nomComplet() }}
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
