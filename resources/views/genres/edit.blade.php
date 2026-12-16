@extends('layouts.app')

@section('title', 'Modifier le genre')

@section('content')
    <div class="page-header">
        <h1>Modifier le genre</h1>
    </div>

    @include('genres.form')
@endsection
