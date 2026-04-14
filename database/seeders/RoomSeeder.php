<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Room::create([
            'room_number' => '101',
            'type' => 'Single',
            'capacity' => 1,
            'price_per_night' => 100.00,
            'status' => 'available',
            'description' => 'Cozy single room with city view.',
        ]);

        \App\Models\Room::create([
            'room_number' => '102',
            'type' => 'Double',
            'capacity' => 2,
            'price_per_night' => 150.00,
            'status' => 'available',
            'description' => 'Spacious double room with balcony.',
        ]);

        \App\Models\Room::create([
            'room_number' => '201',
            'type' => 'Suite',
            'capacity' => 4,
            'price_per_night' => 300.00,
            'status' => 'available',
            'description' => 'Luxury suite with living area.',
        ]);

        \App\Models\Room::create([
            'room_number' => '202',
            'type' => 'Double',
            'capacity' => 2,
            'price_per_night' => 160.00,
            'status' => 'available',
            'description' => 'Comfortable double room.',
        ]);
    }
}
