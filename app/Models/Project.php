<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedAttributes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use HasLocalizedAttributes;

    protected $fillable = [
        'project_category_id',
        'title_en',
        'title_id',
        'slug',
        'short_description_en',
        'short_description_id',
        'overview_en',
        'overview_id',
        'problem_statement_en',
        'problem_statement_id',
        'role_en',
        'role_id',
        'technical_approach_en',
        'technical_approach_id',
        'challenges_en',
        'challenges_id',
        'solutions_en',
        'solutions_id',
        'testing_validation_en',
        'testing_validation_id',
        'outcomes_en',
        'outcomes_id',
        'technology_stack',
        'status',
        'start_date',
        'end_date',
        'repository_url',
        'live_url',
        'cover_image',
        'layout_variant',
        'is_featured',
        'is_published',
        'display_order',
        'seo_title',
        'seo_description',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProjectCategory::class, 'project_category_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProjectImage::class)->orderBy('display_order');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('display_order');
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function getTechListAttribute(): array
    {
        if (! $this->technology_stack) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $this->technology_stack))));
    }
}
