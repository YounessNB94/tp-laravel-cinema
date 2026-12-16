@foreach ([$seance->projectionniste, $seance->caissier, $seance->controleur] as $employe)
    <div>
        <strong>{{ $employe->fonction->nom }}</strong>
        {{ $employe->personne->nom }} {{ $employe->personne->prenom }}
    </div>
@endforeach
