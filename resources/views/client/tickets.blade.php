@extends('layouts.client')

@section('content')
<div class="container">

    {{-- Titre --}}
    <h1 class="titre-page-client">Mes Demandes d'Intervention</h1>

    {{-- Message de succès --}}
    @if(session('success'))
    <div class="alerte-succes-client">
        <i class="fa-solid fa-check"></i> {{ session('success') }}
    </div>
    @endif

    {{-- Tableau des tickets --}}
    <table class="ticket-table">
        <thead>
            <tr>
                <th>Numéro</th>
                <th>Sujet / Titre</th>
                <th>Statut</th>
                <th>Type de facturation</th>
                <th class="text-center">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tickets as $ticket)
            <tr>
                {{-- Numéro du ticket --}}
                <td><strong class="chiffre-orange">#{{ $ticket->id }}</strong></td>

                {{-- Titre et projet associé --}}
                <td>
                    <a href="{{ route('client.tickets.show', $ticket->id) }}" class="ticket-title-link">
                        {{ $ticket->titre }}
                    </a>
                    <br><small class="texte-ref">{{ $ticket->projet->nom }}</small>
                </td>

                {{-- Badge de statut --}}
                <td>
                    <span class="badge-status {{ $ticket->statut === 'Résolu' || $ticket->statut === 'Validé' ? 'status-resolved' : 'status-waiting' }}">
                        {{ $ticket->statut }}
                    </span>
                </td>

                {{-- Type de facturation --}}
                <td>
                    @if(str_contains($ticket->type_facturation, 'Inclus'))
                        <span class="type-billing included">Inclus dans contrat</span>
                    @else
                        <span class="type-billing">Hors Forfait</span>
                    @endif
                </td>

                {{-- Lien vers le détail --}}
                <td class="text-center">
                    <a href="{{ route('client.tickets.show', $ticket->id) }}" class="btn-view">Consulter</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center texte-vide">Aucun ticket pour le moment.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection