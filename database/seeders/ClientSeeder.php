<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clients = [
            [
                'name' => 'Entreprise ABC SARL',
                'email' => 'contact@abc-sarl.bf',
                'phone' => '+226 25 30 00 00',
                'address' => 'Zone Industrielle de Kossodo, Ouagadougou',
            ],
            [
                'name' => 'Societe XYZ SA',
                'email' => 'info@xyz-sa.bf',
                'phone' => '+226 25 31 11 11',
                'address' => 'Avenue de la Nation, Ouagadougou',
            ],
            [
                'name' => 'SONABEL',
                'email' => 'direction@sonabel.bf',
                'phone' => '+226 25 30 61 00',
                'address' => '55, Avenue de la Nation, 01 BP 54 Ouagadougou 01',
            ],
            [
                'name' => 'ONEA',
                'email' => 'contact@onea.bf',
                'phone' => '+226 25 43 19 00',
                'address' => '220, rue de la Resistance, Ouagadougou',
            ],
            [
                'name' => 'Clinique Les Genets',
                'email' => 'accueil@clinique-genets.bf',
                'phone' => '+226 25 36 30 30',
                'address' => 'Secteur 4, Ouagadougou',
            ],
        ];

        foreach ($clients as $client) {
            Client::create($client);
        }
    }
}
