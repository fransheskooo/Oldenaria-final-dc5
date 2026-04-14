<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Book::create([
            'title' => 'The Great Gatsby',
            'author' => 'F. Scott Fitzgerald',
            'isbn' => '978-0-7432-7356-5',
            'total_copies' => 5,
            'available_copies' => 5,
        ]);

        \App\Models\Book::create([
            'title' => 'To Kill a Mockingbird',
            'author' => 'Harper Lee',
            'isbn' => '978-0-06-112008-4',
            'total_copies' => 3,
            'available_copies' => 3,
        ]);

        \App\Models\Book::create([
            'title' => '1984',
            'author' => 'George Orwell',
            'isbn' => '978-0-452-28423-4',
            'total_copies' => 4,
            'available_copies' => 4,
        ]);
    }
}
