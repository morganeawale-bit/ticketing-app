@extends('layouts.admin')

@section('content')
{{-- Page de détail d'un projet avec ses tickets --}}
<main class="conteneur-page grille-detail-ticket">

    {{-- Colonne principale --}}
    <div class="section-chat">

        {{-- En-tête ticket --}}
        <div class="entete-ticket">
            <a href="{{ route('admin.projets') }}" class="lien-retour">
                <i class="fa-solid fa-arrow-left"></i> Retour aux projets
            </a>
            <h1>{{ $projet->nom }}</h1>
            <div class="infos-ticket">
                <span class="texte-ref">{{ $projet->ref }}</span>
            </div>
        </div>

        {{-- Description et tickets liés --}}
        <div class="carte-verre">

            {{-- Description du projet --}}
            <h2>Description</h2>
            <p class="texte-description">{{ $projet->description ?? 'Aucune description.' }}</p>

            <hr>

            {{-- Liste des tickets liés au projet --}}
            <h2><i class="fa-solid fa-ticket"></i> Tickets liés</h2>
            <table class="tableau-projets">
                <thead>
                    <tr>
                        <th>Ticket</th>
                        <th>Statut</th>
                        <th>Type</th>
                        <th>Temps passé</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projet->tickets as $ticket)
                    <tr>
                        <td><strong>{{ $ticket->titre }}</strong></td>
                        <td>
                            <span class="badge-statut {{ $ticket->statut === 'Résolu' ? 'valide' : ($ticket->statut === 'À valider' ? 'neutre' : 'en-cours') }}">
                                {{ $ticket->statut }}
                            </span>
                        </td>
                        <td>{{ $ticket->type_facturation }}</td>
                        <td>{{ $ticket->temps_impute }}h</td>
                        <td>
                            <a href="{{ route('admin.tickets.show', $ticket->id) }}" class="bouton-action-tableau">Voir</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center texte-vide">Aucun ticket sur ce projet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Sidebar droite --}}
    <aside class="barre-laterale-ticket">

        {{-- Informations générales --}}
        <div class="bloc-lateral">
            <h3>Informations projet</h3>
            <p><strong>Client :</strong> {{ $projet->client->nom }}</p>
            <p><strong>Collaborateur :</strong> {{ $projet->collaborateur_nom ?? '—' }}</p>
            <p><strong>Créé le :</strong> {{ $projet->created_at->format('d/m/Y') }}</p>
        </div>

        {{-- Détails du contrat avec barre de progression --}}
        <div class="bloc-lateral">
            <h3>Contrat</h3>
            @php $pct = $projet->heures_total > 0 ? round(($projet->heures_consomme / $projet->heures_total) * 100) : 0; @endphp

            <p><strong>Heures incluses :</strong> {{ $projet->heures_total }}h</p>
            <p><strong>Heures consommées :</strong> {{ $projet->heures_consomme }}h</p>
            <p><strong>Heures restantes :</strong>
                <span class="{{ ($projet->heures_total - $projet->heures_consomme) < 2 ? 'texte-alerte' : 'texte-ok' }}">
                    {{ $projet->heures_total - $projet->heures_consomme }}h
                </span>
            </p>

            {{-- Taux horaire hors forfait si défini --}}
            @if($projet->taux_horaire > 0)
            <hr>
            <p><strong>Taux supplémentaire :</strong> {{ $projet->taux_horaire }}€/h</p>
            @endif

            {{-- Barre d'avancement du forfait --}}
            <div class="progress-bar" style="margin-top:15px;">
                <div class="fill" style="width:{{ $pct }}%; {{ $pct > 80 ? 'background:#dc2626;' : '' }}"></div>
            </div>
            <small class="texte-pourcentage">{{ $pct }}% consommé</small>
        </div>

        {{-- Action : ajouter un ticket --}}
        <div class="bloc-lateral">
            <h3>Actions</h3>
            <a href="{{ route('admin.tickets.create') }}" class="bouton-style" style="display:block; text-align:center; text-decoration:none;">
                <i class="fa-solid fa-plus"></i> Ajouter un ticket
            </a>
        </div>
    </aside>
</main>
@endsection