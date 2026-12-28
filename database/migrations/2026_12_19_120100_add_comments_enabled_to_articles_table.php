<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            // امکان ثبت نظر کاربران (پیش‌فرض: غیرفعال تا مقالات فعلی تغییری نکنند)
            $table->boolean('comments_enabled')->default(false)->after('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn('comments_enabled');
        });
    }
};
