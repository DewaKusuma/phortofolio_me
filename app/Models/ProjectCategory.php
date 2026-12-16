<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedAttributes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProjectCategory extends Model
{
    use HasLocalizedAttributes;

    protected $fillable = [
        'name_en',
        'name_id',
        'slug',
        'display_order',
    ];

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }
}
