<div class="resource-actions">
    @if ($showLink ?? false)
        <a href="{{ route('seances.show', $seance) }}">Consulter</a>
    @endif
    <a href="{{ route('seances.edit', $seance) }}">Modifier</a>
    <x-delete-form :action="route('seances.destroy', $seance)"
                   :confirm="'Supprimer la séance de « '.$seance->film->titre.' » du '.$seance->date_heure->format('d/m/Y à H:i').' ('.$seance->salle.') ?'" />
</div>
