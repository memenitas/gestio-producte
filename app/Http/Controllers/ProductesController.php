<?php

namespace App\Http\Controllers;

use App\Models\Producte;
use Illuminate\Http\Request;

class ProductesController extends Controller
{
    /**
     * Pas 3: Mostra el llistat de productes ordenats del més recent al més antic.
     */
    public function index()
    {
        $productes = Producte::orderBy('created_at', 'desc')->get();
        return view('productes.index', compact('productes'));
    }

    /**
     * Pas 3 i 4: Mostra el formulari per afegir un nou producte.
     */
    public function create()
    {
        return view('productes.create');
    }

    /**
     * Pas 3, 4 i 6: Valida les dades del formulari, desa el producte i envia un missatge flash.
     */
    public function store(Request $request)
    {
        // Validació dels camps del formulari (Pas 4.2)
        $dadesValidades = $request->validate([
            'nom' => 'required|string|max:255',
            'descripcio' => 'nullable|string',
            'preu' => 'required|numeric|min:0.01',
            'estoc' => 'required|integer|min:0',
        ], [
            'nom.required' => 'El nom del producte és obligatori.',
            'preu.required' => 'Has d\'indicar un preu vàlid.',
            'preu.min' => 'El preu ha de ser superior a 0.',
            'estoc.required' => 'L\'estoc inicial és obligatori.',
            'estoc.min' => 'L\'estoc no pot ser negatiu.',
        ]);

        // Gestionem el checkbox de visibilitat (Pas 5.2)
        $dadesValidades['visible'] = $request->has('visible');

        // Creem el registre a la base de dades
        Producte::create($dadesValidades);

        // Redirigim amb missatge flash d'èxit (Pas 6.2)
        return redirect()
            ->route('productes.index')
            ->with('success', 'Producte afegit correctament al catàleg.');
    }

    /**
     * Pas 3: Mostra els detalls d'un producte concret.
     */
    public function show($id)
    {
        $producte = Producte::findOrFail($id);
        return view('productes.show', compact('producte'));
    }

    /**
     * Pas 5.1: Incrementa en 1 unitat l'estoc d'un producte.
     */
    public function incrementarEstoc($id)
    {
        $producte = Producte::findOrFail($id);
        $producte->increment('estoc');

        return redirect()
            ->back()
            ->with('success', "Estoc de '{$producte->nom}' incrementat a {$producte->estoc} unitats.");
    }

    /**
     * Pas 5.1: Disminueix en 1 unitat l'estoc d'un producte (evitant valors negatius).
     */
    public function disminuirEstoc($id)
    {
        $producte = Producte::findOrFail($id);

        if ($producte->estoc > 0) {
            $producte->decrement('estoc');
            return redirect()
                ->back()
                ->with('success', "Estoc de '{$producte->nom}' reduït a {$producte->estoc} unitats.");
        }

        return redirect()
            ->back()
            ->with('error', "No es pot reduir més l'estoc de '{$producte->nom}' perquè ja és 0.");
    }
}
