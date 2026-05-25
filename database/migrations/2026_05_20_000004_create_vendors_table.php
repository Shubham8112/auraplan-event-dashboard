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
        Schema::create('vendors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type'); // Catering, Venue, Photography, Florist, Music/DJ, Planners
            $table->string('location'); // Downtown, Coastal, Garden, Wine Country, Mountain
            $table->string('price_level'); // $, $$, $$$, $$$$
            $table->decimal('min_price', 12, 2);
            $table->decimal('rating', 3, 1)->default(5.0);
            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendors');
    }
};
