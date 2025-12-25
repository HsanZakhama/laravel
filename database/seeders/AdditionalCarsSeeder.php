<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\CarImage;
use App\Models\CarSpecification;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class AdditionalCarsSeeder extends Seeder
{
    public function run()
    {
        $additionalCars = [
            [
                'car' => [
                    'brand' => 'Nissan',
                    'model' => 'Altima',
                    'category' => 'Sedan',
                    'price_per_day' => 160.00,
                    'availability' => true,
                    'year' => 2023,
                    'description' => 'Reliable and comfortable sedan with modern features and excellent fuel economy.',
                ],
                'specs' => [
                    'fuel_type' => 'Petrol',
                    'engine' => '2.5L 4-Cylinder',
                    'power' => '188 HP',
                    'drivetrain' => 'FWD',
                    'transmission' => 'CVT',
                    'seats' => 5,
                    'fuel_economy' => '7.8L/100km',
                ],
            ],
            [
                'car' => [
                    'brand' => 'Hyundai',
                    'model' => 'Tucson',
                    'category' => 'SUV',
                    'price_per_day' => 190.00,
                    'availability' => true,
                    'year' => 2023,
                    'description' => 'Stylish compact SUV with advanced safety features and comfortable interior.',
                ],
                'specs' => [
                    'fuel_type' => 'Petrol',
                    'engine' => '2.5L 4-Cylinder',
                    'power' => '187 HP',
                    'drivetrain' => 'AWD',
                    'transmission' => 'Automatic',
                    'seats' => 5,
                    'fuel_economy' => '8.1L/100km',
                ],
            ],
            [
                'car' => [
                    'brand' => 'Kia',
                    'model' => 'Sportage',
                    'category' => 'SUV',
                    'price_per_day' => 185.00,
                    'availability' => true,
                    'year' => 2023,
                    'description' => 'Modern SUV with bold design, premium features, and strong performance.',
                ],
                'specs' => [
                    'fuel_type' => 'Petrol',
                    'engine' => '2.0L Turbo 4-Cylinder',
                    'power' => '181 HP',
                    'drivetrain' => 'AWD',
                    'transmission' => 'Automatic',
                    'seats' => 5,
                    'fuel_economy' => '8.4L/100km',
                ],
            ],
        ];

        foreach ($additionalCars as $data) {
            // Create car
            $car = Car::create($data['car']);

            // Create specifications
            $data['specs']['car_id'] = $car->id;
            CarSpecification::create($data['specs']);

            echo "Added car: {$car->brand} {$car->model}\n";
        }
    }
}