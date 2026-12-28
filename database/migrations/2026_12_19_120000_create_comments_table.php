<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id();

            // رابطه چندریختی: commentable_type (مقاله یا یادداشت) + commentable_id
            $table->morphs('commentable');

            $table->string('author_name', 100);   // نام نویسنده نظر
            $table->text('body');                 // متن نظر
            $table->boolean('is_approved')->default(true); // وضعیت انتشار / تأیید

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
