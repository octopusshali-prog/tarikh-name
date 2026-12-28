<?php

namespace App\Models;

use App\Traits\JalaliTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Intro extends Model
{
    use HasFactory;
    use JalaliTimestamps;
    protected $fillable = [
        'intro_title',
        'intro_text',
        'quote_title',
        'quote_text',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * فقط بخش‌های فعال.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}