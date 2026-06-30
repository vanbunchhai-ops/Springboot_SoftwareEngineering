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
        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('location'); // City / Province e.g. Siem Reap
            $table->string('region')->nullable(); // e.g. North, South, Central
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('best_time_to_visit')->nullable();
            $table->decimal('entry_fee', 10, 2)->default(0);
            $table->string('opening_hours')->nullable();
            $table->boolean('featured')->default(false);
            $table->integer('rating_avg')->default(0); // cached simple avg *10 or use reviews
            $table->text('highlights')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('destinations');
    }
};
