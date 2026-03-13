@extends('layouts.app')

@section('content')
<div class="container py-4">
    <a href="{{ route('blogs.frontend') }}" class="btn btn-secondary mb-3">Back to Blogs</a>

    <div class="card shadow-sm">
        @if($blog->blog_image)
        <img src="{{ asset('storage/'.$blog->blog_image) }}" class="card-img-top" alt="{{ $blog->title }}">
        @endif
        <div class="card-body">
            <h2>{{ $blog->title }}</h2>
            <p class="text-muted">Category: {{ $blog->category }} | Author: {{ $blog->user->name }}</p>
            <p>{{ $blog->long_description }}</p>
        </div>
    </div>
</div>
@endsection