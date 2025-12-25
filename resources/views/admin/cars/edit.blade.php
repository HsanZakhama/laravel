@extends('layouts.app')

@section('title', 'Edit Car - Admin')

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.cars.index') }}">Admin</a></li>
            <li class="breadcrumb-item active">Edit {{ $car->brand }} {{ $car->model }}</li>
        </ol>
    </nav>
    
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="bi bi-pencil me-2"></i>Edit Car</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.cars.update', $car) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <!-- Current Image Preview -->
                        @if($car->image)
                            <div class="mb-3 text-center">
                                <img src="{{ asset('storage/' . $car->image) }}" class="rounded" style="max-height: 200px;">
                                <p class="text-muted small mt-2">Current Image</p>
                            </div>
                        @endif
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Brand *</label>
                                <input type="text" name="brand" class="form-control @error('brand') is-invalid @enderror" 
                                       value="{{ old('brand', $car->brand) }}" required>
                                @error('brand')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Model *</label>
                                <input type="text" name="model" class="form-control @error('model') is-invalid @enderror" 
                                       value="{{ old('model', $car->model) }}" required>
                                @error('model')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Category *</label>
                                <select name="category" class="form-select @error('category') is-invalid @enderror" required>
                                    @foreach($categories as $category)
                                        <option value="{{ $category }}" {{ old('category', $car->category) == $category ? 'selected' : '' }}>
                                            {{ $category }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Price Per Day ($) *</label>
                                <input type="number" name="price_per_day" step="0.01" min="0" 
                                       class="form-control @error('price_per_day') is-invalid @enderror" 
                                       value="{{ old('price_per_day', $car->price_per_day) }}" required>
                                @error('price_per_day')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Year</label>
                                <input type="number" name="year" min="1900" max="{{ date('Y') + 1 }}" 
                                       class="form-control @error('year') is-invalid @enderror" 
                                       value="{{ old('year', $car->year) }}">
                                @error('year')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">New Image (optional)</label>
                                <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" 
                                       accept="image/*">
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Description</label>
                            <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                                      rows="4">{{ old('description', $car->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-4">
                            <div class="form-check">
                                <input type="checkbox" name="availability" class="form-check-input" id="availability" 
                                       {{ old('availability', $car->availability) ? 'checked' : '' }}>
                                <label class="form-check-label" for="availability">Available for Rent</label>
                            </div>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-check-circle me-1"></i>Update Car
                            </button>
                            <a href="{{ route('admin.cars.index') }}" class="btn btn-outline-secondary btn-lg">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection




