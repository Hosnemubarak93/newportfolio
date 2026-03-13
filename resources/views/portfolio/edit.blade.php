@extends('layouts.app')

@section('content')
<div class="container py-4">
<h3>{{ isset($portfolio) ? 'Edit Project' : 'Add Project' }}</h3>

<form action="{{ isset($portfolio) ? route('portfolio.update', $portfolio->id) : route('portfolio.store') }}" method="POST" enctype="multipart/form-data">
@csrf
@if(isset($portfolio))
@method('PUT')
@endif

<div class="mb-3">
<label>Project Name</label>
<input type="text" name="project_name" class="form-control" value="{{ $portfolio->project_name ?? '' }}" required>
</div>

<div class="mb-3">
<label>Description</label>
<textarea name="description" class="form-control">{{ $portfolio->description ?? '' }}</textarea>
</div>

<div class="mb-3">
<label>Stack</label>
<input type="text" name="stack" class="form-control" value="{{ $portfolio->stack ?? '' }}">
</div>

<div class="mb-3">
<label>Project Image</label>
<input type="file" name="project_image" class="form-control">
@if(isset($portfolio) && $portfolio->project_image)
<img src="{{ asset('storage/'.$portfolio->project_image) }}" width="100" class="mt-2">
@endif
</div>

<div class="form-check mb-3">
<input type="checkbox" name="is_active" class="form-check-input" value="1" {{ isset($portfolio) && $portfolio->is_active ? 'checked' : '' }}>
<label class="form-check-label">Active</label>
</div>

<button class="btn btn-success">{{ isset($portfolio) ? 'Update' : 'Submit' }}</button>
</form>
</div>
@endsection