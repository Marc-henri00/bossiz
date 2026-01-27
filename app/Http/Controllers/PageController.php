<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;

class PageController extends Controller
{
    public function accueil() { return view('accueil'); }
    public function voyage() { return view('voyage'); }
    public function immobilier() { return view('immobilier'); }
    public function confierBien() { return view('confier-bien'); }
    public function innovation() { return view('innovation'); }
    public function partenariats() { return view('partenariats'); }
    public function apropos() { return view('apropos'); }
    public function contact() { return view('contact'); }

    /**
     * Traite la réservation de voyage
     */
    public function storeReservation(Request $request)
    {
        // Validation - doit matcher exactement les champs du formulaire
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'package' => 'required|string',
            'message' => 'nullable|string',
        ]);

        // Sauvegarde la réservation en base de données
        Reservation::create($validated);

        return redirect()->route('reservation.confirmation')->with('success', 'Votre réservation a été reçue. Nous vous contacterons bientôt !');
    }

    /**
     * Affiche la page de confirmation de réservation
     */
    public function reservationConfirmation()
    {
        return view('reservation-confirmation');
    }
}
