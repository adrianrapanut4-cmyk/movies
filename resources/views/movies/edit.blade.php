@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card shadow border-0 rounded-3">
                <!-- Header -->
                <div class="card-header text-white text-center py-4 rounded-top" 
                     style="background: linear-gradient(90deg, #ff512f 0%, #dd2476 100%);">
                    <h4 class="mb-0"><i class="bi bi-pencil-fill"></i> Edit Movie</h4>
                </div>

                <!-- Body -->
                <div class="card-body p-5">
                    <form method="POST" action="{{ route('movies.update', $movie) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row g-4">
                            <!-- Left Column -->
                            <div class="col-md-6">
                                @if($movie->image_path)
                                    <div class="mb-4 text-center">
                                        <label class="form-label fw-semibold">
                                            <i class="bi bi-image text-danger"></i> Current Poster
                                        </label>
                                        <div>
                                            <img src="{{ asset($movie->image_path) }}" 
                                                 alt="Movie poster" 
                                                 class="img-fluid rounded shadow-sm" 
                                                 style="max-height: 220px;">
                                        </div>
                                    </div>
                                @endif

                                <div class="mb-4">
                                    <label for="image" class="form-label fw-semibold">
                                        <i class="bi bi-upload text-primary"></i> Update Poster
                                    </label>
                                    <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                           id="image" name="image" accept="image/jpeg,image/png">
                                    @error('image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">JPEG or PNG, max 2MB</div>
                                </div>

                                <div class="mb-4">
                                    <label for="title" class="form-label fw-semibold">
                                        <i class="bi bi-type text-success"></i> Movie Title
                                    </label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                           id="title" name="title" value="{{ old('title', $movie->title) }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="description" class="form-label fw-semibold">
                                        <i class="bi bi-journal-text text-warning"></i> Review
                                    </label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" name="description" rows="6" required>{{ old('description', $movie->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label for="reviews" class="form-label fw-semibold">
                                        <i class="bi bi-star-half text-info"></i> Rating (1–10)
                                    </label>
                                    <input type="number" class="form-control @error('reviews') is-invalid @enderror" 
                                           id="reviews" name="reviews" min="1" max="10" value="{{ old('reviews', $movie->reviews) }}">
                                    @error('reviews')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Optional — leave blank if not rated</div>
                                </div>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-between mt-5">
                            <a href="{{ route('movies.index') }}" class="btn btn-outline-dark px-4">
                                <i class="bi bi-arrow-return-left"></i> Back
                            </a>
                            <button type="submit" class="btn btn-danger px-5">
                                <i class="bi bi-check2-circle"></i> Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
