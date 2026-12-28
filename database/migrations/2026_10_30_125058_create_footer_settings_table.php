<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('footer_settings', function (Blueprint $table) {
            $table->id();

            // ستون ۱: برند + معرفی
            $table->string('brand_name', 50);            // «نقش»
            $table->text('brand_text');                  // متن معرفی کوتاه

            // ستون ۲: دسترسی سریع (فقط عنوان)
            $table->string('links_title', 100)->default('دسترسی سریع');

            // ستون ۳: تماس
            $table->string('contact_title', 100)->default('تماس با ما');
            $table->string('email', 150)->nullable();
            $table->string('phone', 50)->nullable();

            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('footer_settings');
    }
};