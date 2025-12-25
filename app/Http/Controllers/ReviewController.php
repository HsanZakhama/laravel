<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * Store a new review
     */
    public function store(Request $request, Car $car)
    {
        // Server-side validation
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        // Check if user already reviewed this car
        $existing = Review::where('user_id', Auth::id())
            ->where('car_id', $car->id)
            ->exists();

        if ($existing) {
            return back()->with('error', 'You have already reviewed this car.');
        }

        Review::create([
            'user_id' => Auth::id(),
            'car_id' => $car->id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
        ]);

        return back()->with('success', 'Review submitted successfully!');
    }

    /**
     * Delete a review
     */
    public function destroy(Review $review)
    {
        // Authorization check
        if ($review->user_id !== Auth::id()) {
            abort(403);
        }

        $review->delete();

        return back()->with('success', 'Review deleted successfully.');
    }
}




