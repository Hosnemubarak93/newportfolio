@extends('frontend.layouts.app')

@section('content')
<div class="container py-4">
<h2 class="mb-4">My Portfolio</h2>

<div class="row">
    @forelse($portfolios as $portfolio)
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100 shadow-sm">
            @if($portfolio->project_image)
            <img src="{{ asset('storage/'.$portfolio->project_image) }}" class="card-img-top" alt="{{ $portfolio->project_name }}">
            @endif
            <div class="card-body d-flex flex-column">
                <h5 class="card-title">{{ $portfolio->project_name }}</h5>
                <p class="text-truncate">{{ $portfolio->description }}</p>
                <a href="{{ route('portfolio.show', $portfolio->id) }}" class="btn btn-primary mt-auto">Read More</a>
            </div>
        </div>
    </div>
    @empty
    <p>No portfolio projects found.</p>
    @endforelse
</div>
</div>
@endsection