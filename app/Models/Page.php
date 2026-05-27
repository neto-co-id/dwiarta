<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\Request;

class Page extends Model
{
    protected $fillable = [
        'slug',
        'title',
        'meta_description',
        'meta_keywords',
        'status',
        'published_at',
        'is_system',
        'route_name',
        'preview_token',
        'preview_token_expires_at',
    ];

    protected $casts = [
        'is_system' => 'boolean',
        'published_at' => 'datetime',
        'preview_token_expires_at' => 'datetime',
    ];

    public function sections(): HasMany
    {
        return $this->hasMany(PageSection::class)->orderBy('sort_order');
    }

    public function visibleSections(): HasMany
    {
        return $this->sections()->where('is_visible', true);
    }

    public function scopeBySlug(Builder $query, string $slug): Builder
    {
        return $query->where('slug', $slug);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function isAccessibleTo(Request $request): bool
    {
        if ($this->status === 'published') {
            return true;
        }

        $token = $request->query('preview');

        if (! $token || $token !== $this->preview_token) {
            return false;
        }

        if ($this->preview_token_expires_at && $this->preview_token_expires_at->isPast()) {
            return false;
        }

        return $request->user() !== null;
    }
}
