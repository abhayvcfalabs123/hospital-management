<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Company;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Company::create([
            'name' => 'Centro Medico Lucano',
            'first_name' => 'Centro',
            'last_name' => 'Lucano',
            'subtitle' => 'medico',
            'company_number' => '123',
            'website' => 'https://cml.paciolo.cloud/',

        ]);
    }
}
