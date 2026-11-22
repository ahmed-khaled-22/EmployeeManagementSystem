<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Department;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $names = ['HR', 'Administration', 'Marketing', 'Sales', 'Customer Service',
            'Business Development', 'PR', 'IT', 'Digital Marketing', 'Software'];

        foreach (Company::all() as $company) {
            foreach ($names as $name) {
                Department::factory()->create([
                    'company_id' => $company->id,
                    'name' => $name,
                ]);
            }
        }
    
    }
}
