<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    /** @use HasFactory<\Database\Factories\SettingFactory> */
    use HasFactory;

    protected $fillable = [
        'site_name',
        'site_logo',
        'contact_email',
        'contact_phone',
        'whatsapp_number',
        'address',
        'facebook_url',
        'twitter_url',
        'linkedin_url',
        'instagram_url',
    ];

    public static function current(): self
    {
        return static::query()->firstOrCreate(['id' => 1], ['site_name' => 'Certificate Marketplace']);
    }
}
