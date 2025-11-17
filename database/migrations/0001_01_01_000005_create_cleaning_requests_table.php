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
        Schema::create('cleaning_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained('units')->cascadeOnDelete();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->dateTime('requested_start');
            $table->dateTime('requested_end');
            $table->decimal('offered_amount', 10, 2);
            $table->string('currency')->default('USD');
            $table->text('instructions')->nullable();
            $table->json('tags')->nullable();
            $table->enum('status', ['open', 'assigned', 'completed', 'cancelled'])->default('open');
            $table->foreignId('assigned_cleaner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('status');
            $table->index('requested_start');
            $table->index('owner_id');
            $table->index('assigned_cleaner_id');
            $table->index(['status', 'requested_start']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cleaning_requests');
    }
};
