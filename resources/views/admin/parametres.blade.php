@extends('layouts.admin')

@section('content')
<main class="conteneur-page">

    {{-- En-tête de la page --}}
    <div class="entete-page">
        <div>
            <h1><i class="fa-solid fa-gears"></i> Paramètres système</h1>
            <p class="sous-titre">Configurez les options globales de votre plateforme</p>
        </div>
    </div>

    {{-- Message de succès --}}
    @if(session('success'))
    <div class="alerte-succes">
        <i class="fa-solid fa-check"></i> {{ session('success') }}
    </div>
    @endif

    {{-- Section : Informations du compte --}}
    <div class="carte-verre section-parametres">
        <div class="entete-section-parametres">
            <div class="icone-section">
                <i class="fa-solid fa-user"></i>
            </div>
            <h2>Mon compte</h2>
        </div>

        <form action="{{ route('admin.parametres.update') }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Erreurs de validation --}}
            @if($errors->any())
            <div class="alerte-erreur">
                @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
            </div>
            @endif

            {{-- Prénom et Nom --}}
            <div class="grille-formulaire">
                <div class="champ-formulaire">
                    <label>Prénom</label>
                    <input type="text" name="prenom" value="{{ Auth::user()->prenom }}" required>
                </div>
                <div class="champ-formulaire">
                    <label>Nom</label>
                    <input type="text" name="nom" value="{{ Auth::user()->nom }}" required>
                </div>
            </div>

            {{-- Email --}}
            <div class="champ-formulaire">
                <label>Email</label>
                <input type="email" name="email" value="{{ Auth::user()->email }}" required>
            </div>

            {{-- Téléphone --}}
            <div class="champ-formulaire">
                <label>Téléphone</label>
                <input type="text" name="telephone" value="{{ Auth::user()->telephone ?? '' }}" placeholder="06 00 00 00 00">
            </div>

            <button type="submit" class="bouton-style">
                <i class="fa-solid fa-floppy-disk"></i> Enregistrer
            </button>
        </form>
    </div>

    {{-- Section : Changement de mot de passe --}}
    <div class="carte-verre section-parametres">
        <div class="entete-section-parametres">
            <div class="icone-section">
                <i class="fa-solid fa-lock"></i>
            </div>
            <h2>Changer le mot de passe</h2>
        </div>

        <form action="{{ route('admin.password.update') }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Nouveau mot de passe et confirmation --}}
            <div class="grille-formulaire">
                <div class="champ-formulaire">
                    <label>Nouveau mot de passe</label>
                    <input type="password" name="password" placeholder="••••••••">
                </div>
                <div class="champ-formulaire">
                    <label>Confirmer</label>
                    <input type="password" name="password_confirmation" placeholder="••••••••">
                </div>
            </div>

            <button type="submit" class="bouton-style">
                <i class="fa-solid fa-shield-halved"></i> Mettre à jour
            </button>
        </form>
    </div>

    {{-- Section : Notifications --}}
    <div class="carte-verre section-parametres">
        <div class="entete-section-parametres">
            <div class="icone-section">
                <i class="fa-solid fa-bell"></i>
            </div>
            <h2>Alertes et notifications</h2>
        </div>

        <div class="toggle-group">
            {{-- Option : Email nouveau ticket --}}
            <div class="toggle-item">
                <div>
                    <strong>Email à chaque nouveau ticket</strong>
                    <p class="texte-option">Recevoir une notification à la création d'un ticket</p>
                </div>
                <input type="checkbox" checked class="checkbox-option">
            </div>

            {{-- Option : Rapport hebdomadaire --}}
            <div class="toggle-item">
                <div>
                    <strong>Rapport hebdomadaire</strong>
                    <p class="texte-option">Résumé envoyé chaque lundi matin</p>
                </div>
                <input type="checkbox" checked class="checkbox-option">
            </div>
        </div>
    </div>

    {{-- Section : Sécurité et maintenance --}}
    <div class="carte-verre section-parametres danger-zone">
        <div class="entete-section-parametres">
            <div class="icone-section icone-danger">
                <i class="fa-solid fa-shield-halved"></i>
            </div>
            <h2 class="titre-danger">Sécurité et maintenance</h2>
        </div>

        {{-- Mode maintenance --}}
        <div class="toggle-item">
            <div>
                <strong>Mode maintenance</strong>
                <p class="texte-option">Désactive l'accès pour les clients et collaborateurs</p>
            </div>
            <button class="bouton-style bouton-contour">
                <i class="fa-solid fa-power-off"></i> Activer
            </button>
        </div>
    </div>

</main>
@endsection