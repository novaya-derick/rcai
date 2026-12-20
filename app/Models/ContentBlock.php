<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ContentBlock extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'data' => 'array',
            'is_reusable' => 'boolean',
        ];
    }

    public function pagePlacements(): HasMany
    {
        return $this->hasMany(PageBlock::class);
    }

    public function pages(): BelongsToMany
    {
        return $this->belongsToMany(Page::class, 'page_blocks')
            ->withPivot(['id', 'sort', 'is_active'])
            ->withTimestamps();
    }

    /** Create an independent non-synced copy of this block. */
    public function duplicateAsCustom(?string $name = null): self
    {
        return static::create([
            'name' => $name ?: $this->name.' (Copy)',
            'type' => $this->type,
            'variant' => $this->variant,
            'is_reusable' => false,
            'data' => $this->data ?? [],
        ]);
    }

    /** Metadata for every supported block layout type. */
    public static function types(): array
    {
        return [
            'hero' => ['label' => 'Hero banner', 'help' => 'Full-width opening banner with headline, text, buttons, and image/art.'],
            'page_head' => ['label' => 'Page header', 'help' => 'Colored top banner with page title and subtitle.'],
            'facts' => ['label' => 'Key facts (numbers)', 'help' => 'Horizontal strip of highlight numbers and short captions.'],
            'text' => ['label' => 'Text & image', 'help' => 'Editorial section with heading, paragraphs, optional button, and image/art.'],
            'cards' => ['label' => 'Cards grid', 'help' => 'Responsive grid of cards with icons or photos.'],
            'steps' => ['label' => 'Steps (1-2-3)', 'help' => 'Intro section followed by numbered step cards.'],
            'split_boxes' => ['label' => 'Two-column text + boxes', 'help' => 'Text on the left and highlighted callout boxes on the right.'],
            'flagship' => ['label' => 'Dark showcase', 'help' => 'High-contrast primary-colored section with cards, tags, and closing note.'],
            'checklist' => ['label' => 'Text + checklist', 'help' => 'Statement and two-column text alongside a bulleted list.'],
            'funding_ask' => ['label' => 'Funding ask + cards', 'help' => 'Large highlight figure, cards grid, and action button.'],
            'contact' => ['label' => 'Contact details & form', 'help' => 'Displays site contact info and the visitor message form.'],
            'media' => ['label' => 'Image / Video', 'help' => 'Display a photo or video from the Media Library with optional heading and caption.'],
        ];
    }

    public function typeLabel(): string
    {
        return static::types()[$this->type]['label'] ?? ucfirst(str_replace('_', ' ', $this->type));
    }

    /** Default per-block background/overlay style settings. */
    public static function defaultStyle(): array
    {
        return ['bg_color' => '', 'bg_image' => '', 'fixed' => false, 'overlay_color' => '#000000', 'overlay_opacity' => 0, 'text' => 'auto'];
    }

    /** Default empty data payload for a block type. */
    public static function defaultData(string $type): array
    {
        return match ($type) {
            'hero' => ['title' => '', 'body' => '', 'primary_label' => '', 'primary_url' => '', 'secondary_label' => '', 'secondary_url' => '', 'image' => '', 'art' => 'sunflower'],
            'page_head' => ['title' => '', 'body' => ''],
            'facts' => ['items' => [['title' => '', 'body' => '', 'is_active' => true]]],
            'text' => ['title' => '', 'body' => '', 'button_label' => '', 'button_url' => '', 'image' => '', 'art' => 'none'],
            'cards' => ['title' => '', 'body' => '', 'card_href' => '', 'items' => [['title' => '', 'body' => '', 'icon' => 'field', 'image' => '', 'is_active' => true]]],
            'steps' => ['title' => '', 'body' => '', 'subtitle' => '', 'items' => [['title' => '', 'body' => '', 'is_active' => true]]],
            'split_boxes' => ['title' => '', 'body' => '', 'items' => [['title' => '', 'body' => '', 'is_active' => true]]],
            'flagship' => ['title' => '', 'body' => '', 'items' => [['title' => '', 'body' => '', 'icon' => 'field', 'image' => '', 'is_active' => true]], 'tags_title' => '', 'tags' => [], 'note' => ''],
            'checklist' => ['lead' => '', 'title' => '', 'body' => '', 'list_title' => '', 'list_intro' => '', 'items' => [['title' => '', 'is_active' => true]]],
            'funding_ask' => ['ask_amount' => '', 'ask_text' => '', 'button_label' => '', 'button_url' => '', 'items' => [['title' => '', 'body' => '', 'icon' => 'heart', 'image' => '', 'is_active' => true]]],
            'contact' => ['form_title' => 'Send a message', 'form_intro' => ''],
            'media' => ['title' => '', 'body' => '', 'image' => '', 'video' => ''],
            default => ['title' => '', 'body' => ''],
        };
    }

    /** Seed unified content_blocks and page_blocks from legacy blocks if empty. */
    public static function syncFromLegacyIfEmpty(): void
    {
        if (static::query()->exists() || ! Block::query()->exists()) {
            return;
        }

        Page::syncBuiltInPages();

        $mapItems = fn ($rows) => $rows->map(fn (Block $b) => [
            'title' => (string) $b->title,
            'body' => (string) $b->body,
            'icon' => $b->icon ?: 'field',
            'image' => $b->imageUrl() ?: '',
            'is_active' => (bool) $b->is_active,
        ])->values()->all();

        $attach = function (string $slug, array $specs) {
            $page = Page::where('slug', $slug)->first();
            if (! $page) {
                return;
            }
            $sort = 10;
            foreach ($specs as [$name, $type, $variant, $data]) {
                $cb = static::create([
                    'name' => $name,
                    'type' => $type,
                    'variant' => $variant,
                    'is_reusable' => true,
                    'data' => $data,
                ]);
                PageBlock::create([
                    'page_id' => $page->id,
                    'content_block_id' => $cb->id,
                    'sort' => $sort,
                    'is_active' => true,
                ]);
                $sort += 10;
            }
        };

        $by = fn (string $p, string $s) => Block::where('page', $p)->where('section', $s)->orderBy('sort')->orderBy('id')->get();
        $one = fn (string $p, string $s) => $by($p, $s)->first();

        $h = $one('home', 'hero');
        $intro = $one('home', 'intro');
        $attach('home', [
            ['Home Hero', 'hero', 'default', ['title' => (string) $h?->title, 'body' => (string) $h?->body, 'primary_label' => 'Partner with us', 'primary_url' => '/partner', 'secondary_label' => 'Explore our programs', 'secondary_url' => '/programs', 'image' => '', 'art' => 'sunflower']],
            ['Home Key Facts', 'facts', 'default', ['items' => $mapItems($by('home', 'facts'))]],
            ['Who We Are', 'text', 'default', ['title' => (string) $intro?->title, 'body' => (string) $intro?->body, 'button_label' => 'Read our story', 'button_url' => '/about', 'image' => '', 'art' => 'farmers']],
            ['What We Do Cards', 'cards', 'alt', ['title' => 'What we do', 'body' => '', 'card_href' => '/programs', 'items' => $mapItems($by('home', 'what'))]],
        ]);

        $ah = $one('about', 'hero');
        $why = $one('about', 'why');
        $attach('about', [
            ['About Header', 'page_head', 'default', ['title' => (string) $ah?->title, 'body' => (string) $ah?->body]],
            ['Why We Exist & Vision/Mission', 'split_boxes', 'default', ['title' => (string) $why?->title, 'body' => (string) $why?->body, 'items' => $mapItems($by('about', 'vm'))]],
            ['Core Values Cards', 'cards', 'alt', ['title' => 'Our core values', 'body' => '', 'card_href' => '', 'items' => $mapItems($by('about', 'values'))]],
        ]);

        $ph = $one('programs', 'hero');
        $ap = $one('programs', 'approach');
        $fl = $one('programs', 'flagship');
        $note = $one('programs', 'flagship_note');
        $attach('programs', [
            ['Programs Header', 'page_head', 'default', ['title' => (string) $ph?->title, 'body' => (string) $ph?->body]],
            ['Community Approach & Farmer Journey', 'steps', 'default', ['title' => (string) $ap?->title, 'body' => (string) $ap?->body, 'subtitle' => 'How a farmer moves through RCAI', 'items' => $mapItems($by('programs', 'steps'))]],
            ['Strategic Objectives Cards', 'cards', 'alt', ['title' => 'Strategic objectives', 'body' => '', 'card_href' => '', 'items' => $mapItems($by('programs', 'objectives'))]],
            ['Flagship Project Showcase', 'flagship', 'dark', ['title' => (string) $fl?->title, 'body' => (string) $fl?->body, 'items' => $mapItems($by('programs', 'flagship_items')), 'tags_title' => 'Crops we are testing and teaching', 'tags' => $by('programs', 'crops')->pluck('title')->filter()->values()->all(), 'note' => (string) $note?->body]],
        ]);

        $gh = $one('governance', 'hero');
        $gin = $one('governance', 'intro');
        $gld = $one('governance', 'leadership');
        $gph = $one('governance', 'policies_head');
        $attach('governance', [
            ['Governance Header', 'page_head', 'default', ['title' => (string) $gh?->title, 'body' => (string) $gh?->body]],
            ['Governance Leadership & Policies', 'checklist', 'default', ['lead' => (string) $gin?->body, 'title' => (string) $gld?->title, 'body' => (string) $gld?->body, 'list_title' => (string) $gph?->title, 'list_intro' => (string) $gph?->body, 'items' => $mapItems($by('governance', 'policies'))]],
        ]);

        $pah = $one('partner', 'hero');
        $ask = $one('partner', 'ask');
        $attach('partner', [
            ['Partner Header', 'page_head', 'default', ['title' => (string) $pah?->title, 'body' => (string) $pah?->body]],
            ['Funding Ask & Partnership Options', 'funding_ask', 'default', ['ask_amount' => (string) $ask?->title, 'ask_text' => (string) $ask?->body, 'button_label' => 'Get in touch', 'button_url' => '/contact', 'items' => $mapItems($by('partner', 'options'))]],
        ]);

        $ch = $one('contact', 'hero');
        $cf = $one('contact', 'form');
        $attach('contact', [
            ['Contact Header', 'page_head', 'default', ['title' => (string) $ch?->title, 'body' => (string) $ch?->body]],
            ['Contact Info & Form', 'contact', 'default', ['form_title' => (string) $cf?->title, 'form_intro' => (string) $cf?->body]],
        ]);
    }
}
