<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedAttributes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class QaPortfolio extends Model
{
    use HasLocalizedAttributes;

    protected $fillable = [
        'title_en',
        'title_id',
        'slug',
        'context_en',
        'context_id',
        'feature_under_test_en',
        'feature_under_test_id',
        'objective_en',
        'objective_id',
        'test_scenario_en',
        'test_scenario_id',
        'expected_result_en',
        'expected_result_id',
        'actual_result_en',
        'actual_result_id',
        'severity',
        'resolution_status',
        'retesting_result_en',
        'retesting_result_id',
        'lessons_learned_en',
        'lessons_learned_id',
        'is_example',
        'is_published',
        'display_order',
    ];

    protected $casts = [
        'is_example' => 'boolean',
        'is_published' => 'boolean',
    ];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('display_order');
    }
}
