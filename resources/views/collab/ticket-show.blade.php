@extends('layouts.collab')

@section('content')
<main class="container">

    {{-- Lien retour --}}
    <a href="{{ route('collab.tickets') }}" class="lien-retour">
        <i class="fa-solid fa-arrow-left"></i> Retour aux tickets
    </a>

    {{-- Message de succès --}}
    @if(session('success'))
    <div class="alerte-succes">
        <i class="fa-solid fa-check"></i> {{ session('success') }}
    </div>
    @endif

    {{-- En-tête du ticket avec changement de statut rapide --}}
    <div class="glass-card entete-ticket-collab">
        <div>
            <p class="texte-ref">#{{ $ticket->id }}</p>
            <h1 class="titre-page">{{ $ticket->titre }}</h1>
            <div class="infos-ticket">
                <span class="badge-status {{ $ticket->statut === 'Résolu' ? 'success' : ($ticket->statut === 'À valider' ? 'pending' : 'progress') }}">
                    {{ $ticket->statut }}
                </span>
                <span class="badge-priority {{ $ticket->priorite === 'haute' ? 'high' : ($ticket->priorite === 'moyenne' ? 'medium' : 'low') }}">
                    {{ ucfirst($ticket->priorite) }}
                </span>
                <span class="texte-meta">Créé le {{ $ticket->created_at->format('d/m/Y') }}</span>
            </div>
        </div>

        {{-- Formulaire de changement de statut rapide --}}
        <form action="{{ route('collab.tickets.update', $ticket->id) }}" method="POST" class="form-statut-rapide">
            @csrf
            @method('PUT')
            <label class="label-statut">Changer le statut</label>
            <select name="statut" class="select-role" onchange="this.form.submit()">
                @foreach(['Nouveau','En cours','En attente client','Terminé','À valider'] as $s)
                <option value="{{ $s }}" {{ $ticket->statut === $s ? 'selected' : '' }}>{{ $s }}</option>
                @endforeach
            </select>
        </form>
    </div>

    {{-- Grille principale --}}
    <div class="grille-detail-ticket-collab">

        {{-- Colonne principale --}}
        <div class="colonne-principale">

            {{-- Description du ticket --}}
            <div class="glass-card">
                <h3 class="titre-section"><i class="fa-solid fa-file-lines"></i> Description</h3>
                <p class="texte-description">{{ $ticket->description ?? 'Aucune description.' }}</p>
            </div>

            {{-- Bloc accepter / refuser (affiché seulement si pas encore traité) --}}
            @if(!$ticket->statut_collab || $ticket->statut_collab === 'refuse')
            <div class="glass-card bloc-decision {{ $ticket->statut_collab === 'refuse' ? 'bloc-refuse' : 'bloc-attente' }}">
                <h3 class="titre-section">
                    <i class="fa-solid fa-user-check"></i>
                    {{ $ticket->statut_collab === 'refuse' ? 'Vous avez refusé ce ticket' : 'Votre réponse sur ce ticket' }}
                </h3>

                @if($ticket->statut_collab !== 'accepte')
                <div class="actions-decision">

                    {{-- Formulaire acceptation --}}
                    <form action="{{ route('collab.tickets.accepter', $ticket->id) }}" method="POST" class="form-decision">
                        @csrf
                        <button type="submit" class="btn-main-save btn-accepter">
                            <i class="fa-solid fa-check"></i> Accepter ce ticket
                        </button>
                    </form>

                    {{-- Formulaire refus avec commentaire obligatoire --}}
                    <form action="{{ route('collab.tickets.refuser', $ticket->id) }}" method="POST" class="form-decision">
                        @csrf
                        <div class="infoarentrer">
                            <label>Raison du refus *</label>
                            <textarea name="note_refus" rows="2" placeholder="Ex: indisponible, hors compétence..." required></textarea>
                        </div>
                        <button type="submit" class="btn-refuser">
                            <i class="fa-solid fa-xmark"></i> Refuser ce ticket
                        </button>
                    </form>
                </div>
                @else
                {{-- Ticket déjà accepté --}}
                <div class="alerte-accepte">
                    <i class="fa-solid fa-circle-check"></i> Vous avez accepté ce ticket
                </div>
                @endif
            </div>
            @endif

            {{-- Fil de discussion --}}
            <div class="glass-card">
                <h3 class="titre-section"><i class="fa-solid fa-comments"></i> Fil de discussion</h3>
                <div class="infoarentrer">
                    <textarea rows="3" placeholder="Votre compte-rendu ou message..."></textarea>
                </div>
                <button class="btn-main-save">
                    <i class="fa-solid fa-paper-plane"></i> Envoyer
                </button>
            </div>
        </div>

        {{-- Sidebar droite --}}
        <aside class="sidebar-detail">

            {{-- Bloc temps passé avec saisie --}}
            <div class="glass-card bloc-lateral">
                <h3 class="titre-section-petit"><i class="fa-solid fa-clock"></i> Temps passé</h3>
                <p class="valeur-temps">{{ $ticket->temps_impute }}h</p>

                {{-- Formulaire de mise à jour du temps --}}
                <form action="{{ route('collab.tickets.update', $ticket->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="statut" value="{{ $ticket->statut }}">
                    <div class="infoarentrer">
                        <label>Ajouter du temps (h)</label>
                        <input type="number" name="temps_impute" step="0.5" value="{{ $ticket->temps_impute }}">
                    </div>
                    <button type="submit" class="btn-main-save bouton-plein">
                        <i class="fa-solid fa-floppy-disk"></i> Enregistrer
                    </button>
                </form>
            </div>

            {{-- Infos projet lié --}}
            <div class="glass-card bloc-lateral">
                <h3 class="titre-section-petit"><i class="fa-solid fa-folder-open"></i> Projet lié</h3>
                <p><strong>Projet :</strong> {{ $ticket->projet->nom }}</p>
                <p><strong>Client :</strong> {{ $ticket->projet->client->nom }}</p>
                <p><strong>Forfait restant :</strong>
                    <span class="{{ ($ticket->projet->heures_total - $ticket->projet->heures_consomme) < 2 ? 'texte-alerte' : 'texte-ok' }}">
                        {{ $ticket->projet->heures_total - $ticket->projet->heures_consomme }}h
                    </span>
                </p>

                {{-- Barre de progression du forfait --}}
                @php $pct = $ticket->projet->heures_total > 0 ? round(($ticket->projet->heures_consomme / $ticket->projet->heures_total) * 100) : 0; @endphp
                <div class="progress-bar">
                    <div class="fill" style="width:{{ $pct }}%; {{ $pct > 80 ? 'background:#dc2626;' : '' }}"></div>
                </div>

                <a href="{{ route('collab.projet.detail', $ticket->projet->id) }}" class="btn-main-save bouton-plein" style="text-decoration:none;">
                    <i class="fa-solid fa-eye"></i> Voir le projet
                </a>
            </div>

            {{-- Type de facturation --}}
            <div class="glass-card bloc-lateral">
                <h3 class="titre-section-petit"><i class="fa-solid fa-file-invoice-dollar"></i> Facturation</h3>
                <p><strong>Type :</strong>
                    @if(str_contains($ticket->type_facturation, 'Inclus'))
                        <span class="texte-inclus">Inclus contrat</span>
                    @else
                        <span class="texte-facturable">Facturable</span>
                    @endif
                </p>
            </div>

        </aside>
    </div>
</main>
@endsection