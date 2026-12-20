@php
    $blocks = $page->pageBlocks->where('is_active', true)->filter(fn ($pb) => $pb->block);
    $mode = $page->header_media ?? 'none';
    $featuredImg = $mode === 'image' ? ($page->getFirstMediaUrl('featured') ?: null) : null;
    $featuredVid = $mode === 'video' ? ($page->getFirstMediaUrl('video') ?: null) : null;
    $usedHeaderMedia = false;
@endphp
<x-site-layout :title="$page->slug === 'home' ? null : $page->title.' | '.setting('site_name')" :description="$page->meta_description ?: $page->excerpt">
@if($blocks->isNotEmpty())
    @foreach($blocks as $pb)
        @php
            $isHeader = ! $usedHeaderMedia && in_array($pb->block->type, ['page_head', 'hero'], true);
            $passFeatured = $isHeader ? $featuredImg : null;
            $passVideo = $isHeader ? $featuredVid : null;
            if ($isHeader && ($passFeatured || $passVideo)) {
                $usedHeaderMedia = true;
            }
        @endphp
        <x-render-block :block="$pb->block" :page-featured="$passFeatured" :page-video="$passVideo" />
    @endforeach
@else
    @if($featuredImg || $featuredVid)
    <div class="blk blk-custom blk-light" @if($featuredImg) style="background-image:url('{{ e($featuredImg) }}')" @endif>
        @if($featuredVid)<video class="blk-vid" src="{{ $featuredVid }}" autoplay muted loop playsinline></video>@endif
        <div class="blk-ov" style="background:#000000;opacity:0.45"></div>
        <div class="blk-in">
            <div class="phead"><div class="wrap"><h1>{{ $page->title }}</h1>@if($page->excerpt)<p>{{ $page->excerpt }}</p>@endif</div></div>
        </div>
    </div>
    @else
    <div class="phead"><div class="wrap"><h1>{{ $page->title }}</h1>@if($page->excerpt)<p>{{ $page->excerpt }}</p>@endif</div></div>
    @endif
    <section><div class="wrap">
    @if($mode !== 'image' && ($img = $page->getFirstMediaUrl('featured')))<img src="{{ $img }}" alt="{{ $page->title }}" class="art" style="margin-bottom:28px;max-height:420px;object-fit:cover">@endif
    @if($mode !== 'video' && ($vid = $page->getFirstMediaUrl('video')))<video src="{{ $vid }}" controls preload="metadata" class="art" style="margin-bottom:28px;max-height:480px;background:#000"></video>@endif
    <x-paras :text="$page->body" />
    </div></section>
@endif
</x-site-layout>
