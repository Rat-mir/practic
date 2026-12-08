<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    foreach (['Фильм', 'Сериал', 'Мультфильм'] as $name) {
        if (! \App\Models\Category::withTrashed()
            ->where('name', $name)->exists()) {
            \App\Models\Category::factory()->create(['name' => $name]);
        }
    }
}
}
