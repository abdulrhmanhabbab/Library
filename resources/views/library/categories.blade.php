@extends('layouts.app')

@section('title', 'Categories')

@section('content')
    <h1>Categories</h1>

    <div class="table-wrap">
        <table aria-label="Categories">
            <thead>
                <tr>
                    <th scope="col">Category</th>
                    <th scope="col" class="numeric">Books</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>{{ $category->name }}</td>
                        <td class="numeric">{{ $category->books_count }}</td>
                    </tr>
                @empty
                    <tr><td colspan="2">No categories found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
