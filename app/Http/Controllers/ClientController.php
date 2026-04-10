<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\Projet;
use App\Models\Client;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ClientController extends Controller
{
    // ── Dashboard filtré par entreprise du client ──
    public function dashboard()
    {
        $clientId        = Auth::user()->client_id;
        $projets         = Projet::with('client')->where('client_id', $clientId)->get();
        $ticketsOuverts  = Ticket::whereHas('projet', fn($q) => $q->where('client_id', $clientId))
                                 ->where('statut', '!=', 'Résolu')->count();
        $ticketsAValider = Ticket::whereHas('projet', fn($q) => $q->where('client_id', $clientId))
                                 ->where('validation_client_statut', 'en_attente')->count();
        $heuresRestantes = $projets->sum(fn($p) => $p->heures_total - $p->heures_consomme);
        $heuresTotal     = $projets->sum('heures_total');
        $dernierTickets  = Ticket::with('projet')
                                 ->whereHas('projet', fn($q) => $q->where('client_id', $clientId))
                                 ->latest()->take(5)->get();

        return view('client.dashboard', compact(
            'projets', 'ticketsOuverts', 'ticketsAValider',
            'heuresRestantes', 'heuresTotal', 'dernierTickets'
        ));
    }

    // ── Projets filtrés par entreprise du client ──
    public function projets()
    {
        $projets = Projet::with('client')
            ->where('client_id', Auth::user()->client_id)
            ->get();
        return view('client.projets', compact('projets'));
    }

    // ── Détail d'un projet ──
    public function showProjet($id)
    {
        $projet = Projet::with(['client', 'tickets'])->findOrFail($id);
        return view('client.projet-show', compact('projet'));
    }

    // ── Tickets filtrés par projets de l'entreprise ──
    public function tickets()
    {
        $tickets = Ticket::with('projet.client')
            ->whereHas('projet', fn($q) => $q->where('client_id', Auth::user()->client_id))
            ->latest()
            ->get();
        return view('client.tickets', compact('tickets'));
    }

    // ── Détail d'un ticket ──
    public function showTicket($id)
    {
        $ticket = Ticket::with('projet.client')->findOrFail($id);
        return view('client.ticket-show', compact('ticket'));
    }

    // ── Valider un ticket facturable ──
    public function validerTicket(Request $request, $id)
    {
        $ticket = Ticket::findOrFail($id);
        $ticket->update([
            'validation_client_statut' => 'valide',
            'validation_client_date'   => now(),
            'statut'                   => 'Validé',
        ]);
        return redirect()->route('client.tickets.show', $id)->with('success', 'Ticket validé avec succès !');
    }

    // ── Refuser un ticket facturable ──
    public function refuserTicket(Request $request, $id)
    {
        $request->validate(['commentaire_refus' => 'required|string']);
        $ticket = Ticket::findOrFail($id);
        $ticket->update([
            'validation_client_statut'      => 'refuse',
            'validation_client_commentaire' => $request->commentaire_refus,
            'validation_client_date'        => now(),
            'statut'                        => 'Refusé',
        ]);
        return redirect()->route('client.tickets.show', $id)->with('success', 'Ticket contesté.');
    }

    // ── Profil ──
    public function profil()
    {
        $clientId        = Auth::user()->client_id;
        $totalTickets    = Ticket::whereHas('projet', fn($q) => $q->where('client_id', $clientId))->count();
        $totalProjets    = Projet::where('client_id', $clientId)->count();
        $ticketsAValider = Ticket::whereHas('projet', fn($q) => $q->where('client_id', $clientId))
                                 ->where('validation_client_statut', 'en_attente')->count();
        $dernierTickets  = Ticket::with('projet')
                                 ->whereHas('projet', fn($q) => $q->where('client_id', $clientId))
                                 ->latest()->take(5)->get();
        return view('client.profil', compact('totalTickets', 'totalProjets', 'ticketsAValider', 'dernierTickets'));
    }

    // ── Paramètres ──
    public function parametres()
    {
        return view('client.parametres');
    }

    // ── Mise à jour du profil ──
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
        return redirect()->route('client.profil')->with('success', 'Profil mis à jour !');
    }

    // ── Mise à jour des paramètres ──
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
        return redirect()->route('client.parametres')->with('success', 'Paramètres mis à jour !');
    }

    // ── Mise à jour du mot de passe ──
    public function updatePassword(Request $request)
    {
        $request->validate(['password' => 'required|min:6|confirmed']);
        Auth::user()->update(['password' => Hash::make($request->password)]);
        return redirect()->route('client.parametres')->with('success', 'Mot de passe mis à jour !');
    }

    // ── Page d'attente de validation ──
    public function attente()
    {
        if (Auth::user()->compte_valide) {
            return redirect()->route('client.dashboard');
        }
        return view('client.attente-validation');
    }

    // ── Soumission de la demande d'entreprise ──
    public function demandeEntreprise(Request $request)
    {
        $request->validate([
            'entreprise_demandee' => 'required|string|max:150',
        ]);
        Auth::user()->update([
            'entreprise_demandee' => $request->entreprise_demandee,
        ]);
        return redirect()->route('client.attente')->with('success', 'Demande envoyée ! L\'admin va valider votre compte.');
    }
}