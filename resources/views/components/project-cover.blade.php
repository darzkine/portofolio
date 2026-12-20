@props(['project', 'size' => 'md'])
@php
    $tone = $project['cover']['tone'];
    $dark = $tone !== 'lime-soft';
    $bg = ['forest' => 'bg-forest', 'charcoal' => 'bg-charcoal', 'lime-soft' => 'bg-lime-soft'][$tone] ?? 'bg-forest';
    $big = $size === 'lg' ? 'text-7xl sm:text-9xl' : 'text-6xl sm:text-7xl';
@endphp
<div {{ $attributes->merge(['class' => "relative h-full w-full overflow-hidden $bg"]) }} aria-hidden="true">
    <div class="absolute left-5 top-5 font-mono text-xs uppercase tracking-[0.12em] {{ $dark ? 'text-lime' : 'text-forest' }}">
        @foreach (array_slice($project['stack'], 0, 2) as $tech)
            <p>{{ $tech }}</p>
        @endforeach
    </div>
    <p class="absolute bottom-0 left-4 translate-y-[22%] whitespace-nowrap font-mono font-extrabold leading-none tracking-tight {{ $big }} {{ $dark ? 'text-white' : 'text-forest' }}">{{ $project['code'] }}</p>
</div>
