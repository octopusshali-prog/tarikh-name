<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('intros', function (Blueprint $table) {
            $table->id();

            // پنل راست (intro-panel)
            $table->string('intro_title', 200);
            $table->text('intro_text');

            // پنل چپ (quote-panel)
            $table->string('quote_title', 200);
            $table->text('quote_text');

            // وضعیت
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('intros');
    }
};