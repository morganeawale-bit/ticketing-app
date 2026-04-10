@extends('layouts.admin')

@section('content')
<main class="conteneur-page">

    {{-- En-tête page avec bouton d'ajout --}}
    <div class="entete-page">
        <h1><i class="fa-solid fa-building"></i> Gestion des clients</h1>
        <a href="{{ route('admin.clients.create') }}" class="bouton-action">
            <i class="fa-solid fa-plus"></i> Ajouter un client
        </a>
    </div>

    {{-- Message de succès --}}
    @if(session('success'))
    <div class="alerte-succes">
        <i class="fa-solid fa-check"></i> {{ session('success') }}
    </div>
    @endif

    {{-- Tableau des clients --}}
    <div class="carte-verre">
        <table class="tableau-clients">
            <thead>
                <tr>
                    <th>Entreprise</th>
                    <th>Projets</th>
                    <th>Tickets</th>
                    <th>Heures consommées</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($clients as $client)
                {{-- Calcul des totaux pour chaque client --}}
                @php
                    $totalTickets = $client->projets->sum(fn($p) => $p->tickets->count());
                    $totalConso   = $client->projets->sum('heures_consomme');
                    $totalInclus  = $client->projets->sum('heures_total');
                    $pct          = $totalInclus > 0 ? round(($totalConso / $totalInclus) * 100) : 0;
                @endphp
                <tr>
                    <td><strong>{{ $client->nom }}</strong></td>
                    <td>{{ $client->projets->count() }} projet(s)</td>
                    <td>{{ $totalTickets }} ticket(s)</td>

                    {{-- Barre de progression des heures --}}
                    <td>
                        {{ $totalConso }}h / {{ $totalInclus }}h
                        @if($totalInclus > 0)
                        <div class="progress-bar" style="margin-top:6px;">
                            <div class="fill" style="width:{{ $pct }}%; {{ $pct > 80 ? 'background:#dc2626;' : '' }}"></div>
                        </div>
                        @endif
                    </td>

                    {{-- Bouton de suppression avec confirmation --}}
                    <td class="text-center">
                        <form action="{{ route('admin.clients.destroy', $client->id) }}" method="POST"
                              onsubmit="return confirm('Supprimer ce client ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bouton-supprimer">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                {{-- État vide --}}
                <tr>
                    <td colspan="5" class="text-center texte-vide">
                        Aucun client pour le moment.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</main>
@endsection