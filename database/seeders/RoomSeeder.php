<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\RoomImage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        Room::create([
            'product_id' => 1,
            'type' => 2,
            'rooms_count' => 5,
            'how_many_people' => 2,
            'one_person_price' => 150000
        ]);

        Room::create([
            'product_id' => 1,
            'type' => 3,
            'rooms_count' => 2,
            'how_many_people' => 4,
            'one_person_price' => 120000
        ]);

        RoomImage::create([
            'room_id' => 1,
            'filename' => 'sanatoriya1.jpeg',
        ]);

        RoomImage::create([
            'room_id' => 1,
            'filename' => 'sanatoriya2.jpeg',
        ]);

        RoomImage::create([
            'room_id' => 2,
            'filename' => 'sanatoriya1.jpeg',
        ]);

        RoomImage::create([
            'room_id' => 2,
            'filename' => 'sanatoriya2.jpeg',
        ]);

    }
}
