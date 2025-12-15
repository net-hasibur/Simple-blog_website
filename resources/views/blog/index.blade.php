@extends('layouts.app')

@section('title', 'All Posts')

@section('content')
    <div class="container my-5">
        <h1 class="mb-4">All Blog Posts</h1>

        @if ($posts->isEmpty())
            <p>No posts published yet.</p>
        @else
            <div class="row">
                @foreach ($posts as $post)
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            @if ($post->image)
                                <img src="{{ asset('storage/' . $post->image) }}" class="card-img-top" alt="{{ $post->title }}" style="height: 200px; object-fit: cover;">
                            @endif
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">
                                    <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                                </h5>
                                <p class="card-text text-muted small">
                                    Category: <a href="{{ route('category.show', $post->category->slug) }}">{{ $post->category->name }}</a>
                                    | {{ $post->published_at->format('M d, Y') }}
                                </p>
                                <p class="card-text">{{ Str::limit($post->content, 150) }}</p>
                                <a href="{{ route('blog.show', $post->slug) }}" class="btn btn-primary mt-auto">Read More</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="d-flex flex-column">
                {{ $posts->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection