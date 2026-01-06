<?php

use App\Http\Controllers\DemandeController;
use App\Http\Controllers\MairieController;
use App\Http\Controllers\userLogin;
use App\Http\Controllers\userRegister;
use App\Models\demande;
use App\Models\mairie;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Page d'accueil
Route::get('/', function () {
    return view('Saint-Louisville.index');
});

//Teste
Route::get('/blog', function () {
    return view('Saint-Louisville.blog');
})->name('blog');

// Ville
Route::get('/patrimoine', function () {
    return view('Saint-Louisville.ville');
})->name('patrimoine');

// Mairie
Route::get('/ville', function () {
    return view('Saint-Louisville.mairie');
})->name('ville');

// Contact
Route::get('/contact', function () {
    return view('Saint-Louisville.contact');
})->name('contact');

// Demarche
Route::get('/demarches', function () {
    return view('Saint-Louisville.demarches');
})->name('demarches');

// Demande resource routes
Route::resource('demande', DemandeController::class);

// admin demande route
Route::middleware(['auth', 'verified'])->group(function () { 
    Route::get('refusees', [DemandeController::class, 'refuse'])->name('demande.refusees');
    Route::get('terminees', [DemandeController::class, 'termine'])->name('demande.terminees');
    Route::get('attentes', [DemandeController::class, 'attente'])->name('demande.attentes');
    Route::patch('demande/valider/{id}', [DemandeController::class, 'valider'])->name('demande.valider');
    Route::patch('demande/refuser/{id}', [DemandeController::class, 'refuser'])->name('demande.refuser');
});

// Mairie resource routes
Route::resource('mairie', MairieController::class)->middleware(['auth', 'verified']);

// Login routes
Route::get('/login', [userLogin::class, 'login'])->name('login');
Route::post('/login', [userLogin::class, 'authenticate']);
Route::post('/logout', [userLogin::class, 'logout'])->name('logout');

//Register routes
Route::get('/register', [userRegister::class, 'create'])->name('register');
Route::post('/register', [userRegister::class, 'store'])->name('register.store');

// Dashboard (protected route)
Route::get('/dashboard', function () {
    $demandes = demande::all();
    $user=Auth::user();
    return view('dashboard.index', compact('user', 'demandes'));
})->middleware('auth')->name('dashboard');