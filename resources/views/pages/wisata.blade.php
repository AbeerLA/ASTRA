@extends('layouts.app')

@section('content')

    <main class="w-full pt-20 bg-surface min-h-[calc(100vh-20rem)]"> \<div class="flex flex-col w-full">

            <!-- Destination Intro -->
            <section class="relative w-full bg-surface-container-low overflow-hidden pb-16 pt-8">
                <div
                    class="absolute -top-32 -right-32 w-96 h-96 rounded-full bg-secondary-container/10 blur-3xl pointer-events-none">
                </div>
                <div
                    class="absolute bottom-0 -left-20 w-80 h-80 rounded-full bg-primary-container/10 blur-3xl pointer-events-none">
                </div>

                <div class="max-w-[1440px] mx-auto px-margin-mobile lg:px-margin relative z-10">
                    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 pb-10">
                        <div class="max-w-3xl">
                            <div
                                class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-primary-fixed text-primary font-label-md text-label-md mb-4 shadow-sm">
                                <span class="material-symbols-outlined text-[16px] text-secondary">eco</span>
                                <span>Ekowisata Binaan PT Astra International Tbk</span>
                            </div>

                            <h1 class="font-display text-display text-primary tracking-tight">
                                Wisata Kampung Desa Kepongpongan
                            </h1>

                            <p class="font-body-lg text-body-lg text-on-surface-variant mt-3 max-w-2xl">
                                Rasakan keasrian pedesaan Cirebon, petualangan alam Cipager, serta warisan batik dan
                                agrowisata berbasis komunitas binaan Astra.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Featured Destinations -->
            <section class="w-full py-16 bg-surface">
                <div class="max-w-[1440px] mx-auto px-margin-mobile lg:px-margin">

                    <div class="flex flex-col md:flex-row md:items-end justify-between mb-10">
                        <div>
                            <span
                                class="font-label-sm text-label-sm text-secondary uppercase tracking-widest block font-bold">
                                Destinasi Unggulan Komunitas
                            </span>

                            <h2 class="font-headline-lg text-headline-lg text-primary mt-1">
                                Jelajahi Paket Wisata Populer
                            </h2>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">

                        @forelse ($destinations as $destination)

                            @php
                                $gallery = $destination->media->map(function ($media) {
                                    return [
                                        'type' => $media->type,
                                        'url' => $media->file_path
                                            ? asset('storage/' . $media->file_path)
                                            : $media->video_url,
                                    ];
                                })->filter(fn($item) => !empty($item['url']))->values();

                                if ($gallery->isEmpty() && $destination->cover_image) {
                                    $gallery->push([
                                        'type' => 'image',
                                        'url' => asset('storage/' . $destination->cover_image),
                                    ]);
                                }

                                if ($gallery->isEmpty()) {
                                    $gallery->push([
                                        'type' => 'image',
                                        'url' => 'https://placehold.co/800x450?text=Destination',
                                    ]);
                                }
                            @endphp

                            <article
                                class="destination-card flex flex-col bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group">

                                <!-- Gallery -->
                                <div class="wisata-gallery relative h-64 overflow-hidden bg-gray-100"
                                    data-title="{{ $destination->name }}"
                                    data-description="{{ $destination->description ?: $destination->short_description }}"
                                    data-address="{{ $destination->address }}" data-hours="{{ $destination->opening_hours }}"
                                    data-price="{{ number_format((float) $destination->price_per_person, 0, ',', '.') }}"
                                    data-entrance="{{ number_format((float) ($destination->entrance_fee ?? 0), 0, ',', '.') }}"
                                    data-booking="{{ $destination->booking_contact }}" data-maps="{{ $destination->maps_url }}"
                                    data-gallery='@json($gallery)'>

                                    @foreach ($gallery as $index => $media)

                                        <div class="wisata-slide absolute inset-0 {{ $index === 0 ? 'block' : 'hidden' }}"
                                            data-index="{{ $index }}">

                                            @if ($media['type'] === 'video')
                                                <video src="{{ $media['url'] }}" class="w-full h-full object-cover" autoplay muted loop
                                                    playsinline preload="metadata">
                                                </video>
                                            @else
                                                <img src="{{ $media['url'] }}" alt="{{ $destination->name }}"
                                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                            @endif

                                        </div>

                                    @endforeach

                                    <!-- Gallery Arrows -->
                                    @if ($gallery->count() > 1)
                                        <button type="button"
                                            class="wisata-prev absolute left-3 top-1/2 -translate-y-1/2 z-10 w-9 h-9 rounded-full bg-black/5 hover:bg-black/75 text-white flex items-center justify-center transition"
                                            aria-label="Previous media">
                                            <span class="material-symbols-outlined">chevron_left</span>
                                        </button>

                                        <button type="button"
                                            class="wisata-next absolute right-3 top-1/2 -translate-y-1/2 z-10 w-9 h-9 rounded-full bg-black/5 hover:bg-black/75 text-white flex items-center justify-center transition"
                                            aria-label="Next media">
                                            <span class="material-symbols-outlined">chevron_right</span>
                                        </button>

                                        <div
                                            class="wisata-counter absolute top-3 right-3 z-10 bg-black/5 text-white text-xs font-semibold px-2.5 py-1 rounded-full">
                                            1 / {{ $gallery->count() }}
                                        </div>
                                    @endif

                                    <!-- Open Details -->
                                    <button type="button" class="wisata-open absolute inset-0 z-[5] cursor-pointer"
                                        aria-label="View {{ $destination->name }} details">
                                    </button>

                                    <!-- Category -->
                                    @if ($destination->category)
                                        <div class="absolute top-4 left-4 z-[6] pointer-events-none">
                                            <span
                                                class="px-3 py-1 rounded-full font-label-sm text-label-sm bg-surface-container-lowest/90 backdrop-blur text-primary font-bold shadow-sm">
                                                {{ $destination->category }}
                                            </span>
                                        </div>
                                    @endif

                                    <!-- Price -->
                                    <div
                                        class="absolute bottom-4 right-4 z-[6] pointer-events-none bg-primary/90 backdrop-blur px-3 py-2 rounded-lg text-on-primary">
                                        <span class="font-label-sm text-label-sm">
                                            Mulai Rp {{ number_format((float) $destination->price_per_person, 0, ',', '.') }} /
                                            pax
                                        </span>
                                    </div>

                                </div>

                                <!-- Card Content -->
                                <div class="p-6 flex flex-col flex-1 justify-between">

                                    <div>
                                        <div
                                            class="flex items-center gap-2 text-on-surface-variant font-label-sm text-label-sm mb-3">
                                            <span class="material-symbols-outlined text-[16px] text-secondary">schedule</span>

                                            <span>
                                                {{ $destination->opening_hours ?: 'Jam operasional belum tersedia' }}
                                            </span>
                                        </div>

                                        <h3
                                            class="font-headline-sm text-headline-sm text-primary mb-2 group-hover:text-secondary-container transition-colors">
                                            {{ $destination->name }}
                                        </h3>

                                        <p class="font-body-md text-body-md text-on-surface-variant line-clamp-3 mb-4">
                                            {{ $destination->description ?: $destination->short_description ?: 'Deskripsi belum tersedia.' }}
                                        </p>

                                        @if ($destination->address)
                                            <div
                                                class="flex items-start gap-2 text-on-surface-variant font-body-sm text-body-sm mb-4">
                                                <span
                                                    class="material-symbols-outlined text-[18px] text-secondary">location_on</span>
                                                <span>{{ $destination->address }}</span>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Footer -->
                                    <div
                                        class="flex items-center justify-between gap-3 pt-4 border-t border-surface-variant/70">

                                        <div>
                                            <span class="font-label-sm text-label-sm text-on-surface-variant block">
                                                Harga Tiket Masuk
                                            </span>

                                            <span class="font-title-md text-title-md text-primary font-bold">
                                                Rp {{ number_format((float) ($destination->entrance_fee ?? 0), 0, ',', '.') }}
                                            </span>
                                        </div>

                                        @if ($destination->booking_contact)
                                            <a href="{{ $destination->booking_contact }}" target="_blank" rel="noopener noreferrer"
                                                class="px-4 py-2 rounded-lg bg-primary-fixed text-primary hover:bg-primary hover:text-on-primary transition-all duration-200 font-label-md text-label-md flex items-center gap-1.5">

                                                <span>Reservasi</span>
                                                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                            </a>
                                        @endif

                                    </div>

                                    @if ($destination->maps_url)
                                        <a href="{{ $destination->maps_url }}" target="_blank" rel="noopener noreferrer"
                                            class="mt-3 text-sm font-semibold text-secondary hover:underline">
                                            Lihat Lokasi di Google Maps →
                                        </a>
                                    @endif

                                </div>
                            </article>

                        @empty

                            <div class="col-span-full text-center py-16">
                                <span class="material-symbols-outlined text-5xl text-outline">
                                    travel_explore
                                </span>

                                <p class="text-on-surface-variant mt-3">
                                    Belum ada destinasi wisata tersedia.
                                </p>
                            </div>

                        @endforelse

                    </div>
                </div>
            </section>

            <!-- Group Package Banner -->
            <section class="w-full py-10 bg-surface">
                <div class="max-w-[1440px] mx-auto px-margin-mobile lg:px-margin">
                    <div
                        class="w-full rounded-2xl bg-[#1d2273] text-on-primary p-8 md:p-10 lg:p-12 shadow-xl flex flex-col md:flex-row items-start md:items-center justify-between gap-6">

                        <div class="flex-1 max-w-3xl">
                            <div
                                class="inline-block px-3.5 py-1 rounded-full bg-secondary-container text-on-primary font-bold text-xs uppercase tracking-wide mb-4">
                                PAKET TERPADU ROMBONGAN
                            </div>

                            <h2
                                class="text-2xl md:text-3xl lg:text-[34px] font-bold text-white leading-tight tracking-tight mb-3 font-display">
                                Dapatkan Paket Eksplorasi Komplit Desa Kepongpongan
                            </h2>

                            <p class="text-white/80 font-body-md text-sm md:text-base leading-relaxed max-w-2xl">
                                Nikmati kunjungan studi banding, tubing seru, makan siang nasi jamblang daun jati, dan
                                suvenir batik binaan Astra. Harga transparan mulai dari <span
                                    class="font-bold text-white">Rp 25.000 / orang</span> tanpa biaya tersembunyi.
                            </p>
                        </div>

                        <div class="shrink-0 self-start md:self-center">
                            <a class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-xl bg-secondary-container hover:bg-secondary text-white font-bold text-sm md:text-base transition-colors duration-200 shadow-md"
                                href="#">
                                <span class="material-symbols-outlined text-[20px]">calendar_today</span>
                                <span>Ayo kesini</span>
                            </a>
                        </div>

                    </div>
                </div>
            </section>

        </div>

    </main>

    <!-- Destination Detail Modal -->

    <div id="wisata-detail-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/85 p-4">

        <div class="absolute inset-0" id="wisata-modal-backdrop"></div>

        <div class="relative z-10 bg-white rounded-2xl w-full max-w-5xl max-h-[92vh] overflow-y-auto shadow-2xl">

            <button type="button" id="wisata-modal-close"
                class="absolute top-4 right-4 z-30 w-10 h-10 rounded-full bg-black/60 hover:bg-black/80 text-white flex items-center justify-center">
                <span class="material-symbols-outlined">close</span>
            </button>

            <!-- Modal Gallery -->
            <div class="relative bg-black h-[280px] md:h-[480px]">

                <div id="wisata-modal-media" class="w-full h-full flex items-center justify-center"></div>

                <button type="button" id="wisata-modal-prev"
                    class="absolute left-4 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-black/50 hover:bg-black/75 text-white flex items-center justify-center">
                    <span class="material-symbols-outlined">chevron_left</span>
                </button>

                <button type="button" id="wisata-modal-next"
                    class="absolute right-4 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-black/50 hover:bg-black/75 text-white flex items-center justify-center">
                    <span class="material-symbols-outlined">chevron_right</span>
                </button>

                <div id="wisata-modal-counter"
                    class="absolute bottom-4 right-4 z-20 bg-black/60 text-white text-xs px-3 py-1.5 rounded-full">
                </div>

            </div>

            <!-- Modal Information -->
            <div class="p-6 md:p-8">

                <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">

                    <div class="flex-1">
                        <span class="text-xs font-bold uppercase tracking-widest text-secondary">
                            Destinasi Wisata
                        </span>

                        <h2 id="wisata-modal-title" class="text-2xl md:text-3xl font-bold text-primary mt-2">
                        </h2>
                    </div>

                    <div class="bg-primary-fixed rounded-xl px-4 py-3">
                        <span class="block text-xs text-primary/70">Mulai dari</span>
                        <span id="wisata-modal-price" class="font-bold text-primary text-lg"></span>
                    </div>

                </div>

                <p id="wisata-modal-description" class="text-gray-600 leading-relaxed mt-5 whitespace-pre-line">
                </p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">

                    <div id="wisata-modal-hours-wrapper" class="flex items-start gap-3 text-gray-600">
                        <span class="material-symbols-outlined text-secondary">schedule</span>
                        <div>
                            <span class="block text-xs text-gray-400">Jam Operasional</span>
                            <span id="wisata-modal-hours"></span>
                        </div>
                    </div>

                    <div id="wisata-modal-address-wrapper" class="flex items-start gap-3 text-gray-600">
                        <span class="material-symbols-outlined text-secondary">location_on</span>
                        <div>
                            <span class="block text-xs text-gray-400">Alamat</span>
                            <span id="wisata-modal-address"></span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 text-gray-600">
                        <span class="material-symbols-outlined text-secondary">confirmation_number</span>
                        <div>
                            <span class="block text-xs text-gray-400">Harga Tiket Masuk</span>
                            <span id="wisata-modal-entrance"></span>
                        </div>
                    </div>

                </div>

                <div class="flex flex-wrap gap-3 mt-8 pt-6 border-t border-gray-100">

                    <a id="wisata-modal-booking" href="#" target="_blank" rel="noopener noreferrer"
                        class="hidden px-5 py-3 rounded-xl bg-[#F16421] hover:bg-[#D94F0E] text-white font-bold items-center gap-2 transition">
                        <span>Reservasi Sekarang</span>
                        <span class="material-symbols-outlined text-lg">arrow_forward</span>
                    </a>

                    <a id="wisata-modal-maps" href="#" target="_blank" rel="noopener noreferrer"
                        class="hidden px-5 py-3 rounded-xl bg-primary-fixed hover:bg-primary hover:text-white text-primary font-bold items-center gap-2 transition">
                        <span class="material-symbols-outlined text-lg">location_on</span>
                        <span>Lihat Lokasi</span>
                    </a>

                </div>

            </div>
        </div>

    </div>

    <!-- Reservation and Gallery Scripts -->

    <script> document.addEventListener('DOMContentLoaded', function () {      // ========================================     // CARD GALLERY NAVIGATION     // ========================================      document.querySelectorAll('.wisata-gallery').forEach(gallery => {          const slides = gallery.querySelectorAll('.wisata-slide');         const prev = gallery.querySelector('.wisata-prev');         const next = gallery.querySelector('.wisata-next');         const counter = gallery.querySelector('.wisata-counter');     \</script>

@endsection