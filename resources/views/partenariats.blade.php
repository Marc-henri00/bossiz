@extends('layouts.app')

@section('title', 'Partenariats - Bossiz Sénégal')

@section('content')

<!-- HERO -->
<section class="hero" style="background-image: url('{{ asset('images/part.jpg') }}');">
    <div>
        <h1>Nos Partenariats</h1>
        <p>
            Un réseau exclusif de partenaires premium pour offrir à nos clients <br>
            des expériences uniques, élégantes et mémorables.
        </p>
    </div>
</section>


<!-- PRÉSENTATION -->
<section class="section">
    <h2>Un réseau d'excellence</h2>

    <p class="max-w-600">
        Nous collaborons avec des hôtels, restaurants, spas, agences touristiques, <br>
        chauffeurs privés et experts locaux soigneusement <br>sélectionnés pour leur qualité
        de service et leur sens du détail.
    </p>
</section>


<!-- PARTENAIRES (CARDS) -->
<section class="section" style="background: var(--green);">
    <h2>Nos partenaires</h2>

    <div class="cards">

        <div class="card">
            <img src="{{ asset('images/hotelz.jpg') }}" alt="Hôtel">
            <h3>Hôtels & Resorts</h3>
            <p>Établissements premium pour un confort et un service irréprochable.</p>
        </div>

        <div class="card">
            <img src="{{ asset('images/restos.jpg') }}" alt="Restaurant">
            <h3>Restaurants Gastronomiques</h3>
            <p>Tables raffinées et expériences culinaires uniques.</p>
        </div>

        <div class="card">
            <img src="{{ asset('images/spa.jpg') }}" alt="Spa & Bien-être">
            <h3>Spas & Bien-être</h3>
            <p>Moments de détente, soins et relaxation premium.</p>
        </div>

        <div class="card">
            <img src="{{ asset('images/gide.jpg') }}" alt="Guides locaux">
            <h3>Guides & Agences Locales</h3>
            <p>Découvertes authentiques, excursions et expériences culturelles.</p>
        </div>

    </div>
</section>


<!-- AVANTAGES EXCLUSIFS -->
<section class="section">
    <h2>Avantages Exclusifs Bossiz</h2>

    <ul class="max-w-600" style="margin:auto; text-align:left; line-height:1.9; font-size:1.15rem;">
        <li>-Réductions et tarifs préférentiels</li>
        <li>- Priorité sur les réservations premium</li>
        <li>- Expériences personnalisées sur demande</li>
        <li>- Assistance 24/7 pour nos clients</li>
        <li>- Accès à des services haute valeur</li>
    </ul>

    <a href="{{ route('contact') }}" class="cta" style="margin-top:45px;">Devenir partenaire</a>
</section>

@endsection
