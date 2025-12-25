@extends('layouts.app')

@section('title', 'Rent ' . $car->brand . ' ' . $car->model . ' - CarRent')

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('cars.show', $car) }}">{{ $car->brand }} {{ $car->model }}</a></li>
            <li class="breadcrumb-item active">Rent</li>
        </ol>
    </nav>
    
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="bi bi-calendar-check me-2"></i>Complete Your Booking</h4>
                </div>
                <div class="card-body">
                    <!-- Car Summary -->
                    <div class="d-flex align-items-center mb-4 pb-4 border-bottom">
                        @if($car->image)
                            <img src="{{ asset('storage/' . $car->image) }}" class="rounded" style="width: 150px; height: 100px; object-fit: cover;" alt="">
                        @else
                            <div class="bg-secondary rounded d-flex align-items-center justify-content-center" style="width: 150px; height: 100px;">
                                <i class="bi bi-car-front display-4 text-white"></i>
                            </div>
                        @endif
                        <div class="ms-4">
                            <h4 class="mb-1">{{ $car->brand }} {{ $car->model }}</h4>
                            <span class="badge badge-category">{{ $car->category }}</span>
                            <div class="mt-2">
                                <span class="price-tag">{{ number_format($car->price_per_day, 0) }} TND/day</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Booking Form -->
                    <form action="{{ route('rentals.store', $car) }}" method="POST" id="rentalForm">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-calendar-event me-1"></i>Start Date
                                </label>
                                <input type="date" name="start_date" class="form-control @error('start_date') is-invalid @enderror" 
                                       value="{{ old('start_date') }}" min="{{ date('Y-m-d') }}" required id="startDate">
                                @error('start_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-calendar-event me-1"></i>End Date
                                </label>
                                <input type="date" name="end_date" class="form-control @error('end_date') is-invalid @enderror" 
                                       value="{{ old('end_date') }}" min="{{ date('Y-m-d') }}" required id="endDate">
                                @error('end_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- Price Calculation -->
                        <div class="alert alert-info">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <strong>Rental Duration:</strong> <span id="duration">0</span> day(s)
                                </div>
                                <div class="col-md-6 text-md-end">
                                    <strong>Estimated Total:</strong> 
                                    <span class="price-tag" id="totalPrice">0 TND</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-accent btn-lg flex-grow-1">
                                <i class="bi bi-check-circle me-2"></i>Confirm Booking
                            </button>
                            <a href="{{ route('cars.show', $car) }}" class="btn btn-outline-secondary btn-lg">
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

@push('scripts')
<script>
    const pricePerDay = {{ $car->price_per_day }};
    const startDateInput = document.getElementById('startDate');
    const endDateInput = document.getElementById('endDate');
    const durationSpan = document.getElementById('duration');
    const totalPriceSpan = document.getElementById('totalPrice');
    
    function calculatePrice() {
        const startDate = new Date(startDateInput.value);
        const endDate = new Date(endDateInput.value);
        
        if (startDate && endDate && endDate >= startDate) {
            const diffTime = Math.abs(endDate - startDate);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
            const total = diffDays * pricePerDay;
            
            durationSpan.textContent = diffDays;
            totalPriceSpan.textContent = total.toFixed(0) + ' TND';
        } else {
            durationSpan.textContent = '0';
            totalPriceSpan.textContent = '0 TND';
        }
    }
    
    startDateInput.addEventListener('change', function() {
        endDateInput.min = this.value;
        calculatePrice();
    });
    
    endDateInput.addEventListener('change', calculatePrice);
</script>
@endpush

