@php $feat = $projects->firstWhere('slug', 'nontonyuk'); @endphp
<section aria-labelledby="hero-judul" class="relative overflow-x-clip pb-20 pt-32 md:pb-28 md:pt-40">
    <div class="pointer-events-none absolute -right-24 top-24 h-[34rem] w-[34rem] rounded-full opacity-80" style="background: radial-gradient(closest-side, var(--lime-soft), transparent)" aria-hidden="true"></div>

    <div class="relative mx-auto max-w-7xl px-5 sm:px-8">
        <div class="grid gap-10 lg:grid-cols-12 lg:items-center lg:gap-12">
            <div class="lg:col-span-7">
                <p class="inline-flex items-center gap-2 rounded-full border border-line bg-surface px-3.5 py-1.5 text-[0.8125rem] font-semibold text-forest">
                    <span class="h-2 w-2 rounded-full bg-lime ring-4 ring-lime-soft" aria-hidden="true"></span>
                    <span>{{ $owner['status'] }}<span class="hidden sm:inline"> · {{ $owner['city'] }}, ID</span></span>
                </p>

                <h1 id="hero-judul" class="mt-6 text-4xl font-extrabold leading-[1.05] tracking-tight sm:text-5xl md:text-6xl">
                    Membangun sistem web, API, dan aplikasi mobile yang <span class="text-green-text">benar-benar dipakai</span>.
                </h1>

                <p class="mt-6 max-w-[56ch] text-lg leading-relaxed text-ink-2">
                    Saya {{ $owner['short_name'] }}, mahasiswa D4 Teknologi Rekayasa Perangkat Lunak di Politeknik Negeri Medan. Saya mengerjakan backend Laravel dan CodeIgniter 4, database PostgreSQL, dan aplikasi Flutter, dari skema tabel sampai deploy.
                </p>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="#proyek" class="btn-lime">Lihat Proyek<x-icon name="arrow-down" /></a>
                    @if ($owner['has_cv'])
                        <a href="{{ $owner['cv_url'] }}" download class="btn-outline"><x-icon name="download" />Unduh CV</a>
                    @else
                        <a href="#kontak" class="btn-outline">Hubungi</a>
                    @endif
                </div>

                <ul class="js-only mt-8 flex flex-wrap gap-2">
                    @foreach ($heroChips as $chip)
                        <li>
                            <button type="button" class="chip" data-hero-filter data-type="{{ $chip['type'] }}" data-value="{{ $chip['slug'] }}">{{ $chip['label'] }}</button>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="lg:col-span-5">
                <div class="relative mx-auto mt-14 h-[30rem] w-full max-w-md lg:mt-0 lg:h-[36rem] lg:max-w-none">
                    <div class="pointer-events-none absolute inset-0 grid place-items-center" aria-hidden="true">
                        <div class="aspect-square w-full rounded-full border border-dashed border-line"></div>
                        <div class="absolute aspect-square w-[72%] rounded-full border border-dashed border-line"></div>
                        <div class="absolute aspect-square w-[44%] rounded-full border border-dashed border-line"></div>
                    </div>

                    {{-- Developer Pass --}}
                    <div class="absolute left-0 top-2 w-[16.5rem] -rotate-3 rounded-[1.75rem] bg-lime p-5 text-forest sm:w-[19rem] sm:-rotate-6" aria-hidden="true">
                        <div class="meta flex items-center justify-between"><span>Developer Pass</span><span class="tabular-nums">{{ now()->year }}</span></div>
                        <p class="mt-4 text-xl font-extrabold tracking-tight">{{ $owner['name'] }}</p>
                        <p class="text-sm font-medium">{{ $owner['role'] }}</p>
                        <div class="relative my-4 border-t border-dashed border-forest/40">
                            <span class="absolute -left-[1.875rem] -top-2.5 h-5 w-5 rounded-full bg-paper"></span>
                            <span class="absolute -right-[1.875rem] -top-2.5 h-5 w-5 rounded-full bg-paper"></span>
                        </div>
                        <dl class="space-y-1 font-mono text-xs uppercase tracking-[0.12em]">
                            @foreach ([['Handle', '@'.$owner['handle']], ['Brand', $owner['brand']], ['Base', $owner['city'].', ID'], ['Zona', 'WIB']] as [$k, $v])
                                <div class="flex justify-between gap-4"><dt>{{ $k }}</dt><dd class="font-bold">{{ $v }}</dd></div>
                            @endforeach
                        </dl>
                        <x-barcode seed="darzkine" class="mt-4 h-8 w-full text-forest" />
                    </div>

                    {{-- Featured Build --}}
                    <div class="absolute right-0 top-[14.5rem] w-[16.5rem] rotate-2 rounded-[1.75rem] bg-forest p-5 text-white shadow-dark sm:w-[19rem] sm:rotate-3 lg:top-[15rem]">
                        <div class="meta flex items-center justify-between"><span class="text-lime">Featured Build</span><span>{{ $feat['code'] }}</span></div>
                        <p class="mt-3 text-2xl font-extrabold tracking-tight">{{ $feat['title'] }}</p>
                        <p class="mt-2 text-sm text-white/80">Tiket bioskop. Laravel 12, Supabase PostgreSQL, Render.com.</p>
                        <ul class="mt-4 flex flex-wrap gap-2">
                            @foreach (['Laravel', 'PostgreSQL', 'Render.com'] as $t)
                                <li class="rounded-full border border-white/25 px-3 py-1 text-xs font-semibold text-white">{{ $t }}</li>
                            @endforeach
                        </ul>
                        <div class="on-dark dash-t mt-4 pt-3">
                            <a href="{{ $feat['url'] }}" class="inline-flex min-h-11 items-center font-semibold text-lime underline-offset-4 hover:underline">Lihat studi kasus</a>
                        </div>
                    </div>

                    {{-- Quick stats --}}
                    <dl class="absolute bottom-0 left-0 hidden w-[19rem] grid-cols-3 rounded-2xl border border-line bg-surface p-4 shadow-card lg:grid">
                        @foreach ($stats as $s)
                            <div class="flex flex-col-reverse justify-end {{ $loop->first ? '' : 'border-l border-dashed border-line pl-3' }}">
                                <dt class="font-mono text-xs uppercase tracking-[0.12em] text-ink-2">{{ $s['label'] }}</dt>
                                <dd class="text-2xl font-extrabold tabular-nums text-forest">{{ $s['value'] }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>

                <dl class="mx-auto mt-6 grid max-w-md grid-cols-3 rounded-2xl border border-line bg-surface p-4 shadow-card lg:hidden">
                    @foreach ($stats as $s)
                        <div class="flex flex-col-reverse justify-end {{ $loop->first ? '' : 'border-l border-dashed border-line pl-3' }}">
                            <dt class="font-mono text-xs uppercase tracking-[0.12em] text-ink-2">{{ $s['label'] }}</dt>
                            <dd class="text-2xl font-extrabold tabular-nums text-forest">{{ $s['value'] }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </div>
    </div>
</section>
