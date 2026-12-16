@extends('layouts.app')

@section('title', 'Nouveau distributeur')

@section('content')
    <div class="page-header">
        <h1>Nouveau distributeur</h1>
    </div>

    @include('distributeurs.form')
@endsection
