@props(['name'])
<svg {{ $attributes->merge(['class' => 'h-4 w-4 shrink-0', 'aria-hidden' => 'true', 'focusable' => 'false']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
    @switch($name)
        @case('search')<circle cx="11" cy="11" r="6.5"/><path d="m16 16 4.5 4.5"/>@break
        @case('check')<path d="m5 12.5 4.5 4.5L19 7.5"/>@break
        @case('menu')<path d="M4 7h16M4 12h16M4 17h16"/>@break
        @case('close')<path d="M6 6l12 12M18 6 6 18"/>@break
        @case('external')<path d="M7 17 17 7M9 7h8v8"/>@break
        @case('download')<path d="M12 3v12m0 0-4-4m4 4 4-4M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/>@break
        @case('mail')<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>@break
        @case('arrow-left')<path d="M19 12H5m0 0 6 6m-6-6 6-6"/>@break
        @case('arrow-right')<path d="M5 12h14m0 0-6-6m6 6-6 6"/>@break
        @case('arrow-down')<path d="M12 5v14m0 0 6-6m-6 6-6-6"/>@break
        @case('map-pin')<path d="M12 21s-6-5.3-6-10a6 6 0 1 1 12 0c0 4.7-6 10-6 10Z"/><circle cx="12" cy="11" r="2"/>@break
        @case('clock')<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>@break
        @case('rotate-ccw')<path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/>@break
        @case('code')<path d="m8 8-4 4 4 4M16 8l4 4-4 4M14 4l-4 16"/>@break
        @case('database')<ellipse cx="12" cy="5" rx="8" ry="3"/><path d="M4 5v14c0 1.66 3.58 3 8 3s8-1.34 8-3V5M4 12c0 1.66 3.58 3 8 3s8-1.34 8-3"/>@break
        @case('layers')<path d="m12 3 9 4.5-9 4.5-9-4.5L12 3Z"/><path d="m3 12 9 4.5 9-4.5M3 16.5 12 21l9-4.5"/>@break
        @case('terminal')<path d="m5 7 5 5-5 5M12 17h7"/>@break
    @endswitch
</svg>
