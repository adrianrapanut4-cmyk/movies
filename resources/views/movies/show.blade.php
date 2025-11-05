@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow border-0 rounded-4">
                <!-- Header -->
                <div class="card-header text-white text-center py-4 rounded-top" 
                     style="background: linear-gradient(90deg, #00c6ff 0%, #0072ff 100%);">
                    <h3 class="mb-0"><i class="bi bi-camera-reels-fill"></i> {{ $movie->title }}</h3>
                </div>

                <!-- Body -->
                <div class="card-body p-5">
                    <div class="row g-4">
                        <!-- Poster -->
                        @if($movie->image_path)
                            <div class="col-md-4 text-center">
                                <img src="{{ asset($movie->image_path) }}" 
                                     alt="Movie poster" 
                                     class="img-fluid rounded shadow-sm" 
                                     style="max-height: 400px;">
                            </div>
                        @endif

                        <!-- Details -->
                        <div class="col">
                            @if($movie->reviews)
                                <div class="mb-3">
                                    <span class="badge fs-6 px-3 py-2" 
                                          style="background: linear-gradient(90deg, #f7971e 0%, #ffd200 100%); color:#000;">
                                        <i class="bi bi-star-fill"></i> {{ $movie->reviews }}/10
                                    </span>
                                </div>
                            @endif

                            <div class="mb-4">
                                <h5 class="fw-bold text-dark">
                                    <i class="bi bi-journal-text text-primary"></i> Review
                                </h5>
                                <p class="text-muted">{{ $movie->description }}</p>
                            </div>

                            <div class="mb-2">
                                <i class="bi bi-calendar-plus text-success"></i> 
                                <strong>Added:</strong> {{ $movie->created_at->format('F j, Y, g:i a') }}
                            </div>

                            @if($movie->updated_at && $movie->updated_at != $movie->created_at)
                                <div class="mb-2">
                                    <i class="bi bi-arrow-repeat text-info"></i> 
                                    <strong>Last Updated:</strong> {{ $movie->updated_at->format('F j, Y, g:i a') }}
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="d-flex justify-content-between mt-5">
                        <a href="{{ route('movies.index') }}" class="btn btn-outline-dark px-4">
                            <i class="bi bi-arrow-return-left"></i> Back to List
                        </a>
                        <div class="d-flex gap-2">
                            <a href="{{ route('movies.edit', $movie) }}" class="btn btn-outline-primary">
                                <i class="bi bi-pencil-fill"></i> Edit
                            </a>
                            <form action="{{ route('movies.destroy', $movie) }}" method="POST" class="d-inline" 
                                  onsubmit="return confirm('Are you sure you want to delete this movie?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger">
                                    <i class="bi bi-trash-fill"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> 
@endsection
