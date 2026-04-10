@extends('layouts.collab')

@section('content')

{{-- Affichage de la date et heure en temps réel --}}
<div class="datetime-display">
    <span id="current-date" class="texte-date-actuelle"></span>
    <span id="current-time" class="texte-heure-actuelle"></span>
</div>

{{-- Grille principale du dashboard --}}
<main class="dashboard-grid">

    {{-- Section timeline des interventions --}}
    <section class="glass-card calendar-section">
        <div class="card-header">
            <h2><i class="fa-solid fa-calendar-day"></i> Mes interventions</h2>
            <span class="task-count">{{ $ticketsEnCours }} en cours</span>
        </div>

        {{-- Timeline des projets en cours --}}
        <div class="timeline">
            <div class="timeline-line"></div>

            @forelse($projets->take(3) as $index => $projet)
            {{-- Mission terminée = index 0, en cours = index 1, à venir = autres --}}
            <div class="mission-item {{ $index === 0 ? 'done' : ($index === 1 ? 'current' : '') }}">
                <div class="m-dot"></div>
                <div class="m-card">
                    @if($index === 1)
                        <span class="badge-now">En cours</span>
                    @endif
                    <strong>{{ $projet->client->nom }}</strong>
                    <p>{{ $projet->nom }}</p>
                </div>
            </div>
            @empty
            <p class="texte-vide">Aucun projet assigné.</p>
            @endforelse
        </div>
    </section>

    {{-- Sidebar droite --}}
    <div class="sidebar-collab">

        {{-- Carte des projets avec barres de progression --}}
        <div class="glass-card projects-box">
            <h3><i class="fa-solid fa-diagram-project"></i> Mes projets</h3>

            @forelse($projets as $projet)
            @php $pct = $projet->heures_total > 0 ? round(($projet->heures_consomme / $projet->heures_total) * 100) : 0; @endphp
            <div class="proj-item">
                <div class="proj-info">
                    <span>{{ $projet->nom }}</span>
                    <span class="pct">{{ $pct }}%</span>
                </div>
                <div class="progress-bar">
                    {{-- La barre devient rouge si plus de 80% consommé --}}
                    <div class="fill" style="width: {{ $pct }}%; {{ $pct > 80 ? 'background:#dc2626;' : '' }}"></div>
                </div>
            </div>
            @empty
            <p class="texte-vide-small">Aucun projet.</p>
            @endforelse
        </div>

        {{-- Carte des actions rapides tickets --}}
        <div class="glass-card tickets-box">
            <h3><i class="fa-solid fa-ticket"></i> Tickets et actions</h3>

            {{-- Compteur tickets à valider --}}
            <p class="texte-tickets-valider">
                <strong class="chiffre-orange">{{ $ticketsAValider }}</strong> ticket(s) à valider
            </p>

            {{-- Boutons d'action rapide --}}
            <div class="action-grid">
                <button class="action-btn">
                    <i class="fa-solid fa-plus"></i>
                    <a href="{{ route('collab.tickets.create') }}">Créer Ticket</a>
                </button>
                <button class="action-btn dark">
                    <i class="fa-solid fa-eye"></i>
                    <a href="{{ route('collab.tickets') }}">Voir Tickets</a>
                </button>
            </div>
        </div>
    </div>
</main>

<script>
    // Met à jour la date et l'heure toutes les secondes
    function updateDateTime() {
        const now = new Date();
        const dateOptions = { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' };
        const timeOptions = { hour: '2-digit', minute: '2-digit', second: '2-digit' };

        const dateEl = document.getElementById('current-date');
        const timeEl = document.getElementById('current-time');

        if (dateEl) dateEl.textContent = now.toLocaleDateString('fr-FR', dateOptions);
        if (timeEl) timeEl.textContent = now.toLocaleTimeString('fr-FR', timeOptions);
    }

    // Premier appel immédiat puis toutes les 1 seconde
    updateDateTime();
    setInterval(updateDateTime, 1000);
</script>
@endsection