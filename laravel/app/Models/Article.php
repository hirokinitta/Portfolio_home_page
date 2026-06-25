<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'body',
        'excerpt',
        'status',
        'og_theme',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    // ─── Relationships ────────────────────────────────────────────────────────

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
                     ->whereNotNull('published_at')
                     ->orderByDesc('published_at');
    }

    public function scopeWithTag(Builder $query, string $tagSlug): Builder
    {
        return $query->whereHas('tags', fn (Builder $q) =>
            $q->where('slug', $tagSlug)
        );
    }

    // ─── Accessors ────────────────────────────────────────────────────────────

    /** Auto-generate excerpt from body when not set */
    public function getExcerptAttribute(?string $value): string
    {
        return $value ?? Str::limit(strip_tags($this->body), 160);
    }

    // ─── Mutators ─────────────────────────────────────────────────────────────

    public function setPublishedAtAttribute(mixed $value): void
    {
        if ($this->status === 'published' && is_null($value)) {
            $this->attributes['published_at'] = now();
        } else {
            $this->attributes['published_at'] = $value;
        }
    }
}
