<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::create([
            'name_uz' => 'Dacha',
            'name_ru' => 'коттедж',
            'name_en' => 'Cottage',
            'icon' => 'test-icon.png'
        ]);

        Category::create([
            'name_uz' => 'Piknik',
            'name_ru' => 'пикник',
            'name_en' => 'Picnic',
            'icon' => 'test-icon.png'
        ]);

        Category::create([
            'name_uz' => 'Sanatoriya',
            'name_ru' => 'Санаторий',
            'name_en' => 'Sanatorium',
            'icon' => 'test-icon.png'
        ]);
    }
}
