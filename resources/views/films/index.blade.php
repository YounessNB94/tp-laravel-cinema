@extends('layouts.app')

@section('title', 'Catalogue des films')

@section('content')

    <div class="page-header">
        <div class="resource-header">
            <h1>Catalogue des films</h1>
            <x-action-button :href="route('films.create')">Nouveau film</x-action-button>
        </div>
        <p>{{ $films->total() }} films disponibles</p>
    </div>

    @include('films.table', ['showActions' => true])
@endsection
