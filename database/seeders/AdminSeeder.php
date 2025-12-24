<?php

// database/seeders/AdminSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin Breeze',
            'email' => 'admin@breezeproperty.com',
            'phone' => '081234567890',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Create Sample Users
        User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '081234567891',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'phone' => '081234567892',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);
    }
}

// database/seeders/PropertySeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Property;

class PropertySeeder extends Seeder
{
    public function run(): void
    {
        $properties = [
            [
                'title' => 'Luxury Villa Batu - Mountain View',
                'description' => 'Villa mewah dengan pemandangan gunung yang spektakuler. Dilengkapi dengan kolam renang infinity, taman luas, dan interior modern minimalis. Cocok untuk keluarga yang menginginkan suasana sejuk dan tenang.',
                'type' => 'villa',
                'status' => 'available',
                'price' => 3500000000,
                'location' => 'Batu, Malang',
                'address' => 'Jl. Raya Selecta No. 45, Batu, Malang',
                'bedrooms' => 5,
                'bathrooms' => 4,
                'land_size' => 500,
                'building_size' => 350,
                'facilities' => ['Swimming Pool', 'Garden', 'Parking', 'Security 24/7', 'WiFi', 'Mountain View'],
                'is_featured' => true,
            ],
            [
                'title' => 'Modern Apartment Malang City Center',
                'description' => 'Apartemen modern di pusat kota Malang dengan akses mudah ke berbagai fasilitas. Desain interior minimalis dengan view kota yang menakjubkan. Dilengkapi dengan fasilitas lengkap dan keamanan 24 jam.',
                'type' => 'apartment',
                'status' => 'available',
                'price' => 850000000,
                'location' => 'Malang',
                'address' => 'Jl. Ijen No. 100, Malang',
                'bedrooms' => 2,
                'bathrooms' => 2,
                'land_size' => 0,
                'building_size' => 75,
                'facilities' => ['Gym', 'Parking', 'Security 24/7', 'WiFi', 'Air Conditioning', 'City View'],
                'is_featured' => true,
            ],
            [
                'title' => 'Exclusive Townhouse Singosari',
                'description' => 'Townhouse eksklusif di area berkembang Singosari. Lingkungan asri dan tenang, cocok untuk keluarga. Dekat dengan sekolah internasional dan pusat perbelanjaan modern.',
                'type' => 'townhouse',
                'status' => 'available',
                'price' => 1800000000,
                'location' => 'Singosari, Malang',
                'address' => 'Jl. Raya Singosari No. 78, Singosari, Malang',
                'bedrooms' => 4,
                'bathrooms' => 3,
                'land_size' => 200,
                'building_size' => 180,
                'facilities' => ['Garden', 'Parking', 'Security 24/7', 'WiFi', 'Balcony'],
                'is_featured' => true,
            ],
            [
                'title' => 'Tropical House Lawang',
                'description' => 'Rumah bergaya tropical dengan taman yang indah dan udara sejuk khas Lawang. Desain unik dengan banyak ventilasi alami. Lokasi strategis dekat dengan wisata Coban Rondo.',
                'type' => 'house',
                'status' => 'available',
                'price' => 2200000000,
                'location' => 'Lawang, Malang',
                'address' => 'Jl. Raya Lawang No. 123, Lawang, Malang',
                'bedrooms' => 4,
                'bathrooms' => 3,
                'land_size' => 350,
                'building_size' => 220,
                'facilities' => ['Garden', 'Parking', 'Security 24/7', 'WiFi', 'Gazebo'],
                'is_featured' => false,
            ],
            [
                'title' => 'Minimalist House Sumbersari',
                'description' => 'Rumah minimalis modern dengan konsep open space. Interior clean dan fungsional. Lokasi dekat kampus Universitas Brawijaya, cocok untuk keluarga atau investasi kost.',
                'type' => 'house',
                'status' => 'available',
                'price' => 1500000000,
                'location' => 'Sumbersari, Malang',
                'address' => 'Jl. Veteran No. 56, Sumbersari, Malang',
                'bedrooms' => 3,
                'bathrooms' => 2,
                'land_size' => 150,
                'building_size' => 120,
                'facilities' => ['Parking', 'Security 24/7', 'WiFi', 'Air Conditioning'],
                'is_featured' => false,
            ],
            [
                'title' => 'Prime Land Investment Tlogomas',
                'description' => 'Tanah strategis untuk investasi di area berkembang Tlogomas. Cocok untuk pembangunan perumahan atau komersial. Akses jalan lebar dan dekat dengan jalan utama.',
                'type' => 'land',
                'status' => 'available',
                'price' => 2500000000,
                'location' => 'Tlogomas, Malang',
                'address' => 'Jl. Raya Tlogomas KM 3, Malang',
                'bedrooms' => 0,
                'bathrooms' => 0,
                'land_size' => 1000,
                'building_size' => 0,
                'facilities' => [],
                'is_featured' => false,
            ],
            [
                'title' => 'Luxury Villa with Pool Songgoriti',
                'description' => 'Villa mewah dengan kolam renang pribadi di area wisata Songgoriti. Pemandangan alam yang indah dan udara sejuk pegunungan. Dilengkapi hot water, kitchen set modern, dan furniture premium.',
                'type' => 'villa',
                'status' => 'available',
                'price' => 4200000000,
                'location' => 'Songgoriti, Batu',
                'address' => 'Jl. Raya Songgoriti No. 88, Batu',
                'bedrooms' => 6,
                'bathrooms' => 5,
                'land_size' => 600,
                'building_size' => 400,
                'facilities' => ['Swimming Pool', 'Garden', 'Parking', 'Security 24/7', 'WiFi', 'Mountain View', 'Jacuzzi'],
                'is_featured' => true,
            ],
            [
                'title' => 'Smart Apartment Dinoyo',
                'description' => 'Apartemen smart living dengan teknologi IoT. Kontrol lighting, AC, dan security melalui smartphone. Lokasi strategis dekat kampus dan pusat kuliner Dinoyo.',
                'type' => 'apartment',
                'status' => 'available',
                'price' => 650000000,
                'location' => 'Dinoyo, Malang',
                'address' => 'Jl. MT Haryono No. 200, Dinoyo, Malang',
                'bedrooms' => 2,
                'bathrooms' => 1,
                'land_size' => 0,
                'building_size' => 55,
                'facilities' => ['Gym', 'Parking', 'Security 24/7', 'WiFi', 'Air Conditioning', 'Smart Home'],
                'is_featured' => false,
            ],
        ];

        foreach ($properties as $property) {
            Property::create($property);
        }
    }
}

// database/seeders/DatabaseSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            PropertySeeder::class,
        ]);
    }
}

// Run seeders with command:
// php artisan db:seed
