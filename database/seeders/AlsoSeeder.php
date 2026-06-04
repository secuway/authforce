<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AlsoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $currentCompanies = Company::all();

        foreach ($currentCompanies as $company) {
            $company->delete();
        }

        $csvFile = fopen(database_path('data/import_bestandv3.csv'), 'r');
        $firstRow = false;

        $existingCompanies = [];

        while (($data = fgetcsv($csvFile, 1000, ';')) !== false) {

            if(!$firstRow) {
                $firstRow = true;
                continue;
            }

            if ($data[0] !== '' && !in_array($data[0], $existingCompanies)) {

                $existingCompanies[] = $data[0];

                $companyDetails = [
                    'name' => $data[0],
                    'uuid' => Str::uuid(),
                    'also_id' => $data[1],
                    'bitdefender_id' => $data[2],
                    'datto_id' => $data[3],
                ];

                Company::create($companyDetails);

            }

        }


    }
}
