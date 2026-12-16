@extends('layouts.app')

@section('title', 'Nouveau film')

@section('content')
    <div class="page-header">
        <h1>Nouveau film</h1>
    </div>

    @include('films.form')
@endsection
