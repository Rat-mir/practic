<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    $email = config('kinotower.admin_email');

    if (\App\Models\Admin::where('email', $email)->exists()) {
        return;
    }

    $password = config('kinotower.admin_password');

    if (! is_string($password) || strlen($password) < 12) {
        throw new \RuntimeException(
            'Укажите KINOTOWER_ADMIN_PASSWORD длиной от 12 символов.'
        );
    }

    \App\Models\Admin::factory()->create([
        'name' => 'Администратор',
        'email' => $email,
        'password' => $password,
    ]);
}
}
