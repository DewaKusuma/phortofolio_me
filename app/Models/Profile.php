<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedAttributes;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasLocalizedAttributes;

    protected $fillable = [
        'full_name',
        'display_name',
        'title_en',
        'title_id',
        'location',
        'email',
        'github_url',
        'linkedin_url',
        'whatsapp_number',
        'summary_en',
        'summary_id',
        'bio_en',
        'bio_id',
        'values_en',
        'values_id',
        'portrait_path',
        'availability_text_en',
        'availability_text_id',
        'show_availability',
    ];

    protected $casts = [
        'show_availability' => 'boolean',
    ];
}
