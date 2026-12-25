@extends('layouts.app')

@section('title', $title)

@section('content')
    <div class="page-heading">
        <h1 class="page-title-small">{{ $title }}</h1>
        <p>{{ $message }}</p>
    </div>
    <a href="{{ route('home') }}" class="button button-lime">Terug naar Vandaag</a>
@endsection
