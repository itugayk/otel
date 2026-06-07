<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('room_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('short_description')->nullable();
            $table->longText('description')->nullable();

            $table->unsignedSmallInteger('capacity_adults')->default(2);
            $table->unsignedSmallInteger('capacity_children')->default(0);
            $table->unsignedSmallInteger('size_m2')->nullable();
            $table->string('bed_type')->nullable();      // örn. "King Size", "2 Tek Yatak"
            $table->string('view')->nullable();          // manzara: "Deniz", "Bahçe"

            $table->decimal('base_price', 10, 2)->default(0); // gecelik fiyat
            $table->unsignedSmallInteger('quantity')->default(1); // bu tipte kaç fiziksel oda var

            $table->json('amenities')->nullable();       // oda olanakları (etiket listesi)
            $table->string('hero_image_url')->nullable(); // medya yoksa yedek görsel

            $table->boolean('featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('room_types');
    }
};
