<!-- 2. DEDICATED ABOUT SECTION -->
<section class="w-full bg-[#FAFCFB] py-16 lg:py-24 border-b border-surface-variant/50" id="tentang-desa">
    <div class="max-w-[1440px] mx-auto px-margin-mobile lg:px-margin">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">

 <!-- Left Column: About Media Carousel -->
<div class="lg:col-span-5 relative">

    @php
        $aboutMedia = $aboutSection?->media ?? collect();
    @endphp

    <div class="relative rounded-2xl overflow-hidden shadow-lg border border-surface-variant bg-surface-container-lowest group">

        <!-- Media Slides -->
        <div id="about-media-track"
             class="flex transition-transform duration-500 ease-in-out">

            @forelse($aboutMedia as $media)

                <div class="about-media-slide min-w-full relative">

                    @if($media->type === 'image' && $media->file_path)

                        <img
                            src="{{ asset('storage/' . $media->file_path) }}"
                            alt="About Desa Kepongpongan"
                            class="about-clickable-image w-full h-[420px] sm:h-[480px] object-cover cursor-pointer"
                            data-full-image="{{ asset('storage/' . $media->file_path) }}">

                    @elseif($media->type === 'video' && $media->file_path)

                        <video
                            autoplay
                            muted
                            loop
                            playsinline
                            class="w-full h-[420px] sm:h-[480px] object-cover bg-black">
                            <source src="{{ asset('storage/' . $media->file_path) }}">
                            Your browser does not support video playback.
                        </video>

                    @elseif($media->type === 'video' && $media->video_url)

                        <video
                            controls
                            class="w-full h-[420px] sm:h-[480px] object-cover bg-black"
                            src="{{ $media->video_url }}">
                            Your browser does not support video playback.
                        </video>

                    @endif

                </div>

            @empty

                <div class="min-w-full">
                    <img
                        src="{{ $aboutSection?->image_path
                            ? asset('storage/' . $aboutSection->image_path)
                            : 'https://lh3.googleusercontent.com/aida-public/AB6AXuAJWzkm1ux4cEhnVNvBMX2jTbEtCaY0IZiqZHUlO-QvNqS_NchrRPCUcJ7CuQc7hjrkVdQEobviPstR5JuesXMOF7ARcw2DQcFB5gtP3vo6ML2RIChn9hOjp-vSWv7gIWNQAcr9cUfrRQxm-Wyo1g2Qvcsiz_pzQ3wNbdAgg9IHO480vszcwOcG_K3D-SOxD_cQxzF2G0WbCS_oXf1J_PEh_SAC8vMc9GoXg9gkQQ4' }}"
                        alt="Desa Kepongpongan"
                        class="w-full h-[420px] sm:h-[480px] object-cover">
                </div>

            @endforelse

        </div>

        <!-- Gradient Overlay -->
        <div class="absolute inset-0 bg-gradient-to-t from-primary/40 via-transparent to-transparent pointer-events-none"></div>

        <!-- Top Badge -->
        <div class="absolute top-4 left-4 z-10">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#fc6c29] text-white font-label-sm text-label-sm font-bold shadow-md">
                <span class="material-symbols-outlined text-[15px]">verified</span>
                <span>{{ $aboutSection?->badge_text ?: 'Kemitraan Strategis Astra' }}</span>
            </span>
        </div>

        @if($aboutMedia->count() > 1)

            <!-- Previous Button -->
            <button
                type="button"
                id="about-media-prev"
                aria-label="Previous media"
                class="absolute left-3 top-1/2 -translate-y-1/2 z-10 w-10 h-10 text-white/60 hover:text-white flex items-center justify-center transition">
                <span class="material-symbols-outlined">chevron_left</span>
            </button>

            <!-- Next Button -->
            <button
                type="button"
                id="about-media-next"
                aria-label="Next media"
                class="absolute right-3 top-1/2 -translate-y-1/2 z-10 w-10 h-10 text-white/60 hover:text-white flex items-center justify-center transition">
                <span class="material-symbols-outlined">chevron_right</span>
            </button>

            <!-- Slide Counter -->
            <div class="absolute bottom-4 right-4 z-10 px-3 py-1 rounded-full bg-black/5 text-white text-xs font-semibold">
                <span id="about-media-current">1</span> /
                <span id="about-media-total">{{ $aboutMedia->count() }}</span>
            </div>

        @endif

    </div>

    <!-- Carousel Indicators -->
    @if($aboutMedia->count() > 1)
        <div id="about-media-dots" class="flex justify-center gap-2 mt-4">

            @foreach($aboutMedia as $index => $media)
                <button
                    type="button"
                    class="about-media-dot w-2.5 h-2.5 rounded-full transition-all {{ $index === 0 ? 'bg-[#F16421] scale-125' : 'bg-slate-300' }}"
                    data-slide="{{ $index }}"
                    aria-label="Go to media {{ $index + 1 }}">
                </button>
            @endforeach

        </div>
    @endif

