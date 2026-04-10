@extends('layouts.client')

@section('content')

{{-- Message de bienvenue --}}
<div class="welcome-section">
    <h1>Bienvenue sur votre espace client 👋</h1>
    <p>Voici ce qui se passe sur vos projets aujourd'hui.</p>
</div>

{{-- Cartes de statistiques --}}
<div class="grillepage">

    {{-- Heures restantes avec barre de progression --}}
    <div class="statcarte card-blue">
        <div class="stat-icon"><i class="fa-solid fa-hourglass-half"></i></div>
        <div class="stat-info">
            <span>Heures restantes</span>
            <strong>{{ $heuresRestantes }}H</strong>
            @php $pct = $heuresTotal > 0 ? round(($heuresRestantes / $heuresTotal) * 100) : 0; @endphp
            <div class="progress-bar">
                <div class="progress-fill" style="width: {{ $pct }};"></div>
            </div>
        </div>
    </div>

    {{-- Tickets ouverts --}}
    <div class="statcarte card-orange">
        <div class="stat-icon"><i class="fa-solid fa-ticket"></i></div>
        <div class="stat-info">
            <span>Tickets ouverts</span>
            <strong>{{ $ticketsOuverts }}</strong>
        </div>
    </div>

    {{-- Tickets à valider --}}
    <div class="statcarte card-green">
        <div class="stat-icon"><i class="fa-solid fa-file-signature"></i></div>
        <div class="stat-info">
            <span>À valider</span>
            <strong>{{ $ticketsAValider }}</strong>
            @if($ticketsAValider > 0)
            <p>Action requise !</p>
            @endif
        </div>
    </div>
</div>

{{-- Grille bas de page : activités + projets --}}
<div class="dashboard-footer-grid">

    {{-- Dernières activités --}}
    <div class="activite-box glass-card">
        <h2><i class="fa-solid fa-bolt"></i> Dernières activités</h2>
        <div class="activite-list">
            @forelse($dernierTickets as $ticket)
            <div class="activite-ligne">
                <div class="activite-info">
                    {{-- Point vert si résolu, orange sinon --}}
                    <span class="dot {{ $ticket->statut === 'Résolu' ? 'green' : 'orange' }}"></span>
                    <span>
                        {{ $ticket->statut === 'Résolu' ? 'Ticket clôturé' : 'Ticket' }} :
                        <a href="{{ route('client.tickets.show', $ticket->id) }}" class="lien-ticket">
                            <strong>{{ $ticket->titre }}</strong>
                        </a>
                    </span>
                </div>
                <span class="activite-date">{{ $ticket->created_at->diffForHumans() }}</span>
            </div>
            @empty
            <p class="texte-vide">Aucune activité récente.</p>
            @endforelse
        </div>
    </div>

    {{-- Aperçu des projets avec barres de progression --}}
    <div class="glass-card bloc-projets-dashboard">
        <h2 class="titre-bloc-projets">
            <i class="fa-solid fa-folder-open"></i> Mes projets
        </h2>

        @foreach($projets as $projet)
        @php $pct = $projet->heures_total > 0 ? round(($projet->heures_consomme / $projet->heures_total) * 100) : 0; @endphp
        <div class="proj-dashboard-item">
            <div class="proj-dashboard-meta">
                <span class="proj-dashboard-nom">{{ $projet->nom }}</span>
                <span class="proj-dashboard-pct">{{ $pct }}%</span>
            </div>
            <div class="progress-bar">
                <div class="progress-fill {{ $pct > 80 ? 'red' : 'green' }}" style="width: {{ $pct }}%;"></div>
            </div>
        </div>
        @endforeach

        <a href="{{ route('client.projets') }}" class="lien-voir-projets">
            Voir tous les projets →
        </a>
    </div>
</div>
@endsection