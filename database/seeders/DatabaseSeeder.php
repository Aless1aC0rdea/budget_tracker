<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * php artisan db:seed  -> creează contul demo (date de exemplu pentru prezentare și testare).
     */
    public function run(): void
    {
        $this->call(DemoSeeder::class);
    }
}
