<?php

namespace Database\Seeders;
use App\Models\Company;
use App\Models\Employee;
use App\Models\Project;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        Company::factory()
            ->count(10)
            ->create()
            ->each(function ($company) {

                Employee::factory()
                    ->count(5)
                    ->create([
                        'company_id' => $company->id
                    ]);

                Project::factory()
                    ->count(3)
                    ->create([
                        'company_id' => $company->id
                    ]);

            });
    }
}
