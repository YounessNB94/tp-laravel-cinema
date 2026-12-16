@extends('layouts.app')

@section('title', 'Nouvelle séance')

@section('content')
    <div class="page-header">
        <h1>Nouvelle séance</h1>
        <p>Tous les champs sont obligatoires.</p>
    </div>

    @include('seances.form')
@endsection
