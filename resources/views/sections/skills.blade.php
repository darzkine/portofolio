<section id="keahlian" data-section aria-labelledby="keahlian-judul" class="py-20 md:py-28">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <header class="fade-up mb-12 grid gap-6 md:mb-16 lg:grid-cols-12 lg:items-end">
            <h2 id="keahlian-judul" class="text-3xl font-bold leading-tight tracking-tight md:text-4xl lg:col-span-7">Empat bidang yang saya kerjakan</h2>
            <p class="max-w-[60ch] leading-relaxed text-ink-2 lg:col-span-5">Setiap kartu menyebut proyek tempat saya memakainya.</p>
        </header>

        <div class="fade-up grid gap-4 md:grid-cols-2 lg:grid-cols-12 lg:gap-5">
            @foreach ($skills as $s)
                @switch($s['variant'])
                    @case('k1')
                        <article class="relative flex min-h-[28rem] flex-col overflow-hidden rounded-[1.75rem] bg-lime-soft p-6 text-forest sm:p-8 lg:col-span-5">
                            @include('sections._skill-text')
                            <div class="mt-auto min-h-0 overflow-hidden pt-6"><x-ui.endpoints /></div>
                        </article>
                    @break
                    @case('k2')
                        <article class="skill-k2 relative flex min-h-[28rem] flex-col overflow-hidden rounded-[1.75rem] p-6 text-forest sm:p-8 lg:col-span-7">
                            @include('sections._skill-text')
                            <div class="mt-auto min-h-0 overflow-hidden pt-6"><x-ui.schema /></div>
                        </article>
                    @break
                    @case('k3')
                        <article class="skill-k3 relative grid min-h-[30rem] grid-rows-[2fr_3fr] overflow-hidden rounded-[1.75rem] p-6 text-white sm:p-8 lg:col-span-5">
                            <x-ui.phone />
                            <div class="min-h-0">@include('sections._skill-text')</div>
                        </article>
                    @break
                    @case('k4')
                        <article class="skill-k4 relative grid min-h-[30rem] grid-rows-[11fr_9fr] overflow-hidden rounded-[1.75rem] p-6 text-white sm:p-8 lg:col-span-7 lg:grid-cols-[11fr_9fr] lg:grid-rows-1">
                            <div class="min-h-0">@include('sections._skill-text')</div>
                            <div class="min-h-0 overflow-hidden pt-4 lg:pl-4 lg:pt-0"><x-ui.topology /></div>
                        </article>
                    @break
                @endswitch
            @endforeach
        </div>
    </div>
</section>
