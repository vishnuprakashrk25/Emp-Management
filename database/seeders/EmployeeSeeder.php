<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    /**
     * Seed sample employee records across departments.
     */
    public function run(): void
    {
        $departments = Department::pluck('id', 'name');

        $employees = [
            [
                'department' => 'Engineering',
                'name' => 'Aarav Sharma',
                'email' => 'aarav.sharma@alisonsgroup.com',
                'phone_number' => '+91 98765 43210',
                'date_of_birth' => '1994-05-14',
                'gender' => 'Male',
                'address' => '12 MG Road, Bengaluru, Karnataka 560001',
            ],
            [
                'department' => 'Human Resources',
                'name' => 'Priya Nair',
                'email' => 'priya.nair@alisonsgroup.com',
                'phone_number' => '+91 98765 43211',
                'date_of_birth' => '1991-09-22',
                'gender' => 'Female',
                'address' => '45 Marine Drive, Kochi, Kerala 682031',
            ],
            [
                'department' => 'Finance',
                'name' => 'Rohan Mehta',
                'email' => 'rohan.mehta@alisonsgroup.com',
                'phone_number' => '+91 98765 43212',
                'date_of_birth' => '1988-11-03',
                'gender' => 'Male',
                'address' => '78 Linking Road, Mumbai, Maharashtra 400050',
            ],
            [
                'department' => 'Marketing',
                'name' => 'Ananya Verma',
                'email' => 'ananya.verma@alisonsgroup.com',
                'phone_number' => '+91 98765 43213',
                'date_of_birth' => '1996-02-19',
                'gender' => 'Female',
                'address' => '23 Connaught Place, New Delhi 110001',
            ],
            [
                'department' => 'Sales',
                'name' => 'Vikram Patel',
                'email' => 'vikram.patel@alisonsgroup.com',
                'phone_number' => '+91 98765 43214',
                'date_of_birth' => '1990-07-08',
                'gender' => 'Male',
                'address' => '9 SG Highway, Ahmedabad, Gujarat 380054',
            ],
            [
                'department' => 'Operations',
                'name' => 'Sneha Kulkarni',
                'email' => 'sneha.kulkarni@alisonsgroup.com',
                'phone_number' => '+91 98765 43215',
                'date_of_birth' => '1993-12-30',
                'gender' => 'Female',
                'address' => '56 FC Road, Pune, Maharashtra 411004',
            ],
            [
                'department' => 'Engineering',
                'name' => 'Karthik Reddy',
                'email' => 'karthik.reddy@alisonsgroup.com',
                'phone_number' => '+91 98765 43216',
                'date_of_birth' => '1995-03-27',
                'gender' => 'Male',
                'address' => '101 Jubilee Hills, Hyderabad, Telangana 500033',
            ],
            [
                'department' => 'Engineering',
                'name' => 'Meera Iyer',
                'email' => 'meera.iyer@alisonsgroup.com',
                'phone_number' => '+91 98765 43217',
                'date_of_birth' => '1997-08-11',
                'gender' => 'Female',
                'address' => '34 Anna Salai, Chennai, Tamil Nadu 600002',
            ],
            [
                'department' => 'Finance',
                'name' => 'Siddharth Joshi',
                'email' => 'siddharth.joshi@alisonsgroup.com',
                'phone_number' => '+91 98765 43218',
                'date_of_birth' => '1987-01-25',
                'gender' => 'Male',
                'address' => '88 MI Road, Jaipur, Rajasthan 302001',
            ],
            [
                'department' => 'Marketing',
                'name' => 'Divya Menon',
                'email' => 'divya.menon@alisonsgroup.com',
                'phone_number' => '+91 98765 43219',
                'date_of_birth' => '1995-10-04',
                'gender' => 'Female',
                'address' => '19 Park Street, Kolkata, West Bengal 700016',
            ],
            [
                'department' => 'Sales',
                'name' => 'Arjun Singh',
                'email' => 'arjun.singh@alisonsgroup.com',
                'phone_number' => '+91 98765 43220',
                'date_of_birth' => '1992-06-16',
                'gender' => 'Male',
                'address' => '71 Sector 17, Chandigarh 160017',
            ],
            [
                'department' => 'Human Resources',
                'name' => 'Neha Gupta',
                'email' => 'neha.gupta@alisonsgroup.com',
                'phone_number' => '+91 98765 43221',
                'date_of_birth' => '1994-04-09',
                'gender' => 'Female',
                'address' => '5 Hazratganj, Lucknow, Uttar Pradesh 226001',
            ],
        ];

        foreach ($employees as $data) {
            $departmentId = $departments[$data['department']] ?? $departments->first();

            Employee::updateOrCreate(
                ['email' => $data['email']],
                [
                    'department_id' => $departmentId,
                    'name' => $data['name'],
                    'phone_number' => $data['phone_number'],
                    'date_of_birth' => $data['date_of_birth'],
                    'gender' => $data['gender'],
                    'address' => $data['address'],
                ]
            );
        }
    }
}
