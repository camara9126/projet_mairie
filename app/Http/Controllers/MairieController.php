<?php

namespace App\Http\Controllers;

use App\Models\mairie;
use Illuminate\Http\Request;

class MairieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mairies = mairie::all();

        return view('dashboard.mairie.index', compact('mairies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.mairie.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'addresse' => 'required|string|max:255',
            'telephone' => 'required|string|max:9',
        ]);

        mairie::create($validatedData);
        
        return redirect()->route('mairie.index')->with('success', 'Mairie ajoutée avec succès!');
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
        //
    }
}
