<div class="w-full space-y-4">
    <div class="flex gap-2">
        @foreach(['all' => 'All', 'unread' => 'Unread'] as $k => $l)
        <button wire:click="$set('filter','{{ $k }}')" class="rounded-lg px-4 py-2 text-sm font-medium {{ $filter === $k ? 'bg-green-900 text-white' : 'bg-white ring-1 ring-stone-200' }}">{{ $l }}</button>
        @endforeach
    </div>

    <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-stone-200">
        @forelse($messages as $m)
        <div class="border-b border-stone-100 last:border-0" wire:key="m-{{ $m->id }}">
            <button wire:click="open({{ $m->id }})" class="flex w-full items-start gap-3 px-5 py-4 text-left hover:bg-stone-50">
                <span class="mt-2 h-2 w-2 shrink-0 rounded-full {{ $m->is_read ? 'bg-transparent' : 'bg-red-500' }}"></span>
                <span class="min-w-0 flex-1">
                    <span class="block {{ $m->is_read ? '' : 'font-semibold' }}">{{ $m->name }} <span class="text-xs font-normal text-stone-500">· {{ $m->topic }}</span></span>
                    <span class="block truncate text-sm text-stone-500">{{ $m->message }}</span>
                </span>
                <span class="shrink-0 text-xs text-stone-400">{{ $m->created_at->format('d M Y H:i') }}</span>
            </button>
            @if($openId === $m->id)
            <div class="space-y-3 bg-stone-50 px-5 py-4 text-sm">
                <div><span class="text-stone-500">Reply to:</span> <b>{{ $m->contact }}</b></div>
                <p class="whitespace-pre-line">{{ $m->message }}</p>
                <div class="flex items-center gap-1">
                    @if(filter_var($m->contact, FILTER_VALIDATE_EMAIL))
                    <a href="mailto:{{ $m->contact }}?subject={{ rawurlencode('Re: RCAI - '.$m->topic) }}" title="Reply by email" aria-label="Reply by email" class="rounded-lg p-1.5 text-green-900 ring-1 ring-green-200 hover:bg-green-50"><x-icon name="reply" /></a>
                    @endif
                    <button type="button" wire:click="toggleRead({{ $m->id }})" title="Mark {{ $m->is_read ? 'unread' : 'read' }}" aria-label="Mark {{ $m->is_read ? 'unread' : 'read' }}" class="rounded-lg p-1.5 text-stone-600 ring-1 ring-stone-200 hover:bg-stone-100"><x-icon :name="$m->is_read ? 'mail' : 'mail-open'" /></button>
                    <button type="button" wire:click="delete({{ $m->id }})" wire:confirm="Delete this message?" title="Delete message" aria-label="Delete message" class="rounded-lg p-1.5 text-red-600 ring-1 ring-red-200 hover:bg-red-50"><x-icon name="delete" /></button>
                </div>
            </div>
            @endif
        </div>
        @empty
        <p class="p-6 text-sm text-stone-500">No messages.</p>
        @endforelse
    </div>

    {{ $messages->links() }}
</div>
