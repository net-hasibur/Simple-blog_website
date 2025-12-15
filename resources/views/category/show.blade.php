@extends('layouts.app')

@section('title', $category->name)

@section('content')
    <h1>{{ $category->name }}</h1>
    @if ($category->image)
        <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="img-fluid mb-3" style="max-height: 400px;">
    @endif
    @if ($category->description)
        <p class="lead mb-4">{{ $category->description }}</p>
    @endif

    @if ($posts->isEmpty())
        <p>No posts in this category yet.</p>
    @else
        @foreach ($posts as $post)
            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="card-title">{{ $post->title }}</h5>
                    <p class="card-text">{{ Str::limit($post->content, 150) }}</p>
                    <a href="{{ route('blog.show', $post->slug) }}" class="btn btn-primary">Read More</a>
                </div>
            </div>
        @endforeach
    @endif
@endsection