@extends('layouts.app')

@section('title', $distributeur->nom)

@section('content')
    <div class="page-header">
        <a href="{{ route('distributeurs.index') }}">← Retour à la liste des distributeurs</a>
        <div class="resource-header">
            <h1>Distributeur · {{ $distributeur->nom }}</h1>
            <div class="resource-actions">
                <a href="{{ route('distributeurs.edit', $distributeur) }}">Modifier</a>
                <x-delete-form :action="route('distributeurs.destroy', $distributeur)"
                               :confirm="'Supprimer le distributeur « '.$distributeur->nom.' » ?'" />
            </div>
        </div>
        <p>Téléphone · {{ $distributeur->telephone }}</p>
        <p>{{ implode(' ', array_filter([$distributeur->adresse, $distributeur->cpostal, $distributeur->ville, $distributeur->pays])) }}</p>
    </div>

    <h2>Films associés ({{ $films->total() }})</h2>
    @include('films.table')
@endsection
