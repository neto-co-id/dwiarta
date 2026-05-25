<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Portfolio extends Model
{
    protected $fillable = [
        'category_id', 'subcategory_id', 'name', 'slug', 'description',
        'type', 'image_path', 'image_url', 'video_url', 'thumbnail_path',
        'client_name', 'project_date', 'is_featured', 'is_published', 'sort_order',
    ];

    protected $casts = [
        'project_date' => 'date',
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        static::saving(function (Portfolio $p) {
            if (empty($p->slug)) {
                $p->slug = Str::slug($p->name);
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function subcategory(): BelongsTo
    {
        return $this->belongsTo(Subcategory::class);
    }

    public function displayImageUrl(): ?string
    {
        if ($this->image_path) {
            return Storage::url($this->image_path);
        }

        if ($this->image_url) {
            return $this->image_url;
        }

        if ($this->thumbnail_path) {
            return Storage::url($this->thumbnail_path);
        }

        return null;
    }

    public function isVideo(): bool
    {
        return $this->type === 'video';
    }

    public function isPhoto(): bool
    {
        return $this->type === 'photo';
    }

    public function embedVideoUrl(): ?string
    {
        if (! $this->video_url) {
            return null;
        }

        if (preg_match('~youtube\.com/watch\?v=([^&]+)~', $this->video_url, $m)) {
            return 'https://www.youtube.com/embed/' . $m[1];
        }

        if (preg_match('~youtu\.be/([^?]+)~', $this->video_url, $m)) {
            return 'https://www.youtube.com/embed/' . $m[1];
        }

        if (preg_match('~vimeo\.com/(\d+)~', $this->video_url, $m)) {
            return 'https://player.vimeo.com/video/' . $m[1];
        }

        return $this->video_url;
    }
}
