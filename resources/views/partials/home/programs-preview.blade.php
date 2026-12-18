@php
    $pillarGalleryData = $pillars->map(function ($pillar, $index) {
        $media = $pillar->media->map(function ($item) {
            return [
                'id' => $item->id,
                'type' => $item->type,
                'url' => $item->file_path
                    ? asset('storage/' . $item->file_path)
                    : $item->video_url,
            ];
        })->values();

        if ($media->isEmpty() && $pillar->cover_image) {
            $media->push([
                'id' => null,
                'type' => 'image',
                'url' => asset('storage/' . $pillar->cover_image),
            ]);
        }

        return [
            'id' => $pillar->id,
            'number' => str_pad($index + 1, 2, '0', STR_PAD_LEFT),
            'name' => $pillar->name,
            'category' => $pillar->category,
            'description' => $pillar->description,
            'achievements' => $pillar->achievements,
            'media' => $media,
        ];
    })->values();
@endphp


<!-- 5. EMPAT PILAR PROGRAM DESA ASTRA -->
<section id="program-desa" class="w-full bg-surface-container py-20">

    <div class="max-w-[1440px] mx-auto px-margin-mobile lg:px-margin">

        <!-- Section Heading -->
        <div class="text-center max-w-2xl mx-auto mb-12">

            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary-fixed text-primary font-label-sm mb-3">
                <span class="material-symbols-outlined text-[14px]">handshake</span>
                <span>Semangat Astra Terpadu Untuk (SATU) Indonesia</span>
            </div>

            <h2 class="font-headline-lg text-primary">
                Pilar Keberlanjutan Astra Desa Digital
            </h2>

            <p class="text-on-surface-variant mt-3">
                Program intervensi komprehensif dari hulu ke hilir untuk menciptakan kemandirian warga yang berdaya tahan dan adaptif era digital.
            </p>

        </div>


        <!-- MAIN CONTENT: PILLARS + INSTAGRAM -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-stretch">


            <!-- LEFT: FOUR PILLARS -->
            <div class="lg:col-span-8">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                    @forelse ($pillars as $index => $pillar)

                        @php
                            $media = $pillar->media->first();

                            $imageUrl = $media
                                ? ($media->file_path
                                    ? asset('storage/' . $media->file_path)
                                    : $media->video_url)
                                : ($pillar->cover_image
                                    ? asset('storage/' . $pillar->cover_image)
                                    : null);
                        @endphp

                        <button
                            type="button"
                            onclick="openPillarGallery({{ $index }})"
                            class="group w-full text-left bg-white rounded-xl overflow-hidden border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 focus:outline-none focus:ring-4 focus:ring-brand-orange/30"
                        >

                            <!-- Media Cover -->
                            <div class="relative w-full h-[210px] overflow-hidden bg-primary">

                                @if ($imageUrl && $media && $media->type === 'video')

                                    <video
                                        src="{{ $imageUrl }}"
                                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                                        muted
                                        autoplay
                                        loop
                                        playsinline
                                    ></video>

                                @elseif ($imageUrl)

                                    <img
                                        src="{{ $imageUrl }}"
                                        alt="{{ $pillar->name }}"
                                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                                        loading="lazy"
                                    >

                                @else

                                    <div class="w-full h-full flex items-center justify-center bg-primary">
                                        <span class="material-symbols-outlined text-white/40 text-6xl">
                                            image
                                        </span>
                                    </div>

                                @endif


                                <!-- Pillar Number -->
                                <div class="absolute top-4 left-4">
                                    <span class="bg [#F16421] text-white text-xs font-bold px-3 py-1.5 rounded-md tracking-wider">
                                        PILAR {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                </div>

                            </div>


<!-- Card Information -->
<div class="p-5">

    <div class="flex items-center justify-between gap-2 mb-3">

        @if ($pillar->category)
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#F16421] px-2.5 py-1 rounded-md">
                {{ $pillar->category }}
            </span>
        @else
            <span></span>
        @endif

    </div>

    <h3 class="text-primary font-bold text-lg leading-snug mb-2 group-hover:text-[#F16421] transition-colors">
        {{ $pillar->name }}
    </h3>

    <p class="text-sm text-slate-500 leading-relaxed line-clamp-3">
        {{ $pillar->description }}
    </p>

    <!-- Explore Button -->
    <div class="flex items-center justify-between mt-5 pt-4 border-t border-slate-100">

        <span class="text-xs font-semibold text-slate-500 group-hover:text-[#F16421] transition-colors">
            Lihat informasi
        </span>

        <span class="material-symbols-outlined text-primary group-hover:text-[#F16421] group-hover:translate-x-1 transition-all">
            arrow_forward
        </span>

    </div>

</div>

                        </button>

                    @empty

                        <div class="col-span-full text-center py-16 bg-white rounded-xl">
                            <span class="material-symbols-outlined text-slate-300 text-5xl">
                                dashboard
                            </span>

                            <p class="text-on-surface-variant mt-3">
                                Belum ada program pilar yang tersedia.
                            </p>
                        </div>

                    @endforelse

                </div>

            </div>



            <!-- RIGHT: LIVE INSTAGRAM SIDEBAR -->
            <aside class="lg:col-span-4">

                <div class="bg-primary rounded-xl overflow-hidden shadow-lg h-[850px] flex flex-col">

                    <!-- Instagram Header -->
                    <div class="px-5 py-5 flex items-center justify-between gap-3">

                        <div class="flex items-center gap-3">

                            <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center shrink-0">
                                <i class="fa-brands fa-instagram text-primary text-2xl"></i>
                            </div>

                            <div>
                                <h3 class="text-white font-bold text-base">
                                    Instagram Desa
                                </h3>

                                <p class="text-white/70 text-xs">
                                    @dsa_kepongpongan
                                </p>
                            </div>

                        </div>

                        <a
                            href="https://www.instagram.com/dsa_kepongpongan/"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="text-white hover:text-brand-orange transition"
                            aria-label="Buka Instagram Desa Kepongpongan"
                        >
                            <span class="material-symbols-outlined">
                                open_in_new
                            </span>
                        </a>

                    </div>


                    <!-- Instagram Feed -->
                    <div class="mx-4 mb-4 bg-white rounded-lg overflow-hidden flex-1 min-h-0">

                        <iframe
                            src="https://www.instagram.com/dsa_kepongpongan/embed"
                            class="w-full h-full min-h-0 border-0"
                            loading="lazy"
                            title="Instagram Desa Sejahtera Astra Kepongpongan"
                            allowtransparency="true"
                            scrolling="yes"
                        ></iframe>

                    </div>


                        <!-- Instagram Footer -->
                        <div class="px-5 pb-5">

                            <a
                                href="https://www.instagram.com/dsa_kepongpongan/"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="flex items-center justify-center gap-2 w-full bg-[#F16421] text-white font-bold text-sm py-3 rounded-lg hover:bg-white hover:text-[#F16421] transition-all duration-300"
                            >

                                <i class="fa-brands fa-instagram text-lg"></i>

                                Kunjungi Instagram Kami

                                <span class="material-symbols-outlined text-lg">
                                    arrow_forward
                                </span>

                            </a>

                        </div>

                </div>

            </aside>

        </div>

    </div>

</section>



<!-- ==========================================
     PILLAR GALLERY MODAL
=========================================== -->

<div
    id="pillar-gallery-modal"
    class="fixed inset-0 z-[9999] hidden items-center justify-center bg-slate-950/60 backdrop-blur-sm p-3 md:p-8"
    onclick="closePillarGallery(event)"
>

    <div
        class="relative w-full max-w-6xl max-h-[92vh] bg-white rounded-2xl overflow-hidden flex flex-col md:flex-row shadow-2xl"
        onclick="event.stopPropagation()"
    >

        <!-- Close -->
        <button
            type="button"
            onclick="closePillarGallery()"
            class="absolute top-4 right-4 z-30 w-10 h-10 rounded-full bg-black/50 text-white flex items-center justify-center hover:bg-brand-orange transition"
        >
            <span class="material-symbols-outlined">close</span>
        </button>


        <!-- Media Viewer -->
        <div class="relative bg-black w-full md:w-[65%] h-[300px] md:h-[650px] flex items-center justify-center">

            <div
                id="pillar-gallery-media"
                class="w-full h-full flex items-center justify-center"
            ></div>


            <!-- Previous -->
            <button
                type="button"
                onclick="changePillarMedia(-1)"
                class="absolute left-4 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-black/50 text-white flex items-center justify-center hover:bg-brand-orange transition"
            >
                <span class="material-symbols-outlined">chevron_left</span>
            </button>


            <!-- Next -->
            <button
                type="button"
                onclick="changePillarMedia(1)"
                class="absolute right-4 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-black/50 text-white flex items-center justify-center hover:bg-brand-orange transition"
            >
                <span class="material-symbols-outlined">chevron_right</span>
            </button>


            <!-- Counter -->
            <div
                id="pillar-gallery-counter"
                class="absolute bottom-5 left-1/2 -translate-x-1/2 bg-black/60 text-white text-xs px-4 py-2 rounded-full"
            >
                1 / 1
            </div>

        </div>



        <!-- Pillar Information -->
        <div class="w-full md:w-[35%] p-7 md:p-9 overflow-y-auto flex flex-col">

            <span
                id="pillar-gallery-number"
                class="text-[#F16421] text-sm font-bold tracking-widest mb-3"
            >
                PILAR 01
            </span>


            <h3
                id="pillar-gallery-title"
                class="text-primary text-3xl font-bold mb-4"
            ></h3>


            <p
                id="pillar-gallery-description"
                class="text-slate-600 leading-relaxed text-sm"
            ></p>


            <div
                id="pillar-gallery-category"
                class="mt-6"
            ></div>


            <div
                id="pillar-gallery-achievements"
                class="mt-6 pt-5 border-t border-slate-200"
            ></div>


            <div class="mt-auto pt-8">
                <span class="text-xs text-slate-400">
                    DESA SEJAHTERA ASTRA
                </span>
            </div>

        </div>

    </div>

</div>



<!-- ==========================================
     PILLAR GALLERY JAVASCRIPT
=========================================== -->

<script>
    const pillarGalleryData = {{ Illuminate\Support\Js::from($pillarGalleryData) }};

    let activePillarIndex = 0;
    let activeMediaIndex = 0;


    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }


    function openPillarGallery(index) {

        activePillarIndex = index;
        activeMediaIndex = 0;

        const pillar = pillarGalleryData[index];

        if (!pillar) return;


        document.getElementById('pillar-gallery-number').textContent =
            'PILAR ' + pillar.number;


        document.getElementById('pillar-gallery-title').textContent =
            pillar.name || '';


        document.getElementById('pillar-gallery-description').textContent =
            pillar.description || '';


        const category = document.getElementById('pillar-gallery-category');

        category.textContent = pillar.category || '';
        category.className = 'mt-6 font-bold text-primary text-sm';


        const achievementsContainer = document.getElementById('pillar-gallery-achievements');

        achievementsContainer.innerHTML = '';

        if (pillar.achievements) {

            achievementsContainer.innerHTML = `
                <div class="flex items-center gap-2 text-primary font-bold text-sm">
                    <span>${escapeHtml(pillar.achievements)}</span>

                    <span class="material-symbols-outlined text-[18px] text-emerald-600">
                        verified
                    </span>
                </div>
            `;
        }


        const modal = document.getElementById('pillar-gallery-modal');

        modal.classList.remove('hidden');
        modal.classList.add('flex');

        document.body.style.overflow = 'hidden';

        renderPillarMedia();
    }



    function renderPillarMedia() {

        const pillar = pillarGalleryData[activePillarIndex];

        const mediaContainer = document.getElementById('pillar-gallery-media');

        mediaContainer.innerHTML = '';


        if (!pillar.media || pillar.media.length === 0) {

            mediaContainer.innerHTML = `
                <div class="text-white/60 text-sm">
                    No media available
                </div>
            `;

            document.getElementById('pillar-gallery-counter').textContent = '0 / 0';

            return;
        }


        const media = pillar.media[activeMediaIndex];


        if (media.type === 'video') {

            const video = document.createElement('video');

            video.src = media.url;
            video.autoplay = true;
            video.muted = true;
            video.loop = true;
            video.playsInline = true;

            video.className = 'w-full h-full object-contain';

            mediaContainer.appendChild(video);

            video.play().catch(() => {});

        } else {

            const image = document.createElement('img');

            image.src = media.url;
            image.alt = pillar.name;

            image.className = 'w-full h-full object-contain';

            mediaContainer.appendChild(image);
        }


        document.getElementById('pillar-gallery-counter').textContent =
            `${activeMediaIndex + 1} / ${pillar.media.length}`;


        const navigationButtons = document.querySelectorAll(
            '#pillar-gallery-modal .relative.bg-black > button'
        );

        navigationButtons.forEach(button => {
            button.style.display = pillar.media.length > 1 ? 'flex' : 'none';
        });

    }



    function changePillarMedia(direction) {

        const pillar = pillarGalleryData[activePillarIndex];

        if (!pillar.media || pillar.media.length <= 1) return;


        activeMediaIndex =
            (activeMediaIndex + direction + pillar.media.length) % pillar.media.length;


        renderPillarMedia();
    }



    function closePillarGallery(event) {

        if (event && event.target.id !== 'pillar-gallery-modal') return;


        const modal = document.getElementById('pillar-gallery-modal');

        modal.classList.add('hidden');
        modal.classList.remove('flex');


        document.getElementById('pillar-gallery-media').innerHTML = '';

        document.body.style.overflow = '';

    }



    document.addEventListener('keydown', function(event) {

        const modal = document.getElementById('pillar-gallery-modal');

        if (modal.classList.contains('hidden')) return;


        if (event.key === 'Escape') {
            closePillarGallery();
        }


        if (event.key === 'ArrowRight') {
            changePillarMedia(1);
        }


        if (event.key === 'ArrowLeft') {
            changePillarMedia(-1);
        }

    });

</script>