<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FrontendPage extends Model
{
    protected $fillable = [
        'school_id',
        'about_us',
        'terms_conditions',
        'privacy_policy',
        'copyright_text',
        'about_us_image',
        'homepage_title',
        'homepage_description',
        'theme',
        'website_title',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }
}
