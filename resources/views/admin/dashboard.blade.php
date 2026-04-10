@extends('layouts.admin')

@section('content')
<main class="tableau-bord">

    {{-- Bienvenue --}}
    <section class="bloc-bienvenue">
        <h1>Dashboard <span class="badge-role admin">Admin</span></h1>
        <p id="date-actuelle">Aujourd'hui • <strong>{{ $ticketsEnCours }} intervention(s) en cours</strong></p>
    </section>

    {{-- KPI Tickets urgents --}}
    <div class="carte-kpi">
        <div class="icone-kpi icone-rouge">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <div class="donnees-kpi">
            <span class="texte-kpi">Tickets urgents</span>
            <span class="valeur-kpi">{{ $ticketsUrgents }}</span>
        </div>
    </div>

    {{-- KPI Tickets en cours --}}
    <div class="carte-kpi">
        <div class="icone-kpi icone-bleue">
            <i class="fa-solid fa-ticket"></i>
        </div>
        <div class="donnees-kpi">
            <span class="texte-kpi">Tickets en cours</span>
            <span class="valeur-kpi">{{ $ticketsEnCours }}</span>
        </div>
    </div>

    {{-- KPI Projets actifs --}}
    <div class="carte-kpi">
        <div class="icone-kpi icone-or">
            <i class="fa-solid fa-folder-open"></i>
        </div>
        <div class="donnees-kpi">
            <span class="texte-kpi">Projets actifs</span>
            <span class="valeur-kpi">{{ $totalProjets }}</span>
        </div>
    </div>

    {{-- Tableau prioritaire + Actions rapides --}}
    <section class="contenu-principal">

        {{-- Tableau suivi --}}
        <div class="carte-verre section-tableau">
            <div class="entete-carte">
                <h2><i class="fa-solid fa-list-check"></i> Suivi prioritaire</h2>
            </div>
            <table class="tableau-suivi">
                <thead>
                    <tr>
                        <th>Projet / Client</th>
                        <th>Intervention</th>
                        <th>Priorité</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ticketsPrioritaires as $ticket)
                    <tr>
                        <td>
                            <strong>{{ $ticket->projet->nom }}</strong><br>
                            <small>{{ $ticket->projet->client->nom }}</small>
                        </td>
                        <td>{{ $ticket->titre }}</td>
                        <td><span class="badge-statut urgent">{{ ucfirst($ticket->priorite) }}</span></td>
                        <td><span class="badge-statut en-cours">{{ $ticket->statut }}</span></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center texte-vide">
                            Aucun ticket urgent en cours.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Actions rapides --}}
        <div class="carte-verre raccourcis">
            <h2>Actions rapides</h2>
            <div class="grille-boutons">
                <a href="{{ route('admin.tickets.create') }}" class="bouton-raccourci">
                    <i class="fa-solid fa-ticket"></i> Nouveau ticket
                </a>
                <a href="{{ route('admin.projets.create') }}" class="bouton-raccourci bouton-sombre">
                    <i class="fa-solid fa-folder-plus"></i> Nouveau projet
                </a>
                <a href="{{ route('admin.tickets') }}" class="bouton-raccourci">
                    <i class="fa-solid fa-list"></i> Tous les tickets
                </a>
                <a href="{{ route('admin.clients') }}" class="bouton-raccourci">
                    <i class="fa-solid fa-building"></i> Clients
                </a>
            </div>
        </div>

    </section>

    {{-- Section API - chargement dynamique via fetch() --}}
    <section class="contenu-principal">
        <div class="carte-verre section-api">
            <div class="entete-carte">
                <h2>
                    <i class="fa-solid fa-bolt"></i> Tickets en temps réel
                    <small class="texte-api-label">(via API)</small>
                </h2>
                <button onclick="chargerTickets()" class="bouton-action">
                    <i class="fa-solid fa-rotate"></i> Actualiser
                </button>
            </div>
            <div id="tickets-api" class="conteneur-api">
                <p class="texte-chargement">Chargement...</p>
            </div>
        </div>
    </section>

</main>

<script>
    // Affiche la date du jour dans l'en-tête
    const d = new Date();
    document.getElementById('date-actuelle').innerHTML =
        'Aujourd\'hui, ' + d.toLocaleDateString('fr-FR', {
            weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
        }) + ' • <strong>{{ $ticketsEnCours }} intervention(s) en cours</strong>';

    // Charge les tickets via l'API REST
    function chargerTickets() {
        document.getElementById('tickets-api').innerHTML =
            '<p class="texte-chargement"><i class="fa-solid fa-spinner fa-spin"></i> Chargement...</p>';

        fetch('/api/tickets')
            .then(response => response.json())
            .then(tickets => {
                if (tickets.length === 0) {
                    document.getElementById('tickets-api').innerHTML =
                        '<p class="texte-chargement">Aucun ticket.</p>';
                    return;
                }

                // Construction du tableau HTML
                let html = '<table class="tableau-suivi">';
                html += '<thead><tr>';
                html += '<th>Titre</th><th>Client / Projet</th><th>Priorité</th><th>Statut</th>';
                html += '</tr></thead><tbody>';

                tickets.forEach(ticket => {
                    // Détermination des classes selon priorité et statut
                    const prioriteClass = ticket.priorite === 'haute'
                        ? 'urgent' : (ticket.priorite === 'moyenne' ? 'en-cours' : 'valide');
                    const statutClass = ticket.statut === 'Résolu'
                        ? 'valide' : (ticket.statut === 'À valider' ? 'neutre' : 'en-cours');

                    html += `<tr>
                        <td><strong>${ticket.titre}</strong></td>
                        <td>${ticket.client} / ${ticket.projet}</td>
                        <td><span class="badge-statut ${prioriteClass}">${ticket.priorite}</span></td>
                        <td><span class="badge-statut ${statutClass}">${ticket.statut}</span></td>
                    </tr>`;
                });

                html += '</tbody></table>';
                document.getElementById('tickets-api').innerHTML = html;
            })
            .catch(err => {
                document.getElementById('tickets-api').innerHTML =
                    '<p class="texte-erreur">Erreur de chargement de l\'API.</p>';
            });
    }

    // Chargement automatique au démarrage de la page
    chargerTickets();
</script>
@endsection