@extends('layouts.admin')

@section('content')
<main class="conteneur-page">

    {{-- En-tête avec bouton de création --}}
    <div class="entete-page">
        <h1><i class="fa-solid fa-folder-open"></i> Gestion des projets</h1>
        <a href="{{ route('admin.projets.create') }}" class="bouton-action">
            <i class="fa-solid fa-folder-plus"></i> Nouveau projet
        </a>
    </div>

    {{-- Message de succès --}}
    @if(session('success'))
    <div class="alerte-succes">
        <i class="fa-solid fa-check"></i> {{ session('success') }}
    </div>
    @endif

    {{-- Tableau des projets --}}
    <div class="carte-verre">
        <table class="tableau-projets">
            <thead>
                <tr>
                    <th>Projet</th>
                    <th>Client</th>
                    <th>Collaborateur</th>
                    <th>Contrat</th>
                    <th>Avancement</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($projets as $projet)
                {{-- Calcul du pourcentage consommé --}}
                @php $pct = $projet->heures_total > 0 ? round(($projet->heures_consomme / $projet->heures_total) * 100) : 0; @endphp
                <tr>
                    {{-- Nom et référence du projet --}}
                    <td>
                        <strong>{{ $projet->nom }}</strong><br>
                        <small class="texte-ref">{{ $projet->ref }}</small>
                    </td>

                    {{-- Client associé --}}
                    <td>{{ $projet->client->nom }}</td>

                    {{-- Collaborateur assigné --}}
                    <td>{{ $projet->collaborateur_nom ?? '—' }}</td>

                    {{-- Détails du contrat --}}
                    <td>
                        {{ $projet->heures_consomme }}h / {{ $projet->heures_total }}h incluses
                        @if($projet->taux_horaire > 0)
                        <br><small class="texte-taux">{{ $projet->taux_horaire }}€/h hors forfait</small>
                        @endif
                    </td>

                    {{-- Barre de progression --}}
                    <td class="cellule-avancement">
                        <div class="meta-progression">
                            <span>{{ $pct }}%</span>
                            <span>{{ $projet->heures_total - $projet->heures_consomme }}h restantes</span>
                        </div>
                        <div class="progress-bar">
                            <div class="fill" style="width:{{ $pct }}%; {{ $pct > 80 ? 'background:#dc2626;' : ($pct > 50 ? 'background:#d97706;' : '') }}"></div>
                        </div>
                    </td>

                    {{-- Actions --}}
                    <td class="text-center">
                        <a href="{{ route('admin.projets.show', $projet->id) }}" class="bouton-action-tableau">
                            <i class="fa-solid fa-eye"></i> Voir
                        </a>
                    </td>
                </tr>
                @empty
                {{-- État vide --}}
                <tr>
                    <td colspan="6" class="text-center texte-vide">Aucun projet pour le moment.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</main>
@endsection