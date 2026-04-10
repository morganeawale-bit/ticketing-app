@extends('layouts.admin')

@section('content')
{{-- Page de création d'un nouveau ticket avec assignation d'un collaborateur --}}
<main class="page-formulaire">

    {{-- Présentation gauche --}}
    <div class="bloc-presentation">
        <h2>Nouveau ticket</h2>
        <p>Rôle : <strong>Administrateur</strong></p>
        <p class="description-presentation">Créez une intervention et assignez un collaborateur qualifié.</p>
    </div>

    {{-- Formulaire de création --}}
    <div class="bloc-formulaire">
        <h2>Détails de l'intervention</h2>

        {{-- Erreurs de validation --}}
        @if($errors->any())
        <div class="alerte-erreur">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
        @endif

        <form action="{{ route('admin.tickets.store') }}" method="POST">
            @csrf

            {{-- Titre du ticket --}}
            <div class="champ-formulaire">
                <label>Titre du problème *</label>
                <input type="text" name="titre" placeholder="Ex : panne réseau..." value="{{ old('titre') }}" required>
            </div>

            {{-- Projet associé avec heures restantes --}}
            <div class="champ-formulaire">
                <label>Projet associé *</label>
                <select name="projet_id" required>
                    <option value="">-- Sélectionner le projet --</option>
                    @foreach($projets as $projet)
                    <option value="{{ $projet->id }}" {{ old('projet_id') == $projet->id ? 'selected' : '' }}>
                        {{ $projet->client->nom }} / {{ $projet->nom }}
                        ({{ $projet->heures_total - $projet->heures_consomme }}h restantes)
                    </option>
                    @endforeach
                </select>
            </div>

            {{-- Assignation collaborateur --}}
            <div class="champ-formulaire">
                <label>Assigner à un collaborateur</label>
                <select name="collaborateur_id">
                    <option value="">-- Choisir un collaborateur --</option>
                    @foreach($collabs as $collab)
                    <option value="{{ $collab->id }}" {{ old('collaborateur_id') == $collab->id ? 'selected' : '' }}>
                        {{ $collab->prenom }} {{ $collab->nom }}
                    </option>
                    @endforeach
                </select>
            </div>

            {{-- Priorité --}}
            <div class="champ-formulaire">
                <label>Priorité</label>
                <select name="priorite" id="priorite">
                    <option value="basse"   {{ old('priorite') === 'basse'            ? 'selected' : '' }}>Basse</option>
                    <option value="moyenne" {{ old('priorite', 'moyenne') === 'moyenne' ? 'selected' : '' }}>Moyenne</option>
                    <option value="haute"   {{ old('priorite') === 'haute'            ? 'selected' : '' }}>Haute</option>
                </select>
            </div>

            {{-- Type de facturation --}}
            <div class="champ-formulaire">
                <label>Type de facturation *</label>
                <select name="type_facturation" id="typefacturation" required>
                    <option value="Inclus dans contrat">Inclus dans le contrat (forfait)</option>
                    <option value="Hors Forfait">Hors forfait (facturable)</option>
                </select>
            </div>

            {{-- Bloc heures estimées — affiché uniquement si "Hors forfait" --}}
            <div id="blocfacturation" class="bloc-facturation" style="display:none;">
                <div class="champ-formulaire">
                    <label>Heures estimées</label>
                    <input type="number" name="temps_estime" step="0.5" placeholder="Ex : 2" value="{{ old('temps_estime') }}">
                </div>
            </div>

            {{-- Description --}}
            <div class="champ-formulaire">
                <label>Description détaillée</label>
                <textarea name="description" rows="4" placeholder="Décrivez l'anomalie constatée...">{{ old('description') }}</textarea>
            </div>

            {{-- Bouton de soumission --}}
            <button type="submit" class="bouton-style">
                <i class="fa-solid fa-floppy-disk"></i> Enregistrer le ticket
            </button>

            {{-- Lien retour --}}
            <p class="lien-retour">
                <a href="{{ route('admin.tickets') }}">Retour aux tickets</a>
            </p>
        </form>
    </div>
</main>

<script>
    // Affiche le bloc d'heures estimées si le type "Hors forfait" est sélectionné
    const selectType = document.getElementById('typefacturation');
    const bloc = document.getElementById('blocfacturation');
    selectType.addEventListener('change', function () {
        bloc.style.display = this.value === 'Hors Forfait' ? 'block' : 'none';
    });
</script>
@endsection