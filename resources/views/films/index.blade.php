@extends('layouts.app')

@section('title', 'Catalogue des films')

@section('content')

    <div class="page-header">
        <h1>Catalogue des films</h1>
        <p>{{ $films->total() }} films disponibles</p>
    </div>

    @include('films.table')
@endsection
