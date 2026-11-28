<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Author;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        // Create authors
        $authors = [
            'F. Scott Fitzgerald' => Author::create(['name' => 'F. Scott Fitzgerald']),
            'Harper Lee' => Author::create(['name' => 'Harper Lee']),
            'J.R.R. Tolkien' => Author::create(['name' => 'J.R.R. Tolkien']),
            'Jane Austen' => Author::create(['name' => 'Jane Austen']),
            'George Orwell' => Author::create(['name' => 'George Orwell']),
        ];

        // Create 20 books
        $books = [
            ['title' => 'The Great Gatsby', 'pages' => 180, 'is_available' => true, 'author' => 'F. Scott Fitzgerald'],
            ['title' => 'Tender Is the Night', 'pages' => 315, 'is_available' => true, 'author' => 'F. Scott Fitzgerald'],
            ['title' => 'This Side of Paradise', 'pages' => 305, 'is_available' => false, 'author' => 'F. Scott Fitzgerald'],
            ['title' => 'The Beautiful and Damned', 'pages' => 350, 'is_available' => true, 'author' => 'F. Scott Fitzgerald'],

            ['title' => 'To Kill a Mockingbird', 'pages' => 281, 'is_available' => true, 'author' => 'Harper Lee'],
            ['title' => 'Go Set a Watchman', 'pages' => 278, 'is_available' => false, 'author' => 'Harper Lee'],
            ['title' => 'The Mockingbird Story', 'pages' => 220, 'is_available' => true, 'author' => 'Harper Lee'],
            ['title' => 'Harper Lee Collection', 'pages' => 190, 'is_available' => true, 'author' => 'Harper Lee'],

            ['title' => 'The Hobbit', 'pages' => 310, 'is_available' => false, 'author' => 'J.R.R. Tolkien'],
            ['title' => 'The Fellowship of the Ring', 'pages' => 423, 'is_available' => true, 'author' => 'J.R.R. Tolkien'],
            ['title' => 'The Two Towers', 'pages' => 352, 'is_available' => true, 'author' => 'J.R.R. Tolkien'],
            ['title' => 'The Return of the King', 'pages' => 416, 'is_available' => false, 'author' => 'J.R.R. Tolkien'],

            ['title' => 'Pride and Prejudice', 'pages' => 432, 'is_available' => true, 'author' => 'Jane Austen'],
            ['title' => 'Sense and Sensibility', 'pages' => 409, 'is_available' => true, 'author' => 'Jane Austen'],
            ['title' => 'Emma', 'pages' => 474, 'is_available' => false, 'author' => 'Jane Austen'],
            ['title' => 'Persuasion', 'pages' => 249, 'is_available' => true, 'author' => 'Jane Austen'],

            ['title' => '1984', 'pages' => 328, 'is_available' => false, 'author' => 'George Orwell'],
            ['title' => 'Animal Farm', 'pages' => 112, 'is_available' => true, 'author' => 'George Orwell'],
            ['title' => 'Homage to Catalonia', 'pages' => 232, 'is_available' => true, 'author' => 'George Orwell'],
            ['title' => 'Burmese Days', 'pages' => 283, 'is_available' => false, 'author' => 'George Orwell'],
        ];

        foreach ($books as $book) {
            Book::create([
                'title' => $book['title'],
                'pages' => $book['pages'],
                'is_available' => $book['is_available'],
                'author_id' => $authors[$book['author']]->id,
            ]);
        }
    }
}
