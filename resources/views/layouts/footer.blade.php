@php
    $o = $owner;
    $primary = $o['email']
        ? ['label' => 'Kirim Email', 'href' => 'mailto:'.$o['email'].'?subject='.rawurlencode('Diskusi proyek'), 'ext' => false]
        : ($o['linkedin']
            ? ['label' => 'Hubungi lewat LinkedIn', 'href' => $o['linkedin'], 'ext' => true]
            : ['label' => 'Buka GitHub', 'href' => $o['github'], 'ext' => true]);
    $socials = array_values(array_filter([
        ['GitHub', $o['github'], true],
        $o['linkedin'] ? ['LinkedIn', $o['linkedin'], true] : null,
        $o['email'] ? ['Email', 'mailto:'.$o['email'], false] : null,
    ]));
    $home = route('home');
@endphp
<footer id="kontak" data-section class="on-dark scroll-mt-24 bg-charcoal text-white" aria-labelledby="kontak-judul">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="grid gap-10 py-20 md:py-28 lg:grid-cols-12 lg:items-end">
            <div class="lg:col-span-7">
                <h2 id="kontak-judul" class="text-4xl font-extrabold leading-tight tracking-tight md:text-5xl">Ceritakan apa yang perlu dibangun.</h2>
                <p class="mt-5 max-w-[52ch] text-white/80">Kirim ringkasan singkat: masalahnya, siapa penggunanya, dan tenggat yang kamu punya.</p>
            </div>
            <div class="lg:col-span-5">
                <div class="flex flex-wrap gap-3">
                    <a href="{{ $primary['href'] }}" class="btn-lime" @if ($primary['ext']) target="_blank" rel="noopener noreferrer" @endif>
                        @if ($o['email'])<x-icon name="mail" />@endif
                        {{ $primary['label'] }}
                        @if ($primary['ext'])<x-icon name="external" /><span class="sr-only"> (membuka tab baru)</span>@endif
                    </a>
                    @if ($o['has_cv'])
                        <a href="{{ $o['cv_url'] }}" download class="btn-outline-dark"><x-icon name="download" />Unduh CV</a>
                    @endif
                </div>
                <ul class="mt-6 flex flex-wrap gap-x-6 gap-y-1">
                    @foreach ($socials as [$label, $href, $ext])
                        <li>
                            <a href="{{ $href }}" class="inline-flex min-h-11 items-center gap-1 font-semibold underline underline-offset-4 hover:text-lime" @if ($ext) target="_blank" rel="noopener noreferrer" @endif>
                                {{ $label }}
                                @if ($ext)<x-icon name="external" class="h-3.5 w-3.5" /><span class="sr-only"> (membuka tab baru)</span>@endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="dash-t grid gap-10 py-12 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <div class="flex items-center gap-2.5">
                    <x-logo-mark tone="light" />
                    <span class="font-bold tracking-tight">{{ $o['short_name'] }}</span>
                </div>
                <p class="mt-4 max-w-[40ch] text-white/80">{{ $o['role'] }} di Medan, Sumatera Utara.</p>
                <p class="mt-4 flex flex-wrap items-center gap-x-2 gap-y-1 text-sm text-white/80">
                    <span class="h-2 w-2 rounded-full bg-lime" aria-hidden="true"></span>
                    <x-icon name="map-pin" class="h-3.5 w-3.5 text-lime" />
                    <span>WIB · Medan, Indonesia</span>
                    <span class="inline-flex items-center gap-1">
                        <x-icon name="clock" class="h-3.5 w-3.5 text-lime" />
                        <time data-wib-clock class="tabular-nums" hidden></time>
                    </span>
                </p>
            </div>
            <div class="lg:col-span-3">
                <p class="meta text-white/70">Navigasi</p>
                <ul class="mt-3">
                    @foreach ([['Proyek', 'proyek'], ['Keahlian', 'keahlian'], ['Pengalaman', 'pengalaman'], ['Proses', 'proses'], ['Layanan', 'layanan']] as [$label, $id])
                        <li><a href="{{ $home }}#{{ $id }}" class="inline-flex min-h-11 items-center hover:text-lime">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div class="lg:col-span-4">
                <p class="meta text-white/70">Tautan</p>
                <ul class="mt-3">
                    @foreach ($socials as [$label, $href, $ext])
                        <li>
                            <a href="{{ $href }}" class="inline-flex min-h-11 items-center gap-1 hover:text-lime" @if ($ext) target="_blank" rel="noopener noreferrer" @endif>
                                {{ $label }}
                                @if ($ext)<x-icon name="external" class="h-3.5 w-3.5" /><span class="sr-only"> (membuka tab baru)</span>@endif
                            </a>
                        </li>
                    @endforeach
                </ul>
                <p class="mt-3 font-mono text-sm">{{ $o['domain'] }}</p>
            </div>
        </div>

        <div class="dash-t flex flex-col gap-4 py-8 md:flex-row md:items-center md:justify-between">
            <x-barcode seed="satriadarzkine.my.id" class="h-8 w-44 text-white" />
            <p class="text-sm text-white/70">© {{ now()->year }} {{ $o['name'] }}. Dibangun dengan Laravel 12 dan Tailwind CSS v4.</p>
            <p class="meta text-white/70">{{ $o['brand'] }} / {{ $o['handle'] }}</p>
        </div>
    </div>
</footer>
