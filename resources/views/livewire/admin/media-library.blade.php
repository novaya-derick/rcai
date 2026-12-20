<div class="w-full space-y-5">
    @if($notice)
    <div class="flex items-center justify-between rounded-lg bg-green-100 px-4 py-3 text-sm text-green-900" x-data x-init="setTimeout(() => $wire.set('notice', null), 4000)">
        <span>{{ $notice }}</span>
        <button type="button" wire:click="$set('notice', null)" class="font-bold">&times;</button>
    </div>
    @endif

    {{-- Upload dropzone --}}
    <div class="rounded-2xl border-2 border-dashed border-stone-300 bg-white p-6 text-center shadow-sm">
        <label class="inline-flex cursor-pointer flex-col items-center gap-2">
            <span class="grid h-12 w-12 place-items-center rounded-xl bg-green-100 text-green-900">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 16V4m0 0l-4 4m4-4l4 4M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2"/></svg>
            </span>
            <span class="text-sm font-semibold text-stone-800">Upload images or videos</span>
            <span class="text-xs text-stone-500">JPG, PNG, WebP, GIF, MP4, WebM, MOV, OGG (up to 100 MB each)</span>
            <input type="file" wire:model="uploads" multiple accept="image/*,video/*" class="hidden">
        </label>
        <div wire:loading wire:target="uploads" class="mt-3 text-sm font-medium text-green-800">Uploading files...</div>
        @error('uploads.*')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    {{-- Filters --}}
    <div class="flex flex-wrap items-center gap-3">
        <div class="flex gap-2">
            @foreach(['all' => 'All', 'image' => 'Images', 'video' => 'Videos'] as $k => $label)
            <button type="button" wire:click="setType('{{ $k }}')"
                    class="rounded-lg px-3.5 py-2 text-sm font-medium {{ $type === $k ? 'bg-green-900 text-white' : 'bg-white text-stone-700 ring-1 ring-stone-200 hover:ring-green-700' }}">
                {{ $label }} <span class="ml-1 opacity-75">({{ $counts[$k] }})</span>
            </button>
            @endforeach
        </div>
        <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search media..."
               class="ml-auto w-full max-w-xs rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm focus:border-green-700 focus:outline-none">
    </div>

    {{-- Grid --}}
    @if($items->count())
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @foreach($items as $m)
        @php $isVideo = \App\Models\SiteAsset::isVideo($m); $url = $m->getUrl(); @endphp
        <div class="flex flex-col overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-stone-200" wire:key="media-{{ $m->id }}">
            <div class="relative aspect-video bg-stone-100">
                @if($isVideo)
                    <video src="{{ $url }}" controls preload="metadata" class="h-full w-full bg-black object-contain"></video>
                @else
                    <img src="{{ $url }}" alt="{{ $m->getCustomProperty('alt') ?: $m->name }}" class="h-full w-full object-cover">
                @endif
                <span class="absolute left-2 top-2 rounded bg-black/70 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-white">
                    {{ $isVideo ? 'Video' : 'Image' }}
                </span>
            </div>
            <div class="flex flex-1 flex-col gap-2 p-3.5 text-sm">
                <div class="truncate font-medium" title="{{ $m->name }}">{{ $m->name }}</div>
                <div class="text-xs text-stone-500">{{ $m->file_name }} &middot; {{ $m->human_readable_size }}</div>
                <div class="mt-auto flex items-center gap-1 pt-2" x-data="{ copied: false }">
                    <button type="button"
                            @click="navigator.clipboard.writeText(@js($url)); copied = true; setTimeout(() => copied = false, 2000)"
                            :title="copied ? 'Copied!' : 'Copy URL'" aria-label="Copy URL"
                            class="rounded-lg p-1.5 text-stone-600 hover:bg-stone-100">
                        <span x-show="!copied"><x-icon name="duplicate" /></span>
                        <span x-show="copied" x-cloak class="text-green-700"><x-icon name="check" /></span>
                    </button>
                    <button type="button" wire:click="startEdit({{ $m->id }})" title="Edit details" aria-label="Edit details" class="rounded-lg p-1.5 text-green-800 hover:bg-green-50"><x-icon name="edit" /></button>
                    <button type="button" wire:click="delete({{ $m->id }})" wire:confirm="Delete this file from the Media Library?" title="Delete file" aria-label="Delete file" class="ml-auto rounded-lg p-1.5 text-red-600 hover:bg-red-50"><x-icon name="delete" /></button>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div>{{ $items->links() }}</div>
    @else
    <div class="rounded-2xl bg-white p-8 text-center text-sm text-stone-500 shadow-sm ring-1 ring-stone-200">
        No media files found. Upload images or videos above to reuse them across pages, posts, and sections.
    </div>
    @endif

    {{-- Edit modal --}}
    @if($editingId)
    <div class="fixed inset-0 z-40 flex items-center justify-center bg-black/50 p-4" wire:key="media-edit-modal">
        <form wire:submit="saveEdit" class="w-full max-w-md space-y-4 rounded-2xl bg-white p-6 shadow-xl">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold">Edit media details</h3>
                <button type="button" wire:click="cancelEdit" class="text-2xl leading-none text-stone-400 hover:text-stone-700">&times;</button>
            </div>
            <div>
                <label class="block text-sm font-medium">Title</label>
                <input type="text" wire:model="editName" class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 focus:border-green-700 focus:outline-none">
                @error('editName')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium">Alt text / caption (optional)</label>
                <input type="text" wire:model="editAlt" class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 focus:border-green-700 focus:outline-none">
                @error('editAlt')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" wire:click="cancelEdit" class="rounded-lg px-4 py-2 text-sm hover:bg-stone-100">Cancel</button>
                <button type="submit" class="rounded-lg bg-green-900 px-5 py-2 text-sm font-semibold text-white hover:bg-green-800">Save</button>
            </div>
        </form>
    </div>
    @endif
</div>
