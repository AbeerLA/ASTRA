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
                    {{ $newsItems->count() }} berita tersedia
                </p>

            </div>


            <!-- News Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter">

                @forelse ($newsItems as $news)

                <article
                    class="bg-white rounded-2xl overflow-hidden border border-[#e2e1f0] shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col group">

                    <!-- Featured Image -->
                    <div class="h-56 relative overflow-hidden bg-[#f4f2ff]">

                        @if ($news->featured_image)

                        <img src="{{ asset('storage/' . $news->featured_image) }}" alt="{{ $news->title }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">

                        @else

                        <div class="w-full h-full flex items-center justify-center">

                            <span class="material-symbols-outlined text-5xl text-[#6e6e80]">
                                newspaper
                            </span>

                        </div>

                        @endif


                        <!-- Category Badge -->
                        @if ($news->category)

                        <div class="absolute top-4 left-4">

                            <span
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#fc6c29] text-white text-xs font-bold shadow-md">

                                <span class="material-symbols-outlined text-[14px]">
                                    sell
                                </span>

                                {{ $news->category }}

                            </span>

                        </div>

                        @endif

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

        </div>

    </section>

    \
</main>

\
<!-- ==========================================
&#x20;    3\. NEWS DETAIL MODAL
\=========================================== -->

\<div &#x20; id="news-detail-modal" &#x20;
    class="fixed inset-0 z-[9999] hidden items-center justify-center p-4 sm\:p-6 bg-[#14147c]/45 backdrop-blur-md opacity-0 transition-opacity duration-200"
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

            <!-- Hero Image -->
            <div id="modal-image-container" class="relative aspect-video w-full bg-[#f4f2ff] overflow-hidden">

                <img id="modal-news-image" src="" alt="" class="w-full h-full object-cover hidden">

                <!-- Image Fallback -->
                <div id="modal-image-placeholder" class="w-full h-full flex items-center justify-center">

                    <span class="material-symbols-outlined text-6xl text-[#6e6e80]">
                        newspaper
                    </span>

                </div>

                <!-- Image Gradient -->
                <div
                    class="absolute inset-0 bg-gradient-to-t from-[#14147c]/55 via-transparent to-transparent pointer-events-none">
                </div>

                <!-- Category -->
                <span id="modal-news-category"
                    class="absolute bottom-4 left-6 inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#fc6c29] text-white font-heading font-bold text-xs tracking-wide shadow-md">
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


        <!-- Modal Footer -->
        <footer class="bg-[#f4f2ff]/60 border-t border-[#e2e1f0] px-6 py-4 flex items-center justify-end shrink-0">

            <button type="button" id="close-modal-footer-btn"
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#14147c] text-white text-sm font-bold hover:bg-[#2d3091] transition-colors shadow-sm">

                <span class="material-symbols-outlined text-[18px]">
                    close
                </span>

                Tutup Berita

            </button>

        </footer>

    </article>

</div>

<!-- ==========================================      4. NEWS MODAL INTERACTIVITY =========================================== -->

<script>
document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('news-detail-modal');
            const modalCard = document.getElementById('news-modal-card');
            const closeIconBtn = document.getElementById('close-modal-icon-btn');
            const closeFooterBtn = document.getElementById('close-modal-footer-btn');
            const modalTitle = document.getElementById('modal-news-title');
            const modalCategory = document.getElementById('modal-news-category');
            const modalDate = document.getElementById('modal-news-date');
            const modalImage = document.getElementById('modal-news-image');
            const modalImagePlaceholder = document.getElementById('modal-image-placeholder');
            const modalContent = document.getElementById('modal-news-content');
            const openButtons = document.querySelectorAll(
            '.news-detail-trigger'); // ==========================================     // OPEN MODAL     // ==========================================      function openModal(button) {          // Get data from selected news card         const title = button.dataset.title;         const category = button.dataset.category;         const date = button.dataset.date;         const image = button.dataset.image;         const content = button.dataset.content;          // Populate modal content         modalTitle.textContent = title;         modalCategory.textContent = category;         modalDate.textContent = date;         modalContent.textContent = content;          // Populate featured image         if (image) {              modalImage.src = image;             modalImage.alt = title;              modalImage.classList.remove('hidden');             modalImagePlaceholder.classList.add('hidden');          } else {              modalImage.removeAttribute('src');             modalImage.classList.add('hidden');             modalImagePlaceholder.classList.remove('hidden');          }          // Display modal         modal.classList.remove('hidden');         modal.classList.add('flex');          document.body.style.overflow = 'hidden';          // Trigger opening animation         requestAnimationFrame(() => {              modal.classList.remove('opacity-0');             modalCard.classList.remove('scale-95');          });      }       // ==========================================     // CLOSE MODAL     // ==========================================      function closeModal() {          modal.classList.add('opacity-0');         modalCard.classList.add('scale-95');          setTimeout(() => {              modal.classList.add('hidden');             modal.classList.remove('flex');              document.body.style.overflow = '';          }, 200);      }       // ==========================================     // NEWS CARD CLICK EVENTS     // ==========================================      openButtons.forEach(button => {          button.addEventListener('click', function () {              openModal(this);          });      });       // ==========================================     // CLOSE BUTTON EVENTS     // ==========================================      closeIconBtn.addEventListener('click', closeModal);      closeFooterBtn.addEventListener('click', closeModal);       // ==========================================     // CLOSE WHEN CLICKING OUTSIDE MODAL     // ==========================================      modal.addEventListener('click', function (event) {          if (event.target === modal) {              closeModal();          }      });       // ==========================================     // CLOSE WITH ESCAPE KEY     // ==========================================      document.addEventListener('keydown', function (event) {          if (             event.key === 'Escape' &&             !modal.classList.contains('hidden')         ) {              closeModal();          }      });  }); \
</script>

@endsection