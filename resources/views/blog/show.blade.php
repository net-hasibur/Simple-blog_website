@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <article>
        <h1>{{ $post->title }}</h1>
        <p><small>Category: <a href="{{ route('category.show', $post->category->slug) }}">{{ $post->category->name }}</a> | Author: {{ $post->user->name }} | Published: {{ $post->published_at->format('Y-m-d') }}</small></p>
        @if ($post->image)
            <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->name }}" class="img-fluid mb-3" style="max-height: 400px;">
        @endif
        <div>
            @foreach (explode("\n", $post->content) as $line)
                {{ $line }}<br>
            @endforeach
        </div>
    </article>

    <a href="/" class="btn btn-secondary mt-3">Back to Home</a>
@endsection