@php
    $tabs = ['Branding' => 'branding'];
    foreach ($groups as $g => $_) { $tabs[$g] = \Illuminate\Support\Str::slug($g); }
    $input = 'mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm focus:border-green-700 focus:ring-2 focus:ring-green-700/30 focus:outline-none';
    $v = $values;
@endphp
<form wire:submit="save" class="w-full" x-data="{ tab: new URLSearchParams(location.search).get('tab') || 'branding' }">
    @if($errors->any())
    <div class="mb-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700 ring-1 ring-red-200">Some fields need attention. Please check the highlighted messages in each tab.</div>
    @endif

    <div class="grid gap-6 lg:grid-cols-[220px_1fr]">
        {{-- Tab navigation --}}
        <nav class="flex gap-2 overflow-x-auto lg:flex-col lg:overflow-visible" aria-label="Settings sections">
            @foreach($tabs as $label => $slug)
            <button type="button" @click="tab = '{{ $slug }}'"
                    :class="tab === '{{ $slug }}' ? 'bg-green-900 text-white shadow-sm' : 'bg-white text-stone-700 ring-1 ring-stone-200 hover:ring-green-700'"
                    class="whitespace-nowrap rounded-lg px-4 py-2.5 text-left text-sm font-medium">{{ $label }}</button>
            @endforeach
        </nav>

        <div class="min-w-0 space-y-6">
            {{-- Branding --}}
            <section x-show="tab === 'branding'" class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-200">
                <h2 class="font-semibold">Branding</h2>
                <p class="mb-5 text-sm text-stone-500">Logo and favicon shown across the website and dashboard.</p>
                <div class="grid gap-6 md:grid-cols-2">
                    @foreach(['logo' => ['Site logo', 'image/*', $pickedLogo], 'favicon' => ['Favicon (PNG, ICO, WebP)', '.png,.ico,.webp', $pickedFavicon]] as $field => [$label, $accept, $picked])
                    @php $current = \App\Models\SiteAsset::instance()->getFirstMediaUrl($field); @endphp
                    <div class="rounded-xl border border-stone-200 p-4">
                        <label class="block text-sm font-medium" for="s-{{ $field }}">{{ $label }}</label>
                        <div class="mt-3 flex items-center gap-4">
                            <div class="grid h-20 w-20 shrink-0 place-items-center overflow-hidden rounded-lg bg-stone-100 ring-1 ring-stone-200">
                                @if($this->{$field})
                                    <img src="{{ $this->{$field}->temporaryUrl() }}" class="max-h-full max-w-full" alt="">
                                @elseif($picked)
                                    <img src="{{ $picked }}" class="max-h-full max-w-full" alt="">
                                @elseif($current)
                                    <img src="{{ $current }}" class="max-h-full max-w-full" alt="">
                                @else
                                    <span class="text-xs text-stone-400">None</span>
                                @endif
                            </div>
                            <div class="space-y-2">
                                <button type="button" @click="$dispatch('open-media-picker', { target: '{{ $field }}', type: 'image' })" class="rounded-lg bg-stone-100 px-3 py-1.5 text-sm font-medium text-stone-700 ring-1 ring-stone-300 hover:bg-stone-200">Choose from Media</button>
                                @if($current || $picked)
                                <button type="button" wire:click="removeMedia('{{ $field }}')" wire:confirm="Remove this file?" class="block text-sm text-red-600 hover:underline">Remove</button>
                                @endif
                            </div>
                        </div>
                        <input id="s-{{ $field }}" type="file" wire:model="{{ $field }}" accept="{{ $accept }}" class="mt-3 block w-full text-xs text-stone-500">
                        @error($field)<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    @endforeach
                </div>
            </section>

            {{-- Setting groups --}}
            @foreach($groups as $group => $fields)
            @php $slug = \Illuminate\Support\Str::slug($group); $isPalette = $group === 'Color palette'; @endphp
            <section x-show="tab === '{{ $slug }}'" x-cloak class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-200">
                <div class="mb-5 flex flex-wrap items-center justify-between gap-2">
                    <h2 class="font-semibold">{{ $group }}</h2>
                    @if($isPalette)<button type="button" wire:click="resetPalette" class="text-sm text-stone-500 hover:underline">Reset to defaults</button>@endif
                </div>

                @if($isPalette)
                <div class="mb-6 overflow-hidden rounded-xl ring-1 ring-stone-200">
                    <div class="flex items-center justify-between px-4 py-3 text-sm font-semibold" style="background: {{ $v['color_primary'] ?? '#254d32' }}; color: #fff">
                        <span>Header preview</span>
                        <span class="rounded px-2.5 py-1 text-xs" style="background: {{ $v['color_accent'] ?? '#f2b705' }}; color: #1c2a1e">Button</span>
                    </div>
                    <div class="p-4 text-sm" style="background: {{ $v['color_background'] ?? '#f3f5ec' }}; color: {{ $v['color_text'] ?? '#1c2a1e' }}">
                        <p class="mb-3 font-semibold">Page text on the background color.</p>
                        <div class="rounded-lg p-3" style="background: {{ $v['color_surface'] ?? '#e5ead6' }}">Card / alternate section surface.</div>
                    </div>
                </div>
                @endif

                <div class="grid gap-x-6 gap-y-5 md:grid-cols-2">
                    @foreach($fields as $key => [$label, $type])
                    @if($type === 'tags')
                    <div class="md:col-span-2">
                        <div class="flex items-center justify-between">
                            <label class="block text-sm font-medium">{{ $label }}</label>
                            <button type="button" wire:click="addTag('{{ $key }}')" class="rounded-lg bg-stone-100 px-3 py-1 text-xs font-semibold text-stone-800 ring-1 ring-stone-300 hover:bg-stone-200">+ Add tag</button>
                        </div>
                        <p class="mt-1 text-xs text-stone-500">Each tag can link to a page (e.g. https://sdgs.un.org/goals/goal1). Linked tags open in a new tab on the website.</p>
                        <div class="mt-3 space-y-2">
                            @forelse($tagLists[$key] ?? [] as $i => $tag)
                            <div class="grid gap-2 rounded-xl border border-stone-200 bg-stone-50 p-3 sm:grid-cols-[1fr_2fr_auto]" wire:key="tag-{{ $key }}-{{ $i }}">
                                <div>
                                    <input type="text" wire:model="tagLists.{{ $key }}.{{ $i }}.label" placeholder="Label (e.g. SDG 1)" class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm focus:border-green-700 focus:outline-none">
                                    @error("tagLists.$key.$i.label")<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <input type="text" wire:model="tagLists.{{ $key }}.{{ $i }}.url" placeholder="https://... (optional link)" class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm focus:border-green-700 focus:outline-none">
                                    @error("tagLists.$key.$i.url")<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                                </div>
                                <button type="button" wire:click="removeTag('{{ $key }}', {{ $i }})" title="Remove tag" aria-label="Remove tag" class="inline-flex items-center justify-center rounded-lg p-2 text-red-600 ring-1 ring-red-200 hover:bg-red-50"><x-icon name="delete" /></button>
                            </div>
                            @empty
                            <p class="rounded-lg bg-stone-50 px-3 py-4 text-sm text-stone-500">No tags yet. Click "+ Add tag".</p>
                            @endforelse
                        </div>
                    </div>
                    @continue
                    @endif
                    <div class="{{ $type === 'textarea' ? 'md:col-span-2' : '' }}">
                        <label class="block text-sm font-medium" for="s-{{ $key }}">{{ $label }}</label>
                        @if($type === 'color')
                        <div class="mt-1 flex items-center gap-3">
                            <input id="s-{{ $key }}" type="color" wire:model.live="values.{{ $key }}" class="h-10 w-14 cursor-pointer rounded border border-stone-300 bg-white p-1">
                            <input type="text" wire:model.live="values.{{ $key }}" maxlength="7" class="w-32 rounded-lg border border-stone-300 px-3 py-2 font-mono text-sm uppercase focus:border-green-700 focus:outline-none" aria-label="{{ $label }} hex">
                        </div>
                        @elseif($type === 'textarea')
                        <textarea id="s-{{ $key }}" wire:model="values.{{ $key }}" rows="3" class="{{ $input }}"></textarea>
                        @else
                        <input id="s-{{ $key }}" type="text" wire:model="values.{{ $key }}" class="{{ $input }}">
                        @endif
                        @error("values.$key")<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    @endforeach
                </div>
            </section>
            @endforeach
        </div>
    </div>

    {{-- Sticky save bar --}}
    <div class="sticky bottom-0 z-20 -mx-4 mt-6 border-t border-stone-200 bg-white/95 px-4 py-3 backdrop-blur lg:-mx-8 lg:px-8">
        <div class="flex items-center justify-end gap-4">
            @if($saved)
            <span class="text-sm font-medium text-green-800" x-data x-init="setTimeout(() => $wire.set('saved', false), 4000)">&#10003; Settings saved</span>
            @endif
            <span wire:loading wire:target="save" class="text-sm text-stone-500">Saving...</span>
            <button type="submit" wire:loading.attr="disabled" wire:target="save" class="rounded-lg bg-green-900 px-6 py-2.5 text-sm font-semibold text-white hover:bg-green-800 disabled:opacity-60">Save settings</button>
        </div>
    </div>
</form>
