@extends('layouts.app')

@section('content')
<div class="container my-4">
    <h4 class="mb-3">{{ $film->title }}</h4>

    <!-- Include Alert Messages -->
    @include('layouts.alert')

    <div class="row">
        <!-- Image card -->
        <div class="col-md-4 mb-3">
            <div class="card">
                @if ($film->cover_image)
                    <img src="{{ asset('storage/' . $film->cover_image) }}" class="card-img-top img-fluid" alt="Cover Image">
                @else
                    <img src="https://via.placeholder.com/400x600?text=No+Cover" class="card-img-top img-fluid" alt="No Cover">
                @endif
                <div class="card-body">
                    <p class="card-text text-muted mb-0">Cover Image</p>
                </div>
            </div>
        </div>

        <!-- Details -->
        <div class="col-md-8">
            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="card-title">{{ $film->title }}</h5>

                    <ul class="list-group list-group-flush mb-3">
                        <li class="list-group-item"><strong>Director:</strong> {{ $film->director ?? '-' }}</li>
                        <li class="list-group-item">
                            <strong>Release Date:</strong>
                            {{ $film->published_date ? \Carbon\Carbon::parse($film->published_date)->format('d-m-Y') : '-' }}
                        </li>
                        <li class="list-group-item"><strong>ISAN:</strong> {{ $film->isan ?? '-' }}</li>
                        <li class="list-group-item"><strong>Category:</strong> {{ $film->category->name ?? '-' }}</li>
                    </ul>

                    <div class="mb-3">
                        <strong>Description</strong>
                        <p class="mt-2">{{ $film->description ?? '-' }}</p>
                    </div>

                    <!-- Add to Cart Form -->
                    <form action="{{ route('cart.store') }}" method="POST" class="mt-4">
                        @csrf
                        <input type="hidden" name="film_id" value="{{ $film->id }}">
                        <div class="mb-3">
                            <label for="quantity" class="form-label">Quantity</label>
                            <input type="number" name="quantity" id="quantity" value="1" min="1" class="form-control w-25">
                        </div>
                        <button type="submit" class="btn btn-sm btn-primary">Add to Cart</button>
                    </form>

                    <br>
                    
                    <div class="d-flex gap-2">
                        <a href="{{ route('welcome') }}" class="btn btn-sm btn-secondary">Back</a>
                    </div>
                </div>
            </div>

            <!-- optional metadata -->
            <div class="text-muted small">
                <span>Created: {{ $film->created_at ? \Carbon\Carbon::parse($film->created_at)->diffForHumans() : '-' }}</span>
            </div>
        </div>
    </div>
</div>
@endsection