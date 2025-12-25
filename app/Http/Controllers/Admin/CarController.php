<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CarController extends Controller
{
    /**
     * Display admin dashboard with car list
     */
    public function index()
    {
        $cars = Car::withCount('rentals')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.cars.index', compact('cars'));
    }

    /**
     * Show form for creating a new car
     */
    public function create()
    {
        $categories = ['SUV', 'Sedan', 'Hatchback', 'Coupe', 'Convertible', 'Van', 'Truck'];
        return view('admin.cars.create', compact('categories'));
    }

    /**
     * Store a newly created car
     */
    public function store(Request $request)
    {
        // Server-side validation
        $validated = $request->validate([
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'category' => 'required|in:SUV,Sedan,Hatchback,Coupe,Convertible,Van,Truck',
            'price_per_day' => 'required|numeric|min:0',
            'availability' => 'nullable|boolean',
            'description' => 'nullable|string|max:2000',
            'year' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('cars', 'public');
        }

        // Handle availability checkbox
        $validated['availability'] = $request->has('availability');

        Car::create($validated);

        return redirect()->route('admin.cars.index')
            ->with('success', 'Car created successfully!');
    }

    /**
     * Show form for editing a car
     */
    public function edit(Car $car)
    {
        $categories = ['SUV', 'Sedan', 'Hatchback', 'Coupe', 'Convertible', 'Van', 'Truck'];
        return view('admin.cars.edit', compact('car', 'categories'));
    }

    /**
     * Update the specified car
     */
    public function update(Request $request, Car $car)
    {
        // Server-side validation
        $validated = $request->validate([
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'category' => 'required|in:SUV,Sedan,Hatchback,Coupe,Convertible,Van,Truck',
            'price_per_day' => 'required|numeric|min:0',
            'availability' => 'nullable|boolean',
            'description' => 'nullable|string|max:2000',
            'year' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($car->image) {
                Storage::disk('public')->delete($car->image);
            }
            $validated['image'] = $request->file('image')->store('cars', 'public');
        }

        $validated['availability'] = $request->has('availability');

        $car->update($validated);

        return redirect()->route('admin.cars.index')
            ->with('success', 'Car updated successfully!');
    }

    /**
     * Delete the specified car
     */
    public function destroy(Car $car)
    {
        // Delete image if exists
        if ($car->image) {
            Storage::disk('public')->delete($car->image);
        }

        $car->delete();

        return redirect()->route('admin.cars.index')
            ->with('success', 'Car deleted successfully!');
    }
}




