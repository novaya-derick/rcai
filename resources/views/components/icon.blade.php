@props(['name', 'class' => 'h-4 w-4'])
@php
$paths = [
    'view' => '<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/>',
    'eye-off' => '<path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/><path d="M1 1l22 22"/>',
    'edit' => '<path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.12 2.12 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>',
    'delete' => '<path d="M3 6h18M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/><path d="M10 11v6M14 11v6"/>',
    'duplicate' => '<rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1"/>',
    'up' => '<path d="M12 19V5M5 12l7-7 7 7"/>',
    'down' => '<path d="M12 5v14M19 12l-7 7-7-7"/>',
    'check' => '<path d="M20 6L9 17l-5-5"/>',
    'reply' => '<path d="M9 17l-5-5 5-5"/><path d="M4 12h11a4 4 0 014 4v2"/>',
    'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
    'mail-open' => '<path d="M21 10.5V19a2 2 0 01-2 2H5a2 2 0 01-2-2v-8.5l9-5.5 9 5.5z"/><path d="M3 10.5l9 5.5 9-5.5"/>',
];
@endphp
<svg {{ $attributes->merge(['class' => $class.' shrink-0']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $paths[$name] ?? '' !!}</svg>
