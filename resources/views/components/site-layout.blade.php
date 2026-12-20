@props(['title' => null, 'description' => null])
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>{{ $title ?: setting('site_title') }}</title>
<meta name="description" content="{{ $description ?: setting('meta_description') }}">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
@if($fav = \App\Models\SiteAsset::url('favicon'))<link rel="icon" href="{{ $fav }}">@endif
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;700;800&family=Figtree:wght@400;500;600&display=swap">
@vite('resources/css/site.css')
<x-palette />
</head>
<body>
@php
    $publishedPages = \App\Models\Page::published()->where(fn ($q) => $q->where('show_in_menu', true)->orWhere('show_in_footer', true))->orderBy('sort')->orderBy('id')->get();
    $menuPages = $publishedPages->where('show_in_menu', true);
    $footerPages = $publishedPages->where('show_in_footer', true);
    $hasPosts = \App\Models\Post::published()->exists();
@endphp
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
<defs>
<symbol id="sf" viewBox="-30 -30 60 60"><g fill="#F2B705">@foreach([0,45,90,135,180,225,270,315] as $r)<ellipse rx="6" ry="14" cy="-16" transform="rotate({{ $r }})"/>@endforeach</g><circle r="10" fill="#4A2F1B"/></symbol>
<symbol id="field" viewBox="0 0 400 100"><path d="M0 60 Q100 40 200 55 T400 50 V100 H0Z" fill="#3A6B45"/><g stroke="#2B5436" stroke-width="3"><path d="M30 100V62M90 100V58M150 100V64M210 100V58M270 100V63M330 100V57M375 100V62"/></g><g><use href="#sf" x="12" y="40" width="36" height="36"/><use href="#sf" x="72" y="36" width="36" height="36"/><use href="#sf" x="132" y="42" width="36" height="36"/><use href="#sf" x="192" y="36" width="36" height="36"/><use href="#sf" x="252" y="41" width="36" height="36"/><use href="#sf" x="312" y="35" width="36" height="36"/><use href="#sf" x="357" y="40" width="36" height="36"/></g></symbol>
</defs></svg>

<header class="nav"><div class="wrap">
<a class="brand" href="{{ route('home') }}" @if(setting('tagline')) title="{{ setting('tagline') }}" @endif style="display:inline-flex;align-items:center;gap:.6rem">@if($logo = \App\Models\SiteAsset::url('logo'))<img src="{{ $logo }}" alt="{{ setting('site_name') }}" style="height:2.5rem;width:auto">@endif<span>{{ setting('site_name') }}@if(setting('tagline'))<small style="display:block;font-size:.65rem;font-weight:500;opacity:.75">{{ setting('tagline') }}</small>@endif</span></a>
@php
    $navItems = $menuPages->isNotEmpty()
        ? $menuPages->map(fn ($mp) => [
            'label' => $mp->title,
            'href' => $mp->slug === 'home' ? route('home') : url($mp->slug),
            'cur' => $mp->slug === 'home' ? request()->routeIs('home') : request()->is($mp->slug),
        ])->all()
        : collect(config('cms.pages'))->map(fn ($p, $key) => [
            'label' => $p['label'],
            'href' => route($key),
            'cur' => request()->routeIs($key),
        ])->values()->all();
    if ($hasPosts) {
        $navItems[] = ['label' => 'Blog', 'href' => route('blog'), 'cur' => request()->routeIs('blog*')];
    }
@endphp
<nav class="desk" aria-label="Main">
@foreach($navItems as $item)<a href="{{ $item['href'] }}" @class(['cur' => $item['cur']])>{{ $item['label'] }}</a>@endforeach
</nav>
<button type="button" class="nav-toggle" id="nav-toggle" aria-label="Toggle menu" aria-expanded="false" aria-controls="mobile-menu">
    <svg class="ic-m" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
    <svg class="ic-x" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
</button>
</div>
<div class="mob-menu" id="mobile-menu" aria-hidden="true">
    <div class="mob-head">
        <span class="brand" style="font-size:1.1rem">{{ setting('site_name') }}</span>
        <button type="button" class="nav-toggle" id="mob-close" aria-label="Close menu" style="display:inline-flex">
            <svg viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
        </button>
    </div>
    <nav aria-label="Mobile">
        @foreach($navItems as $item)
        <a href="{{ $item['href'] }}" @class(['cur' => $item['cur']])>{{ $item['label'] }}</a>
        @endforeach
    </nav>
    <div class="mob-quick">
        @if(setting('cta_button'))<a class="btn p" href="{{ route('partner') }}">{{ setting('cta_button') }}</a>@endif
        <div class="mob-contact">
            @if(setting('phone'))<a href="tel:{{ preg_replace('/[^+\d]/', '', setting('phone')) }}">{{ setting('phone') }}</a>@endif
            @if(setting('email_primary'))<a href="mailto:{{ setting('email_primary') }}">{{ setting('email_primary') }}</a>@endif
        </div>
    </div>
