@extends('layouts.app')

@section('content')
<div class="container my-4">
    <h4 class="mb-3">Films</h4>

    <!-- Include Alert Messages -->
    @include('layouts.alert')

    <a href="{{ route('films.create') }}" class="btn btn-sm btn-primary mb-3">Add Film</a>

    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th scope="col">Title</th>
                <th scope="col">Director</th>
                <th scope="col">Release Date</th>
                <th scope="col" class="text-center">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($films as $film)
            <tr>
                <td>{{ $film->title }}</td>
                <td>{{ $film->director }}</td>
                <td>{{ $film->release_date ? \Carbon\Carbon::parse($film->release_date)->format('d-m-Y') : '-' }}</td>
                <td class="text-center">
                    <a href="{{ route('films.show', $film->id) }}" class="btn btn-sm btn-info">View</a>
                    <a href="{{ route('films.edit', $film->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    
                    <!-- Form for Delete -->
                    <form action="{{ route('films.destroy', $film->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this film?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">
                    <div class="alert alert-info mt-3">
                        No films found.
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection