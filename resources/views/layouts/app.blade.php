<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Bossiz Sénégal')</title>

    <!-- CSRF obligatoire pour les formulaires -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
          crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-primary bg-white text-gray-900">

<!-- Navbar -->
<header>
    <div class="logo">
        <img src="{{ asset('images/logo2.jpg') }}" alt="Bossiz Sénégal">
    </div>

    <div class="hamburger" onclick="toggleMenu()">
        ☰
    </div>

    <nav id="menu">
        <a href="{{ route('accueil') }}">Accueil</a>
        <a href="{{ route('voyage') }}">Voyage</a>
        <a href="{{ route('immobilier') }}">Immobilier</a>
        <a href="{{ route('innovation') }}">Technologie</a>
        <a href="{{ route('partenariats') }}">Partenariats</a>
        <a href="{{ route('apropos') }}">À propos</a>
        <a href="{{ route('contact') }}">Contact</a>
    </nav>
</header>

<!-- Contenu principal -->
<main class="pt-24">
    @yield('content')
</main>

<!-- Footer -->
<footer class="footer">
    <div class="footer-left">
        <h3>Bossiz Sénégal</h3>
        <p>Votre partenaire d’excellence pour des expériences haut de gamme et durables.</p>

        <div>
            <h3 class="font-bold text-xl mb-4 text-green-700">Contact</h3>
            <p>Téléphone : +221 77 000 00 00</p>
            <p>Email :
                <a href="mailto:contact@bossiz.sn" class="text-green-600 hover:underline">
                    contact@bossiz.sn
                </a>
            </p>
            <p>WhatsApp : +221 77 000 00 00</p>
        </div>
    </div>

    <div class="footer-center">
        <h4>Liens utiles</h4>
        <ul>
            <li><a href="{{ route('accueil') }}">Accueil</a></li>
            <li><a href="{{ route('voyage') }}">Voyage</a></li>
            <li><a href="{{ route('immobilier') }}">Immobilier</a></li>
            <li><a href="{{ route('innovation') }}">Technologie</a></li>
            <li><a href="{{ route('partenariats') }}">Partenariats</a></li>
            <li><a href="{{ route('apropos') }}">À propos</a></li>
            <li><a href="{{ route('contact') }}">Contact</a></li>
        </ul>
    </div>

    <div class="footer-right">
        <h4>Suivez-nous</h4>
        <div class="social-icons">
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-linkedin-in"></i></a>
        </div>

        <p class="copyright">
            © 2025 Emmanuelle Victoire Bamba. Tous droits réservés.
        </p>
    </div>
</footer>

<!-- Bouton WhatsApp -->
<a href="https://wa.me/2250574958710" target="_blank" class="whatsapp-float">
    <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WhatsApp">
</a>

</body>
</html>
<form method="POST" action="/test-post">
    @csrf
    <button type="submit">TEST POST</button>
</form>
