<?php

namespace Database\Seeders;

use App\Enums\LoanStatus;
use App\Models\Book;
use App\Models\Loan;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class LoanSeeder extends Seeder
{
    /**
     * Seed the loans table with realistic book checkout data
     * Creates ~35 random loans plus some specific ones for testing
     * Run this after BookSeeder so books exist
     */
    public function run(): void
    {
        // Get all books to randomly assign loans
        $books = Book::all();

        // List of realistic Ukrainian reader names for variety
        $readers = [
            'Олена Коваленко',
            'Максим Шевченко',
            'Ірина Бондаренко',
            'Андрій Мельник',
            'Наталія Кравчук',
            'Сергій Олійник',
            'Тетяна Петренко',
            'Олександр Савченко',
            'Марина Лисенко',
            'Вікторія Мороз',
            'Юрій Павленко',
            'Людмила Романенко',
            'Володимир Ткаченко',
            'Ганна Сидоренко',
            'Дмитро Гончар',
            'Аліна Коваль',
            'Роман Бойко',
            'Оксана Савчук',
        ];

        // Possible loan statuses
        $statuses = LoanStatus::cases();

        // ---- PART 1: Create 35 random loans for pagination testing ----
        for ($i = 0; $i < 35; $i++) {
            // Pick a random book
            $book = $books->random();

            // Count how many unreturned loans this book already has
            $unreturnedLoans = Loan::where('book_id', $book->id)
                ->where('status', '!=', LoanStatus::RETURNED)
                ->count();

            // Skip this book if all copies are already checked out
            if ($unreturnedLoans >= $book->copies) {
                continue;
            }

            // Generate random loan date (1-60 days ago)
            $loanDate = Carbon::now()->subDays(rand(1, 60));

            // Generate due date (-10 to +20 days from today)
            $dueDate = Carbon::now()->addDays(rand(-10, 20));

            // Randomly pick a status
            $status = $statuses[array_rand($statuses)];

            // Auto-correct: if status is active but due date has passed, mark as overdue
            if ($status === LoanStatus::ACTIVE && Carbon::now()->gt($dueDate)) {
                $status = LoanStatus::OVERDUE;
            }

            // Create the loan record
            Loan::create([
                'book_id' => $book->id,
                'reader_name' => $readers[array_rand($readers)],
                'loan_date' => $loanDate,
                'due_date' => $dueDate,
                'status' => $status,
            ]);
        }

        // ---- PART 2: Create specific loans for testing filters and edge cases ----

        // Book "Internat" - 2 active loans (to test filtering by book title)
        $book = Book::where('title', 'Інтернат')->first();
        if ($book) {
            Loan::create([
                'book_id' => $book->id,
                'reader_name' => 'Петро Іванов',
                'loan_date' => Carbon::now()->subDays(5),
                'due_date' => Carbon::now()->addDays(9),
                'status' => LoanStatus::ACTIVE,
            ]);
            Loan::create([
                'book_id' => $book->id,
                'reader_name' => 'Марія Шевченко',
                'loan_date' => Carbon::now()->subDays(3),
                'due_date' => Carbon::now()->addDays(11),
                'status' => LoanStatus::ACTIVE,
            ]);
        }

        // Book "1984" - 3 active, 1 overdue, 1 returned (to test status filtering)
        $book = Book::where('title', '1984')->first();
        if ($book) {
            Loan::create([
                'book_id' => $book->id,
                'reader_name' => 'Олег Коваль',
                'loan_date' => Carbon::now()->subDays(10),
                'due_date' => Carbon::now()->addDays(4),
                'status' => LoanStatus::ACTIVE,
            ]);
            Loan::create([
                'book_id' => $book->id,
                'reader_name' => 'Анна Петренко',
                'loan_date' => Carbon::now()->subDays(7),
                'due_date' => Carbon::now()->addDays(7),
                'status' => LoanStatus::ACTIVE,
            ]);
            Loan::create([
                'book_id' => $book->id,
                'reader_name' => 'Сергій Мельник',
                'loan_date' => Carbon::now()->subDays(15),
                'due_date' => Carbon::now()->subDays(1),
                'status' => LoanStatus::OVERDUE, // Overdue: due date is in the past
            ]);
            Loan::create([
                'book_id' => $book->id,
                'reader_name' => 'Ірина Кравчук',
                'loan_date' => Carbon::now()->subDays(20),
                'due_date' => Carbon::now()->subDays(5),
                'status' => LoanStatus::RETURNED,
            ]);
        }

        // Book "One Hundred Years of Solitude" - 1 active, 2 returned (mixed statuses)
        $book = Book::where('title', 'One Hundred Years of Solitude')->first();
        if ($book) {
            Loan::create([
                'book_id' => $book->id,
                'reader_name' => 'Василь Бондаренко',
                'loan_date' => Carbon::now()->subDays(2),
                'due_date' => Carbon::now()->addDays(12),
                'status' => LoanStatus::ACTIVE,
            ]);
            Loan::create([
                'book_id' => $book->id,
                'reader_name' => 'Оксана Савченко',
                'loan_date' => Carbon::now()->subDays(30),
                'due_date' => Carbon::now()->subDays(15),
                'status' => LoanStatus::RETURNED,
            ]);
            Loan::create([
                'book_id' => $book->id,
                'reader_name' => 'Микола Гончар',
                'loan_date' => Carbon::now()->subDays(25),
                'due_date' => Carbon::now()->subDays(10),
                'status' => LoanStatus::RETURNED,
            ]);
        }
    }
}
