@extends('layouts.app')

@section('content')

<main class="w-full pt-20 bg-[#fbf8ff] min-h-[calc(100vh-20rem)]">

    <!-- ==========================================
     1. NEWS PAGE INTRO
=========================================== -->
    <section class="relative w-full bg-[#f4f2ff] overflow-hidden pb-16 pt-8">

        <div class="absolute -top-32 -right-32 w-96 h-96 rounded-full bg-[#e1e0ff]/50 blur-3xl pointer-events-none">
        </div>

        <div class="absolute bottom-0 -left-20 w-80 h-80 rounded-full bg-[#ffdbce]/30 blur-3xl pointer-events-none">
        </div>

        <div class="max-w-[1440px] mx-auto px-margin-mobile lg:px-margin relative z-10">

            <div class="max-w-3xl">

                <div
                    class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#e1e0ff] text-[#14147c] text-xs font-bold mb-4">

                    <span class="material-symbols-outlined text-[16px] text-[#fc6c29]">
                        newspaper
                    </span>

                    <span>Transparansi Informasi Desa</span>

                </div>

                <h1 class="font-heading font-extrabold text-3xl md:text-4xl lg:text-5xl text-[#14147c] tracking-tight">
                    Kabar & Agenda Kepongpongan
                </h1>

                <p class="font-body text-sm md:text-base text-[#6e6e80] mt-3 max-w-2xl leading-relaxed">
                    Ikuti berita terbaru, kegiatan, informasi, dan berbagai agenda menarik dari Desa Kepongpongan.
                </p>

            </div>

        </div>

    </section>


    <!-- ==========================================
     2. ALL NEWS GRID
=========================================== -->
    <section class="w-full py-16 bg-[#fbf8ff]">

        <div class="max-w-[1440px] mx-auto px-margin-mobile lg:px-margin">

            <!-- Section Heading -->
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-10">

                <div>

                    <span class="text-xs text-[#fc6c29] uppercase tracking-widest block font-bold">
                        Informasi Terkini
                    </span>

                    <h2 class="font-heading font-extrabold text-2xl md:text-3xl text-[#14147c] mt-1">
                        Berita Desa
                    </h2>

                </div>

                <p class="text-sm text-[#6e6e80] mt-2 md:mt-0">
                    {{ $newsItems->total() }} berita tersedia
                </p>

            </div>


            <!-- News Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter">

                @forelse ($newsItems as $news)

                <article
    class="news-card bg-white rounded-2xl overflow-hidden border border-[#e2e1f0] shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col group cursor-pointer"
    role="button"
    tabindex="0"
    aria-label="Baca berita: {{ $news->title }}">

