<?php

namespace App\Models;

use App\Traits\JalaliTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArticleSetting extends Model
{
    use HasFactory;
    use JalaliTimestamps;
    protected $fillable = [
        'banner_eyebrow',
        'banner_title',
        'banner_description',
        'sidebar_title',
        'sidebar_text',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}