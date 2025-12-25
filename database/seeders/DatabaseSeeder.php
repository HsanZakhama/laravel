<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\CarImage;
use App\Models\CarSpecification;
use App\Models\User;
use App\Models\Rental;
use App\Models\Review;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@carrent.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $user1 = User::create([
            'name' => 'Aziz Yaakoubi',
            'email' => 'aziz.yaakoubi@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        $user2 = User::create([
            'name' => 'Lamia Ayari',
            'email' => 'lamia.ayari@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        $carsData = [
            [
                'car' => [
                    'brand' => 'Toyota',
                    'model' => 'Camry',
                    'category' => 'Sedan',
                    'price_per_day' => 150.00,
                    'availability' => true,
                    'year' => 2023,
                    'description' => 'Comfortable and fuel-efficient sedan, perfect for city driving and long trips.',
                ],
                'specs' => [
                    'fuel_type' => 'Petrol',
                    'engine' => '2.5L 4-Cylinder',
                    'power' => '203 HP',
                    'drivetrain' => 'FWD',
                    'transmission' => 'Automatic',
                    'seats' => 5,
                    'fuel_economy' => '7.1L/100km',
                ],
                'images_folder' => 'toyota camry',
            ],
            [
                'car' => [
                    'brand' => 'Honda',
                    'model' => 'CR-V',
                    'category' => 'SUV',
                    'price_per_day' => 200.00,
                    'availability' => true,
                    'year' => 2023,
                    'description' => 'Spacious SUV with excellent safety features and modern technology.',
                ],
                'specs' => [
                    'fuel_type' => 'Hybrid',
                    'engine' => '2.0L 4-Cylinder Hybrid',
                    'power' => '204 HP',
                    'drivetrain' => 'AWD',
                    'transmission' => 'CVT',
                    'seats' => 5,
                    'fuel_economy' => '6.4L/100km',
                ],
                'images_folder' => 'Honda CR-V',
            ],
            [
                'car' => [
                    'brand' => 'BMW',
                    'model' => '3 Series',
                    'category' => 'Sedan',
                    'price_per_day' => 350.00,
                    'availability' => true,
                    'year' => 2022,
                    'description' => 'Luxury sedan with premium interior and powerful performance.',
                ],
                'specs' => [
                    'fuel_type' => 'Petrol',
                    'engine' => '2.0L Turbo 4-Cylinder',
                    'power' => '255 HP',
                    'drivetrain' => 'RWD',
                    'transmission' => 'Automatic',
                    'seats' => 5,
                    'fuel_economy' => '7.5L/100km',
                ],
                'images_folder' => 'BMW 3 series',
            ],
            [
                'car' => [
                    'brand' => 'Ford',
                    'model' => 'Mustang',
                    'category' => 'Coupe',
                    'price_per_day' => 400.00,
                    'availability' => true,
                    'year' => 2023,
                    'description' => 'Iconic American muscle car with thrilling performance.',
                ],
                'specs' => [
                    'fuel_type' => 'Petrol',
                    'engine' => '5.0L V8',
                    'power' => '450 HP',
                    'drivetrain' => 'RWD',
                    'transmission' => 'Manual',
                    'seats' => 4,
                    'fuel_economy' => '12.4L/100km',
                ],
                'images_folder' => 'ford mustang',
            ],
            [
                'car' => [
                    'brand' => 'Mercedes-Benz',
                    'model' => 'E-Class',
                    'category' => 'Sedan',
                    'price_per_day' => 450.00,
                    'availability' => true,
                    'year' => 2023,
                    'description' => 'Executive luxury sedan with cutting-edge technology.',
                ],
                'specs' => [
                    'fuel_type' => 'Petrol',
                    'engine' => '3.0L Turbo 6-Cylinder',
                    'power' => '362 HP',
                    'drivetrain' => 'AWD',
                    'transmission' => 'Automatic',
                    'seats' => 5,
                    'fuel_economy' => '8.9L/100km',
                ],
                'images_folder' => 'Mercedes-Benz E-Class',
            ],
            [
                'car' => [
                    'brand' => 'Jeep',
                    'model' => 'Wrangler',
                    'category' => 'SUV',
                    'price_per_day' => 280.00,
                    'availability' => true,
                    'year' => 2022,
                    'description' => 'Ultimate off-road vehicle for adventure seekers.',
                ],
                'specs' => [
                    'fuel_type' => 'Petrol',
                    'engine' => '3.6L V6',
                    'power' => '285 HP',
                    'drivetrain' => '4WD',
                    'transmission' => 'Automatic',
                    'seats' => 5,
                    'fuel_economy' => '11.2L/100km',
                ],
                'images_folder' => 'Jeep Wrangler',
            ],
            [
                'car' => [
                    'brand' => 'Volkswagen',
                    'model' => 'Golf GTI',
                    'category' => 'Hatchback',
                    'price_per_day' => 180.00,
                    'availability' => true,
                    'year' => 2023,
                    'description' => 'Sporty and efficient hatchback for urban mobility.',
                ],
                'specs' => [
                    'fuel_type' => 'Petrol',
                    'engine' => '2.0L Turbo 4-Cylinder',
                    'power' => '241 HP',
                    'drivetrain' => 'FWD',
                    'transmission' => 'Automatic',
                    'seats' => 5,
                    'fuel_economy' => '7.0L/100km',
                ],
                'images_folder' => 'Volkswagen Golf',
            ],
            [
                'car' => [
                    'brand' => 'Porsche',
                    'model' => '911',
                    'category' => 'Coupe',
                    'price_per_day' => 800.00,
                    'availability' => true,
                    'year' => 2023,
                    'description' => 'Legendary sports car with exceptional performance.',
                ],
                'specs' => [
                    'fuel_type' => 'Petrol',
                    'engine' => '3.0L Twin-Turbo Flat-6',
                    'power' => '379 HP',
                    'drivetrain' => 'RWD',
                    'transmission' => 'Automatic',
                    'seats' => 4,
                    'fuel_economy' => '9.4L/100km',
                ],
                'images_folder' => 'Porsche 911',
            ],
            [
                'car' => [
                    'brand' => 'Chevrolet',
                    'model' => 'Corvette',
                    'category' => 'Convertible',
                    'price_per_day' => 650.00,
                    'availability' => false,
                    'year' => 2023,
                    'description' => 'American supercar with stunning looks and power.',
                ],
                'specs' => [
                    'fuel_type' => 'Petrol',
                    'engine' => '6.2L V8',
                    'power' => '490 HP',
                    'drivetrain' => 'RWD',
                    'transmission' => 'Automatic',
                    'seats' => 2,
                    'fuel_economy' => '12.4L/100km',
                ],
                'images_folder' => 'Chevrolet Corvette',
            ],
            [
                'car' => [
                    'brand' => 'Toyota',
                    'model' => 'Sienna',
                    'category' => 'Van',
                    'price_per_day' => 250.00,
                    'availability' => true,
                    'year' => 2022,
                    'description' => 'Family-friendly minivan with hybrid efficiency.',
                ],
                'specs' => [
                    'fuel_type' => 'Hybrid',
                    'engine' => '2.5L 4-Cylinder Hybrid',
                    'power' => '245 HP',
                    'drivetrain' => 'AWD',
                    'transmission' => 'CVT',
                    'seats' => 8,
                    'fuel_economy' => '6.5L/100km',
                ],
                'images_folder' => 'toyota sienna',
            ],
            [
                'car' => [
                    'brand' => 'Ford',
                    'model' => 'F-150',
                    'category' => 'Truck',
                    'price_per_day' => 300.00,
                    'availability' => true,
                    'year' => 2023,
                    'description' => 'Best-selling truck with versatile capabilities.',
                ],
                'specs' => [
                    'fuel_type' => 'Petrol',
                    'engine' => '3.5L Twin-Turbo V6',
                    'power' => '400 HP',
                    'drivetrain' => '4WD',
                    'transmission' => 'Automatic',
                    'seats' => 6,
                    'fuel_economy' => '11.8L/100km',
                ],
                'images_folder' => 'ford F-150',
            ],
            [
                'car' => [
                    'brand' => 'Audi',
                    'model' => 'A4',
                    'category' => 'Sedan',
                    'price_per_day' => 320.00,
                    'availability' => true,
                    'year' => 2023,
                    'description' => 'Premium compact sedan with quattro all-wheel drive.',
                ],
                'specs' => [
                    'fuel_type' => 'Petrol',
                    'engine' => '2.0L Turbo 4-Cylinder',
                    'power' => '201 HP',
                    'drivetrain' => 'AWD',
                    'transmission' => 'Automatic',
                    'seats' => 5,
                    'fuel_economy' => '7.8L/100km',
                ],
                'images_folder' => 'audi A4',
            ],
        ];

        foreach ($carsData as $data) {
            // Create car
            $car = Car::create($data['car']);
            
            // Create specifications
            $data['specs']['car_id'] = $car->id;
            CarSpecification::create($data['specs']);
            
            // Add images from public folder
            $folderPath = public_path('images/cars/' . $data['images_folder']);
            if (File::exists($folderPath)) {
                $files = File::files($folderPath);
                $isFirst = true;
                
                foreach ($files as $file) {
                    $relativePath = 'images/cars/' . $data['images_folder'] . '/' . $file->getFilename();
                    
                    CarImage::create([
                        'car_id' => $car->id,
                        'image_path' => $relativePath,
                        'is_primary' => $isFirst,
                    ]);
                    
                    $isFirst = false;
                }
            }
        }

        // Create Sample Rentals
        Rental::create([
            'user_id' => $user1->id,
            'car_id' => 1,
            'start_date' => now()->addDays(1),
            'end_date' => now()->addDays(5),
            'total_price' => 750.00,
            'status' => 'confirmed',
        ]);

        Rental::create([
            'user_id' => $user2->id,
            'car_id' => 2,
            'start_date' => now()->subDays(10),
            'end_date' => now()->subDays(5),
            'total_price' => 1200.00,
            'status' => 'completed',
        ]);

        // Create Sample Reviews
        Review::create([
            'user_id' => $user1->id,
            'car_id' => 2,
            'rating' => 5,
            'comment' => 'Excellent SUV! Very comfortable and spacious. Highly recommended.',
        ]);

        Review::create([
            'user_id' => $user2->id,
            'car_id' => 1,
            'rating' => 4,
            'comment' => 'Great car for the price. Fuel efficient and reliable.',
        ]);

        Review::create([
            'user_id' => $user1->id,
            'car_id' => 4,
            'rating' => 5,
            'comment' => 'The Mustang was amazing! Powerful engine and great handling.',
        ]);
    }
}
