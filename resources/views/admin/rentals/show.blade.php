@extends('layouts.app')

@section('title', 'Rental Details - Admin')

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.rentals.index') }}">Rentals</a></li>
            <li class="breadcrumb-item active">Rental #{{ $rental->id }}</li>
        </ol>
    </nav>
    
    <div class="row">
        <!-- Rental Info -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-receipt me-2"></i>Rental #{{ $rental->id }}</h5>
                    @switch($rental->status)
                        @case('pending')
                            <span class="badge bg-warning text-dark fs-6">Pending</span>
                            @break
                        @case('confirmed')
                            <span class="badge bg-success fs-6">Confirmed</span>
                            @break
                        @case('completed')
                            <span class="badge bg-info fs-6">Completed</span>
                            @break
                        @case('cancelled')
                            <span class="badge bg-secondary fs-6">Cancelled</span>
                            @break
                    @endswitch
                </div>
                <div class="card-body">
                    <!-- Period Info -->
                    <div class="row mb-4">
                        <div class="col-md-4 text-center border-end">
                            <h6 class="text-muted mb-1">Start Date</h6>
                            <h4 class="text-primary">{{ $rental->start_date->format('d M Y') }}</h4>
                        </div>
                        <div class="col-md-4 text-center border-end">
                            <h6 class="text-muted mb-1">End Date</h6>
                            <h4 class="text-primary">{{ $rental->end_date->format('d M Y') }}</h4>
                        </div>
                        <div class="col-md-4 text-center">
                            <h6 class="text-muted mb-1">Duration</h6>
                            <h4 class="text-primary">{{ $rental->duration }} days</h4>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <!-- Car Details -->
                    <h5 class="mb-3"><i class="bi bi-car-front me-2"></i>Car Details</h5>
                    <div class="d-flex align-items-center mb-4">
                        @php $carImg = $rental->car->images->where('is_primary', true)->first() ?? $rental->car->images->first(); @endphp
                        @if($carImg)
                            <img src="{{ asset($carImg->image_path) }}" class="rounded me-3" style="width: 150px; height: 100px; object-fit: cover;">
                        @else
                            <div class="bg-secondary rounded me-3 d-flex align-items-center justify-content-center" style="width: 150px; height: 100px;">
                                <i class="bi bi-car-front display-4 text-white"></i>
                            </div>
                        @endif
                        <div>
                            <h4 class="mb-1">{{ $rental->car->brand }} {{ $rental->car->model }}</h4>
                            <span class="badge badge-category">{{ $rental->car->category }}</span>
                            @if($rental->car->year)
                                <span class="text-muted ms-2">{{ $rental->car->year }}</span>
                            @endif
                            <p class="mb-0 mt-2">
                                <strong>Price per day:</strong> {{ number_format($rental->car->price_per_day, 0) }} TND
                            </p>
                        </div>
                    </div>
                    
                    @if($rental->car->specification)
                        <div class="row g-3 mb-4">
                            <div class="col-6 col-md-3">
                                <div class="border rounded p-2 text-center">
                                    <i class="bi bi-fuel-pump text-primary"></i>
                                    <small class="d-block text-muted">Fuel</small>
                                    <strong>{{ $rental->car->specification->fuel_type }}</strong>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="border rounded p-2 text-center">
                                    <i class="bi bi-lightning text-primary"></i>
                                    <small class="d-block text-muted">Power</small>
                                    <strong>{{ $rental->car->specification->power }}</strong>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="border rounded p-2 text-center">
                                    <i class="bi bi-gear-wide text-primary"></i>
                                    <small class="d-block text-muted">Transmission</small>
                                    <strong>{{ $rental->car->specification->transmission }}</strong>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="border rounded p-2 text-center">
                                    <i class="bi bi-people text-primary"></i>
                                    <small class="d-block text-muted">Seats</small>
                                    <strong>{{ $rental->car->specification->seats }}</strong>
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    <hr>
                    
                    <!-- Customer Details -->
                    <h5 class="mb-3"><i class="bi bi-person me-2"></i>Customer Details</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Name:</strong> {{ $rental->user->name }}</p>
                            <p><strong>Email:</strong> {{ $rental->user->email }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Member since:</strong> {{ $rental->user->created_at->format('d M Y') }}</p>
                            <p><strong>Total rentals:</strong> {{ $rental->user->rentals->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Price Summary -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-calculator me-2"></i>Price Summary</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Price per day</span>
                        <span>{{ number_format($rental->car->price_per_day, 0) }} TND</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Duration</span>
                        <span>{{ $rental->duration }} days</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <strong>Total</strong>
                        <strong class="text-primary fs-4">{{ number_format($rental->total_price, 0) }} TND</strong>
                    </div>
                </div>
            </div>
            
            <!-- Update Status -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-pencil me-2"></i>Update Status</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.rentals.updateStatus', $rental) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="mb-3">
                            <select name="status" class="form-select">
                                <option value="pending" {{ $rental->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="confirmed" {{ $rental->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                <option value="completed" {{ $rental->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ $rental->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-check-circle me-1"></i>Update Status
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Timeline -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Timeline</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex mb-3">
                        <div class="me-3">
                            <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                <i class="bi bi-plus text-white"></i>
                            </div>
                        </div>
                        <div>
                            <strong>Rental Created</strong>
                            <p class="text-muted mb-0 small">{{ $rental->created_at->format('d M Y, H:i') }}</p>
                        </div>
                    </div>
                    <div class="d-flex">
                        <div class="me-3">
                            <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                <i class="bi bi-pencil text-white"></i>
                            </div>
                        </div>
                        <div>
                            <strong>Last Updated</strong>
                            <p class="text-muted mb-0 small">{{ $rental->updated_at->format('d M Y, H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="mt-3">
        <a href="{{ route('admin.rentals.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back to Rentals
        </a>
        <a href="{{ route('cars.show', $rental->car) }}" class="btn btn-outline-primary">
            <i class="bi bi-car-front me-1"></i>View Car
        </a>
    </div>
</div>
@endsection




