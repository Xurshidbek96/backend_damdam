<?php

namespace Database\Seeders;

use App\Models\Owner;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OwnerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Owner::create([
            'name' => 'Jamshid',
            'phone' => '998999099999',
        ]);

        Owner::create([
            'name' => 'Ali',
            'phone' => '998911001122',
        ]);

        Owner::create([
            'name' => 'Vali',
            'phone' => '998900009977',
        ]);

        Owner::create([
            'name' => 'Xondamir',
            'phone' => '998887077777',
        ]);

        Owner::create([
            'name' => 'Qosimjon',
            'phone' => '998889992222',
        ]);
    }
}
