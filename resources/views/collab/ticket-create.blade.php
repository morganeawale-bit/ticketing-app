@extends('layouts.collab')

@section('content')
{{-- Page de création d'un nouveau ticket par le collaborateur --}}
<div class="acceuil">

    {{-- Présentation gauche --}}
    <div class="phrasemarketing">
        <h2>Nouveau Ticket</h2>
        <p>Rôle : <strong>Collaborateur</strong></p>
        <p class="description-presentation">Documentez votre intervention pour assurer le suivi du projet.</p>
    </div>

    {{-- Formulaire de création --}}
    <div class="login">
        <h2>Détails de l'intervention</h2>

        {{-- Erreurs de validation --}}
        @if($errors->any())
        <div class="alerte-erreur-auth">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
        @endif

        <form action="{{ route('collab.tickets.store') }}" method="POST">
            @csrf

            {{-- Titre du ticket --}}
            <div class="infoarentrer">
                <label><i class="fa-solid fa-tag"></i> Titre du problème *</label>
                <input type="text" name="titre" placeholder="Ex: Correction bug CSS..." value="{{ old('titre') }}" required>
            </div>

            {{-- Projet associé --}}
            <div class="infoarentrer">
                <label><i class="fa-solid fa-folder-open"></i> Client &amp; Projet lié *</label>
                <select name="projet_id" required>
                    <option value="">-- Sélectionner le projet --</option>
                    @foreach($projets as $projet)
                    <option value="{{ $projet->id }}" {{ old('projet_id') == $projet->id ? 'selected' : '' }}>
                        {{ $projet->client->nom }} / {{ $projet->nom }}
                    </option>
                    @endforeach
                </select>
            </div>

            {{-- Type de facturation --}}
            <div class="infoarentrer">
                <label><i class="fa-solid fa-file-invoice-dollar"></i> Type de prestation *</label>
                <select name="type_facturation" id="typefacturation" required>
                    <option value="Inclus dans contrat">Inclus dans le contrat (Forfait)</option>
                    <option value="Hors Forfait">Hors forfait (Facturable)</option>
                </select>
            </div>

            {{-- Priorité --}}
            <div class="infoarentrer">
                <label><i class="fa-solid fa-triangle-exclamation"></i> Niveau de priorité</label>
                <select name="priorite" id="priorite">
                    <option value="basse">Basse (Amélioration mineure)</option>
                    <option value="moyenne" selected>Moyenne (Bug standard)</option>
                    <option value="haute">Haute (Blocage / Urgent)</option>
                </select>
            </div>

            {{-- Heures estimées — visible uniquement si "Hors forfait" --}}
            <div id="blocfacturation" class="bloc-facturation" style="display:none;">
                <div class="infoarentrer">
                    <label>Heures estimées</label>
                    <input type="number" name="temps_estime" step="0.5" placeholder="Ex: 1.5" value="{{ old('temps_estime') }}">
                </div>
            </div>

            {{-- Description --}}
            <div class="infoarentrer">
                <label><i class="fa-solid fa-pen-to-square"></i> Description des travaux</label>
                <textarea name="description" rows="4" placeholder="Détaillez ce que vous allez réaliser...">{{ old('description') }}</textarea>
            </div>

            {{-- Bouton de soumission --}}
            <button type="submit" class="boutton">Créer le ticket</button>

            {{-- Lien d'annulation --}}
            <p class="lien">
                <a href="{{ route('collab.tickets') }}">Annuler et revenir à la liste</a>
            </p>
        </form>
    </div>
</div>

<script>
    // Affiche le bloc d'heures si "Hors forfait" est sélectionné
    const selectType = document.getElementById('typefacturation');
    const bloc = document.getElementById('blocfacturation');
    selectType.addEventListener('change', function () {
        bloc.style.display = this.value === 'Hors Forfait' ? 'block' : 'none';
    });

    // Change la couleur de la bordure du select selon la priorité choisie
    const selectPrio = document.getElementById('priorite');
    selectPrio.addEventListener('change', function () {
        if (this.value === 'haute')       this.style.borderLeft = '5px solid #dc2626';
        else if (this.value === 'basse')  this.style.borderLeft = '5px solid #16a34a';
        else                              this.style.borderLeft = '5px solid #d97706';
    });
</script>
@endsection