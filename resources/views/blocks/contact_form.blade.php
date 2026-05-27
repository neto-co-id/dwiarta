@php
    $showPhone = $data['show_phone'] ?? true;
    $showEmail = $data['show_email'] ?? true;
    $showAddress = $data['show_address'] ?? true;
    $showHours = $data['show_hours'] ?? true;
    $successMessage = $data['success_message'] ?? 'Pesan Anda berhasil terkirim. Tim kami akan menghubungi balik dalam 1×24 jam.';

    $phone = $settings->get('contact_phone');
    $email = $settings->get('contact_email');
    $address = $settings->get('contact_address');
    $hours = $settings->get('business_hours');
    $contactWa = preg_replace('/\D+/', '', (string) $settings->get('contact_wa', ''));

    $errors = $errors ?? new \Illuminate\Support\ViewErrorBag;
@endphp

<section class="py-16 md:py-24 bg-graphite light:bg-paper">
    <div class="mx-auto max-w-6xl px-5 sm:px-8 grid lg:grid-cols-[1.2fr_1fr] gap-12">
        <div>
            <h2 class="display text-2xl md:text-3xl text-bone light:text-ink mb-6">Kirim pesan</h2>

            @if(session('contact_success'))
                <div class="mb-6 rounded-2xl border border-gold/30 light:border-gold-deep/40 bg-gold/5 light:bg-gold-deep/10 p-5">
                    <p class="text-bone light:text-ink text-sm leading-relaxed">{{ $successMessage }}</p>
                    @if(session('wa_url'))
                        <a href="{{ session('wa_url') }}" target="_blank" rel="noopener" class="mt-3 inline-flex items-center gap-2 text-sm text-gold light:text-gold-deep hover:gap-3 transition-all">
                            Kirim via WhatsApp
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
                        </a>
                    @endif
                </div>
            @endif

            <form method="POST" action="{{ route('contact.submit') }}" class="space-y-5">
                @csrf
                <div>
                    <label for="name" class="block text-xs uppercase tracking-widest text-mist light:text-graphite-2 mb-2">Nama</label>
                    <input id="name" name="name" type="text" required maxlength="120" value="{{ old('name') }}"
                           class="w-full bg-stone light:bg-cream border border-white/10 light:border-ink/15 rounded-xl px-4 py-3 text-bone light:text-ink placeholder:text-mist/40 light:placeholder:text-graphite-2/50 focus:outline-none focus:border-gold/60 light:focus:border-gold-deep/60 transition"
                           placeholder="Nama Anda">
                    @error('name')<p class="mt-1 text-xs text-blush">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="contact" class="block text-xs uppercase tracking-widest text-mist light:text-graphite-2 mb-2">Email atau No. WhatsApp</label>
                    <input id="contact" name="contact" type="text" required maxlength="120" value="{{ old('contact') }}"
                           class="w-full bg-stone light:bg-cream border border-white/10 light:border-ink/15 rounded-xl px-4 py-3 text-bone light:text-ink placeholder:text-mist/40 light:placeholder:text-graphite-2/50 focus:outline-none focus:border-gold/60 light:focus:border-gold-deep/60 transition"
                           placeholder="email@anda.com / 0812-xxxx">
                    @error('contact')<p class="mt-1 text-xs text-blush">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="message" class="block text-xs uppercase tracking-widest text-mist light:text-graphite-2 mb-2">Pesan</label>
                    <textarea id="message" name="message" rows="5" required maxlength="2000"
                              class="w-full bg-stone light:bg-cream border border-white/10 light:border-ink/15 rounded-xl px-4 py-3 text-bone light:text-ink placeholder:text-mist/40 light:placeholder:text-graphite-2/50 focus:outline-none focus:border-gold/60 light:focus:border-gold-deep/60 transition"
                              placeholder="Ceritakan rencana proyek Anda...">{{ old('message') }}</textarea>
                    @error('message')<p class="mt-1 text-xs text-blush">{{ $message }}</p>@enderror
                </div>

                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-full bg-gold light:bg-gold-deep text-ink px-7 py-3.5 text-sm font-medium hover:bg-bone light:hover:bg-ink light:hover:text-bone transition focus:outline-none focus:ring-2 focus:ring-gold focus:ring-offset-2 focus:ring-offset-graphite light:focus:ring-offset-paper">
                    Kirim Pesan
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
                </button>
            </form>
        </div>

        <aside class="space-y-7">
            <h2 class="display text-2xl md:text-3xl text-bone light:text-ink">Atau hubungi kami langsung</h2>

            @if($showPhone && $phone)
                <div>
                    <p class="text-xs uppercase tracking-widest text-gold light:text-gold-deep mb-1">Telepon</p>
                    <p class="text-bone light:text-ink">{{ $phone }}</p>
                </div>
            @endif

            @if($showEmail && $email)
                <div>
                    <p class="text-xs uppercase tracking-widest text-gold light:text-gold-deep mb-1">Email</p>
                    <a href="mailto:{{ $email }}" class="text-bone light:text-ink hover:text-gold light:hover:text-gold-deep transition">{{ $email }}</a>
                </div>
            @endif

            @if($showAddress && $address)
                <div>
                    <p class="text-xs uppercase tracking-widest text-gold light:text-gold-deep mb-1">Alamat</p>
                    <p class="text-bone light:text-ink leading-relaxed">{{ $address }}</p>
                </div>
            @endif

            @if($showHours && $hours)
                <div>
                    <p class="text-xs uppercase tracking-widest text-gold light:text-gold-deep mb-1">Jam Operasional</p>
                    <p class="text-bone light:text-ink leading-relaxed">{{ $hours }}</p>
                </div>
            @endif

            @if($contactWa)
                <a href="https://wa.me/{{ $contactWa }}" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-2 rounded-full border border-bone/20 light:border-ink/20 px-5 py-2.5 text-sm text-bone light:text-ink hover:bg-bone hover:text-ink light:hover:bg-ink light:hover:text-bone transition">
                    Chat WhatsApp
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
                </a>
            @endif
        </aside>
    </div>
</section>
