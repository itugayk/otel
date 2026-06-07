<x-layouts.app title="İletişim"
    description="Vivre Boutique Hotel ile iletişime geçin — rezervasyon, bilgi ve özel talepleriniz için.">

    <x-site.page-hero
        eyebrow="İletişim"
        title="Bize ulaşın"
        subtitle="Rezervasyon, özel talepler ve sorularınız için ekibimiz hizmetinizde."
        image="https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?auto=format&fit=crop&w=2000&q=80" />

    <section class="container-x py-20 sm:py-24">
        <div class="grid gap-12 lg:grid-cols-5">
            {{-- İletişim bilgileri --}}
            <div class="reveal lg:col-span-2">
                <h2 class="text-3xl">İletişim bilgileri</h2>
                <p class="mt-3 text-forest-600">Doğrudan bizi arayabilir ya da formu doldurabilirsiniz.</p>

                <ul class="mt-8 space-y-5 text-sm">
                    <li class="flex gap-4">
                        <span class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-full bg-gold-50 text-gold-600"><x-site.icon name="pin" class="h-5 w-5" /></span>
                        <div><p class="font-semibold text-forest-900">Adres</p><p class="text-forest-600">{{ site('address') }}</p></div>
                    </li>
                    <li class="flex gap-4">
                        <span class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-full bg-gold-50 text-gold-600"><x-site.icon name="concierge" class="h-5 w-5" /></span>
                        <div><p class="font-semibold text-forest-900">Telefon</p><a href="tel:{{ site('contact_phone_e164') }}" class="text-forest-600 hover:text-gold-700">{{ site('contact_phone') }}</a></div>
                    </li>
                    <li class="flex gap-4">
                        <span class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-full bg-gold-50 text-gold-600"><x-site.icon name="sparkle" class="h-5 w-5" /></span>
                        <div><p class="font-semibold text-forest-900">E-posta</p><a href="mailto:{{ site('contact_email') }}" class="text-forest-600 hover:text-gold-700">{{ site('contact_email') }}</a></div>
                    </li>
                    <li class="flex gap-4">
                        <span class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-full bg-gold-50 text-gold-600"><x-site.icon name="clock" class="h-5 w-5" /></span>
                        <div>
                            <p class="font-semibold text-forest-900">Saatler</p>
                            @foreach(site('working_hours', []) as $label => $time)
                                <p class="text-forest-600">{{ $label }}: {{ $time }}</p>
                            @endforeach
                        </div>
                    </li>
                </ul>
            </div>

            {{-- Form --}}
            <div class="reveal lg:col-span-3">
                <div class="card p-7 sm:p-9">
                    @if(session('contact_sent'))
                        <div class="mb-6 flex items-center gap-3 rounded-2xl bg-forest-50 p-4 text-sm text-forest-800 ring-1 ring-forest-200">
                            <x-site.icon name="check" class="h-5 w-5 text-forest-600" />
                            Mesajınız alındı. En kısa sürede size dönüş yapacağız.
                        </div>
                    @endif

                    <form action="{{ route('contact.submit') }}" method="POST" class="space-y-5">
                        @csrf
                        <div class="grid gap-5 sm:grid-cols-2">
                            <label class="block">
                                <span class="mb-1.5 block text-sm font-medium text-forest-700">Ad Soyad</span>
                                <input type="text" name="name" value="{{ old('name') }}" required class="field">
                                @error('name')<span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>@enderror
                            </label>
                            <label class="block">
                                <span class="mb-1.5 block text-sm font-medium text-forest-700">Telefon</span>
                                <input type="tel" name="phone" value="{{ old('phone') }}" class="field">
                                @error('phone')<span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>@enderror
                            </label>
                        </div>
                        <label class="block">
                            <span class="mb-1.5 block text-sm font-medium text-forest-700">E-posta</span>
                            <input type="email" name="email" value="{{ old('email') }}" required class="field">
                            @error('email')<span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>@enderror
                        </label>
                        <label class="block">
                            <span class="mb-1.5 block text-sm font-medium text-forest-700">Mesajınız</span>
                            <textarea name="message" rows="5" required class="field">{{ old('message') }}</textarea>
                            @error('message')<span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>@enderror
                        </label>
                        <button type="submit" class="btn-primary w-full sm:w-auto">Mesajı Gönder</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
