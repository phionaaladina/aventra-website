<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database. Admin logins are created with `php artisan make:filament-user`,
     * so no default user (with a known password) is seeded.
     */
    public function run(): void
    {
        $this->call(PageSeeder::class);
    }
}
