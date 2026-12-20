@php
    // 8 kotak tabel (x, y), posisi sengaja tidak beraturan
    $t = [[10,10],[100,4],[196,16],[260,6],[30,78],[124,70],[214,84],[268,62]];
    $links = [[0,1],[1,2],[2,3],[0,4],[1,5],[5,6],[6,7],[4,5],[3,7]];
@endphp
<div class="rounded-2xl bg-white/90 p-4" aria-hidden="true">
    <svg viewBox="0 0 320 140" class="h-auto w-full" fill="none">
        @foreach ($links as [$a, $b])
            <line x1="{{ $t[$a][0] + 22 }}" y1="{{ $t[$a][1] + 16 }}" x2="{{ $t[$b][0] + 22 }}" y2="{{ $t[$b][1] + 16 }}" stroke="#134E2A" stroke-opacity=".35" stroke-width="1.2"/>
        @endforeach
        @foreach ($t as [$x, $y])
            <g transform="translate({{ $x }} {{ $y }})">
                <rect width="44" height="46" rx="6" fill="#fff" stroke="#134E2A" stroke-opacity=".4"/>
                <path d="M0 6a6 6 0 0 1 6-6h32a6 6 0 0 1 6 6v8H0z" fill="#134E2A"/>
                <rect x="6" y="21" width="32" height="3" rx="1.5" fill="#134E2A" fill-opacity=".3"/>
                <rect x="6" y="29" width="24" height="3" rx="1.5" fill="#134E2A" fill-opacity=".3"/>
                <rect x="6" y="37" width="28" height="3" rx="1.5" fill="#134E2A" fill-opacity=".3"/>
            </g>
        @endforeach
    </svg>
    <div class="mt-3 flex items-center gap-2 font-mono text-xs font-bold text-forest">
        <span class="rounded-full bg-lime-soft px-3 py-1">1NF</span>
        <span class="h-px w-5 border-t border-dashed border-forest/50"></span>
        <span class="rounded-full bg-lime-soft px-3 py-1">2NF</span>
        <span class="h-px w-5 border-t border-dashed border-forest/50"></span>
        <span class="rounded-full bg-forest px-3 py-1 text-white">3NF</span>
    </div>
</div>
