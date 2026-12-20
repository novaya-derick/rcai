<div class="space-y-6">
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach([
            ['Unread messages', $unread, route('admin.messages'), 'text-red-600'],
            ['Total messages', $totalMessages, route('admin.messages'), 'text-green-800'],
            ['Blocks', $blocks, route('admin.blocks'), 'text-green-800'],
            ['Pages', \App\Models\Page::count(), route('admin.pages'), 'text-green-800'],
        ] as [$label, $value, $url, $color])
        <a href="{{ $url }}" class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-stone-200 hover:ring-green-700">
            <div class="text-sm text-stone-500">{{ $label }}</div>
            <div class="mt-1 text-3xl font-bold {{ $color }}">{{ $value }}</div>
        </a>
        @endforeach
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
            <h2 class="mb-3 font-semibold">Latest messages</h2>
            @forelse($latest as $m)
            <a href="{{ route('admin.messages') }}" class="flex items-start justify-between gap-3 border-t border-stone-100 py-3 first:border-0">
                <div class="min-w-0">
                    <div class="truncate font-medium {{ $m->is_read ? '' : 'text-green-900' }}">{{ $m->name }} <span class="text-xs font-normal text-stone-500">· {{ $m->topic }}</span></div>
                    <div class="truncate text-sm text-stone-500">{{ $m->message }}</div>
                </div>
                <div class="shrink-0 text-xs text-stone-400">{{ $m->created_at->diffForHumans() }}</div>
            </a>
            @empty
            <p class="text-sm text-stone-500">No messages yet.</p>
            @endforelse
        </section>

        <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
            <h2 class="mb-3 font-semibold">Recently edited blocks</h2>
            @foreach($recent as $b)
            <a href="{{ $b->pages->first() ? route('admin.pages', ['edit' => $b->pages->first()->slug]) : route('admin.blocks') }}" class="flex items-center justify-between gap-3 border-t border-stone-100 py-3 first:border-0">
                <span class="truncate">{{ $b->name }}</span>
                <span class="shrink-0 rounded-full bg-stone-100 px-2 py-0.5 text-xs text-stone-600">{{ $b->typeLabel() }} · {{ $b->updated_at->diffForHumans() }}</span>
            </a>
            @endforeach
        </section>
    </div>

    <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
        <h2 class="mb-3 font-semibold">Edit a page</h2>
        <div class="flex flex-wrap gap-2">
            @can('manage content')
            @foreach(\App\Models\Page::orderBy('sort')->get() as $p)
            <a href="{{ route('admin.pages', ['edit' => $p->slug]) }}" class="rounded-lg bg-green-900 px-4 py-2 text-sm font-medium text-white hover:bg-green-800">{{ $p->title }}</a>
            @endforeach
            <a href="{{ route('admin.blocks') }}" class="rounded-lg bg-green-800 px-4 py-2 text-sm font-medium text-white hover:bg-green-700">Blocks library</a>
            <a href="{{ route('admin.media') }}" class="rounded-lg bg-stone-800 px-4 py-2 text-sm font-medium text-white hover:bg-stone-700">Media library</a>
            @endcan
            @can('manage settings')
            <a href="{{ route('admin.settings') }}" class="rounded-lg bg-yellow-400 px-4 py-2 text-sm font-medium text-green-950 hover:bg-yellow-300">Site settings</a>
            @endcan
        </div>
    </section>
</div>