</div>
</header>
<div class="mob-backdrop" id="mob-backdrop" hidden></div>

<main>{{ $slot }}</main>

<footer>
<div class="cta-band"><div class="wrap"><h2>{{ setting('cta_title') }}</h2><a class="btn" href="{{ route('partner') }}">{{ setting('cta_button') }}</a></div></div>
<div class="wrap g">
<div><h4>{{ setting('footer_title') }}</h4><p>{{ setting('footer_about') }}</p>
<div class="sdg">@foreach(\App\Models\Setting::tags('sdg_tags') as $t)@if($t['url'])<a href="{{ $t['url'] }}" target="_blank" rel="noopener noreferrer">{{ $t['label'] }}</a>@else<span>{{ $t['label'] }}</span>@endif@endforeach</div></div>
<div><h4>Explore</h4><ul>@foreach($footerPages as $fp)<li><a href="{{ $fp->slug === 'home' ? route('home') : url($fp->slug) }}">{{ $fp->title }}</a></li>@endforeach @if($hasPosts)<li><a href="{{ route('blog') }}">Blog</a></li>@endif</ul></div>
<div><h4>Get in touch</h4><ul>
<li>{{ setting('address_short') }}</li><li>{{ setting('po_box') }}</li>
<li><a href="tel:{{ preg_replace('/[^+\d]/', '', setting('phone')) }}">{{ setting('phone') }}</a></li>
@if(setting('email_primary'))<li><a href="mailto:{{ setting('email_primary') }}">{{ setting('email_primary') }}</a></li>@endif
@if(setting('email_secondary'))<li><a href="mailto:{{ setting('email_secondary') }}">{{ setting('email_secondary') }}</a></li>@endif
</ul></div></div>
<div class="btm"><span>© {{ date('Y') }} {{ setting('copyright') }}</span><a class="btt" href="#" onclick="window.scrollTo({top:0,behavior:'smooth'});return false" title="Back to top" aria-label="Back to top"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 19V5M5 12l7-7 7 7"/></svg></a></div>
</footer>
@if($wa = preg_replace('/\D+/', '', (string) setting('whatsapp')))
<a class="wa-float" href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp" title="Chat with us on WhatsApp">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm5.82 14.07c-.24.68-1.41 1.3-1.95 1.38-.5.07-1.13.1-1.82-.12-.42-.14-.96-.32-1.65-.62-2.9-1.25-4.79-4.18-4.94-4.38-.14-.2-1.18-1.57-1.18-3 0-1.42.75-2.12 1.01-2.41.27-.29.58-.36.78-.36.19 0 .39 0 .56.01.18.01.42-.07.66.5.24.59.83 2.03.9 2.18.08.15.13.32.02.52-.1.2-.15.32-.3.5-.14.17-.31.38-.44.51-.15.15-.3.31-.13.6.17.3.76 1.26 1.64 2.04 1.13 1 2.08 1.31 2.38 1.46.3.15.47.12.64-.08.18-.2.74-.86.94-1.16.2-.3.39-.25.66-.15.27.1 1.72.81 2.01.96.3.15.49.22.56.34.08.13.08.73-.16 1.41z"/></svg>
</a>
@endif
<script>
(() => {
    const btn = document.getElementById('nav-toggle');
    const closeBtn = document.getElementById('mob-close');
    const menu = document.getElementById('mobile-menu');
    const backdrop = document.getElementById('mob-backdrop');
    if (!btn || !menu || !backdrop) return;
    const setOpen = (open) => {
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        menu.setAttribute('aria-hidden', open ? 'false' : 'true');
        backdrop.hidden = !open;
        menu.classList.toggle('on', open);
        backdrop.classList.toggle('on', open);
        document.body.style.overflow = open ? 'hidden' : '';
    };
    btn.addEventListener('click', () => setOpen(btn.getAttribute('aria-expanded') !== 'true'));
    if (closeBtn) closeBtn.addEventListener('click', () => setOpen(false));
    backdrop.addEventListener('click', () => setOpen(false));
    menu.querySelectorAll('a').forEach(a => a.addEventListener('click', () => setOpen(false)));
    window.addEventListener('keydown', e => { if (e.key === 'Escape') setOpen(false); });
    window.addEventListener('resize', () => { if (window.innerWidth > 760) setOpen(false); });
})();
</script>
</body>
</html>
