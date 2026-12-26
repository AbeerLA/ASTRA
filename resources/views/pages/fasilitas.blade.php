@extends('layouts.app')

@section('content')

<main class="w-full pt-20 bg-surface min-h-[calc(100vh-20rem)]">
    <div class="flex flex-col w-full">
        <!-- Top Utility & Breadcrumb Bar -->
        <section class="facility-page-header w-full py-8 sm:py-10">
            <div class="max-w-[1440px] mx-auto px-margin-mobile lg:px-margin">
                <nav aria-label="Breadcrumb" class="facility-breadcrumb flex items-center gap-2 mb-5">
                    <a class="hover:text-primary transition-colors flex items-center gap-1.5" data-path="beranda" href="#">
                        <span class="material-symbols-outlined text-[16px]">home</span>
                        Beranda
                    </a>
                    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                    <span>Sarana Kampung</span>
                    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                    <span class="facility-breadcrumb-current">Direktori Pemetaan Infrastruktur</span>
                </nav>

                <div class="max-w-3xl">
                    <div class="mb-4">
                        <span class="facility-verification-badge">
                            <span class="w-1.5 h-1.5 rounded-full"></span>
                            Database Infrastruktur Pemdes Kepongpongan Terverifikasi
                        </span>
                    </div>
                    <h2 class="facility-page-title">
                        Sarana Fasilitas Unggulan Warga
                    </h2>
                    <p class="facility-page-description">
                        Transparansi dan pemetaan infrastruktur publik, fasilitas kesehatan, pendidikan, serta
                        ruang terbuka komunitas Desa Kepongpongan berbasis pemantauan berkala dan partisipasi
                        warga.
                    </p>
                </div>
            </div>
        </section>
<!-- ==========================================
     FACILITY SHOWCASE
     One Large Featured + Three Small Cards
=========================================== -->

<section class="w-full pb-16">

    <div class="max-w-[1440px] mx-auto px-margin-mobile lg:px-margin">

        <div id="facilityGrid" class="facility-showcase-grid">

            @forelse ($facilities as $facility)

            @php
    $mediaItems = $facility->media->map(function ($media) {
        return [
            'id' => $media->id,
            'type' => $media->type,
            'url' => $media->file_path
                ? asset('storage/' . $media->file_path)
                : $media->video_url,
        ];
    });

    // Legacy image fallback
    if ($mediaItems->isEmpty() && $facility->image_path) {
        $imageUrl = \Illuminate\Support\Str::startsWith(
            $facility->image_path,
            ['http://', 'https://']
        )
            ? $facility->image_path
            : asset('storage/' . $facility->image_path);

        $mediaItems->push([
            'id' => 'legacy-' . $facility->id,
            'type' => 'image',
            'url' => $imageUrl,
        ]);
    }
@endphp

                <article
                    class="facility-showcase-card {{ $loop->first ? 'is-featured' : '' }}"
                >

                    <!-- LARGE FEATURED CARD -->
<div class="facility-featured-view">

    <!-- MEDIA GALLERY -->
    <div class="facility-gallery w-full h-full absolute inset-0"
         data-current="0">

        @forelse ($mediaItems as $index => $media)

            <div class="facility-gallery-slide absolute inset-0 {{ $index === 0 ? '' : 'hidden' }}"
                 data-index="{{ $index }}">

                @if ($media['type'] === 'image')

                    <img
                        src="{{ $media['url'] }}"
                        alt="{{ $facility->name }}"
                        class="facility-featured-image"
                    >

                @else

                    <video
                        src="{{ $media['url'] }}"
                        class="facility-featured-image"
                        controls
                        muted
                        playsinline
                        preload="metadata">
                    </video>

                @endif

            </div>

        @empty

            <div class="facility-image-placeholder">
                <span class="material-symbols-outlined">
                    apartment
                </span>
            </div>

        @endforelse

        @if ($mediaItems->count() > 1)

            <!-- PREVIOUS -->
            <button
                type="button"
                onclick="changeStandaloneFacilityMedia(this, -1)"
                class="absolute left-4 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-black/50 hover:bg-black/75 text-white flex items-center justify-center transition"
                aria-label="Previous media">

                <span class="material-symbols-outlined">chevron_left</span>
            </button>

            <!-- NEXT -->
            <button
                type="button"
                onclick="changeStandaloneFacilityMedia(this, 1)"
                class="absolute right-4 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-black/50 hover:bg-black/75 text-white flex items-center justify-center transition"
                aria-label="Next media">

                <span class="material-symbols-outlined">chevron_right</span>
            </button>

            <!-- COUNTER -->
            <div class="absolute bottom-5 right-5 z-20 px-3 py-1.5 rounded-full bg-black/60 text-white text-xs font-semibold">
                <span class="facility-gallery-current">1</span>
                / {{ $mediaItems->count() }}
            </div>

        @endif

    </div>

    <!-- DARK OVERLAY -->
    <div class="facility-image-overlay"></div>

    <!-- FACILITY INFORMATION -->
    <div class="facility-featured-content">

        <span class="facility-featured-label">
            {{ $facility->category ?? 'Umum' }}
        </span>

        <h2>{{ $facility->name }}</h2>

        <p>
            {{ $facility->short_description
                ?: ($facility->description ?: 'Belum ada deskripsi.') }}
        </p>

        @if ($facility->address)

            <div class="facility-address">
                <span class="material-symbols-outlined">
                    location_on
                </span>

                {{ $facility->address }}
            </div>

        @endif

    </div>

