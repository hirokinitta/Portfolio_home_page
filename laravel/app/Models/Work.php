<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Work extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'role',
        'tech_stack',
        'period_from',
        'period_to',
        'cover_image_url',
        'sort_order',
        'status',
    ];

    protected $casts = [
        'tech_stack'  => 'array',
        'period_from' => 'date',
        'period_to'   => 'date',
    ];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
                     ->orderBy('sort_order')
                     ->orderByDesc('period_from');
    }
}
