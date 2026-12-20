<section id="proyek" data-section aria-labelledby="proyek-judul" class="py-20 md:py-28">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <header class="fade-up mb-12 grid gap-6 md:mb-16 lg:grid-cols-12 lg:items-end">
            <h2 id="proyek-judul" tabindex="-1" class="text-3xl font-bold leading-tight tracking-tight md:text-4xl lg:col-span-7">Proyek <span class="text-green-text">terpilih</span></h2>
            <p class="max-w-[60ch] leading-relaxed text-ink-2 lg:col-span-5">Dari lebih dari sepuluh proyek yang saya kerjakan, ini yang paling mewakili. Saring menurut kategori atau teknologi, atau cari berdasarkan nama.</p>
        </header>

        <div class="js-only mb-8 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="relative w-full lg:max-w-sm">
                <label for="cari-proyek" class="sr-only">Cari proyek</label>
                <x-icon name="search" class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-placeholder" />
                <input id="cari-proyek" type="search" data-search autocomplete="off" placeholder="Cari proyek atau teknologi" class="input-pill pl-11">
            </div>
            <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Kategori proyek">
                <button type="button" class="chip" data-category-filter="all" aria-pressed="true"><x-icon name="check" class="chip-check" />Semua</button>
                @foreach ($categories as $c)
                    <button type="button" class="chip" data-category-filter="{{ $c['slug'] }}" aria-pressed="false"><x-icon name="check" class="chip-check" />{{ $c['label'] }}</button>
                @endforeach
                </div>
            <button type="button" class="btn-outline" data-reset disabled>Reset</button>
        </div>
        <p class="js-only mb-5 font-mono text-xs tabular-nums text-ink-2" role="status" data-results>Menampilkan {{ $projects->count() }} dari {{ $projects->count() }} proyek</p>

        <div class="fade-up grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 lg:gap-6">
            @foreach ($projects as $project)
                <x-project-card :project="$project" />
            @endforeach
        </div>

        <div data-empty hidden class="rounded-[1.75rem] border border-line bg-surface p-8 text-center">
            <p class="text-ink-2">Tidak ada proyek yang cocok dengan penyaringan ini.</p>
            <button type="button" class="btn-outline mt-4" data-reset>Reset filter</button>
        </div>
    </div>
</section>
