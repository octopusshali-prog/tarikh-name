<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sliders', function (Blueprint $table) {
            $table->id();

            $table->string('title', 150);              // عنوان اصلی (h1)
            $table->string('subtitle', 255)->nullable(); // متن زیرین (p)
            $table->string('eyebrow', 100)->nullable();  // متن کوچک بالا

            $table->string('image');                   // مسیر عکس

            $table->integer('order')->default(0);      // ترتیب نمایش
            $table->boolean('is_active')->default(true); // فعال/غیرفعال

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sliders');
    }
};