<div>
    @if($open)
    @php $input = 'mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-green-700 focus:ring-2 focus:ring-green-700/30 focus:outline-none'; @endphp
    <div class="fixed inset-0 z-40 flex items-start justify-center overflow-y-auto bg-black/50 p-4" wire:key="block-editor-modal">
        <form wire:submit="save" class="my-8 w-full max-w-3xl space-y-5 rounded-2xl bg-white p-6 shadow-2xl">
            <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                <div>
                    <h3 class="text-lg font-semibold">{{ $blockId ? 'Edit block' : 'New block' }}</h3>
                    <p class="text-xs text-stone-500">{{ $types[$type]['help'] ?? '' }}</p>
                </div>
                <button type="button" wire:click="close" class="text-2xl leading-none text-stone-400 hover:text-stone-700">&times;</button>
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium">Block name (for dashboard)</label>
                    <input type="text" wire:model="name" class="{{ $input }}">
                    @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium">Layout type</label>
                    <select wire:model.live="type" @disabled((bool) $blockId) class="{{ $input }} {{ $blockId ? 'bg-stone-50 text-stone-500' : '' }}">
                        @foreach($types as $k => $meta)<option value="{{ $k }}">{{ $meta['label'] }}</option>@endforeach
                    </select>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-6">
                @if(! in_array($type, ['hero', 'page_head', 'facts', 'flagship']))
                <div class="flex items-center gap-2 text-sm">
                    <span class="font-medium">Background:</span>
                    <select wire:model="variant" class="rounded-lg border border-stone-300 px-2.5 py-1 text-sm">
                        <option value="default">Page background</option>
                        <option value="alt">Surface (shaded)</option>
                    </select>
                </div>
                @endif
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" wire:model="isReusable" class="h-4 w-4">
                    <span>Save in reusable Blocks library (can be called on any page)</span>
                </label>
            </div>

            {{-- Dynamic fields by type --}}
            <div class="space-y-4 border-t border-stone-100 pt-4">
                @if($type === 'checklist')
                <div>
                    <label class="block text-sm font-medium">Top statement (optional)</label>
                    <textarea wire:model="data.lead" rows="2" class="{{ $input }}"></textarea>
                </div>
                @endif

                @if($type === 'funding_ask')
                <div class="grid gap-4 sm:grid-cols-3">
                    <div>
                        <label class="block text-sm font-medium">Highlight figure</label>
                        <input type="text" wire:model="data.ask_amount" placeholder="$277,400" class="{{ $input }}">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium">Description</label>
                        <input type="text" wire:model="data.ask_text" class="{{ $input }}">
                    </div>
                </div>
                @endif

                @if(in_array($type, ['hero', 'page_head', 'text', 'cards', 'steps', 'split_boxes', 'flagship', 'checklist', 'media']))
                <div>
                    <label class="block text-sm font-medium">{{ $type === 'checklist' ? 'Left column heading' : 'Heading' }}</label>
                    <input type="text" wire:model="data.title" class="{{ $input }}">
                </div>
                @endif

                @if(in_array($type, ['hero', 'page_head', 'text', 'cards', 'steps', 'split_boxes', 'flagship', 'checklist', 'media']))
                <div>
                    <label class="block text-sm font-medium">{{ $type === 'checklist' ? 'Left column text' : 'Text / paragraphs' }}</label>
                    <textarea wire:model="data.body" rows="{{ in_array($type, ['text', 'split_boxes', 'checklist']) ? 6 : 3 }}" class="{{ $input }}"></textarea>
                    @if(in_array($type, ['text', 'split_boxes', 'checklist', 'steps']))<p class="mt-1 text-xs text-stone-500">Leave a blank line between paragraphs.</p>@endif
                </div>
                @endif

                @if($type === 'steps')
                <div>
                    <label class="block text-sm font-medium">Steps subheading</label>
                    <input type="text" wire:model="data.subtitle" class="{{ $input }}">
                </div>
                @endif

                @if($type === 'checklist')
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label class="block text-sm font-medium">Right column heading</label><input type="text" wire:model="data.list_title" class="{{ $input }}"></div>
                    <div><label class="block text-sm font-medium">Right column intro</label><input type="text" wire:model="data.list_intro" class="{{ $input }}"></div>
                </div>
                @endif

                @if($type === 'contact')
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label class="block text-sm font-medium">Form heading</label><input type="text" wire:model="data.form_title" class="{{ $input }}"></div>
                    <div><label class="block text-sm font-medium">Form intro</label><input type="text" wire:model="data.form_intro" class="{{ $input }}"></div>
                </div>
                <p class="text-xs text-stone-500">Contact phone, emails, address, and contact person come from Site settings.</p>
                @endif

                @if($type === 'hero')
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label class="block text-sm font-medium">Primary button label</label><input type="text" wire:model="data.primary_label" class="{{ $input }}"></div>
                    <div><label class="block text-sm font-medium">Primary button link</label><input type="text" wire:model="data.primary_url" placeholder="/partner" class="{{ $input }}"></div>
                    <div><label class="block text-sm font-medium">Secondary button label</label><input type="text" wire:model="data.secondary_label" class="{{ $input }}"></div>
                    <div><label class="block text-sm font-medium">Secondary button link</label><input type="text" wire:model="data.secondary_url" placeholder="/programs" class="{{ $input }}"></div>
                </div>
                @endif

                @if(in_array($type, ['text', 'funding_ask']))
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label class="block text-sm font-medium">Button label (optional)</label><input type="text" wire:model="data.button_label" class="{{ $input }}"></div>
                    <div><label class="block text-sm font-medium">Button link</label><input type="text" wire:model="data.button_url" placeholder="/about" class="{{ $input }}"></div>
                </div>
                @endif

                @if($type === 'cards')
                <div>
                    <label class="block text-sm font-medium">Card click link (optional, makes every card link to a URL)</label>
                    <input type="text" wire:model="data.card_href" placeholder="/programs" class="{{ $input }}">
                </div>
                @endif

                @if(in_array($type, ['hero', 'text', 'media']))
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium">Image (optional)</label>
                        @if(! empty($data['image']))
                        <div class="mt-2 flex items-center gap-3">
                            <img src="{{ $data['image'] }}" alt="" class="h-20 w-32 rounded-lg object-cover">
                            <button type="button" wire:click="clearField('image')" class="text-xs text-red-600 hover:underline">Remove</button>
                        </div>
                        @endif
                        <button type="button" @click="$dispatch('open-media-picker', { target: 'block-editor-image', type: 'image' })" class="mt-2 rounded-lg bg-stone-100 px-3 py-1.5 text-sm font-medium text-stone-700 ring-1 ring-stone-300 hover:bg-stone-200">Choose image from Media</button>
                    </div>
                    @if($type === 'media')
                    <div>
                        <label class="block text-sm font-medium">Video (optional)</label>
                        @if(! empty($data['video']))
                        <div class="mt-2 flex items-center gap-3">
                            <video src="{{ $data['video'] }}" controls class="h-20 w-36 rounded-lg bg-black object-contain"></video>
                            <button type="button" wire:click="clearField('video')" class="text-xs text-red-600 hover:underline">Remove</button>
                        </div>
                        @endif
                        <button type="button" @click="$dispatch('open-media-picker', { target: 'block-editor-video', type: 'video' })" class="mt-2 rounded-lg bg-stone-100 px-3 py-1.5 text-sm font-medium text-stone-700 ring-1 ring-stone-300 hover:bg-stone-200">Choose video from Media</button>
                    </div>
                    @else
                    <div>
                        <label class="block text-sm font-medium">Fallback illustration (when no image)</label>
                        <select wire:model="data.art" class="{{ $input }}">
                            <option value="none">None</option>
                            <option value="sunflower">Sunflower field</option>
                            <option value="farmers">Farmers in field</option>
                        </select>
                    </div>
                    @endif
                </div>
                @endif

                {{-- Repeatable items --}}
                @if(in_array($type, ['facts', 'cards', 'steps', 'split_boxes', 'flagship', 'checklist', 'funding_ask']))
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <label class="text-sm font-semibold">Items</label>
                        <button type="button" wire:click="addItem" class="rounded-lg bg-stone-100 px-3 py-1 text-xs font-semibold text-stone-800 ring-1 ring-stone-300 hover:bg-stone-200">+ Add item</button>
                    </div>
                    @foreach(($data['items'] ?? []) as $i => $item)
                    <div class="space-y-3 rounded-xl border border-stone-200 bg-stone-50 p-3.5" wire:key="ed-item-{{ $i }}">
                        <div class="flex items-center gap-2 text-xs">
                            <span class="font-semibold text-stone-500">#{{ $i + 1 }}</span>
                            <label class="ml-2 flex items-center gap-1.5"><input type="checkbox" wire:model="data.items.{{ $i }}.is_active"> Visible</label>
                            <div class="ml-auto flex gap-1">
                                <button type="button" wire:click="moveItem({{ $i }}, 'up')" @disabled($loop->first) class="rounded px-1.5 py-0.5 hover:bg-stone-200 disabled:opacity-30">&uarr;</button>
                                <button type="button" wire:click="moveItem({{ $i }}, 'down')" @disabled($loop->last) class="rounded px-1.5 py-0.5 hover:bg-stone-200 disabled:opacity-30">&darr;</button>
                                <button type="button" wire:click="removeItem({{ $i }})" class="rounded px-2 py-0.5 text-red-600 hover:bg-red-50">Remove</button>
                            </div>
                        </div>
                        <div class="grid gap-3 sm:grid-cols-2">
                            <div class="{{ $type === 'checklist' ? 'sm:col-span-2' : '' }}">
                                <label class="block text-xs font-medium text-stone-600">{{ $type === 'facts' ? 'Number / value' : 'Title' }}</label>
                                <input type="text" wire:model="data.items.{{ $i }}.title" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-1.5 text-sm">
                            </div>
                            @if($type !== 'checklist')
                            <div>
                                <label class="block text-xs font-medium text-stone-600">Text</label>
                                <textarea wire:model="data.items.{{ $i }}.body" rows="2" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-1.5 text-sm"></textarea>
                            </div>
                            @endif
                        </div>
                        @if(in_array($type, ['cards', 'flagship', 'funding_ask']))
                        <div class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <label class="block text-xs font-medium text-stone-600">Fallback icon</label>
                                <select wire:model="data.items.{{ $i }}.icon" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-1.5 text-sm">
                                    @foreach($icons as $ik => $ilabel)<option value="{{ $ik }}">{{ $ilabel }}</option>@endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-stone-600">Photo (from Media)</label>
                                <div class="mt-1 flex items-center gap-2">
                                    @if(! empty($item['image']))
                                        <img src="{{ $item['image'] }}" alt="" class="h-9 w-14 rounded object-cover">
                                        <button type="button" wire:click="clearItemImage({{ $i }})" class="text-xs text-red-600 hover:underline">Clear</button>
                                    @endif
                                    <button type="button" @click="$dispatch('open-media-picker', { target: 'block-editor-item-{{ $i }}', type: 'image' })" class="rounded-lg bg-white px-2.5 py-1.5 text-xs font-medium text-stone-700 ring-1 ring-stone-300 hover:bg-stone-100">Choose from Media</button>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
                @endif

                @if($type === 'flagship')
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label class="block text-sm font-medium">Tags heading</label><input type="text" wire:model="data.tags_title" class="{{ $input }}"></div>
                    <div><label class="block text-sm font-medium">Tags (comma separated)</label><input type="text" wire:model="data.tags_text" placeholder="Sunflower, Maize, Sorghum" class="{{ $input }}"></div>
                </div>
                <div><label class="block text-sm font-medium">Closing note</label><textarea wire:model="data.note" rows="2" class="{{ $input }}"></textarea></div>
                @endif
            </div>

            {{-- Background & overlay (available on every block) --}}
            <details class="rounded-xl border border-stone-200 bg-stone-50 p-4" @if(! empty($data['style']['bg_color']) || ! empty($data['style']['bg_image']) || ! empty($data['style']['overlay_opacity']) || ($data['style']['text'] ?? 'auto') !== 'auto') open @endif>
                <summary class="cursor-pointer text-sm font-semibold">Background, overlay &amp; text color</summary>
                <div class="mt-4 space-y-4">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium">Background color</label>
                            <div class="mt-1 flex items-center gap-2">
                                <input type="color" wire:model.live="data.style.bg_color" class="h-9 w-12 cursor-pointer rounded border border-stone-300 bg-white p-1">
                                <input type="text" wire:model.live="data.style.bg_color" maxlength="7" placeholder="none" class="w-28 rounded-lg border border-stone-300 px-2.5 py-1.5 font-mono text-xs uppercase">
                                @if(! empty($data['style']['bg_color']))<button type="button" wire:click="$set('data.style.bg_color', '')" class="text-xs text-red-600 hover:underline">Clear</button>@endif
                            </div>
                            @error('data.style.bg_color')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium">Background image</label>
                            <div class="mt-1 flex flex-wrap items-center gap-2">
                                @if(! empty($data['style']['bg_image']))
                                    <img src="{{ $data['style']['bg_image'] }}" alt="" class="h-10 w-16 rounded object-cover">
                                    <button type="button" wire:click="$set('data.style.bg_image', '')" class="text-xs text-red-600 hover:underline">Remove</button>
                                @endif
                                <button type="button" @click="$dispatch('open-media-picker', { target: 'block-editor-bg', type: 'image' })" class="rounded-lg bg-white px-3 py-1.5 text-xs font-medium text-stone-700 ring-1 ring-stone-300 hover:bg-stone-100">Choose from Media</button>
                            </div>
                            <label class="mt-2 flex items-center gap-2 text-xs"><input type="checkbox" wire:model="data.style.fixed" class="h-3.5 w-3.5"> Fixed (parallax) background</label>
                        </div>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label class="block text-sm font-medium">Overlay color</label>
                            <div class="mt-1 flex items-center gap-2">
                                <input type="color" wire:model.live="data.style.overlay_color" class="h-9 w-12 cursor-pointer rounded border border-stone-300 bg-white p-1">
                                <input type="text" wire:model.live="data.style.overlay_color" maxlength="7" class="w-28 rounded-lg border border-stone-300 px-2.5 py-1.5 font-mono text-xs uppercase">
                            </div>
                            @error('data.style.overlay_color')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div class="sm:col-span-1">
                            <label class="block text-sm font-medium">Overlay opacity: <span class="font-mono">{{ (int) ($data['style']['overlay_opacity'] ?? 0) }}%</span></label>
                            <input type="range" min="0" max="100" step="5" wire:model.live="data.style.overlay_opacity" class="mt-2 w-full">
                        </div>
                        <div>
                            <label class="block text-sm font-medium">Text color</label>
                            <select wire:model="data.style.text" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-1.5 text-sm">
                                <option value="auto">Automatic (theme)</option>
                                <option value="light">Light text (on dark backgrounds)</option>
                                <option value="dark">Dark text (on light backgrounds)</option>
                            </select>
                        </div>
                    </div>
                    <p class="text-xs text-stone-500">Overlay darkens or tints the background image/color so text stays readable. Leave everything empty to use the default theme look.</p>
                </div>
            </details>

            <div class="flex justify-end gap-2 border-t border-stone-100 pt-4">
                <button type="button" wire:click="close" class="rounded-lg px-4 py-2 text-sm hover:bg-stone-100">Cancel</button>
                <button type="submit" class="rounded-lg bg-green-900 px-5 py-2 text-sm font-semibold text-white hover:bg-green-800">Save block</button>
            </div>
        </form>
    </div>
    @endif
</div>
