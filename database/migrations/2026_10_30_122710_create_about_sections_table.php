<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('about_sections', function (Blueprint $table) {
            $table->id();

            // ستون‌ها دقیقاً به ترتیب محتوای فرانت

            // ۱. متن کوچک بالای پنل راست (eyebrow)
            $table->string('quote_eyebrow', 100)->nullable();

            // ۲. عنوان پنل راست
            $table->string('quote_title', 200);

            // ۳. متن پنل راست
            $table->text('quote_text');

            // ۴. عنوان پنل چپ
            $table->string('intro_title', 200);

            // ۵. متن اول پنل چپ
            $table->text('intro_text_1');

            // ۶. متن دوم پنل چپ
            $table->text('intro_text_2');

            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('about_sections');
    }
};