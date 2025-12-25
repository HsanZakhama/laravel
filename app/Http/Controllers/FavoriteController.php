<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Favorite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    /**
     * Toggle favorite status for a car
     */
    public function toggle(Car $car)
    {
        $userId = Auth::id();
        
        $favorite = Favorite::where('user_id', $userId)
            ->where('car_id', $car->id)
            ->first();

        if ($favorite) {
            $favorite->delete();
            $message = 'Removed from favorites.';
        } else {
            Favorite::create([
                'user_id' => $userId,
                'car_id' => $car->id,
            ]);
            $message = 'Added to favorites!';
        }

        return back()->with('success', $message);
    }
}




