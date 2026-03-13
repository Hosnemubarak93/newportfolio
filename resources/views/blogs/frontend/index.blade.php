@extends('frontend.layouts.app')
@section('content')
<div class="container py-4">
    <h2 class="mb-4">Blogs</h2>

    <div class="row">
        @forelse($blogs as $blog)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm">
                @if($blog->blog_image)
                <img src="{{ asset('storage/'.$blog->blog_image) }}" class="card-img-top" alt="{{ $blog->title }}">
                @endif
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $blog->title }}</h5>
                    <p class="text-truncate">{{ $blog->short_description }}</p>
                    <p class="text-muted">Category: {{ $blog->category }}</p>
                    <a href="{{ route('blogs.show', $blog->id) }}" class="btn btn-primary mt-auto">Read More</a>
                </div>
            </div>
        </div>
        @empty
        <p>No blogs available at the moment.</p>
        @endforelse
    </div>
</div>
@endsection