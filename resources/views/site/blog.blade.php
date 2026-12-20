<x-site-layout :title="'Blog | '.setting('site_name')">
<div class="phead"><div class="wrap"><h1>Blog</h1><p>News and stories from {{ setting('site_name') }}.</p></div></div>
<section><div class="wrap">
@if($posts->count())
<div class="cards" style="margin-top:0">
@foreach($posts as $p)
<a class="card" href="{{ route('blog.show', $p->slug) }}" style="text-decoration:none">
@if($img = $p->getFirstMediaUrl('cover'))<img src="{{ $img }}" alt="" style="width:100%;height:180px;object-fit:cover">@endif
<div><small style="color:var(--muted)">{{ $p->published_at->format('d M Y') }}</small><h3 style="margin-top:4px">{{ $p->title }}</h3><p>{{ $p->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($p->body), 140) }}</p></div>
</a>
@endforeach
</div>
@if($posts->hasPages())
<div class="cta" style="justify-content:space-between;align-items:center">
    @if($posts->onFirstPage())<span></span>@else<a class="btn p" href="{{ $posts->previousPageUrl() }}">&larr; Newer posts</a>@endif
    @if($posts->hasMorePages())<a class="btn p" href="{{ $posts->nextPageUrl() }}">Older posts &rarr;</a>@endif
</div>
@endif
@else
<p>No posts yet. Please check back soon.</p>
@endif
</div></section>
</x-site-layout>
