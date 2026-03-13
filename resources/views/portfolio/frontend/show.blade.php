@extends('layouts.app')

@section('content')
<div class="container py-4">
<a href="{{ route('portfolio.frontend') }}" class="btn btn-secondary mb-3">Back to Portfolio</a>

<div class="card shadow-sm">
    @if($portfolio->project_image)
    <img src="{{ asset('storage/'.$portfolio->project_image) }}" class="card-img-top" alt="{{ $portfolio->project_name }}">
    @endif
    <div class="card-body">
        <h2>{{ $portfolio->project_name }}</h2>
        <p class="text-muted">Stack: {{ $portfolio->stack }}</p>
        <p>{{ $portfolio->description }}</p>
    </div>
</div>
</div>
@endsection