</div>

                    <!-- SMALL CARD -->

                    <button
                        type="button"
                        class="facility-compact-view"
                        aria-label="Tampilkan {{ $facility->name }}"
                    >

                        <div class="facility-compact-image">

                            @if ($facility->image_path)

                                <img
                                    src="{{ asset('storage/' . $facility->image_path) }}"
                                    alt="{{ $facility->name }}"
                                >

                            @else

                                <span class="material-symbols-outlined">
                                    apartment
                                </span>

                            @endif

                        </div>

                        <div class="facility-compact-content">

                            <span class="facility-compact-category">
                                {{ $facility->category ?? 'Umum' }}
                            </span>

                            <h3>{{ $facility->name }}</h3>



                        </div>

                    </button>

                </article>

            @empty

                <div class="facility-empty-state">

                    <span class="material-symbols-outlined">
                        apartment
                    </span>

                    <h3>Belum Ada Fasilitas</h3>

                    <p>
                        Informasi fasilitas desa akan segera tersedia.
                    </p>

                </div>

            @endforelse

        </div>

    </div>

</section>

<!-- END FACILITY SHOWCASE -->

<script>
function playActiveStandaloneVideo(gallery) {
    const slides = gallery.querySelectorAll('.facility-gallery-slide');
    const current = Number(gallery.dataset.current || 0);
    const video = slides[current]?.querySelector('video');

    if (video) {
        video.muted = true;
        video.play().catch(error => {
            console.log('Standalone facility video autoplay prevented:', error);
        });
    }
}

