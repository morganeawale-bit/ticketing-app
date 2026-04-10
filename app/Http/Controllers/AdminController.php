<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\Projet;
use App\Models\Client;
use App\Models\User;

class AdminController extends Controller
{
    // ── Dashboard ──────────────────────────────────
    public function dashboard()
    {
        $ticketsUrgents      = Ticket::where('priorite', 'haute')->where('statut', '!=', 'Résolu')->count();
        $ticketsEnCours      = Ticket::where('statut', 'En cours')->count();
        $totalProjets        = Projet::count();
        $ticketsPrioritaires = Ticket::with('projet.client')
            ->where('priorite', 'haute')
            ->where('statut', '!=', 'Résolu')
            ->latest()->take(5)->get();

        return view('admin.dashboard', compact('ticketsUrgents', 'ticketsEnCours', 'totalProjets', 'ticketsPrioritaires'));
    }

    // ── Tickets ────────────────────────────────────
    public function tickets()
    {
        $tickets = Ticket::with('projet.client')->latest()->get();
        return view('admin.tickets', compact('tickets'));
    }

    public function createTicket()
    {
        $projets = Projet::with('client')->get();
        $collabs = User::where('role', 'collaborateur')->get();
        return view('admin.ticket-create', compact('projets', 'collabs'));
    }

    public function showTicket($id)
    {
        $ticket  = Ticket::with(['projet.client', 'collaborateur'])->findOrFail($id);
        $collabs = User::where('role', 'collaborateur')->get();
        return view('admin.ticket-show', compact('ticket', 'collabs'));
    }

    public function storeTicket(Request $request)
    {
        $request->validate([
            'titre'            => 'required|string|max:255',
            'projet_id'        => 'required|exists:projets,id',
            'type_facturation' => 'required|string',
        ]);

        Ticket::create([
            'titre'            => $request->titre,
            'projet_id'        => $request->projet_id,
            'description'      => $request->description,
            'statut'           => 'Nouveau',
            'priorite'         => $request->priorite ?? 'moyenne',
            'type_facturation' => $request->type_facturation,
            'temps_estime'     => $request->temps_estime,
            'temps_impute'     => 0,
            'collaborateur_id' => $request->collaborateur_id ?: null,
        ]);

        return redirect()->route('admin.tickets')->with('success', 'Ticket créé avec succès !');
    }

    public function updateTicket(Request $request, $id)
    {
        $ticket = Ticket::findOrFail($id);

        $ticket->update([
            'titre'            => $request->titre,
            'description'      => $request->description,
            'statut'           => $request->statut,
            'priorite'         => $request->priorite ?? $ticket->priorite,
            'type_facturation' => $request->type_facturation,
            'temps_estime'     => $request->temps_estime ?? $ticket->temps_estime,
            'temps_impute'     => $request->temps_impute ?? $ticket->temps_impute,
        ]);

        // Recalcul automatique des heures consommées du projet
        $projet = $ticket->projet;
        $projet->heures_consomme = $projet->tickets()->sum('temps_impute');
        $projet->save();

        return redirect()->route('admin.tickets.show', $id)->with('success', 'Ticket mis à jour !');
    }

    public function destroyTicket($id)
    {
        Ticket::findOrFail($id)->delete();
        return redirect()->route('admin.tickets')->with('success', 'Ticket supprimé.');
    }

    public function reassignTicket(Request $request, $id)
    {
        $ticket = Ticket::findOrFail($id);
        $ticket->update([
            'collaborateur_id'  => $request->collaborateur_id,
            'statut_collab'     => null,
            'note_refus_collab' => null,
            'statut'            => 'Nouveau',
        ]);
        return redirect()->route('admin.tickets.show', $id)->with('success', 'Ticket réassigné !');
    }

    // ── Projets ────────────────────────────────────
    public function projets()
    {
        $projets = Projet::with('client')->get();
        return view('admin.projets', compact('projets'));
    }

    public function showProjet($id)
    {
        $projet = Projet::with(['client', 'tickets'])->findOrFail($id);
        return view('admin.projet-show', compact('projet'));
    }

    public function createProjet()
    {
        $clients = Client::all();
        return view('admin.projet-create', compact('clients'));
    }

