<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('footer_links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('footer_setting_id')
                  ->constrained('footer_settings')
                  ->cascadeOnDelete();

            $table->string('title', 100);   // عنوان لینک (مثلاً «خانه»)
            $table->string('url', 255);     // آدرس (مثلاً «/» یا «https://...»)
            $table->integer('order')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('footer_links');
    }
};