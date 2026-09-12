<?php

namespace Database\Seeders;

use App\Models\Congregation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CongregationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Congregation::create([
            'name' => 'La Libertad Monjas',
            'access_code' => '123456',
            'city' => 'Cityville',
        ]);
    }
}
