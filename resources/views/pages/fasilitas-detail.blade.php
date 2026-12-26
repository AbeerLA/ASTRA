@extends('layouts.app')

@section('content')

@php
    // Prepare facility media.
    $mediaItems = $facility->media->map(function ($media) {
        return [
            'type' => $media->type,
            'url' => $media->file_path
                ? asset('storage/' . $media->file_path)
                : $media->video_url,
        ];
    })->filter(fn ($media) => filled($media['url']));

    // Legacy image fallback.
    if ($mediaItems->isEmpty() && $facility->image_path) {
        $mediaItems->push([
            'type' => 'image',
            'url' => \Illuminate\Support\Str::startsWith(
                $facility->image_path,
                ['http://', 'https://']
            )
                ? $facility->image_path
                : asset('storage/' . $facility->image_path),
        ]);
    }

    $cover = $mediaItems->first();
@endphp

<section class="w-full bg-surface-container-low min-h-screen">

    <div class="max-w-[1440px] mx-auto px-margin-mobile lg:px-margin py-10">

        <!-- BREADCRUMB -->
        <div class="flex items-center gap-3 text-sm text-on-surface-variant mb-8">

            <a href="{{ route('home') }}" class="hover:text-secondary">
                Beranda
            </a>

            <span>›</span>

            <a href="{{ route('facilities') }}" class="hover:text-secondary">
                Sarana Kampung
            </a>

            <span>›</span>

            <span class="text-secondary font-semibold">
                {{ $facility->name }}
            </span>

        </div>


        <!-- PAGE HEADER -->
        <div class="mb-10">

            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-secondary-container/30 text-secondary text-sm font-semibold mb-4">

                <span class="w-2 h-2 rounded-full bg-secondary"></span>

                Infrastruktur Desa Kepongpongan

            </span>

            <h1 class="font-headline-lg text-headline-lg text-primary font-bold">
                {{ $facility->name }}
            </h1>

            <p class="text-on-surface-variant mt-3 max-w-3xl">
                Informasi lengkap fasilitas dan sarana Desa Kepongpongan.
            </p>

        </div>


        <!-- FACILITY CONTENT -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">


            <!-- MAIN FEATURED FACILITY -->
            <div class="lg:col-span-8">

                <div class="relative min-h-[480px] rounded-2xl overflow-hidden shadow-lg bg-primary">

                    <!-- COVER IMAGE / VIDEO -->
                    @if($cover)

                        @if($cover['type'] === 'video')

                            <video
                                src="{{ $cover['url'] }}"
                                class="absolute inset-0 w-full h-full object-cover"
                                controls
                                playsinline
                                preload="metadata">
                            </video>

                        @else

                            <img
                                src="{{ $cover['url'] }}"
                                alt="{{ $facility->name }}"
                                class="absolute inset-0 w-full h-full object-cover">

                        @endif

                    @else

                        <div class="absolute inset-0 flex items-center justify-center">
                            <span class="material-symbols-outlined text-white/40 text-8xl">
                                corporate_fare
                            </span>
                        </div>

                    @endif


                    <!-- DARK GRADIENT -->
                    <div class="absolute inset-0 bg-gradient-to-t from-[#14147C] via-[#14147C]/40 to-transparent pointer-events-none"></div>


                    <!-- FACILITY INFORMATION -->
                    <div class="relative z-10 min-h-[480px] flex flex-col justify-end p-6 sm:p-8 text-white pointer-events-none">

                        <span class="inline-flex w-fit px-3 py-1.5 rounded-full bg-secondary text-white text-xs font-bold uppercase tracking-wide mb-4">
                            {{ $facility->category ?? 'Fasilitas Desa' }}
                        </span>

                        <h2 class="text-3xl sm:text-4xl font-bold mb-4">
                            {{ $facility->name }}
                        </h2>

                        @if($facility->short_description)

                            <p class="text-white/90 text-base leading-relaxed max-w-2xl">
                                {{ $facility->short_description }}
                            </p>

                        @endif

                    </div>

                </div>


                <!-- FULL DESCRIPTION -->
                <div class="bg-surface-container-lowest rounded-2xl p-6 sm:p-8 mt-6 shadow-sm">

                    <h3 class="text-xl font-bold text-primary mb-4">
                        Tentang Fasilitas
                    </h3>

                    <div class="text-on-surface-variant leading-relaxed whitespace-pre-line">
                        {{ $facility->description ?: $facility->short_description ?: 'Informasi fasilitas belum tersedia.' }}
                    </div>

                </div>


                <!-- ADDITIONAL INFORMATION -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-5">

                    @if($facility->address)

                        <div class="bg-surface-container-lowest rounded-xl p-5">

                            <span class="material-symbols-outlined text-secondary text-2xl">
                                location_on
                            </span>

                            <h4 class="font-bold text-primary mt-2">
                                Alamat
                            </h4>

                            <p class="text-on-surface-variant text-sm mt-1">
                                {{ $facility->address }}
                            </p>

                        </div>

                    @endif


                    @if($facility->operating_hours)

                        <div class="bg-surface-container-lowest rounded-xl p-5">

                            <span class="material-symbols-outlined text-secondary text-2xl">
                                schedule
                            </span>

                            <h4 class="font-bold text-primary mt-2">
                                Jam Operasional
                            </h4>

                            <p class="text-on-surface-variant text-sm mt-1">
                                {{ $facility->operating_hours }}
                            </p>

                        </div>

                    @endif


                    @if($facility->contact)

                        <div class="bg-surface-container-lowest rounded-xl p-5">

                            <span class="material-symbols-outlined text-secondary text-2xl">
                                call
                            </span>

                            <h4 class="font-bold text-primary mt-2">
                                Kontak
                            </h4>

                            <p class="text-on-surface-variant text-sm mt-1">
                                {{ $facility->contact }}
                            </p>

                        </div>

                    @endif

                </div>


                <!-- MEDIA GALLERY -->
                @if($mediaItems->count() > 1)

                    <div class="mt-8">

                        <h3 class="text-xl font-bold text-primary mb-4">
                            Galeri Foto & Video
                        </h3>

                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">

                            @foreach($mediaItems->skip(1) as $media)

                                <div class="rounded-xl overflow-hidden bg-surface-container-lowest aspect-video">

                                    @if($media['type'] === 'video')

                                        <video
                                            src="{{ $media['url'] }}"
                                            controls
                                            preload="metadata"
                                            class="w-full h-full object-cover">
                                        </video>

                                    @else

                                        <img
                                            src="{{ $media['url'] }}"
                                            alt="{{ $facility->name }}"
                                            loading="lazy"
                                            class="w-full h-full object-cover">

                                    @endif

                                </div>

                            @endforeach

                        </div>

                    </div>

                @endif

            </div>


            <!-- OTHER FACILITIES -->
            <div class="lg:col-span-4">

                <h3 class="text-xl font-bold text-primary mb-5">
                    Fasilitas Lainnya
                </h3>

                <div class="flex flex-col gap-4">

                    @forelse($otherFacilities as $other)

                        @php
                            $otherMedia = $other->media->first();

                            $otherImage = $otherMedia
                                ? ($otherMedia->file_path
                                    ? asset('storage/' . $otherMedia->file_path)
                                    : $otherMedia->video_url)
                                : ($other->image_path
                                    ? asset('storage/' . $other->image_path)
                                    : 'https://placehold.co/300x200?text=Facility');
                        @endphp

                        <a href="{{ route('facilities.show', $other->id) }}"
                           class="flex bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all group min-h-[145px]">

                            <div class="w-1/3 shrink-0 overflow-hidden">

                                <img
                                    src="{{ $otherImage }}"
                                    alt="{{ $other->name }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">

                            </div>

                            <div class="flex-1 p-4 flex flex-col justify-center">

                                <span class="text-secondary text-[10px] uppercase font-bold tracking-wide mb-2">
                                    {{ $other->category ?? 'Fasilitas Desa' }}
                                </span>

                                <h4 class="text-primary font-bold leading-snug">
                                    {{ $other->name }}
                                </h4>

                                <span class="text-xs text-on-surface-variant mt-2">
                                    Lihat detail →
                                </span>

                            </div>

                        </a>

                    @empty

                        <p class="text-on-surface-variant text-sm">
                            Belum ada fasilitas lainnya.
                        </p>

                    @endforelse

                </div>

            </div>

        </div>


        <!-- BACK BUTTON -->
        <div class="mt-10">

            <a href="{{ route('facilities') }}"
               class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-primary text-white font-semibold hover:bg-primary-container transition">

                <span class="material-symbols-outlined">
                    arrow_back
                </span>

                Kembali ke Semua Fasilitas

            </a>

        </div>

    </div>

</section>

@endsection