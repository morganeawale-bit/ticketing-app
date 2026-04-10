@extends('layouts.admin')

@section('content')
{{-- Page de création d'un nouveau client (entreprise) --}}
<main class="page-formulaire">

    {{-- Présentation gauche --}}
    <div class="bloc-presentation">
        <h2>Nouveau client</h2>
        <p>Rôle : <strong>Administrateur</strong></p>
        <p class="description-presentation">Ajoutez une nouvelle entreprise cliente à la plateforme.</p>
    </div>

    {{-- Formulaire de création --}}
    <div class="bloc-formulaire">
        <h2>Informations du client</h2>

        {{-- Affichage des erreurs de validation --}}
        @if($errors->any())
        <div class="alerte-erreur">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
        @endif

        <form action="{{ route('admin.clients.store') }}" method="POST">
            @csrf

            {{-- Nom de l'entreprise --}}
            <div class="champ-formulaire">
                <label>Nom de l'entreprise *</label>
                <input type="text" name="nom" placeholder="Ex : Boulangerie Dupont" value="{{ old('nom') }}" required>
            </div>

            {{-- Bouton de soumission --}}
            <button type="submit" class="bouton-style">
                <i class="fa-solid fa-floppy-disk"></i> Enregistrer le client
            </button>

            {{-- Lien retour --}}
            <p class="lien-retour">
                <a href="{{ route('admin.clients') }}">Retour aux clients</a>
            </p>
        </form>
    </div>
</main>
@endsection