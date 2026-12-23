<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Seed the initial departments.
     */
    public function run(): void
    {
        $departments = [
            ['name' => 'Engineering', 'description' => 'Software development, QA, and infrastructure.'],
            ['name' => 'Human Resources', 'description' => 'Recruitment, onboarding, and employee relations.'],
            ['name' => 'Finance', 'description' => 'Accounting, payroll, and financial planning.'],
            ['name' => 'Marketing', 'description' => 'Brand strategy, digital campaigns, and communications.'],
            ['name' => 'Sales', 'description' => 'Client acquisition and account management.'],
            ['name' => 'Operations', 'description' => 'Facilities, logistics, and daily business operations.'],
        ];

        foreach ($departments as $department) {
            Department::updateOrCreate(
                ['name' => $department['name']],
                ['description' => $department['description']]
            );
        }
    }
}
