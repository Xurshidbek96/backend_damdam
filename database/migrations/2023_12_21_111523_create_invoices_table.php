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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id')->index();
            $table->integer('order_id')->index();
            $table->integer('product_id')->index();
            $table->integer('trans_id')->index()->nullable();
            $table->string('status')->index()->default('pending');
            $table->double('total_amount', 15, 2);
            $table->double('organization_fee', 15, 2);
            $table->double('service_charge', 15, 2);
            $table->string('phone')->nullable();
            $table->string('sms')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
