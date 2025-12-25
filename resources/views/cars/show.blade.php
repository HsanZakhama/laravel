@extends('layouts.app')

@section('title', $car->brand . ' ' . $car->model . ' - CarRent')

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item active">{{ $car->brand }} {{ $car->model }}</li>
        </ol>
    </nav>
    
    <div class="row">
        <!-- Car Image & Info -->
        <div class="col-lg-8">
            <!-- Image Gallery -->
            <div class="card mb-4">
                @php
                    $images = $car->images;
                    $primaryImage = $images->where('is_primary', true)->first() ?? $images->first();
                @endphp
                
                @if($images->count() > 0)
                    <!-- Main Image -->
                    <div id="carCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-indicators">
                            @foreach($images as $index => $img)
                                <button type="button" data-bs-target="#carCarousel" data-bs-slide-to="{{ $index }}" 
                                        class="{{ $index === 0 ? 'active' : '' }}"></button>
                            @endforeach
                        </div>
                        <div class="carousel-inner">
                            @foreach($images as $index => $img)
                                <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                    <img src="{{ asset($img->image_path) }}" class="d-block w-100" 
                                         style="max-height: 450px; object-fit: cover;" alt="{{ $car->brand }} {{ $car->model }}">
                                </div>
                            @endforeach
                        </div>
                        @if($images->count() > 1)
                            <button class="carousel-control-prev" type="button" data-bs-target="#carCarousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon"></span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#carCarousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon"></span>
                            </button>
                        @endif
                    </div>
                    
                    <!-- Thumbnails -->
                    @if($images->count() > 1)
                        <div class="p-3 bg-light">
                            <div class="row g-2">
                                @foreach($images as $index => $img)
                                    <div class="col-2">
                                        <img src="{{ asset($img->image_path) }}" 
                                             class="img-thumbnail thumbnail-img {{ $index === 0 ? 'active' : '' }}" 
                                             style="height: 60px; object-fit: cover; cursor: pointer;"
                                             data-bs-target="#carCarousel" data-bs-slide-to="{{ $index }}"
                                             alt="Thumbnail {{ $index + 1 }}">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @elseif($car->image)
                    <img src="{{ asset($car->image) }}" class="card-img-top" style="max-height: 400px; object-fit: cover;" alt="{{ $car->brand }} {{ $car->model }}">
                @else
                    <div class="bg-secondary d-flex align-items-center justify-content-center" style="height: 400px;">
                        <i class="bi bi-car-front display-1 text-white"></i>
                    </div>
                @endif
                
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <span class="badge badge-category mb-2">{{ $car->category }}</span>
                            <h2 class="mb-1">{{ $car->brand }} {{ $car->model }}</h2>
                            @if($car->year)
                                <p class="text-muted mb-0">Year: {{ $car->year }}</p>
                            @endif
                        </div>
                        <div class="text-end">
                            <div class="price-tag display-6">{{ number_format($car->price_per_day, 0) }} <span class="currency">TND</span></div>
                            <small class="text-muted">per day</small>
                        </div>
                    </div>
                    
                    <!-- Rating -->
                    <div class="mb-3">
                        <div class="star-rating fs-5">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="bi {{ $i <= round($averageRating) ? 'bi-star-fill' : 'bi-star' }}"></i>
                            @endfor
                            <span class="ms-2">{{ number_format($averageRating, 1) }} ({{ $reviewCount }} reviews)</span>
                        </div>
                    </div>
                    
                    <!-- Description -->
                    @if($car->description)
                        <h5>Description</h5>
                        <p>{{ $car->description }}</p>
                    @endif
                    
                    <!-- Availability Status -->
                    <div class="alert {{ $car->availability ? 'alert-success' : 'alert-warning' }}">
                        <i class="bi {{ $car->availability ? 'bi-check-circle' : 'bi-exclamation-circle' }} me-2"></i>
                        {{ $car->availability ? 'This car is available for rental' : 'This car is currently not available' }}
                    </div>
                </div>
            </div>
            
            <!-- Specifications Section -->
            @if($car->specification)
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-gear me-2"></i>Specifications</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td class="text-muted"><i class="bi bi-fuel-pump me-2"></i>Fuel Type</td>
                                        <td class="fw-semibold">{{ $car->specification->fuel_type }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted"><i class="bi bi-cpu me-2"></i>Engine</td>
                                        <td class="fw-semibold">{{ $car->specification->engine }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted"><i class="bi bi-lightning me-2"></i>Power</td>
                                        <td class="fw-semibold">{{ $car->specification->power }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted"><i class="bi bi-arrows-angle-expand me-2"></i>Drivetrain</td>
                                        <td class="fw-semibold">{{ $car->specification->drivetrain }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    @if($car->specification->transmission)
                                        <tr>
                                            <td class="text-muted"><i class="bi bi-gear-wide me-2"></i>Transmission</td>
                                            <td class="fw-semibold">{{ $car->specification->transmission }}</td>
                                        </tr>
                                    @endif
                                    @if($car->specification->seats)
                                        <tr>
                                            <td class="text-muted"><i class="bi bi-people me-2"></i>Seats</td>
                                            <td class="fw-semibold">{{ $car->specification->seats }}</td>
                                        </tr>
                                    @endif
                                    @if($car->specification->fuel_economy)
                                        <tr>
                                            <td class="text-muted"><i class="bi bi-speedometer me-2"></i>Fuel Economy</td>
                                            <td class="fw-semibold">{{ $car->specification->fuel_economy }}</td>
                                        </tr>
                                    @endif
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            
            <!-- Reviews Section -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-chat-quote me-2"></i>Reviews ({{ $reviewCount }})</h5>
                </div>
                <div class="card-body">
                    <!-- Add Review Form -->
                    @auth
                        @php
                            $userReview = $car->reviews->where('user_id', Auth::id())->first();
                        @endphp
                        
                        @if(!$userReview)
                            <form action="{{ route('reviews.store', $car) }}" method="POST" class="mb-4">
                                @csrf
                                <h6>Write a Review</h6>
                                
                                <!-- Star Rating Input -->
                                <div class="mb-3">
                                    <label class="form-label">Your Rating</label>
                                    <div class="star-rating-input">
                                        @for($i = 5; $i >= 1; $i--)
                                            <input type="radio" name="rating" value="{{ $i }}" id="star{{ $i }}" required>
                                            <label for="star{{ $i }}"><i class="bi bi-star-fill"></i></label>
                                        @endfor
                                    </div>
                                    @error('rating')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Comment</label>
                                    <textarea name="comment" class="form-control" rows="3" placeholder="Share your experience...">{{ old('comment') }}</textarea>
                                    @error('comment')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-send me-1"></i>Submit Review
                                </button>
                            </form>
                            <hr>
                        @endif
                    @else
                        <div class="alert alert-info mb-4">
                            <a href="{{ route('login') }}">Login</a> to leave a review.
                        </div>
                    @endauth
                    
                    <!-- Reviews List -->
                    @forelse($car->reviews as $review)
                        <div class="d-flex mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                            <div class="flex-shrink-0">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    {{ strtoupper(substr($review->user->name, 0, 1)) }}
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-0">{{ $review->user->name }}</h6>
                                        <div class="star-rating small">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                            @endfor
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <small class="text-muted">{{ $review->created_at->diffForHumans() }}</small>
                                        @if(Auth::id() === $review->user_id)
                                            <form action="{{ route('reviews.destroy', $review) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-link btn-sm text-danger p-0 ms-2" onclick="return confirm('Delete this review?')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                                @if($review->comment)
                                    <p class="mb-0 mt-2">{{ $review->comment }}</p>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-muted text-center py-3">No reviews yet. Be the first to review!</p>
                    @endforelse
                </div>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Booking Card -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-calendar-check me-2"></i>Book This Car</h5>
                </div>
                <div class="card-body">
                    @auth
                        @if($car->availability)
                            <a href="{{ route('rentals.create', $car) }}" class="btn btn-accent btn-lg w-100 mb-3">
                                <i class="bi bi-calendar-plus me-2"></i>Rent Now
                            </a>
                        @else
                            <button class="btn btn-secondary btn-lg w-100 mb-3" disabled>
                                Not Available
                            </button>
                        @endif
                        
                        <!-- Favorite Button -->
                        <form action="{{ route('favorites.toggle', $car) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn {{ $isFavorited ? 'btn-danger' : 'btn-outline-danger' }} w-100">
                                <i class="bi {{ $isFavorited ? 'bi-heart-fill' : 'bi-heart' }} me-2"></i>
                                {{ $isFavorited ? 'Remove from Favorites' : 'Add to Favorites' }}
                            </button>
                        </form>
                    @else
                        <div class="text-center">
                            <p class="mb-3">Login to rent this car</p>
                            <a href="{{ route('login') }}" class="btn btn-primary w-100">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Login
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
            
            <!-- Quick Specs Card -->
            @if($car->specification)
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Quick Specs</h5>
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between">
                                <span><i class="bi bi-fuel-pump me-2 text-muted"></i>Fuel</span>
                                <strong>{{ $car->specification->fuel_type }}</strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span><i class="bi bi-lightning me-2 text-muted"></i>Power</span>
                                <strong>{{ $car->specification->power }}</strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span><i class="bi bi-gear-wide me-2 text-muted"></i>Transmission</span>
                                <strong>{{ $car->specification->transmission ?? 'N/A' }}</strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span><i class="bi bi-people me-2 text-muted"></i>Seats</span>
                                <strong>{{ $car->specification->seats ?? 'N/A' }}</strong>
                            </li>
                        </ul>
                    </div>
                </div>
            @endif
            
            <!-- Similar Cars -->
            @if($similarCars->count() > 0)
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-collection me-2"></i>Similar Cars</h5>
                    </div>
                    <div class="card-body">
                        @foreach($similarCars as $similar)
                            @php
                                $similarImage = $similar->images->where('is_primary', true)->first() ?? $similar->images->first();
                            @endphp
                            <a href="{{ route('cars.show', $similar) }}" class="text-decoration-none">
                                <div class="d-flex align-items-center mb-3 {{ !$loop->last ? 'pb-3 border-bottom' : '' }}">
                                    @if($similarImage)
                                        <img src="{{ asset($similarImage->image_path) }}" class="rounded" style="width: 80px; height: 60px; object-fit: cover;" alt="">
                                    @elseif($similar->image)
                                        <img src="{{ asset($similar->image) }}" class="rounded" style="width: 80px; height: 60px; object-fit: cover;" alt="">
                                    @else
                                        <div class="bg-secondary rounded d-flex align-items-center justify-content-center" style="width: 80px; height: 60px;">
                                            <i class="bi bi-car-front text-white"></i>
                                        </div>
                                    @endif
                                    <div class="ms-3">
                                        <h6 class="mb-0 text-dark">{{ $similar->brand }} {{ $similar->model }}</h6>
                                        <small class="text-primary fw-bold">{{ number_format($similar->price_per_day, 0) }} TND/day</small>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .img-placeholder {
        background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
    }
    
    /* Star Rating Input */
    .star-rating-input {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
    }
    
    .star-rating-input input {
        display: none;
    }
    
    .star-rating-input label {
        cursor: pointer;
        font-size: 1.5rem;
        color: #ddd;
        padding: 0 2px;
    }
    
    .star-rating-input label:hover,
    .star-rating-input label:hover ~ label,
    .star-rating-input input:checked ~ label {
        color: var(--accent-color);
    }
    
    .thumbnail-img {
        opacity: 0.6;
        transition: opacity 0.3s;
    }
    
    .thumbnail-img:hover,
    .thumbnail-img.active {
        opacity: 1;
    }
    
    .carousel-control-prev,
    .carousel-control-next {
        width: 10%;
    }
</style>
@endpush

@push('scripts')
<script>
    // Handle broken images - replace with placeholder
    function handleBrokenImage(img, isCarousel = false) {
        const placeholder = `
            <div class="img-placeholder d-flex align-items-center justify-content-center ${isCarousel ? 'w-100' : ''}" 
                 style="${isCarousel ? 'height: 450px;' : 'height: 60px; width: 100%;'}">
                <i class="bi bi-car-front ${isCarousel ? 'display-1' : 'fs-4'}"></i>
            </div>
        `;
        
        const wrapper = document.createElement('div');
        wrapper.innerHTML = placeholder;
        const placeholderEl = wrapper.firstElementChild;
        
        img.parentNode.replaceChild(placeholderEl, img);
    }
    
    // Check all carousel images
    document.querySelectorAll('#carCarousel .carousel-item img').forEach(img => {
        img.onerror = function() {
            handleBrokenImage(this, true);
        };
        // Check if already broken
        if (img.complete && img.naturalHeight === 0) {
            handleBrokenImage(img, true);
        }
    });
    
    // Check all thumbnail images
    document.querySelectorAll('.thumbnail-img').forEach(img => {
        img.onerror = function() {
            handleBrokenImage(this, false);
        };
        if (img.complete && img.naturalHeight === 0) {
            handleBrokenImage(img, false);
        }
    });
    
    // Check similar cars images
    document.querySelectorAll('.card img').forEach(img => {
        img.onerror = function() {
            this.style.display = 'none';
            const placeholder = document.createElement('div');
            placeholder.className = 'bg-secondary rounded d-flex align-items-center justify-content-center';
            placeholder.style.cssText = 'width: 80px; height: 60px;';
            placeholder.innerHTML = '<i class="bi bi-car-front text-white"></i>';
            this.parentNode.insertBefore(placeholder, this);
        };
    });
</script>
@endpush
