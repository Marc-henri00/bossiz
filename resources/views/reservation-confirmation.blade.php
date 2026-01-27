@extends('layouts.app')

@section('title', 'Réservation - Bossiz')

@section('content')

<!-- HERO -->
<section class="hero" style="background-image: url('{{ asset('images/voyag.jpg') }}');">
    <div>
        <h1>Réservation Confirmée</h1>
        <p>Merci pour votre confiance !</p>
    </div>
</section>

<!-- CONTENU -->
<section class="section">
    <div class="container">
        @if(session('success'))
            <div class="alert alert-success" style="background-color: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
                ✅ {{ session('success') }}
            </div>
        @endif

        <div style="text-align: center; padding: 40px 0;">
            <h2>Votre réservation a été enregistrée !</h2>
            <p style="font-size: 16px; line-height: 1.6; margin-top: 20px;">
                Nous avons bien reçu votre demande de réservation de voyage. <br>
                Notre équipe vous contactera très bientôt pour confirmer les détails de votre voyage.
            </p>

            <div style="margin-top: 30px;">
                <a href="{{ route('voyage') }}" class="cta" style="display: inline-block; padding: 12px 30px; margin-right: 15px;">
                    Retour aux offres
                </a>
                <a href="{{ route('accueil') }}" class="cta" style="display: inline-block; padding: 12px 30px; background-color: #6c757d;">
                    Accueil
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
