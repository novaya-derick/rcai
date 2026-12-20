<div class="w-full space-y-5">
    @if(session('status'))
    <div class="rounded-lg bg-green-100 px-4 py-3 text-sm text-green-900" x-data x-init="setTimeout(() => $el.remove(), 4000)">{{ session('status') }}</div>
    @endif

    @if(! $editing)
    <div class="flex flex-wrap items-center gap-3">
        <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search pages..." class="w-full max-w-xs rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm focus:outline-none">
        <button wire:click="create" class="ml-auto rounded-lg bg-green-900 px-4 py-2 text-sm font-semibold text-white hover:bg-green-800">+ New page</button>
    </div>

    <div class="overflow-x-auto rounded-2xl bg-white shadow-sm ring-1 ring-stone-200">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-stone-200 text-xs uppercase text-stone-500">
                <tr><th class="px-5 py-3">Title</th><th class="px-5 py-3">URL</th><th class="px-5 py-3">Blocks</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Menu</th><th class="px-5 py-3">Footer</th><th class="px-5 py-3 text-right">Actions</th></tr>
            </thead>
            <tbody>
            @forelse($pages as $p)
            <tr class="border-b border-stone-100 last:border-0" wire:key="p-{{ $p->id }}">
                <td class="px-5 py-3 font-medium">{{ $p->title }}</td>
                <td class="px-5 py-3 text-stone-500">{{ $p->slug === 'home' ? '/' : '/'.$p->slug }}</td>
                <td class="px-5 py-3 text-stone-500">{{ $p->page_blocks_count }} {{ \Illuminate\Support\Str::plural('block', $p->page_blocks_count) }}</td>
                <td class="px-5 py-3"><span class="rounded-full px-2.5 py-0.5 text-xs {{ $p->status === 'published' ? 'bg-green-100 text-green-900' : 'bg-stone-100 text-stone-600' }}">{{ ucfirst($p->status) }}</span></td>
                <td class="px-5 py-3">{{ $p->show_in_menu ? 'Yes' : '-' }}</td>
                <td class="px-5 py-3">{{ $p->show_in_footer ? 'Yes' : '-' }}</td>
                <td class="px-5 py-3 text-right">
                    <div class="inline-flex items-center justify-end gap-1">
                        @if($p->status === 'published')
                        <a href="{{ $p->publicUrl() }}" target="_blank" title="View page" aria-label="View page" class="rounded-lg p-1.5 text-stone-500 hover:bg-stone-100 hover:text-stone-800"><x-icon name="view" /></a>
                        @endif
                        <button type="button" wire:click="edit({{ $p->id }})" title="Edit page" aria-label="Edit page" class="rounded-lg p-1.5 text-green-800 hover:bg-green-50"><x-icon name="edit" /></button>
                        @if($p->slug !== 'home')
                        <button type="button" wire:click="delete({{ $p->id }})" wire:confirm="Delete this page?" title="Delete page" aria-label="Delete page" class="rounded-lg p-1.5 text-red-600 hover:bg-red-50"><x-icon name="delete" /></button>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="px-5 py-6 text-stone-500">No pages yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $pages->links() }}
    @else
    <div class="flex items-center justify-between">
        <button type="button" wire:click="cancel" class="text-sm font-medium text-stone-600 hover:text-green-900">&larr; Back to pages</button>
        @if($current && $current->status === 'published')
            <a href="{{ $current->publicUrl() }}" target="_blank" class="text-sm font-medium text-green-800 hover:underline">View page &nearr;</a>
        @endif
    </div>

    <form wire:submit="save" class="w-full space-y-5 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-200">
        <h2 class="text-lg font-semibold">{{ $pageId ? 'Page settings: '.$form['title'] : 'New page' }}</h2>
        <div class="grid gap-5 md:grid-cols-2">
            <div><label class="block text-sm font-medium">Title</label><input type="text" wire:model="form.title" class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 focus:border-green-700 focus:ring-2 focus:ring-green-700/30 focus:outline-none">@error('form.title')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
            <div>
                <label class="block text-sm font-medium">Slug (URL)</label>
                <input type="text" wire:model="form.slug" placeholder="auto from title" @readonly($current && $current->isBuiltIn()) class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 focus:border-green-700 focus:ring-2 focus:ring-green-700/30 focus:outline-none {{ $current && $current->isBuiltIn() ? 'bg-stone-50 text-stone-500' : '' }}">
                @if($current && $current->isBuiltIn())<p class="mt-1 text-xs text-stone-500">Built-in page URL is locked.</p>@endif
                @error('form.slug')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>
        <div><label class="block text-sm font-medium">Meta description (SEO)</label><input type="text" wire:model="form.meta_description" class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 focus:border-green-700 focus:ring-2 focus:ring-green-700/30 focus:outline-none">@error('form.meta_description')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
        <div class="grid gap-5 md:grid-cols-4">
            <div><label class="block text-sm font-medium">Status</label><select wire:model="form.status" class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 focus:border-green-700 focus:ring-2 focus:ring-green-700/30 focus:outline-none"><option value="draft">Draft</option><option value="published">Published</option></select></div>
            <div><label class="block text-sm font-medium">Menu order</label><input type="number" min="0" wire:model="form.sort" class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 focus:border-green-700 focus:ring-2 focus:ring-green-700/30 focus:outline-none"></div>
            <label class="flex items-center gap-2 pt-7 text-sm font-medium"><input type="checkbox" wire:model="form.show_in_menu" class="h-4 w-4"> Show in site menu</label>
            <label class="flex items-center gap-2 pt-7 text-sm font-medium"><input type="checkbox" wire:model="form.show_in_footer" class="h-4 w-4"> Show in footer</label>
        </div>

        @if(! $current || $current->pageBlocks->isEmpty())
        <div class="space-y-4 border-t border-stone-100 pt-4">
            <p class="text-xs text-stone-500">Optional fallback body (used when this page has no blocks).</p>
            <div><label class="block text-sm font-medium">Intro / excerpt</label><textarea wire:model="form.excerpt" rows="2" class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 focus:border-green-700 focus:outline-none"></textarea>@error('form.excerpt')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
            <div><label class="block text-sm font-medium">Body</label><textarea wire:model="form.body" rows="6" class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 focus:border-green-700 focus:outline-none"></textarea></div>
        </div>
        @endif

        <div class="grid gap-6 border-t border-stone-100 pt-4 md:grid-cols-2">
            <div>
                <div class="flex items-center justify-between gap-2">
                    <label class="block text-sm font-medium">Featured image</label>
                    <label class="flex cursor-pointer items-center gap-1.5 text-xs font-medium text-stone-700">
                        <input type="checkbox" wire:click="toggleHeaderMedia('image')" @checked(($form['header_media'] ?? 'none') === 'image') class="h-4 w-4">
                        <span>Use as page header</span>
                    </label>
                </div>
                <div class="mt-2 flex flex-wrap items-center gap-3">
                    @if($featured)<img src="{{ $featured->temporaryUrl() }}" class="h-20 w-32 rounded-lg object-cover" alt="">
                    @elseif($pickedFeatured)<img src="{{ $pickedFeatured }}" class="h-20 w-32 rounded-lg object-cover" alt="">
                    @elseif($current && $current->getFirstMediaUrl('featured'))<img src="{{ $current->getFirstMediaUrl('featured') }}" class="h-20 w-32 rounded-lg object-cover" alt="">@endif
                    @if($featured || $pickedFeatured || ($current && $current->getFirstMediaUrl('featured')))
                    <button type="button" wire:click="removeImage('featured')" class="text-sm text-red-600 hover:underline">Remove</button>
                    @endif
                </div>
                <div class="mt-2 flex flex-wrap items-center gap-2">
                    <button type="button" @click="$dispatch('open-media-picker', { target: 'page-featured', type: 'image' })" class="rounded-lg bg-stone-100 px-3 py-1.5 text-sm font-medium text-stone-700 ring-1 ring-stone-300 hover:bg-stone-200">Choose from Media</button>
                    <input type="file" wire:model="featured" accept="image/*" class="text-sm">
                </div>
                @error('featured')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <div class="flex items-center justify-between gap-2">
                    <label class="block text-sm font-medium">Featured video (optional)</label>
                    <label class="flex cursor-pointer items-center gap-1.5 text-xs font-medium text-stone-700">
                        <input type="checkbox" wire:click="toggleHeaderMedia('video')" @checked(($form['header_media'] ?? 'none') === 'video') class="h-4 w-4">
                        <span>Use as page header</span>
                    </label>
                </div>
                <div class="mt-2 flex flex-wrap items-center gap-3">
                    @if($video)<video src="{{ $video->temporaryUrl() }}" controls class="h-20 w-36 rounded-lg bg-black object-contain"></video>
                    @elseif($pickedVideo)<video src="{{ $pickedVideo }}" controls class="h-20 w-36 rounded-lg bg-black object-contain"></video>
                    @elseif($current && $current->getFirstMediaUrl('video'))<video src="{{ $current->getFirstMediaUrl('video') }}" controls class="h-20 w-36 rounded-lg bg-black object-contain"></video>@endif
                    @if($video || $pickedVideo || ($current && $current->getFirstMediaUrl('video')))
                    <button type="button" wire:click="removeImage('video')" class="text-sm text-red-600 hover:underline">Remove</button>
                    @endif
                </div>
                <div class="mt-2 flex flex-wrap items-center gap-2">
                    <button type="button" @click="$dispatch('open-media-picker', { target: 'page-video', type: 'video' })" class="rounded-lg bg-stone-100 px-3 py-1.5 text-sm font-medium text-stone-700 ring-1 ring-stone-300 hover:bg-stone-200">Choose from Media</button>
                    <input type="file" wire:model="video" accept="video/*" class="text-sm">
                </div>
                @error('video')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="rounded-lg bg-green-900 px-6 py-2.5 font-semibold text-white hover:bg-green-800">{{ $pageId ? 'Save settings' : 'Create page & add blocks' }}</button>
            <button type="button" wire:click="cancel" class="rounded-lg px-6 py-2.5 ring-1 ring-stone-300">Cancel</button>
        </div>
    </form>

    @if($current)
    <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-200">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-stone-100 pb-4">
            <div>
                <h2 class="text-lg font-semibold">Page blocks</h2>
                <p class="text-xs text-stone-500">Build this page by creating new blocks or calling existing blocks from the Blocks library.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <button type="button" wire:click="openBlockPicker" class="rounded-lg bg-stone-100 px-3.5 py-2 text-sm font-medium text-stone-800 ring-1 ring-stone-300 hover:bg-stone-200">+ Add existing block</button>
                <button type="button" @click="$dispatch('open-block-editor', { pageId: {{ $current->id }}, isReusable: true })" class="rounded-lg bg-green-900 px-3.5 py-2 text-sm font-semibold text-white hover:bg-green-800">+ Create new block</button>
            </div>
        </div>

        @if($blockNotice)
        <div class="mt-4 flex items-center justify-between rounded-lg bg-green-100 px-4 py-2.5 text-sm text-green-900" x-data x-init="setTimeout(() => $wire.set('blockNotice', null), 4000)">
            <span>{{ $blockNotice }}</span>
            <button type="button" wire:click="$set('blockNotice', null)" class="font-bold">&times;</button>
        </div>
        @endif

        <div class="mt-4 divide-y divide-stone-100">
            @forelse($current->pageBlocks as $pb)
            @php $b = $pb->block; @endphp
            @if($b)
            <div class="flex flex-wrap items-center gap-3 py-3.5 {{ $pb->is_active ? '' : 'opacity-50' }}" wire:key="pb-{{ $pb->id }}">
                <span class="w-6 text-xs font-semibold text-stone-400">{{ $loop->iteration }}.</span>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-medium text-stone-900">{{ $b->name }}</span>
                        <span class="rounded-full bg-stone-100 px-2 py-0.5 text-xs text-stone-600">{{ $b->typeLabel() }}</span>
                        @if($b->page_placements_count > 1)
                            <span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs text-amber-900">Synced ({{ $b->page_placements_count }} pages)</span>
                        @elseif($b->is_reusable)
                            <span class="rounded-full bg-green-50 px-2 py-0.5 text-xs text-green-800">Reusable</span>
                        @else
                            <span class="rounded-full bg-stone-100 px-2 py-0.5 text-xs text-stone-500">Page-only</span>
                        @endif
                        @if(! $pb->is_active)<span class="text-xs font-medium text-red-600">Hidden</span>@endif
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-1">
                    <button type="button" wire:click="moveBlock({{ $pb->id }}, 'up')" @disabled($loop->first) class="rounded-lg p-1.5 text-stone-600 hover:bg-stone-100 disabled:opacity-30" title="Move up" aria-label="Move up"><x-icon name="up" /></button>
                    <button type="button" wire:click="moveBlock({{ $pb->id }}, 'down')" @disabled($loop->last) class="rounded-lg p-1.5 text-stone-600 hover:bg-stone-100 disabled:opacity-30" title="Move down" aria-label="Move down"><x-icon name="down" /></button>
                    <button type="button" wire:click="toggleBlock({{ $pb->id }})" title="{{ $pb->is_active ? 'Hide block' : 'Show block' }}" aria-label="{{ $pb->is_active ? 'Hide block' : 'Show block' }}" class="rounded-lg p-1.5 text-stone-600 hover:bg-stone-100"><x-icon :name="$pb->is_active ? 'eye-off' : 'view'" /></button>
                    <button type="button" @click="$dispatch('open-block-editor', { blockId: {{ $b->id }} })" title="Edit block" aria-label="Edit block" class="rounded-lg p-1.5 text-green-800 hover:bg-green-50"><x-icon name="edit" /></button>
                    @if($b->page_placements_count > 1 || $b->is_reusable)
                    <button type="button" wire:click="detachCopy({{ $pb->id }})" title="Customize independent copy for this page" aria-label="Customize independent copy" class="rounded-lg p-1.5 text-stone-600 hover:bg-stone-100"><x-icon name="duplicate" /></button>
                    @endif
                    <button type="button" wire:click="removeBlock({{ $pb->id }})" wire:confirm="Remove this block from this page?" title="Remove from page" aria-label="Remove from page" class="rounded-lg p-1.5 text-red-600 hover:bg-red-50"><x-icon name="delete" /></button>
                </div>
            </div>
            @endif
            @empty
            <p class="py-6 text-sm text-stone-500">No blocks on this page yet. Click <b>+ Add existing block</b> or <b>+ Create new block</b>.</p>
            @endforelse
        </div>
    </section>

    {{-- Pick Existing Block Modal --}}
    @if($pickingBlock)
    <div class="fixed inset-0 z-40 flex items-center justify-center bg-black/50 p-4" wire:key="pick-block-modal">
        <div class="flex max-h-[85vh] w-full max-w-3xl flex-col overflow-hidden rounded-2xl bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-stone-200 px-5 py-4">
                <div>
                    <h3 class="text-lg font-semibold">Add a block from Blocks library</h3>
                    <p class="text-xs text-stone-500"><b>Link (Synced)</b> shares updates across pages. <b>Copy &amp; Customize</b> makes an independent copy with its own content.</p>
                </div>
                <button type="button" wire:click="$set('pickingBlock', false)" class="text-2xl leading-none text-stone-400 hover:text-stone-700">&times;</button>
            </div>
            <div class="flex flex-wrap gap-3 border-b border-stone-100 bg-stone-50 px-5 py-3">
                <input type="search" wire:model.live.debounce.300ms="blockSearch" placeholder="Search blocks..." class="w-full max-w-xs rounded-lg border border-stone-300 bg-white px-3 py-1.5 text-sm focus:outline-none">
                <select wire:model.live="blockType" class="rounded-lg border border-stone-300 bg-white px-3 py-1.5 text-sm focus:outline-none">
                    <option value="all">All types</option>
                    @foreach($blockTypes as $k => $meta)<option value="{{ $k }}">{{ $meta['label'] }}</option>@endforeach
                </select>
            </div>
            <div class="flex-1 divide-y divide-stone-100 overflow-y-auto px-5">
                @forelse($libraryBlocks as $lb)
                <div class="flex flex-wrap items-center justify-between gap-3 py-3.5" wire:key="lib-b-{{ $lb->id }}">
                    <div>
                        <div class="font-medium text-stone-900">{{ $lb->name }}</div>
                        <div class="text-xs text-stone-500">{{ $lb->typeLabel() }}</div>
                    </div>
                    <div class="flex gap-2 text-xs">
                        <button type="button" wire:click="attachBlock({{ $lb->id }}, true)" class="rounded-lg bg-green-900 px-3 py-1.5 font-medium text-white hover:bg-green-800">Link (Synced)</button>
                        <button type="button" wire:click="attachBlock({{ $lb->id }}, false)" class="rounded-lg bg-stone-100 px-3 py-1.5 font-medium text-stone-800 ring-1 ring-stone-300 hover:bg-stone-200">Copy &amp; Customize</button>
                    </div>
                </div>
                @empty
                <p class="py-10 text-center text-sm text-stone-500">No reusable blocks match your search.</p>
                @endforelse
            </div>
        </div>
    </div>
    @endif
    @endif
    @endif
</div>
