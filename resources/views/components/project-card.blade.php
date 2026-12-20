@props(['project'])
<article class="group relative flex h-full flex-col rounded-[1.75rem] border border-line bg-surface p-3 transition motion-safe:hover:-translate-y-0.5 hover:shadow-card"
         data-project
         data-categories="{{ implode(' ', $project['category_slugs']) }}"
         data-stack="{{ implode(' ', $project['stack_slugs']) }}"
         data-text="{{ $project['search_text'] }}">
    <div class="dash-b flex items-center justify-between gap-3 px-2 pb-3">
        <span class="meta shrink-0 text-ink-3">{{ $project['code'] }}</span>
        <span class="flex items-center gap-2.5">
            <span class="meta text-ink-3 tabular-nums">{{ $project['year'] }}</span>
            <span class="badge-lime font-mono">{{ $project['primary_category'] }}</span>
        </span>
    </div>

    <div class="mt-3 aspect-[16/10] overflow-hidden rounded-2xl">
        @if ($project['cover_url'])
            <img src="{{ $project['cover_url'] }}" alt="Poster proyek {{ $project['title'] }}" width="1600" height="1000" loading="lazy" decoding="async"
                 class="h-full w-full object-cover object-center transition duration-500 ease-[var(--ease-soft)] motion-safe:group-hover:scale-[1.03]">
        @else
            <x-project-cover :project="$project" class="transition duration-500 ease-[var(--ease-soft)] motion-safe:group-hover:scale-[1.03]" />
        @endif
    </div>

    <div class="flex-1 px-2 pb-2 pt-4">
        <h3 class="text-xl font-bold tracking-tight">
            <a href="{{ $project['url'] }}" class="after:absolute after:inset-0 after:rounded-[1.75rem]">{{ $project['title'] }}</a>
        </h3>
        <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-ink-2">{{ $project['summary'] }}</p>
        <ul class="mt-3 flex flex-wrap gap-1.5">
            @foreach (array_slice($project['stack'], 0, 3) as $tech)
                <li class="badge-lime">{{ $tech }}</li>
            @endforeach
        </ul>
    </div>

    <div class="dash-t mx-2 mt-auto flex flex-wrap items-center gap-x-5 gap-y-1 pt-3 text-sm">
        <span class="font-semibold text-forest">Detail<span class="sr-only"> {{ $project['title'] }}</span></span>
        @if ($project['github'])
            <a href="{{ $project['github'] }}" target="_blank" rel="noopener noreferrer" class="relative z-10 inline-flex min-h-11 items-center gap-1 text-ink-2 hover:text-forest">GitHub<x-icon name="external" class="h-3.5 w-3.5" /><span class="sr-only"> (membuka tab baru)</span></a>
        @endif
        @if ($project['live'])
            <a href="{{ $project['live'] }}" target="_blank" rel="noopener noreferrer" class="relative z-10 inline-flex min-h-11 items-center gap-1 text-ink-2 hover:text-forest">Live Demo<x-icon name="external" class="h-3.5 w-3.5" /><span class="sr-only"> (membuka tab baru)</span></a>
        @endif
    </div>
</article>
