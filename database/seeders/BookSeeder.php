<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Seed the books table with the provided book list
     * Each book is linked to its author using the author's last name
     * Run this after AuthorSeeder so authors exist in the database
     */
    public function run(): void
    {
        // Get all authors indexed by their last name for easy lookup
        $authors = Author::all()->keyBy('last_name');

        // Book data: ISBN, Title, Publication Year, Author (by last name), Copies
        $books = [
            [
                'isbn' => '9789669767905',
                'title' => 'Інтернат',
                'publication_year' => 2017,
                'author_last_name' => 'Жадан',
                'copies' => 5,
            ],
            [
                'isbn' => '9789662355499',
                'title' => 'Ворошиловград',
                'publication_year' => 2010,
                'author_last_name' => 'Жадан',
                'copies' => 4,
            ],
            [
                'isbn' => '9786176798323',
                'title' => 'Я бачу, вас цікавить пітьма',
                'publication_year' => 2020,
                'author_last_name' => 'Павлюк',
                'copies' => 3,
            ],
            [
                'isbn' => '9786176796329',
                'title' => 'Білий попіл',
                'publication_year' => 2018,
                'author_last_name' => 'Павлюк',
                'copies' => 3,
            ],
            [
                'isbn' => '9786176790823',
                'title' => 'Фелікс Австрія',
                'publication_year' => 2014,
                'author_last_name' => 'Андрухович',
                'copies' => 4,
            ],
            [
                'isbn' => '9786177960675',
                'title' => 'Танці на кістках',
                'publication_year' => 2022,
                'author_last_name' => 'Семянків',
                'copies' => 3,
            ],
            [
                'isbn' => '9789661476492',
                'title' => 'Солодка Даруся',
                'publication_year' => 2004,
                'author_last_name' => 'Матіос',
                'copies' => 2,
            ],
            [
                'isbn' => '9780141439518',
                'title' => 'Pride and Prejudice',
                'publication_year' => 1813,
                'author_last_name' => 'Остін',
                'copies' => 6,
            ],
            [
                'isbn' => '9780451524935',
                'title' => '1984',
                'publication_year' => 1949,
                'author_last_name' => 'Орвелл',
                'copies' => 8,
            ],
            [
                'isbn' => '9780452284241',
                'title' => 'Animal Farm',
                'publication_year' => 1945,
                'author_last_name' => 'Орвелл',
                'copies' => 5,
            ],
            [
                'isbn' => '9780307474278',
                'title' => 'One Hundred Years of Solitude',
                'publication_year' => 1967,
                'author_last_name' => 'Гарсія Маркес',
                'copies' => 4,
            ],
            [
                'isbn' => '9780061120084',
                'title' => 'To Kill a Mockingbird',
                'publication_year' => 1960,
                'author_last_name' => 'Лі',
                'copies' => 5,
            ],
            [
                'isbn' => '9780552124102',
                'title' => 'The Colour of Magic',
                'publication_year' => 1983,
                'author_last_name' => 'Пратчетт',
                'copies' => 3,
            ],
            [
                'isbn' => '9780140439076',
                'title' => 'The Hound of the Baskervilles',
                'publication_year' => 1902,
                'author_last_name' => 'Конан Дойл',
                'copies' => 4,
            ],
            [
                'isbn' => '9780684801223',
                'title' => 'The Old Man and the Sea',
                'publication_year' => 1952,
                'author_last_name' => 'Гемінґвей',
                'copies' => 5,
            ],
            [
                'isbn' => '9781451673319',
                'title' => 'Fahrenheit 451',
                'publication_year' => 1953,
                'author_last_name' => 'Бредбері',
                'copies' => 6,
            ],
            [
                'isbn' => '9780805210408',
                'title' => 'The Trial',
                'publication_year' => 1925,
                'author_last_name' => 'Кафка',
                'copies' => 3,
            ],
            [
                'isbn' => '9780449213940',
                'title' => 'All Quiet on the Western Front',
                'publication_year' => 1929,
                'author_last_name' => 'Ремарк',
                'copies' => 4,
            ],
            [
                'isbn' => '9780449213988',
                'title' => 'Three Comrades',
                'publication_year' => 1936,
                'author_last_name' => 'Ремарк',
                'copies' => 5,
            ],
        ];

        // Loop through each book and create a record with author relation
        foreach ($books as $bookData) {
            // Find the author by their last name
            $author = $authors->get($bookData['author_last_name']);

            // Only create the book if the author exists
            if ($author) {
                Book::create([
                    'isbn' => $bookData['isbn'],
                    'title' => $bookData['title'],
                    'publication_year' => $bookData['publication_year'],
                    'author_id' => $author->id,
                    'copies' => $bookData['copies'],
                ]);
            }
        }
    }
}
