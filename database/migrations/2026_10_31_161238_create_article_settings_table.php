<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('article_settings', function (Blueprint $table) {
            $table->id();
            $table->string('banner_eyebrow', 150)->nullable();
            $table->string('banner_title', 150);
            $table->text('banner_description')->nullable();
            $table->string('sidebar_title', 150)->nullable();
            $table->text('sidebar_text')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('article_settings');
    }
};