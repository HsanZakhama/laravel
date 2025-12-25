<div class="col">
    <div class="card h-100 position-relative">
        <!-- Availability Badge -->
        @if(!$car->availability)
            <span class="badge bg-danger availability-badge">Not Available</span>
        @elseif(isset($isNew) && $isNew)
            <span class="badge bg-success availability-badge">New</span>
        @endif
        
        <!-- Favorite Button -->
        @auth
            <form action="{{ route('favorites.toggle', $car) }}" method="POST" class="favorite-form">
                @csrf
                <button type="submit" class="favorite-btn {{ Auth::user()->favorites()->where('car_id', $car->id)->exists() ? 'active' : '' }}">
                    <i class="bi {{ Auth::user()->favorites()->where('car_id', $car->id)->exists() ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                </button>
            </form>
        @endauth
        
        <!-- Car Image -->
        @php
            $primaryImage = $car->images->where('is_primary', true)->first() ?? $car->images->first();
        @endphp
        @if($primaryImage)
            <img src="{{ asset($primaryImage->image_path) }}" class="card-img-top car-card-img" alt="{{ $car->brand }} {{ $car->model }}">
        @elseif($car->image)
            <img src="{{ asset($car->image) }}" class="card-img-top car-card-img" alt="{{ $car->brand }} {{ $car->model }}">
        @else
            <div class="car-card-img bg-secondary d-flex align-items-center justify-content-center">
                <i class="bi bi-car-front display-1 text-white"></i>
            </div>
        @endif
        
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="badge badge-category">{{ $car->category }}</span>
                <div class="star-rating">
                    @php $avgRating = $car->reviews->avg('rating') ?? 0; @endphp
                    @for($i = 1; $i <= 5; $i++)
                        <i class="bi {{ $i <= round($avgRating) ? 'bi-star-fill' : 'bi-star' }}"></i>
                    @endfor
                    <small class="text-muted">({{ $car->reviews->count() }})</small>
                </div>
            </div>
            
            <h5 class="card-title mb-1">{{ $car->brand }} {{ $car->model }}</h5>
            @if($car->year)
                <small class="text-muted">{{ $car->year }}</small>
            @endif
            
            <div class="mt-3 d-flex justify-content-between align-items-center">
                <span class="price-tag">{{ number_format($car->price_per_day, 0) }} <span class="currency">TND</span>/day</span>
                <a href="{{ route('cars.show', $car) }}" class="btn btn-primary btn-sm">
                    View Details
                </a>
            </div>
        </div>
    </div>
</div>

