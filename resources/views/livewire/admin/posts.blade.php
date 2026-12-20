@php /** @var \App\Models\Post|null $current */ @endphp
<div class="w-full space-y-4">
    @if(session('status'))
    <div class="rounded-lg bg-green-100 px-4 py-3 text-sm text-green-900" x-data x-init="setTimeout(() => $el.remove(), 4000)">{{ session('status') }}</div>
    @endif

    @if(! $editing)
    <div class="flex flex-wrap items-center gap-3">
        <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search posts..." class="w-full max-w-xs rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm focus:outline-none">
        <button wire:click="create" class="ml-auto rounded-lg bg-green-900 px-4 py-2 text-sm font-semibold text-white hover:bg-green-800">+ New post</button>
    </div>

    <div class="overflow-x-auto rounded-2xl bg-white shadow-sm ring-1 ring-stone-200">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-stone-200 text-xs uppercase text-stone-500">
                <tr><th class="px-5 py-3">Title</th><th class="px-5 py-3">Author</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Published</th><th class="px-5 py-3 text-right">Actions</th></tr>
            </thead>
            <tbody>
            @forelse($posts as $p)
            <tr class="border-b border-stone-100 last:border-0" wire:key="p-{{ $p->id }}">
                <td class="px-5 py-3 font-medium">{{ $p->title }}</td>
                <td class="px-5 py-3 text-stone-500">{{ $p->author?->name ?? '-' }}</td>
                <td class="px-5 py-3"><span class="rounded-full px-2.5 py-0.5 text-xs {{ $p->status === 'published' ? 'bg-green-100 text-green-900' : 'bg-stone-100 text-stone-600' }}">{{ ucfirst($p->status) }}</span></td>
                <td class="px-5 py-3 text-stone-500">{{ $p->published_at?->format('d M Y') }}</td>
                <td class="px-5 py-3 text-right">
                    <div class="inline-flex items-center justify-end gap-1">
                        @if($p->status === 'published')
                        <a href="{{ route('blog.show', $p->slug) }}" target="_blank" title="View post" aria-label="View post" class="rounded-lg p-1.5 text-stone-500 hover:bg-stone-100 hover:text-stone-800"><x-icon name="view" /></a>
                        @endif
                        <button type="button" wire:click="edit({{ $p->id }})" title="Edit post" aria-label="Edit post" class="rounded-lg p-1.5 text-green-800 hover:bg-green-50"><x-icon name="edit" /></button>
                        <button type="button" wire:click="delete({{ $p->id }})" wire:confirm="Delete this post?" title="Delete post" aria-label="Delete post" class="rounded-lg p-1.5 text-red-600 hover:bg-red-50"><x-icon name="delete" /></button>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-5 py-6 text-stone-500">No posts yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $posts->links() }}
    @else
    <div class="flex items-center justify-between">
        <button type="button" wire:click="cancel" class="text-sm font-medium text-stone-600 hover:text-green-900">&larr; Back to posts</button>
        @if($current && $current->status === 'published')
            <a href="{{ route('blog.show', $current->slug) }}" target="_blank" class="text-sm font-medium text-green-800 hover:underline">View post &nearr;</a>
        @endif
    </div>
    <form wire:submit="save" class="w-full space-y-5 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-200">
        <h2 class="text-lg font-semibold">{{ $postId ? 'Edit post' : 'New post' }}</h2>
        <div class="grid gap-5 md:grid-cols-2">
            <div><label class="block text-sm font-medium">Title</label><input type="text" wire:model="form.title" class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 focus:border-green-700 focus:ring-2 focus:ring-green-700/30 focus:outline-none">@error('form.title')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
            <div><label class="block text-sm font-medium">Slug (URL)</label><input type="text" wire:model="form.slug" placeholder="auto from title" class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 focus:border-green-700 focus:ring-2 focus:ring-green-700/30 focus:outline-none">@error('form.slug')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
        </div>
        <div><label class="block text-sm font-medium">Excerpt</label><textarea wire:model="form.excerpt" rows="2" class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 focus:border-green-700 focus:ring-2 focus:ring-green-700/30 focus:outline-none"></textarea>@error('form.excerpt')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
        <div><label class="block text-sm font-medium">Content <span class="font-normal text-stone-500">(separate paragraphs with a blank line)</span></label><textarea wire:model="form.body" rows="14" class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 focus:border-green-700 focus:ring-2 focus:ring-green-700/30 focus:outline-none"></textarea></div>
        <div class="grid gap-5 md:grid-cols-2">
            <div><label class="block text-sm font-medium">Status</label><select wire:model="form.status" class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 focus:border-green-700 focus:ring-2 focus:ring-green-700/30 focus:outline-none"><option value="draft">Draft</option><option value="published">Published</option></select></div>
            <div><label class="block text-sm font-medium">Publish date</label><input type="datetime-local" wire:model="form.published_at" class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 focus:border-green-700 focus:ring-2 focus:ring-green-700/30 focus:outline-none">@error('form.published_at')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
        </div>
        <div class="grid gap-6 md:grid-cols-2">
            <div>
                <label class="block text-sm font-medium">Cover image</label>
                <div class="mt-2 flex flex-wrap items-center gap-3">
                    @if($cover)<img src="{{ $cover->temporaryUrl() }}" class="h-20 w-32 rounded-lg object-cover" alt="">
                    @elseif($pickedCover)<img src="{{ $pickedCover }}" class="h-20 w-32 rounded-lg object-cover" alt="">
                    @elseif($current && $current->getFirstMediaUrl('cover'))<img src="{{ $current->getFirstMediaUrl('cover') }}" class="h-20 w-32 rounded-lg object-cover" alt="">@endif
                    @if($cover || $pickedCover || ($current && $current->getFirstMediaUrl('cover')))
                    <button type="button" wire:click="removeImage('cover')" class="text-sm text-red-600 hover:underline">Remove</button>
                    @endif
                </div>
                <div class="mt-2 flex flex-wrap items-center gap-2">
                    <button type="button" @click="$dispatch('open-media-picker', { target: 'post-cover', type: 'image' })" class="rounded-lg bg-stone-100 px-3 py-1.5 text-sm font-medium text-stone-700 ring-1 ring-stone-300 hover:bg-stone-200">Choose from Media</button>
                    <input type="file" wire:model="cover" accept="image/*" class="text-sm">
                </div>
                @error('cover')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium">Video (optional)</label>
                <div class="mt-2 flex flex-wrap items-center gap-3">
                    @if($video)<video src="{{ $video->temporaryUrl() }}" controls class="h-20 w-36 rounded-lg bg-black object-contain"></video>
                    @elseif($pickedVideo)<video src="{{ $pickedVideo }}" controls class="h-20 w-36 rounded-lg bg-black object-contain"></video>
                    @elseif($current && $current->getFirstMediaUrl('video'))<video src="{{ $current->getFirstMediaUrl('video') }}" controls class="h-20 w-36 rounded-lg bg-black object-contain"></video>@endif
                    @if($video || $pickedVideo || ($current && $current->getFirstMediaUrl('video')))
                    <button type="button" wire:click="removeImage('video')" class="text-sm text-red-600 hover:underline">Remove</button>
                    @endif
                </div>
                <div class="mt-2 flex flex-wrap items-center gap-2">
                    <button type="button" @click="$dispatch('open-media-picker', { target: 'post-video', type: 'video' })" class="rounded-lg bg-stone-100 px-3 py-1.5 text-sm font-medium text-stone-700 ring-1 ring-stone-300 hover:bg-stone-200">Choose from Media</button>
                    <input type="file" wire:model="video" accept="video/*" class="text-sm">
                </div>
                @error('video')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="flex gap-3">
            <button type="submit" class="rounded-lg bg-green-900 px-6 py-2.5 font-semibold text-white hover:bg-green-800">Save post</button>
            <button type="button" wire:click="cancel" class="rounded-lg px-6 py-2.5 ring-1 ring-stone-300">Cancel</button>
        </div>
    </form>
    @endif
</div>
