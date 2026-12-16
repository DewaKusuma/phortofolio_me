<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Resume extends Model
{
    protected $fillable = [
        'title',
        'file_path',
        'original_filename',
        'file_size',
        'is_published',
        'uploaded_at',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'uploaded_at' => 'datetime',
    ];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->latest('uploaded_at');
    }
}
