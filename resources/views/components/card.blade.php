@props(['block', 'href' => null])
@php
    $tag = $href ? 'a' : 'div';
    $title = is_array($block) ? ($block['title'] ?? '') : $block->title;
    $body = is_array($block) ? ($block['body'] ?? '') : $block->body;
    $icon = is_array($block) ? ($block['icon'] ?? 'field') : $block->icon;
    $image = is_array($block) ? (($block['image'] ?? '') ?: null) : $block->imageUrl();
@endphp
<{{ $tag }} class="card" @if($href) href="{{ $href }}" style="text-decoration:none" @endif>
<x-art :icon="$icon" :image="$image" />
<div><h3>{{ $title }}</h3><p>{{ $body }}</p></div>
</{{ $tag }}>
