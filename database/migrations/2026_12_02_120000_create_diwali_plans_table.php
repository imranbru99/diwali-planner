<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('diwali_plans', function (Blueprint $table) {
            $table->id();
            $table->string('house_name');
            $table->dateTime('puja_on')->nullable();
            $table->unsignedInteger('lamp_count')->default(0);
            $table->string('guests');
            $table->boolean('rangoli')->default(false);
            $table->string('sweets');
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('diwali_plans');
    }
};
