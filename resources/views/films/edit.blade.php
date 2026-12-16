@extends('layouts.app')

@section('title', 'Modifier le film')

@section('content')
    <div class="page-header">
        <h1>Modifier le film</h1>
    </div>

    @include('films.form')
@endsection
