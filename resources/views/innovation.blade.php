@extends('layouts.app')

@section('title', 'Technologie & Innovation - Bossiz Sénégal')

@section('content')

<!-- HERO -->
<section class="hero" style="background-image: url('{{ asset('images/tech&.jpg') }}');">
    <div>
        <h1>Technologie & Innovation</h1>
        <p>
            Découvrez comment Bossiz intègre la technologie pour offrir un service de conciergerie <br>
            et de gestion innovant et fluide.
        </p>
    </div>
</section>


<!-- APPLICATION MOBILE -->
<section class="section">
    <div class="container" style="display: flex; align-items: center; gap: 60px; flex-wrap: wrap;">
        
        <div style="flex: 1; min-width: 300px;">
            <h2>Application Mobile Bossiz</h2>
            <p>
                Une application complète pour gérer voyages, séjours, propriétés et services de conciergerie.
                Interface intuitive, gain de temps, pilotage simplifié.
            </p>

            <a href="#" class="cta">Télécharger l'application</a>
        </div>

        <div style="flex: 1; min-width: 300px;">
            <img src="{{ asset('images/apboss.jpg') }}" alt="Application mobile Bossiz" style="width:100%; border-radius:14px; box-shadow:0 8px 25px rgba(0,0,0,0.12);">
        </div>

    </div>
</section>


<!-- CHATBOT -->
<section class="section" style="background: var(--green);">
    <h2>Chatbot disponible 24/7</h2>

    <p class="max-w-600">
        Notre assistant intelligent répond instantanément à toutes vos demandes,
        accompagne voyageurs et propriétaires, et s'améliore continuellement pour offrir une
        expérience sur-mesure.
    </p>

    <img src="{{ asset('images/chatb.jpg') }}" alt="Chatbot Bossiz"
         style="width: 65%; max-width: 420px; border-radius:14px; box-shadow:0 8px 25px rgba(0,0,0,0.12); margin-top:40px;">
</section>


<!-- GESTION EN LIGNE -->
<section class="section">
    <div class="container" style="display: flex; align-items: center; gap: 60px; flex-wrap: wrap;">
        
        <div style="flex: 1; min-width: 300px;">
            <h2>Gestion en ligne</h2>
            <p>
                Interface web sécurisée pour suivre vos activités en temps réel,
                gérer vos réservations et optimiser vos décisions.
            </p>
        </div>

        <div style="flex: 1; min-width: 300px;">
            <img src="{{ asset('images/gest.jpg') }}" alt="Gestion en ligne Bossiz"
                 style="width:100%; border-radius:14px; box-shadow:0 8px 25px rgba(0,0,0,0.12);">
        </div>

    </div>
</section>

@endsection
