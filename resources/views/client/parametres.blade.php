@extends('layouts.client')

@section('content')
<div class="container">

    {{-- En-tête --}}
    <div class="entete-page-client">
        <h1 class="titre-page-client">Paramètres du compte</h1>
        <p class="sous-titre">Modifiez vos informations et préférences.</p>
    </div>

    {{-- Message de succès --}}
    @if(session('success'))
    <div class="alerte-succes-client">
        <i class="fa-solid fa-check"></i> {{ session('success') }}
    </div>
    @endif

    {{-- Section : Informations personnelles --}}
    <div class="glass-card section-parametres-client">
        <div class="entete-section-client">
            <div class="icone-section"><i class="fa-solid fa-user"></i></div>
            <h2>Mes informations</h2>
        </div>

        <form action="{{ route('client.parametres.update') }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Erreurs de validation --}}
            @if($errors->any())
            <div class="alerte-erreur-client">
                @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
            </div>
            @endif

            {{-- Prénom et nom --}}
            <div class="grille-champs">
                <div class="champ-client">
                    <label class="label-client">Prénom</label>
                    <input type="text" name="prenom" value="{{ Auth::user()->prenom }}" style="width:100%;" required>
                </div>
                <div class="champ-client">
                    <label class="label-client">Nom</label>
                    <input type="text" name="nom" value="{{ Auth::user()->nom }}" style="width:100%;" required>
                </div>
            </div>

            {{-- Email --}}
            <div class="champ-client">
                <label class="label-client">Email</label>
                <input type="email" name="email" value="{{ Auth::user()->email }}" style="width:100%;" required>
            </div>

            {{-- Téléphone --}}
            <div class="champ-client">
                <label class="label-client">Téléphone</label>
                <input type="text" name="telephone" value="{{ Auth::user()->telephone ?? '' }}" style="width:100%;" placeholder="06 00 00 00 00">
            </div>

            <button type="submit" class="btn-valider">
                <i class="fa-solid fa-floppy-disk"></i> Enregistrer
            </button>
        </form>
    </div>

    {{-- Section : Sécurité --}}
    <div class="glass-card section-parametres-client">
        <div class="entete-section-client">
            <div class="icone-section"><i class="fa-solid fa-lock"></i></div>
            <h2>Sécurité</h2>
        </div>

        <form action="{{ route('client.password.update') }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Nouveau mot de passe et confirmation --}}
            <div class="grille-champs">
                <div class="champ-client">
                    <label class="label-client">Nouveau mot de passe</label>
                    <input type="password" name="password" placeholder="••••••••" style="width:100%;">
                </div>
                <div class="champ-client">
                    <label class="label-client">Confirmer</label>
                    <input type="password" name="password_confirmation" placeholder="••••••••" style="width:100%;">
                </div>
            </div>

            <button type="submit" class="btn-valider">
                <i class="fa-solid fa-shield-halved"></i> Mettre à jour
            </button>
        </form>
    </div>

</div>
@endsection