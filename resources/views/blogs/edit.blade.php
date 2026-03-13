@extends('layouts.app')

@section('content')
<h1>Edit Blog</h1>

<form action="{{ route('blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Category</label>
        <input type="text" name="category" value="{{ $blog->category }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" value="{{ $blog->title }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Short Description</label>
        <textarea name="short_description" class="form-control" rows="2" required>{{ $blog->short_description }}</textarea>
    </div>
    <div class="mb-3">
        <label>Long Description</label>
        <textarea name="long_description" class="form-control" rows="5" required>{{ $blog->long_description }}</textarea>
    </div>
    <div class="mb-3">
        <label>Blog Image</label>
        <input type="file" name="blog_image" class="form-control">
        @if($blog->blog_image)
            <img src="{{ asset('storage/' . $blog->blog_image) }}" width="100" class="mt-2">
        @endif
    </div>
    <div class="mb-3 form-check">
        <input type="checkbox" name="is_active" class="form-check-input" value="1" {{ $blog->is_active ? 'checked' : '' }}>
        <label class="form-check-label">Active</label>
    </div>
    <button class="btn btn-success">Update</button>
</form>
@endsection