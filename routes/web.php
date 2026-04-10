<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CollabController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return redirect('/login');
});

// ── AUTH (pas besoin d'être connecté) ──────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'doLogin'])->name('login.post');
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'doRegister'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ── CLIENT (connecté requis) ───────────────────────
Route::prefix('client')->name('client.')->middleware('auth')->group(function () {
    Route::get('/dashboard', [ClientController::class, 'dashboard'])->name('dashboard');
    Route::get('/projets', [ClientController::class, 'projets'])->name('projets');
    Route::get('/projets/{id}', [ClientController::class, 'showProjet'])->name('projets.show');
    Route::get('/tickets', [ClientController::class, 'tickets'])->name('tickets');
    Route::get('/tickets/{id}', [ClientController::class, 'showTicket'])->name('tickets.show');
    Route::post('/tickets/{id}/valider', [ClientController::class, 'validerTicket'])->name('tickets.valider');
    Route::post('/tickets/{id}/refuser', [ClientController::class, 'refuserTicket'])->name('tickets.refuser');
    Route::get('/profil', [ClientController::class, 'profil'])->name('profil');
    Route::get('/parametres', [ClientController::class, 'parametres'])->name('parametres');

    Route::put('/profil', [ClientController::class, 'updateProfil'])->name('profil.update');
    Route::put('/parametres', [ClientController::class, 'updateParametres'])->name('parametres.update');
    Route::put('/password', [ClientController::class, 'updatePassword'])->name('password.update');

    Route::get('/attente', [ClientController::class, 'attente'])->name('attente');
    Route::post('/demande-entreprise', [ClientController::class, 'demandeEntreprise'])->name('demande.entreprise');
});

// ── COLLAB (connecté requis) ───────────────────────
Route::prefix('collab')->name('collab.')->middleware('auth')->group(function () {
    Route::get('/dashboard', [CollabController::class, 'dashboard'])->name('dashboard');

    Route::get('/projets', [CollabController::class, 'projets'])->name('projets');
    Route::get('/projets/{id}', [CollabController::class, 'showProjet'])->name('projet.detail');

    Route::get('/tickets', [CollabController::class, 'tickets'])->name('tickets');
    Route::get('/tickets/create', [CollabController::class, 'createTicket'])->name('tickets.create');
    Route::post('/tickets', [CollabController::class, 'storeTicket'])->name('tickets.store');
    Route::post('/tickets/{id}/accepter', [CollabController::class, 'accepterTicket'])->name('tickets.accepter');  
    Route::post('/tickets/{id}/refuser', [CollabController::class, 'refuserTicket'])->name('tickets.refuser');    
    Route::get('/tickets/{id}', [CollabController::class, 'detailTicket'])->name('tickets.show');                
    Route::put('/tickets/{id}', [CollabController::class, 'updateTicket'])->name('tickets.update');

    Route::get('/profil', [CollabController::class, 'profil'])->name('profil');
    Route::get('/parametres', [CollabController::class, 'parametres'])->name('parametres');

    Route::put('/profil', [CollabController::class, 'updateProfil'])->name('profil.update');
    Route::put('/parametres', [CollabController::class, 'updateParametres'])->name('parametres.update');
    Route::put('/password', [CollabController::class, 'updatePassword'])->name('password.update');
});

// ── ADMIN (connecté requis) ────────────────────────
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/projets', [AdminController::class, 'projets'])->name('projets');
    Route::get('/projets/create', [AdminController::class, 'createProjet'])->name('projets.create');
    Route::post('/projets', [AdminController::class, 'storeProjet'])->name('projets.store');
    Route::get('/projets/{id}', [AdminController::class, 'showProjet'])->name('projets.show');

    Route::get('/tickets', [AdminController::class, 'tickets'])->name('tickets');
    Route::get('/tickets/create', [AdminController::class, 'createTicket'])->name('tickets.create');
    Route::post('/tickets', [AdminController::class, 'storeTicket'])->name('tickets.store');
    Route::put('/tickets/{id}/reassign', [AdminController::class, 'reassignTicket'])->name('tickets.reassign');
    Route::get('/tickets/{id}', [AdminController::class, 'showTicket'])->name('tickets.show');
    Route::put('/tickets/{id}', [AdminController::class, 'updateTicket'])->name('tickets.update');
    Route::delete('/tickets/{id}', [AdminController::class, 'destroyTicket'])->name('tickets.destroy');

    Route::get('/clients', [AdminController::class, 'clients'])->name('clients');
    Route::get('/clients/create', [AdminController::class, 'createClient'])->name('clients.create');
    Route::post('/clients', [AdminController::class, 'storeClient'])->name('clients.store');
    Route::delete('/clients/{id}', [AdminController::class, 'destroyClient'])->name('clients.destroy');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/roles', [AdminController::class, 'roles'])->name('roles');
    Route::put('/users/{id}/role', [AdminController::class, 'updateRole'])->name('users.updateRole');

    Route::get('/profil', [AdminController::class, 'profil'])->name('profil');
    Route::get('/parametres', [AdminController::class, 'parametres'])->name('parametres');
    Route::put('/profil', [AdminController::class, 'updateProfil'])->name('profil.update');
    Route::put('/parametres', [AdminController::class, 'updateParametres'])->name('parametres.update');
    Route::put('/password', [AdminController::class, 'updatePassword'])->name('password.update');

    Route::get('/validation-clients', [AdminController::class, 'validationClients'])->name('validation.clients');
    Route::put('/clients/{id}/valider', [AdminController::class, 'validerClient'])->name('clients.valider');
});