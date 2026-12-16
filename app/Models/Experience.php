<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedAttributes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Experience extends Model
{
    use HasLocalizedAttributes;

    protected $fillable = [
        'company',
        'position_en',
        'position_id',
        'employment_type',
        'employment_status',
        'location',
        'start_date',
        'end_date',
        'is_current',
        'summary_en',
        'summary_id',
        'technologies',
        'display_order',
        'is_published',
    ];

    protected $casts = [
        'is_current' => 'boolean',
        'is_published' => 'boolean',
    ];

    public function responsibilities(): HasMany
    {
        return $this->hasMany(ExperienceResponsibility::class)->orderBy('display_order');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('display_order');
    }
}
