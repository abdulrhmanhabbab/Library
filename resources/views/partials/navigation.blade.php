<header class="site-header">
    <div class="container header-content">
        <a class="brand" href="{{ route('books.index') }}">Library</a>
        <nav aria-label="Main navigation">
            <a href="{{ route('books.index') }}" @if (request()->routeIs('books.index')) aria-current="page" @endif>Books</a>
            <a href="{{ route('categories.index') }}" @if (request()->routeIs('categories.index')) aria-current="page" @endif>Categories</a>
            <a href="{{ route('books.borrowed') }}" @if (request()->routeIs('books.borrowed')) aria-current="page" @endif>Borrowed Books</a>
        </nav>
    </div>
</header>
