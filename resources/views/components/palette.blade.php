@props(['admin' => false])
@php
    $hex = fn (string $k) => preg_match('/^#[0-9a-f]{6}$/i', (string) setting($k)) ? strtolower(setting($k)) : '#000000';
    // Readable text colour (dark or white) for a given background.
    $on = function (string $c): string {
        [$r, $g, $b] = array_map('hexdec', str_split(ltrim($c, '#'), 2));
        return (0.299 * $r + 0.587 * $g + 0.114 * $b) > 150 ? '#1c2a1e' : '#ffffff';
    };
    $primary = $hex('color_primary');
    $accent = $hex('color_accent');
    $bg = $hex('color_background');
    $surface = $hex('color_surface');
    $text = $hex('color_text');
    $onPrimary = $on($primary);
    $onAccent = $on($accent);
@endphp
<style>
:root{
    --bg:{{ $bg }};--surface:{{ $surface }};--ink:{{ $text }};
    --muted:color-mix(in srgb,{{ $text }} 72%,{{ $bg }});
    --line:color-mix(in srgb,{{ $text }} 18%,{{ $bg }});
    --green:{{ $primary }};--gi:{{ $onPrimary }};--sun:{{ $accent }};--hl:{{ $primary }};
@if($admin)
    --color-green-950:color-mix(in srgb,{{ $primary }} 80%,black);
    --color-green-900:{{ $primary }};
    --color-green-800:color-mix(in srgb,{{ $primary }} 85%,white);
    --color-green-700:color-mix(in srgb,{{ $primary }} 70%,white);
    --color-green-100:color-mix(in srgb,{{ $primary }} 12%,white);
    --color-green-50:{{ $onPrimary }};
    --color-yellow-400:{{ $accent }};
@endif
}
@unless($admin)
.btn.p,.nav nav a.cur,.cta-band{color:{{ $onAccent }}}
.cta-band .btn{background:{{ $onAccent }};color:{{ $accent }};border-color:{{ $onAccent }}}
@endunless
</style>
