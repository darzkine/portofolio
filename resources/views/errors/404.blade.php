@extends('layouts.main')

@section('title', 'Halaman tidak ditemukan | Satria Darzkine')

@section('content')
<section class="pb-20 pt-32 md:pb-28 md:pt-40">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <p class="font-mono text-7xl font-extrabold tracking-tight text-forest md:text-9xl" aria-hidden="true">404</p>
        <h1 class="mt-4 text-4xl font-extrabold leading-[1.05] tracking-tight md:text-6xl">Halaman ini tidak ada.</h1>
        <p class="mt-5 max-w-[60ch] text-lg leading-relaxed text-ink-2">Alamatnya mungkin salah ketik, atau halamannya sudah dipindahkan.</p>
        <a href="{{ route('home') }}" class="btn-lime mt-8">Kembali ke beranda</a>
    </div>
</section>
@endsection
