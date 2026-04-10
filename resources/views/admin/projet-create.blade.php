@extends('layouts.admin')

@section('content')
{{-- Page de création d'un nouveau projet --}}
<main class="page-formulaire">

    {{-- Présentation gauche --}}
    <div class="bloc-presentation">
        <h2>Nouveau projet</h2>
        <p>Rôle : <strong>Administrateur</strong></p>
        <p class="description-presentation">Créez un nouveau projet et associez-le à un client.</p>
    </div>

    {{-- Formulaire de création --}}
    <div class="bloc-formulaire">
        <h2>Détails du projet</h2>

        {{-- Erreurs de validation --}}
        @if($errors->any())
        <div class="alerte-erreur">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
        @endif

        <form action="{{ route('admin.projets.store') }}" method="POST">
            @csrf

            {{-- Nom du projet --}}
            <div class="champ-formulaire">
                <label>Nom du projet *</label>
                <input type="text" name="nom" placeholder="Ex : refonte site vitrine" value="{{ old('nom') }}" required>
            </div>

            {{-- Client associé --}}
            <div class="champ-formulaire">
                <label>Client associé *</label>
                <select name="client_id" required>
                    <option value="">-- Choisir un client --</option>
                    @foreach($clients as $client)
                    <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                        {{ $client->nom }}
                    </option>
                    @endforeach
                </select>
            </div>

            {{-- Collaborateur assigné --}}
            <div class="champ-formulaire">
                <label>Collaborateur assigné</label>
                <input type="text" name="collaborateur_nom" placeholder="Ex : Marc Lavoine" value="{{ old('collaborateur_nom') }}">
            </div>

            {{-- Description --}}
            <div class="champ-formulaire">
                <label>Description</label>
                <textarea name="description" rows="4" placeholder="Décrivez le contexte du projet...">{{ old('description') }}</textarea>
            </div>

            {{-- Détails du contrat (heures + taux) --}}
            <div class="bloc-facturation">
                <div class="grille-formulaire">
                    <div class="champ-formulaire">
                        <label>Nombre d'heures incluses</label>
                        <input type="number" name="heures_total" placeholder="Ex : 50" value="{{ old('heures_total') }}">
                    </div>
                    <div class="champ-formulaire">
                        <label>Taux horaire supplémentaire (€/h)</label>
                        <input type="number" name="taux_horaire" placeholder="Ex : 85" value="{{ old('taux_horaire') }}">
                    </div>
                </div>
            </div>

            {{-- Bouton de soumission --}}
            <button type="submit" class="bouton-style">
                <i class="fa-solid fa-floppy-disk"></i> Enregistrer le projet
            </button>

            {{-- Lien retour --}}
            <p class="lien-retour">
                <a href="{{ route('admin.projets') }}">Retour aux projets</a>
            </p>
        </form>
    </div>
</main>
@endsection