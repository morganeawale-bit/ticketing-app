@extends('layouts.client')

@section('content')
<div class="container">

    {{-- Lien retour --}}
    <div class="breadcrumb">
        <a href="{{ route('client.projets') }}">
            <i class="fa-solid fa-arrow-left"></i> Retour aux projets
        </a>
    </div>

    {{-- Calcul du pourcentage consommé --}}
    @php $pct = $projet->heures_total > 0 ? round(($projet->heures_consomme / $projet->heures_total) * 100) : 0; @endphp

    {{-- En-tête du projet --}}
    <div class="glass-card project-header">
        <div>
            <h1>{{ $projet->nom }}</h1>
            <p class="project-ref">{{ $projet->ref }}</p>
        </div>
        <div class="header-badge">
            {{-- Badge rouge si critique, vert sinon --}}
            <span class="badge-status {{ $pct > 80 ? 'status-waiting' : 'status-resolved' }}">
                {{ $pct }}% Consommé
            </span>
        </div>
    </div>

    {{-- Grille : sidebar + contenu principal --}}
    <div class="project-grid">

        {{-- Sidebar gauche --}}
        <div class="sidebar-client">

            {{-- État du forfait --}}
            <div class="glass-card bloc-client">
                <h3 class="titre-bloc-client"><i class="fa-solid fa-chart-pie"></i> État du Forfait</h3>
                <div class="gauge-container">
                    <div class="gauge-text">
                        {{ $projet->heures_consomme }}h <small>/ {{ $projet->heures_total }}h</small>
                    </div>
                    <div class="progress-bar-bg">
                        {{-- Barre rouge si critique --}}
                        <div class="progress-bar-fill" style="width: {{ $pct }}%; background: {{ $pct > 80 ? '#d32f2f' : '#2e7d32' }};"></div>
                    </div>
                    <p class="texte-heures-restantes">
                        Il vous reste {{ $projet->heures_total - $projet->heures_consomme }} heure(s) sur ce contrat.
                    </p>
                </div>
            </div>

            {{-- Intervenant --}}
            <div class="glass-card bloc-client">
                <h3 class="titre-bloc-client"><i class="fa-solid fa-user-tie"></i> Intervenant</h3>
                <div class="intervenant-info">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($projet->collaborateur_nom ?? 'Equipe') }}&background=4b2c20&color=fff"
                         alt="Avatar intervenant">
                    <div>
                        <div class="nom-intervenant">{{ $projet->collaborateur_nom ?? 'Non assigné' }}</div>
                        <div class="role-intervenant">Équipe projet</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Contenu principal : tickets --}}
        <div class="glass-card bloc-client">
            <h3 class="titre-bloc-client"><i class="fa-solid fa-ticket"></i> Tickets liés à ce projet</h3>

            {{-- Description si disponible --}}
            @if($projet->description)
            <p class="texte-description-projet">{{ $projet->description }}</p>
            @endif

            {{-- Tableau des tickets --}}
            <table class="detail-table">
                <thead>
                    <tr>
                        <th>Ticket</th>
                        <th>Date</th>
                        <th>Temps</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projet->tickets as $ticket)
                    <tr>
                        <td>
                            <a href="{{ route('client.tickets.show', $ticket->id) }}" class="lien-ticket-detail">
                                <strong>#{{ $ticket->id }}</strong> - {{ $ticket->titre }}
                            </a>
                        </td>
                        <td>{{ $ticket->created_at->format('d/m/Y') }}</td>
                        <td>{{ $ticket->temps_impute }}h</td>
                        <td>
                            <span class="badge-status {{ $ticket->statut === 'Résolu' || $ticket->statut === 'Validé' ? 'status-resolved' : 'status-waiting' }}">
                                {{ $ticket->statut }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center texte-vide">Aucun ticket sur ce projet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection