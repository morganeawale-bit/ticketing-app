@extends('layouts.collab')

@section('content')
<main class="container">

    {{-- En-tête de la page --}}
    <div class="entete-page">
        <div>
            <h1 class="titre-page">Mes Projets</h1>
            <p class="sous-titre">Suivez vos interventions et la consommation des heures.</p>
        </div>
    </div>

    {{-- Tableau des projets --}}
    <table class="tableau-suivi">
        <thead>
            <tr>
                <th>Projet</th>
                <th>Client</th>
                <th>Suivi du forfait</th>
                <th>Disponibilité</th>
                <th class="text-center">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($projets as $projet)
            {{-- Calcul du pourcentage et des couleurs selon l'avancement --}}
            @php
                $pct     = $projet->heures_total > 0 ? round(($projet->heures_consomme / $projet->heures_total) * 100) : 0;
                $restant = $projet->heures_total - $projet->heures_consomme;
                $classe  = $pct > 80 ? 'red' : ($pct > 50 ? 'orange' : 'green');
            @endphp
            <tr class="table-row-glass">

                {{-- Nom et référence du projet --}}
                <td>
                    <strong class="texte-titre-ticket">{{ $projet->nom }}</strong><br>
                    <small class="texte-ref">{{ $projet->ref }}</small>
                </td>

                {{-- Client avec avatar --}}
                <td>
                    <div class="collab-info">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($projet->client->nom) }}&background=ea9b66&color=fff"
                             class="avatar-petit" alt="{{ $projet->client->nom }}">
                        <span>{{ $projet->client->nom }}</span>
                    </div>
                </td>

                {{-- Barre de progression du forfait --}}
                <td class="gauge-cell">
                    <div class="gauge-meta">
                        <span class="{{ $pct > 80 ? 'critical-text' : '' }}">
                            {{ $pct > 80 ? 'Critique' : 'Consommé' }} : {{ $pct }}%
                        </span>
                        <span>{{ $projet->heures_consomme }}h / {{ $projet->heures_total }}h</span>
                    </div>
                    <div class="progress-bar">
                        <div class="fill progress-fill {{ $classe }}" style="width: {{ $pct }}%;"></div>
                    </div>
                </td>

                {{-- Badge heures restantes --}}
                <td>
                    <span class="badge-dispo {{ $classe }}">{{ $restant }}h restante(s)</span>
                </td>

                {{-- Lien vers le détail --}}
                <td class="text-center">
                    <a href="{{ route('collab.projet.detail', $projet->id) }}" class="btn-view">
                        <i class="fa-solid fa-eye"></i>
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
</main>
@endsection