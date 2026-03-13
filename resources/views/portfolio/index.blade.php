@extends('layouts.app')

@section('content')
<div class="container py-4">
    <a href="{{ url('/admin/dashboard') }}">Dashboard</a>
<h3>Portfolio List</h3>

<a href="{{ route('portfolio.create') }}" class="btn btn-primary mb-3">Add Project</a>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-hover align-middle">
<tr>
<th>ID</th>
<th>Project Image</th>
<th>Project Name</th>
<th>Stack</th>
<th>Status</th>
<th>Actions</th>
</tr>

@foreach($portfolios as $portfolio)
<tr>
<td>{{ $portfolio->id }}</td>
<td>
@if($portfolio->project_image)
<img src="{{ asset('storage/'.$portfolio->project_image) }}" width="60" class="rounded">
@endif
</td>
<td>{{ $portfolio->project_name }}</td>
<td>{{ $portfolio->stack }}</td>
<td>{{ $portfolio->is_active ? 'Active' : 'Inactive' }}</td>
<td>
<a href="{{ route('portfolio.edit', $portfolio->id) }}" class="btn btn-warning btn-sm">Edit</a>

<form action="{{ route('portfolio.destroy', $portfolio->id) }}" method="POST" class="d-inline">
@csrf
@method('DELETE')
<button class="btn btn-danger btn-sm">Delete</button>
</form>
</td>
</tr>
@endforeach

</table>
</div>
@endsection