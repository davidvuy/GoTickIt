{{--
    Tijdelijke pagina voor tabs die nog niet af zijn.
    Zo kan je al overal naartoe klikken, zonder dat we doen alsof het scherm werkt.
    Is het echte scherm klaar? Dan verwijs je de route ernaar en mag dit weg.
--}}
@extends('layouts.app')

@section('title', $title)

@section('content')
    <div class="page-heading">
        {{-- $title komt uit routes/web.php --}}
        <h1>{{ $title }}</h1>
    </div>

    <section class="card">
        <h2 class="card-title">Komt later</h2>
        <p class="card-text">Hier wordt nog aan gewerkt.</p>
    </section>
@endsection
