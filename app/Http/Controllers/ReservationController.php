<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;

class ReservationController extends Controller
{
    public function store(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'package' => 'required|string',
            'message' => 'nullable|string',
        ]);

        // Création de la réservation
        Reservation::create($validated);

        // Redirection avec message de succès
        return redirect()->route('reservation.voyage')->with('success', 'Votre réservation a été enregistrée avec succès !');
    }
}
