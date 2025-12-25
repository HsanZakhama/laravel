<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CarController extends Controller
{
    /**
     * Display home page with car listings, filters, and search
     */
    public function index(Request $request)
    {
        $query = Car::query();

        // Search by brand or model
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('brand', 'like', "%{$search}%")
                  ->orWhere('model', 'like', "%{$search}%");
            });
        }

        // Filter by brand
        if ($request->filled('brand')) {
            $query->where('brand', $request->brand);
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filter by availability
        if ($request->filled('availability')) {
            $query->where('availability', $request->availability === 'available');
        }

        // Filter by price range
        if ($request->filled('min_price')) {
            $query->where('price_per_day', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price_per_day', '<=', $request->max_price);
        }

        // Sorting
        $sortBy = $request->get('sort', 'created_at');
        $sortOrder = $request->get('order', 'desc');
        
        switch ($sortBy) {
            case 'price':
                $query->orderBy('price_per_day', $sortOrder);
                break;
            case 'brand':
                $query->orderBy('brand', $sortOrder);
                break;
            case 'created_at':
            default:
                $query->orderBy('created_at', $sortOrder);
                break;
        }

        $cars = $query->with(['images', 'reviews'])->paginate(12)->withQueryString();

        // Get distinct brands and categories for filters
        $brands = Car::distinct()->pluck('brand');
        $categories = ['SUV', 'Sedan', 'Hatchback', 'Coupe', 'Convertible', 'Van', 'Truck'];

        // Get price range for slider
        $maxPrice = Car::max('price_per_day') ?? 500;
        $minPrice = Car::min('price_per_day') ?? 0;

        // Get new cars (added within last month)
        $newCars = Car::newCars()->available()->with(['images', 'reviews'])->take(4)->get();

        // Get most rented cars
        $mostRented = Car::mostRented()->with(['images', 'reviews'])->take(4)->get();

        return view('home', compact(
            'cars', 'brands', 'categories', 'maxPrice', 'minPrice', 'newCars', 'mostRented'
        ));
    }

    /**
     * Display car details page
     */
    public function show(Car $car)
    {
        $car->load(['reviews.user', 'rentals', 'images', 'specification']);
        
        $averageRating = $car->reviews->avg('rating') ?? 0;
        $reviewCount = $car->reviews->count();
        
        // Check if current user has favorited this car
        $isFavorited = false;
        if (Auth::check()) {
            $isFavorited = Auth::user()->favorites()->where('car_id', $car->id)->exists();
        }

        // Get similar cars (same category)
        $similarCars = Car::where('category', $car->category)
            ->where('id', '!=', $car->id)
            ->available()
            ->with('images')
            ->take(4)
            ->get();

        return view('cars.show', compact('car', 'averageRating', 'reviewCount', 'isFavorited', 'similarCars'));
    }
}

