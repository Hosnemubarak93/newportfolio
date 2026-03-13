@extends('layouts.app')

@section('content')

<a href="{{ url('/admin/dashboard') }}">Dashboard</a>
<h1>Blogs</h1>

<a href="{{ route('blogs.create') }}" class="btn btn-primary mb-3">Add Blog</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>User</th>
        <th>Category</th>
        <th>Title</th>
        <th>Active</th>
        <th>Actions</th>
    </tr>
    @foreach($blogs as $blog)
    <tr>
        <td>{{ $blog->id }}</td>
        <td>{{ $blog->user->name }}</td>
        <td>{{ $blog->category }}</td>
        <td>{{ $blog->title }}</td>
        <td>{{ $blog->is_active ? 'Yes' : 'No' }}</td>
        <td>
            <a href="{{ route('blogs.edit', $blog->id) }}" class="btn btn-warning btn-sm">Edit</a>
            <form action="{{ route('blogs.destroy', $blog->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm">Delete</button>
            </form>
        </td>
    </tr>

    <button class="btn btn-success">Test Button</button>
    @endforeach
</table>
@endsection