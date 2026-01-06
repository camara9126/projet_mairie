<?php

namespace App\Http\Controllers;

use App\Models\demande;
use App\Models\mairie;
use Illuminate\Contracts\Support\ValidatedData;
use Illuminate\Http\Request;

class DemandeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'telephone' => 'required|string|max:9',
            'registre' => 'required|string|max:255',
            'exemplaire' => 'required|string|max:255',
            'mairie_id' => 'required|exists:mairies,id',
            'mairie' => 'required|string|max:255',
        ]);
        //dd($validatedData);
        demande::create($validatedData);
        return redirect()->back()->with('success', 'Demande soumies avec success!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $demande = demande::findOrFail($id);
        $demande->delete();

        return redirect()->back()->with('success', 'Demande supprimée avec succès!');
    }

    public function attente()
    {
        $demandes = demande::where('statut', 'en attente')->get();
        $mairie = mairie::all();

        return view('dashboard.demande.attentes', compact('demandes', 'mairie'));
    }

    public function termine()
    {
        $demandes = demande::where('statut', 'terminee')->get();
        $mairie = mairie::all();

        return view('dashboard.demande.terminees', compact('demandes', 'mairie'));
    }

    public function refuse()
    {
        $demandes = demande::where('statut', 'refusee')->get();
        $mairie = mairie::all();

        return view('dashboard.demande.refusees', compact('demandes', 'mairie'));
    }

    // Valider une demande
    public function valider($id)
    {
        $demande = demande::findOrFail($id);
        $demande->statut = 'terminee';
        $demande->save();

        return redirect()->back()->with('success', 'Demande validée avec succès!');
    }

    // Refuser une demande
    public function refuser($id)
    {
        $demande = demande::findOrFail($id);
        $demande->statut = 'refusee';
        $demande->save();

        return redirect()->back()->with('success', 'Demande refusée avec succès!');
    }
    
}
