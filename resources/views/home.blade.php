@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <section class="hero bg-primary text-white text-center py-5">
        <h1>Welcome to My Simple Blog</h1>
        <p>Read articles by category</p>
        <a href="{{ route('posts.index') }}" class="btn btn-light">View All Posts</a>
    </section>

    <section class="categories my-5">
        <h2>Categories</h2>
        <div class="row">
            @foreach ($categories as $category)
                <div class="col-md-4 mb-3">
                    <div class="card">
                        @if ($category->image)
                            <img src="{{ asset('storage/' . $category->image) }}" class="card-img-top" alt="{{ $category->name }}" style="height: 200px; object-fit: cover;">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">
                                <a href="{{ route('category.show', $category->slug) }}">{{ $category->name }}</a>
                            </h5>
                            @if ($category->description)
                                <p class="card-text">{{ Str::limit($category->description, 100) }}</p> <!-- Short snippet -->
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section id="recent-posts" class="recent-posts my-5">
        <h2>Recent Posts</h2>
        @foreach ($recentPosts as $post)
            <div class="card mb-3">
                @if ($category->image)
                    <img src="{{ asset('storage/' . $post->image) }}" class="card-img-top" alt="{{ $post->name }}" style="height: 200px; object-fit: cover;">
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ $post->title }}</h5>
                    <p class="card-text"><small>Category: {{ $post->category->name }} | Published: {{ $post->published_at->format('Y-m-d') }}</small></p>
                    <p class="card-text">{{ Str::limit($post->content, 150) }}</p>
                    <a href="{{ route('blog.show', $post->slug) }}" class="btn btn-primary">Read More</a>
                </div>
            </div>
        @endforeach
    </section>
@endsection