function changeStandaloneFacilityMedia(button, direction) {
    const gallery = button.closest('.facility-gallery');
    if (!gallery) return;

    const slides = gallery.querySelectorAll('.facility-gallery-slide');
    if (slides.length <= 1) return;

    let current = Number(gallery.dataset.current || 0);

    const currentVideo = slides[current].querySelector('video');

    if (currentVideo) {
        currentVideo.pause();
        currentVideo.currentTime = 0;
    }

    slides[current].classList.add('hidden');

    current = (current + direction + slides.length) % slides.length;

    slides[current].classList.remove('hidden');
    gallery.dataset.current = current;

    const counter = gallery.querySelector('.facility-gallery-current');
    if (counter) counter.textContent = current + 1;

    playActiveStandaloneVideo(gallery);
}

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.facility-gallery').forEach(gallery => {
        playActiveStandaloneVideo(gallery);
    });
});
</script>
    {{--
        <!-- Interactive Quick Reporting Banner (Layanan Pengaduan Sarana) -->
        <section class="w-full pb-20">
            <div class="max-w-[1440px] mx-auto px-margin-mobile lg:px-margin">
                <div
                    class="relative bg-gradient-to-r from-primary via-primary-container to-primary text-on-primary rounded-3xl p-6 sm:p-10 shadow-xl overflow-hidden">
                    <!-- Subtle Ambient Background Illumination -->
                    <div
                        class="absolute -right-20 -top-20 w-80 h-80 rounded-full bg-secondary-container/20 blur-3xl pointer-events-none">
                    </div>
                    <div
                        class="absolute left-1/3 -bottom-20 w-64 h-64 rounded-full bg-surface-tint/20 blur-2xl pointer-events-none">
                    </div>
                    <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                        <div class="lg:col-span-8 flex flex-col gap-3">
                            <div class="flex items-center gap-2 text-secondary-fixed font-label-md text-label-md">
                                <span
                                    class="material-symbols-outlined text-[20px] text-secondary-container">report_problem</span>
                                <span>Layanan Tanggap Sarana Warga Desa Kepongpongan</span>
                            </div>
                            <h2 class="font-headline-lg text-headline-lg text-on-primary tracking-tight">
                                Menemukan Sarana Rusak atau Butuh Perbaikan Cepat?
                            </h2>
                            <p class="font-body-lg text-body-lg text-primary-fixed max-w-2xl leading-relaxed">
                                Laporkan kerusakan lampu jalan, saluran air tersumbat, fasilitas posyandu, atau
                                jembatan melalui formulir aduan masyarakat terintegrasi. Anda juga dapat
                                berkonsultasi langsung secara interaktif dengan Asisten AI Desa untuk pelacakan
                                status tiket.
                            </p>
                            <!-- Quick Service Metrics -->
                            <div class="flex flex-wrap items-center gap-6 pt-2">
                                <div class="flex items-center gap-2">
                                    <span
                                        class="material-symbols-outlined text-secondary-container text-[20px]">timer</span>
                                    <span class="font-label-md text-label-md text-surface-bright">Respon Satgas &lt;
                                        24 Jam</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span
                                        class="material-symbols-outlined text-secondary-container text-[20px]">mark_email_read</span>
                                    <span class="font-label-md text-label-md text-surface-bright">Terintegrasi
                                        SP4N-LAPOR</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span
                                        class="material-symbols-outlined text-secondary-container text-[20px]">verified_user</span>
                                    <span class="font-label-md text-label-md text-surface-bright">Kerahasiaan
                                        Pelapor Terjamin</span>
                                </div>
                            </div>
                        </div>
                        <!-- Action CTA Group -->
                        <div class="lg:col-span-4 flex flex-col sm:flex-row lg:flex-col gap-3 justify-center">
                            <a class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl font-label-lg text-label-lg text-on-secondary bg-secondary-container hover:bg-secondary transition-all shadow-md"
                                data-path="kontak" href="#">
                                <span class="material-symbols-outlined text-[20px]">campaign</span>
                                <span>Kirim Laporan Kerusakan</span>
                            </a>

                        </div>
                    </div>
                </div>
            </div>
        </section> 
        --}}
    </div>
    <!-- Embedded Interactive Scripts for Filter, Search & View Controls -->
    <script>
    (function initSaranaKampungInteractions() {
        const searchInput = document.getElementById('facilitySearch');
        const clearBtn = document.getElementById('clearSearchBtn');
        const rwFilter = document.getElementById('rwFilter');
        const categoryButtons = document.querySelectorAll('.category-pill');
        const cards = document.querySelectorAll('.facility-card');
        const resultCount = document.getElementById('resultCountBadge');
        const emptyState = document.getElementById('noResultsState');
        const resetFiltersBtn = document.getElementById('resetFiltersBtn');
        const mapSection = document.getElementById('mapSection');
        const viewGridBtn = document.getElementById('viewGridBtn');
        const viewMapBtn = document.getElementById('viewMapBtn');
        const toggleExpandMapBtn = document.getElementById('toggleExpandMap');

        let currentCategory = 'all';
        let currentRW = 'all';
        let searchQuery = '';

        function filterCards() {
            let visibleCount = 0;

            cards.forEach(card => {
                const cardCat = card.getAttribute('data-category') || '';
                const cardRw = card.getAttribute('data-rw') || '';
                const cardName = (card.getAttribute('data-name') || '').toLowerCase();
                const cardText = card.innerText.toLowerCase();

                const matchCat = (currentCategory === 'all') || (cardCat === currentCategory);
                const matchRw = (currentRW === 'all') || cardRw.includes(currentRW);
                const matchQuery = !searchQuery || cardName.includes(searchQuery) || cardText.includes(
                    searchQuery);

                if (matchCat && matchRw && matchQuery) {
                    card.style.display = 'flex';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            // Update Result Counter Badge
            if (resultCount) {
                resultCount.textContent = `Menampilkan ${visibleCount} dari ${cards.length}`;
            }

            // Empty state handler
            if (emptyState) {
                if (visibleCount === 0) {
                    emptyState.classList.remove('hidden');
                } else {
                    emptyState.classList.add('hidden');
                }
            }
        }

        // Category Tabs Event
        categoryButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                categoryButtons.forEach(b => {
                    b.classList.remove('bg-primary-container', 'text-on-primary',
                        'shadow-sm');
                    b.classList.add('bg-surface-container', 'text-on-surface-variant');
                });
                btn.classList.add('bg-primary-container', 'text-on-primary', 'shadow-sm');
                btn.classList.remove('bg-surface-container', 'text-on-surface-variant');

                currentCategory = btn.getAttribute('data-cat') || 'all';
                filterCards();
            });
        });

        // Search Input Event
        if (searchInput) {
            searchInput.addEventListener('input', (e) => {
                searchQuery = e.target.value.trim().toLowerCase();
                if (clearBtn) {
                    if (searchQuery.length > 0) {
                        clearBtn.classList.remove('hidden');
                    } else {
                        clearBtn.classList.add('hidden');
                    }
                }
                filterCards();
            });
        }

        if (clearBtn) {
            clearBtn.addEventListener('click', () => {
                if (searchInput) searchInput.value = '';
                searchQuery = '';
                clearBtn.classList.add('hidden');
                filterCards();
            });
        }

        // RW Filter Event
        if (rwFilter) {
            rwFilter.addEventListener('change', (e) => {
                currentRW = e.target.value;
                filterCards();
            });
        }

        // Reset Filter Button
        if (resetFiltersBtn) {
            resetFiltersBtn.addEventListener('click', () => {
                if (searchInput) searchInput.value = '';
                if (rwFilter) rwFilter.value = 'all';
                searchQuery = '';
                currentRW = 'all';
                currentCategory = 'all';

                categoryButtons.forEach(b => {
                    const isAll = b.getAttribute('data-cat') === 'all';
                    b.classList.toggle('bg-primary-container', isAll);
                    b.classList.toggle('text-on-primary', isAll);
                    b.classList.toggle('bg-surface-container', !isAll);
                    b.classList.toggle('text-on-surface-variant', !isAll);
                });

                if (clearBtn) clearBtn.classList.add('hidden');
                filterCards();
            });
        }

        // View Switch Controls (List vs Map Focus)
        if (viewGridBtn && viewMapBtn && mapSection) {
            viewGridBtn.addEventListener('click', () => {
                viewGridBtn.classList.add('bg-surface-container-lowest', 'text-primary', 'shadow-sm');
                viewGridBtn.classList.remove('text-on-surface-variant');
                viewMapBtn.classList.remove('bg-surface-container-lowest', 'text-primary', 'shadow-sm');
                viewMapBtn.classList.add('text-on-surface-variant');

                const gridSection = document.getElementById('facilityGrid');
                if (gridSection) {
                    gridSection.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });

            viewMapBtn.addEventListener('click', () => {
                viewMapBtn.classList.add('bg-surface-container-lowest', 'text-primary', 'shadow-sm');
                viewMapBtn.classList.remove('text-on-surface-variant');
                viewGridBtn.classList.remove('bg-surface-container-lowest', 'text-primary',
                    'shadow-sm');
                viewGridBtn.classList.add('text-on-surface-variant');

                mapSection.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            });
        }

        // Map Expand Toggle Button
        if (toggleExpandMapBtn && mapSection) {
            toggleExpandMapBtn.addEventListener('click', () => {
                mapSection.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            });
        }
    })();
    </script>
    <script>

