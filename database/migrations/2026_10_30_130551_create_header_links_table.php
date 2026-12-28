<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('header_links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('header_setting_id')
                  ->constrained('header_settings')
                  ->cascadeOnDelete();

            $table->string('title', 100);   // عنوان (مثلاً «خانه»)
            $table->string('url', 255);     // آدرس (مثلاً «/»)
            $table->integer('order')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('header_links');
    }
};