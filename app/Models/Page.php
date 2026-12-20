<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Page extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'show_in_menu' => 'boolean',
            'show_in_footer' => 'boolean',
        ];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('featured')->singleFile();
        $this->addMediaCollection('video')->singleFile();
    }

    public function blocks(): HasMany
    {
        return $this->hasMany(Block::class)->orderBy('sort')->orderBy('id');
    }

    public function pageBlocks(): HasMany
    {
        return $this->hasMany(PageBlock::class)->orderBy('sort')->orderBy('id');
    }

    public function contentBlocks(): BelongsToMany
    {
        return $this->belongsToMany(ContentBlock::class, 'page_blocks')
            ->withPivot(['id', 'sort', 'is_active'])
            ->orderByPivot('sort')
            ->orderByPivot('id')
            ->withTimestamps();
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('status', 'published');
    }

    public function isBuiltIn(): bool
    {
        return array_key_exists($this->slug, config('cms.pages', []));
    }

    public function publicUrl(): string
    {
        return $this->slug === 'home' ? route('home') : url($this->slug);
    }

    /** Slugs that cannot be used because they belong to system routes or other built-in pages. */
    public static function reservedSlugs(?int $ignorePageId = null): array
    {
        $system = ['admin', 'login', 'logout', 'blog', 'livewire', 'storage', 'build', 'up'];
        $builtIn = array_keys(config('cms.pages', []));

        if ($ignorePageId) {
            $ownSlug = static::whereKey($ignorePageId)->value('slug');
            $builtIn = array_values(array_diff($builtIn, [$ownSlug]));
        }

        return array_merge($builtIn, $system);
    }

    /** Create missing built-in Page records from existing blocks and link blocks to their Page. */
    public static function syncBuiltInPages(): void
    {
        $sort = 10;

        foreach (config('cms.pages', []) as $slug => $meta) {
            $blocks = Block::where('page', $slug)->orderBy('sort')->orderBy('id')->get();
            $hero = $blocks->firstWhere('section', 'hero');
            $excerpt = $hero?->body ?: $hero?->title;

            $parts = [];
            foreach ($meta['sections'] ?? [] as $secKey => $secDef) {
                $secBlocks = $blocks->where('section', $secKey);
                if ($secBlocks->isEmpty()) {
                    continue;
                }
                $lines = [];
                foreach ($secBlocks as $b) {
                    $chunk = trim(implode("\n", array_filter([$b->title, $b->body], fn ($v) => filled($v))));
                    if ($chunk !== '') {
                        $lines[] = $chunk;
                    }
                }
                if ($lines !== []) {
                    $parts[] = implode("\n\n", $lines);
                }
            }

            $page = static::firstOrCreate(
                ['slug' => $slug],
                [
                    'title' => $meta['label'],
                    'excerpt' => $excerpt,
                    'body' => implode("\n\n", $parts),
                    'meta_description' => $slug === 'home' ? setting('meta_description') : Str::limit((string) $excerpt, 160),
                    'status' => 'published',
                    'show_in_menu' => true,
                    'show_in_footer' => true,
                    'sort' => $sort,
                ]
            );

            Block::where('page', $slug)->whereNull('page_id')->update(['page_id' => $page->id]);
            $sort += 10;
        }
    }
}