/* ==========================================
   FACILITY FEATURED SWITCHER

   When a small card is clicked:
   1. Move it to the featured position.
   2. Remove featured status from old card.
   3. Make selected card the new featured card.
========================================== */

(function () {

    const grid = document.getElementById('facilityGrid');

    if (!grid) return;

    grid.addEventListener('click', function (event) {

        const button = event.target.closest('.facility-compact-view');

        if (!button) return;

        const selectedCard = button.closest('.facility-showcase-card');

        const currentFeatured = grid.querySelector(
            '.facility-showcase-card.is-featured'
        );

        if (!selectedCard || !currentFeatured) return;

        // No action if already featured.
        if (selectedCard === currentFeatured) return;

        // Move selected card before the previous featured card.
        grid.insertBefore(selectedCard, currentFeatured);

        // Previous featured card becomes compact.
        currentFeatured.classList.remove('is-featured');

        // Selected card becomes featured.
        selectedCard.classList.add('is-featured');

    });

})();

</script>
</main>
<style>
/* ==========================================
   FACILITIES PAGE — REFERENCE DESIGN
========================================== */

.facility-page-header {
    background: rgba(244, 242, 255, 0.82);
    border-bottom: 1px solid rgba(99, 102, 241, 0.12);
}

.facility-breadcrumb {
    color: #64748b;
    font-family: Inter, sans-serif;
    font-size: 12px;
    font-weight: 500;
}

