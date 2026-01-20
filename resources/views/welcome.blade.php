@extends('layouts.app')

@section('title', 'Home - Bioskop App')

@push('styles')
<style>
    .hero-section {
        background: linear-gradient(135deg, var(--primary-medium) 0%, var(--primary-light) 100%);
        color: white;
        padding: 4rem 0;
        border-radius: 15px;
        margin-bottom: 2rem;
    }
    
    .film-card {
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(27, 60, 83, 0.1);
        transition: transform 0.3s ease;
    }
    
    .film-card:hover {
        transform: translateY(-5px);
    }
</style>
@endpush

@section('content')
    <!-- Hero Section -->
    <div class="hero-section text-center">
        <h1 class="display-5 fw-bold">Welcome to Digital Movie Store</h1>
        <p class="lead">Discover amazing films and create your collection</p>
    </div>
    
     @include('layouts.alert')

    <!-- Search Section -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card border-0 shadow-lg">
                <div class="card-body p-4">
                    <h5 class="card-title text-primary mb-4">🔍 Find Your Favorite Film</h5>
                    <form action="{{ route('welcome') }}" method="GET">
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input
                                type="text"
                                name="search"
                                placeholder="Search films by title, director, or description..."
                                value="{{ $search ?? '' }}"
                                class="form-control border-start-0 ps-0"
                                aria-label="Search films"
                            >
                            <button class="btn btn-primary px-4" type="submit">
                                <i class="fas fa-search me-2"></i>Search
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- No results alert -->
    @if ($films->isEmpty())
    <div class="row mb-5">
        <div class="col-12">
            <div class="alert alert-warning alert-dismissible fade show d-flex align-items-center shadow" role="alert">
                <div class="me-3">
                    <i class="fas fa-exclamation-triangle fa-2x"></i>
                </div>
                <div class="flex-grow-1">
                    <h5 class="alert-heading mb-2">No results found!</h5>
                    <p class="mb-0">We couldn't find any films matching your search. Try using different keywords.</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    </div>
    @endif

    <!-- Results Count -->
    @if (!$films->isEmpty())
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="text-muted">
                    <i class="fas fa-film me-2"></i>
                    Showing <span class="badge bg-primary">{{ $films->count() }}</span> films
                </h5>
            </div>
        </div>
    </div>
    @endif
    
    <!-- Film Cards -->
    <div class="row g-4 mb-5">
        @foreach ($films as $film)
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <div class="card h-100 shadow-sm border-0 transition-all hover-lift">
                    <div class="position-relative overflow-hidden" style="height: 300px;">
                        @if ($film->cover_image)
                            <img 
                                src="{{ asset('storage/' . $film->cover_image) }}" 
                                class="card-img-top h-100 w-100 object-fit-cover" 
                                alt="{{ $film->title }}"
                                loading="lazy"
                            >
                        @else
                            <div class="h-100 w-100 bg-gradient-dark d-flex align-items-center justify-content-center">
                                <div class="text-center text-white p-3">
                                    <i class="fas fa-film fa-3x mb-3 opacity-50"></i>
                                    <p class="mb-0">No Image Available</p>
                                </div>
                            </div>
                        @endif
                        <!-- Rating Badge -->
                        <div class="position-absolute top-0 end-0 m-3">
                            <span class="badge bg-warning bg-opacity-90 text-dark">
                                <i class="fas fa-star me-1"></i> 4.5
                            </span>
                        </div>
                    </div>

                    <div class="card-body d-flex flex-column p-4">
                        <h5 class="card-title fw-bold text-dark mb-2">{{ $film->title }}</h5>
                        
                        <div class="mb-3">
                            <p class="text-muted mb-1">
                                <i class="fas fa-user me-2"></i>
                                <strong>Director:</strong> {{ $film->director ?? 'Unknown' }}
                            </p>
                            <p class="text-muted small mb-0">
                                <i class="fas fa-calendar me-2"></i>
                                Released: {{ $film->published_date ?? 'N/A' }}
                            </p>
                        </div>
                        
                        <p class="card-text text-secondary mb-4 flex-grow-1">
                            {{ \Illuminate\Support\Str::limit($film->description, 100) }}
                        </p>
                        
                        <div class="mt-auto pt-3 border-top">
                            <div class="d-flex justify-content-between align-items-center">
                                <a href="{{ route('films.showuser', $film->id) }}" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-info-circle me-2"></i>View Details
                                </a>
                                <button class="btn btn-link text-muted p-0">
                                    <i class="far fa-bookmark"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Empty State (if no films at all) -->
    @if ($films->isEmpty() && empty($search))
    <div class="row my-5">
        <div class="col-12">
            <div class="text-center py-5">
                <div class="mb-4">
                    <i class="fas fa-film fa-4x text-muted opacity-25"></i>
                </div>
                <h4 class="text-muted mb-3">No Films Available</h4>
                <p class="text-muted mb-4">Check back later for new additions to our collection.</p>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Custom CSS for hover effects -->
<style>
    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .bg-gradient-dark {
        background: linear-gradient(135deg, #2c3e50 0%, #4a6491 100%);
    }
    
    .hover-lift {
        transition: all 0.3s ease;
    }
    
    .hover-lift:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
    }
    
    .object-fit-cover {
        object-fit: cover;
    }
    
    .transition-all {
        transition: all 0.3s ease;
    }
</style>

<!-- Font Awesome Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endsection