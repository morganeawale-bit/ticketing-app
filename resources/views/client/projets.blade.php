@extends('layouts.client')

@section('content')
<div class="container">

    {{-- En-tête --}}
    <div class="page-header">
        <div>
            <h1 class="titre-page-client">Mes Projets</h1>
            <p class="sous-titre">Pilotez vos contrats et suivez la consommation des heures en temps réel.</p>
        </div>
    </div>

    {{-- Tableau des projets --}}
    <table>
        <thead>
            <tr>
                <th>Détails du Projet</th>
                <th>Collaborateur</th>
                <th>Suivi du Forfait</th>
                <th>Disponibilité</th>
                <th class="text-center">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($projets as $projet)
            {{-- Calcul du pourcentage et classe couleur --}}
            @php
                $pct     = $projet->heures_total > 0 ? round(($projet->heures_consomme / $projet->heures_total) * 100) : 0;
                $restant = $projet->heures_total - $projet->heures_consomme;
                $classe  = $pct > 80 ? 'red' : 'green';
            @endphp
            <tr>
                {{-- Nom et référence --}}
                <td>
                    <div class="texte-titre-ticket">{{ $projet->nom }}</div>
                    <div class="texte-ref">{{ $projet->ref }}</div>
                </td>

                {{-- Collaborateur avec avatar --}}
                <td>
                    <div class="collab-info">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($projet->collaborateur_nom ?? 'Equipe') }}&background=ea9b66&color=fff"
                             class="avatar-petit" alt="Avatar">
                        <span>{{ $projet->collaborateur_nom ?? '—' }}</span>
                    </div>
                </td>

                {{-- Barre de progression du forfait --}}
                <td>
                    <div class="gauge-meta">
                        <span class="{{ $pct > 80 ? 'critical-text' : '' }}">
                            {{ $pct > 80 ? 'Critique' : 'Consommé' }} : {{ $pct }}%
                        </span>
                        <span><strong>{{ $projet->heures_consomme }}h</strong> / {{ $projet->heures_total }}h</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill {{ $classe }}" style="width: {{ $pct }}%;"></div>
                    </div>
                </td>

                {{-- Badge heures restantes --}}
                <td>
                    <span class="badge-dispo {{ $classe }}">{{ $restant }}h restante(s)</span>
                </td>

                {{-- Lien détail --}}
                <td class="text-center">
                    <a href="{{ route('client.projets.show', $projet->id) }}" class="btn-view">
                        <i class="fa-solid fa-eye"></i> Voir
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center texte-vide">Aucun projet pour le moment.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection