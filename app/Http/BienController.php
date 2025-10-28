<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bien;
use Illuminate\Support\Facades\Storage;

class BienController extends Controller
{
    /**
     * Stocke un nouveau bien soumis par le formulaire.
     */
    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|string',
            'adresse' => 'nullable|string',
            'nombre_chambres' => 'nullable|integer|min:0',
            'nombre_salles_bain' => 'nullable|integer|min:0',
            'prix_nuit' => 'nullable|numeric|min:0',
            'photo_principale' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        // Upload photo principale
        $photoPath = null;
        if ($request->hasFile('photo_principale')) {
            $photoPath = $request->file('photo_principale')->store('biens', 'public');
        }

        // Création du bien
        Bien::create([
            'titre' => $request->titre,
            'description' => $request->description,
            'type' => $request->type,
            'adresse' => $request->adresse,
            'nombre_chambres' => $request->nombre_chambres,
            'nombre_salles_bain' => $request->nombre_salles_bain,
            'prix_nuit' => $request->prix_nuit,
            'photo_principale' => $photoPath,
        ]);

        return back()->with('success', 'Votre bien a été soumis avec succès. Nous vous contacterons bientôt.');
    }
}
