@extends('layouts.admin')

@section('content')
{{-- Page de détail d'un ticket avec actions admin et réassignation collaborateur --}}
<main class="conteneur-page grille-detail-ticket">

    {{-- Colonne principale --}}
    <div class="section-chat">

        {{-- En-tête du ticket --}}
        <div class="entete-ticket">
            <a href="{{ route('admin.tickets') }}" class="lien-retour">
                <i class="fa-solid fa-arrow-left"></i> Retour aux tickets
            </a>
            <h1>{{ $ticket->titre }}</h1>
            <div class="infos-ticket">
                {{-- Badge statut --}}
                <span class="badge-statut {{ $ticket->statut === 'Résolu' ? 'valide' : ($ticket->statut === 'À valider' ? 'neutre' : 'en-cours') }}">
                    {{ $ticket->statut }}
                </span>
                {{-- Badge priorité --}}
                <span class="badge-statut {{ $ticket->priorite === 'haute' ? 'urgent' : 'en-cours' }}">
                    Priorité {{ $ticket->priorite }}
                </span>
                <span class="texte-meta">Ticket #{{ $ticket->id }} • Créé le {{ $ticket->created_at->format('d/m/Y') }}</span>
            </div>
        </div>

        {{-- Message de succès --}}
        @if(session('success'))
        <div class="alerte-succes">
            <i class="fa-solid fa-check"></i> {{ session('success') }}
        </div>
        @endif

        {{-- Alerte si le ticket a été refusé par le collaborateur --}}
        @if($ticket->statut_collab === 'refuse')
        <div class="alerte-refus">
            <h3><i class="fa-solid fa-triangle-exclamation"></i> Ticket refusé par le collaborateur</h3>
            <p>
                <strong>{{ $ticket->collaborateur?->prenom }} {{ $ticket->collaborateur?->nom }}</strong> a refusé ce ticket.
            </p>
            <p class="texte-raison">Raison : {{ $ticket->note_refus_collab }}</p>
            <p class="texte-instruction">Veuillez réassigner ce ticket à un autre collaborateur.</p>
        </div>
        @endif

        {{-- Description du ticket --}}
        <div class="carte-verre">
            <h3><i class="fa-solid fa-file-lines"></i> Description</h3>
            <p class="texte-description">{{ $ticket->description ?? 'Aucune description.' }}</p>
        </div>

        {{-- Zone de réponse / compte-rendu --}}
        <div class="zone-reponse">
            <textarea placeholder="Votre message ou compte-rendu..."></textarea>
            <div class="actions-reponse">
                <button class="bouton-style bouton-petit">
                    <i class="fa-solid fa-paper-plane"></i> Répondre
                </button>
            </div>
        </div>
    </div>

    {{-- Sidebar droite --}}
    <aside class="barre-laterale-ticket">

        {{-- Actions admin : statut, temps, facturation --}}
        <div class="bloc-lateral">
            <h3><i class="fa-solid fa-sliders"></i> Actions administrateur</h3>
            <form action="{{ route('admin.tickets.update', $ticket->id) }}" method="POST">
                @csrf
                @method('PUT')
                {{-- Champs cachés requis par la validation --}}
                <input type="hidden" name="titre" value="{{ $ticket->titre }}">
                <input type="hidden" name="description" value="{{ $ticket->description }}">

                {{-- Changement de statut --}}
                <label>Statut</label>
                <select name="statut" class="select-role">
                    @foreach(['Nouveau','En cours','En attente client','Terminé','À valider','Validé','Refusé'] as $s)
                    <option value="{{ $s }}" {{ $ticket->statut === $s ? 'selected' : '' }}>{{ $s }}</option>
                    @endforeach
                </select>

                {{-- Temps passé --}}
                <label class="label-espace">Temps passé (h)</label>
                <input type="number" name="temps_impute" value="{{ $ticket->temps_impute }}" step="0.5" class="input-formulaire">

                {{-- Type de facturation --}}
                <label class="label-espace">Type de facturation</label>
                <select name="type_facturation" class="select-role">
                    <option value="Inclus dans contrat" {{ str_contains($ticket->type_facturation, 'Inclus') ? 'selected' : '' }}>
                        Inclus dans le contrat
                    </option>
                    <option value="Hors Forfait" {{ !str_contains($ticket->type_facturation, 'Inclus') ? 'selected' : '' }}>
                        Facturable en supplément
                    </option>
                </select>

                <button type="submit" class="bouton-style bouton-plein">
                    <i class="fa-solid fa-floppy-disk"></i> Enregistrer
                </button>
            </form>
        </div>

        {{-- Réassignation du collaborateur --}}
        <div class="bloc-lateral">
            <h3><i class="fa-solid fa-user-gear"></i> Collaborateur assigné</h3>

            {{-- Affichage du collaborateur actuel --}}
            @if($ticket->collaborateur)
            <div class="carte-collab">
                <img src="https://ui-avatars.com/api/?name={{ urlencode($ticket->collaborateur->prenom.' '.$ticket->collaborateur->nom) }}&background=4b2c20&color=fff"
                     class="avatar-petit" alt="Avatar">
                <div>
                    <p class="nom-collab">{{ $ticket->collaborateur->prenom }} {{ $ticket->collaborateur->nom }}</p>
                    {{-- Statut d'acceptation du collaborateur --}}
                    <p class="statut-collab-{{ $ticket->statut_collab ?? 'attente' }}">
                        {{ $ticket->statut_collab === 'refuse' ? '❌ A refusé' : ($ticket->statut_collab === 'accepte' ? '✅ A accepté' : 'En attente de réponse') }}
                    </p>
                </div>
            </div>
            @else
            <p class="texte-vide">Aucun collaborateur assigné.</p>
            @endif

            {{-- Formulaire de réassignation --}}
            <form action="{{ route('admin.tickets.reassign', $ticket->id) }}" method="POST">
                @csrf
                @method('PUT')
                <label>{{ $ticket->collaborateur ? 'Réassigner à :' : 'Assigner à :' }}</label>
                <select name="collaborateur_id" class="select-role">
                    <option value="">-- Choisir --</option>
                    @foreach($collabs as $collab)
                    <option value="{{ $collab->id }}" {{ $ticket->collaborateur_id == $collab->id ? 'selected' : '' }}>
                        {{ $collab->prenom }} {{ $collab->nom }}
                    </option>
                    @endforeach
                </select>
                <button type="submit" class="bouton-style bouton-contour bouton-plein">
                    <i class="fa-solid fa-user-check"></i>
                    {{ $ticket->collaborateur ? 'Réassigner' : 'Assigner' }}
                </button>
            </form>
        </div>

        {{-- Infos du projet lié --}}
        <div class="bloc-lateral">
            <h3><i class="fa-solid fa-folder-open"></i> Projet lié</h3>
            <p><strong>Projet :</strong> {{ $ticket->projet->nom }}</p>
            <p><strong>Client :</strong> {{ $ticket->projet->client->nom }}</p>
            <p><strong>Heures restantes :</strong>
                <span class="{{ ($ticket->projet->heures_total - $ticket->projet->heures_consomme) < 2 ? 'texte-alerte' : 'texte-ok' }}">
                    {{ $ticket->projet->heures_total - $ticket->projet->heures_consomme }}h
                </span>
            </p>
            <hr>
            <a href="{{ route('admin.projets.show', $ticket->projet->id) }}" class="bouton-action-tableau bouton-plein">
                <i class="fa-solid fa-folder-open"></i> Voir le projet
            </a>
        </div>

        {{-- Temps passé sur le ticket --}}
        <div class="bloc-lateral">
            <h3><i class="fa-solid fa-clock"></i> Temps</h3>
            <p class="valeur-temps">{{ $ticket->temps_impute }}h</p>
            @if($ticket->temps_estime)
            <p class="texte-estime">Estimé : {{ $ticket->temps_estime }}h</p>
            @endif
        </div>

        {{-- Zone de danger : suppression du ticket --}}
        <div class="bloc-lateral">
            <form action="{{ route('admin.tickets.destroy', $ticket->id) }}" method="POST"
                  onsubmit="return confirm('Supprimer définitivement ce ticket ?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="bouton-style bouton-danger bouton-plein">
                    <i class="fa-solid fa-trash"></i> Supprimer
                </button>
            </form>
        </div>

    </aside>
</main>
@endsection