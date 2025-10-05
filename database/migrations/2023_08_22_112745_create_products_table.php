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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            // overall
            $table->foreignId('category_id')->constrained() ;
            $table->integer('owner_id')->nullable() ;
            $table->integer('user_id')->nullable() ;
            $table->integer('region_id')->nullable();
            $table->integer('district_id')->nullable();
            $table->integer('type_with_who')->nullable();
            $table->string('address')->nullable();
            $table->text('location_latitude')->nullable();
            $table->text('location_longitude')->nullable();
            $table->string('name_uz')->nullable();
            $table->string('name_ru')->nullable();
            $table->string('name_en')->nullable();
            $table->text('description_uz')->nullable();
            $table->text('description_ru')->nullable();
            $table->text('description_en')->nullable();
            $table->integer('views')->nullable();
            $table->integer('statusTop')->nullable();

            // for cottages columns
            $table->integer('c_number_rooms')->nullable();
            $table->integer('c_number_floors')->nullable();
            $table->integer('c_number_beds')->nullable();
            $table->integer('c_number_people')->nullable();
            $table->integer('c_number_bathroom')->nullable();
            $table->integer('c_number_pool')->nullable();
            $table->bigInteger('c_price')->nullable();
            $table->bigInteger('c_weekend_price')->nullable();

            $table->timestamp('created_at')->default(\DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(\DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP')) ;
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
