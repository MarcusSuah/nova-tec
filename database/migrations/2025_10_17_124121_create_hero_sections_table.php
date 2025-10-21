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
        Schema::create('hero_sections', function (Blueprint $table) {
            $table->id();
            $table->string('badge_text')->default('Innovative Solutions');
            $table->string('title');
            $table->text('description');
            $table->string('background_image')->nullable();
            $table->string('primary_button_text')->default('Explore Services');
            $table->string('primary_button_link')->default('#services');
            $table->string('secondary_button_text')->default('Watch Demo');
            $table->string('secondary_button_link')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hero_sections');
    }
};
