<?php

namespace App\Livewire\Admin;

use App\Models\ContentBlock;
use App\Models\Page;
use App\Models\PageBlock;
use App\Models\SiteAsset;
use Livewire\Attributes\On;
use Livewire\Component;

class BlockEditor extends Component
{
    public bool $open = false;

    public ?int $blockId = null;

    public ?int $attachToPageId = null;

    public string $name = '';

    public string $type = 'text';

    public string $variant = 'default';

    public bool $isReusable = true;

    public array $data = [];

    public function boot(): void
    {
        abort_unless(auth()->user()?->can('manage content'), 403);
    }

    #[On('open-block-editor')]
    public function openEditor(?int $blockId = null, ?string $type = null, ?int $pageId = null, bool $isReusable = true): void
    {
        $this->resetValidation();
        $this->attachToPageId = $pageId;

        if ($blockId) {
            $block = ContentBlock::findOrFail($blockId);
            $this->blockId = $block->id;
            $this->name = $block->name;
            $this->type = $block->type;
            $this->variant = $block->variant ?: 'default';
            $this->isReusable = $block->is_reusable;
            $this->data = array_merge(ContentBlock::defaultData($block->type), $block->data ?? []);
            $this->data['style'] = array_merge(ContentBlock::defaultStyle(), $this->data['style'] ?? []);
            if ($this->type === 'flagship' && is_array($this->data['tags'] ?? null)) {
                $this->data['tags_text'] = implode(', ', $this->data['tags']);
            }
        } else {
            $this->blockId = null;
            $this->type = array_key_exists((string) $type, ContentBlock::types()) ? (string) $type : 'text';
            $this->name = ContentBlock::types()[$this->type]['label'] ?? 'New block';
            $this->variant = $this->type === 'flagship' ? 'dark' : 'default';
            $this->isReusable = $isReusable;
            $this->data = ContentBlock::defaultData($this->type);
            $this->data['style'] = ContentBlock::defaultStyle();
            $this->data['tags_text'] = '';
        }

        $this->open = true;
    }

    public function updatedType(string $newType): void
    {
        if ($this->blockId) {
            return;
        }

        $defaults = ContentBlock::defaultData($newType);
        $style = $this->data['style'] ?? ContentBlock::defaultStyle();
        $this->data = array_merge($defaults, array_intersect_key($this->data, $defaults));
        $this->data['style'] = $style;
        $this->data['tags_text'] = $this->data['tags_text'] ?? '';
        $this->variant = $newType === 'flagship' ? 'dark' : 'default';
        if (in_array($this->name, array_column(ContentBlock::types(), 'label'), true) || $this->name === '') {
            $this->name = ContentBlock::types()[$newType]['label'] ?? 'New block';
        }
    }

    public function addItem(): void
    {
        $items = $this->data['items'] ?? [];
        $items[] = match ($this->type) {
            'cards', 'flagship', 'funding_ask' => ['title' => '', 'body' => '', 'icon' => 'field', 'image' => '', 'is_active' => true],
            'checklist' => ['title' => '', 'is_active' => true],
            default => ['title' => '', 'body' => '', 'is_active' => true],
        };
        $this->data['items'] = $items;
    }

    public function removeItem(int $index): void
    {
        $items = $this->data['items'] ?? [];
        unset($items[$index]);
        $this->data['items'] = array_values($items);
    }

    public function moveItem(int $index, string $dir): void
    {
        $items = array_values($this->data['items'] ?? []);
        $target = $dir === 'up' ? $index - 1 : $index + 1;
        if (! isset($items[$index], $items[$target])) {
            return;
        }
        [$items[$index], $items[$target]] = [$items[$target], $items[$index]];
        $this->data['items'] = $items;
    }

    #[On('media-selected')]
    public function onMediaSelected(string $target, int $mediaId): void
    {
        if (! $this->open) {
            return;
        }

        $media = SiteAsset::findLibraryMedia($mediaId);
        if (! $media) {
            return;
        }

        if ($target === 'block-editor-bg') {
            $this->data['style']['bg_image'] = $media->getUrl();
        } elseif ($target === 'block-editor-image') {
            $this->data['image'] = $media->getUrl();
        } elseif ($target === 'block-editor-video') {
            $this->data['video'] = $media->getUrl();
        } elseif (preg_match('/^block-editor-item-(\d+)$/', $target, $m)) {
            $idx = (int) $m[1];
            if (isset($this->data['items'][$idx])) {
                $this->data['items'][$idx]['image'] = $media->getUrl();
            }
        }
    }

    public function clearField(string $field): void
    {
        $this->data[$field] = '';
    }

    public function clearItemImage(int $index): void
    {
        if (isset($this->data['items'][$index])) {
            $this->data['items'][$index]['image'] = '';
        }
    }

    public function save(): void
    {
        $safeUrl = function (string $attribute, mixed $value, \Closure $fail): void {
            if (! is_string($value) || trim($value) === '') {
                return;
            }
            $v = trim($value);
            if (! preg_match('#^(https?://|/|mailto:|tel:|\#)#i', $v)) {
                $fail('Links must start with https://, http://, /, #, mailto:, or tel:.');
            }
        };

        $this->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:'.implode(',', array_keys(ContentBlock::types())),
            'variant' => 'required|in:default,alt,dark',
            'data.primary_url' => ['nullable', 'string', 'max:500', $safeUrl],
            'data.secondary_url' => ['nullable', 'string', 'max:500', $safeUrl],
            'data.button_url' => ['nullable', 'string', 'max:500', $safeUrl],
            'data.card_href' => ['nullable', 'string', 'max:500', $safeUrl],
            'data.image' => ['nullable', 'string', 'max:500', $safeUrl],
            'data.video' => ['nullable', 'string', 'max:500', $safeUrl],
            'data.style.bg_image' => ['nullable', 'string', 'max:500', $safeUrl],
            'data.style.bg_color' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'data.style.overlay_color' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'data.style.overlay_opacity' => 'nullable|integer|min:0|max:100',
            'data.style.text' => 'nullable|in:auto,light,dark',
        ]);

        $this->data['style']['overlay_opacity'] = (int) ($this->data['style']['overlay_opacity'] ?? 0);
        $this->data['style']['fixed'] = (bool) ($this->data['style']['fixed'] ?? false);

        $payload = $this->data;
        if ($this->type === 'flagship') {
            $payload['tags'] = array_values(array_filter(array_map('trim', explode(',', (string) ($payload['tags_text'] ?? '')))));
        }
        unset($payload['tags_text']);

        $block = $this->blockId
            ? ContentBlock::findOrFail($this->blockId)
            : new ContentBlock;

        $block->fill([
            'name' => $this->name,
            'type' => $this->blockId ? $block->type : $this->type,
            'variant' => $this->variant,
            'is_reusable' => $this->isReusable,
            'data' => $payload,
        ])->save();

        if (! $this->blockId && $this->attachToPageId && ($page = Page::find($this->attachToPageId))) {
            $nextSort = (int) $page->pageBlocks()->max('sort') + 10;
            PageBlock::create([
                'page_id' => $page->id,
                'content_block_id' => $block->id,
                'sort' => $nextSort,
                'is_active' => true,
            ]);
        }

        $this->open = false;
        $this->dispatch('block-saved', blockId: $block->id, pageId: $this->attachToPageId);
    }

    public function close(): void
    {
        $this->open = false;
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.admin.block-editor', [
            'types' => ContentBlock::types(),
            'icons' => config('cms.icons'),
        ]);
    }
}
