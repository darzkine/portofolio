@php
    $catIcon = ['Web App' => 'code', 'Mobile' => 'layers', 'API & Database' => 'database', 'UI/UX' => 'layers'];
@endphp
@extends('layouts.main')

@section('title', $project['title'].' | Satria Darzkine')
@section('description', $project['summary'])

@section('content')
<article class="pb-20 pt-32 md:pb-28 md:pt-40">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <nav aria-label="Breadcrumb">
            <ol class="flex flex-wrap items-center gap-x-2 text-sm text-ink-2">
                <li><a href="{{ route('home') }}" class="inline-flex min-h-11 items-center underline underline-offset-4 hover:text-forest">Beranda</a></li>
                <li aria-hidden="true" class="font-mono">/</li>
                <li><a href="{{ route('home') }}#proyek" class="inline-flex min-h-11 items-center underline underline-offset-4 hover:text-forest">Proyek</a></li>
                <li aria-hidden="true" class="font-mono">/</li>
                <li aria-current="page" class="font-semibold text-charcoal">{{ $project['title'] }}</li>
            </ol>
        </nav>

        <header class="mt-6">
            <p class="flex flex-wrap items-center gap-3">
                <span class="meta text-ink-2">{{ $project['code'] }}</span>
                <span class="meta tabular-nums text-ink-2">{{ $project['year'] }}</span>
                @foreach ($project['categories'] as $c)
                    <span class="badge-lime font-mono">{{ $c }}</span>
                @endforeach
            </p>
            <h1 class="mt-4 text-4xl font-extrabold leading-[1.05] tracking-tight md:text-6xl">{{ $project['title'] }}</h1>
            <p class="mt-5 max-w-[60ch] text-lg leading-relaxed text-ink-2">{{ $project['summary'] }}</p>
        </header>

        <div class="mt-10 aspect-[16/10] overflow-hidden rounded-[1.75rem]">
            @if ($project['cover_url'])
                <img src="{{ $project['cover_url'] }}" alt="Poster proyek {{ $project['title'] }}" width="1600" height="1000" loading="eager" fetchpriority="high" decoding="async" class="h-full w-full object-cover object-center">
            @else
                <x-project-cover :project="$project" size="lg" />
            @endif
        </div>

        <div class="mt-12 grid gap-10 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <h2 class="text-3xl font-bold tracking-tight">Sorotan</h2>
                <ul class="mt-5">
                    @foreach ($project['highlights'] as $h)
                        <li class="dash-t py-3">{{ $h }}</li>
                    @endforeach
                </ul>

                @if ($project['case_study'])
                    <h2 class="mt-12 text-3xl font-bold tracking-tight">Studi kasus</h2>
                    @foreach (['problem' => 'Masalah', 'approach' => 'Pendekatan', 'result' => 'Hasil'] as $key => $label)
                        @if (!empty($project['case_study'][$key]))
                            <h3 class="mt-6 text-xl font-bold tracking-tight">{{ $label }}</h3>
                            <p class="mt-2 max-w-[60ch] leading-relaxed text-ink-2">{{ $project['case_study'][$key] }}</p>
                        @endif
                    @endforeach
                @endif
            </div>

            <aside class="lg:col-span-5">
                <div class="rounded-[1.75rem] border border-line bg-surface p-6 lg:sticky lg:top-28">
                    <h2 class="text-xl font-bold tracking-tight">Teknologi</h2>
                    <ul class="mt-3 flex flex-wrap gap-2">
                        @foreach ($project['stack'] as $t)<li class="badge-lime">{{ $t }}</li>@endforeach
                    </ul>
                    <h2 class="mt-6 text-xl font-bold tracking-tight">Kategori</h2>
                    <ul class="mt-3 flex flex-wrap gap-2">
                        @foreach ($project['categories'] as $c)<li class="badge-lime gap-1.5"><x-icon :name="$catIcon[$c] ?? 'code'" class="h-3.5 w-3.5" />{{ $c }}</li>@endforeach
                    </ul>
                    @if ($project['live'] || $project['github'])
                        <div class="dash-t mt-6 flex flex-wrap gap-3 pt-6">
                            @if ($project['live'])
                                <a href="{{ $project['live'] }}" target="_blank" rel="noopener noreferrer" class="btn-lime">Live Demo<x-icon name="external" /><span class="sr-only"> (membuka tab baru)</span></a>
                            @endif
                            @if ($project['github'])
                                <a href="{{ $project['github'] }}" target="_blank" rel="noopener noreferrer" class="btn-outline">GitHub<x-icon name="external" /><span class="sr-only"> (membuka tab baru)</span></a>
                            @endif
                        </div>
                    @endif
                </div>
            </aside>
        </div>

        <nav aria-label="Proyek lain" class="mt-16">
            <div class="grid gap-4 sm:grid-cols-2">
                @foreach ([['SEBELUMNYA', $prev, 'arrow-left'], ['BERIKUTNYA', $next, 'arrow-right']] as [$label, $p, $dir])
                    <a href="{{ $p['url'] }}" class="block rounded-2xl border border-line p-5 transition hover:border-forest">
                        <span class="meta inline-flex items-center gap-1.5 text-ink-2">
                            @if ($dir === 'arrow-left')<x-icon name="arrow-left" class="h-3.5 w-3.5" />@endif
                            {{ $label }}
                            @if ($dir === 'arrow-right')<x-icon name="arrow-right" class="h-3.5 w-3.5" />@endif
                        </span>
                        <span class="mt-2 block font-mono text-xs uppercase tracking-[0.12em] text-ink-2">{{ $p['code'] }}</span>
                        <span class="mt-1 block text-lg font-bold tracking-tight">{{ $p['title'] }}</span>
                    </a>
                @endforeach
            </div>
            <a href="{{ route('home') }}#proyek" class="mt-6 inline-flex min-h-11 items-center font-semibold text-forest underline underline-offset-4">Kembali ke daftar proyek</a>
        </nav>
    </div>
</article>
@endsection
