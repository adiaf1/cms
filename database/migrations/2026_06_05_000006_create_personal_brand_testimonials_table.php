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
        Schema::create('personal_brand_testimonials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('personal_brand_profile_id')->constrained()->cascadeOnDelete();
            $table->text('quote');
            $table->text('description')->nullable();
            $table->string('person_name')->nullable();
            $table->string('person_title')->nullable();
            $table->string('image_path')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personal_brand_testimonials');
    }
};
