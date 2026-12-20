<section id="layanan" data-section aria-labelledby="layanan-judul" class="py-20 md:py-28">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <header class="fade-up mb-12 grid gap-6 md:mb-16 lg:grid-cols-12 lg:items-end">
            <h2 id="layanan-judul" class="text-3xl font-bold leading-tight tracking-tight md:text-4xl lg:col-span-7">Tiga jenis pekerjaan yang saya ambil</h2>
            <p class="max-w-[60ch] leading-relaxed text-ink-2 lg:col-span-5">Saya tersedia untuk freelance dan kolaborasi dari Medan (WIB). Ceritakan masalahnya lebih dulu, nanti kita tentukan bentuk kerjanya.</p>
        </header>

        <div class="fade-up grid overflow-hidden rounded-[1.75rem] border border-line bg-surface lg:grid-cols-3">
            @foreach ($services as $s)
                <div class="flex flex-col p-6 sm:p-8 {{ $loop->last ? '' : 'dash-b lg:border-b-0 lg:border-r lg:border-dashed lg:border-r-line' }}">
                    <h3 class="text-2xl font-bold tracking-tight">{{ $s['title'] }}</h3>
                    <p class="mt-3 text-ink-2">{{ $s['lead'] }}</p>
                    <ul class="mt-6">
                        @foreach ($s['scope'] as $item)
                            <li class="dash-t flex gap-3 py-2.5 text-sm">
                                <span class="mt-1.5 h-1.5 w-1.5 shrink-0 bg-forest" aria-hidden="true"></span>{{ $item }}
                            </li>
                        @endforeach
                    </ul>
                    <div class="mt-auto pt-6">
                        <div class="rounded-2xl bg-paper p-4">
                            <p class="meta text-ink-2">Hasil</p>
                            <p class="mt-1 text-sm">{{ $s['result'] }}</p>
                        </div>
                        <a href="#kontak" class="mt-4 inline-flex min-h-11 items-center font-semibold text-forest underline underline-offset-4">Bahas proyekmu</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
