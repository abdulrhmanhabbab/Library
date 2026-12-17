<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return $this->show('home');
    }

    public function index(): View
    {
        $pages = Page::query()->orderBy('id')->get();

        return view('pages.index', ['pages' => $pages]);
    }

    public function show(string $slug): View
    {
        $page = Page::query()->where('slug', $slug)->firstOrFail();

        return view('pages.show', ['page' => $page]);
    }
}
