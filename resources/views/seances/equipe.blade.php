@foreach (['ouvreur' => 'Ouvreur', 'technicien' => 'Technicien', 'menage' => 'Ménage'] as $poste => $label)
    <div>
        <strong>{{ $label }}</strong>
        {{ $seance->{$poste}?->nom }} {{ $seance->{$poste}?->prenom }}
    </div>
@endforeach
