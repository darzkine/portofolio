<section aria-label="Filter teknologi" class="js-only dash-t dash-b py-10">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <p class="text-sm text-ink-2">Klik satu teknologi untuk menyaring proyek di bawah.</p>
        <ul class="mt-3 flex flex-wrap gap-x-3 gap-y-2">
            @foreach ($stackFilters as $f)
                <li>
                    @if ($f['count'] > 0)
                        <button type="button" class="tech-btn" data-stack-filter="{{ $f['slug'] }}" aria-pressed="false">
                            <x-icon name="check" class="chip-check" />{{ $f['label'] }}
                        </button>
                    @else
                        <span class="inline-flex min-h-11 items-center px-3.5 text-lg font-bold tracking-tight text-ink-2">{{ $f['label'] }}</span>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
</section>
