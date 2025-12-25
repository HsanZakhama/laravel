@extends('layouts.app')

@section('title', 'Admin - Manage Rentals')

@section('content')
<div class="container py-4">
    <h2 class="mb-4"><i class="bi bi-calendar-check me-2"></i>Manage Rentals</h2>
    
    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-0">Total Rentals</h6>
                            <h2 class="mb-0">{{ $totalRentals }}</h2>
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
                            <h2 class="mb-0">{{ $activeRentals }}</h2>
                        </div>
                        <i class="bi bi-calendar-check display-4 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card bg-warning text-dark">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-0">Total Revenue</h6>
                            <h2 class="mb-0">{{ number_format($totalRevenue, 0) }} TND</h2>
                        </div>
                        <i class="bi bi-cash-stack display-4 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('admin.rentals.index') }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">From Date</label>
                    <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">To Date</label>
                    <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                </div>
                <div class="col-md-3 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-funnel me-1"></i>Filter</button>
                    <a href="{{ route('admin.rentals.index') }}" class="btn btn-outline-secondary">Clear</a>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Rentals Table -->
    <div class="card">
        <div class="card-body">
            @if($rentals->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Customer</th>
                                <th>Car</th>
                                <th>Period</th>
                                <th>Duration</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rentals as $rental)
                                <tr>
                                    <td>{{ $rental->id }}</td>
                                    <td>
                                        <strong>{{ $rental->user->name }}</strong>
                                        <br><small class="text-muted">{{ $rental->user->email }}</small>
                                    </td>
                                    <td>
                                        <a href="{{ route('cars.show', $rental->car) }}" class="text-decoration-none">
                                            {{ $rental->car->brand }} {{ $rental->car->model }}
                                        </a>
                                    </td>
                                    <td>
                                        {{ $rental->start_date->format('d/m/Y') }}
                                        <br><small class="text-muted">to {{ $rental->end_date->format('d/m/Y') }}</small>
                                    </td>
                                    <td>{{ $rental->duration }} days</td>
                                    <td class="fw-bold">{{ number_format($rental->total_price, 0) }} TND</td>
                                    <td>
                                        @switch($rental->status)
                                            @case('pending')
                                                <span class="badge bg-warning text-dark">Pending</span>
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
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('admin.rentals.show', $rental) }}" class="btn btn-outline-info" title="View Details">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown" title="Change Status">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><h6 class="dropdown-header">Change Status</h6></li>
                                                @foreach(['pending', 'confirmed', 'completed', 'cancelled'] as $status)
                                                    <li>
                                                        <form action="{{ route('admin.rentals.updateStatus', $rental) }}" method="POST">
                                                            @csrf
                                                            @method('PATCH')
                                                            <input type="hidden" name="status" value="{{ $status }}">
                                                            <button type="submit" class="dropdown-item {{ $rental->status == $status ? 'active' : '' }}">
                                                                {{ ucfirst($status) }}
                                                            </button>
                                                        </form>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="d-flex justify-content-center mt-4">
                    {{ $rentals->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-calendar-x display-1 text-muted"></i>
                    <h5 class="mt-3">No rentals found</h5>
                    <p class="text-muted">No rentals match your filter criteria.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection




