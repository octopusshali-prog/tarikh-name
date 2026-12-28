<?php

namespace App\Models;

use App\Traits\JalaliTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HeaderLink extends Model
{
    use HasFactory;
    use JalaliTimestamps;
    protected $fillable = [
        'header_setting_id',
        'title',
        'url',
        'order',
    ];

    protected $casts = [
        'order' => 'integer',
    ];

    public function headerSetting(): BelongsTo
    {
        return $this->belongsTo(HeaderSetting::class);
    }
}