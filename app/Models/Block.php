<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Block extends Model
{
    protected $fillable = ['page_id', 'page', 'section', 'sort', 'title', 'body', 'icon', 'image', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function pageModel(): BelongsTo
    {
        return $this->belongsTo(Page::class, 'page_id');
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }

    public function imageUrl(): ?string
    {
        if (! $this->image) {
            return null;
        }

        return str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://') || str_starts_with($this->image, '/')
            ? $this->image
            : Storage::disk('public')->url($this->image);
    }

    /** Active blocks of a section, ordered. */
    public static function section(string $page, string $section)
    {
        return static::active()->where('page', $page)->where('section', $section)->orderBy('sort')->orderBy('id')->get();
    }

    /** First active block of a section (for single sections). */
    public static function one(string $page, string $section): ?self
    {
        return static::section($page, $section)->first();
    }
}
