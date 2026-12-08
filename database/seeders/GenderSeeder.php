<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GenderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    foreach (['Мужской', 'Женский', 'Не указан'] as $name) {
        if (! \App\Models\Gender::where('name', $name)->exists()) {
            \App\Models\Gender::factory()->create(['name' => $name]);
        }
    }
}
}
