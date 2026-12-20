@props(['icon' => 'field', 'image' => null])
@if($image)
<img src="{{ $image }}" alt="" loading="lazy">
@else
@switch($icon)
@case('water')
<svg viewBox="0 0 300 150" aria-hidden="true"><rect width="300" height="150" fill="#BFE0EE"/><path d="M150 25C150 25 105 80 105 105a45 45 0 0 0 90 0C195 80 150 25 150 25Z" fill="#2E86C1"/><path d="M0 130 Q75 110 150 130 T300 125 V150 H0Z" fill="#7A9A55"/></svg>
@break
@case('sprout')
<svg viewBox="0 0 300 150" aria-hidden="true"><rect width="300" height="150" fill="#DDE8C8"/><path d="M150 140V70" stroke="#2B5436" stroke-width="6"/><path d="M150 90C110 90 95 65 95 45 130 45 150 65 150 90ZM150 80C190 80 205 55 205 35 170 35 150 55 150 80Z" fill="#3A6B45"/><rect y="138" width="300" height="12" fill="#8A5A3B"/></svg>
@break
@case('check')
<svg viewBox="0 0 300 150" aria-hidden="true"><rect width="300" height="150" fill="#DDE8C8"/><circle cx="150" cy="75" r="45" fill="none" stroke="#254D32" stroke-width="8"/><path d="M128 76l16 16 30-34" fill="none" stroke="#254D32" stroke-width="8"/></svg>
@break
@case('bulb')
<svg viewBox="0 0 300 150" aria-hidden="true"><rect width="300" height="150" fill="#F7E3A0"/><circle cx="150" cy="65" r="30" fill="#F2B705"/><path d="M135 100h30v14h-30z" fill="#4A2F1B"/><path d="M150 20v-12M190 35l8-8M110 35l-8-8" stroke="#F2B705" stroke-width="5"/></svg>
@break
@case('star')
<svg viewBox="0 0 300 150" aria-hidden="true"><rect width="300" height="150" fill="#DDE8C8"/><path d="M150 25l16 34 37 5-27 26 7 37-33-18-33 18 7-37-27-26 37-5z" fill="#F2B705"/></svg>
@break
@case('search')
<svg viewBox="0 0 300 150" aria-hidden="true"><rect width="300" height="150" fill="#DDE8C8"/><circle cx="130" cy="70" r="30" fill="none" stroke="#254D32" stroke-width="8"/><path d="M152 92l36 36" stroke="#254D32" stroke-width="8"/></svg>
@break
@case('people')
<svg viewBox="0 0 300 150" aria-hidden="true"><rect width="300" height="150" fill="#BFE0EE"/><circle cx="110" cy="75" r="32" fill="#254D32"/><circle cx="190" cy="75" r="32" fill="#F2B705"/></svg>
@break
@case('market')
<svg viewBox="0 0 300 150" aria-hidden="true"><rect width="300" height="150" fill="#DDE8C8"/><path d="M40 110h220M60 110v-30h50v30M130 110v-50h50v50M200 110v-20h50v20" fill="none" stroke="#254D32" stroke-width="6"/></svg>
@break
@case('heart')
<svg viewBox="0 0 300 150" aria-hidden="true"><rect width="300" height="150" fill="#F7E3A0"/><path d="M150 120C60 70 90 25 150 55 210 25 240 70 150 120Z" fill="#C0392B"/></svg>
@break
@default
<svg viewBox="0 0 300 150" aria-hidden="true"><rect width="300" height="150" fill="#F7D774"/><use href="#field" width="300" height="100" y="40"/></svg>
@endswitch
@endif
