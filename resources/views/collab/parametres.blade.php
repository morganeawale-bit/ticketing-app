@extends('layouts.collab')

@section('content')
<main class="container">

    {{-- En-tête de la page --}}
    <div class="entete-page">
        <div>
            <h1 class="titre-page"><i class="fa-solid fa-sliders"></i> Mes préférences</h1>
            <p class="sous-titre">Personnalisez votre espace de travail</p>
        </div>
    </div>

    {{-- Message de succès --}}
    @if(session('success'))
    <div class="alerte-succes">
        <i class="fa-solid fa-check"></i> {{ session('success') }}
    </div>
    @endif

    <div class="settings-container">

        {{-- Section : Informations du compte --}}
        <section class="glass-card settings-section">
            <div class="section-icon"><i class="fa-solid fa-user"></i></div>
            <div class="section-content">
                <h2>Mon compte</h2>

                <form action="{{ route('collab.parametres.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Erreurs de validation --}}
                    @if($errors->any())
                    <div class="alerte-erreur-auth">
                        @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                    </div>
                    @endif

                    {{-- Prénom et nom --}}
                    <div class="form-grid">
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
                        <label>Email</label>
                        <input type="email" name="email" value="{{ Auth::user()->email }}" required>
                    </div>

                    {{-- Téléphone --}}
                    <div class="infoarentrer">
                        <label>Téléphone</label>
                        <input type="text" name="telephone" value="{{ Auth::user()->telephone ?? '' }}" placeholder="06 00 00 00 00">
                    </div>

                    <button type="submit" class="btn-main-save">
                        <i class="fa-solid fa-floppy-disk"></i> Enregistrer
                    </button>
                </form>
            </div>
        </section>

        {{-- Section : Mot de passe --}}
        <section class="glass-card settings-section">
            <div class="section-icon"><i class="fa-solid fa-lock"></i></div>
            <div class="section-content">
                <h2>Changer le mot de passe</h2>

                <form action="{{ route('collab.password.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Nouveau MDP et confirmation --}}
                    <div class="form-grid">
                        <div class="infoarentrer">
                            <label>Nouveau mot de passe</label>
                            <input type="password" name="password" placeholder="••••••••">
                        </div>
                        <div class="infoarentrer">
                            <label>Confirmer</label>
                            <input type="password" name="password_confirmation" placeholder="••••••••">
                        </div>
                    </div>

                    <button type="submit" class="btn-main-save">
                        <i class="fa-solid fa-shield-halved"></i> Mettre à jour
                    </button>
                </form>
            </div>
        </section>

        {{-- Section : Notifications --}}
        <section class="glass-card settings-section">
            <div class="section-icon"><i class="fa-solid fa-bell"></i></div>
            <div class="section-content">
                <h2>Mes notifications</h2>
                <div class="toggle-group">
                    <div class="toggle-item">
                        <span>M'alerter par email pour mes tickets assignés</span>
                        <input type="checkbox" checked class="checkbox-option">
                    </div>
                    <div class="toggle-item">
                        <span>Rappel de saisie des heures (quotidien)</span>
                        <input type="checkbox" class="checkbox-option">
                    </div>
                    <div class="toggle-item">
                        <span>Notifications sonores sur le navigateur</span>
                        <input type="checkbox" class="checkbox-option">
                    </div>
                </div>
            </div>
        </section>

        {{-- Actions bas de page --}}
        <div class="settings-actions">
            <button class="btn-reset">Réinitialiser</button>
        </div>
    </div>
</main>
@endsection