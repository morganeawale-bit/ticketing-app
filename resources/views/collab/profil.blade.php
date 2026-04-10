@extends('layouts.collab')

@section('content')
<main class="container">

    {{-- Message de succès après mise à jour --}}
    @if(session('success'))
    <div class="alerte-succes">
        <i class="fa-solid fa-check"></i> {{ session('success') }}
    </div>
    @endif

    {{-- En-tête profil : avatar + nom + stats --}}
    <div class="profile-header-card glass-card">
        <div class="profile-main-info">

            {{-- Avatar généré depuis le nom --}}
            <div class="avatar-container">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->prenom.' '.Auth::user()->nom) }}&background=b35a00&color=fff&size=150"
                     alt="Avatar {{ Auth::user()->prenom }}">
                <button class="edit-avatar-btn">
                    <i class="fa-solid fa-camera"></i>
                </button>
            </div>

            {{-- Nom, rôle, date d'inscription --}}
            <div class="profile-text">
                <div class="profile-name-row">
                    <h1 class="titre-page">{{ Auth::user()->prenom }} {{ Auth::user()->nom }}</h1>
                    <a href="{{ route('collab.parametres') }}" class="bouton-parametres-petit" title="Paramètres">
                        <i class="fa-solid fa-gear"></i>
                    </a>
                </div>
                <span class="badge-role collab">Collaborateur</span>
                <p class="membre-depuis">Membre depuis {{ Auth::user()->created_at->format('F Y') }}</p>
            </div>
        </div>

        {{-- Statistiques rapides --}}
        <div class="profile-quick-stats">
            <div class="stat-item">
                <span class="stat-value">{{ $ticketsAssignes }}</span>
                <span class="stat-label">Tickets assignés</span>
            </div>
            <div class="stat-item">
                <span class="stat-value">{{ $ticketsResolus }}</span>
                <span class="stat-label">Tickets résolus</span>
            </div>
            <div class="stat-item">
                <span class="stat-value">{{ $tempsTotalSaisi }}h</span>
                <span class="stat-label">Temps saisi</span>
            </div>
        </div>
    </div>

    {{-- Grille : formulaire + activité --}}
    <div class="profile-content-grid">

        {{-- Formulaire de modification --}}
        <section class="glass-card">
            <h2 class="titre-section"><i class="fa-solid fa-user-pen"></i> Mes informations</h2>

            <form action="{{ route('collab.profil.update') }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Erreurs de validation --}}
                @if($errors->any())
                <div class="alerte-erreur-auth">
                    @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
                @endif

                {{-- Prénom et nom --}}
                <div class="form-row">
                    <div class="infoarentrer">
                        <label>Prénom</label>
                        <input type="text" name="prenom" value="{{ Auth::user()->prenom }}" required>
                    </div>
                    <div class="infoarentrer">
                        <label>Nom</label>
                        <input type="text" name="nom" value="{{ Auth::user()->nom }}" required>
                    </div>
                </div>

                {{-- Email --}}
                <div class="infoarentrer">
                    <label>Adresse Email</label>
                    <input type="email" name="email" value="{{ Auth::user()->email }}" required>
                </div>

                {{-- Téléphone --}}
                <div class="infoarentrer">
                    <label>Téléphone</label>
                    <input type="text" name="telephone" value="{{ Auth::user()->telephone ?? '' }}" placeholder="06 00 00 00 00">
                </div>

                <hr class="form-divider">

                {{-- Changement de mot de passe (optionnel) --}}
                <div class="infoarentrer">
                    <label>Nouveau mot de passe <small class="texte-optionnel">(laisser vide pour ne pas changer)</small></label>
                    <input type="password" name="password" placeholder="••••••••">
                </div>

                <div class="infoarentrer">
                    <label>Confirmer le mot de passe</label>
                    <input type="password" name="password_confirmation" placeholder="••••••••">
                </div>

                <div class="form-footer">
                    <a href="{{ route('collab.parametres') }}" class="btn-cancel">Annuler</a>
                    <button type="submit" class="btn-main-save">
                        <i class="fa-solid fa-floppy-disk"></i> Sauvegarder
                    </button>
                </div>
            </form>
        </section>

        {{-- Activité récente --}}
        <section class="glass-card activity-card">
            <h2 class="titre-section"><i class="fa-solid fa-clock-rotate-left"></i> Activité récente</h2>

            <div class="activity-list">
                @forelse($dernierTickets as $ticket)
                <div class="activity-item">
                    <div class="activity-icon {{ $ticket->statut === 'Résolu' ? 'success' : 'info' }}">
                        <i class="fa-solid {{ $ticket->statut === 'Résolu' ? 'fa-check' : 'fa-ticket' }}"></i>
                    </div>
                    <div class="activity-info">
                        <strong>{{ $ticket->titre }}</strong>
                        <p>{{ $ticket->projet->nom }} • {{ $ticket->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                @empty
                <p class="texte-vide">Aucune activité récente.</p>
                @endforelse
            </div>
        </section>
    </div>
</main>
@endsection