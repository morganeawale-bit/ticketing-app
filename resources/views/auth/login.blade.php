@extends('layouts.auth')

@section('content')
{{-- Page de connexion --}}
<div class="acceuil">

    {{-- Colonne gauche : message marketing --}}
    <div class="phrasemarketing">
        <h2>Bonjour !</h2>
        <h3>Gérez vos tickets en toute simplicité.</h3>
    </div>

    {{-- Colonne droite : formulaire de connexion --}}
    <div class="login">
        <h2>Connexion</h2>

        {{-- Message d'erreur si identifiants incorrects --}}
        @if($errors->any())
        <div class="alerte-erreur-auth">
            <i class="fa-solid fa-circle-exclamation"></i>
            {{ $errors->first() }}
        </div>
        @endif

        {{-- Message de statut (ex: déconnexion réussie) --}}
        @if(session('status'))
        <div class="alerte-succes-auth">
            {{ session('status') }}
        </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf

            {{-- Champ email --}}
            <div class="infoarentrer">
                <label>E-mail</label>
                <input type="email" name="email" placeholder="nom@exemple.com" value="{{ old('email') }}" required>
            </div>

            {{-- Champ mot de passe --}}
            <div class="infoarentrer">
                <label>Mot de passe</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>

            {{-- Bouton de connexion --}}
            <button type="submit" class="boutton">Se connecter</button>

            {{-- Lien vers l'inscription --}}
            <p class="lien">
                Pas de compte ? <a href="{{ route('register') }}">Créer un compte</a>
            </p>
        </form>

        {{-- Comptes de test pour faciliter la démonstration --}}
        <div class="bloc-comptes-test">
            <p class="titre-comptes-test">Comptes de test :</p>
            <p class="ligne-compte"><strong>Admin :</strong> bosslady@yahoo.fr / password</p>
            <p class="ligne-compte"><strong>Collab :</strong> rexy@yahoo.fr / password</p>
            <p class="ligne-compte"><strong>Client :</strong> travisscott@yahoo.fr / password</p>
        </div>
    </div>
</div>
@endsection