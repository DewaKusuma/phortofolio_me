<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedAttributes;
use Illuminate\Database\Eloquent\Model;

class SeoSetting extends Model
{
    use HasLocalizedAttributes;

    protected $fillable = [
        'page_key',
        'meta_title_en',
        'meta_title_id',
        'meta_description_en',
        'meta_description_id',
        'og_image',
    ];
}
