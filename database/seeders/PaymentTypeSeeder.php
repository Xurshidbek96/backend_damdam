<?php

namespace Database\Seeders;

use App\Models\PaymentType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PaymentTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PaymentType::create([
            'title' => 'CLICK',
            'code' => 'click',
        ]) ;

        PaymentType::create([
            'title' => 'Payme',
            'code' => 'payme',
        ]) ;

        PaymentType::create([
            'title' => 'Cash',
            'code' => 'cash',
        ]) ;

        PaymentType::create([
            'title' => 'Transfer',
            'code' => 'transfer',
        ]) ;

        PaymentType::create([
            'title' => 'Free',
            'code' => 'free',
        ]) ;

        PaymentType::create([
            'title' => 'Debt',
            'code' => 'debt',
        ]) ;
    }
}