.facility-breadcrumb a {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.facility-breadcrumb .material-symbols-outlined {
    color: #94a3b8;
}

.facility-breadcrumb-current {
    color: #fc6c29;
    font-weight: 700;
}

.facility-verification-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 14px;
    border-radius: 999px;
    color: #fc6c29;
    background: rgba(252, 108, 41, 0.10);
    border: 1px solid rgba(252, 108, 41, 0.20);
    font: 600 11px/1.5 Inter, sans-serif;
}

.facility-verification-badge > span {
    background: #fc6c29;
}

.facility-page-title {
    margin: 0 0 12px;
    color: #14147c;
    font-family: 'Plus Jakarta Sans', Inter, sans-serif;
    font-size: clamp(30px, 4vw, 42px);
    font-weight: 800;
    line-height: 1.2;
    letter-spacing: -0.035em;
}

.facility-page-description {
    max-width: 760px;
    color: #64748b;
    font: 400 14px/1.8 Inter, sans-serif;
}

/* ==========================================
   BENTO GRID
========================================== */

.facility-showcase-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    grid-auto-rows: 164px;
    gap: 20px;
}

.facility-showcase-card {
    position: relative;
    min-width: 0;
    min-height: 164px;
    overflow: hidden;
    border: 1px solid #f1f5f9;
    border-radius: 16px;
    background: #fff;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    transition: box-shadow .3s ease, border-color .3s ease;
}

.facility-showcase-card:hover {
    border-color: rgba(252, 108, 41, .30);
    box-shadow: 0 8px 22px rgba(15, 23, 42, .09);
}

.facility-showcase-card.is-featured {
    grid-column: span 2;
    grid-row: span 3;
    min-height: 516px;
    border: 0;
    border-radius: 16px;
    background: #0e1140;
}

/* ==========================================
   FEATURED VIEW
========================================== */

.facility-featured-view {
    display: none;
    position: absolute;
    inset: 0;
    overflow: hidden;
}

.facility-showcase-card.is-featured .facility-featured-view {
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
}

/* ==========================================
   MEDIA GALLERY
========================================== */

.facility-gallery {
    position: absolute;
    inset: 0;
    z-index: 0;
}

.facility-gallery-slide {
    position: absolute;
    inset: 0;
    z-index: 0;
    overflow: hidden;
}

.facility-featured-image {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .5s ease;
}

.facility-gallery video.facility-featured-image {
    pointer-events: auto;
}

.facility-showcase-card.is-featured:hover .facility-featured-image {
    transform: scale(1.05);
}

/* ==========================================
   GALLERY ARROWS AND COUNTER
========================================== */

.facility-gallery button {
    position: absolute;
    z-index: 20;
    pointer-events: auto;
    cursor: pointer;
}

.facility-gallery button:hover {
    transform: translateY(-50%) scale(1.05);
}

/* ==========================================
   IMAGE OVERLAY
========================================== */

.facility-image-placeholder {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #e9eaf5;
}

.facility-image-placeholder span {
    color: #14147c;
    font-size: 80px;
}

.facility-image-overlay {
    position: absolute;
    inset: 0;
    z-index: 1;
    pointer-events: none;
    background: linear-gradient(
        to top,
        #0e1140 0%,
        rgba(14,17,64,.72) 48%,
        transparent 100%
    );
}

/* ==========================================
   FEATURED CONTENT
========================================== */

.facility-featured-content {
    position: relative;
    z-index: 2;
    padding: 32px 36px;
    color: #fff;
    pointer-events: none;
}

.facility-featured-label {
    display: inline-block;
    margin-bottom: 14px;
    padding: 5px 12px;
    border-radius: 999px;
    background: #fc6c29;
    color: #fff;
    font: 700 10px/1.5 Inter, sans-serif;
    letter-spacing: .08em;
    text-transform: uppercase;
}

