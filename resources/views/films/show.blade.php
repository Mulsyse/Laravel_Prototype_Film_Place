@extends('layouts.app')

@section('content')
<div class="container my-4">
    <h4 class="mb-3">{{ $film->title }}</h4>

   
    @include('layouts.alert')

    <div class="row">
        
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

                    <div class="d-flex gap-2">
                        <a href="{{ route('films.index') }}" class="btn btn-sm btn-secondary">Back</a>
                        <a href="{{ route('films.edit', $film->id) }}" class="btn btn-sm btn-warning">Edit</a>

                        <form action="{{ route('films.destroy', $film->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this film?');" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </div>
                </div>
            </div>

           
            <div class="text-muted small">
                <span>Created: {{ $film->created_at ? \Carbon\Carbon::parse($film->created_at)->diffForHumans() : '-' }}</span>
            </div>
        </div>
    </div>
</div>
@endsection