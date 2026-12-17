@extends('layouts.app')

@section('title', 'All pages')

@section('content')
    <h1>All pages</h1>

    <ul>
        @forelse ($pages as $page)
            <li><a href="{{ route('pages.show', $page->slug) }}">{{ $page->title }}</a></li>
        @empty
            <li>No pages are available yet.</li>
        @endforelse
    </ul>
@endsection
