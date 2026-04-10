@extends('layouts.admin')

@section('content')
<main class="conteneur-page">

    {{-- En-tête avec bouton de création --}}
    <div class="entete-page">
        <h1><i class="fa-solid fa-ticket"></i> Gestion des tickets</h1>
        <a href="{{ route('admin.tickets.create') }}" class="bouton-action">
            <i class="fa-solid fa-plus"></i> Nouveau ticket
        </a>
    </div>

    {{-- Message de succès --}}
    @if(session('success'))
    <div class="alerte-succes">
        <i class="fa-solid fa-check"></i> {{ session('success') }}
    </div>
    @endif

    {{-- Tableau des tickets --}}
    <div class="carte-verre">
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
                <tr>
                    {{-- Badge de priorité --}}
                    <td>
                        @if($ticket->priorite === 'haute')
                            <span class="badge-statut urgent">Haute</span>
                        @elseif($ticket->priorite === 'moyenne')
                            <span class="badge-statut en-cours">Moyenne</span>
                        @else
                            <span class="badge-statut valide">Basse</span>
                        @endif
                    </td>

                    {{-- Titre et date de création --}}
                    <td>
                        <strong class="texte-titre-ticket">{{ $ticket->titre }}</strong><br>
                        <small class="texte-date">{{ $ticket->created_at->format('d/m/Y') }}</small>
                    </td>

                    {{-- Client et projet associés --}}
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

                    {{-- Statut du ticket --}}
                    <td>
                        <span class="badge-statut {{ $ticket->statut === 'Résolu' ? 'valide' : ($ticket->statut === 'À valider' ? 'neutre' : 'en-cours') }}">
                            {{ $ticket->statut }}
                        </span>
                    </td>

                    {{-- Lien vers le détail --}}
                    <td class="text-center">
                        <a href="{{ route('admin.tickets.show', $ticket->id) }}" class="bouton-action-tableau">
                            <i class="fa-solid fa-eye"></i> Voir
                        </a>
                    </td>
                </tr>
                @empty
                {{-- État vide --}}
                <tr>
                    <td colspan="6" class="text-center texte-vide">Aucun ticket pour le moment.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</main>
@endsection