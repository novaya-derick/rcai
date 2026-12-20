<x-site-layout :title="$post->title.' | '.setting('site_name')" :description="$post->excerpt">
<div class="phead"><div class="wrap"><h1>{{ $post->title }}</h1><p>{{ $post->published_at->format('d M Y') }}@if($post->author) &middot; {{ $post->author->name }}@endif</p></div></div>
<section><div class="wrap">
@if($img = $post->getFirstMediaUrl('cover'))<img src="{{ $img }}" alt="{{ $post->title }}" class="art" style="margin-bottom:28px;max-height:460px;object-fit:cover">@endif
@if($vid = $post->getFirstMediaUrl('video'))<video src="{{ $vid }}" controls preload="metadata" class="art" style="margin-bottom:28px;max-height:480px;background:#000"></video>@endif
<x-paras :text="$post->body" />
<p style="margin-top:32px"><a href="{{ route('blog') }}">&larr; Back to blog</a></p>
</div></section>
</x-site-layout>
