<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //1
        $user = User::create([
            'name' => 'Super Admin',
            'phone' => '998912801774',
            'photo' => 'user.png',
            'status' =>'active' ,
            'email' => 'SuperAdmin@gmail.com',
            'password' => Hash::make('admin12345'),
        ]);
        $user->assignRole([1]);

        // 2
        $user = User::create([
            'name' => 'Admin',
            'phone' => '998999093331',
            'photo' => 'user.png',
            'status' =>'active' ,
            'email' => 'Admin@gmail.com',
            'password' => Hash::make('admin12345'),
        ]);
        $user->assignRole([2]);


        // 3
        $user = User::create([
            'name' => 'User1',
            'phone' => '998998887766',
            'photo' => 'user.png',
            'status' =>'active' ,
            'email' => 'User1@gmail.com',
            'password' => Hash::make('client12345'),
        ]);
        $user->assignRole([3]);

        // 4
        $user = User::create([
            'name' => 'User2',
            'phone' => '998999999999',
            'photo' => 'user.png',
            'status' =>'active' ,
            'email' => 'User2@gmail.com',
            'password' => Hash::make('client12345'),
        ]);
        $user->assignRole([3]);

        // 5
        $user = User::create([
            'name' => 'Owner1',
            'phone' => '998991111111',
            'photo' => 'user.png',
            'status' =>'active' ,
            'email' => 'owner1@gmail.com',
            'password' => Hash::make('owner12345'),
        ]);
        $user->assignRole([4]);

        // 6
        $user = User::create([
            'name' => 'Owner2',
            'phone' => '998501112233',
            'photo' => 'user.png',
            'status' =>'active' ,
            'email' => 'owner2@gmail.com',
            'password' => Hash::make('owner12345'),
        ]);
        $user->assignRole([4]);
    }
}
