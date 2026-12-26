<!-- ==========================================
     3. FEATURED SARANA KAMPUNG
     Responsive & Auto-Centered Card Grid
=========================================== -->

<section class="w-full bg-surface-container-low py-16 my-8" id="sarana">

    <div class="max-w-[1440px] mx-auto px-margin-mobile lg:px-margin">

        <!-- SECTION HEADER -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-5 mb-10">

            <div>
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary-fixed text-primary font-label-sm text-label-sm mb-2">
                    <span class="material-symbols-outlined text-[14px]">
                        corporate_fare
                    </span>
                    <span>Infrastruktur Layanan Publik</span>
                </div>

                <h2 class="font-headline-lg text-headline-lg text-primary">
                    Sarana Fasilitas Unggulan Warga
                </h2>
            </div>

            <!-- VIEW ALL BUTTON -->
            <a href="{{ route('facilities') }}"
                class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-lg bg-primary text-white font-label-md text-label-md font-bold hover:bg-primary-container transition-all shadow-sm group shrink-0">

                <span>Lihat Semua</span>

                <span class="material-symbols-outlined text-[18px] transition-transform group-hover:translate-x-1">
                    arrow_forward
                </span>

            </a>

        </div>


        <!-- ======================================
             RESPONSIVE CARD GRID

             1 card  = Centered
             2 cards = Centered side by side
             3 cards = Centered side by side
             4+ cards = Automatically wraps

             Desktop card width: 320px
             Mobile card width: Available width
        ======================================= -->

        <div class="grid grid-cols-[repeat(auto-fit,minmax(min(100%,320px),320px))] justify-center gap-gutter">


            @forelse($facilities as $facility)

            @php
                $mediaItems = $facility->media->map(function ($media) {
                    return [
                        'type' => $media->type,
                        'url' => $media->file_path
                            ? asset('storage/' . $media->file_path)
                            : $media->video_url,
                    ];
                });

                // Backward compatibility if no gallery media exists.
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

                if ($mediaItems->isEmpty()) {
                    $mediaItems->push([
                        'type' => 'image',
                        'url' => 'https://placehold.co/600x400?text=Facility',
                    ]);
                }
            @endphp


                <!-- FACILITY CARD -->
                <div class="relative w-full min-w-0 bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 flex flex-col group">

    <!-- Clickable Card Link -->
    <a href="{{ route('facilities.show', $facility) }}"
       class="absolute inset-0 z-[5]"
       aria-label="Lihat {{ $facility->name }}">
    </a>

<!-- CARD MEDIA CAROUSEL -->
<div class="h-44 w-full relative overflow-hidden shrink-0 facility-media-carousel"
     data-current="0">

    <div class="facility-media-track w-full h-full relative">

        @foreach($mediaItems as $index => $media)

            <div class="facility-media-slide absolute inset-0 {{ $index === 0 ? '' : 'hidden' }}"
                 data-index="{{ $index }}">

                @if($media['type'] === 'image')

                    <img
                        src="{{ $media['url'] }}"
                        alt="{{ $facility->name }}"
                        loading="lazy"
                        class="w-full h-full object-cover"
                    >

                @else

                    <video
                        src="{{ $media['url'] }}"
                        class="w-full h-full object-cover"
                        muted
                        playsinline
                        preload="metadata">
                    </video>

                @endif

            </div>

        @endforeach

    </div>

    <!-- CATEGORY BADGE -->
    <div class="absolute top-3 left-3 z-10">

        <span class="px-2.5 py-1 rounded-full bg-surface-container-lowest/90 backdrop-blur-sm text-primary font-label-sm font-semibold">
            {{ $facility->category ?? 'Facility' }}
        </span>

    </div>

    @if($mediaItems->count() > 1)

        <!-- PREVIOUS BUTTON -->
        <button
            type="button"
            onclick="changeFacilityMedia(this, -1)"
            class="absolute left-2 top-1/2 -translate-y-1/2 z-20 w-9 h-9 rounded-full bg-black/66 hover:bg-black/75 text-white flex items-center justify-center transition"
            aria-label="Previous media">

            <span class="material-symbols-outlined">chevron_left</span>

        </button>

        <!-- NEXT BUTTON -->
        <button
            type="button"
            onclick="changeFacilityMedia(this, 1)"
            class="absolute right-2 top-1/2 -translate-y-1/2 z-20 w-9 h-9 rounded-full bg-black/66 hover:bg-black/75 text-white flex items-center justify-center transition"
            aria-label="Next media">

            <span class="material-symbols-outlined">chevron_right</span>

        </button>

        <!-- MEDIA COUNTER -->
        <span class="absolute bottom-3 right-3 z-10 px-2.5 py-1 rounded-full bg-black/66 text-white text-xs">
            <span class="facility-media-current">1</span>
            /
            {{ $mediaItems->count() }}
        </span>

    @endif

