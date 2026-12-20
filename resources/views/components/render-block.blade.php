@props(['block', 'pageFeatured' => null, 'pageVideo' => null])
@php
    $d = $block->data ?? [];
    $items = collect($d['items'] ?? [])->filter(fn ($i) => $i['is_active'] ?? true)->values();
    $altClass = $block->variant === 'alt' ? 'alt' : '';

    $st = $d['style'] ?? [];
    $isHex = fn ($v) => is_string($v) && preg_match('/^#[0-9a-fA-F]{6}$/', $v);
    $safeHref = fn ($v) => is_string($v) && preg_match('#^(https?://|/|mailto:|tel:|\#)#i', trim($v)) ? trim($v) : '#';
    $safeMedia = fn ($v) => is_string($v) && preg_match('#^(https?://|/)#i', trim($v)) ? trim($v) : null;
    $bgColor = $isHex($st['bg_color'] ?? null) ? $st['bg_color'] : null;
    $ownBgImage = $safeMedia($st['bg_image'] ?? null);
    $bgVideo = $safeMedia($pageVideo);
    $bgImage = $bgVideo ? null : ($ownBgImage ?: $safeMedia($pageFeatured));
    $ovColor = $isHex($st['overlay_color'] ?? null) ? $st['overlay_color'] : '#000000';
    $ovOpacity = max(0, min(100, (int) ($st['overlay_opacity'] ?? (($bgVideo || ($bgImage && ! $ownBgImage)) ? 45 : 0))));
    $textMode = in_array($st['text'] ?? 'auto', ['light', 'dark']) ? $st['text'] : null;
    $custom = $bgColor || $bgImage || $bgVideo || $ovOpacity > 0;
    $wrapStyle = [];
    if ($bgColor) { $wrapStyle[] = 'background-color:'.$bgColor; }
    if ($bgImage) { $wrapStyle[] = "background-image:url('".e($bgImage)."')"; }
    if ($bgImage && ! empty($st['fixed'])) { $wrapStyle[] = 'background-attachment:fixed'; }
    $wrapClass = trim('blk '.($custom ? 'blk-custom ' : '').($textMode ? 'blk-'.$textMode : ''));
    $styled = $custom || $textMode;
@endphp