</div>
            <!-- Right Column: About Content -->
            <div class="lg:col-span-7 flex flex-col">

                <!-- Tagline: Remains Hardcoded -->
                <div
                    class="inline-flex items-center gap-1.5 text-secondary-container font-label-md text-label-md font-bold uppercase tracking-wider mb-2.5">
                    <span class="w-2 h-2 rounded-full bg-secondary-container"></span>
                    <span>TENTANG KAMI • MENGENAL KEPONGPONGAN</span>
                </div>

                <!-- Section Heading -->
                <h2
                    class="font-headline-lg text-2xl sm:text-3xl lg:text-4xl text-primary font-bold mb-4 leading-snug">
                    {{ $aboutSection?->title ?: 'Sekilas Tentang Desa Sejahtera Astra Kepongpongan' }}
                </h2>

                <!-- Description -->
                <p class="font-body-lg text-body-lg text-on-surface-variant leading-relaxed mb-6">
                    {{ $aboutSection?->description ?: 'Terletak di lereng timur Gunung Ciremai, Kecamatan Talun, Kabupaten Cirebon, Desa Kepongpongan merupakan salah satu desa agropolitan mandiri yang memadukan kekayaan tradisi agraris, kerajinan batik tulis pewarna alami, serta kelestarian lingkungan aliran Sungai Cipager. Bersama Inisiatif Astra Desa Digital, Kepongpongan bertransformasi menjadi pusat percontohan tata kelola desa berbasis teknologi, pemberdayaan ekonomi sirkular BUMDes, dan layanan publik presisi bagi 7.420 jiwa warganya.' }}
                </p>

                <!-- Vision & Mission Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">

                    <!-- Vision -->
                    <div
                        class="p-4 rounded-xl bg-surface-container-lowest border-l-4 border-primary shadow-sm border border-surface-variant/60">

                        <div class="flex items-center gap-2 text-primary font-bold text-sm mb-1.5">
                            <span class="material-symbols-outlined text-[18px]">flag</span>
                            <span class="uppercase tracking-wider">
                                {{ $aboutSection?->vision_title ?: 'Visi Desa' }}
                            </span>
                        </div>

                        <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed">
                            {{ $aboutSection?->vision_content ?: '"Menjadi desa digital agropolitan mandiri terdepan di Jawa Barat yang berakar pada kearifan lokal."' }}
                        </p>
                    </div>

                    <!-- Mission -->
                    <div
                        class="p-4 rounded-xl bg-surface-container-lowest border-l-4 border-secondary-container shadow-sm border border-surface-variant/60">

                        <div class="flex items-center gap-2 text-secondary font-bold text-sm mb-1.5">
                            <span class="material-symbols-outlined text-[18px]">task_alt</span>
                            <span class="uppercase tracking-wider">
                                {{ $aboutSection?->mission_title ?: 'Misi Desa' }}
                            </span>
                        </div>

                        <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed">
                            {{ $aboutSection?->mission_content ?: '"Mengakselerasi digitalisasi layanan publik, memperkuat kemandirian ekonomi BUMDes, dan memelihara kelestarian lingkungan."' }}
                        </p>
                    </div>

                </div>

            </div>
        </div>
    </div>
