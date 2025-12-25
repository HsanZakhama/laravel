@extends('layouts.app')

@section('title', 'Dashboard - CarRent')

@section('content')
<div class="container py-4">
    <h2 class="mb-4"><i class="bi bi-speedometer2 me-2"></i>My Dashboard</h2>
    
    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-0">Total Rentals</h6>
                            <h2 class="mb-0">{{ $rentals->count() }}</h2>
                        </div>
                        <i class="bi bi-car-front display-4 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-0">Active Rentals</h6>
                            <h2 class="mb-0">{{ $activeRentals->count() }}</h2>
                        </div>
                        <i class="bi bi-calendar-check display-4 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-0">Favorites</h6>
                            <h2 class="mb-0">{{ $favorites->count() }}</h2>
                        </div>
                        <i class="bi bi-heart display-4 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Tabs -->
    <ul class="nav nav-tabs" id="dashboardTabs" role="tablist">
        <li class="nav-item">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#rentals">
                <i class="bi bi-car-front me-1"></i>My Rentals
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#favorites">
                <i class="bi bi-heart me-1"></i>Favorites
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#reviews">
                <i class="bi bi-chat-quote me-1"></i>My Reviews
            </button>
        </li>
    </ul>
    
    <div class="tab-content bg-white rounded-bottom border border-top-0 p-4">
        <!-- Rentals Tab -->
        <div class="tab-pane fade show active" id="rentals">
            @if($rentals->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Car</th>
                                <th>Dates</th>
                                <th>Duration</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rentals as $rental)
                                <tr>
                                    <td>
                                        <a href="{{ route('cars.show', $rental->car) }}" class="text-decoration-none">
                                            <strong>{{ $rental->car->brand }} {{ $rental->car->model }}</strong>
                                        </a>
                                    </td>
                                    <td>
                                        {{ $rental->start_date->format('M d, Y') }} - {{ $rental->end_date->format('M d, Y') }}
                                    </td>
                                    <td>{{ $rental->duration }} days</td>
                                    <td class="fw-bold">{{ number_format($rental->total_price, 0) }} TND</td>
                                    <td>
                                        @switch($rental->status)
                                            @case('pending')
                                                <span class="badge bg-warning">Pending</span>
                                                @break
                                            @case('confirmed')
                                                <span class="badge bg-success">Confirmed</span>
                                                @break
                                            @case('completed')
                                                <span class="badge bg-info">Completed</span>
                                                @break
                                            @case('cancelled')
                                                <span class="badge bg-secondary">Cancelled</span>
                                                @break
                                        @endswitch
                                    </td>
                                    <td>
                                        @if(in_array($rental->status, ['pending', 'confirmed']))
                                            <form action="{{ route('rentals.cancel', $rental) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Cancel this rental?')">
                                                    <i class="bi bi-x-circle"></i> Cancel
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-car-front display-1 text-muted"></i>
                    <h5 class="mt-3">No rentals yet</h5>
                    <p class="text-muted">Start exploring our cars and make your first rental!</p>
                    <a href="{{ route('home') }}" class="btn btn-primary">Browse Cars</a>
                </div>
            @endif
        </div>
        
        <!-- Favorites Tab -->
        <div class="tab-pane fade" id="favorites">
            @if($favorites->count() > 0)
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                    @foreach($favorites as $favorite)
                        <div class="col">
                            <div class="card h-100">
                                @php $favImg = $favorite->car->images->where('is_primary', true)->first() ?? $favorite->car->images->first(); @endphp
                            @if($favImg)
                                    <img src="{{ asset($favImg->image_path) }}" class="card-img-top" style="height: 150px; object-fit: cover;">
                            @elseif($favorite->car->image)
                                    <img src="{{ asset($favorite->car->image) }}" class="card-img-top" style="height: 150px; object-fit: cover;">
                                @else
                                    <div class="bg-secondary d-flex align-items-center justify-content-center" style="height: 150px;">
                                        <i class="bi bi-car-front display-4 text-white"></i>
                                    </div>
                                @endif
                                <div class="card-body">
                                    <h5 class="card-title">{{ $favorite->car->brand }} {{ $favorite->car->model }}</h5>
                                    <p class="price-tag">{{ number_format($favorite->car->price_per_day, 0) }} TND/day</p>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('cars.show', $favorite->car) }}" class="btn btn-primary btn-sm flex-grow-1">View</a>
                                        <form action="{{ route('favorites.toggle', $favorite->car) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                                <i class="bi bi-heart-fill"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-heart display-1 text-muted"></i>
                    <h5 class="mt-3">No favorites yet</h5>
                    <p class="text-muted">Add cars to your favorites to find them easily later!</p>
                    <a href="{{ route('home') }}" class="btn btn-primary">Browse Cars</a>
                </div>
            @endif
        </div>
        
        <!-- Reviews Tab -->
        <div class="tab-pane fade" id="reviews">
            @if($reviews->count() > 0)
                @foreach($reviews as $review)
                    <div class="d-flex mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                        @php $revImg = $review->car->images->where('is_primary', true)->first() ?? $review->car->images->first(); @endphp
                        @if($revImg)
                            <img src="{{ asset($revImg->image_path) }}" class="rounded" style="width: 100px; height: 70px; object-fit: cover;">
                        @elseif($review->car->image)
                            <img src="{{ asset($review->car->image) }}" class="rounded" style="width: 100px; height: 70px; object-fit: cover;">
                        @else
                            <div class="bg-secondary rounded d-flex align-items-center justify-content-center" style="width: 100px; height: 70px;">
                                <i class="bi bi-car-front text-white"></i>
                            </div>
                        @endif
                        <div class="ms-3 flex-grow-1">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="mb-0">
                                        <a href="{{ route('cars.show', $review->car) }}" class="text-decoration-none">
                                            {{ $review->car->brand }} {{ $review->car->model }}
                                        </a>
                                    </h6>
                                    <div class="star-rating small">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                        @endfor
                                    </div>
                                </div>
                                <div>
                                    <small class="text-muted">{{ $review->created_at->diffForHumans() }}</small>
                                    <form action="{{ route('reviews.destroy', $review) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-link btn-sm text-danger p-0 ms-2" onclick="return confirm('Delete this review?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            @if($review->comment)
                                <p class="mb-0 mt-2 text-muted">{{ $review->comment }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            @else
                <div class="text-center py-5">
                    <i class="bi bi-chat-quote display-1 text-muted"></i>
                    <h5 class="mt-3">No reviews yet</h5>
                    <p class="text-muted">Share your experience by reviewing cars you've rented!</p>
                    <a href="{{ route('home') }}" class="btn btn-primary">Browse Cars</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

