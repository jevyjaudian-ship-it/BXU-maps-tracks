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
        Schema::create('histories', function (Blueprint $table) {
           $table->uuid('history_id')->primary();
           $table->uuid('user_id');
           $table->uuid('route_id');
           $table->timestamp('searched_at');
           $table->string('from_location');
           $table->string('to_location');
           $table->boolean('used');
           $table->decimal('distance_travelled_km', 6, 2);
           $table->decimal('fare_paid', 6, 2);

    $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
    $table->foreign('route_id')->references('route_id')->on('routes')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('histories');
    }
};
