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
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'email' => 'required|email',
            'description' => 'nullable|string',
            'type' => 'required|string',
            'adresse' => 'nullable|string',
            'nombre_chambres' => 'nullable|integer|min:0',
            'nombre_salles_bain' => 'nullable|integer|min:0',
            'prix_nuit' => 'nullable|numeric|min:0',
            'photo_principale' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        // Upload photo principale
        if ($request->hasFile('photo_principale')) {
            $validated['photo_principale'] = $request->file('photo_principale')->store('biens', 'public');
        }

        // Création du bien
        Bien::create($validated);

        return redirect()->route('bien.confirmation')->with('success', 'Votre bien a été soumis avec succès. Nous vous contacterons bientôt.');
    }

    /**
     * Affiche la page de confirmation de confier un bien
     */
    public function confirmation()
    {
        return view('bien-confirmation');
    }
}
