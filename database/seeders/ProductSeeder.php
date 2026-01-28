<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Ordinateur HP ProBook 450 G8',
                'description' => 'Ordinateur portable HP ProBook 450 G8, Intel Core i5, 8Go RAM, 256Go SSD',
                'unit_price' => 450000,
            ],
            [
                'name' => 'Ecran Dell 24 pouces',
                'description' => 'Moniteur Dell P2422H 24 pouces Full HD IPS',
                'unit_price' => 150000,
            ],
            [
                'name' => 'Imprimante HP LaserJet Pro',
                'description' => 'Imprimante HP LaserJet Pro M404dn, impression recto-verso automatique',
                'unit_price' => 250000,
            ],
            [
                'name' => 'Licence Microsoft Office 365',
                'description' => 'Licence annuelle Microsoft 365 Business Basic',
                'unit_price' => 75000,
            ],
            [
                'name' => 'Installation reseau',
                'description' => 'Installation et configuration reseau local (main d\'oeuvre)',
                'unit_price' => 100000,
            ],
            [
                'name' => 'Maintenance informatique',
                'description' => 'Contrat de maintenance mensuel',
                'unit_price' => 50000,
            ],
            [
                'name' => 'Cable reseau Cat6 (100m)',
                'description' => 'Bobine de cable reseau RJ45 Cat6 UTP 100 metres',
                'unit_price' => 35000,
            ],
            [
                'name' => 'Switch Cisco 24 ports',
                'description' => 'Switch Cisco Catalyst 2960-24TC-L 24 ports',
                'unit_price' => 320000,
            ],
            [
                'name' => 'Onduleur APC 1500VA',
                'description' => 'Onduleur APC Smart-UPS 1500VA LCD',
                'unit_price' => 280000,
            ],
            [
                'name' => 'Formation informatique',
                'description' => 'Formation bureautique (par jour et par personne)',
                'unit_price' => 25000,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
