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
        Schema::create('routes', function (Blueprint $table) {
            $table->uuid('route_id')->primary();
            $table->string('code');
            $table->string('name');
            $table->text('description')->nullable();
            $table->integer('distance_meters');
            $table->integer('estimated_time_minutes');
            $table->decimal('base_fare', 6, 2);
            $table->decimal('fare_per_km', 6, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('routes');
    }
};
