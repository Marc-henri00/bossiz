@extends('layouts.app')

@section('title', 'À propos - Bossiz Sénégal')

@section('content')

<!-- HERO -->
<section class="hero" style="background-image: url('{{ asset('images/logo2.jpg') }}');">
    <div>
        <h1>À propos de Bossiz Sénégal</h1>
        <p>
            Offrir des expériences uniques, premium et mémorables à nos clients grâce à un réseau
            d'excellence et un service irréprochable.
        </p>
    </div>
</section>

<!-- NOTRE HISTOIRE -->
<section class="section">
    <h2>Notre Histoire</h2>
    <p class="max-w-600">
        Fondée avec la vision de connecter les voyageurs aux meilleures expériences locales,<br>
        Bossiz Sénégal est devenue une référence en matière de services premium et personnalisés. <br>
        Nous croyons en l'excellence, l'élégance et l'authenticité.
    </p>
</section>

<!-- NOTRE MISSION -->
<section class="section" style="background: var(--green); color: var(--black);">
    <h2>Notre Mission</h2>
    <p class="max-w-600" style="margin:auto;">
        Créer des expériences inoubliables pour chaque client, en sélectionnant les meilleurs
        partenaires et en offrant un accompagnement personnalisé, fiable et constant.
    </p>
</section>

<!-- ÉQUIPE -->
<section class="section">
    <h2>Notre Équipe</h2>
    <div class="team-cards">

        <div class="team-card">
            <img src="{{ asset('images/team1.jpg') }}" alt="CEO">
            <h3>Emmanuelle Victoire</h3>
            <p>Fondatrice & CEO</p>
        </div>

        <div class="team-card">
            <img src="{{ asset('images/team2.jpg') }}" alt="Directeur Marketing">
            <h3>Alexandre Diop</h3>
            <p>Directeur Marketing</p>
        </div>

        <div class="team-card">
            <img src="{{ asset('images/team3.jpg') }}" alt="Responsable Partenariats">
            <h3>Sophie Ndiaye</h3>
            <p>Responsable Partenariats</p>
        </div>

    </div>
</section>

<!-- CONTACT / CTA -->
<section class="section">
    <h2>Rejoignez-nous</h2>
    <p class="max-w-600">
        Vous souhaitez collaborer ou en savoir plus sur Bossiz Sénégal ? N'hésitez pas à nous contacter.
    </p>
    <a href="{{ route('contact') }}" class="cta">Contactez-nous</a>
</section>

@endsection
