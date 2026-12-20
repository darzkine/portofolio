<section id="proses" data-section aria-labelledby="proses-judul" class="relative overflow-hidden bg-lime-bright py-20 md:py-28">
    <p aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 translate-y-[18%] select-none whitespace-nowrap text-center font-extrabold leading-[0.8] tracking-[-0.04em] text-forest/[0.07]" style="font-size: clamp(4.5rem, 19.5vw, 20rem)">DARZKINE</p>

    <div class="relative z-10 mx-auto max-w-7xl px-5 sm:px-8">
        <header class="fade-up mb-12 grid gap-6 md:mb-16 lg:grid-cols-12 lg:items-end">
            <h2 id="proses-judul" class="text-3xl font-bold leading-tight tracking-tight text-charcoal md:text-4xl lg:col-span-7">Tiga langkah di setiap proyek</h2>
            <p class="max-w-[60ch] leading-relaxed text-charcoal lg:col-span-5">Urutannya sama di setiap proyek. NontonYuk jadi contohnya: dimigrasikan, lalu di-deploy ke Render.com.</p>
        </header>

        <div class="grid gap-8 lg:grid-cols-12 lg:items-start lg:gap-12">
            <div class="fade-up on-dark rounded-[1.75rem] bg-charcoal p-6 text-white shadow-dark sm:p-9 lg:col-span-7">
                <div class="meta flex items-center justify-between"><span class="text-lime">Studi kasus</span><span>PRJ-01</span></div>
                <h3 class="mt-6 text-4xl font-extrabold tracking-tight">NontonYuk</h3>
                <p class="mt-3 max-w-[56ch] text-white/80">Aplikasi pemesanan tiket bioskop. Awalnya CodeIgniter 4, sekarang Laravel 12 dengan data di Supabase PostgreSQL dan deploy di Render.com.</p>

                <div class="mt-8 flex flex-col items-stretch gap-2 md:flex-row md:items-center" aria-label="Arsitektur NontonYuk" role="group">
                    @foreach ([['Browser', 'Blade dan Tailwind CSS'], ['Laravel 12', 'Render.com'], ['Supabase PostgreSQL', 'database']] as $i => [$node, $sub])
                        @if ($i > 0)
                            <svg viewBox="0 0 40 24" class="mx-auto h-6 w-10 shrink-0 rotate-90 text-white/60 md:rotate-0" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M2 12h30" stroke-dasharray="3 3"/><path d="m30 6 7 6-7 6"/></svg>
                        @endif
                        <div class="flex-1 rounded-2xl bg-white/[0.06] p-4">
                            <p class="font-bold text-white">{{ $node }}</p>
                            <p class="text-sm text-white/70">{{ $sub }}</p>
                        </div>
                    @endforeach
                </div>

                <ol class="mt-8 grid grid-cols-2 gap-x-4 gap-y-6 md:grid-cols-4">
                    @foreach (['Pilih film', 'Pilih jadwal', 'Pilih kelas studio', 'Terima e-ticket'] as $i => $step)
                        <li class="dash-t relative pt-4">
                            <span class="absolute -top-1 left-0 h-2 w-2 rounded-full {{ $loop->last ? 'bg-lime' : 'bg-white' }}" aria-hidden="true"></span>
                            <span class="font-mono text-xs tabular-nums text-white/70">{{ sprintf('%02d', $i + 1) }}</span>
                            <p class="mt-1 text-sm font-semibold">{{ $step }}</p>
                        </li>
                    @endforeach
                </ol>

                <a href="{{ route('projects.show', 'nontonyuk') }}" class="btn-lime mt-8">Lihat detail proyek</a>
            </div>

            <ol class="fade-up lg:col-span-5">
                @foreach ($process as $p)
                    <li class="grid grid-cols-[auto_1fr] gap-5 py-6 {{ $loop->first ? 'lg:pt-0' : 'border-t border-dashed border-forest/30' }}">
                        <span class="font-mono text-5xl font-extrabold tabular-nums text-forest">{{ $p['step'] }}</span>
                        <div>
                            <h3 class="text-xl font-bold text-forest">{{ $p['title'] }}</h3>
                            <p class="mt-2 text-charcoal">{{ $p['body'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
</section>
