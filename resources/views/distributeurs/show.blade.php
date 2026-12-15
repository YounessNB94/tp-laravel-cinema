@extends('layouts.app')

@section('title', $distributeur->nom)

@section('content')
    <div class="page-header">
        <a href="{{ route('films.index') }}">← Retour au catalogue</a>
        <h1>Distributeur · {{ $distributeur->nom }}</h1>
        @if ($distributeur->description)
            <p>{{ $distributeur->description }}</p>
        @endif
    </div>

    <h2>Films associés ({{ $films->total() }})</h2>
    @include('films.table')
@endsection
