<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
    */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable();
            $table->foreignId('product_id');
            $table->double('full_price', 14, 2)->nullable() ;
            $table->time('arrival_time')->nullable();
            $table->time('time_to_leave')->nullable();
            $table->string('status')->nullable()->default('created');
            $table->integer('adminShow')->nullable()->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
    */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
