@props(['project', 'size' => 'md'])
@php
    $tone = $project['cover']['tone'];
    $dark = $tone !== 'lime-soft';
    $bg = ['forest' => 'bg-forest', 'charcoal' => 'bg-charcoal', 'lime-soft' => 'bg-lime-soft'][$tone] ?? 'bg-forest';
    $big = $size === 'lg' ? 'text-7xl sm:text-8xl md:text-9xl' : 'text-5xl sm:text-6xl';
@endphp
<div {{ $attributes->merge(['class' => "relative h-full w-full overflow-hidden $bg"]) }} aria-hidden="true">
    <div class="pointer-events-none absolute inset-0 opacity-15" style="background-image: linear-gradient(to right, currentColor 1px, transparent 1px), linear-gradient(to bottom, currentColor 1px, transparent 1px); background-size: 28px 28px;"></div>
    <div class="relative z-10 flex flex-col gap-0.5 p-5 font-mono text-xs uppercase tracking-[0.12em] {{ $dark ? 'text-lime' : 'text-forest' }}">
        @foreach (array_slice($project['stack'], 0, 2) as $tech)
            <p>{{ $tech }}</p>
        @endforeach
    </div>
    <p class="absolute bottom-0 left-4 translate-y-[22%] whitespace-nowrap font-mono font-extrabold leading-none tracking-tight {{ $big }} {{ $dark ? 'text-white' : 'text-forest' }}">{{ $project['code'] }}</p>
</div>
