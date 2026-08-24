<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call(AuthorSeeder::class);

        $this->call(BookSeeder::class);

        $this->call(LoanSeeder::class);
    }
}
