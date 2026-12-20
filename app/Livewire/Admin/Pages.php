<?php

namespace App\Livewire\Admin;

use App\Models\ContentBlock;
use App\Models\Page;
use App\Models\PageBlock;
use App\Models\SiteAsset;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Pages')]
class Pages extends Component
{
    use WithFileUploads, WithPagination;

    public bool $editing = false;

    public ?int $pageId = null;

    public string $search = '';

    public array $form = [];

    public $featured = null;

    public $video = null;

    public ?int $featuredMediaId = null;

    public ?int $videoMediaId = null;

    // Block picker modal state
    public bool $pickingBlock = false;

    public string $blockSearch = '';

    public string $blockType = 'all';

    public ?string $blockNotice = null;

    public function boot(): void
    {
        abort_unless(auth()->user()?->can('manage content'), 403);
    }

    public function mount(): void
    {
        $this->blank();

        if ($target = request()->query('edit')) {
            $page = is_numeric($target)
                ? Page::find($target)
                : Page::where('slug', $target)->first();
            if ($page) {
                $this->edit($page->id);
            }
        }
    }

    protected function blank(): void
    {
        $this->pageId = null;
        $this->featured = null;
        $this->video = null;
        $this->featuredMediaId = null;
        $this->videoMediaId = null;
        $this->pickingBlock = false;
        $this->blockNotice = null;
        $this->form = ['title' => '', 'slug' => '', 'excerpt' => '', 'body' => '', 'meta_description' => '', 'status' => 'draft', 'show_in_menu' => false, 'show_in_footer' => false, 'header_media' => 'none', 'sort' => 0];
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedFeatured(): void
    {
        $this->featuredMediaId = null;
    }

    public function updatedVideo(): void
    {
        $this->videoMediaId = null;
    }

    #[On('media-selected')]
    public function onMediaSelected(string $target, int $mediaId): void
    {
        if ($target === 'page-featured') {
            $this->featured = null;
            $this->featuredMediaId = $mediaId;
        } elseif ($target === 'page-video') {
            $this->video = null;
            $this->videoMediaId = $mediaId;
        }
    }

    #[On('block-saved')]
    public function onBlockSaved(?int $pageId = null): void
    {
        if ($this->editing) {
            $this->blockNotice = 'Block saved.';
        }
    }

    public function create(): void
    {
        $this->blank();
        $this->resetValidation();
        $this->editing = true;
    }

    public function edit(int $id): void
    {
        $p = Page::findOrFail($id);
        $this->blank();
        $this->pageId = $p->id;
        $this->form = $p->only(array_keys($this->form));
        $this->form['excerpt'] ??= '';
        $this->form['body'] ??= '';
        $this->form['meta_description'] ??= '';
        $this->resetValidation();
        $this->editing = true;
    }

    public function toggleHeaderMedia(string $type): void
    {
        abort_unless(in_array($type, ['image', 'video'], true), 404);
        $this->form['header_media'] = ($this->form['header_media'] ?? 'none') === $type ? 'none' : $type;
    }

    public function cancel(): void
    {
        $this->editing = false;
        $this->blank();
    }

    public function save(): void
    {
        $isNew = ! $this->pageId;
        $existing = $this->pageId ? Page::findOrFail($this->pageId) : null;

        $this->form['slug'] = ($existing && $existing->isBuiltIn())
            ? $existing->slug
            : Str::slug($this->form['slug'] ?: $this->form['title']);

        $this->validate([
            'form.title' => 'required|string|max:255',
            'form.slug' => ['required', 'max:255', Rule::unique('pages', 'slug')->ignore($this->pageId), Rule::notIn(Page::reservedSlugs($this->pageId))],
            'form.excerpt' => 'nullable|string|max:500',
            'form.body' => 'nullable|string',
            'form.meta_description' => 'nullable|string|max:300',
            'form.status' => 'required|in:draft,published',
            'form.show_in_menu' => 'boolean',
            'form.show_in_footer' => 'boolean',
            'form.header_media' => 'required|in:none,image,video',
            'form.sort' => 'nullable|integer|min:0',
            'featured' => 'nullable|image|max:4096',
            'video' => 'nullable|file|mimes:mp4,webm,mov,ogg,m4v|max:102400',
        ], [], ['form.slug' => 'slug']);

        $data = $this->form;
        $data['sort'] = (int) ($data['sort'] ?: 0);

        $page = Page::updateOrCreate(['id' => $this->pageId], $data);

        if ($this->featured) {
            SiteAsset::addToLibrary($this->featured->getRealPath(), $this->featured->getClientOriginalName());
            $page->addMedia($this->featured->getRealPath())->usingFileName($this->featured->getClientOriginalName())->toMediaCollection('featured');
        } elseif ($media = SiteAsset::findLibraryMedia($this->featuredMediaId)) {
            $media->copy($page, 'featured');
        }

        if ($this->video) {
            SiteAsset::addToLibrary($this->video->getRealPath(), $this->video->getClientOriginalName());
            $page->addMedia($this->video->getRealPath())->usingFileName($this->video->getClientOriginalName())->toMediaCollection('video');
        } elseif ($media = SiteAsset::findLibraryMedia($this->videoMediaId)) {
            $media->copy($page, 'video');
        }

        if ($isNew) {
            $this->edit($page->id);
            $this->blockNotice = 'Page created. Add blocks below to build its layout.';

            return;
        }

        session()->flash('status', 'Page saved.');
        $this->cancel();
    }

    public function removeImage(string $collection = 'featured'): void
    {
        abort_unless(in_array($collection, ['featured', 'video']), 404);

        if ($collection === 'featured') {
            $this->featured = null;
            $this->featuredMediaId = null;
        } else {
            $this->video = null;
            $this->videoMediaId = null;
        }

        if ($this->pageId) {
            Page::findOrFail($this->pageId)->clearMediaCollection($collection);
        }
    }

    public function delete(int $id): void
    {
        $page = Page::findOrFail($id);
        abort_if($page->slug === 'home', 403);
        $page->delete();
        session()->flash('status', 'Page deleted.');
    }

    /* --- Page Blocks management --- */

    public function openBlockPicker(): void
    {
        $this->blockSearch = '';
        $this->blockType = 'all';
        $this->pickingBlock = true;
    }

    public function attachBlock(int $contentBlockId, bool $sync = true): void
    {
        $page = Page::findOrFail($this->pageId);
        $source = ContentBlock::findOrFail($contentBlockId);

        $target = $sync ? $source : $source->duplicateAsCustom($source->name.' ('.$page->title.')');
        $nextSort = (int) $page->pageBlocks()->max('sort') + 10;

        PageBlock::create([
            'page_id' => $page->id,
            'content_block_id' => $target->id,
            'sort' => $nextSort,
            'is_active' => true,
        ]);

        $this->pickingBlock = false;
        $this->blockNotice = $sync
            ? 'Linked synced block to this page.'
            : 'Copied block for this page—you can now edit it independently.';
    }

    public function detachCopy(int $pageBlockId): void
    {
        $pb = PageBlock::where('page_id', $this->pageId)->with(['page', 'block'])->findOrFail($pageBlockId);
        $copy = $pb->block->duplicateAsCustom($pb->block->name.' ('.$pb->page->title.')');
        $pb->update(['content_block_id' => $copy->id]);
        $this->blockNotice = 'Created an independent copy for this page.';
    }

    public function toggleBlock(int $pageBlockId): void
    {
        $pb = PageBlock::where('page_id', $this->pageId)->findOrFail($pageBlockId);
        $pb->update(['is_active' => ! $pb->is_active]);
    }

    public function moveBlock(int $pageBlockId, string $dir): void
    {
        $pb = PageBlock::where('page_id', $this->pageId)->findOrFail($pageBlockId);
        $items = PageBlock::where('page_id', $this->pageId)->orderBy('sort')->orderBy('id')->get()->values();
        $i = $items->search(fn ($x) => $x->id === $pb->id);
        $j = $dir === 'up' ? $i - 1 : $i + 1;
        if (! isset($items[$j])) {
            return;
        }
        $items->splice($i, 1);
        $items->splice($j, 0, [$pb]);
        foreach ($items->values() as $n => $item) {
            $item->update(['sort' => ($n + 1) * 10]);
        }
    }

    public function removeBlock(int $pageBlockId): void
    {
        $pb = PageBlock::where('page_id', $this->pageId)->with('block')->findOrFail($pageBlockId);
        $block = $pb->block;
        $pb->delete();

        if ($block && ! $block->is_reusable && $block->pagePlacements()->count() === 0) {
            $block->delete();
        }

        $this->blockNotice = 'Block removed from this page.';
    }

    public function render()
    {
        $current = $this->pageId
            ? Page::with(['pageBlocks.block' => fn ($q) => $q->withCount('pagePlacements')])->find($this->pageId)
            : null;

        $libraryBlocks = $this->pickingBlock
            ? ContentBlock::query()
                ->where('is_reusable', true)
                ->when($this->blockType !== 'all', fn ($q) => $q->where('type', $this->blockType))
                ->when($this->blockSearch, fn ($q) => $q->where('name', 'like', "%{$this->blockSearch}%"))
                ->latest('updated_at')
                ->limit(40)
                ->get()
            : collect();

        return view('livewire.admin.pages', [
            'pages' => Page::query()
                ->withCount('pageBlocks')
                ->when($this->search, fn ($q) => $q->where('title', 'like', "%{$this->search}%"))
                ->orderBy('sort')->latest()->paginate(15),
            'current' => $current,
            'libraryBlocks' => $libraryBlocks,
            'blockTypes' => ContentBlock::types(),
            'pickedFeatured' => SiteAsset::findLibraryMedia($this->featuredMediaId)?->getUrl(),
            'pickedVideo' => SiteAsset::findLibraryMedia($this->videoMediaId)?->getUrl(),
        ]);
    }
}
