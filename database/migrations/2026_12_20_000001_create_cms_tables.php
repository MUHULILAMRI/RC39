<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->longText('value')->nullable();
            $table->timestamps();
        });

        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('brand');
            $table->string('type')->nullable();
            $table->string('category');
            $table->unsignedSmallInteger('year');
            $table->unsignedTinyInteger('capacity');
            $table->string('transmission');
            $table->string('fuel');
            $table->string('luggage')->nullable();
            $table->json('services');
            $table->boolean('featured')->default(false);
            $table->text('short_description')->nullable();
            $table->text('description')->nullable();
            $table->json('features')->nullable();
            $table->string('image');
            $table->json('gallery')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
        Schema::dropIfExists('site_settings');
    }
};
