@props(['seed' => 'darzkine', 'bars' => 44])
@php
    $state = crc32($seed);
    $x = 0;
    $rects = [];
    for ($i = 0; $i < $bars; $i++) {
        $state = ($state * 1664525 + 1013904223) & 0xFFFFFFFF;
        $w = 1 + (($state >> 24) % 4);
        $gap = 1 + (($state >> 16) % 2);
        if ($i % 2 === 0) { $rects[] = [$x, $w]; }
        $x += $w + $gap;
    }
@endphp
<svg {{ $attributes->merge(['aria-hidden' => 'true', 'focusable' => 'false']) }}
     viewBox="0 0 {{ $x }} 40" preserveAspectRatio="none" fill="currentColor">
    @foreach ($rects as [$rx, $rw])<rect x="{{ $rx }}" y="0" width="{{ $rw }}" height="40"/>@endforeach
</svg>
