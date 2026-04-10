@extends('layouts.admin')

@section('content')
<main class="conteneur-page">

    {{-- En-tête --}}
    <div class="entete-page">
        <div>
            <h1><i class="fa-solid fa-user-check"></i> Validation des comptes clients</h1>
            <p class="sous-titre">Rattachez les nouveaux clients à leur entreprise.</p>
        </div>
    </div>

    {{-- Message de succès --}}
    @if(session('success'))
    <div class="alerte-succes">
        <i class="fa-solid fa-check"></i> {{ session('success') }}
    </div>
    @endif

    {{-- Comptes en attente --}}
    @if($clientsEnAttente->count() > 0)
    <div class="carte-verre" style="margin-bottom:25px;">
        <h2 style="color:#dc2626; margin-bottom:20px;">
            <i class="fa-solid fa-clock"></i> En attente de validation ({{ $clientsEnAttente->count() }})
        </h2>

        <table class="tableau-utilisateurs">
            <thead>
                <tr>
                    <th>Utilisateur</th>
                    <th>Email</th>
                    <th>Entreprise demandée</th>
                    <th>Rattacher à</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($clientsEnAttente as $user)
                <tr>
                    {{-- Infos utilisateur --}}
                    <td>
                        <div class="infos-utilisateur">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($user->prenom.' '.$user->nom) }}&background=ea9b66&color=fff"
                                 class="avatar-petit" alt="Avatar">
                            <strong>{{ $user->prenom }} {{ $user->nom }}</strong>
                        </div>
                    </td>

                    {{-- Email --}}
                    <td>{{ $user->email }}</td>

                    {{-- Entreprise demandée --}}
                    <td>
                        <span style="background:#fff3e0; color:#b35a00; padding:4px 10px; border-radius:8px; font-size:13px; font-weight:600;">
                            {{ $user->entreprise_demandee ?? '—' }}
                        </span>
                    </td>

                    {{-- Select pour choisir le client (entreprise) --}}
                    <td>
                        <form action="{{ route('admin.clients.valider', $user->id) }}" method="POST"
                              id="form-valider-{{ $user->id }}">
                            @csrf
                            @method('PUT')
                            <select name="client_id" class="select-role" required>
                                <option value="">-- Choisir l'entreprise --</option>
                                @foreach($clients as $client)
                                <option value="{{ $client->id }}"
                                    {{-- Présélectionne si le nom correspond --}}
                                    {{ strtolower($client->nom) === strtolower($user->entreprise_demandee ?? '') ? 'selected' : '' }}>
                                    {{ $client->nom }}
                                </option>
                                @endforeach
                            </select>
                        </form>
                    </td>

                    {{-- Bouton valider --}}
                    <td class="text-center">
                        <button type="submit" form="form-valider-{{ $user->id }}"
                                class="bouton-style bouton-petit">
                            <i class="fa-solid fa-check"></i> Valider
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="carte-verre" style="text-align:center; padding:40px; margin-bottom:25px;">
        <i class="fa-solid fa-circle-check" style="font-size:40px; color:#15803d; margin-bottom:15px; display:block;"></i>
        <p style="color:#888;">Aucun compte en attente de validation.</p>
    </div>
    @endif

    {{-- Comptes clients déjà validés --}}
    <div class="carte-verre">
        <h2 style="color:#4b2c20; margin-bottom:20px;">
            <i class="fa-solid fa-users"></i> Clients validés
        </h2>
        <table class="tableau-utilisateurs">
            <thead>
                <tr>
                    <th>Utilisateur</th>
                    <th>Email</th>
                    <th>Entreprise rattachée</th>
                    <th>Depuis</th>
                </tr>
            </thead>
            <tbody>
                @forelse($clientsValides as $user)
                <tr>
                    <td>
                        <div class="infos-utilisateur">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($user->prenom.' '.$user->nom) }}&background=ea9b66&color=fff"
                                 class="avatar-petit" alt="Avatar">
                            <strong>{{ $user->prenom }} {{ $user->nom }}</strong>
                        </div>
                    </td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <span class="badge-role client">{{ $user->client->nom ?? '—' }}</span>
                    </td>
                    <td>{{ $user->created_at->format('d/m/Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center texte-vide">Aucun client validé.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</main>
@endsection