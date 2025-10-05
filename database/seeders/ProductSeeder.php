<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $product = Product::create([
            'category_id' => 3,
            'owner_id' => 2,
            'user_id' => 5,
            'region_id' => 2,
            'district_id' => 33,
            'address' => 'Andijon, Baliqchi t. Chinobod sh',
            'location_latitude' => '11111',
            'location_longitude' => '11111',
            'type_with_who' => 2,
            'name_uz' => 'Sano Med Service',
            'name_ru' => 'Sano Med Service',
            'name_en' => 'Sano Med Service',
            'description_uz' => 'the best',
            'description_ru' => 'the best',
            'description_en' => 'the best',
            'views' => 0,
            'statusTop' => 1,
        ]);

        $product->services()->attach([2,3,5]);
        $product->conditions()->attach([1,2,4,5]);

        $product = Product::create([
            'category_id' => 1,
            'owner_id' => 1,
            'user_id' => 6,
            'region_id' => 1,
            'district_id' => 16,
            'address' => 'Tashkent',
            'location_latitude' => '11111',
            'location_longitude' => '11111',
            'type_with_who' => 1,
            'name_uz' => 'AllMax',
            'name_ru' => 'AllMax',
            'name_en' => 'AllMax',
            'description_uz' => 'Dacha for persons',
            'description_ru' => 'Dacha for persons',
            'description_en' => 'Dacha for persons',
            'views' => 0,
            'statusTop' => 1,
            'c_number_rooms' => 8,
            'c_number_floors' => 2,
            'c_number_beds' => 14,
            'c_number_people' => 16,
            'c_number_bathroom' => 4,
            'c_number_pool' => 4,
            'c_price' => 900000,
            'c_weekend_price' => 1100000,
        ]);
        $product->offers()->attach([1, 2, 3, 5, 7, 8, 10, 11, 12, 13, 16, 18, 19, 20]);

        $product = Product::create([
            'category_id' => 1,
            'owner_id' => 2,
            'user_id' => 5,
            'region_id' => 1,
            'district_id' => 16,
            'address' => 'Tashkent',
            'location_latitude' => '11111',
            'location_longitude' => '11111',
            'type_with_who' => 2,
            'name_uz' => 'Best Dacha',
            'name_ru' => 'Best Dacha',
            'name_en' => 'Best Dacha',
            'description_uz' => 'UZBEK',
            'description_ru' => 'UZBEK',
            'description_en' => 'UZBEK',
            'views' => 0,
            'statusTop' => 0,
            'c_number_rooms' => 8,
            'c_number_floors' => 2,
            'c_number_beds' => 14,
            'c_number_people' => 16,
            'c_number_bathroom' => 4,
            'c_number_pool' => 4,
            'c_price' => 1300000,
            'c_weekend_price' => 1600000,
        ]);
        $product->offers()->attach([2, 3, 5, 7, 8, 10, 11, 12, 13, 16, 17, 18, 19, 20]);

        $product = Product::create([
            'category_id' => 2,
            'owner_id' => 3,
            'user_id' => 6,
            'region_id' => 2,
            'district_id' => 33,
            'address' => 'Toshkent',
            'location_latitude' => '11111',
            'location_longitude' => '11111',
            'type_with_who' => 3,
            'name_uz' => 'Picnik',
            'name_ru' => 'Picnik',
            'name_en' => 'Picnik',
            'description_uz' => 'Mountain',
            'description_ru' => 'Mountain',
            'description_en' => 'Mountain',
            'views' => 0,
            'statusTop' => 1,
        ]);

        $product->services()->attach([2,3,5]);
    }
}