</section>
<!-- ==========================================
     ABOUT MEDIA DETAIL MODAL
=========================================== -->

<div id="aboutMediaModal"
    class="fixed inset-0 z-[9999] hidden items-center justify-center p-4 sm:p-6"
    aria-hidden="true">

    <!-- BACKDROP -->
    <div id="aboutMediaModalBackdrop"
        class="absolute inset-0 bg-slate-950/60 backdrop-blur-sm">
    </div>

    <!-- MODAL CONTAINER -->
    <div id="aboutMediaModalContent"
        class="relative bg-white w-full max-w-3xl max-h-[90vh] rounded-2xl shadow-2xl overflow-hidden flex flex-col opacity-0 scale-95 transition-all duration-300">

        <!-- MODAL HEADER -->
        <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100 shrink-0">

            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">
                    photo_library
                </span>

                <span class="font-bold text-primary">
                    Tentang Desa Kepongpongan
                </span>
            </div>

            <!-- CLOSE BUTTON -->
            <button type="button"
                id="closeAboutMediaModal"
                class="w-9 h-9 flex items-center justify-center rounded-full hover:bg-slate-100 text-slate-500 hover:text-primary transition-colors"
                aria-label="Tutup gambar">

                <span class="material-symbols-outlined">close</span>
            </button>

        </div>

        <!-- MODAL BODY -->
        <div class="overflow-y-auto">

            <!-- FEATURED IMAGE -->
            <div class="w-full h-56 sm:h-80 bg-slate-100">

                <img id="aboutMediaModalImage"
                    src=""
                    alt="About Desa Kepongpongan"
                    class="w-full h-full object-cover">

            </div>

            <!-- CONTENT -->
            <div class="p-5 sm:p-8">

                <span class="inline-flex px-3 py-1 rounded-md bg-orange-100 text-orange-600 text-xs font-bold mb-4">
                    Tentang Kami
                </span>

                <h2 class="text-2xl sm:text-3xl font-bold text-primary leading-tight mb-4">
                    {{ $aboutSection?->title ?: 'Sekilas Tentang Desa Kepongpongan' }}
                </h2>

                <div class="border-t border-slate-100 pt-5">

                    <p class="text-slate-600 text-sm sm:text-base leading-8 whitespace-pre-line break-words">
                        {{ $aboutSection?->description ?: 'Mengenal lebih dekat Desa Kepongpongan.' }}
                    </p>

                </div>

            </div>

        </div>

    </div>

</div>
<!-- ==========================================
     ABOUT MEDIA CAROUSEL & MODAL JAVASCRIPT
=========================================== -->

