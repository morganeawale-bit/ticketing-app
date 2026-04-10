@extends('layouts.client')

@section('content')
<div class="container">

    {{-- Message de succès après mise à jour --}}
    @if(session('success'))
    <div class="alerte-succes-client">
        <i class="fa-solid fa-check"></i> {{ session('success') }}
    </div>
    @endif

    {{-- En-tête profil : avatar + nom + stats --}}
    <div class="glass-card entete-profil-client">

        {{-- Informations principales --}}
        <div class="infos-principales-client">

            {{-- Avatar avec lien vers paramètres --}}
            <div class="bloc-avatar-client">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->prenom.' '.Auth::user()->nom) }}&background=4b2c20&color=fff&size=120"
                     class="avatar-client" alt="Avatar {{ Auth::user()->prenom }}">
                <a href="{{ route('client.parametres') }}" class="bouton-avatar-client">
                    <i class="fa-solid fa-camera"></i>
                </a>
            </div>

            {{-- Nom, badge et date --}}
            <div>
                <h1 class="titre-page-client">{{ Auth::user()->prenom }} {{ Auth::user()->nom }}</h1>
                <span class="badge-compte-client">Compte Client</span>
                <p class="texte-membre-depuis">Client depuis {{ Auth::user()->created_at->format('Y') }}</p>
            </div>
        </div>

        {{-- Statistiques rapides --}}
        <div class="stats-rapides-client">
            <div class="stat-client">
                <span class="valeur-stat-client">{{ $totalTickets }}</span>
                <span class="label-stat-client">Tickets</span>
            </div>
            <div class="stat-client">
                <span class="valeur-stat-client">{{ $totalProjets }}</span>
                <span class="label-stat-client">Projets</span>
            </div>
            <div class="stat-client">
                <span class="valeur-stat-client">{{ $ticketsAValider }}</span>
                <span class="label-stat-client">À valider</span>
            </div>
        </div>
    </div>

    {{-- Grille : formulaire + historique --}}
    <div class="grille-profil-client">

        {{-- Formulaire de modification --}}
        <div class="glass-card bloc-client">
            <h2 class="titre-bloc-client"><i class="fa-solid fa-user-pen"></i> Mes coordonnées</h2>

            <form action="{{ route('client.profil.update') }}" method="POST">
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

                {{-- Entreprise (non modifiable) --}}
                <div class="champ-client">
                    <label class="label-client">Entreprise</label>
                    <input type="text" value="{{ Auth::user()->client?->nom ?? '—' }}" disabled class="input-desactive">
                </div>

                <button type="submit" class="btn-valider">
                    <i class="fa-solid fa-floppy-disk"></i> Sauvegarder
                </button>
            </form>
        </div>

        {{-- Historique récent --}}
        <div class="glass-card bloc-client">
            <h2 class="titre-bloc-client"><i class="fa-solid fa-clock-rotate-left"></i> Historique récent</h2>

            <div class="liste-activite-client">
                @forelse($dernierTickets as $ticket)
                <div class="element-activite-client">
                    {{-- Icône verte si résolu, orange sinon --}}
                    <div class="icone-activite-client {{ $ticket->statut === 'Résolu' ? 'icone-success' : 'icone-warning' }}">
                        <i class="fa-solid {{ $ticket->statut === 'Résolu' ? 'fa-check' : 'fa-ticket' }}"></i>
                    </div>
                    <div>
                        <strong class="texte-activite-titre">{{ $ticket->titre }}</strong>
                        <p class="texte-activite-meta">{{ $ticket->projet->nom }} • {{ $ticket->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                @empty
                <p class="texte-vide">Aucune activité récente.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection