<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Client;
use App\Models\User;
use App\Models\Projet;
use App\Models\Ticket;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Client
        $client = Client::create(['nom' => 'Boulangerie de la Gare']);

        // Users
        User::create([
            'nom'            => 'boss',
            'prenom'         => 'Lady',
            'email'          => 'bosslady@yahoo.fr',
            'date_naissance' => '2004-11-22',
            'telephone'      => '000000000',
            'password'       => Hash::make('password'),
            'role'           => 'admin',
            'client_id'      => $client->id,
        ]);

        User::create([
            'nom'            => 'travis',
            'prenom'         => 'scott',
            'email'          => 'travisscott@yahoo.fr',
            'date_naissance' => '2003-11-22',
            'telephone'      => '01010101010',
            'password'       => Hash::make('password'),
            'role'           => 'client',
            'client_id'      => null,
        ]);

        User::create([
            'nom'            => 'kendrick',
            'prenom'         => 'lamar',
            'email'          => 'kendricklamar@yahoo.fr',
            'date_naissance' => '2002-11-22',
            'telephone'      => '0202020202',
            'password'       => Hash::make('password'),
            'role'           => 'admin',
            'client_id'      => $client->id,
        ]);

        User::create([
            'nom'            => 'Richard',
            'prenom'         => 'Rey',
            'email'          => 'rexy@yahoo.fr',
            'date_naissance' => '1955-11-01',
            'telephone'      => '0808080808',
            'password'       => Hash::make('password'),
            'role'           => 'collaborateur',
            'client_id'      => null,
        ]);

        // Projets
        $p1 = Projet::create([
            'client_id'         => $client->id,
            'ref'               => 'PRJ-2026-001',
            'nom'               => 'Rénovation Bureau 404',
            'description'       => 'Travaux et optimisation du local.',
            'collaborateur_nom' => 'Lady boss',
            'heures_total'      => 20,
            'heures_consomme'   => 5,
            'taux_horaire'      => 85,
        ]);

        $p2 = Projet::create([
            'client_id'         => $client->id,
            'ref'               => 'PRJ-2026-042',
            'nom'               => 'Maintenance Serveurs',
            'description'       => 'Maintenance et surveillance.',
            'collaborateur_nom' => 'Rey Richard',
            'heures_total'      => 10,
            'heures_consomme'   => 9,
            'taux_horaire'      => 0,
        ]);

        // Tickets
        Ticket::create([
            'projet_id'                => $p1->id,
            'titre'                    => 'Panne Pétrin v2',
            'description'              => 'Le pétrin présente une panne intermittente au démarrage.',
            'statut'                   => 'En attente de validation',
            'priorite'                 => 'moyenne',
            'type_facturation'         => 'Hors Forfait',
            'temps_impute'             => 2.5,
            'validation_client_statut' => 'en_attente',
        ]);

        Ticket::create([
            'projet_id'        => $p1->id,
            'titre'            => 'Maintenance Annuelle Four',
            'description'      => 'Maintenance annuelle préventive du four.',
            'statut'           => 'Résolu',
            'priorite'         => 'moyenne',
            'type_facturation' => 'Inclus dans contrat',
            'temps_impute'     => 1,
        ]);

        Ticket::create([
            'projet_id'                => $p1->id,
            'titre'                    => 'Chaise',
            'description'              => 'Cheque de caution',
            'statut'                   => 'À valider',
            'priorite'                 => 'haute',
            'type_facturation'         => 'Facturable (Dépassement)',
            'temps_estime'             => 5,
            'validation_client_statut' => 'en_attente',
        ]);

        Ticket::create([
            'projet_id'                => $p2->id,
            'titre'                    => 'Panne réseau',
            'description'              => 'Très grave',
            'statut'                   => 'À valider',
            'priorite'                 => 'haute',
            'type_facturation'         => 'Facturable (Urgence)',
            'temps_estime'             => 2,
            'validation_client_statut' => 'en_attente',
        ]);
    }
}