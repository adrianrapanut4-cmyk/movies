@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 rounded-3">
                <!-- Header -->
                <div class="card-header bg-primary text-white text-center py-3 rounded-top">
                    <h4 class="mb-0"><i class="bi bi-plus-circle"></i> Create New Movie</h4>
                </div>

                <!-- Body -->
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('movies.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="row g-4">
                            <!-- Left Column -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="image" class="form-label fw-semibold">
                                        <i class="bi bi-image"></i> Poster
                                    </label>
                                    <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                           id="image" name="image" accept="image/jpeg,image/png">
                                    @error('image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">JPG/PNG, max 2MB</div>
                                </div>

                                <div class="mb-3">
                                    <label for="title" class="form-label fw-semibold">
                                        <i class="bi bi-type"></i> Title
                                    </label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                           id="title" name="title" value="{{ old('title') }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="description" class="form-label fw-semibold">
                                        <i class="bi bi-chat-left-text"></i> Review
                                    </label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" name="description" rows="6" required>{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="reviews" class="form-label fw-semibold">
                                        <i class="bi bi-star"></i> Rating (1–10)
                                    </label>
                                    <input type="number" class="form-control @error('reviews') is-invalid @enderror" 
                                           id="reviews" name="reviews" min="1" max="10" value="{{ old('reviews') }}">
                                    @error('reviews')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Optional — leave blank if not rated</div>
                                </div>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('movies.index') }}" class="btn btn-light border">
                                <i class="bi bi-arrow-left"></i> Back
                            </a>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-save"></i> Save Movie
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
