<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedAttributes;
use Illuminate\Database\Eloquent\Model;

class HeroSection extends Model
{
    use HasLocalizedAttributes;

    protected $fillable = [
        'first_line',
        'second_line',
        'statement_en',
        'statement_id',
        'sub_statement_en',
        'sub_statement_id',
        'cta_label_en',
        'cta_label_id',
        'portrait_path',
        'meta_left',
        'meta_right',
        'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];
}
