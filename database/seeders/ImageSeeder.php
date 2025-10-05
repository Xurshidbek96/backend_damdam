<?php

namespace Database\Seeders;

use App\Models\Image;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ImageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Image::create([
            'product_id' => 1,
            'filename' => 'sanatoriya1.jpeg',
        ]);

        Image::create([
            'product_id' => 1,
            'filename' => 'sanatoriya2.jpeg',
        ]);

        Image::create([
            'product_id' => 2,
            'filename' => 'dacha1.jpeg',
        ]);

        Image::create([
            'product_id' => 2,
            'filename' => 'dacha1.jpeg',
        ]);

        Image::create([
            'product_id' => 3,
            'filename' => 'dacha2.jpeg',
        ]);

        Image::create([
            'product_id' => 3,
            'filename' => 'dacha1.jpeg',
        ]);

        Image::create([
            'product_id' => 4,
            'filename' => 'picnik1.jpeg',
        ]);

        Image::create([
            'product_id' => 4,
            'filename' => 'picnik2.jpeg',
        ]);

    }
}