</div>
<!-- END CARD MEDIA CAROUSEL -->



                    <!-- CARD CONTENT -->
                    <div class="p-5 flex-1 flex flex-col justify-between">

                        <div>

                            <!-- ADDRESS -->
                            @if($facility->address)

                                <div class="flex items-start gap-1 text-on-surface-variant font-body-sm mb-2">

                                    <span class="material-symbols-outlined text-[16px] shrink-0">
                                        location_on
                                    </span>

                                    <span class="break-words">
                                        {{ $facility->address }}
                                    </span>

                                </div>

                            @endif


                            <!-- FACILITY NAME -->
                            <h3 class="font-headline-sm text-primary mb-2 break-words">
                                {{ $facility->name }}
                            </h3>


                            <!-- DESCRIPTION -->
                            <p class="font-body-md text-on-surface-variant mb-4 break-words">
                                {{ $facility->short_description }}
                            </p>

                        </div>


                        <!-- OPERATING HOURS -->
                        @if($facility->operating_hours)

                            <div class="text-sm text-on-surface-variant pt-3 border-t border-outline-variant/30">

                                Jam Operasional:
                                {{ $facility->operating_hours }}

                            </div>

                        @endif

                    </div>

                </div>
                <!-- END FACILITY CARD -->


            @empty

                <!-- EMPTY STATE -->
                <div class="col-span-full text-center py-12 text-on-surface-variant">

                    <span class="material-symbols-outlined text-4xl mb-3 block">
                        corporate_fare
                    </span>

                    <p>
                        Belum ada fasilitas yang tersedia.
                    </p>

                </div>

            @endforelse

        </div>

    </div>

</section>

<!-- END FEATURED SARANA KAMPUNG -->

<script>
function playActiveFacilityVideo(carousel) {
    const slides = carousel.querySelectorAll('.facility-media-slide');
    const current = Number(carousel.dataset.current || 0);
    const video = slides[current]?.querySelector('video');

    if (video) {
        video.muted = true;
        video.play().catch(error => {
            console.log('Facility video autoplay prevented:', error);
        });
    }
}

function changeFacilityMedia(button, direction) {
    const carousel = button.closest('.facility-media-carousel');
    if (!carousel) return;

    const slides = carousel.querySelectorAll('.facility-media-slide');
    if (slides.length <= 1) return;

    let current = Number(carousel.dataset.current || 0);

    const currentVideo = slides[current].querySelector('video');

    if (currentVideo) {
        currentVideo.pause();
        currentVideo.currentTime = 0;
    }

    slides[current].classList.add('hidden');

    current = (current + direction + slides.length) % slides.length;

    slides[current].classList.remove('hidden');
    carousel.dataset.current = current;

    const counter = carousel.querySelector('.facility-media-current');
    if (counter) counter.textContent = current + 1;

    playActiveFacilityVideo(carousel);
}

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.facility-media-carousel').forEach(carousel => {
        playActiveFacilityVideo(carousel);
    });
});
</script>