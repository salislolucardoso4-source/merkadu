<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('header_sliders')) {
            Schema::create('header_sliders', function (Blueprint $table) {
                $table->id();
                $table->string('badge', 80)->nullable();
                $table->string('title', 180);
                $table->text('subtitle')->nullable();
                $table->string('button_text', 60)->nullable();
                $table->string('button_link', 255)->nullable();
                $table->string('image', 255)->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('header_sliders');
    }
};
