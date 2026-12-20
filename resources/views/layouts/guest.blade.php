<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>{{ $title ?? 'Sign in' }} | {{ setting('site_name') }}</title>
@if($fav = \App\Models\SiteAsset::url('favicon'))<link rel="icon" href="{{ $fav }}">@endif
@vite('resources/css/app.css')
<x-palette :admin="true" />
</head>
<body class="min-h-screen bg-stone-100 text-stone-800 antialiased flex items-center justify-center p-4">
<div class="w-full max-w-sm">
    <div class="mb-6 text-center">
        @if($logo = \App\Models\SiteAsset::url('logo'))<img src="{{ $logo }}" alt="" class="mx-auto mb-3 h-14 w-auto">@else<div class="mx-auto mb-3 grid h-14 w-14 place-items-center rounded-2xl bg-green-900 text-2xl font-extrabold text-yellow-400">{{ mb_substr(setting('site_name'),0,1) }}</div>@endif
        <h1 class="text-2xl font-bold">{{ setting('site_name') }} Dashboard</h1>
        <p class="text-sm text-stone-500">Sign in to manage the website</p>
    </div>
    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-200">{{ $slot }}</div>
    <p class="mt-4 text-center text-sm"><a href="{{ route('home') }}" class="text-stone-500 hover:text-green-800">&larr; Back to website</a></p>
</div>
</body>
</html>
