<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_catalog_displays_books_from_the_database(): void
    {
        $category = Category::create(['name' => 'Local History']);
        $category->books()->create(['title' => 'A Local History', 'author' => 'Sample Author']);

        $this->get('/')
            ->assertOk()
            ->assertSeeText('A Local History')
            ->assertSeeText('Local History');
    }

    public function test_the_categories_page_displays_saved_categories(): void
    {
        Category::create(['name' => 'Reference']);

        $this->get('/categories')->assertOk()->assertSeeText('Reference');
    }

    public function test_the_borrowed_list_displays_only_borrowed_books(): void
    {
        $category = Category::create(['name' => 'Reference']);
        Book::create([
            'title' => 'A Borrowed Title',
            'author' => 'Sample Author',
            'category_id' => $category->id,
            'is_borrowed' => true,
        ]);
        $category->books()->create(['title' => 'An Available Title', 'author' => 'Sample Author']);

        $this->get('/borrowed-books')
            ->assertOk()
            ->assertSeeText('A Borrowed Title')
            ->assertDontSeeText('An Available Title');
    }
}
