<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('employees')->insert([
            [
                'firstname' => 'Nadia',
                'lastname' => 'Putri',
                'email' => 'nadia.putri@example.com',
                'age' => 21,
                'position_id' => 1
            ],
            [
                'firstname' => 'Rizky',
                'lastname' => 'Pratama',
                'email' => 'rizky.pratama@example.com',
                'age' => 24,
                'position_id' => 2
            ],
            [
                'firstname' => 'Alya',
                'lastname' => 'Safitri',
                'email' => 'alya.safitri@example.com',
                'age' => 22,
                'position_id' => 3
            ],
        ]);
    }
}
