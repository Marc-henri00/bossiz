@extends('layouts.app')

@section('title', 'Accueil - Bossiz Sénégal')

@section('content')

<!-- HERO -->
<section class="hero" style="background-image: url('{{ asset('images/hero-bg.jpg') }}');">
    <div>
        <h1>Bossiz Sénégal</h1>
        <p>Voyages, conciergerie & expériences haut de gamme.</p>

        <a href="{{ route('voyage') }}" class="cta">Découvrir nos voyages</a>
        <a href="{{ route('contact') }}" class="cta-outline">Confier mon bien</a>
    </div>
</section>


<!-- INTRO -->
<section class="section">
    <h2>Une conciergerie d’exception au Sénégal</h2>
    <p class="max-w-600">
        Nous accompagnons voyageurs et propriétaires avec une expertise sur-mesure,
        un sens du détail irréprochable et un réseau local exclusif.
    </p>

    <div class="img">
        <img src="{{ asset('images/experience.jpg') }}" alt="Expérience locale">
        <img src="{{ asset('images/séjour.jpg') }}" alt="Séjour sur-mesure">
        <img src="{{ asset('images/conciergerie - Copie.jpg') }}" alt="Conciergerie Bossiz Sénégal">
    </div>
</section>


<!-- POLES -->
<section class="section" style="background: var(--green);">
    <h2>Présentation des deux pôles</h2>

    <div class="cards">

        <!-- Pôle Voyage -->
        <div class="card">
            <h3>Conciergerie Voyage Bossiz Sénégal</h3>
            <p>
                Organisation de voyages, séjours sur mesure et expériences locales
                haut de gamme et éco-responsables.
            </p>
            <div class="img">
                <img src="{{ asset('images/holiday-house-1522051_1280-scaled.jpg') }}" alt="">
                <img src="{{ asset('images/plage.jpeg') }}" alt="">
                <img src="{{ asset('images/sejour.jpg') }}" alt="">
            </div>
        </div>

        <!-- Pôle Airbnb -->
        <div class="card">
            <h3>Conciergerie Airbnb / Immobilière</h3>
            <p>
                Gestion de biens immobiliers pour propriétaires (studios, villas,
                appartements) & services premium pour voyageurs.
            </p>
            <div class="img">
                <img src="{{ asset('images/imo.jpg') }}" alt="">
                <img src="{{ asset('images/voyage.jpg') }}" alt="">
                <img src="{{ asset('images/voyage2.jpg') }}" alt="">
            </div>
        </div>

    </div>
</section>

@endsection
