@props(['compact' => false])

@php
    $minIn  = now()->addDay()->toDateString();
    $defIn  = request('check_in',  now()->addDay()->toDateString());
    $defOut = request('check_out', now()->addDays(3)->toDateString());
    $maxGuests = (int) site('max_guests', 6);
@endphp

<form action="{{ route('reservation') }}" method="GET"
      class="grid grid-cols-1 gap-3 rounded-3xl bg-white/95 p-4 shadow-2xl shadow-forest-950/20 ring-1 ring-white/40 backdrop-blur sm:grid-cols-2 lg:grid-cols-[1fr_1fr_auto_auto_auto] lg:items-end lg:gap-2 lg:p-3">
    <label class="block">
        <span class="mb-1 block px-1 text-[11px] font-semibold uppercase tracking-wider text-forest-500">Giriş</span>
        <input type="date" name="check_in" value="{{ $defIn }}" min="{{ $minIn }}" required
               class="field py-2.5 text-sm">
    </label>
    <label class="block">
        <span class="mb-1 block px-1 text-[11px] font-semibold uppercase tracking-wider text-forest-500">Çıkış</span>
        <input type="date" name="check_out" value="{{ $defOut }}" min="{{ now()->addDays(2)->toDateString() }}" required
               class="field py-2.5 text-sm">
    </label>
    <label class="block">
        <span class="mb-1 block px-1 text-[11px] font-semibold uppercase tracking-wider text-forest-500">Yetişkin</span>
        <select name="adults" class="field py-2.5 text-sm">
            @for($i = 1; $i <= $maxGuests; $i++)
                <option value="{{ $i }}" @selected((int) request('adults', 2) === $i)>{{ $i }}</option>
            @endfor
        </select>
    </label>
    <label class="block">
        <span class="mb-1 block px-1 text-[11px] font-semibold uppercase tracking-wider text-forest-500">Çocuk</span>
        <select name="children" class="field py-2.5 text-sm">
            @for($i = 0; $i <= $maxGuests; $i++)
                <option value="{{ $i }}" @selected((int) request('children', 0) === $i)>{{ $i }}</option>
            @endfor
        </select>
    </label>
    <button type="submit" class="btn-primary h-[46px] w-full whitespace-nowrap lg:w-auto">
        <x-site.icon name="arrow" class="h-4 w-4" />
        Müsaitlik Gör
    </button>
</form>