<!-- Card Media Gallery -->
<div class="news-card-gallery relative h-56 overflow-hidden bg-[#f4f2ff]"
    data-card-media="{{ $news->media->map(fn($media) => [
        'type' => $media->type,
        'url' => $media->file_path
            ? asset('storage/' . $media->file_path)
            : $media->video_url,
    ])->values()->toJson() }}"
    data-fallback-image="{{ $news->featured_image ? asset('storage/' . $news->featured_image) : '' }}">

    <!-- Media Display -->
    <img class="card-gallery-image w-full h-full object-cover hidden"
        src=""
        alt="{{ $news->title }}">

    <video class="card-gallery-video w-full h-full object-cover hidden"
        autoplay muted loop playsinline>
    </video>

    <iframe class="card-gallery-iframe w-full h-full hidden"
        frameborder="0"
        allow="autoplay; encrypted-media; picture-in-picture"
        allowfullscreen>
    </iframe>

    <!-- Placeholder -->
    <div class="card-gallery-placeholder w-full h-full flex items-center justify-center">
        <span class="material-symbols-outlined text-5xl text-[#6e6e80]">
            newspaper
        </span>
    </div>

    <!-- Category Badge -->
    @if ($news->category)
    <div class="absolute top-3 left-3 z-20 pointer-events-none">
        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#fc6c29] text-white text-[10px] font-bold shadow-sm">
            <span class="material-symbols-outlined text-[12px]">sell</span>
            {{ $news->category }}
        </span>
    </div>
    @endif

    <!-- Previous Arrow -->
    <button type="button"
        class="card-gallery-prev absolute left-3 top-1/2 -translate-y-1/2 z-30 hidden
        w-9 h-9 rounded-full bg-black/5 text-[#14147c] shadow-md
        items-center justify-center hover:bg-white transition-colors"
        aria-label="Previous media">

        <span class="material-symbols-outlined">chevron_left</span>
    </button>

    <!-- Next Arrow -->
    <button type="button"
        class="card-gallery-next absolute right-3 top-1/2 -translate-y-1/2 z-30 hidden
        w-9 h-9 rounded-full bg-black/5 text-[#14147c] shadow-md
        items-center justify-center hover:bg-white transition-colors"
        aria-label="Next media">

        <span class="material-symbols-outlined">chevron_right</span>
    </button>

    <!-- Counter -->
    <div class="card-gallery-counter absolute bottom-3 right-3 z-20 hidden
        px-2.5 py-1 rounded-full bg-black/5 text-white text-[10px] font-bold">
        1 / 1
    </div>

</div>


                    <!-- Card Content -->
                    <div class="p-6 flex flex-col flex-1">

                        <!-- Date -->
                        <div class="flex items-center gap-2 text-xs text-[#6e6e80] mb-3">

                            <span class="material-symbols-outlined text-[16px] text-[#2d3091]">
                                calendar_today
                            </span>

                            <span>
                                {{ $news->published_at
                                    ? \Carbon\Carbon::parse($news->published_at)->translatedFormat('d F Y')
                                    : 'Tanggal belum tersedia' }}
                            </span>

                        </div>


                        <!-- Title -->
                        <h3
                            class="font-heading font-bold text-lg text-[#14147c] mb-3 group-hover:text-[#fc6c29] transition-colors line-clamp-2">

                            {{ $news->title }}

                        </h3>


                        <!-- Excerpt -->
                        <p class="text-sm text-[#6e6e80] leading-relaxed line-clamp-3">

                            {{ $news->excerpt ?: 'Informasi lebih lanjut mengenai kegiatan Desa Kepongpongan.' }}

                        </p>


                        <!-- Read More -->
                        <button type="button"
                            class="news-detail-trigger mt-6 pt-4 border-t border-[#e2e1f0] flex items-center justify-between text-sm font-bold text-[#2d3091] hover:text-[#fc6c29] transition-colors text-left"
                            data-title="{{ $news->title }}" data-category="{{ $news->category ?? 'Informasi Desa' }}"
                            data-date="{{ $news->published_at
                                ? \Carbon\Carbon::parse($news->published_at)->translatedFormat('d F Y')
                                : 'Tanggal belum tersedia' }}"
