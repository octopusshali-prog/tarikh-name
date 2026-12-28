<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('header_settings', function (Blueprint $table) {
            $table->id();

            // برند
            $table->string('brand_name', 50);   // «نقش»
            $table->string('brand_icon', 20)->default('✥'); // آیکن داخل برند

            // لینک‌های منو در جدول جداگانه header_links ذخیره می‌شن

            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('header_settings');
    }
};