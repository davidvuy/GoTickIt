@extends('layouts.app')

@section('title', 'Voorraad')

@section('content')
    <h1>Voorraad</h1>

    <section class="card">
        <h2 class="card-title">Nog geen producten</h2>
        <p class="card-text">Voeg boodschappen toe via Scan.</p>
        <a href="{{ route('scan') }}" class="button button-lime">Producten toevoegen</a>
    </section>
@endsection
