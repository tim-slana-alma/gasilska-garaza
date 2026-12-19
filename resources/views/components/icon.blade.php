@props(['name'])
<svg {{ $attributes->merge(['class' => 'icon']) }} width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
@switch($name)
    @case('home') <rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/> @break
    @case('truck') <path d="M5 18H2V5h13v13H9m6-10h4l3 5v5h-1m-6-5h7m-7 5h2"/><circle cx="7" cy="18" r="2.2"/><circle cx="19" cy="18" r="2.2"/><path d="M6 9h5m-5 3h5"/> @break
    @case('wrench') <path d="M21 5.8a6 6 0 0 1-7.7 7.7l-7.1 7.1a2.12 2.12 0 0 1-3-3l7.1-7.1A6 6 0 0 1 18 2.8l-4 4 3 3Z"/> @break
    @case('plus') <path d="M5 12h14M12 5v14"/> @break
    @case('right') <path d="M9 5l7 7-7 7"/> @break
    @case('arrow') <path d="M4 12h16m-6-6 6 6-6 6"/> @break
    @case('back') <path d="M20 12H4m6-6-6 6 6 6"/> @break
    @case('euro') <path d="M19 5a8 9 0 1 0 0 14M3 10h12M3 14h10"/> @break
    @case('date') <rect x="3" y="5" width="18" height="16" rx="3"/><path d="M3 10h18M7 3v4m10-4v4"/> @break
    @case('edit') <path d="M4 16 17 3a2 2 0 0 1 3 0l1 1a2 2 0 0 1 0 3L8 20l-5 1ZM15 5l4 4"/> @break
    @case('delete') <path d="M3 6h18M9 6V3h6v3m-10 0 1 15h12l1-15M10 10v7m4-7v7"/> @break
    @case('search') <circle cx="10.5" cy="10.5" r="7"/><path d="m16 16 5 5"/> @break
@endswitch
</svg>
