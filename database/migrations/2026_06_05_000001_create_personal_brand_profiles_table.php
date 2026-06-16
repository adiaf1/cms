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
        Schema::create('personal_brand_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('brand_name');
            $table->string('initials', 10)->nullable();
            $table->string('page_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('eyebrow')->nullable();
            $table->text('headline');
            $table->text('subheadline')->nullable();
            $table->string('hero_image_path')->nullable();
            $table->string('hero_illustration_path')->nullable();
            $table->string('hero_note')->nullable();
            $table->string('primary_cta_label')->nullable();
            $table->string('primary_cta_url')->nullable();
            $table->string('secondary_cta_label')->nullable();
            $table->string('secondary_cta_url')->nullable();
            $table->string('contact_eyebrow')->nullable();
            $table->text('contact_headline')->nullable();
            $table->text('contact_description')->nullable();
            $table->string('contact_email')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personal_brand_profiles');
    }
};
