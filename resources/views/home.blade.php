@extends('layouts.app')

@section('title', 'Home - CarRent')

@section('content')
<!-- Hero Section -->
<div class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-3">Find Your Perfect Ride</h1>
                <p class="lead mb-4">Browse our extensive collection of premium vehicles for rent</p>
                
                <!-- Search Form -->
                <form action="{{ route('home') }}" method="GET" class="d-flex gap-2">
                    <input type="text" name="search" class="form-control form-control-lg" 
                           placeholder="Search by brand or model..." value="{{ request('search') }}">
                    <button type="submit" class="btn btn-accent btn-lg">
                        <i class="bi bi-search"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <div class="row">
        <!-- Filters Sidebar -->
        <div class="col-lg-3 mb-4">
            <div class="filter-section">
                <h5 class="mb-3"><i class="bi bi-funnel me-2"></i>Filters</h5>
                
                <form action="{{ route('home') }}" method="GET" id="filterForm">
                    @if(request('search'))
                        <input type="hidden" name="search" value="{{ request('search') }}">
                    @endif
                    
                    <!-- Brand Filter -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Brand</label>
                        <select name="brand" class="form-select" onchange="this.form.submit()">
                            <option value="">All Brands</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand }}" {{ request('brand') == $brand ? 'selected' : '' }}>
                                    {{ $brand }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Category Filter -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Category</label>
                        <select name="category" class="form-select" onchange="this.form.submit()">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                                    {{ $category }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Availability Filter -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Availability</label>
                        <select name="availability" class="form-select" onchange="this.form.submit()">
                            <option value="">All Cars</option>
                            <option value="available" {{ request('availability') == 'available' ? 'selected' : '' }}>
                                Available Only
                            </option>
                        </select>
                    </div>
                    
                    <!-- Price Range Filter -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Price Range ($/day)</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="number" name="min_price" class="form-control" 
                                       placeholder="Min" value="{{ request('min_price') }}" min="0">
                            </div>
                            <div class="col-6">
                                <input type="number" name="max_price" class="form-control" 
                                       placeholder="Max" value="{{ request('max_price') }}" min="0">
                            </div>
                        </div>
                        <input type="range" class="form-range mt-2" min="{{ $minPrice }}" max="{{ $maxPrice }}" 
                               value="{{ request('max_price', $maxPrice) }}" id="priceRange">
                        <small class="text-muted">Max: $<span id="priceValue">{{ request('max_price', $maxPrice) }}</span></small>
                    </div>
                    
                    <!-- Sort Options -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Sort By</label>
                        <select name="sort" class="form-select" onchange="this.form.submit()">
                            <option value="created_at" {{ request('sort') == 'created_at' ? 'selected' : '' }}>
                                Date Added
                            </option>
                            <option value="price" {{ request('sort') == 'price' ? 'selected' : '' }}>
                                Price
                            </option>
                            <option value="brand" {{ request('sort') == 'brand' ? 'selected' : '' }}>
                                Brand Name
                            </option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Order</label>
                        <select name="order" class="form-select" onchange="this.form.submit()">
                            <option value="desc" {{ request('order', 'desc') == 'desc' ? 'selected' : '' }}>
                                Descending
                            </option>
                            <option value="asc" {{ request('order') == 'asc' ? 'selected' : '' }}>
                                Ascending
                            </option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100 mb-2">
                        <i class="bi bi-funnel me-1"></i>Apply Filters
                    </button>
                    <a href="{{ route('home') }}" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-x-circle me-1"></i>Clear Filters
                    </a>
                </form>
            </div>
        </div>
        
        <!-- Cars Grid -->
        <div class="col-lg-9">
            <!-- New Cars Section -->
            @if($newCars->count() > 0 && !request()->hasAny(['search', 'brand', 'category', 'min_price', 'max_price']))
                <div class="mb-4">
                    <h4 class="mb-3"><i class="bi bi-stars text-warning me-2"></i>New Arrivals</h4>
                    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-3">
                        @foreach($newCars as $car)
                            @include('partials.car-card', ['car' => $car, 'isNew' => true])
                        @endforeach
                    </div>
                </div>
                <hr class="my-4">
            @endif
            
            <!-- Most Rented Section -->
            @if($mostRented->count() > 0 && !request()->hasAny(['search', 'brand', 'category', 'min_price', 'max_price']))
                <div class="mb-4">
                    <h4 class="mb-3"><i class="bi bi-fire text-danger me-2"></i>Most Popular</h4>
                    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-3">
                        @foreach($mostRented as $car)
                            @include('partials.car-card', ['car' => $car])
                        @endforeach
                    </div>
                </div>
                <hr class="my-4">
            @endif
            
            <!-- All Cars -->
            <h4 class="mb-3">
                <i class="bi bi-grid me-2"></i>
                @if(request()->hasAny(['search', 'brand', 'category']))
                    Search Results
                @else
                    All Cars
                @endif
                <span class="badge bg-secondary ms-2">{{ $cars->total() }}</span>
            </h4>
            
            @if($cars->count() > 0)
                <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
                    @foreach($cars as $car)
                        @include('partials.car-card', ['car' => $car])
                    @endforeach
                </div>
                
                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $cars->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-search display-1 text-muted"></i>
                    <h4 class="mt-3">No cars found</h4>
                    <p class="text-muted">Try adjusting your filters or search terms</p>
                    <a href="{{ route('home') }}" class="btn btn-primary">View All Cars</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Price range slider
    const priceRange = document.getElementById('priceRange');
    const priceValue = document.getElementById('priceValue');
    const maxPriceInput = document.querySelector('input[name="max_price"]');
    
    priceRange.addEventListener('input', function() {
        priceValue.textContent = this.value;
        maxPriceInput.value = this.value;
    });
    
    // Handle broken images - replace with placeholder
    document.querySelectorAll('.car-card-img').forEach(img => {
        if (img.tagName === 'IMG') {
            img.onerror = function() {
                const placeholder = document.createElement('div');
                placeholder.className = 'car-card-img bg-secondary d-flex align-items-center justify-content-center';
                placeholder.innerHTML = '<i class="bi bi-car-front display-1 text-white"></i>';
                this.parentNode.replaceChild(placeholder, this);
            };
            // Check if already broken
            if (img.complete && img.naturalHeight === 0) {
                img.onerror();
            }
        }
    });
</script>
@endpush

