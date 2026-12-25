@extends('layouts.app')

@section('title', $title)

@section('content')
    <h1 class="page-title-small">{{ $title }}</h1>
    <a href="{{ route('home') }}" class="button button-lime">Terug naar Vandaag</a>
@endsection
