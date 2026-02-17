<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'ga_tracking_id',
        'google_search_console_meta',
        'facebook_pixel_id',
        'custom_head_scripts',
        'custom_body_scripts',
    ];

    public static function instance(): static
    {
        return static::firstOrCreate(['id' => 1]);
    }
}
