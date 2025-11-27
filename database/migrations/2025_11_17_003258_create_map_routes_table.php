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
        Schema::create('map_routes', function (Blueprint $table) {
            $table->uuid('map_route_id')->primary();
            $table->uuid('map_id');
            $table->uuid('route_id');
            $table->integer('display_order');
            $table->jsonb('polyline_geojson')->nullable();

            $table->foreign('map_id')->references('map_id')->on('maps')->onDelete('cascade');
           $table->foreign('route_id')->references('route_id')->on('routes')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('map_routes');
    }
};
