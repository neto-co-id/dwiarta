@extends('layouts.app')
@section('title', 'Kontak')
@section('content')

{{-- ============================================================ --}}
{{-- PAGE HERO                                                     --}}
{{-- ============================================================ --}}
<section class="bg-graphite pt-32 md:pt-40 pb-16 film-grain relative overflow-hidden">
    {{-- Subtle vignette overlay --}}
    <div class="vignette pointer-events-none absolute inset-0"></div>

    <div class="relative max-w-6xl mx-auto px-5 sm:px-8">
        <div class="reveal">
            <p class="text-gold text-xs font-medium uppercase tracking-widest mb-4">Hubungi Kami</p>
        </div>
        <h1 class="display text-4xl sm:text-5xl md:text-6xl text-bone leading-tight mb-5 reveal">
            Mari Bicara Tentang<br class="hidden sm:block"> Proyek Anda
        </h1>
        <p class="text-mist text-lg max-w-xl reveal">
            Ceritakan kebutuhan Anda, dan kami akan merespons dalam 1&times;24 jam.
        </p>
    </div>
</section>

{{-- ============================================================ --}}
{{-- MAIN CONTENT — form + info sidebar                           --}}
{{-- ============================================================ --}}
<section class="bg-ink">
    <div class="max-w-6xl mx-auto px-5 sm:px-8 py-16 grid md:grid-cols-[1.2fr_0.8fr] gap-12 md:gap-20">

        {{-- ---------------------------------------------------- --}}
        {{-- LEFT: CONTACT FORM                                    --}}
        {{-- ---------------------------------------------------- --}}
        <div class="reveal">
            <div class="bg-stone rounded-2xl p-8 md:p-10 ring-1 ring-white/5">

                @if(session('contact_success'))
                {{-- ---- SUCCESS STATE ---- --}}
                <div class="text-center py-8">
                    <div class="mx-auto mb-6 inline-flex h-16 w-16 items-center justify-center rounded-full bg-gold/10 ring-1 ring-gold/30">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-gold" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                             stroke-linejoin="round" aria-hidden="true">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                    </div>

                    <h3 class="display text-2xl text-bone mb-3">Pesan Terkirim!</h3>
                    <p class="text-mist mb-8">
                        Terima kasih telah menghubungi kami.<br>Kami akan segera merespons.
                    </p>

                    @if(session('wa_url'))
                    <a href="{{ session('wa_url') }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-2.5 rounded-full bg-gold text-ink px-6 py-3 font-medium hover:bg-bone transition-colors">
                        {{-- WhatsApp icon --}}
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" viewBox="0 0 24 24"
                             fill="currentColor" aria-hidden="true">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15
                                     -.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075
                                     -.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059
                                     -.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52
                                     .149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52
                                     -.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51
                                     a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372
                                     -.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074
                                     .149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625
                                     .712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413
                                     .248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                            <path d="M12 0C5.373 0 0 5.373 0 12c0 2.127.558 4.122 1.532 5.849L.073 23.49a.75.75 0 0 0 .918.918l5.642-1.46A11.945 11.945 0 0 0 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.75a9.71 9.71 0 0 1-4.953-1.355l-.355-.211-3.685.953.977-3.567-.232-.368A9.712 9.712 0 0 1 2.25 12C2.25 6.615 6.615 2.25 12 2.25S21.75 6.615 21.75 12 17.385 21.75 12 21.75z"/>
                        </svg>
                        Chat Langsung di WhatsApp
                    </a>
                    @endif

                    <div class="mt-6">
                        <a href="{{ route('contact.index') }}"
                           class="text-sm text-mist hover:text-bone transition-colors">
                            &larr; Kirim pesan lain
                        </a>
                    </div>
                </div>

                @else
                {{-- ---- FORM STATE ---- --}}
                <h2 class="display text-2xl text-bone mb-1">Kirim Pesan</h2>
                <p class="text-mist text-sm mb-8">Isi formulir di bawah dan tim kami akan segera menghubungi Anda.</p>

                <form method="POST" action="{{ route('contact.submit') }}" novalidate>
                    @csrf
                    <div class="space-y-5">

                        {{-- Name --}}
                        <div>
                            <label for="name" class="block text-sm text-mist mb-2">
                                Nama Lengkap <span class="text-gold">*</span>
                            </label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="Budi Santoso"
                                maxlength="120"
                                required
                                autocomplete="name"
                                class="w-full bg-charcoal border border-white/10 rounded-xl px-5 py-3.5 text-bone placeholder:text-mist/50 focus:outline-none focus:border-gold/50 focus:ring-1 focus:ring-gold/20 transition @error('name') border-red-500/60 @enderror"
                            >
                            @error('name')
                            <p class="mt-1.5 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Contact (WA / Email) --}}
                        <div>
                            <label for="contact" class="block text-sm text-mist mb-2">
                                WhatsApp / Email <span class="text-gold">*</span>
                            </label>
                            <input
                                type="text"
                                id="contact"
                                name="contact"
                                value="{{ old('contact') }}"
                                placeholder="08xxxxxxxxxx atau nama@email.com"
                                maxlength="120"
                                required
                                autocomplete="tel"
                                class="w-full bg-charcoal border border-white/10 rounded-xl px-5 py-3.5 text-bone placeholder:text-mist/50 focus:outline-none focus:border-gold/50 focus:ring-1 focus:ring-gold/20 transition @error('contact') border-red-500/60 @enderror"
                            >
                            @error('contact')
                            <p class="mt-1.5 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Message --}}
                        <div>
                            <label for="message" class="block text-sm text-mist mb-2">
                                Pesan <span class="text-gold">*</span>
                            </label>
                            <textarea
                                id="message"
                                name="message"
                                rows="5"
                                maxlength="2000"
                                required
                                placeholder="Ceritakan kebutuhan proyek Anda — jenis acara, tanggal, lokasi, atau detail lainnya…"
                                class="w-full bg-charcoal border border-white/10 rounded-xl px-5 py-3.5 text-bone placeholder:text-mist/50 focus:outline-none focus:border-gold/50 focus:ring-1 focus:ring-gold/20 transition resize-none @error('message') border-red-500/60 @enderror"
                            >{{ old('message') }}</textarea>
                            @error('message')
                            <p class="mt-1.5 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Submit --}}
                        <div class="pt-1">
                            <button
                                type="submit"
                                class="w-full rounded-full bg-gold text-ink py-4 font-medium hover:bg-bone transition-colors focus:outline-none focus:ring-2 focus:ring-gold/50 focus:ring-offset-2 focus:ring-offset-stone"
                            >
                                Kirim Pesan
                            </button>
                            <p class="mt-3 text-center text-xs text-mist/60">
                                Dengan mengirim, Anda menyetujui kami menghubungi Anda kembali.
                            </p>
                        </div>

                    </div>
                </form>
                @endif

            </div>
        </div>

        {{-- ---------------------------------------------------- --}}
        {{-- RIGHT: CONTACT INFO SIDEBAR                           --}}
        {{-- ---------------------------------------------------- --}}
        <div class="reveal-stagger">

            <h2 class="display text-xl text-bone">Informasi Studio</h2>
            <div class="mt-3 mb-8 w-12 gold-rule"></div>

            <ul class="space-y-7">

                {{-- WhatsApp --}}
                @php $wa = $settings->get('contact_wa') @endphp
                @if($wa)
                <li class="flex items-start gap-4">
                    <span class="mt-0.5 flex-shrink-0 text-gold">
                        {{-- WhatsApp / chat icon --}}
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                             fill="currentColor" aria-hidden="true">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15
                                     -.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075
                                     -.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059
                                     -.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52
                                     .149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52
                                     -.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51
                                     a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372
                                     -.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074
                                     .149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625
                                     .712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413
                                     .248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                            <path d="M12 0C5.373 0 0 5.373 0 12c0 2.127.558 4.122 1.532 5.849L.073 23.49a.75.75 0 0 0 .918.918l5.642-1.46A11.945 11.945 0 0 0 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.75a9.71 9.71 0 0 1-4.953-1.355l-.355-.211-3.685.953.977-3.567-.232-.368A9.712 9.712 0 0 1 2.25 12C2.25 6.615 6.615 2.25 12 2.25S21.75 6.615 21.75 12 17.385 21.75 12 21.75z"/>
                        </svg>
                    </span>
                    <div>
                        <p class="text-xs text-mist uppercase tracking-wider mb-1">WhatsApp</p>
                        <a href="https://wa.me/{{ preg_replace('/\D/', '', $wa) }}"
                           target="_blank" rel="noopener"
                           class="text-bone hover:text-gold transition-colors">
                            {{ $wa }}
                        </a>
                    </div>
                </li>
                @endif

                {{-- Phone --}}
                @php $phone = $settings->get('contact_phone') @endphp
                @if($phone)
                <li class="flex items-start gap-4">
                    <span class="mt-0.5 flex-shrink-0 text-gold">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="1.75"
                             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.6 1.3h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 9a16 16 0 0 0 6.08 6.08l1.87-1.87a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>
                        </svg>
                    </span>
                    <div>
                        <p class="text-xs text-mist uppercase tracking-wider mb-1">Telepon</p>
                        <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}"
                           class="text-bone hover:text-gold transition-colors">
                            {{ $phone }}
                        </a>
                    </div>
                </li>
                @endif

                {{-- Email --}}
                @php $email = $settings->get('contact_email') @endphp
                @if($email)
                <li class="flex items-start gap-4">
                    <span class="mt-0.5 flex-shrink-0 text-gold">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="1.75"
                             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="2" y="4" width="20" height="16" rx="2"/>
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                        </svg>
                    </span>
                    <div>
                        <p class="text-xs text-mist uppercase tracking-wider mb-1">Email</p>
                        <a href="mailto:{{ $email }}"
                           class="text-bone hover:text-gold transition-colors break-all">
                            {{ $email }}
                        </a>
                    </div>
                </li>
                @endif

                {{-- Address --}}
                @php $address = $settings->get('contact_address') @endphp
                @if($address)
                <li class="flex items-start gap-4">
                    <span class="mt-0.5 flex-shrink-0 text-gold">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="1.75"
                             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                    </span>
                    <div>
                        <p class="text-xs text-mist uppercase tracking-wider mb-1">Alamat</p>
                        <p class="text-bone leading-relaxed">{{ nl2br(e($address)) }}</p>
                    </div>
                </li>
                @endif

                {{-- Business Hours --}}
                @php $hours = $settings->get('business_hours') @endphp
                @if($hours)
                <li class="flex items-start gap-4">
                    <span class="mt-0.5 flex-shrink-0 text-gold">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="1.75"
                             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"/>
                            <polyline points="12 6 12 12 16 14"/>
                        </svg>
                    </span>
                    <div>
                        <p class="text-xs text-mist uppercase tracking-wider mb-1">Jam Kerja</p>
                        <p class="text-bone leading-relaxed">{{ nl2br(e($hours)) }}</p>
                    </div>
                </li>
                @endif

            </ul>

            {{-- Studio availability card --}}
            <div class="bg-charcoal rounded-xl p-5 mt-10 ring-1 ring-white/5">
                <div class="flex items-center gap-2.5 mb-3">
                    <span class="inline-block h-2 w-2 rounded-full bg-gold animate-pulse flex-shrink-0"></span>
                    <span class="text-sm font-medium text-bone">Studio sedang menerima booking</span>
                </div>
                <p class="text-xs text-mist leading-relaxed">
                    Respons dalam 1&times;24 jam di hari kerja.<br>
                    Untuk keperluan mendesak, hubungi kami langsung via WhatsApp.
                </p>
            </div>

        </div>
    </div>
</section>

{{-- ============================================================ --}}
{{-- MAP / LOCATION SECTION                                        --}}
{{-- ============================================================ --}}
<section class="py-16 bg-graphite film-grain">
    <div class="max-w-6xl mx-auto px-5 sm:px-8">
        <div class="text-center mb-2 reveal">
            <p class="text-gold text-xs font-medium uppercase tracking-widest mb-3">Temukan Kami</p>
            <h2 class="display text-2xl sm:text-3xl text-bone">Lokasi Kami</h2>
        </div>

        <div class="mt-8 aspect-video max-w-3xl mx-auto rounded-2xl overflow-hidden bg-stone ring-1 ring-white/5 flex flex-col items-center justify-center gap-3 text-mist reveal">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-charcoal" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="1.5"
                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0z"/>
                <circle cx="12" cy="10" r="3"/>
            </svg>
            <span class="text-sm">Peta Lokasi (segera hadir)</span>
        </div>
    </div>
</section>

@endsection
