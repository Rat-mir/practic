<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    foreach (['Казахстан', 'Россия', 'США', 'Франция'] as $name) {
        if (! \App\Models\Country::withTrashed()
            ->where('name', $name)->exists()) {
            \App\Models\Country::factory()->create(['name' => $name]);
        }
    }
}
}
