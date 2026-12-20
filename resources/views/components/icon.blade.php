@props(['name'])
<svg {{ $attributes->merge(['class' => 'h-4 w-4 shrink-0', 'aria-hidden' => 'true', 'focusable' => 'false']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
    @switch($name)
        @case('search')<circle cx="11" cy="11" r="6.5"/><path d="m16 16 4.5 4.5"/>@break
        @case('check')<path d="m5 12.5 4.5 4.5L19 7.5"/>@break
        @case('menu')<path d="M4 7h16M4 12h16M4 17h16"/>@break
        @case('close')<path d="M6 6l12 12M18 6 6 18"/>@break
        @case('external')<path d="M7 17 17 7M9 7h8v8"/>@break
    @endswitch
</svg>
