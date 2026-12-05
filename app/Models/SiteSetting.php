<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'company_name',
        'logo',
        'hero_title',
        'hero_description',
        'hero_image',
        'delivery_charge',
        'delivery_option_mode',
        'delivery_option_1_name',
        'delivery_option_1_charge',
        'delivery_option_2_name',
        'delivery_option_2_charge',
        'header_description',
        'footer_description',
        'social_links',
    ];

    protected $casts = [
        'delivery_charge' => 'decimal:2',
        'delivery_option_mode' => 'integer',
        'delivery_option_1_charge' => 'decimal:2',
        'delivery_option_2_charge' => 'decimal:2',
        'social_links' => 'array',
    ];
}
