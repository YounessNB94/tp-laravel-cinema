<div class="resource-actions">
    <a href="{{ route('films.edit', $film) }}">Modifier</a>
    <x-delete-form :action="route('films.destroy', $film)"
                   :confirm="'Supprimer le film « '.$film->titre.' » ?'" />
</div>
