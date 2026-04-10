@extends('layouts.admin')

@section('content')
<main class="conteneur-page">

    {{-- En-tête de la page --}}
    <div class="entete-page">
        <div>
            <h1><i class="fa-solid fa-users"></i> Gestion des utilisateurs</h1>
            <p class="sous-titre">Tous les comptes de la plateforme.</p>
        </div>
    </div>

    {{-- Résumé statistiques par rôle --}}
    <div class="resume-utilisateurs">
        <div class="carte-kpi">
            <div class="icone-kpi icone-bleue"><i class="fa-solid fa-users"></i></div>
            <div class="donnees-kpi">
                <span class="texte-kpi">Total</span>
                <span class="valeur-kpi">{{ $users->count() }}</span>
            </div>
        </div>
        <div class="carte-kpi">
            <div class="icone-kpi icone-or"><i class="fa-solid fa-user-shield"></i></div>
            <div class="donnees-kpi">
                <span class="texte-kpi">Admins</span>
                <span class="valeur-kpi">{{ $users->where('role','admin')->count() }}</span>
            </div>
        </div>
        <div class="carte-kpi">
            <div class="icone-kpi icone-rouge"><i class="fa-solid fa-user-gear"></i></div>
            <div class="donnees-kpi">
                <span class="texte-kpi">Collabs</span>
                <span class="valeur-kpi">{{ $users->where('role','collaborateur')->count() }}</span>
            </div>
        </div>
        <div class="carte-kpi">
            <div class="icone-kpi icone-verte"><i class="fa-solid fa-building"></i></div>
            <div class="donnees-kpi">
                <span class="texte-kpi">Clients</span>
                <span class="valeur-kpi">{{ $users->where('role','client')->count() }}</span>
            </div>
        </div>
    </div>

    {{-- Tableau des utilisateurs --}}
    <div class="carte-verre">
        <table class="tableau-utilisateurs">
            <thead>
                <tr>
                    <th>Utilisateur</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>Téléphone</th>
                    <th>Membre depuis</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    {{-- Avatar + nom --}}
                    <td>
                        <div class="infos-utilisateur">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($user->prenom.' '.$user->nom) }}&background=ea9b66&color=fff"
                                 alt="Avatar {{ $user->prenom }}" class="avatar-petit">
                            <strong>{{ $user->prenom }} {{ $user->nom }}</strong>
                        </div>
                    </td>

                    {{-- Email --}}
                    <td>{{ $user->email }}</td>

                    {{-- Badge rôle --}}
                    <td>
                        <span class="badge-role {{ $user->role === 'admin' ? 'admin' : ($user->role === 'collaborateur' ? 'collab' : 'client') }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>

                    {{-- Téléphone --}}
                    <td>{{ $user->telephone ?? '—' }}</td>

                    {{-- Date d'inscription --}}
                    <td>{{ $user->created_at->format('d/m/Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</main>
@endsection