<ol class="flex h-full flex-col items-center justify-center" aria-hidden="true">
    @foreach (['ISP', 'Router', 'Server', 'Container'] as $i => $node)
        @if ($i > 0)<li class="h-3 border-l border-dashed border-forest/70 lg:h-4"></li>@endif
        <li class="min-w-28 rounded-xl bg-white px-4 py-1.5 text-center font-mono text-xs font-bold text-forest">{{ $node }}</li>
    @endforeach
</ol>
