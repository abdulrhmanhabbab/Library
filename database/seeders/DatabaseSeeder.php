<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            ['title' => 'A Brief History of Time', 'author' => 'Stephen Hawking', 'category' => 'Science', 'is_borrowed' => false],
            ['title' => 'Clean Code', 'author' => 'Robert C. Martin', 'category' => 'Programming', 'is_borrowed' => true],
            ['title' => 'Cosmos', 'author' => 'Carl Sagan', 'category' => 'Science', 'is_borrowed' => true],
            ['title' => 'Pride and Prejudice', 'author' => 'Jane Austen', 'category' => 'Fiction', 'is_borrowed' => false],
            ['title' => 'The Hobbit', 'author' => 'J. R. R. Tolkien', 'category' => 'Fiction', 'is_borrowed' => true],
            ['title' => 'The Pragmatic Programmer', 'author' => 'David Thomas and Andrew Hunt', 'category' => 'Programming', 'is_borrowed' => false],
        ];

        foreach ($books as $book) {
            $category = Category::query()->firstOrCreate(['name' => $book['category']]);
            $book['category_id'] = $category->id;
            unset($book['category']);

            Book::query()->firstOrCreate(
                ['title' => $book['title'], 'author' => $book['author']],
                $book
            );
        }
    }
}
