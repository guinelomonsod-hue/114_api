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
        Schema::create('t_customer', function (Blueprint $table) {
            $table->id();
            $table->string('cus_first_name');
            $table->string('cus_last_name');
            $table->string('cus_email')->unique();
            $table->string('cus_phone_number')->nullable();
            $table->string('cus_region');
            $table->string('cus_province');
            $table->string('cus_citymun');
            $table->string('cus_brgy');
            $table->string('cus_postal_code');
            $table->string('cus_country')->default('PHILIPPINES');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_customer');
    }
};
