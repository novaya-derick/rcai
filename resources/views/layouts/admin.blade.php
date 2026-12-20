<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>{{ $title ?? 'Dashboard' }} | {{ setting('site_name') }} Admin</title>
@if($fav = \App\Models\SiteAsset::url('favicon'))<link rel="icon" href="{{ $fav }}">@endif
@vite('resources/css/app.css')
<x-palette :admin="true" />
</head>
<body class="bg-stone-100 text-stone-800 antialiased" x-data="{ nav: false, collapsed: localStorage.getItem('adminCollapsed') === '1', toggle() { this.collapsed = ! this.collapsed; localStorage.setItem('adminCollapsed', this.collapsed ? '1' : '0'); } }">
@php
$unread = \App\Models\Message::where('is_read', false)->count();
$links = [
    ['admin.dashboard', 'Dashboard', 'M3 12l9-9 9 9M5 10v10h5v-6h4v6h5V10', null],
    ['admin.pages', 'Pages', 'M6 3h9l4 4v14H6zM14 3v5h5M9 13h6M9 17h6', 'manage content'],
    ['admin.blocks', 'Blocks', 'M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z', 'manage content'],
    ['admin.posts', 'Posts', 'M4 5h16M4 10h16M4 15h10M4 20h7', 'manage content'],
    ['admin.media', 'Media', 'M4 5h16a1 1 0 011 1v12a1 1 0 01-1 1H4a1 1 0 01-1-1V6a1 1 0 011-1zm0 11l4.5-4.5a1 1 0 011.4 0L14 15l2.5-2.5a1 1 0 011.4 0L20 15M9 9.5a1.5 1.5 0 100-3 1.5 1.5 0 000 3z', 'manage content'],
    ['admin.settings', 'Site settings', 'M12 15a3 3 0 100-6 3 3 0 000 6zM19 12l2-1-2-4-2 1-2-2 1-2-4-2-1 2h-3l-1-2-4 2 1 2-2 2-2-1-2 4 2 1v3l-2 1 2 4 2-1 2 2-1 2 4 2 1-2h3l1 2 4-2-1-2 2-2 2 1 2-4-2-1z', 'manage settings'],
    ['admin.messages', 'Messages', 'M3 5h18v14H3zM3 7l9 6 9-6', 'manage messages'],
    ['admin.account', 'My account', 'M12 12a4 4 0 100-8 4 4 0 000 8zM4 21a8 8 0 0116 0', null],
];
@endphp

<div class="fixed inset-y-0 left-0 z-30 flex w-64 flex-col overflow-hidden bg-green-950 text-green-50 transition-all duration-200"
     :class="{ '-translate-x-full': ! nav, 'lg:translate-x-0': true, 'lg:w-16': collapsed }">
    <div class="flex h-16 shrink-0 items-center gap-3 px-4" :class="collapsed && 'lg:justify-center lg:px-0'">
        @if($logo = \App\Models\SiteAsset::url('logo'))
            <img src="{{ $logo }}" alt="" class="h-8 w-auto max-w-10 shrink-0 object-contain">
        @else
            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-yellow-400 font-extrabold text-green-950">{{ mb_substr(setting('site_name'), 0, 1) }}</span>
        @endif
        <span class="truncate text-lg font-bold" :class="collapsed && 'lg:hidden'">{{ setting('site_name') }} Admin</span>
    </div>
    <nav class="mt-2 flex-1 space-y-1 px-3" :class="collapsed && 'lg:px-2'">
        @foreach($links as [$route, $label, $icon, $perm])
        @if(! $perm || auth()->user()?->can($perm))
        <a href="{{ route($route) }}" @click="nav=false" title="{{ $label }}"
           class="relative flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs($route.'*') ? 'bg-yellow-400 text-green-950' : 'text-green-100 hover:bg-white/10' }}"
           :class="collapsed && 'lg:justify-center lg:px-0'">
            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icon }}"/></svg>
            <span class="flex-1 truncate" :class="collapsed && 'lg:hidden'">{{ $label }}</span>
            @if($route === 'admin.messages' && $unread)
                <span class="rounded-full bg-red-500 px-2 py-0.5 text-xs text-white" :class="collapsed && 'lg:absolute lg:right-1 lg:top-1 lg:px-1.5 lg:py-0 lg:text-[10px]'">{{ $unread }}</span>
            @endif
        </a>
        @endif
        @endforeach
    </nav>
    <div class="shrink-0 space-y-1 border-t border-white/10 p-3" :class="collapsed && 'lg:px-2'">
        <a href="{{ route('home') }}" target="_blank" title="View website" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm text-green-100 hover:bg-white/10" :class="collapsed && 'lg:justify-center lg:px-0'">
            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 4h6v6M20 4l-9 9M18 14v6H4V6h6"/></svg>
            <span :class="collapsed && 'lg:hidden'">View website</span>
        </a>
        <form method="POST" action="{{ route('logout') }}">@csrf
            <button title="Sign out" class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-left text-sm text-green-100 hover:bg-white/10" :class="collapsed && 'lg:justify-center lg:px-0'">
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M10 4H4v16h6M16 8l4 4-4 4M20 12H9"/></svg>
                <span :class="collapsed && 'lg:hidden'">Sign out</span>
            </button>
        </form>
    </div>
</div>
<div class="fixed inset-0 z-20 bg-black/40 lg:hidden" x-show="nav" x-cloak @click="nav=false"></div>

<div class="transition-[padding] duration-200" :class="collapsed ? 'lg:pl-16' : 'lg:pl-64'">
    <header class="sticky top-0 z-10 flex h-16 items-center gap-3 border-b border-stone-200 bg-white/90 px-4 backdrop-blur lg:px-8">
        <button class="rounded-lg p-2 hover:bg-stone-100 lg:hidden" @click="nav=true" aria-label="Menu">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
        <button class="hidden rounded-lg p-2 hover:bg-stone-100 lg:block" @click="toggle()" :aria-label="collapsed ? 'Expand sidebar' : 'Collapse sidebar'" :title="collapsed ? 'Expand sidebar' : 'Collapse sidebar'">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M9 4v16"/><path x-show="! collapsed" d="M16 10l-2 2 2 2"/><path x-show="collapsed" x-cloak d="M14 10l2 2-2 2"/></svg>
        </button>
        <h1 class="text-lg font-semibold">{{ $title ?? 'Dashboard' }}</h1>
        <span class="ml-auto text-sm text-stone-500">{{ auth()->user()->name }}</span>
    </header>
    <main class="p-4 lg:p-8">{{ $slot }}</main>
</div>
@can('manage content')
<livewire:admin.block-editor />
@endcan
@if(auth()->user()?->can('manage content') || auth()->user()?->can('manage settings'))
<livewire:admin.media-picker />
@endif
</body>
</html>
