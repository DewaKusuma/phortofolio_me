<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedAttributes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExperienceResponsibility extends Model
{
    use HasLocalizedAttributes;

    protected $fillable = [
        'experience_id',
        'category',
        'description_en',
        'description_id',
        'display_order',
    ];

    public function experience(): BelongsTo
    {
        return $this->belongsTo(Experience::class);
    }
}
