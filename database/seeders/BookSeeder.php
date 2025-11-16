<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = [
            [
                'title' => 'Laskar Pelangi',
                'author' => 'Andrea Hirata',
                'publisher' => 'Bentang Pustaka',
                'publication_year' => 2005,
                'pages' => 529,
                'category' => 'Fiksi',
                'isbn' => '978-979-3062-79-2',
                'status' => 'Tersedia',
            ],
            [
                'title' => 'Bumi Manusia',
                'author' => 'Pramoedya Ananta Toer',
                'publisher' => 'Hasta Mitra',
                'publication_year' => 1980,
                'pages' => 535,
                'category' => 'Fiksi',
                'isbn' => '978-979-3062-01-3',
                'status' => 'Tersedia',
            ],
            [
                'title' => 'Naruto Volume 1',
                'author' => 'Masashi Kishimoto',
                'publisher' => 'Shueisha',
                'publication_year' => 1999,
                'pages' => 192,
                'category' => 'Komik',
                'isbn' => '978-4-08-872-840-9',
                'status' => 'Dipinjam',
            ],
            [
                'title' => 'Sapiens: A Brief History of Humankind',
                'author' => 'Yuval Noah Harari',
                'publisher' => 'Harvill Secker',
                'publication_year' => 2011,
                'pages' => 443,
                'category' => 'Non-Fiksi',
                'isbn' => '978-0-06-231609-7',
                'status' => 'Tersedia',
            ],
            [
                'title' => 'Steve Jobs',
                'author' => 'Walter Isaacson',
                'publisher' => 'Simon & Schuster',
                'publication_year' => 2011,
                'pages' => 656,
                'category' => 'Biografi',
                'isbn' => '978-1-4516-4853-9',
                'status' => 'Tersedia',
            ],
            [
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'publisher' => 'Prentice Hall',
                'publication_year' => 2008,
                'pages' => 464,
                'category' => 'Teknologi',
                'isbn' => '978-0-13-235088-4',
                'status' => 'Dipinjam',
            ],
            [
                'title' => 'Sejarah Dunia yang Disembunyikan',
                'author' => 'Jonathan Black',
                'publisher' => 'Alvabet',
                'publication_year' => 2007,
                'pages' => 560,
                'category' => 'Sejarah',
                'isbn' => '978-979-780-250-8',
                'status' => 'Tersedia',
            ],
            [
                'title' => 'A Brief History of Time',
                'author' => 'Stephen Hawking',
                'publisher' => 'Bantam Books',
                'publication_year' => 1988,
                'pages' => 256,
                'category' => 'Sains',
                'isbn' => '978-0-553-38016-3',
                'status' => 'Tersedia',
            ],
            [
                'title' => 'Harry Potter and the Philosopher\'s Stone',
                'author' => 'J.K. Rowling',
                'publisher' => 'Bloomsbury',
                'publication_year' => 1997,
                'pages' => 223,
                'category' => 'Fiksi',
                'isbn' => '978-0-7475-3269-9',
                'status' => 'Tersedia',
            ],
            [
                'title' => 'One Piece Volume 1',
                'author' => 'Eiichiro Oda',
                'publisher' => 'Shueisha',
                'publication_year' => 1997,
                'pages' => 208,
                'category' => 'Komik',
                'isbn' => '978-4-08-872-754-9',
                'status' => 'Tersedia',
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}
