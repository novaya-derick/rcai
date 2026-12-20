<div class="w-full space-y-4">
    @if($notice)
    <div class="flex items-center justify-between rounded-lg bg-green-100 px-4 py-3 text-sm text-green-900" x-data x-init="setTimeout(() => $wire.set('notice', null), 4000)">
        <span>{{ $notice }}</span>
        <button type="button" wire:click="$set('notice', null)" class="font-bold">&times;</button>
    </div>
    @endif

    <div class="flex flex-wrap items-center gap-3">
        <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search blocks..." class="w-full max-w-xs rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm focus:outline-none">
        <select wire:model.live="typeFilter" class="rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm focus:outline-none">
            <option value="all">All types</option>
            @foreach($types as $k => $meta)<option value="{{ $k }}">{{ $meta['label'] }}</option>@endforeach
        </select>
        <button type="button" @click="$dispatch('open-block-editor', { isReusable: true })" class="ml-auto rounded-lg bg-green-900 px-4 py-2 text-sm font-semibold text-white hover:bg-green-800">+ New block</button>
    </div>

    <div class="overflow-x-auto rounded-2xl bg-white shadow-sm ring-1 ring-stone-200">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-stone-200 text-xs uppercase text-stone-500">
                <tr><th class="px-5 py-3">Block</th><th class="px-5 py-3">Type</th><th class="px-5 py-3">Used on pages</th><th class="px-5 py-3">Library</th><th class="px-5 py-3 text-right">Actions</th></tr>
            </thead>
            <tbody>
            @forelse($blocks as $b)
            <tr class="border-b border-stone-100 last:border-0" wire:key="cb-{{ $b->id }}">
                <td class="px-5 py-3 font-medium">{{ $b->name }}</td>
                <td class="px-5 py-3"><span class="rounded-full bg-stone-100 px-2.5 py-0.5 text-xs text-stone-700">{{ $b->typeLabel() }}</span></td>
                <td class="px-5 py-3 text-stone-500">
                    @if($b->pages->isNotEmpty())
                        @foreach($b->pages as $pg)
                            <a href="{{ route('admin.pages', ['edit' => $pg->slug]) }}" class="mr-1.5 inline-block rounded bg-green-50 px-2 py-0.5 text-xs font-medium text-green-800 hover:underline">{{ $pg->title }}</a>
                        @endforeach
                    @else
                        <span class="text-xs text-stone-400">Not placed yet</span>
                    @endif
                </td>
                <td class="px-5 py-3 text-xs text-stone-500">{{ $b->is_reusable ? 'Reusable' : 'Page-only' }}</td>
                <td class="px-5 py-3 text-right">
                    <div class="inline-flex items-center justify-end gap-1">
                        <button type="button" @click="$dispatch('open-block-editor', { blockId: {{ $b->id }} })" title="Edit block" aria-label="Edit block" class="rounded-lg p-1.5 text-green-800 hover:bg-green-50"><x-icon name="edit" /></button>
                        <button type="button" wire:click="duplicate({{ $b->id }})" title="Duplicate block" aria-label="Duplicate block" class="rounded-lg p-1.5 text-stone-600 hover:bg-stone-100"><x-icon name="duplicate" /></button>
                        <button type="button" wire:click="delete({{ $b->id }})" wire:confirm="Delete this block? It will also be removed from any pages using it." title="Delete block" aria-label="Delete block" class="rounded-lg p-1.5 text-red-600 hover:bg-red-50"><x-icon name="delete" /></button>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-5 py-6 text-stone-500">No blocks yet. Click "+ New block" to create one.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $blocks->links() }}
</div>
