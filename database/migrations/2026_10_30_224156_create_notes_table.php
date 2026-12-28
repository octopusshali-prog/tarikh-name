<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notes', function (Blueprint $table) {
            $table->id();

            $table->string('title', 200);
            $table->string('slug', 200)->unique();
            $table->longText('content');          // توضیحات طولانی
            $table->string('image')->nullable();  // عکس

            $table->boolean('is_draft')->default(true);   // پیش‌نویس
            $table->boolean('is_active')->default(true);  // فعال / غیرفعال

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notes');
    }
};