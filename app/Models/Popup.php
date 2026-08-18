<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Popup extends Model
{
    protected $fillable = [
        'title',
        'description',
        'image',
        'button_text',
        'button_url',
        'display_on',
        'delay_seconds',
        'is_active',
    ];

    protected $casts = [
        'is_active'     => 'boolean',
        'delay_seconds' => 'integer',
    ];

    /** Return the single active popup (latest wins) */
    public static function getActive(): ?self
    {
        return static::where('is_active', true)
                     ->latest()
                     ->first();
    }
}
