@props(['tone' => 'dark'])
@php $light = $tone === 'light'; @endphp
<span {{ $attributes->merge(['class' => 'relative grid h-9 w-9 shrink-0 place-items-center rounded-xl text-xs font-extrabold tracking-tight '.($light ? 'bg-white text-forest' : 'bg-forest text-white')]) }} aria-hidden="true">
    SD
    <span class="absolute -bottom-0.5 -right-0.5 h-2 w-2 rounded-full bg-lime"></span>
</span>
