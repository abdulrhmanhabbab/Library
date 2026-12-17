@extends('layouts.app')

@section('title', $page->title)

@section('content')
    <article>
        <h1>{{ $page->title }}</h1>
        <p class="body">{{ $page->body }}</p>
    </article>
@endsection
