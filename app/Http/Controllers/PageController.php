<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function accueil() { return view('accueil'); }
    public function voyage() { return view('voyage'); }
    public function reservationVoyage() { return view('reservation-voyage'); }
    public function immobilier() { return view('immobilier'); }
    public function confierBien() { return view('confier-bien'); }
    public function innovation() { return view('innovation'); }
    public function partenariats() { return view('partenariats'); }
    public function apropos() { return view('apropos'); }
    public function contact() { return view('contact'); }
}
