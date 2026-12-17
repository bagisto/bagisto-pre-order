<?php

namespace Webkul\PreOrder\Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(AttributeSeeder::class);

        $this->call(ConfigSeeder::class);
    }
}
