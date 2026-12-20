<div>
    <h3 class="text-2xl font-bold tracking-tight">{{ $s['title'] }}</h3>
    <p class="mt-3 max-w-[48ch] leading-relaxed">{{ $s['body'] }}</p>
    <ul class="mt-4 flex flex-wrap gap-2">
        @foreach (array_slice($s['tags'], 0, 3) as $tag)
            <li class="rounded-full border border-current/30 px-3 py-1 font-mono text-xs uppercase tracking-[0.08em]">{{ $tag }}</li>
        @endforeach
    </ul>
    @if (!empty($s['used_in']))
        <p class="mt-4 text-sm">
            <span class="font-semibold">Dipakai di</span>
            @foreach ($s['used_in'] as $u)
                <a href="{{ $u['url'] }}" class="underline underline-offset-4">{{ $u['title'] }}</a>@if (! $loop->last), @endif
            @endforeach
        </p>
    @endif
</div>
