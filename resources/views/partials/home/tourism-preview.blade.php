<!-- WISATA UNGGULAN PREVIEW -->
<section class="max-w-[1440px] mx-auto px-margin-mobile lg:px-margin py-12 w-full" id="wisata">

    <div class="flex flex-col md:flex-row md:items-end justify-between mb-8">
        <div>
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm mb-2">
                <span class="material-symbols-outlined text-[14px]">local_activity</span>
                <span>Ekowisata Edukasi Berkelanjutan</span>
            </div>

            <h2 class="font-headline-lg text-headline-lg text-primary">
                Destinasi Wisata Desa Kepongpongan
            </h2>
        </div>

        <div>
            <a class="inline-flex items-center gap-2 px-5 py-3 rounded-lg bg-primary text-white font-label-md text-label-md font-bold hover:bg-primary-container transition-all shadow-sm group"
                href="{{ route('wisata.index') }}">
                <span>Lihat Semua</span>
                <span class="material-symbols-outlined text-[18px] transition-transform group-hover:translate-x-1">
                    arrow_forward
                </span>
            </a>
        </div>
    </div>

    <!-- Destinations Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter mb-8">

        @forelse ($destinations as $destination)

            @php
                $gallery = $destination->media->map(function ($media) {
                    return [
                        'type' => $media->type,
                        'url' => $media->file_path
                            ? asset('storage/' . $media->file_path)
                            : $media->video_url,
                    ];
                })->filter(fn ($item) => !empty($item['url']))->values();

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

            <div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all flex flex-col group">

                <!-- Media Gallery -->
                <div class="tourism-gallery relative h-60 overflow-hidden bg-gray-100"
                    data-title="{{ $destination->name }}"
                    data-gallery='@json($gallery)'>

                    @foreach ($gallery as $index => $media)

                        <div class="tourism-slide absolute inset-0 {{ $index === 0 ? 'block' : 'hidden' }}"
                            data-index="{{ $index }}">

                            @if ($media['type'] === 'video')

                                <video
                                    src="{{ $media['url'] }}"
                                    class="w-full h-full object-cover"
                                    autoplay
                                    muted
                                    loop
                                    playsinline
                                    preload="metadata">
                                </video>

                            @else

                                <img
                                    src="{{ $media['url'] }}"
                                    alt="{{ $destination->name }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">

                            @endif

                        </div>

                    @endforeach

                    <!-- Previous Arrow -->
                    @if ($gallery->count() > 1)
                        <button type="button"
                            class="tourism-prev absolute left-3 top-1/2 -translate-y-1/2 z-10 w-8 h-8 rounded-full bg-black/5 hover:bg-black/70 text-white flex items-center justify-center transition"
                            aria-label="Previous media">
                            <span class="material-symbols-outlined text-xl">chevron_left</span>
                        </button>

                        <!-- Next Arrow -->
                        <button type="button"
                            class="tourism-next absolute right-3 top-1/2 -translate-y-1/2 z-10 w-8 h-8 rounded-full bg-black/5 hover:bg-black/70 text-white flex items-center justify-center transition"
                            aria-label="Next media">
                            <span class="material-symbols-outlined text-xl">chevron_right</span>
                        </button>
                    @endif

                    <!-- Media Counter -->
                    @if ($gallery->count() > 1)
                        <div class="tourism-counter absolute top-3 right-3 z-10 bg-black/5 text-white text-xs font-semibold px-2.5 py-1 rounded-full">
                            1 / {{ $gallery->count() }}
                        </div>
                    @endif

                    <!-- Open Gallery -->
                    <button type="button"
                        class="tourism-open-gallery absolute inset-0 z-[5] cursor-zoom-in"
                        aria-label="Open {{ $destination->name }} gallery">
                    </button>

                    <!-- Price -->
                    <div class="absolute bottom-3 left-3 z-[6] pointer-events-none bg-surface-container-lowest/95 backdrop-blur-md px-3 py-1 rounded-lg">
                        <span class="font-label-md text-label-md text-secondary-container font-bold">
                            Mulai Rp {{ number_format($destination->price_per_person, 0, ',', '.') }} / pax
                        </span>
                    </div>

                </div>

                <!-- Content -->
                <div class="p-6 flex-1 flex flex-col justify-between">

                    <div>

                        @if ($destination->category)
                            <div class="flex items-center gap-2 mb-2">
                                <span class="px-2 py-0.5 rounded bg-primary-fixed text-primary font-label-sm text-label-sm font-semibold">
                                    {{ $destination->category }}
                                </span>
                            </div>
                        @endif

                        <h3 class="font-headline-sm text-headline-sm text-primary mb-2">
                            {{ $destination->name }}
                        </h3>

                        <p class="font-body-md text-body-md text-on-surface-variant mb-4">
                            {{ $destination->short_description }}
                        </p>

                    </div>

                    <!-- Footer -->
                    <div class="flex items-center justify-between pt-4 border-t border-surface-variant/40">

                        <span class="font-body-sm text-body-sm text-on-surface-variant">
                            {{ $destination->opening_hours ?: 'Jam operasional belum tersedia' }}
                        </span>

                        @if ($destination->booking_contact)
                            <a href="{{ $destination->booking_contact }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="font-label-md text-label-md font-bold px-4 py-2 rounded-lg bg-white text-[#F16421] border border-[#F16421] hover:bg-[#F16421] hover:text-white transition-all duration-300">
                                Reservasi
                            </a>
                        @endif

                    </div>

                </div>

            </div>

        @empty

            <div class="col-span-full text-center py-12">
                <p class="text-on-surface-variant">
                    Belum ada destinasi wisata tersedia.
                </p>
            </div>

        @endforelse

    </div>

</section>

<!-- Gallery Overlay -->
<div id="tourism-gallery-modal"
    class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/90 p-4">

    <button type="button"
        id="tourism-modal-close"
        class="absolute top-5 right-5 z-20 w-10 h-10 rounded-full bg-white/15 hover:bg-white/30 text-white flex items-center justify-center">
        <span class="material-symbols-outlined">close</span>
    </button>

    <button type="button"
        id="tourism-modal-prev"
        class="absolute left-3 md:left-8 z-20 w-10 h-10 rounded-full bg-white/15 hover:bg-white/30 text-white flex items-center justify-center">
        <span class="material-symbols-outlined">chevron_left</span>
    </button>

    <div class="w-full max-w-5xl flex flex-col items-center">
        <div id="tourism-modal-media"
            class="w-full h-[65vh] flex items-center justify-center">
        </div>

        <div id="tourism-modal-title"
            class="text-white text-lg font-bold mt-5 text-center">
        </div>

        <div id="tourism-modal-counter"
            class="text-white/70 text-sm mt-2">
        </div>
    </div>

    <button type="button"
        id="tourism-modal-next"
        class="absolute right-3 md:right-8 z-20 w-10 h-10 rounded-full bg-white/15 hover:bg-white/30 text-white flex items-center justify-center">
        <span class="material-symbols-outlined">chevron_right</span>
    </button>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Homepage gallery navigation
    document.querySelectorAll('.tourism-gallery').forEach(gallery => {

        const slides = gallery.querySelectorAll('.tourism-slide');
        const prev = gallery.querySelector('.tourism-prev');
        const next = gallery.querySelector('.tourism-next');
        const counter = gallery.querySelector('.tourism-counter');

        let current = 0;

        function showSlide(index) {
            if (!slides.length) return;

            current = (index + slides.length) % slides.length;

            slides.forEach((slide, i) => {
                const video = slide.querySelector('video');

                slide.classList.toggle('hidden', i !== current);
                slide.classList.toggle('block', i === current);

                if (video) {
                    if (i === current) {
                        video.play().catch(() => {});
                    } else {
                        video.pause();
                        video.currentTime = 0;
                    }
                }
            });

            if (counter) {
                counter.textContent = `${current + 1} / ${slides.length}`;
            }
        }

        if (prev) {
            prev.addEventListener('click', event => {
                event.stopPropagation();
                showSlide(current - 1);
            });
        }

        if (next) {
            next.addEventListener('click', event => {
                event.stopPropagation();
                showSlide(current + 1);
            });
        }

        showSlide(0);
    });

    // Gallery overlay
    const modal = document.getElementById('tourism-gallery-modal');
    const modalMedia = document.getElementById('tourism-modal-media');
    const modalTitle = document.getElementById('tourism-modal-title');
    const modalCounter = document.getElementById('tourism-modal-counter');

    const closeButton = document.getElementById('tourism-modal-close');
    const prevButton = document.getElementById('tourism-modal-prev');
    const nextButton = document.getElementById('tourism-modal-next');

    let activeGallery = [];
    let activeIndex = 0;

    function showModalMedia() {
        if (!activeGallery.length) return;

        modalMedia.innerHTML = '';

        const item = activeGallery[activeIndex];

        if (item.type === 'video') {
            const video = document.createElement('video');
            video.src = item.url;
            video.autoplay = true;
            video.muted = true;
            video.loop = true;
            video.playsInline = true;
            video.className = 'max-w-full max-h-full object-contain';

            modalMedia.appendChild(video);
            video.play().catch(() => {});
        } else {
            const image = document.createElement('img');
            image.src = item.url;
            image.alt = modalTitle.textContent;
            image.className = 'max-w-full max-h-full object-contain';

            modalMedia.appendChild(image);
        }

        modalCounter.textContent = `${activeIndex + 1} / ${activeGallery.length}`;

        prevButton.classList.toggle('hidden', activeGallery.length <= 1);
        nextButton.classList.toggle('hidden', activeGallery.length <= 1);
    }

    document.querySelectorAll('.tourism-open-gallery').forEach(button => {
        button.addEventListener('click', function () {
            const galleryElement = this.closest('.tourism-gallery');

            activeGallery = JSON.parse(galleryElement.dataset.gallery || '[]');
            activeIndex = 0;

            modalTitle.textContent = galleryElement.dataset.title || '';

            if (!activeGallery.length) return;

            showModalMedia();

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        });
    });

    function closeModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        modalMedia.innerHTML = '';
        document.body.style.overflow = '';
    }

    closeButton.addEventListener('click', closeModal);

    modal.addEventListener('click', function (event) {
        if (event.target === modal) closeModal();
    });

    prevButton.addEventListener('click', function () {
        activeIndex = (activeIndex - 1 + activeGallery.length) % activeGallery.length;
        showModalMedia();
    });

    nextButton.addEventListener('click', function () {
        activeIndex = (activeIndex + 1) % activeGallery.length;
        showModalMedia();
    });

    document.addEventListener('keydown', function (event) {
        if (modal.classList.contains('hidden')) return;

        if (event.key === 'Escape') closeModal();

        if (event.key === 'ArrowLeft') {
            activeIndex = (activeIndex - 1 + activeGallery.length) % activeGallery.length;
            showModalMedia();
        }

        if (event.key === 'ArrowRight') {
            activeIndex = (activeIndex + 1) % activeGallery.length;
            showModalMedia();
        }
    });

});
</script>