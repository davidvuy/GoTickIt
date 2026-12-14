{{--
    Startscherm "Vandaag".
    Voorlopig tonen we de lege toestand uit Figma (home_empty).
    De echte lijst "eerst gebruiken" komt pas als de voorraad-API klaar is,
    want we tonen geen nepdata alsof het al werkt.
--}}
@extends('layouts.app')

@section('title', 'Vandaag')

@section('content')
    <div class="page-heading">
        <h1>Vandaag</h1>
        <p>Haal het meeste uit je voorraad.</p>
    </div>

    <section class="card">
        <x-icon name="bag" size="32" class="card-icon" />
        <h2 class="card-title">Je keuken is nog leeg</h2>
        <p class="card-text">Voeg je eerste boodschappen toe.</p>
        {{-- Gaat voorlopig naar de "komt later"-pagina van Scan --}}
        <a href="{{ route('scan') }}" class="button button-lime">Scan je eerste ticket</a>
    </section>

    <section>
        <div class="section-heading">
            <h2>Vanavond koken</h2>
        </div>
        <p class="muted">Voeg producten toe om recepten te vinden.</p>
    </section>
@endsection
