@extends('layouts.app')

@section('title', 'Modifier la séance')

@section('content')
    <div class="page-header">
        <h1>Modifier la séance</h1>
        <p>Tous les champs sont obligatoires.</p>
    </div>

    @include('seances.form')
@endsection
