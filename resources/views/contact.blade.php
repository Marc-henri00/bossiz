@extends('layouts.app')

@section('title', 'Contact - Bossiz Sénégal')

@section('content')

<div class="contact-wrapper">
    <div class="left">
        <h2>Contactez-nous</h2>

        <p>Cocody Riviera 4, Ambassade de Chine, Rue F77</p>

        <p>Email : <strong>contact@bossiz.com</strong></p>

        <p>Téléphone : <strong>+225 0701676009 / +225 0594017492</strong></p>
    </div>

    <div class="right">
        <form action="#" method="GET">
            @csrf
            <input type="text" placeholder="Noms et prénoms">
            <input type="text" placeholder="Téléphone">
            <input type="email" placeholder="Adresse mail">
            <textarea placeholder="Votre message..."></textarea>
            <button type="submit">Envoyer</button>
        </form>
    </div>
</div>

@endsection