data-image="{{ $news->featured_image ? asset('storage/' . $news->featured_image) : '' }}"
data-media="{{ $news->media->map(fn($media) => [
    'id' => $media->id,
    'type' => $media->type,
    'url' => $media->file_path
        ? asset('storage/' . $media->file_path)
        : $media->video_url,
])->values()->toJson() }}"
data-content="{{ $news->content ?? $news->description ?? $news->excerpt ?? 'Informasi lebih lanjut mengenai kegiatan Desa Kepongpongan.' }}">

                            <span>Baca Selengkapnya</span>

                            <span class="material-symbols-outlined text-[20px]">
                                arrow_forward
                            </span>

                        </button>

                    </div>

                </article>

                @empty

                <!-- Empty State -->
                <div class="col-span-full text-center py-16">

                    <span class="material-symbols-outlined text-5xl text-[#6e6e80]">
                        newspaper
                    </span>

                    <h3 class="font-heading font-bold text-xl text-[#14147c] mt-4">
                        Belum Ada Berita
                    </h3>

                    <p class="text-sm text-[#6e6e80] mt-2">
                        Belum ada berita yang tersedia saat ini.
                    </p>

                </div>

                @endforelse

            </div>
                        <!-- News Pagination -->
            @if ($newsItems->hasPages())

                <div class="flex items-center justify-center gap-3 mt-12">

                    {{-- Previous Page --}}
                    @if ($newsItems->onFirstPage())

                        <span
                            class="w-10 h-10 flex items-center justify-center rounded-xl
                            bg-[#f0eef8] text-[#b8b6c9] cursor-not-allowed">

                            <span class="material-symbols-outlined text-xl">
                                chevron_left
                            </span>

                        </span>

                    @else

                        <a href="{{ $newsItems->previousPageUrl() }}"
                            class="w-10 h-10 flex items-center justify-center rounded-xl
                            bg-white border border-[#e2e1f0] text-[#14147c]
                            hover:bg-[#e1e0ff] transition-colors"
                            aria-label="Halaman sebelumnya">

                            <span class="material-symbols-outlined text-xl">
                                chevron_left
                            </span>

                        </a>

                    @endif


                    {{-- Page Counter --}}
                    <span class="text-sm font-bold text-[#14147c] min-w-[55px] text-center">

                        {{ $newsItems->currentPage() }}
                        /
                        {{ $newsItems->lastPage() }}

                    </span>


                    {{-- Next Page --}}
                    @if ($newsItems->hasMorePages())

                        <a href="{{ $newsItems->nextPageUrl() }}"
                            class="w-10 h-10 flex items-center justify-center rounded-xl
                            bg-white border border-[#e2e1f0] text-[#14147c]
                            hover:bg-[#e1e0ff] transition-colors"
                            aria-label="Halaman berikutnya">

                            <span class="material-symbols-outlined text-xl">
                                chevron_right
                            </span>

                        </a>

                    @else

                        <span
                            class="w-10 h-10 flex items-center justify-center rounded-xl
                            bg-[#f0eef8] text-[#b8b6c9] cursor-not-allowed">

                            <span class="material-symbols-outlined text-xl">
                                chevron_right
                            </span>

                        </span>

                    @endif

                </div>

            @endif
        </div>

    </section>

    \
</main>

\
<!-- ==========================================
&#x20;    3\. NEWS DETAIL MODAL
\=========================================== -->

\<div &#x20; id="news-detail-modal" &#x20;
    class="fixed inset-0 z-[9999] hidden items-center justify-center p-4 sm\:p-6 bg-slate-900/35 backdrop-blur-md opacity-0 transition-opacity duration-200"
    &#x20; role="dialog" &#x20; aria-modal="true" &#x20; aria-labelledby="modal-news-title" \>

    <!-- Modal Card -->
    <article id="news-modal-card"
        class="max-w-2xl w-full rounded-2xl shadow-2xl border border-[#e2e1f0] overflow-hidden bg-white flex flex-col max-h-[92vh] scale-95 transition-transform duration-200">

        <!-- Modal Header -->
        <header class="flex items-center justify-between px-6 py-4 bg-white border-b border-[#e2e1f0] shrink-0">

            <div class="flex items-center gap-3">

                <div class="w-9 h-9 rounded-xl bg-[#e1e0ff] text-[#14147c] flex items-center justify-center shrink-0">

                    <span class="material-symbols-outlined text-[20px]">
                        newspaper
                    </span>

                </div>

                <h2 class="font-heading font-bold text-base sm:text-lg text-[#14147c] tracking-tight">
                    Detail Berita
                </h2>

            </div>


            <!-- Close Button -->
            <button type="button" id="close-modal-icon-btn" aria-label="Tutup modal"
                class="w-9 h-9 rounded-full flex items-center justify-center text-[#6e6e80] hover:text-[#14147c] hover:bg-[#f4f2ff] transition-colors">

                <span class="material-symbols-outlined text-[20px]">
                    close
                </span>

            </button>

        </header>


        <!-- Scrollable Content -->
        <div class="overflow-y-auto flex-1">

<!-- News Media Gallery -->
<div id="modal-image-container"
    class="relative aspect-video w-full bg-[#f4f2ff] overflow-hidden">

    <!-- Image -->
    <img id="modal-news-image"
        src=""
        alt=""
        class="w-full h-full object-cover hidden">

    <!-- Uploaded Video -->
    <video id="modal-news-video"
        class="w-full h-full object-cover hidden"
        autoplay muted loop playsinline>
    </video>

    <!-- External Video -->
    <iframe id="modal-news-iframe"
        class="w-full h-full hidden"
        src=""
        frameborder="0"
        allow="autoplay; encrypted-media; picture-in-picture"
        allowfullscreen>
    </iframe>

    <!-- Image Fallback -->
    <div id="modal-image-placeholder"
        class="w-full h-full flex items-center justify-center">

        <span class="material-symbols-outlined text-6xl text-[#6e6e80]">
            newspaper
        </span>
    </div>

    <!-- Previous Button -->
    <button type="button" id="news-media-prev"
        class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/5 text-[#14147c] shadow-lg flex items-center justify-center hover:bg-white transition-colors z-20 hidden">

        <span class="material-symbols-outlined">chevron_left</span>
    </button>

    <!-- Next Button -->
    <button type="button" id="news-media-next"
        class="absolute right-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/5 text-[#14147c] shadow-lg flex items-center justify-center hover:bg-white transition-colors z-20 hidden">

        <span class="material-symbols-outlined">chevron_right</span>
    </button>

    <!-- Media Counter -->
    <div id="news-media-counter"
        class="absolute top-4 right-4 px-3 py-1.5 rounded-full bg-black/5 text-white text-xs font-bold z-20 hidden">
        1 / 1
    </div>

    <!-- Image Gradient -->
    <div
        class="absolute inset-0 bg-gradient-to-t from-[#14147c]/55 via-transparent to-transparent pointer-events-none">
    </div>

    <!-- Category -->
    <span id="modal-news-category"
        class="absolute bottom-4 left-6 inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#fc6c29] text-white font-heading font-bold text-xs tracking-wide shadow-md z-20">
        Informasi Desa
    </span>

</div>


            <!-- Article Body -->
            <div class="p-6 sm:p-8">

                <!-- Metadata -->
                <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-xs sm:text-sm text-[#6e6e80] mb-3">

                    <span class="inline-flex items-center gap-1.5">

                        <span class="material-symbols-outlined text-[16px] text-[#2d3091]">
                            calendar_today
                        </span>

                        <span id="modal-news-date">
                            -
                        </span>

                    </span>


                </div>


                <!-- Article Title -->
                <h1 id="modal-news-title"
                    class="font-heading font-extrabold text-2xl sm:text-3xl text-[#14147c] leading-snug mb-4">
                    Judul Berita
                </h1>


                <!-- Divider -->
                <div class="h-px w-full bg-[#e2e1f0] mb-5"></div>


                <!-- Article Description -->
                <div id="modal-news-content"
                    class="text-[#464652] text-sm sm:text-base leading-relaxed whitespace-pre-line break-words">
                </div>

            </div>

        </div>



    </article>

</div>

<!-- ==========================================      4. NEWS MODAL INTERACTIVITY =========================================== -->

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('news-detail-modal');
    const modalCard = document.getElementById('news-modal-card');

    const closeIconBtn = document.getElementById('close-modal-icon-btn');
    const closeFooterBtn = document.getElementById('close-modal-footer-btn');

    const modalTitle = document.getElementById('modal-news-title');
    const modalCategory = document.getElementById('modal-news-category');
    const modalDate = document.getElementById('modal-news-date');
    const modalContent = document.getElementById('modal-news-content');

    const modalImage = document.getElementById('modal-news-image');
    const modalVideo = document.getElementById('modal-news-video');
    const modalIframe = document.getElementById('modal-news-iframe');
    const modalPlaceholder = document.getElementById('modal-image-placeholder');

    const prevBtn = document.getElementById('news-media-prev');
    const nextBtn = document.getElementById('news-media-next');
    const counter = document.getElementById('news-media-counter');

    const openButtons = document.querySelectorAll('.news-detail-trigger');

    let currentMedia = [];
    let currentIndex = 0;

    function hideAllMedia() {
        modalImage.classList.add('hidden');
        modalVideo.classList.add('hidden');
        modalIframe.classList.add('hidden');
        modalPlaceholder.classList.add('hidden');

        modalVideo.pause();
        modalVideo.removeAttribute('src');
        modalVideo.load();

        modalIframe.src = '';
        modalImage.removeAttribute('src');
    }

    function getEmbedUrl(url) {
        try {
            const parsed = new URL(url);
            const host = parsed.hostname.replace('www.', '');

            if (host === 'youtube.com' || host === 'm.youtube.com') {
                const id = parsed.searchParams.get('v');

                if (id) {
                    return `https://www.youtube.com/embed/${id}?autoplay=1&mute=1&loop=1&playlist=${id}`;
                }

                if (parsed.pathname.startsWith('/embed/')) {
                    return `${url}${url.includes('?') ? '&' : '?'}autoplay=1&mute=1`;
                }
            }

            if (host === 'youtu.be') {
                const id = parsed.pathname.substring(1);

                return `https://www.youtube.com/embed/${id}?autoplay=1&mute=1&loop=1&playlist=${id}`;
            }

            if (host === 'vimeo.com') {
                const id = parsed.pathname.split('/').filter(Boolean).pop();

                return `https://player.vimeo.com/video/${id}?autoplay=1&muted=1&loop=1`;
            }

        } catch (error) {
            return '';
        }

        return '';
    }
// ==========================================
// NEWS CARD MINI GALLERIES
// ==========================================

document.querySelectorAll('.news-card-gallery').forEach(gallery => {

    let media = [];

    try {
        media = JSON.parse(gallery.dataset.cardMedia || '[]');
    } catch (error) {
        media = [];
    }

    // Fallback to featured image if gallery is empty.
    if (!media.length && gallery.dataset.fallbackImage) {
        media = [{
            type: 'image',
            url: gallery.dataset.fallbackImage
        }];
    }

    const image = gallery.querySelector('.card-gallery-image');
    const video = gallery.querySelector('.card-gallery-video');
    const iframe = gallery.querySelector('.card-gallery-iframe');
    const placeholder = gallery.querySelector('.card-gallery-placeholder');

    const prev = gallery.querySelector('.card-gallery-prev');
    const next = gallery.querySelector('.card-gallery-next');
    const counter = gallery.querySelector('.card-gallery-counter');

    let index = 0;

    function displayCardMedia(position) {

        if (!media.length) return;

        index = (position + media.length) % media.length;

        const item = media[index];
        const url = item.url || '';

        image.classList.add('hidden');
        video.classList.add('hidden');
        iframe.classList.add('hidden');
        placeholder.classList.add('hidden');

        video.pause();
        video.removeAttribute('src');
        video.load();

        iframe.src = '';
        image.removeAttribute('src');

        if (item.type === 'video') {

            const embedUrl = getEmbedUrl(url);

            if (embedUrl) {
                iframe.src = embedUrl;
                iframe.classList.remove('hidden');

            } else if (/\.(mp4|webm|mov|avi)(\?.*)?$/i.test(url)) {

                video.src = url;
                video.classList.remove('hidden');
                video.play().catch(() => {});

            } else {
                placeholder.classList.remove('hidden');
            }

        } else if (url) {

            image.src = url;
            image.classList.remove('hidden');

        } else {
            placeholder.classList.remove('hidden');
        }

        const multiple = media.length > 1;

        prev.classList.toggle('hidden', !multiple);
        next.classList.toggle('hidden', !multiple);
        counter.classList.toggle('hidden', !multiple);

        // Restore flex when the arrows are visible.
        if (multiple) {
            prev.classList.add('flex');
            next.classList.add('flex');
        }

        counter.textContent = `${index + 1} / ${media.length}`;
    }

    prev.addEventListener('click', event => {
        event.stopPropagation();
        displayCardMedia(index - 1);
    });

    next.addEventListener('click', event => {
        event.stopPropagation();
        displayCardMedia(index + 1);
    });

    // Prevent clicking the media itself from opening the detail overlay.
    gallery.querySelectorAll('button').forEach(button => {
        button.addEventListener('click', event => event.stopPropagation());
    });

    displayCardMedia(0);
});
    function showMedia(index) {
        if (!currentMedia.length) {
            hideAllMedia();
            modalPlaceholder.classList.remove('hidden');
            return;
        }

        currentIndex = (index + currentMedia.length) % currentMedia.length;

        const item = currentMedia[currentIndex];
        const url = item.url || '';

        hideAllMedia();

        if (item.type === 'video') {
            const embedUrl = getEmbedUrl(url);

            if (embedUrl) {
                modalIframe.src = embedUrl;
                modalIframe.classList.remove('hidden');
            } else if (/\.(mp4|webm|mov|avi)(\?.*)?$/i.test(url)) {
                modalVideo.src = url;
                modalVideo.classList.remove('hidden');
                modalVideo.play().catch(() => {});
            } else {
                modalPlaceholder.classList.remove('hidden');
            }
        } else if (url) {
            modalImage.src = url;
            modalImage.alt = modalTitle.textContent;
            modalImage.classList.remove('hidden');
        } else {
            modalPlaceholder.classList.remove('hidden');
        }

        const hasMultiple = currentMedia.length > 1;

        prevBtn.classList.toggle('hidden', !hasMultiple);
        nextBtn.classList.toggle('hidden', !hasMultiple);
        counter.classList.toggle('hidden', !hasMultiple);

        counter.textContent = `${currentIndex + 1} / ${currentMedia.length}`;
    }

    function openModal(button) {
        modalTitle.textContent = button.dataset.title || '';
        modalCategory.textContent = button.dataset.category || 'Informasi Desa';
        modalDate.textContent = button.dataset.date || '-';
        modalContent.textContent = button.dataset.content || '';

        try {
            currentMedia = JSON.parse(button.dataset.media || '[]');
        } catch (error) {
            currentMedia = [];
        }

        // Fallback for older news without gallery records.
        if (!currentMedia.length && button.dataset.image) {
            currentMedia = [{
                type: 'image',
                url: button.dataset.image
            }];
        }

        showMedia(0);

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';

        requestAnimationFrame(() => {
            modal.classList.remove('opacity-0');
            modalCard.classList.remove('scale-95');
        });
    }

    function closeModal() {
        modal.classList.add('opacity-0');
        modalCard.classList.add('scale-95');

        hideAllMedia();

        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
        }, 200);
    }

// Open modal from the Read More button.
openButtons.forEach(button => {
    button.addEventListener('click', function (event) {
        event.stopPropagation();
        openModal(this);
    });
});

// Make the entire news card clickable.
document.querySelectorAll('.news-card').forEach(card => {
    const trigger = card.querySelector('.news-detail-trigger');

    card.addEventListener('click', function (event) {
        if (event.target.closest('.news-detail-trigger')) return;

        if (trigger) {
            openModal(trigger);
        }
    });

    card.addEventListener('keydown', function (event) {
        if (event.target !== card) return;

        if (event.key === 'Enter' || event.key === ' ') {
            event.preventDefault();

            if (trigger) {
                openModal(trigger);
            }
        }
    });
});

    prevBtn.addEventListener('click', function () {
        showMedia(currentIndex - 1);
    });

    nextBtn.addEventListener('click', function () {
        showMedia(currentIndex + 1);
    });

    closeIconBtn.addEventListener('click', closeModal);
    if (closeFooterBtn) {
    closeFooterBtn.addEventListener('click', closeModal);
}

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (modal.classList.contains('hidden')) return;

        if (event.key === 'Escape') {
            closeModal();
        }

        if (event.key === 'ArrowRight') {
            showMedia(currentIndex + 1);
        }

        if (event.key === 'ArrowLeft') {
            showMedia(currentIndex - 1);
        }
    });
});
</script>