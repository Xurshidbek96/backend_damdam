<?php

namespace Database\Factories;

use App\Models\Offer;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Cottage>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => rand(1,3),
            'region_id' => 2,
            'district_id' => 30,
            'address' => fake()->address(),
            'location' => '1132.445.55',
            'name_uz' => fake()->text(20),
            'name_ru' => fake()->text(20),
            'name_en' => fake()->text(20),
            'number_rooms' => rand(1, 10),
            'number_floors' => rand(1, 10),
            'number_beds' => rand(1, 10),
            'number_people' => rand(1, 10),
            'number_bathroom' => rand(1, 10),
            'number_pool' => rand(1, 10),
            'description_uz' => fake()->text(20),
            'description_ru' => fake()->text(20),
            'description_en' => fake()->text(20),
            'price' => rand(500000, 700000),
            'weekend_price' => rand(700000, 1000000),
            'owner' => fake()->name(),
            'phone' => fake()->phoneNumber(),
            'views' => rand(5, 1000),
            'statusTop' => rand(0, 1),
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (Product $product) {
            // Rastgele tekliflarni tanlang va Product bilan bog'lang
            $offerIds = Offer::inRandomOrder()->limit(3)->pluck('id')->toArray();
            $product->offers()->attach($offerIds);
        });
    }
}