    public function storeProjet(Request $request)
    {
        $request->validate([
            'nom'       => 'required|string|max:150',
            'client_id' => 'required|exists:clients,id',
        ]);

        Projet::create([
            'nom'               => $request->nom,
            'client_id'         => $request->client_id,
            'ref'               => 'PRJ-' . date('Y') . '-' . str_pad(Projet::count() + 1, 3, '0', STR_PAD_LEFT),
            'description'       => $request->description,
            'collaborateur_nom' => $request->collaborateur_nom,
            'heures_total'      => $request->heures_total ?? 0,
            'heures_consomme'   => 0,
            'taux_horaire'      => $request->taux_horaire ?? 0,
        ]);

        return redirect()->route('admin.projets')->with('success', 'Projet créé avec succès !');
    }

    // ── Clients (entreprises) ──────────────────────
    public function clients()
    {
        $clients = Client::with(['projets.tickets'])->get();
        return view('admin.clients', compact('clients'));
    }

    public function createClient()
    {
        return view('admin.client-create');
    }

    public function storeClient(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:150|unique:clients,nom',
        ]);
        Client::create(['nom' => $request->nom]);
        return redirect()->route('admin.clients')->with('success', 'Client créé avec succès !');
    }

    public function destroyClient($id)
    {
        Client::findOrFail($id)->delete();
        return redirect()->route('admin.clients')->with('success', 'Client supprimé.');
    }

    // ── Validation des comptes clients ─────────────
    public function validationClients()
    {
        // Clients ayant soumis une demande mais pas encore validés
        $clientsEnAttente = User::where('role', 'client')
                               ->where('compte_valide', false)
                               ->whereNotNull('entreprise_demandee')
                               ->get();

        // Clients déjà validés et rattachés à une entreprise
        $clientsValides = User::where('role', 'client')
                             ->where('compte_valide', true)
                             ->with('client')
                             ->get();

        $clients = Client::all();

        return view('admin.validation-clients', compact('clientsEnAttente', 'clientsValides', 'clients'));
    }

    public function validerClient(Request $request, $id)
    {
        $request->validate(['client_id' => 'required|exists:clients,id']);

        User::findOrFail($id)->update([
            'client_id'     => $request->client_id,
            'compte_valide' => true,
        ]);

        return redirect()->route('admin.validation.clients')
                         ->with('success', 'Client validé et rattaché à l\'entreprise !');
    }

    // ── Utilisateurs ───────────────────────────────
    public function users()
    {
        $users = User::all();
        return view('admin.users', compact('users'));
    }

    public function roles()
    {
        $users = User::all();
        return view('admin.roles', compact('users'));
    }

    public function updateRole(Request $request, $id)
    {
        User::findOrFail($id)->update(['role' => $request->role]);
        return redirect()->route('admin.roles')->with('success', 'Rôle mis à jour !');
    }

    // ── Profil ─────────────────────────────────────
    public function profil()
    {
        $totalTickets   = Ticket::count();
        $totalProjets   = Projet::count();
        $totalUsers     = User::count();
        $dernierTickets = Ticket::with('projet')->latest()->take(5)->get();
        return view('admin.profil', compact('totalTickets', 'totalProjets', 'totalUsers', 'dernierTickets'));
    }

    public function updateProfil(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'prenom' => 'required|string|max:100',
            'nom'    => 'required|string|max:100',
            'email'  => 'required|email|unique:users,email,' . $user->id,
        ]);
        $user->update([
            'prenom'    => $request->prenom,
            'nom'       => $request->nom,
            'email'     => $request->email,
            'telephone' => $request->telephone,
        ]);
        return redirect()->route('admin.profil')->with('success', 'Profil mis à jour !');
    }

    // ── Paramètres ─────────────────────────────────
    public function parametres()
    {
        return view('admin.parametres');
    }

    public function updateParametres(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'prenom' => 'required|string|max:100',
            'nom'    => 'required|string|max:100',
            'email'  => 'required|email|unique:users,email,' . $user->id,
        ]);
        $user->update([
            'prenom'    => $request->prenom,
            'nom'       => $request->nom,
            'email'     => $request->email,
            'telephone' => $request->telephone,
        ]);
        return redirect()->route('admin.parametres')->with('success', 'Paramètres mis à jour !');
    }

    public function updatePassword(Request $request)
    {
        $request->validate(['password' => 'required|min:6|confirmed']);
        Auth::user()->update(['password' => Hash::make($request->password)]);
        return redirect()->route('admin.parametres')->with('success', 'Mot de passe mis à jour !');
    }
}