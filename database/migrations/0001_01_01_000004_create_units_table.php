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
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->string('name');
            $table->string('full_address');
            $table->string('unit_code');
            $table->json('photos')->nullable();
            $table->decimal('default_rate', 10, 2);
            $table->integer('typical_duration_minutes')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('active_flag')->default(true);
            $table->timestamps();

            $table->unique(['owner_id', 'unit_code']);
            $table->index('active_flag');
            $table->index('owner_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};
