@extends('layouts.app')

@section('title', 'Modifier le distributeur')

@section('content')
    <div class="page-header">
        <h1>Modifier le distributeur</h1>
    </div>

    @include('distributeurs.form')
@endsection