@if($styled)<div class="{{ $wrapClass }}" @if($wrapStyle) style="{{ implode(';', $wrapStyle) }}" @endif>
@if($bgVideo)<video class="blk-vid" src="{{ $bgVideo }}" autoplay muted loop playsinline></video>@endif
@if($ovOpacity > 0)<div class="blk-ov" style="background:{{ $ovColor }};opacity:{{ $ovOpacity / 100 }}"></div>@endif
<div class="blk-in">@endif
@switch($block->type)
    @case('hero')
    @php $hasHeroVisual = ! empty($d['image']) || (($d['art'] ?? 'sunflower') !== 'none'); @endphp
    <div @class(['hero', 'hero-full' => ! $hasHeroVisual])><div class="wrap">
        <div>
            <h1>{{ $d['title'] ?? '' }}</h1>
            @if(! empty($d['body']))<p class="lead">{{ $d['body'] }}</p>@endif
            @if(! empty($d['primary_label']) || ! empty($d['secondary_label']))
            <div class="cta">
                @if(! empty($d['primary_label']))<a class="btn p" href="{{ $safeHref($d['primary_url'] ?? '') }}">{{ $d['primary_label'] }}</a>@endif
                @if(! empty($d['secondary_label']))<a class="btn s" href="{{ $safeHref($d['secondary_url'] ?? '') }}">{{ $d['secondary_label'] }}</a>@endif
            </div>
            @endif
        </div>
        @if(! empty($d['image']))
            <img src="{{ $d['image'] }}" alt="{{ $d['title'] ?? '' }}" class="art" style="max-height:360px;object-fit:cover">
        @elseif(($d['art'] ?? 'sunflower') !== 'none')
            <svg class="art" viewBox="0 0 400 300" role="img" aria-label="Illustration of a sunflower field under a bright sun"><rect width="400" height="300" fill="#F7D774"/><rect y="150" width="400" height="150" fill="#E9B94A"/><circle cx="300" cy="80" r="42" fill="#FFF3C2"/><circle cx="300" cy="80" r="30" fill="#F2B705"/><path d="M0 170 Q100 130 200 160 T400 150 V300 H0Z" fill="#7A9A55"/><g transform="translate(0 150) scale(1 1.5)"><use href="#field" width="400" height="100"/></g><g transform="translate(0 100) scale(1 1.2)" opacity=".95"><use href="#field" width="400" height="100"/></g></svg>
        @endif
    </div></div>
    @break

    @case('page_head')
    <div class="phead"><div class="wrap">
        <h1>{{ $d['title'] ?? '' }}</h1>
        @if(! empty($d['body']))<p>{{ $d['body'] }}</p>@endif
    </div></div>
    @break

    @case('facts')
    <div class="wrap"><div class="facts">
        @foreach($items as $f)
        <div><b>{{ $f['title'] ?? '' }}</b><span>{{ $f['body'] ?? '' }}</span></div>
        @endforeach
    </div></div>
    @break

    @case('text')
    @php $hasVisual = ! empty($d['image']) || (($d['art'] ?? 'none') !== 'none'); @endphp
    <section @class([$altClass])><div class="wrap">
        @if($hasVisual)<div class="two">@endif
        <div>
            @if(! empty($d['title']))<h2>{{ $d['title'] }}</h2>@endif
            @if(! empty($d['body']))<x-paras :text="$d['body']" />@endif
            @if(! empty($d['button_label']))<a class="btn p" href="{{ $safeHref($d['button_url'] ?? '') }}">{{ $d['button_label'] }}</a>@endif
        </div>
        @if(! empty($d['image']))
            <img src="{{ $d['image'] }}" alt="{{ $d['title'] ?? '' }}" class="art" style="max-height:360px;object-fit:cover">
        @elseif(($d['art'] ?? 'none') === 'farmers')
            <svg class="art" viewBox="0 0 400 260" role="img" aria-label="Illustration of farmers working in a field"><rect width="400" height="260" fill="#CFE3C2"/><circle cx="60" cy="50" r="26" fill="#F2B705"/><path d="M0 150 Q120 110 240 140 T400 130 V260 H0Z" fill="#7A9A55"/><g fill="none" stroke="#2B5436" stroke-width="3" opacity=".6"><path d="M0 190 Q200 160 400 185"/><path d="M0 215 Q200 185 400 210"/><path d="M0 240 Q200 210 400 235"/></g><g><circle cx="140" cy="150" r="13" fill="#8A5A3B"/><path d="M122 200 q0 -42 18 -42 q18 0 18 42z" fill="#C0392B"/><circle cx="250" cy="145" r="13" fill="#6B4129"/><path d="M232 200 q0 -42 18 -42 q18 0 18 42z" fill="#F2B705"/><path d="M290 125 L318 205" stroke="#4A2F1B" stroke-width="4"/></g></svg>
        @elseif(($d['art'] ?? 'none') === 'sunflower')
            <svg class="art" viewBox="0 0 400 300" role="img" aria-label="Illustration of a sunflower field"><rect width="400" height="300" fill="#F7D774"/><rect y="150" width="400" height="150" fill="#E9B94A"/><circle cx="300" cy="80" r="42" fill="#FFF3C2"/><circle cx="300" cy="80" r="30" fill="#F2B705"/><path d="M0 170 Q100 130 200 160 T400 150 V300 H0Z" fill="#7A9A55"/><g transform="translate(0 150) scale(1 1.5)"><use href="#field" width="400" height="100"/></g><g transform="translate(0 100) scale(1 1.2)" opacity=".95"><use href="#field" width="400" height="100"/></g></svg>
        @endif
        @if($hasVisual)</div>@endif
    </div></section>
    @break

    @case('cards')
    <section @class([$altClass])><div class="wrap">
        @if(! empty($d['title']))<h2>{{ $d['title'] }}</h2>@endif
        @if(! empty($d['body']))<p>{{ $d['body'] }}</p>@endif
        <div class="cards">
            @foreach($items as $b)
                <x-card :block="$b" :href="! empty($d['card_href']) ? $safeHref($d['card_href']) : null" />
            @endforeach
        </div>
    </div></section>
    @break

    @case('steps')
    <section @class([$altClass])><div class="wrap">
        @if(! empty($d['title']))<h2>{{ $d['title'] }}</h2>@endif
        @if(! empty($d['body']))<x-paras :text="$d['body']" />@endif
        @if(! empty($d['subtitle']))<h3 style="margin-top:36px">{{ $d['subtitle'] }}</h3>@endif
        <div class="steps">
            @foreach($items as $s)
            <div><i>{{ $loop->iteration }}</i><h3>{{ $s['title'] ?? '' }}</h3><p>{{ $s['body'] ?? '' }}</p></div>
            @endforeach
        </div>
    </div></section>
    @break

    @case('split_boxes')
    <section @class([$altClass])><div class="wrap"><div class="two">
        <div>
            @if(! empty($d['title']))<h2>{{ $d['title'] }}</h2>@endif
            @if(! empty($d['body']))<x-paras :text="$d['body']" />@endif
        </div>
        <div>
            @foreach($items as $v)
            <div class="vm"><h3>{{ $v['title'] ?? '' }}</h3><p>{{ $v['body'] ?? '' }}</p></div>
            @endforeach
        </div>
    </div></div></section>
    @break

    @case('flagship')
    @php $tags = is_array($d['tags'] ?? null) ? $d['tags'] : array_filter(array_map('trim', explode(',', (string) ($d['tags'] ?? '')))); @endphp
    <section class="flag"><div class="wrap">
        @if(! empty($d['title']))<h2>{{ $d['title'] }}</h2>@endif
        @if(! empty($d['body']))<p>{{ $d['body'] }}</p>@endif
        @if($items->isNotEmpty())
        <div class="cards">
            @foreach($items as $b)<x-card :block="$b" />@endforeach
        </div>
        @endif
        @if(! empty($d['tags_title']))<h3 style="margin-top:40px">{{ $d['tags_title'] }}</h3>@endif
        @if(! empty($tags))
        <ul class="chips">@foreach($tags as $t)<li>{{ $t }}</li>@endforeach</ul>
        @endif
        @if(! empty($d['note']))<p style="margin-top:24px">{{ $d['note'] }}</p>@endif
    </div></section>
    @break

    @case('checklist')
    <section @class([$altClass])><div class="wrap">
        @if(! empty($d['lead']))<p>{{ $d['lead'] }}</p>@endif
        <div class="two" style="margin-top:28px">
            <div>
                @if(! empty($d['title']))<h3>{{ $d['title'] }}</h3>@endif
                @if(! empty($d['body']))<x-paras :text="$d['body']" />@endif
            </div>
            <div>
                @if(! empty($d['list_title']))<h3>{{ $d['list_title'] }}</h3>@endif
                @if(! empty($d['list_intro']))<p>{{ $d['list_intro'] }}</p>@endif
                <ul class="pol">
                    @foreach($items as $p)<li>{{ $p['title'] ?? '' }}</li>@endforeach
                </ul>
            </div>
        </div>
    </div></section>
    @break

    @case('funding_ask')
    <section @class([$altClass])><div class="wrap">
        @if(! empty($d['ask_amount']) || ! empty($d['ask_text']))
        <div class="ask"><b>{{ $d['ask_amount'] ?? '' }}</b><span>{{ $d['ask_text'] ?? '' }}</span></div>
        @endif
        @if($items->isNotEmpty())
        <div class="cards">@foreach($items as $b)<x-card :block="$b" />@endforeach</div>
        @endif
        @if(! empty($d['button_label']))
        <p style="margin-top:32px"><a class="btn p" href="{{ $safeHref($d['button_url'] ?? '') }}">{{ $d['button_label'] }}</a></p>
        @endif
    </div></section>
    @break

    @case('contact')
    <section @class([$altClass])><div class="wrap"><div class="two">
        <div>
            <h2>Reach us directly</h2>
            <div class="cc">
                <a href="tel:{{ preg_replace('/[^+\d]/', '', setting('phone')) }}"><span class="ic"><svg viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg></span><div><b>Call</b><span class="t">{{ setting('phone') }}</span></div></a>
                <div><span class="ic"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg></span><div><b>Email</b>
                @foreach(['email_primary','email_secondary'] as $k)@if(setting($k))<span class="t"><a href="mailto:{{ setting($k) }}">{{ setting($k) }}</a></span>@endif @endforeach</div></div>
                <div><span class="ic"><svg viewBox="0 0 24 24"><path d="M12 21s7-6.2 7-11a7 7 0 0 0-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></svg></span><div><b>Visit our head office</b><span class="t">{{ setting('address') }}</span></div></div>
                <div><span class="ic"><svg viewBox="0 0 24 24"><rect x="3" y="8" width="18" height="12" rx="1"/><path d="M3 8l9-5 9 5"/></svg></span><div><b>Write to us</b><span class="t">{{ setting('po_box') }}</span></div></div>
            </div>
            <p class="person">Contact person: <b>{{ setting('contact_person') }}</b>, {{ setting('contact_person_role') }}</p>
        </div>
        <livewire:contact-form :heading="$d['form_title'] ?? null" :intro-text="$d['form_intro'] ?? null" />
    </div></div></section>
    @break

    @case('media')
    <section @class([$altClass])><div class="wrap">
        @if(! empty($d['title']))<h2>{{ $d['title'] }}</h2>@endif
        @if(! empty($d['image']))<img src="{{ $d['image'] }}" alt="{{ $d['title'] ?? '' }}" class="art" style="margin-bottom:20px;max-height:460px;object-fit:cover">@endif
        @if(! empty($d['video']))<video src="{{ $d['video'] }}" controls preload="metadata" class="art" style="margin-bottom:20px;max-height:480px;background:#000"></video>@endif
        @if(! empty($d['body']))<x-paras :text="$d['body']" />@endif
    </div></section>
    @break
@endswitch
@if($styled)</div></div>@endif
