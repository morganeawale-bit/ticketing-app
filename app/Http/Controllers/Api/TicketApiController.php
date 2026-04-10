<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketApiController extends Controller
{
    // GET /api/tickets — retourne tous les tickets en JSON
    public function index()
    {
        $tickets = Ticket::with('projet.client')->latest()->get();

        return response()->json($tickets->map(function($ticket) {
            return [
                'id'               => $ticket->id,
                'titre'            => $ticket->titre,
                'statut'           => $ticket->statut,
                'priorite'         => $ticket->priorite,
                'type_facturation' => $ticket->type_facturation,
                'temps_impute'     => $ticket->temps_impute,
                'projet'           => $ticket->projet->nom,
                'client'           => $ticket->projet->client->nom,
                'created_at'       => $ticket->created_at->format('d/m/Y'),
            ];
        }));
    }

    // GET /api/tickets/{id} — retourne un ticket
    public function show($id)
    {
        $ticket = Ticket::with('projet.client')->findOrFail($id);
        return response()->json($ticket);
    }

    // POST /api/tickets — crée un ticket
    public function store(Request $request)
    {
        $request->validate([
            'titre'            => 'required|string|max:255',
            'projet_id'        => 'required|exists:projets,id',
            'type_facturation' => 'required|string',
        ]);

        $ticket = Ticket::create([
            'titre'            => $request->titre,
            'projet_id'        => $request->projet_id,
            'description'      => $request->description,
            'statut'           => 'Nouveau',
            'priorite'         => $request->priorite ?? 'moyenne',
            'type_facturation' => $request->type_facturation,
            'temps_impute'     => 0,
        ]);

        return response()->json($ticket, 201);
    }
}