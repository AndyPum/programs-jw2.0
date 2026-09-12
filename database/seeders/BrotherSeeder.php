<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Brother;

class BrotherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Brother::factory()->count(50)->create();

        Brother::create([
            'user_id' => 1,
            'congregation_id' => 1,
            'baptized' => true,
            'privilege' => 1
        ]);
    }
}
