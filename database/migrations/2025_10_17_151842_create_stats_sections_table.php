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
        Schema::create('stats_sections', function (Blueprint $table) {
            $table->id();
               $table->string('badge_text')->nullable();
            $table->integer('stat1_number')->default(0);
            $table->string('stat1_label')->nullable();
            $table->integer('stat2_number')->default(0);
            $table->string('stat2_label')->nullable();
            $table->integer('stat3_number')->default(0);
            $table->string('stat3_label')->nullable();
            $table->integer('stat4_number')->default(0);
            $table->string('stat4_label')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stats_sections');
    }
};
