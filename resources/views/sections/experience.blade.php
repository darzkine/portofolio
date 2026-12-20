@php
    $typeLabel = ['pendidikan' => 'Pendidikan', 'pengalaman' => 'Pengalaman', 'sertifikasi' => 'Sertifikasi'];
@endphp
<section id="pengalaman" data-section aria-labelledby="pengalaman-judul" class="py-20 md:py-28">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <header class="fade-up mb-12 grid gap-6 md:mb-16 lg:grid-cols-12 lg:items-end">
            <h2 id="pengalaman-judul" class="text-3xl font-bold leading-tight tracking-tight md:text-4xl lg:col-span-7">Dari jaringan ke <span class="text-green-text">rekayasa perangkat lunak</span></h2>
            <p class="max-w-[60ch] leading-relaxed text-ink-2 lg:col-span-5">Dua praktik kerja lapangan, dua sertifikasi jaringan, dan D4 TRPL yang sedang berjalan.</p>
        </header>

        <div class="grid gap-8 lg:grid-cols-12 lg:gap-12">
            <div class="js-only lg:col-span-4">
                <div class="flex flex-wrap gap-2 lg:sticky lg:top-28 lg:flex-col lg:items-start" role="group" aria-label="Jenis riwayat">
                    <button type="button" class="chip" data-timeline-filter="all" aria-pressed="true"><x-icon name="check" class="chip-check" />Semua</button>
                    @foreach ($typeLabel as $key => $label)
                        @if (collect($timeline)->contains('type', $key))
                            <button type="button" class="chip" data-timeline-filter="{{ $key }}" aria-pressed="false"><x-icon name="check" class="chip-check" />{{ $label }}</button>
                        @endif
                    @endforeach
                </div>
            </div>

            <ol class="fade-up relative space-y-4 border-l border-dashed border-line pl-6 lg:col-span-8 lg:col-start-5 sm:pl-8">
                @foreach ($timeline as $item)
                    <li data-timeline-item data-type="{{ $item['type'] }}" class="relative">
                        <span class="absolute -left-[1.8rem] top-7 h-2.5 w-2.5 rounded-full sm:-left-[2.3rem] {{ $item['current'] ? 'bg-lime ring-2 ring-forest' : 'bg-forest' }}" aria-hidden="true"></span>
                        <article class="rounded-2xl border border-line bg-surface p-5 sm:p-6">
                            <span class="badge-lime">{{ $typeLabel[$item['type']] }}</span>
                            <h3 class="mt-3 text-xl font-bold tracking-tight">{{ $item['title'] }}</h3>
                            <p class="mt-1 text-ink-2">{{ $item['org'] }}</p>
                            @if (!empty($item['period']))
                                <p class="meta mt-3 text-ink-3">{{ $item['period'] }}</p>
                            @endif
                            @if (!empty($item['points']))
                                <ul class="mt-4 space-y-2 text-sm text-ink-2">
                                    @foreach ($item['points'] as $point)
                                        <li class="dash-t pt-2">{{ $point }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </article>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
</section>
