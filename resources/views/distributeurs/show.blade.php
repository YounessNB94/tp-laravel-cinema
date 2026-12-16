@extends('layouts.app')

@section('title', $distributeur->nom)

@section('content')
    <div class="page-header">
        <a href="{{ route('films.index') }}">← Retour au catalogue</a>
        <h1>Distributeur · {{ $distributeur->nom }}</h1>
        <p>
            Tél. {{ $distributeur->telephone }}
            @if ($distributeur->ville)
                · {{ collect([$distributeur->adresse, $distributeur->cpostal, $distributeur->ville, $distributeur->pays])->filter()->implode(', ') }}
            @endif
        </p>
    </div>

    <h2>Films associés ({{ $films->total() }})</h2>
    @include('films.table')
@endsection
