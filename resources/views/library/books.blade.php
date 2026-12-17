@extends('layouts.app')

@section('title', $heading)

@section('content')
    <h1>{{ $heading }}</h1>

    <div class="table-wrap">
        <table aria-label="{{ $heading }}">
            <thead>
                <tr>
                    <th scope="col">Title</th>
                    <th scope="col">Author</th>
                    <th scope="col">Category</th>
                    <th scope="col">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($books as $book)
                    <tr>
                        <td>{{ $book->title }}</td>
                        <td>{{ $book->author }}</td>
                        <td>{{ $book->category->name }}</td>
                        <td>
                            @if ($book->is_borrowed)
                                <span class="status status-borrowed">Borrowed</span>
                            @else
                                <span class="status status-available">Available</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4">No books found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