@push('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {

    // ==========================================
    // CAROUSEL ELEMENTS
    // ==========================================

    const track = document.getElementById('about-media-track');
    const slides = document.querySelectorAll('.about-media-slide');

    const prevButton = document.getElementById('about-media-prev');
    const nextButton = document.getElementById('about-media-next');

    const currentCounter = document.getElementById('about-media-current');
    const dots = document.querySelectorAll('.about-media-dot');

    if (!track || slides.length === 0) return;

    let currentIndex = 0;


    // ==========================================
    // UPDATE CAROUSEL
    // ==========================================

    function updateCarousel() {

        track.style.transform = `translateX(-${currentIndex * 100}%)`;

        if (currentCounter) {
            currentCounter.textContent = currentIndex + 1;
        }

        // Update indicators
        dots.forEach((dot, index) => {

            if (index === currentIndex) {
                dot.classList.remove('bg-slate-300');
                dot.classList.add('bg-[#F16421]', 'scale-125');
            } else {
                dot.classList.remove('bg-[#F16421]', 'scale-125');
                dot.classList.add('bg-slate-300');
            }

        });

        // Pause videos in inactive slides
        slides.forEach((slide, index) => {

            if (index !== currentIndex) {

                const video = slide.querySelector('video');

                if (video) {
                    video.pause();
                }

            }

        });

    }


    // ==========================================
    // NEXT / PREVIOUS
    // ==========================================

    function goToSlide(index) {

        if (index < 0) {
            currentIndex = slides.length - 1;
        } else if (index >= slides.length) {
            currentIndex = 0;
        } else {
            currentIndex = index;
        }

        updateCarousel();

    }

    if (prevButton) {
        prevButton.addEventListener('click', function () {
            goToSlide(currentIndex - 1);
        });
    }

    if (nextButton) {
        nextButton.addEventListener('click', function () {
            goToSlide(currentIndex + 1);
        });
    }


    // ==========================================
    // CLICK INDICATORS
    // ==========================================

    dots.forEach(dot => {

        dot.addEventListener('click', function () {

            goToSlide(Number(this.dataset.slide));

        });

    });


    // ==========================================
    // ABOUT MEDIA MODAL ELEMENTS
    // ==========================================

    const modal = document.getElementById('aboutMediaModal');
    const modalContent = document.getElementById('aboutMediaModalContent');

    const backdrop = document.getElementById('aboutMediaModalBackdrop');
    const closeButton = document.getElementById('closeAboutMediaModal');

    const modalImage = document.getElementById('aboutMediaModalImage');

    let previouslyFocusedElement = null;


    // ==========================================
    // OPEN MODAL
    // ==========================================

    function openAboutMediaModal(image) {

        if (!modal || !modalImage) return;

        const imageUrl = image.dataset.fullImage || image.src;

        if (!imageUrl) return;

        previouslyFocusedElement = image;

        modalImage.src = imageUrl;
        modalImage.alt = image.alt || 'About Desa Kepongpongan';

        modal.classList.remove('hidden');
        modal.classList.add('flex');

        modal.setAttribute('aria-hidden', 'false');

        document.body.style.overflow = 'hidden';

        requestAnimationFrame(() => {

            modalContent.classList.remove('opacity-0', 'scale-95');
            modalContent.classList.add('opacity-100', 'scale-100');

        });

        closeButton.focus();

    }


    // ==========================================
    // CLOSE MODAL
    // ==========================================

    function closeAboutMediaModal() {

        if (!modal || modal.classList.contains('hidden')) return;

        modalContent.classList.remove('opacity-100', 'scale-100');
        modalContent.classList.add('opacity-0', 'scale-95');

        modal.setAttribute('aria-hidden', 'true');

        document.body.style.overflow = '';

        setTimeout(() => {

            modal.classList.remove('flex');
            modal.classList.add('hidden');

            modalImage.src = '';

            if (previouslyFocusedElement) {
                previouslyFocusedElement.focus();
            }

        }, 300);

    }


    // ==========================================
    // CLICK IMAGE TO OPEN MODAL
    // ==========================================

    document.querySelectorAll('.about-clickable-image').forEach(image => {

        image.addEventListener('click', function () {
            openAboutMediaModal(this);
        });

    });


    // ==========================================
    // CLOSE BUTTON & BACKDROP
    // ==========================================

    if (closeButton) {
        closeButton.addEventListener('click', closeAboutMediaModal);
    }

    if (backdrop) {
        backdrop.addEventListener('click', closeAboutMediaModal);
    }


    // ==========================================
    // ESCAPE KEY
    // ==========================================

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {
            closeAboutMediaModal();
        }

    });


    // Initial state
    updateCarousel();

});
</script>

@endpush