@extends('layouts.collab')

@section('content')
<main class="container">

    {{-- En-tête avec bouton de création --}}
    <div class="entete-page">
        <div>
            <h1 class="titre-page">Mes Tickets</h1>
            <p class="sous-titre">Suivez vos interventions et gérez la facturation.</p>
        </div>
        <a href="{{ route('collab.tickets.create') }}" class="bouton-action">
            <i class="fa-solid fa-plus"></i> Nouveau Ticket
        </a>
    </div>

    {{-- Message de succès --}}
    @if(session('success'))
    <div class="alerte-succes">
        <i class="fa-solid fa-check"></i> {{ session('success') }}
    </div>
    @endif

    {{-- Tableau des tickets --}}
    <table class="tableau-suivi">
        <thead>
            <tr>
                <th>Priorité</th>
                <th>Ticket / Date</th>
                <th>Client / Projet</th>
                <th>Type</th>
                <th>Statut</th>
                <th class="text-center">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tickets as $ticket)
            <tr class="table-row-glass">

                {{-- Badge de priorité --}}
                <td>
                    <span class="badge-priority {{ $ticket->priorite === 'haute' ? 'high' : ($ticket->priorite === 'moyenne' ? 'medium' : 'low') }}">
                        {{ ucfirst($ticket->priorite) }}
                    </span>
                </td>

                {{-- Titre et date --}}
                <td>
                    <strong class="texte-titre-ticket">{{ $ticket->titre }}</strong><br>
                    <small class="texte-date">{{ $ticket->created_at->format('d/m/Y') }}</small>
                </td>

                {{-- Client et projet --}}
                <td>
                    <span class="texte-client">{{ $ticket->projet->client->nom }}</span><br>
                    <small class="texte-ref">{{ $ticket->projet->nom }}</small>
                </td>

                {{-- Type de facturation --}}
                <td>
                    @if(str_contains($ticket->type_facturation, 'Inclus'))
                        <span class="texte-inclus">Inclus</span>
                    @else
                        <span class="texte-facturable">Facturable</span>
                    @endif
                </td>

                {{-- Statut --}}
                <td>
                    <span class="badge-status {{ $ticket->statut === 'Résolu' ? 'success' : ($ticket->statut === 'À valider' ? 'pending' : 'progress') }}">
                        {{ $ticket->statut }}
                    </span>
                </td>

                {{-- Lien vers le détail --}}
                <td class="text-center">
                    <a href="{{ route('collab.tickets.show', $ticket->id) }}" class="btn-view">
                        <i class="fa-solid fa-eye"></i>
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center texte-vide">Aucun ticket pour le moment.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</main>
@endsection