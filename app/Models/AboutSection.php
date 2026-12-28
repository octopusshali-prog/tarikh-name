<?php

namespace App\Models;

use App\Traits\JalaliTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AboutSection extends Model
{
    use HasFactory;
    use JalaliTimestamps;
    protected $fillable = [
        'quote_eyebrow',
        'quote_title',
        'quote_text',
        'intro_title',
        'intro_text_1',
        'intro_text_2',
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