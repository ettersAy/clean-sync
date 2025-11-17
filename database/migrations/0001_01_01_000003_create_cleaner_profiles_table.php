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
        Schema::create('cleaner_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->decimal('base_location_lat', 10, 8)->nullable();
            $table->decimal('base_location_lng', 11, 8)->nullable();
            $table->json('service_area_geo')->nullable();
            $table->json('availability')->nullable();
            $table->json('skills_tags')->nullable();
            $table->timestamps();

            $table->index('user_id');
            $table->index(['base_location_lat', 'base_location_lng'], 'cleaner_location_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cleaner_profiles');
    }
};
