<?php

namespace Database\Seeders;

use App\Models\Author;
use Illuminate\Database\Seeder;

class AuthorSeeder extends Seeder
{
    /**
     * Seed the authors table with realistic Ukrainian and world authors
     * Run this seeder first because books depend on authors
     */
    public function run(): void
    {
        // List of authors from the provided book data
        $authors = [
            ['first_name' => 'Сергій', 'last_name' => 'Жадан'],
            ['first_name' => 'Ілларіон', 'last_name' => 'Павлюк'],
            ['first_name' => 'Софія', 'last_name' => 'Андрухович'],
            ['first_name' => 'Андрій', 'last_name' => 'Семянків'],
            ['first_name' => 'Марія', 'last_name' => 'Матіос'],
            ['first_name' => 'Джейн', 'last_name' => 'Остін'],
            ['first_name' => 'Джордж', 'last_name' => 'Орвелл'],
            ['first_name' => 'Габріель', 'last_name' => 'Гарсія Маркес'],
            ['first_name' => 'Гарпер', 'last_name' => 'Лі'],
            ['first_name' => 'Террі', 'last_name' => 'Пратчетт'],
            ['first_name' => 'Артур', 'last_name' => 'Конан Дойл'],
            ['first_name' => 'Ернест', 'last_name' => 'Гемінґвей'],
            ['first_name' => 'Рей', 'last_name' => 'Бредбері'],
            ['first_name' => 'Франц', 'last_name' => 'Кафка'],
            ['first_name' => 'Еріх Марія', 'last_name' => 'Ремарк'],
        ];

        // Loop through each author and create a record
        foreach ($authors as $author) {
            Author::create($author);
        }
    }
}
