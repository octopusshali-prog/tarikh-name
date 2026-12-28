<?php

namespace App\Models;

use App\Traits\JalaliTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Str;

class Article extends Model
{
    use HasFactory;
    use JalaliTimestamps;
    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'image',
        'is_active',
        'comments_enabled',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'comments_enabled' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (Article $article) {
            if (empty($article->slug)) {
                $article->slug = static::generateSlug($article->title);
            }
        });

        static::deleting(function (Article $article) {
            $article->comments()->delete();
        });
    }

    public static function generateSlug(string $title): string
    {
        $base = Str::slug($title, '-');
        $slug = $base;
        $i = 1;

        while (static::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function scopePublished($query)
    {
        return $query->where('is_active', true)
            ->orderByDesc('created_at');
    }
}