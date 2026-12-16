@extends('layouts.app')

@section('title', $genre->nom)

@section('content')
    <div class="page-header">
        <a href="{{ route('genres.index') }}">← Retour à la liste des genres</a>
        <div class="resource-header">
            <h1>Genre · {{ $genre->nom }}</h1>
            <div class="resource-actions">
                <a href="{{ route('genres.edit', $genre) }}">Modifier</a>
                <x-delete-form :action="route('genres.destroy', $genre)"
                               :confirm="'Supprimer le genre « '.$genre->nom.' » ?'" />
            </div>
        </div>
        @if ($genre->description !== null)
            <p>{{ $genre->description }}</p>
        @endif
    </div>

    <h2>Films associés ({{ $films->total() }})</h2>
    @include('films.table')
@endsection
