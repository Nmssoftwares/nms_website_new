@props(['name'])

<svg {{ $attributes->merge(['class' => 'icon']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
  @switch($name)
    @case('arrow-right') <path d="M4 12h15m-6-6 6 6-6 6"/> @break
    @case('arrow-up-right') <path d="M6 18 18 6M8 6h10v10"/> @break
    @case('arrow-up') <path d="M12 20V4m-6 6 6-6 6 6"/> @break
    @case('chevron-left') <path d="m15 18-6-6 6-6"/> @break
    @case('chevron-right') <path d="m9 18 6-6-6-6"/> @break
    @case('menu') <path d="M4 6h16M4 12h16M4 18h16"/> @break
    @case('check') <path d="m5 12 4 4L19 6"/> @break
    @case('calendar') <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/> @break
    @case('layers') <path d="m12 3 9 5-9 5-9-5 9-5Zm-9 9 9 5 9-5M3 16l9 5 9-5"/> @break
    @case('users') <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2m20 0v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/><circle cx="9" cy="7" r="4"/> @break
    @case('globe') <circle cx="12" cy="12" r="9"/><ellipse cx="12" cy="12" rx="4" ry="9"/><path d="M3 12h18"/> @break
    @case('code') <path d="m8 6-6 6 6 6m8-12 6 6-6 6M14 4l-4 16"/> @break
    @case('window') <rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18m-12 3v5m3-5h5m-5 4h3"/> @break
    @case('phone') <path d="M22 16.9v3a2 2 0 0 1-2.2 2 18 18 0 0 1-7.9-2.8 18 18 0 0 1-5.5-5.5A18 18 0 0 1 3.6 5.6 2 2 0 0 1 5.6 3h3a2 2 0 0 1 2 1.7l.7 3a2 2 0 0 1-.5 2.1L9.5 11a14 14 0 0 0 5.5 5.5l1.2-1.3a2 2 0 0 1 2.1-.5l2.1.5a2 2 0 0 1 1.6 1.7Z"/> @break
    @case('mobile') <rect x="6" y="2" width="12" height="20" rx="2"/><path d="M11 18h2"/> @break
    @case('compass') <circle cx="12" cy="12" r="9"/><path d="m15.5 8.5-2 5-5 2 2-5 5-2Z"/> @break
    @case('chart') <path d="M3 3v18h18M8 16v-3m5 3V8m5 8V5"/> @break
    @case('cloud') <path d="M18 10h-1.3A7 7 0 1 0 10 20h8a5 5 0 0 0 0-10Z"/> @break
    @case('cpu') <rect x="5" y="5" width="14" height="14" rx="2"/><rect x="9" y="9" width="6" height="6" rx="1"/><path d="M9 2v3m6-3v3M9 19v3m6-3v3M2 9h3m-3 6h3m14-6h3m-3 6h3"/> @break
    @case('bolt') <path d="m13 2-9 12h7l-1 8 10-12h-7l1-8Z"/> @break
    @case('camera') <path d="M3 7h4l2-3h6l2 3h4v13H3Z"/><circle cx="12" cy="13" r="3.5"/> @break
    @case('pause') <path d="M9 5v14m6-14v14"/> @break
    @case('play') <path d="m8 5 12 7-12 7Z"/> @break
    @case('workflow') <rect x="3" y="3" width="6" height="6" rx="1"/><rect x="15" y="15" width="6" height="6" rx="1"/><path d="M9 6h6a3 3 0 0 1 3 3v6M6 9v6a3 3 0 0 0 3 3h6"/> @break
    @case('mail') <rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/> @break
    @case('shield') <path d="M12 22s7-3 7-9V6l-7-3-7 3v7c0 6 7 9 7 9Z"/><path d="m9 12 2 2 4-4"/> @break
  @endswitch
</svg>
