@extends('layouts.app')

@section('title', 'Nouveau genre')

@section('content')
    <div class="page-header">
        <h1>Nouveau genre</h1>
    </div>

    @include('genres.form')
@endsection
