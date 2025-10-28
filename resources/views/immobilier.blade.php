@extends('layouts.app')

@section('title', 'Conciergerie Immobilière - Bossiz Sénégal')

@section('content')

<!-- HERO -->
<section class="hero" style="background-image: url('{{ asset('images/imob.jpg') }}');">
    <div>
        <h1>Conciergerie Immobilière Premium</h1>
        <p>Nous gérons votre bien en toute sérénité, avec service luxe et optimisation professionnelle.</p>

        <a href="#confier" class="cta">Confier mon bien</a>
    </div>
</section>


<!-- OFFRES -->
<section class="section" style="background: var(--green);">
    <h2>Nos Offres</h2>

    <div class="cards">
        <div class="card">
            <h3>Gestion Complète</h3>
            <p>Ménage, check-in/check-out, gestion voyageurs, maintenance & optimisation permanente.</p>
        </div>

        <div class="card">
            <h3>Offres Personnalisées</h3>
            <p>Solutions adaptées selon votre bien : studio, appartement, villa ou multi-biens.</p>
        </div>

        <div class="card">
            <h3>Optimisation Maximale</h3>
            <p>Photos professionnelles, tarifs dynamiques, descriptions optimisées & stratégie de visibilité.</p>
        </div>
    </div>
</section>


<!-- FORMULAIRE CONFIER UN BIEN -->
<section id="confier" class="section">
    <h2>Confier mon bien</h2>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('confier.bien') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Nom complet</label>
        <input type="text" name="nom" required placeholder="Votre nom">

        <label>Contact / Email</label>
        <input type="text" name="contact" required placeholder="Email ou téléphone">

        <label>Type de bien</label>
        <select name="type" required>
            <option value="">Sélectionnez</option>
            <option value="studio">Studio</option>
            <option value="appartement">Appartement</option>
            <option value="villa">Villa</option>
            <option value="autre">Autre</option>
        </select>

        <label>Adresse du bien</label>
        <input type="text" name="adresse" required placeholder="Ville / Quartier">

        <label>Photos du bien</label>
        <input type="file" name="photos[]" multiple>

        <label>Description / Détails supplémentaires</label>
        <textarea name="details" rows="4" placeholder="Détails, particularités, demandes…"></textarea>

        <button type="submit" class="cta">Envoyer</button>
    </form>
</section>

@endsection
