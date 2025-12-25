<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use Illuminate\Http\Request;

class RentalController extends Controller
{
    /**
     * Display all rentals for admin
     */
    public function index(Request $request)
    {
        $query = Rental::with(['user', 'car']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->filled('from_date')) {
            $query->where('start_date', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->where('end_date', '<=', $request->to_date);
        }

        $rentals = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        // Stats
        $totalRentals = Rental::count();
        $activeRentals = Rental::whereIn('status', ['pending', 'confirmed'])->count();
        $totalRevenue = Rental::where('status', 'completed')->sum('total_price');

        return view('admin.rentals.index', compact('rentals', 'totalRentals', 'activeRentals', 'totalRevenue'));
    }

    /**
     * Show rental details
     */
    public function show(Rental $rental)
    {
        $rental->load(['user', 'car.images', 'car.specification']);
        return view('admin.rentals.show', compact('rental'));
    }

    /**
     * Update rental status
     */
    public function updateStatus(Request $request, Rental $rental)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled',
        ]);

        $rental->update(['status' => $request->status]);

        return back()->with('success', 'Rental status updated successfully.');
    }
}




