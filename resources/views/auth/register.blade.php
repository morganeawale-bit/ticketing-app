@extends('layouts.auth')

@section('content')
{{-- Page d'inscription d'un nouveau compte --}}
<div class="inscription">

    {{-- Colonne gauche : message d'accueil --}}
    <div class="message">
        <h2>Bonjour,</h2>
        <h3>Créez votre compte en toute simplicité !</h3>
    </div>

    {{-- Colonne droite : formulaire d'inscription --}}
    <div class="logup">
        <h2>Inscription</h2>

        {{-- Erreurs de validation --}}
        @if($errors->any())
        <div class="alerte-erreur-auth">
            <i class="fa-solid fa-circle-exclamation"></i>
            <ul class="liste-erreurs">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('register.post') }}" method="POST">
            @csrf

            {{-- Nom --}}
            <div class="informationperso">
                <label>Nom</label>
                <input type="text" name="nom" placeholder="Nom" value="{{ old('nom') }}" required>
            </div>

            {{-- Prénom --}}
            <div class="informationperso">
                <label>Prénom</label>
                <input type="text" name="prenom" placeholder="Prénom" value="{{ old('prenom') }}" required>
            </div>

            {{-- Email --}}
            <div class="informationperso">
                <label>Email</label>
                <input type="email" name="email" placeholder="nom@exemple.com" value="{{ old('email') }}" required>
            </div>

            {{-- Mot de passe --}}
            <div class="informationperso">
                <label>Mot de passe</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>

            {{-- Bouton de création de compte --}}
            <button type="submit" class="boutton">Créer le compte</button>

            {{-- Lien vers la connexion --}}
            <p class="lien">
                Déjà un compte ? <a href="{{ route('login') }}">Se connecter</a>
            </p>
        </form>
    </div>
</div>
@endsection