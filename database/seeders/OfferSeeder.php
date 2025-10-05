<?php

namespace Database\Seeders;

use App\Models\Condition;
use App\Models\Offer;
use App\Models\Service;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OfferSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Offer 1
        Offer::create([
            'name_uz' => 'Televizor LCD',
            'name_ru' => 'Televizor LCD',
            'name_en' => 'Televizor LCD',
            'icon' => 'test-icon.png'
        ]);

        // Offer 2
        Offer::create([
            'name_uz' => 'Conditioner',
            'name_ru' => 'Conditioner',
            'name_en' => 'Conditioner',
            'icon' => 'test-icon.png'
        ]);

        // Offer 3
        Offer::create([
            'name_uz' => 'Muzlatgich',
            'name_ru' => 'Muzlatgich',
            'name_en' => 'Muzlatgich',
            'icon' => 'test-icon.png'
        ]);

        // Offer 4
        Offer::create([
            'name_uz' => 'Billiard',
            'name_ru' => 'Billiard',
            'name_en' => 'Billiard',
            'icon' => 'test-icon.png'
        ]);

        // Offer 5
        Offer::create([
            'name_uz' => 'Garaj',
            'name_ru' => 'Garaj',
            'name_en' => 'Garaj',
            'icon' => 'test-icon.png'
        ]);

        // Offer 6
        Offer::create([
            'name_uz' => 'Hammom',
            'name_ru' => 'Hammom',
            'name_en' => 'Hammom',
            'icon' => 'test-icon.png'
        ]);

        // Offer 7
        Offer::create([
            'name_uz' => 'Stol tennis',
            'name_ru' => 'Stol tennis',
            'name_en' => 'Stol tennis',
            'icon' => 'test-icon.png'
        ]);

        // Offer 8
        Offer::create([
            'name_uz' => 'Yozgi oshxona',
            'name_ru' => 'Yozgi oshxona',
            'name_en' => 'Yozgi oshxona',
            'icon' => 'test-icon.png'
        ]);

        // Offer 9
        Offer::create([
            'name_uz' => 'PlayStation',
            'name_ru' => 'PlayStation',
            'name_en' => 'PlayStation',
            'icon' => 'test-icon.png'
        ]);

        // Offer 10
        Offer::create([
            'name_uz' => 'Kinoteatr',
            'name_ru' => 'Kinoteatr',
            'name_en' => 'Kinoteatr',
            'icon' => 'test-icon.png'
        ]);

        // Offer 11
        Offer::create([
            'name_uz' => 'Bowling',
            'name_ru' => 'Bowling',
            'name_en' => 'Bowling',
            'icon' => 'test-icon.png'
        ]);

        // Offer 12
        Offer::create([
            'name_uz' => 'Yozgi basseyn',
            'name_ru' => 'Yozgi basseyn',
            'name_en' => 'Yozgi basseyn',
            'icon' => 'test-icon.png'
        ]);

        // Offer 13
        Offer::create([
            'name_uz' => 'Sauna',
            'name_ru' => 'Sauna',
            'name_en' => 'Sauna',
            'icon' => 'test-icon.png'
        ]);

        // Offer 14
        Offer::create([
            'name_uz' => 'Qishki basseyn',
            'name_ru' => 'Qishki basseyn',
            'name_en' => 'Qishki basseyn',
            'icon' => 'test-icon.png'
        ]);

        // Offer 15
        Offer::create([
            'name_uz' => 'Mangal',
            'name_ru' => 'Mangal',
            'name_en' => 'Mangal',
            'icon' => 'test-icon.png'
        ]);

        // Offer 16
        Offer::create([
            'name_uz' => 'Tapchan',
            'name_ru' => 'Tapchan',
            'name_en' => 'Tapchan',
            'icon' => 'test-icon.png'
        ]);

        // Offer 17
        Offer::create([
            'name_uz' => 'Issiq suv',
            'name_ru' => 'Issiq suv',
            'name_en' => 'Issiq suv',
            'icon' => 'test-icon.png'
        ]);

        // Offer 18
        Offer::create([
            'name_uz' => 'Wi fi',
            'name_ru' => 'Wi fi',
            'name_en' => 'Wi fi',
            'icon' => 'test-icon.png'
        ]);

        // Offer 19
        Offer::create([
            'name_uz' => 'Kamin',
            'name_ru' => 'Kamin',
            'name_en' => 'Kamin',
            'icon' => 'test-icon.png'
        ]);

        // Offer 20
        Offer::create([
            'name_uz' => 'Bolalar maydonchasi',
            'name_ru' => 'Bolalar maydonchasi',
            'name_en' => 'Bolalar maydonchasi',
            'icon' => 'test-icon.png'
        ]);

        // Offer 21
        Offer::create([
            'name_uz' => 'Karaoke',
            'name_ru' => 'Karaoke',
            'name_en' => 'Karaoke',
            'icon' => 'test-icon.png'
        ]);

        // Offer 22
        Offer::create([
            'name_uz' => 'Mini stadion',
            'name_ru' => 'Mini stadion',
            'name_en' => 'Mini stadion',
            'icon' => 'test-icon.png'
        ]);

        // Service 1
        Service::create([
            'name_uz' => 'Smart TV',
            'name_ru' => 'Smart TV',
            'name_en' => 'Smart TV',
            'description_uz' => 'Smart TV',
            'description_ru' => 'Smart TV',
            'description_en' => 'Smart TV',
            'icon' => 'test-icon.png'
        ]);

        // Service 2
        Service::create([
            'name_uz' => 'Conditioner',
            'name_ru' => 'Conditioner',
            'name_en' => 'Conditioner',
            'description_uz' => 'Conditioner',
            'description_ru' => 'Conditioner',
            'description_en' => 'Conditioner',
            'icon' => 'test-icon.png'
        ]);

        // Service 3
        Service::create([
            'name_uz' => 'Muzlatgich',
            'name_ru' => 'Muzlatgich',
            'name_en' => 'Muzlatgich',
            'description_uz' => 'Muzlatgich',
            'description_ru' => 'Muzlatgich',
            'description_en' => 'Muzlatgich',
            'icon' => 'test-icon.png'
        ]);

        // Service 4
        Service::create([
            'name_uz' => 'Fitnes',
            'name_ru' => 'Fitnes',
            'name_en' => 'Fitnes',
            'description_uz' => 'Fitnes',
            'description_ru' => 'Fitnes',
            'description_en' => 'Fitnes',
            'icon' => 'test-icon.png'
        ]);

        // Service 5
        Service::create([
            'name_uz' => 'Garaj',
            'name_ru' => 'Garaj',
            'name_en' => 'Garaj',
            'description_uz' => 'Garaj',
            'description_ru' => 'Garaj',
            'description_en' => 'Garaj',
            'icon' => 'test-icon.png'
        ]);

        // Condition 1
        Condition::create([
            'name_uz' => 'Televizor LCD',
            'name_ru' => 'Televizor LCD',
            'name_en' => 'Televizor LCD',
            'icon' => 'test-icon.png'
        ]);

        // Condition 2
        Condition::create([
            'name_uz' => 'Conditioner',
            'name_ru' => 'Conditioner',
            'name_en' => 'Conditioner',
            'icon' => 'test-icon.png'
        ]);

        // Condition 3
        Condition::create([
            'name_uz' => 'Muzlatgich',
            'name_ru' => 'Muzlatgich',
            'name_en' => 'Muzlatgich',
            'icon' => 'test-icon.png'
        ]);

        // Condition 4
        Condition::create([
            'name_uz' => 'Billiard',
            'name_ru' => 'Billiard',
            'name_en' => 'Billiard',
            'icon' => 'test-icon.png'
        ]);

        // Condition 5
        Condition::create([
            'name_uz' => 'Garaj',
            'name_ru' => 'Garaj',
            'name_en' => 'Garaj',
            'icon' => 'test-icon.png'
        ]);
    }
}
