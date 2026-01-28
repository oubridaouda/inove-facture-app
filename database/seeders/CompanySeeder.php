<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Company::create([
            'name' => 'Inove Tech Service',
            'email' => 'oubridaouda@gmail.com',
            'phone1' => '77-54-95-28',
            'phone2' => '62-77-38-63',
            'address' => 'Ouagadougou, Burkina Faso',
            'rccm' => 'BF-DJB-01-2023-A10-00004',
            'ifu' => '00196154G',
            'manager_name' => 'OUBRI DAOUDA',
        ]);
    }
}
