@props(['action', 'confirm' => 'Confirmer la suppression de cet élément ?'])

<form method="POST" action="{{ $action }}" class="delete-form"
      data-confirm="{{ $confirm }}" onsubmit="return window.confirm(this.dataset.confirm)">
    @csrf
    @method('DELETE')
    <x-action-button type="submit">{{ $slot->isEmpty() ? 'Supprimer' : $slot }}</x-action-button>
</form>
