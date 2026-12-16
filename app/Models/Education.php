<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedAttributes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    use HasLocalizedAttributes;

    protected $table = 'educations';

    protected $fillable = [
        'institution',
        'degree_en',
        'degree_id',
        'field_of_study_en',
        'field_of_study_id',
        'start_year',
        'end_year',
        'thesis_title',
        'description_en',
        'description_id',
        'display_order',
        'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('display_order');
    }
}
