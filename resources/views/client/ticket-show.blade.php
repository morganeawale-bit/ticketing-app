@extends('layouts.client')

@section('content')
<div class="container">

    {{-- Lien retour --}}
    <div class="breadcrumb">
        <a href="{{ route('client.tickets') }}">
            <i class="fa-solid fa-arrow-left"></i> Retour aux tickets
        </a>
    </div>

    {{-- Message de succès --}}
    @if(session('success'))
    <div class="alerte-succes-client">
        <i class="fa-solid fa-check"></i> {{ session('success') }}
    </div>
    @endif

    {{-- En-tête du ticket --}}
    <div class="glass-card project-header">
        <div>
            <h1>#{{ $ticket->id }} — {{ $ticket->titre }}</h1>
            <p class="project-ref">Projet : {{ $ticket->projet->nom }}</p>
        </div>
        <span class="badge-status {{ $ticket->statut === 'Résolu' || $ticket->statut === 'Validé' ? 'status-resolved' : 'status-waiting' }}">
            {{ $ticket->statut }}
        </span>
    </div>

    {{-- Grille : contenu principal + sidebar --}}
    <div class="project-grid">

        {{-- Colonne principale --}}
        <div class="colonne-detail-client">

            {{-- Description de l'intervention --}}
            <div class="glass-card bloc-client">
                <h3 class="titre-bloc-client"><i class="fa-solid fa-file-lines"></i> Description de l'intervention</h3>
                <p class="texte-description">{{ $ticket->description ?? 'Aucune description.' }}</p>
            </div>

            {{-- Informations détaillées --}}
            <div class="glass-card bloc-client">
                <h3 class="titre-bloc-client"><i class="fa-solid fa-circle-info"></i> Informations</h3>
                <div class="grille-infos-ticket">

                    {{-- Date de création --}}
                    <div class="bloc-info-ticket">
                        <span class="label-info">Date de création</span>
                        <p class="valeur-info">{{ $ticket->created_at->format('d/m/Y') }}</p>
                    </div>

                    {{-- Intervenant --}}
                    <div class="bloc-info-ticket">
                        <span class="label-info">Intervenant</span>
                        <p class="valeur-info">{{ $ticket->projet->collaborateur_nom ?? 'Équipe Technique' }}</p>
                    </div>

                    {{-- Priorité --}}
                    <div class="bloc-info-ticket">
                        <span class="label-info">Priorité</span>
                        <p class="valeur-info valeur-priorite-{{ $ticket->priorite }}">
                            {{ ucfirst($ticket->priorite) }}
                        </p>
                    </div>

                    {{-- Projet lié --}}
                    <div class="bloc-info-ticket">
                        <span class="label-info">Projet lié</span>
                        <p style="margin-top: 5px;">
                            <a href="{{ route('client.projets.show', $ticket->projet->id) }}" class="lien-ticket-detail">
                                {{ $ticket->projet->nom }}
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Sidebar droite --}}
        <div class="glass-card sidebar-ticket-client">

            {{-- Temps imputé --}}
            <div class="bloc-sidebar-client">
                <span class="label-info">Temps imputé</span>
                <div class="valeur-temps">{{ $ticket->temps_impute }}h</div>
            </div>

            {{-- Facturation --}}
            <div class="bloc-sidebar-client">
                <span class="label-info">Facturation</span>
                @if(str_contains($ticket->type_facturation, 'Inclus'))
                    <p class="type-billing included">Inclus dans contrat</p>
                @else
                    <p class="type-billing">Hors Forfait</p>
                    {{-- Calcul du montant si taux horaire défini --}}
                    @if($ticket->projet->taux_horaire > 0)
                    <p class="texte-taux">{{ number_format($ticket->projet->taux_horaire, 2) }} € / h</p>
                    <p class="valeur-montant">{{ number_format($ticket->temps_impute * $ticket->projet->taux_horaire, 2) }} €</p>
                    @endif
                @endif
            </div>

            {{-- Validation client --}}
            <div class="bloc-sidebar-client">
                <span class="label-info">Validation client</span>
                <p class="valeur-validation-{{ $ticket->validation_client_statut ?? 'neutre' }}">
                    {{ $ticket->validation_client_statut ? ucfirst($ticket->validation_client_statut) : 'Non requis' }}
                </p>
            </div>

            {{-- Boutons de validation (si en attente) --}}
            @if($ticket->validation_client_statut === 'en_attente')
            <p class="texte-validation-requis">
                Cette intervention nécessite votre approbation avant facturation.
            </p>

            {{-- Formulaire : accepter --}}
            <form action="{{ route('client.tickets.valider', $ticket->id) }}" method="POST">
                @csrf
                <button type="submit" class="btn-valider">
                    <i class="fa-solid fa-check"></i> Accepter l'intervention
                </button>
            </form>

            {{-- Formulaire : refuser avec commentaire obligatoire --}}
            <form action="{{ route('client.tickets.refuser', $ticket->id) }}" method="POST" class="form-refus">
                @csrf
                <label class="label-commentaire-refus">Commentaire obligatoire en cas de refus</label>
                <textarea name="commentaire_refus" class="textarea-refus"
                    placeholder="Expliquez pourquoi vous refusez ce ticket..." required></textarea>
                <button type="submit" class="btn-refuser">
                    <i class="fa-solid fa-xmark"></i> Contester
                </button>
            </form>

            {{-- Déjà validé --}}
            @elseif($ticket->validation_client_statut === 'valide')
            <div class="alerte-validee">
                <i class="fa-solid fa-circle-check"></i>
                <strong>Vous avez validé ce ticket</strong>
                @if($ticket->validation_client_date)
                <p class="texte-date-validation">Le {{ $ticket->validation_client_date->format('d/m/Y') }}</p>
                @endif
            </div>

            {{-- Déjà refusé --}}
            @elseif($ticket->validation_client_statut === 'refuse')
            <div class="alerte-refusee">
                <i class="fa-solid fa-circle-xmark"></i>
                <strong>Vous avez contesté ce ticket</strong>
                @if($ticket->validation_client_commentaire)
                <p class="texte-commentaire-refus">{{ $ticket->validation_client_commentaire }}</p>
                @endif
            </div>
            @endif

        </div>
    </div>
</div>
@endsection