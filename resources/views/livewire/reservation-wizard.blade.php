@php
    $steps = [1 => 'Tarih & Misafir', 2 => 'Oda Seçimi', 3 => 'Bilgileriniz', 4 => 'Onay'];
@endphp

<div>
    {{-- Üst band --}}
    <section class="relative isolate overflow-hidden bg-forest-900 pt-[80px]">
        <img src="https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=2000&q=80"
             alt="" onerror="this.remove()" class="absolute inset-0 -z-10 h-full w-full object-cover opacity-30">
        <div class="absolute inset-0 -z-10 bg-forest-950/60"></div>
        <div class="container-x py-12 text-center">
            <div class="flex items-center justify-center gap-3">
                <span class="rule"></span><span class="eyebrow-light">Rezervasyon</span><span class="rule"></span>
            </div>
            <h1 class="mt-3 text-4xl text-white sm:text-5xl">Konaklamanızı planlayın</h1>

            {{-- Adım göstergesi --}}
            <ol class="mx-auto mt-8 flex max-w-2xl items-center justify-between">
                @foreach($steps as $n => $label)
                    <li class="flex flex-1 items-center {{ ! $loop->last ? 'after:mx-2 after:h-px after:flex-1 after:bg-white/20' : '' }}">
                        <div class="flex items-center gap-2">
                            <span @class([
                                'flex h-9 w-9 items-center justify-center rounded-full text-sm font-semibold ring-1 transition',
                                'bg-gold-500 text-forest-900 ring-gold-400' => $step >= $n,
                                'bg-white/5 text-cream-100/50 ring-white/20' => $step < $n,
                            ])>
                                @if($step > $n) <x-site.icon name="check" class="h-4 w-4" /> @else {{ $n }} @endif
                            </span>
                            <span class="hidden text-xs font-medium uppercase tracking-wider sm:block {{ $step >= $n ? 'text-gold-200' : 'text-cream-100/50' }}">{{ $label }}</span>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <section class="container-x py-16 sm:py-20">
        <div class="mx-auto max-w-4xl">

            {{-- ============================================ ADIM 1: TARİH --}}
            @if($step === 1)
                <div class="card p-7 sm:p-10">
                    <h2 class="text-2xl">Tarih ve misafir sayısı</h2>
                    <p class="mt-1.5 text-sm text-forest-500">Konaklama tarihlerinizi ve misafir sayınızı seçin.</p>

                    <div class="mt-7 grid gap-5 sm:grid-cols-2">
                        <label class="block">
                            <span class="mb-1.5 block text-sm font-medium text-forest-700">Giriş tarihi</span>
                            <input type="date" wire:model.live="checkIn" min="{{ now()->addDay()->toDateString() }}" class="field">
                            @error('checkIn')<span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>@enderror
                        </label>
                        <label class="block">
                            <span class="mb-1.5 block text-sm font-medium text-forest-700">Çıkış tarihi</span>
                            <input type="date" wire:model.live="checkOut" min="{{ now()->addDays(2)->toDateString() }}" class="field">
                            @error('checkOut')<span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>@enderror
                        </label>
                        <label class="block">
                            <span class="mb-1.5 block text-sm font-medium text-forest-700">Yetişkin</span>
                            <select wire:model.live="adults" class="field">
                                @for($i = 1; $i <= (int) site('max_guests', 6); $i++)<option value="{{ $i }}">{{ $i }}</option>@endfor
                            </select>
                            @error('adults')<span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>@enderror
                        </label>
                        <label class="block">
                            <span class="mb-1.5 block text-sm font-medium text-forest-700">Çocuk</span>
                            <select wire:model.live="children" class="field">
                                @for($i = 0; $i <= (int) site('max_guests', 6); $i++)<option value="{{ $i }}">{{ $i }}</option>@endfor
                            </select>
                            @error('children')<span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>@enderror
                        </label>
                    </div>

                    @if($this->nights > 0)
                        <p class="mt-5 text-sm text-forest-600">Toplam <strong class="text-forest-900">{{ $this->nights }} gece</strong> konaklama.</p>
                    @endif

                    <button wire:click="search" class="btn-primary mt-7 w-full sm:w-auto">
                        Müsaitlik Gör
                        <x-site.icon name="arrow" class="h-4 w-4" />
                    </button>
                </div>
            @endif

            {{-- =========================================== ADIM 2: ODALAR --}}
            @if($step === 2)
                {{-- Özet --}}
                <div class="mb-6 flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-forest-900 p-5 text-cream-50">
                    <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-sm">
                        <span class="inline-flex items-center gap-2"><x-site.icon name="calendar" class="h-4 w-4 text-gold-300" />{{ \Carbon\Carbon::parse($checkIn)->translatedFormat('d M') }} – {{ \Carbon\Carbon::parse($checkOut)->translatedFormat('d M Y') }}</span>
                        <span class="inline-flex items-center gap-2"><x-site.icon name="clock" class="h-4 w-4 text-gold-300" />{{ $this->nights }} gece</span>
                        <span class="inline-flex items-center gap-2"><x-site.icon name="users" class="h-4 w-4 text-gold-300" />{{ $adults }} yetişkin{{ $children ? ', '.$children.' çocuk' : '' }}</span>
                    </div>
                    <button wire:click="backToSearch" class="text-xs font-semibold uppercase tracking-wider text-gold-300 hover:text-gold-200">Değiştir</button>
                </div>

                @error('roomId')<div class="mb-4 rounded-xl bg-rose-50 p-3 text-sm text-rose-700 ring-1 ring-rose-200">{{ $message }}</div>@enderror

                <h2 class="text-2xl">Müsait odalar</h2>

                <div class="mt-6 space-y-5">
                    @forelse($this->availableRooms as $entry)
                        @php $room = $entry['room']; $quote = $entry['quote']; $units = $entry['units']; @endphp
                        <div class="card overflow-hidden sm:flex">
                            <div class="sm:w-64 sm:flex-shrink-0">
                                <img src="{{ $room->coverImage() ?: 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?auto=format&fit=crop&w=600&q=80' }}"
                                     alt="{{ $room->name }}" onerror="this.style.display='none'"
                                     class="h-48 w-full object-cover sm:h-full">
                            </div>
                            <div class="flex flex-1 flex-col p-6 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <h3 class="text-xl">{{ $room->name }}</h3>
                                    <p class="mt-1 line-clamp-2 text-sm text-forest-600">{{ $room->short_description }}</p>
                                    <div class="mt-3 flex flex-wrap gap-x-5 gap-y-1.5 text-xs text-forest-500">
                                        <span class="inline-flex items-center gap-1.5"><x-site.icon name="users" class="h-4 w-4 text-gold-500" />{{ $room->capacityLabel() }}</span>
                                        @if($room->size_m2)<span class="inline-flex items-center gap-1.5"><x-site.icon name="ruler" class="h-4 w-4 text-gold-500" />{{ $room->size_m2 }} m²</span>@endif
                                        @if($units <= 3)<span class="font-medium text-gold-700">Son {{ $units }} oda!</span>@endif
                                    </div>
                                </div>
                                <div class="mt-4 text-right sm:mt-0 sm:pl-6">
                                    <p class="text-xs text-forest-400">{{ $quote['nights'] }} gece toplam</p>
                                    <p class="font-display text-2xl font-semibold text-forest-900">{{ money($quote['total']) }}</p>
                                    <p class="text-xs text-forest-400">{{ money($quote['price_per_night']) }} / gece</p>
                                    <button wire:click="selectRoom({{ $room->id }})" class="btn-primary mt-3 w-full text-xs">Seç</button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="card p-10 text-center">
                            <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-forest-50 text-forest-400"><x-site.icon name="calendar" class="h-7 w-7" /></span>
                            <h3 class="mt-4 text-xl">Bu tarihlerde müsait oda bulunamadı</h3>
                            <p class="mt-2 text-sm text-forest-500">Lütfen farklı tarihler veya misafir sayısı deneyin.</p>
                            <button wire:click="backToSearch" class="btn-ghost mt-5 text-xs">Tarihleri Değiştir</button>
                        </div>
                    @endforelse
                </div>
            @endif

            {{-- ========================================== ADIM 3: BİLGİLER --}}
            @if($step === 3 && $this->selectedRoom)
                <div class="grid gap-7 lg:grid-cols-5">
                    {{-- Form --}}
                    <div class="lg:col-span-3">
                        <div class="card p-7 sm:p-9">
                            <h2 class="text-2xl">Misafir bilgileri</h2>
                            <p class="mt-1.5 text-sm text-forest-500">Rezervasyonu tamamlamak için bilgilerinizi girin.</p>

                            <div class="mt-7 space-y-5">
                                <label class="block">
                                    <span class="mb-1.5 block text-sm font-medium text-forest-700">Ad Soyad</span>
                                    <input type="text" wire:model="guestName" class="field" placeholder="Adınız Soyadınız">
                                    @error('guestName')<span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>@enderror
                                </label>
                                <div class="grid gap-5 sm:grid-cols-2">
                                    <label class="block">
                                        <span class="mb-1.5 block text-sm font-medium text-forest-700">Telefon</span>
                                        <input type="tel" wire:model="guestPhone" class="field" placeholder="05XX XXX XX XX">
                                        @error('guestPhone')<span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>@enderror
                                    </label>
                                    <label class="block">
                                        <span class="mb-1.5 block text-sm font-medium text-forest-700">E-posta</span>
                                        <input type="email" wire:model="guestEmail" class="field" placeholder="ornek@mail.com">
                                        @error('guestEmail')<span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>@enderror
                                    </label>
                                </div>
                                <label class="block">
                                    <span class="mb-1.5 block text-sm font-medium text-forest-700">Notlar (opsiyonel)</span>
                                    <textarea wire:model="notes" rows="3" class="field" placeholder="Özel istekleriniz (yüksek kat, geç giriş, vb.)"></textarea>
                                    @error('notes')<span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>@enderror
                                </label>
                                <label class="flex items-start gap-3 text-sm text-forest-600">
                                    <input type="checkbox" wire:model="kvkk" class="mt-0.5 h-5 w-5 rounded border-forest-300 text-forest-700 focus:ring-gold-500">
                                    <span>Kişisel verilerimin rezervasyon amacıyla işlenmesini kabul ediyorum (KVKK).</span>
                                </label>
                                @error('kvkk')<span class="-mt-2 block text-xs text-rose-600">{{ $message }}</span>@enderror
                            </div>

                            <div class="mt-7 flex flex-wrap gap-3">
                                <button wire:click="backToRooms" class="btn-ghost text-xs">← Geri</button>
                                <button wire:click="submit" wire:loading.attr="disabled" class="btn-primary flex-1 sm:flex-none">
                                    <span wire:loading.remove wire:target="submit">Rezervasyonu Tamamla</span>
                                    <span wire:loading wire:target="submit">İşleniyor…</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Özet --}}
                    <div class="lg:col-span-2">
                        <div class="card sticky top-24 overflow-hidden">
                            <img src="{{ $this->selectedRoom->coverImage() ?: 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?auto=format&fit=crop&w=600&q=80' }}"
                                 alt="{{ $this->selectedRoom->name }}" onerror="this.style.display='none'" class="h-40 w-full object-cover">
                            <div class="p-6">
                                <h3 class="text-xl">{{ $this->selectedRoom->name }}</h3>
                                <dl class="mt-4 space-y-2.5 text-sm">
                                    <div class="flex justify-between"><dt class="text-forest-500">Giriş</dt><dd class="font-medium text-forest-900">{{ \Carbon\Carbon::parse($checkIn)->translatedFormat('d M Y') }}</dd></div>
                                    <div class="flex justify-between"><dt class="text-forest-500">Çıkış</dt><dd class="font-medium text-forest-900">{{ \Carbon\Carbon::parse($checkOut)->translatedFormat('d M Y') }}</dd></div>
                                    <div class="flex justify-between"><dt class="text-forest-500">Misafir</dt><dd class="font-medium text-forest-900">{{ $adults }} yetişkin{{ $children ? ', '.$children.' çocuk' : '' }}</dd></div>
                                    <div class="flex justify-between"><dt class="text-forest-500">{{ money($this->quote['price_per_night']) }} × {{ $this->quote['nights'] }} gece</dt><dd class="font-medium text-forest-900">{{ money($this->quote['total']) }}</dd></div>
                                </dl>
                                <div class="my-4 h-px bg-forest-100"></div>
                                <div class="flex items-end justify-between">
                                    <span class="text-sm font-medium text-forest-700">Toplam</span>
                                    <span class="font-display text-2xl font-semibold text-forest-900">{{ money($this->quote['total']) }}</span>
                                </div>
                                <p class="mt-2 text-xs text-forest-400">Ödeme otelde alınır. Bu bir rezervasyon talebidir.</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- ============================================ ADIM 4: ONAY --}}
            @if($step === 4)
                <div class="card p-10 text-center sm:p-14">
                    <span class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-forest-50 text-forest-700 ring-1 ring-forest-100">
                        <x-site.icon name="check" class="h-10 w-10" />
                    </span>
                    <h2 class="mt-6 text-3xl sm:text-4xl">Rezervasyon talebiniz alındı</h2>
                    <p class="mt-3 text-forest-600">Teşekkür ederiz! Talebiniz ekibimize iletildi. En kısa sürede sizinle iletişime geçeceğiz.</p>

                    <div class="mx-auto mt-7 inline-flex flex-col items-center rounded-2xl bg-cream-100 px-8 py-5 ring-1 ring-forest-100">
                        <span class="text-xs uppercase tracking-wider text-forest-400">Rezervasyon numarası</span>
                        <span class="font-display text-3xl font-semibold tracking-wide text-forest-900">{{ $reference }}</span>
                    </div>

                    <div class="mt-8 flex flex-wrap justify-center gap-3">
                        <a href="{{ route('home') }}" class="btn-dark text-xs">Ana Sayfa</a>
                        <button wire:click="resetWizard" class="btn-ghost text-xs">Yeni Rezervasyon</button>
                    </div>
                </div>
            @endif
        </div>
    </section>
</div>