.facility-featured-content h2 {
    margin: 0 0 10px;
    color: #fff;
    font-family: 'Plus Jakarta Sans', Inter, sans-serif;
    font-size: clamp(24px, 3vw, 34px);
    font-weight: 800;
    line-height: 1.25;
    letter-spacing: -.025em;
}

.facility-featured-content p {
    max-width: 650px;
    color: rgba(226,232,240,.92);
    font: 400 14px/1.8 Inter, sans-serif;
}

.facility-address {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-top: 14px;
    color: rgba(226,232,240,.9);
    font: 500 12px/1.6 Inter, sans-serif;
}

.facility-address .material-symbols-outlined {
    font-size: 17px;
}

/* ==========================================
   COMPACT FACILITY CARDS
========================================== */

.facility-compact-view {
    display: flex;
    width: 100%;
    height: 100%;
    min-height: 164px;
    padding: 0;
    border: 0;
    background: #fff;
    cursor: pointer;
    text-align: left;
}

.facility-showcase-card.is-featured .facility-compact-view {
    display: none;
}

.facility-compact-image {
    width: 38%;
    max-width: 160px;
    min-width: 112px;
    flex-shrink: 0;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f1f5f9;
}

.facility-compact-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .5s ease;
}

.facility-compact-view:hover .facility-compact-image img {
    transform: scale(1.05);
}

.facility-compact-image > span {
    color: #14147c;
    font-size: 38px;
}

.facility-compact-content {
    flex: 1;
    min-width: 0;
    padding: 18px 20px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.facility-compact-category {
    margin-bottom: 7px;
    color: #fc6c29;
    font: 700 10px/1.5 Inter, sans-serif;
    letter-spacing: .08em;
    text-transform: uppercase;
}

.facility-compact-content h3 {
    color: #14147c;
    font-family: 'Plus Jakarta Sans', Inter, sans-serif;
    font-size: 15px;
    font-weight: 800;
    line-height: 1.45;
    overflow-wrap: anywhere;
    transition: color .25s ease;
}

.facility-compact-view:hover .facility-compact-content h3 {
    color: #fc6c29;
}

/* ==========================================
   EMPTY STATE
========================================== */

.facility-empty-state {
    grid-column: 1 / -1;
    padding: 70px 20px;
    border: 1px solid #f1f5f9;
    border-radius: 16px;
    background: #fff;
    text-align: center;
}

.facility-empty-state > span {
    color: #14147c;
    font-size: 55px;
}

.facility-empty-state h3 {
    margin-top: 15px;
    color: #14147c;
    font: 800 22px/1.3 'Plus Jakarta Sans', Inter, sans-serif;
}

.facility-empty-state p {
    margin-top: 8px;
    color: #64748b;
    font: 14px/1.7 Inter, sans-serif;
}

/* ==========================================
   TABLET
========================================== */

@media (max-width: 1023px) {
    .facility-showcase-grid {
        grid-auto-rows: 155px;
        gap: 16px;
    }

    .facility-showcase-card.is-featured {
        min-height: 497px;
    }

    .facility-compact-content {
        padding: 14px;
    }

    .facility-compact-image {
        width: 36%;
        min-width: 95px;
    }
}

/* ==========================================
   MOBILE
========================================== */

@media (max-width: 640px) {
    .facility-page-header {
        padding-top: 26px;
        padding-bottom: 30px;
    }

    .facility-breadcrumb {
        flex-wrap: wrap;
        font-size: 11px;
    }

    .facility-verification-badge {
        font-size: 10px;
    }

    .facility-page-title {
        font-size: 29px;
    }

    .facility-page-description {
        font-size: 13px;
    }

    .facility-showcase-grid {
        grid-template-columns: 1fr;
        grid-auto-rows: 145px;
        gap: 12px;
    }

    .facility-showcase-card.is-featured {
        grid-column: span 1;
        grid-row: span 1;
        min-height: 340px;
    }

    .facility-featured-content {
        padding: 22px;
    }

    .facility-featured-content h2 {
        font-size: 25px;
    }

    .facility-featured-content p {
        font-size: 13px;
    }

    .facility-compact-image {
        width: 36%;
        min-width: 105px;
    }

    .facility-compact-content {
        padding: 12px;
    }

    .facility-compact-content h3 {
        font-size: 14px;
    }
}
</style>
@endsection