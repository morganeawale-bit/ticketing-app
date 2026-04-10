<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\Projet;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CollabController extends Controller
{
    public function dashboard()
{
    $projets         = Projet::with('client')
        ->whereHas('tickets', fn($q) => $q->where('collaborateur_id', Auth::id()))
        ->get();
    $ticketsEnCours  = Ticket::where('collaborateur_id', Auth::id())->where('statut', 'En cours')->count();
    $ticketsAValider = Ticket::where('collaborateur_id', Auth::id())->where('statut', 'À valider')->count();
    return view('collab.dashboard', compact('projets', 'ticketsEnCours', 'ticketsAValider'));
}

    public function projets()
    {
        $projets = Projet::with('client')->get();
        return view('collab.projets', compact('projets'));
    }

    public function showProjet($id)
    {
        $projet = Projet::with(['client', 'tickets'])->findOrFail($id);
        return view('collab.projet-show', compact('projet'));
    }

    public function tickets()
{
    $tickets = Ticket::with('projet.client')
        ->where('collaborateur_id', Auth::id())
        ->latest()
        ->get();
    return view('collab.tickets', compact('tickets'));
}

    public function createTicket()
    {
        $projets = Projet::with('client')->get();
        return view('collab.ticket-create', compact('projets'));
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
        ]);

        return redirect()->route('collab.tickets')->with('success', 'Ticket créé avec succès !');
    }

    public function detailTicket($id)
    {
        $ticket = Ticket::with(['projet.client', 'collaborateur'])->findOrFail($id);
        return view('collab.ticket-show', compact('ticket'));
    }
    public function accepterTicket($id)
    {
        $ticket = Ticket::findOrFail($id);
        $ticket->update([
            'statut_collab' => 'accepte',
            'statut'        => 'En cours',
        ]);
        return redirect()->route('collab.tickets.show', $id)->with('success', 'Ticket accepté !');
    }
 
    public function refuserTicket(Request $request, $id)
    {
        $request->validate(['note_refus' => 'required|string']);
        $ticket = Ticket::findOrFail($id);
        $ticket->update([
            'statut_collab'     => 'refuse',
            'note_refus_collab' => $request->note_refus,
            'statut'            => 'Nouveau',
        ]);
        return redirect()->route('collab.tickets.show', $id)->with('success', 'Ticket refusé. L\'admin a été notifié.');
    }
    
    public function updateTicket(Request $request, $id)
    {
        $ticket = Ticket::findOrFail($id);

        $ticket->update([
            'statut'       => $request->statut ?? $ticket->statut,
            'temps_impute' => $request->temps_impute ?? $ticket->temps_impute,
        ]);

        $projet = $ticket->projet;
        $projet->heures_consomme = $projet->tickets()->sum('temps_impute');
        $projet->save();

        return redirect()->route('collab.tickets.show', $id)->with('success', 'Ticket mis à jour !');
    }

    public function profil()
{
    $ticketsAssignes  = \App\Models\Ticket::where('collaborateur_id', Auth::id())->count();
    $ticketsResolus   = \App\Models\Ticket::where('collaborateur_id', Auth::id())->where('statut', 'Résolu')->count();
    $tempsTotalSaisi  = \App\Models\Ticket::where('collaborateur_id', Auth::id())->sum('temps_impute');
    $dernierTickets   = \App\Models\Ticket::with('projet')->where('collaborateur_id', Auth::id())->latest()->take(5)->get();
    return view('collab.profil', compact('ticketsAssignes', 'ticketsResolus', 'tempsTotalSaisi', 'dernierTickets'));
}
 
public function parametres()
{
    return view('collab.parametres');
}
 
public function updateProfil(Request $request)
{
    $user = Auth::user();
    $request->validate([
        'prenom' => 'required|string|max:100',
        'nom'    => 'required|string|max:100',
        'email'  => 'required|email|unique:users,email,' . $user->id,
    ]);
    $data = ['prenom' => $request->prenom, 'nom' => $request->nom, 'email' => $request->email, 'telephone' => $request->telephone];
    if ($request->filled('password')) {
        $request->validate(['password' => 'min:6|confirmed']);
        $data['password'] = Hash::make($request->password);
    }
    $user->update($data);
    return redirect()->route('collab.profil')->with('success', 'Profil mis à jour !');
}
 
public function updateParametres(Request $request)
{
    $user = Auth::user();
    $request->validate([
        'prenom' => 'required|string|max:100',
        'nom'    => 'required|string|max:100',
        'email'  => 'required|email|unique:users,email,' . $user->id,
    ]);
    $user->update(['prenom' => $request->prenom, 'nom' => $request->nom, 'email' => $request->email, 'telephone' => $request->telephone]);
    return redirect()->route('collab.parametres')->with('success', 'Paramètres mis à jour !');
}
 
public function updatePassword(Request $request)
{
    $request->validate(['password' => 'required|min:6|confirmed']);
    Auth::user()->update(['password' => Hash::make($request->password)]);
    return redirect()->route('collab.parametres')->with('success', 'Mot de passe mis à jour !');
}
}