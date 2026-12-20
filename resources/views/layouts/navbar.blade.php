@php
    $home = route('home');
    $links = [['Proyek', 'proyek'], ['Keahlian', 'keahlian'], ['Pengalaman', 'pengalaman'], ['Proses', 'proses'], ['Layanan', 'layanan'], ['Kontak', 'kontak']];
@endphp
<header class="fixed inset-x-0 top-3 z-50">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div data-nav class="group/nav flex items-center justify-between gap-2 rounded-full border border-line-soft bg-white/80 py-2 pl-4 pr-2 backdrop-blur-xl transition-shadow supports-[not(backdrop-filter:blur(1px))]:bg-white/95 data-[scrolled=true]:shadow-card">
            <a href="{{ $home }}" class="flex min-h-11 shrink-0 items-center gap-2.5 whitespace-nowrap rounded-full" aria-label="Satria Darzkine, ke beranda">
                <x-logo-mark />
                <span class="font-bold tracking-tight">Satria Darzkine</span>
            </a>

            <nav aria-label="Navigasi utama" class="hidden items-center gap-1 lg:flex">
                @foreach ($links as [$label, $id])
                    <a href="{{ $home }}#{{ $id }}" data-nav-link class="inline-flex min-h-11 shrink-0 items-center whitespace-nowrap rounded-full px-3 text-sm font-semibold text-ink-2 hover:bg-lime-soft hover:text-forest aria-[current=location]:bg-lime-soft aria-[current=location]:text-forest xl:px-3.5">{{ $label }}</a>
                @endforeach
            </nav>

            <div class="flex shrink-0 items-center gap-2">
                @if ($owner['has_cv'])
                    <a href="{{ $owner['cv_url'] }}" download class="btn-outline hidden whitespace-nowrap xl:inline-flex"><x-icon name="download" />Unduh CV</a>
                @endif
                <a href="{{ $home }}#kontak" class="btn-lime hidden whitespace-nowrap sm:inline-flex">Hubungi</a>
                <button type="button" data-menu-toggle aria-expanded="false" aria-controls="menu-mobile" aria-label="Buka menu"
                        class="grid h-11 w-11 shrink-0 place-items-center rounded-full border border-line bg-surface text-forest lg:hidden">
                    <x-icon name="menu" class="h-5 w-5" data-icon-open />
                    <x-icon name="close" class="hidden h-5 w-5" data-icon-close />
                </button>
            </div>
        </div>

        <div id="menu-mobile" data-menu hidden class="mt-2 max-h-[calc(100dvh-6rem)] overflow-y-auto rounded-[1.75rem] border border-line-soft bg-white p-3 shadow-soft lg:hidden">
            <nav aria-label="Navigasi seluler">
                @foreach ($links as [$label, $id])
                    <a href="{{ $home }}#{{ $id }}" data-nav-link class="{{ $loop->last ? '' : 'dash-b' }} flex min-h-12 items-center px-4 text-base font-semibold text-charcoal aria-[current=location]:text-forest aria-[current=location]:underline aria-[current=location]:underline-offset-4">{{ $label }}</a>
                @endforeach
            </nav>
            <div class="mt-3 grid gap-2">
                <a href="{{ $home }}#kontak" class="btn-lime w-full">Hubungi</a>
                @if ($owner['has_cv'])
                    <a href="{{ $owner['cv_url'] }}" download class="btn-outline w-full"><x-icon name="download" />Unduh CV</a>
                @endif
            </div>
        </div>
    </div>
</header>
