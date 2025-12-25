<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display user dashboard
     */
    public function index()
    {
        $user = Auth::user();
        
        // Get user's rentals with car details
        $rentals = $user->rentals()
            ->with('car')
            ->orderBy('created_at', 'desc')
            ->get();

        // Get active rentals (currently rented)
        $activeRentals = $rentals->whereIn('status', ['pending', 'confirmed']);

        // Get user's favorites with car details
        $favorites = $user->favorites()
            ->with('car')
            ->get();

        // Get user's reviews with car details
        $reviews = $user->reviews()
            ->with('car')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('dashboard.index', compact('rentals', 'activeRentals', 'favorites', 'reviews'));
    }
}




