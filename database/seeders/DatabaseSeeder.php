<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->updateOrCreate([
            'email' => 'student@example.com',
        ], [
            'name' => 'Vadim Petruchik',
            'password' => 'password',
        ]);

        Car::query()->delete();

        Car::factory()->createMany([
            ['brand' => 'Toyota', 'model' => 'Camry', 'manufacture_year' => 2021, 'vin' => 'JTDBR32E520123456', 'registration_number' => 'A123BC', 'daily_price' => 4500, 'status' => 'available'],
            ['brand' => 'Hyundai', 'model' => 'Tucson', 'manufacture_year' => 2022, 'vin' => 'KMHJ3812ANU000002', 'registration_number' => 'H555YN', 'daily_price' => 5200, 'status' => 'service'],
            ['brand' => 'Kia', 'model' => 'Rio', 'manufacture_year' => 2019, 'vin' => 'XWEDE411AK000001', 'registration_number' => 'K321IA', 'daily_price' => 2400, 'status' => 'available'],
            ['brand' => 'BMW', 'model' => 'X5', 'manufacture_year' => 2020, 'vin' => 'WBAKS410900A12345', 'registration_number' => 'B777MW', 'daily_price' => 8900, 'status' => 'rented'],
            ['brand' => 'Volkswagen', 'model' => 'Polo', 'manufacture_year' => 2018, 'vin' => 'WVWZZZ6RZJU000003', 'registration_number' => 'P908LO', 'daily_price' => 2100, 'status' => 'available'],
        ]);
    }
}
