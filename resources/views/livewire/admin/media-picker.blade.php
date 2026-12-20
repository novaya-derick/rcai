<div>
    @if($open)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4" wire:key="media-picker-modal">
        <div class="flex max-h-[85vh] w-full max-w-4xl flex-col overflow-hidden rounded-2xl bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-stone-200 px-5 py-4">
                <div>
                    <h3 class="text-lg font-semibold">Choose {{ $type === 'video' ? 'video' : ($type === 'image' ? 'image' : 'media') }} from Media Library</h3>
                    <p class="text-xs text-stone-500">Select an existing file or upload a new one.</p>
                </div>
                <button type="button" wire:click="close" class="text-2xl leading-none text-stone-400 hover:text-stone-700">&times;</button>
            </div>

            <div class="flex flex-wrap items-center gap-3 border-b border-stone-100 bg-stone-50 px-5 py-3">
                <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search media..."
                       class="w-full max-w-xs rounded-lg border border-stone-300 bg-white px-3 py-1.5 text-sm focus:border-green-700 focus:outline-none">
                <label class="ml-auto cursor-pointer rounded-lg bg-green-900 px-3.5 py-1.5 text-sm font-medium text-white hover:bg-green-800">
                    <span>+ Upload new</span>
                    <input type="file" wire:model="upload" accept="{{ $type === 'video' ? 'video/*' : ($type === 'image' ? 'image/*' : 'image/*,video/*') }}" class="hidden">
                </label>
            </div>
            <div wire:loading wire:target="upload" class="bg-green-50 px-5 py-2 text-xs font-medium text-green-800">Uploading...</div>
            @error('upload')<p class="bg-red-50 px-5 py-2 text-xs text-red-600">{{ $message }}</p>@enderror

            <div class="flex-1 overflow-y-auto p-5">
                @if($items->count())
                <div class="grid gap-3 sm:grid-cols-3 md:grid-cols-4">
                    @foreach($items as $m)
                    @php $isVideo = \App\Models\SiteAsset::isVideo($m); $url = $m->getUrl(); @endphp
                    <button type="button" wire:click="select({{ $m->id }})" wire:key="pick-{{ $m->id }}"
                            class="group flex flex-col overflow-hidden rounded-xl border border-stone-200 bg-white text-left transition hover:border-green-700 hover:ring-2 hover:ring-green-700/20">
                        <div class="aspect-video w-full bg-stone-100">
                            @if($isVideo)
                                <video src="{{ $url }}" muted preload="metadata" class="h-full w-full bg-black object-contain"></video>
                            @else
                                <img src="{{ $url }}" alt="{{ $m->name }}" class="h-full w-full object-cover">
                            @endif
                        </div>
                        <div class="p-2">
                            <div class="truncate text-xs font-medium text-stone-800 group-hover:text-green-900">{{ $m->name }}</div>
                            <div class="text-[11px] text-stone-400">{{ $m->human_readable_size }}</div>
                        </div>
                    </button>
                    @endforeach
                </div>
                @else
                <p class="py-12 text-center text-sm text-stone-500">No matching files in Media Library yet. Upload one using "+ Upload new".</p>
                @endif
            </div>
        </div>
    </div>
    @endif
</div>
