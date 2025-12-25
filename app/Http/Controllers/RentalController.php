<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RentalController extends Controller
{
    /**
     * Show rental form
     */
    public function create(Car $car)
    {
        if (!$car->availability) {
            return redirect()->route('cars.show', $car)
                ->with('error', 'This car is not available for rental.');
        }

        return view('rentals.create', compact('car'));
    }

    /**
     * Store a new rental
     */
    public function store(Request $request, Car $car)
    {
        // Server-side validation
        $validated = $request->validate([
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        // Check car availability
        if (!$car->availability) {
            return back()->with('error', 'This car is no longer available.');
        }

        // Check for overlapping rentals
        $overlapping = Rental::where('car_id', $car->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->where(function ($query) use ($validated) {
                $query->whereBetween('start_date', [$validated['start_date'], $validated['end_date']])
                    ->orWhereBetween('end_date', [$validated['start_date'], $validated['end_date']])
                    ->orWhere(function ($q) use ($validated) {
                        $q->where('start_date', '<=', $validated['start_date'])
                          ->where('end_date', '>=', $validated['end_date']);
                    });
            })
            ->exists();

        if ($overlapping) {
            return back()->with('error', 'This car is already booked for the selected dates.');
        }

        // Calculate total price
        $startDate = \Carbon\Carbon::parse($validated['start_date']);
        $endDate = \Carbon\Carbon::parse($validated['end_date']);
        $days = $startDate->diffInDays($endDate) + 1;
        $totalPrice = $days * $car->price_per_day;

        // Create rental
        Rental::create([
            'user_id' => Auth::id(),
            'car_id' => $car->id,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'total_price' => $totalPrice,
            'status' => 'pending',
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Rental request submitted successfully!');
    }

    /**
     * Cancel a rental
     */
    public function cancel(Rental $rental)
    {
        // Authorization check
        if ($rental->user_id !== Auth::id()) {
            abort(403);
        }

        if (!in_array($rental->status, ['pending', 'confirmed'])) {
            return back()->with('error', 'This rental cannot be cancelled.');
        }

        $rental->update(['status' => 'cancelled']);

        return back()->with('success', 'Rental cancelled successfully.');
    }
}




