<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notes', function (Blueprint $table) {
            // ستون متنی جدید برای متن کوتاه کارت
            $table->text('excerpt')->nullable()->after('slug');

            // حذف ستون boolean قبلی
            $table->dropColumn('is_draft');
        });
    }

    public function down(): void
    {
        Schema::table('notes', function (Blueprint $table) {
            $table->boolean('is_draft')->default(true)->after('image');
            $table->dropColumn('excerpt');
        });
    }
};