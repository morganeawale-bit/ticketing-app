@extends('layouts.admin')

@section('content')
<main class="conteneur-page">

    {{-- Message de succès après mise à jour --}}
    @if(session('success'))
    <div class="alerte-succes">
        <i class="fa-solid fa-check"></i> {{ session('success') }}
    </div>
    @endif

    {{-- En-tête profil : avatar + nom + stats --}}
    <div class="carte-verre entete-profil">

        {{-- Informations principales --}}
        <div class="infos-principales-profil">

            {{-- Avatar généré automatiquement depuis le nom --}}
            <div class="bloc-avatar">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->prenom.' '.Auth::user()->nom) }}&background=b35a00&color=fff&size=150"
                     alt="Avatar {{ Auth::user()->prenom }}">
                <button class="bouton-avatar">
                    <i class="fa-solid fa-camera"></i>
                </button>
            </div>

            {{-- Nom, rôle et date d'inscription --}}
            <div class="texte-profil">
                <div class="profile-name-row">
                    <h1>{{ Auth::user()->prenom }} {{ Auth::user()->nom }}</h1>
                    <a href="{{ route('admin.parametres') }}" class="bouton-parametres-petit" title="Paramètres du compte">
                        <i class="fa-solid fa-gear"></i>
                    </a>
                </div>
                <span class="badge-role admin">Administrateur</span>
                <p class="membre-depuis">Membre depuis {{ Auth::user()->created_at->format('F Y') }}</p>
            </div>
        </div>

        {{-- Statistiques rapides --}}
        <div class="stats-rapides-profil">
            <div class="bloc-stat">
                <span class="valeur-stat">{{ $totalTickets }}</span>
                <span class="texte-stat">Tickets créés</span>
            </div>
            <div class="bloc-stat">
                <span class="valeur-stat">{{ $totalProjets }}</span>
                <span class="texte-stat">Projets actifs</span>
            </div>
            <div class="bloc-stat">
                <span class="valeur-stat">{{ $totalUsers }}</span>
                <span class="texte-stat">Utilisateurs</span>
            </div>
        </div>
    </div>

    {{-- Grille : formulaire + activité --}}
    <div class="grille-profil">

        {{-- Formulaire de modification des informations --}}
        <section class="carte-verre">
            <h2><i class="fa-solid fa-user-pen"></i> Mes informations</h2>

            <form action="{{ route('admin.profil.update') }}" method="POST" class="formulaire-profil">
                @csrf
                @method('PUT')

                {{-- Erreurs de validation --}}
                @if($errors->any())
                <div class="alerte-erreur">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
                @endif

                {{-- Prénom et Nom --}}
                <div class="ligne-formulaire">
                    <div class="champ-formulaire">
                        <label>Prénom</label>
                        <input type="text" name="prenom" value="{{ Auth::user()->prenom }}" required>
                    </div>
                    <div class="champ-formulaire">
                        <label>Nom</label>
                        <input type="text" name="nom" value="{{ Auth::user()->nom }}" required>
                    </div>
                </div>

                {{-- Email --}}
                <div class="champ-formulaire">
                    <label>Adresse email</label>
                    <input type="email" name="email" value="{{ Auth::user()->email }}" required>
                </div>

                {{-- Téléphone --}}
                <div class="champ-formulaire">
                    <label>Téléphone</label>
                    <input type="text" name="telephone" value="{{ Auth::user()->telephone ?? '' }}" placeholder="06 00 00 00 00">
                </div>

                <hr>

                {{-- Changement de mot de passe (optionnel) --}}
                <div class="champ-formulaire">
                    <label>Nouveau mot de passe <small class="texte-optionnel">(laisser vide pour ne pas changer)</small></label>
                    <input type="password" name="password" placeholder="••••••••">
                </div>

                <div class="champ-formulaire">
                    <label>Confirmer le mot de passe</label>
                    <input type="password" name="password_confirmation" placeholder="••••••••">
                </div>

                <button type="submit" class="bouton-style">
                    <i class="fa-solid fa-floppy-disk"></i> Sauvegarder les modifications
                </button>
            </form>
        </section>

        {{-- Activité récente --}}
        <section class="carte-verre bloc-activite">
            <h2><i class="fa-solid fa-clock-rotate-left"></i> Activité récente</h2>

            <div class="liste-activite">
                @forelse($dernierTickets as $ticket)
                <div class="element-activite">
                    <div class="icone-activite">
                        <i class="fa-solid fa-ticket"></i>
                    </div>
                    <div class="infos-activite">
                        <strong>{{ $ticket->titre }}</strong>
                        <p>{{ $ticket->projet->nom }} • {{ $ticket->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                @empty
                <p class="texte-vide">Aucune activité récente.</p>
                @endforelse
            </div>
        </section>
    </div>
</main>
@endsection