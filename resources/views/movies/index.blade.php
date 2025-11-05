@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-11">

            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="fw-bold text-primary">
                    <i class="bi bi-collection-play-fill"></i> My Movies
                </h1>
                <a href="{{ route('movies.create') }}" class="btn btn-gradient px-4">
                    <i class="bi bi-plus-lg"></i> Add Movie
                </a>
            </div>

            <!-- Success Message -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Movie List -->
            @forelse($movies as $movie)
                <div class="card border-0 shadow rounded-4 mb-4">
                    <div class="row g-0 align-items-center">
                        <!-- Poster -->
                        @if($movie->image_path)
                            <div class="col-md-3 text-center p-3">
                                <img src="{{ asset($movie->image_path) }}" 
                                     alt="Movie poster" 
                                     class="img-fluid rounded-3 shadow-sm" 
                                     style="max-height: 220px;">
                            </div>
                        @endif

                        <!-- Details -->
                        <div class="col p-4">
                            <h4 class="fw-bold text-dark mb-2">
                                <i class="bi bi-film text-danger"></i> {{ $movie->title }}
                            </h4>

                            @if($movie->reviews)
                                @php
                                    $rating = $movie->reviews;
                                    if ($rating >= 8) {
                                        $ratingClass = 'rating-high';
                                    } elseif ($rating >= 5) {
                                        $ratingClass = 'rating-medium';
                                    } else {
                                        $ratingClass = 'rating-low';
                                    }
                                @endphp

                                <span class="badge mb-2 {{ $ratingClass }}">
                                    <i class="bi bi-star-fill"></i> {{ $movie->reviews }}/10
                                </span>
                            @endif

                            <p class="text-muted">{{ Str::limit($movie->description, 140) }}</p>

                            <!-- Actions -->
                            <div class="d-flex gap-2 mt-3">
                                <a href="{{ route('movies.show', $movie) }}" class="btn btn-sm btn-view">
                                    <i class="bi bi-eye-fill"></i> View
                                </a>
                                <a href="{{ route('movies.edit', $movie) }}" class="btn btn-sm btn-edit">
                                    <i class="bi bi-pencil-fill"></i> Edit
                                </a>
                                <form action="{{ route('movies.destroy', $movie) }}" method="POST" 
                                      onsubmit="return confirm('Are you sure you want to delete this movie?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-delete">
                                        <i class="bi bi-trash-fill"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <!-- Empty State -->
                <div class="text-center text-muted py-5">
                    <i class="bi bi-camera-reels fs-1 d-block mb-3 text-secondary"></i>
                    <p class="mb-0">No movies yet — start your collection today!</p>
                </div>
            @endforelse

        </div>
    </div>
</div>

<!-- Custom Styles -->
<style>
    .btn-gradient {
        background: linear-gradient(90deg, #6a11cb 0%, #2575fc 100%);
        color: #fff;
        border: none;
    }
    .btn-gradient:hover {
        opacity: 0.9;
        color: #fff;
    }

    /* Action Buttons */
    .btn-view {
        background: linear-gradient(90deg, #00c6ff 0%, #0072ff 100%);
        color: #fff;
        border: none;
    }
    .btn-view:hover {
        opacity: 0.9;
        color: #fff;
    }

    .btn-edit {
        background: linear-gradient(90deg, #f7971e 0%, #ffd200 100%);
        color: #000;
        border: none;
    }
    .btn-edit:hover {
        opacity: 0.9;
        color: #000;
    }

    .btn-delete {
        background: linear-gradient(90deg, #ff512f 0%, #dd2476 100%);
        color: #fff;
        border: none;
    }
    .btn-delete:hover {
        opacity: 0.9;
        color: #fff;
    }

    /* Rating Colors */
    .rating-high {
        background: linear-gradient(90deg, #56ab2f 0%, #a8e063 100%);
        color: #fff;
    }
    .rating-medium {
        background: linear-gradient(90deg, #f7971e 0%, #ffd200 100%);
        color: #000;
    }
    .rating-low {
        background: linear-gradient(90deg, #ff512f 0%, #dd2476 100%);
        color: #fff;
    }
</style>
@endsection
