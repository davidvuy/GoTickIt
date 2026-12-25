@extends('layouts.app')

@section('title', 'Vandaag')

@section('content')
    <div class="page-heading">
        <h1>Vandaag</h1>
        <p>Haal het meeste uit je voorraad.</p>
    </div>

    <section class="card">
        <x-icon name="bag-lime" size="35" />
        <h2 class="card-title">Je keuken is nog leeg</h2>
        <p class="card-text">Voeg je eerste boodschappen toe.</p>
        <a href="{{ route('scan') }}" class="button button-lime">Scan je eerste ticket</a>
    </section>
@endsection
