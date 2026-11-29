<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /**
     * Create every editable page. Each starts with the content in its blueprint until an admin changes it.
     */
    public function run(): void
    {
        Page::createMissing();
    }
}
