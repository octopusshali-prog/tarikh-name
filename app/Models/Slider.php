<?php

namespace App\Models;
use App\Traits\JalaliTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    use HasFactory;
    use JalaliTimestamps;
    
    protected $fillable = [
        'title',
        'subtitle',
        'eyebrow',
        'image',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    /**
     * فقط اسلایدهای فعال، مرتب‌شده.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('order');
    }
}