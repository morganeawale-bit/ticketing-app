@extends('layouts.admin')

@section('content')
<main class="conteneur-page">

    {{-- En-tête de la page --}}
    <div class="entete-page">
        <h1><i class="fa-solid fa-shield"></i> Gestion de l'équipe</h1>
    </div>

    {{-- Message de succès --}}
    @if(session('success'))
    <div class="alerte-succes">
        <i class="fa-solid fa-check"></i> {{ session('success') }}
    </div>
    @endif

    {{-- Tableau des utilisateurs avec gestion des rôles --}}
    <div class="carte-verre">
        <table class="tableau-equipe">
            <thead>
                <tr>
                    <th>Membre</th>
                    <th>Email</th>
                    <th>Rôle actuel</th>
                    <th>Changer le rôle</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    {{-- Informations utilisateur --}}
                    <td>
                        <div class="infos-utilisateur">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($user->prenom.' '.$user->nom) }}&background=ea9b66&color=fff"
                                 alt="Avatar {{ $user->prenom }}" class="avatar-petit">
                            <div>
                                <strong>{{ $user->prenom }} {{ $user->nom }}</strong><br>
                                <small>Depuis le {{ $user->created_at->format('d/m/Y') }}</small>
                            </div>
                        </div>
                    </td>

                    {{-- Email --}}
                    <td>{{ $user->email }}</td>

                    {{-- Badge du rôle actuel --}}
                    <td>
                        <span class="badge-role {{ $user->role === 'admin' ? 'admin' : ($user->role === 'collaborateur' ? 'collab' : 'client') }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>

                    {{-- Select de changement de rôle (soumission automatique au changement) --}}
                    <td>
                        <form action="{{ route('admin.users.updateRole', $user->id) }}" method="POST" id="form-role-{{ $user->id }}">
                            @csrf
                            @method('PUT')
                            <select name="role" class="select-role"
                                    onchange="document.getElementById('form-role-{{ $user->id }}').submit()">
                                <option value="admin"         {{ $user->role === 'admin'         ? 'selected' : '' }}>Administrateur</option>
                                <option value="collaborateur" {{ $user->role === 'collaborateur' ? 'selected' : '' }}>Collaborateur</option>
                                <option value="client"        {{ $user->role === 'client'        ? 'selected' : '' }}>Client</option>
                            </select>
                        </form>
                    </td>

                    {{-- Bouton de sauvegarde manuelle --}}
                    <td class="text-center">
                        <form action="{{ route('admin.users.updateRole', $user->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="role" value="{{ $user->role }}">
                            <button type="submit" class="bouton-style bouton-petit">
                                <i class="fa-solid fa-floppy-disk"></i> Sauvegarder
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</main>
@endsection