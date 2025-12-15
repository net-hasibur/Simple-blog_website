@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    <h1>Admin Dashboard</h1>
    <p>Total Categories: {{ $totalCategories }}</p>
    <p>Total Posts: {{ $totalPosts }}</p>

    <ul class="list-group">
        <li class="list-group-item"><a href="{{ route('admin.categories.index') }}">Manage Categories</a></li>
        <li class="list-group-item"><a href="{{ route('admin.posts.index') }}">Manage Posts</a></li>
    </ul>
@endsection