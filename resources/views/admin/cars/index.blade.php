@extends('layouts.app')

@section('title', 'Admin - Manage Cars')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-gear me-2"></i>Admin Dashboard - Manage Cars</h2>
        <a href="{{ route('admin.cars.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>Add New Car
        </a>
    </div>
    
    <div class="card">
        <div class="card-body">
            @if($cars->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Image</th>
                                <th>Brand</th>
                                <th>Model</th>
                                <th>Category</th>
                                <th>Price/Day</th>
                                <th>Availability</th>
                                <th>Rentals</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cars as $car)
                                <tr>
                                    <td>
                                        @if($car->image)
                                            <img src="{{ asset('storage/' . $car->image) }}" class="rounded" style="width: 60px; height: 40px; object-fit: cover;">
                                        @else
                                            <div class="bg-secondary rounded d-flex align-items-center justify-content-center" style="width: 60px; height: 40px;">
                                                <i class="bi bi-car-front text-white"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>{{ $car->brand }}</td>
                                    <td>{{ $car->model }}</td>
                                    <td><span class="badge badge-category">{{ $car->category }}</span></td>
                                    <td class="fw-bold">{{ number_format($car->price_per_day, 0) }} TND</td>
                                    <td>
                                        @if($car->availability)
                                            <span class="badge bg-success">Available</span>
                                        @else
                                            <span class="badge bg-danger">Not Available</span>
                                        @endif
                                    </td>
                                    <td>{{ $car->rentals_count }}</td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('cars.show', $car) }}" class="btn btn-outline-info" title="View">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.cars.edit', $car) }}" class="btn btn-outline-primary" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('admin.cars.destroy', $car) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this car?')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="d-flex justify-content-center mt-4">
                    {{ $cars->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-car-front display-1 text-muted"></i>
                    <h5 class="mt-3">No cars yet</h5>
                    <p class="text-muted">Start by adding your first car to the system.</p>
                    <a href="{{ route('admin.cars.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-1"></i>Add First Car
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

