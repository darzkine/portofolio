<div class="rounded-2xl bg-white p-4" aria-hidden="true">
    <ul class="space-y-2 font-mono text-xs">
        @foreach ([['GET', '/destinasi'], ['GET', '/kuliner'], ['GET', '/hotel'], ['GET', '/transportasi'], ['POST', '/tiket']] as [$method, $path])
            <li class="flex items-center gap-3 rounded-xl bg-paper px-3 py-2">
                <span class="w-12 rounded-full {{ $method === 'POST' ? 'bg-forest text-white' : 'bg-lime-soft text-forest' }} px-2 py-0.5 text-center font-bold">{{ $method }}</span>
                <span class="text-charcoal">{{ $path }}</span>
                <span class="ml-auto h-2 w-2 rounded-full bg-forest"></span>
            </li>
        @endforeach
    </ul>
</div>
