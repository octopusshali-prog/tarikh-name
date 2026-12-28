<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('note_settings', function (Blueprint $table) {
            $table->id();

            $table->string('banner_eyebrow', 150)->nullable(); // «حاشیه‌هایی برای اندیشیدن»
            $table->string('banner_title', 150);               // «یادداشت‌ها»
            $table->text('banner_description')->nullable();    // توضیح زیر عنوان

            $table->string('sidebar_title', 150)->nullable();  // «یادداشت چیست؟»
            $table->text('sidebar_text')->nullable();          // متن سایدبار

            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('note_settings');
    }
};