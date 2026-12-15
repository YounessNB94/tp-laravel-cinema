@extends('layouts.app')

@section('title', $genre->nom)

@section('content')
    <div class="page-header">
        <a href="{{ route('films.index') }}">← Retour au catalogue</a>
        <h1>Genre · {{ $genre->nom }}</h1>
        @if ($genre->description)
            <p>{{ $genre->description }}</p>
        @endif
    </div>

    <h2>Films associés ({{ $films->total() }})</h2>
    @include('films.table')
@endsection
