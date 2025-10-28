@extends('layouts.app')

@section('title', 'Voyages Bossiz Sénégal')

@section('content')

<!-- HERO -->
<section class="hero" style="background-image: url('{{ asset('images/voyag.jpg') }}');">
    <div>
        <h1>Conciergerie Voyage</h1>
        <p>
            Nous offrons une expérience unique, fluide et adaptée à chaque voyageur : <br>
            tourisme, affaires ou escapade de luxe.
        </p>

        <a href="{{route('voyage')}}" class="cta">Réserver un voyage</a>
    </div>
</section>

<!-- PACKAGES -->
<section class="section">
    <h2>Nos Packages</h2><br><br><br>

    <div class="travel-cards">
        <div class="card1">
            <img src="{{ asset('images/aff.jpg') }}" alt="Voyage Affaires">
            <h3>Affaires</h3>
            <p>Transferts, hébergement haut standing, espaces de réunion & assistance locale.</p>
        </div>

        <div class="card1">
            <img src="{{ asset('images/fam.jpg') }}" alt="Voyage Famille">
            <h3>Famille</h3>
            <p>Hébergements confortables & activités adaptées pour petits et grands.</p>
        </div>

        <div class="card1">
            <img src="{{ asset('images/coup.jpg') }}" alt="Voyage Couple">
            <h3>Couples</h3>
            <p>Séjours romantiques & expériences exclusives en duo.</p>
        </div>
    </div>
</section>


<!-- EXPERIENCES LOCALES -->
   <section class="experiences">
    <h2>Expériences locales</h2>

    <div class="cards-grid">
        <div class="cart">
            <img src="{{ asset('images/cap4.jpg') }}" alt="Cours de cuisine">
            <p>Ateliers culinaires avec des chefs locaux.</p>
        </div>

        <div class="cart">
            <img src="{{ asset('images/cap3.jpg') }}" alt="Safari">
            <p>Safaris authentiques au cœur de la nature.</p>
        </div>

        <div class="cart">
            <img src="{{ asset('images/act1.jpg') }}" alt="balade">
            <p>Sessions d'escalade sur les montagnes.</p>
        </div>

        <div class="cart">
            <img src="{{ asset('images/sav.jpg') }}" alt="Cours de cuisine">
            <p>Découverte des saveurs locales.</p>
        </div>

        <div class="cart">
            <img src="{{ asset('images/act2.jpg') }}" alt="guide">
            <p>Explorations guidées uniques.</p>
        </div>

        <div class="cart">
            <img src="{{ asset('images/moce.jpg') }}" alt="ocean">
            <p>Moments inoubliables au bord de l’océan.</p>
        </div>
    </div>
</section>


<!-- FORMULAIRE DE RÉSERVATION -->
<section id="reservation" class="section">
    <h2>Réservez votre voyage</h2>

    <form action="{{ route('reservation.voyage') }}" method="POST">
        @csrf

        <label for="name">Nom</label>
        <input type="text" id="name" name="name" required placeholder="Votre nom">

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required placeholder="Votre email">

        <label for="package">Choisissez un package</label>
        <select id="package" name="package" required>
            <option value="">Sélectionnez</option>
            <option value="affaires">Affaires</option>
            <option value="famille">Famille</option>
            <option value="couples">Couples</option>
            <option value="groupes">Groupes</option>
        </select>

        <label for="message">Message (optionnel)</label>
        <textarea id="message" name="message" rows="4" placeholder="Détails supplémentaires"></textarea>

        <button type="submit" class="cta" >Réserver</button>
    </form>
</section>

@endsection
