@extends('layouts.collab')

@section('content')
<main class="container">

    {{-- Lien retour --}}
    <a href="{{ route('collab.projets') }}" class="lien-retour">
        <i class="fa-solid fa-arrow-left"></i> Retour aux projets
    </a>

    {{-- Calcul du pourcentage de consommation --}}
    @php $pct = $projet->heures_total > 0 ? round(($projet->heures_consomme / $projet->heures_total) * 100) : 0; @endphp

    {{-- En-tête du projet --}}
    <div class="glass-card entete-projet">
        <div>
            <p class="texte-ref">{{ $projet->ref }}</p>
            <h1 class="titre-page">{{ $projet->nom }}</h1>
        </div>
        <span class="badge-status success">Projet actif</span>
    </div>

    {{-- Grille principale : contenu + sidebar --}}
    <div class="grille-detail-projet">

        {{-- Colonne gauche --}}
        <div class="colonne-principale">

            {{-- Avancement du forfait --}}
            <div class="glass-card">
                <h3 class="titre-section"><i class="fa-solid fa-chart-line"></i> Avancement du forfait</h3>
                <div class="meta-progression">
                    <span>Consommé : {{ $pct }}%</span>
                    <span>{{ $projet->heures_consomme }}h / {{ $projet->heures_total }}h</span>
                </div>
                <div class="progress-bar progress-large">
                    {{-- Barre rouge si plus de 80% consommé --}}
                    <div class="fill" style="width: {{ $pct }}%; {{ $pct > 80 ? 'background:#dc2626;' : '' }}"></div>
                </div>
                <p class="texte-restant">{{ $projet->heures_total - $projet->heures_consomme }}h restantes sur ce contrat</p>
            </div>

            {{-- Tickets liés au projet --}}
            <div class="glass-card">
                <h3 class="titre-section"><i class="fa-solid fa-ticket"></i> Tickets d'intervention</h3>
                <div class="liste-tickets">
                    @forelse($projet->tickets as $ticket)
                    <div class="glass-card ligne-ticket">
                        <div>
                            <span class="texte-ref">#{{ $ticket->id }}</span>
                            <div class="texte-titre-ticket">{{ $ticket->titre }}</div>
                        </div>
                        <div class="actions-ticket">
                            <span class="badge-priority {{ $ticket->priorite === 'haute' ? 'high' : ($ticket->priorite === 'moyenne' ? 'medium' : 'low') }}">
                                {{ ucfirst($ticket->priorite) }}
                            </span>
                            <span class="badge-status {{ $ticket->statut === 'Résolu' ? 'success' : ($ticket->statut === 'À valider' ? 'pending' : 'progress') }}">
                                {{ $ticket->statut }}
                            </span>
                            <a href="{{ route('collab.tickets.show', $ticket->id) }}" class="lien-chevron">
                                <i class="fa-solid fa-chevron-right"></i>
                            </a>
                        </div>
                    </div>
                    @empty
                    <p class="texte-vide">Aucun ticket sur ce projet.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Sidebar droite --}}
        <aside class="sidebar-detail">

            {{-- Infos client --}}
            <div class="glass-card bloc-lateral">
                <h3 class="titre-section-petit"><i class="fa-solid fa-building"></i> Client</h3>
                <p><strong>Nom :</strong> {{ $projet->client->nom }}</p>
                <p><strong>Collaborateur :</strong> {{ $projet->collaborateur_nom ?? '—' }}</p>
                <p><strong>Créé le :</strong> {{ $projet->created_at->format('d/m/Y') }}</p>
            </div>

            {{-- Détails du contrat --}}
            <div class="glass-card bloc-lateral">
                <h3 class="titre-section-petit"><i class="fa-solid fa-file-contract"></i> Contrat</h3>
                <p><strong>Heures incluses :</strong> {{ $projet->heures_total }}h</p>
                <p><strong>Consommées :</strong> {{ $projet->heures_consomme }}h</p>
                <p><strong>Restantes :</strong>
                    <span class="{{ $pct > 80 ? 'texte-alerte' : 'texte-ok' }}">
                        {{ $projet->heures_total - $projet->heures_consomme }}h
                    </span>
                </p>
                {{-- Taux supplémentaire si défini --}}
                @if($projet->taux_horaire > 0)
                <hr>
                <p><strong>Taux supp. :</strong> {{ $projet->taux_horaire }}€/h</p>
                @endif
            </div>

            {{-- Bouton nouveau ticket --}}
            <a href="{{ route('collab.tickets.create') }}" class="btn-main-save bouton-centré">
                <i class="fa-solid fa-plus"></i> Nouveau ticket
            </a>
        </aside>
    </div>
</main>
@endsection