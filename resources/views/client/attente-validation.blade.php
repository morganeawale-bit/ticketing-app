@extends('layouts.auth')

@section('content')
<div class="acceuil">

    {{-- Colonne gauche --}}
    <div class="phrasemarketing">
        <h2>Presque prêt !</h2>
        <h3>Votre compte est en cours de validation.</h3>
    </div>

    {{-- Formulaire de demande d'entreprise --}}
    <div class="login">
        <h2>Rejoindre une entreprise</h2>

        @if(session('success'))
        <div class="alerte-succes-auth">
            <i class="fa-solid fa-check"></i> {{ session('success') }}
        </div>
        @endif

        @if($errors->any())
        <div class="alerte-erreur-auth">
            {{ $errors->first() }}
        </div>
        @endif

        {{-- Si le client a déjà soumis une demande --}}
        @if(Auth::user()->entreprise_demandee && !Auth::user()->compte_valide)
        <div class="bloc-attente-validation">
            <i class="fa-solid fa-hourglass-half icone-attente"></i>
            <h3>Demande envoyée !</h3>
            <p>Votre demande de rattachement à <strong>{{ Auth::user()->entreprise_demandee }}</strong> est en cours de validation par l'administrateur.</p>
            <p class="texte-delai">Vous recevrez accès à vos projets dès validation.</p>
        </div>
        @else
        {{-- Formulaire pour soumettre le nom de l'entreprise --}}
        <p class="texte-explication">
            Indiquez le nom de votre entreprise pour que l'administrateur puisse vous rattacher aux bons projets.
        </p>

        <form action="{{ route('client.demande.entreprise') }}" method="POST">
            @csrf
            <div class="infoarentrer">
                <label>Nom de votre entreprise *</label>
                <input type="text" name="entreprise_demandee"
                       placeholder="Ex : Boulangerie Dupont"
                       value="{{ old('entreprise_demandee') }}" required>
            </div>
            <button type="submit" class="boutton">
                <i class="fa-solid fa-paper-plane"></i> Envoyer la demande
            </button>
        </form>
        @endif

        {{-- Lien de déconnexion --}}
        <form action="{{ route('logout') }}" method="POST" style="margin-top:20px; text-align:center;">
            @csrf
            <button type="submit" class="lien" style="background:none; border:none; cursor:pointer; font-family:inherit;">
                <a style="color:#dc2626;">Se déconnecter</a>
            </button>
        </form>
    </div>
</div>
@endsection