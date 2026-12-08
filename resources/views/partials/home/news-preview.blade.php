<!-- ==========================================
     6. BERITA & AGENDA WARGA TERKINI
=========================================== -->

<section id="berita" class="max-w-[1440px] mx-auto px-margin-mobile lg:px-margin py-16 w-full">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-8">

        <div>
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary-fixed text-primary font-label-sm text-label-sm mb-2">
                <span class="material-symbols-outlined text-[14px]">newspaper</span>
                <span>Transparansi Informasi Desa</span>
            </div>

            <h2 class="font-headline-lg text-headline-lg text-primary">
                Kabar &amp; Agenda Kepongpongan
            </h2>
        </div>

        <!-- Lihat Semua -->
        <a class="inline-flex items-center gap-2 px-5 py-3 rounded-lg bg-primary text-white font-label-md text-label-md font-bold hover:bg-primary-container transition-all shadow-sm group"
            href="{{ route('news.index') }}">

            <span>Lihat Semua</span>

            <span class="material-symbols-outlined text-[18px] transition-transform group-hover:translate-x-1">
                arrow_forward
            </span>

        </a>

    </div>


    <!-- ==========================================
         NEWS GRID
    =========================================== -->

    <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">

        @forelse ($newsItems as $news)

            <article
                class="news-clickable-card bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all flex flex-col group cursor-pointer"
                role="button"
                tabindex="0"

                data-news="{{ json_encode([
                    'title' => $news->title,
                    'category' => $news->category,
                    'date' => $news->published_at
                        ? \Carbon\Carbon::parse($news->published_at)->translatedFormat('d M Y')
                        : '',
                    'image' => $news->featured_image
                        ? asset('storage/' . $news->featured_image)
                        : '',
                    'content' => $news->content,
                ]) }}"
            >

                <!-- IMAGE -->
                <div class="h-48 relative overflow-hidden">

                    @if ($news->featured_image)

                        <img
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                            src="{{ asset('storage/' . $news->featured_image) }}"
                            alt="{{ $news->title }}"
                        >

                    @else

                        <div class="w-full h-full bg-surface-container flex items-center justify-center">

                            <span class="material-symbols-outlined text-5xl text-on-surface-variant">
                                newspaper
                            </span>

                        </div>

                    @endif


                    <!-- CATEGORY -->
                    @if ($news->category)

                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded bg-secondary-container text-on-secondary font-label-sm text-label-sm font-semibold">

                            {{ $news->category }}

                        </span>

                    @endif

                </div>


                <!-- CARD CONTENT -->
                <div class="p-5 flex-1 flex flex-col justify-between">

                    <div>

                        <!-- DATE -->
                        <div class="flex items-center gap-3 font-body-sm text-body-sm text-on-surface-variant mb-2">

                            <span>
                                {{ $news->published_at ? \Carbon\Carbon::parse($news->published_at)->translatedFormat('d M Y') : '' }}
                            </span>

                        </div>


                        <!-- TITLE -->
                        <h3 class="font-headline-sm text-headline-sm text-primary mb-2 group-hover:text-secondary transition-colors line-clamp-2">

                            {{ $news->title }}

                        </h3>


                        <!-- SHORT DESCRIPTION -->
                        <p class="font-body-md text-body-md text-on-surface-variant line-clamp-2 mb-4">

                            {{ $news->excerpt }}

                        </p>

                    </div>

                </div>

            </article>

        @empty

            <div class="col-span-full text-center py-10">

                <p class="text-on-surface-variant">
                    Belum ada berita yang tersedia.
                </p>

            </div>

        @endforelse

    </div>

</section>


<!-- ==========================================
     NEWS DETAIL MODAL
=========================================== -->

<div id="newsDetailModal"
    class="fixed inset-0 z-[9999] hidden items-center justify-center p-4 sm:p-6"
    aria-hidden="true">

    <!-- BACKDROP -->
    <div id="newsModalBackdrop"
        class="absolute inset-0 bg-slate-950/60 backdrop-blur-sm">
    </div>


    <!-- MODAL CONTAINER -->
    <div id="newsModalContent"
        class="relative bg-white w-full max-w-3xl max-h-[90vh] rounded-2xl shadow-2xl overflow-hidden flex flex-col opacity-0 scale-95 transition-all duration-300">

        <!-- MODAL HEADER -->
        <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100 shrink-0">

            <div class="flex items-center gap-2">

                <span class="material-symbols-outlined text-primary">
                    newspaper
                </span>

                <span class="font-bold text-primary">
                    Detail Berita
                </span>

            </div>


            <!-- CLOSE BUTTON -->
            <button type="button"
                id="closeNewsModal"
                class="w-9 h-9 flex items-center justify-center rounded-full hover:bg-slate-100 text-slate-500 hover:text-primary transition-colors"
                aria-label="Tutup berita">

                <span class="material-symbols-outlined">
                    close
                </span>

            </button>

        </div>


        <!-- MODAL BODY -->
        <div class="overflow-y-auto">

            <!-- FEATURED IMAGE -->
            <div id="newsModalImageContainer"
                class="w-full h-56 sm:h-80 bg-slate-100 relative">

                <img id="newsModalImage"
                    src=""
                    alt=""
                    class="w-full h-full object-cover hidden">

                <div id="newsModalImagePlaceholder"
                    class="w-full h-full flex items-center justify-center">

                    <span class="material-symbols-outlined text-6xl text-slate-300">
                        newspaper
                    </span>

                </div>

            </div>


            <!-- ARTICLE CONTENT -->
            <div class="p-5 sm:p-8">

                <!-- CATEGORY + DATE -->
                <div class="flex flex-wrap items-center gap-3 mb-4">

                    <span id="newsModalCategory"
                        class="hidden px-3 py-1 rounded-md bg-orange-100 text-orange-600 text-xs font-bold">
                    </span>

                    <span id="newsModalDate"
                        class="text-sm text-slate-500">
                    </span>

                </div>


                <!-- TITLE -->
                <h2 id="newsModalTitle"
                    class="text-2xl sm:text-3xl font-bold text-primary leading-tight mb-6">
                </h2>


                <!-- FULL DESCRIPTION -->
                <div class="border-t border-slate-100 pt-6">

                    <div id="newsModalDescription"
                        class="text-slate-600 text-sm sm:text-base leading-8 whitespace-pre-line break-words">
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


<!-- ==========================================
     NEWS MODAL JAVASCRIPT
=========================================== -->

@push('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const modal = document.getElementById('newsDetailModal');
    const modalContent = document.getElementById('newsModalContent');

    const backdrop = document.getElementById('newsModalBackdrop');
    const closeButton = document.getElementById('closeNewsModal');

    const modalImage = document.getElementById('newsModalImage');
    const imagePlaceholder = document.getElementById('newsModalImagePlaceholder');

    const modalCategory = document.getElementById('newsModalCategory');
    const modalDate = document.getElementById('newsModalDate');
    const modalTitle = document.getElementById('newsModalTitle');
    const modalDescription = document.getElementById('newsModalDescription');

    let previouslyFocusedElement = null;


    // ==========================================
    // OPEN NEWS MODAL
    // ==========================================

    function openNewsModal(card) {

        try {

            const news = JSON.parse(card.dataset.news);

            previouslyFocusedElement = card;

            // Populate image
            if (news.image) {

                modalImage.src = news.image;
                modalImage.alt = news.title || 'Gambar berita';

                modalImage.classList.remove('hidden');
                imagePlaceholder.classList.add('hidden');

            } else {

                modalImage.classList.add('hidden');
                imagePlaceholder.classList.remove('hidden');

            }


            // Populate category
            modalCategory.textContent = news.category || '';

            if (news.category) {
                modalCategory.classList.remove('hidden');
            } else {
                modalCategory.classList.add('hidden');
            }


            // Populate date
            modalDate.textContent = news.date || '';


            // Populate title
            modalTitle.textContent = news.title || 'Berita';


            // Populate FULL content
            modalDescription.textContent = news.content || 'Belum ada deskripsi berita.';


            // Display modal
            modal.classList.remove('hidden');
            modal.classList.add('flex');

            modal.setAttribute('aria-hidden', 'false');

            document.body.style.overflow = 'hidden';

            requestAnimationFrame(() => {

                modalContent.classList.remove('opacity-0', 'scale-95');

                modalContent.classList.add('opacity-100', 'scale-100');

            });

            closeButton.focus();

        } catch (error) {

            console.error('Gagal membuka detail berita:', error);

        }

    }


    // ==========================================
    // CLOSE NEWS MODAL
    // ==========================================

    function closeNewsModal() {

        if (modal.classList.contains('hidden')) return;

        modalContent.classList.remove('opacity-100', 'scale-100');

        modalContent.classList.add('opacity-0', 'scale-95');

        modal.setAttribute('aria-hidden', 'true');

        document.body.style.overflow = '';

        setTimeout(() => {

            modal.classList.remove('flex');
            modal.classList.add('hidden');

            if (previouslyFocusedElement) {
                previouslyFocusedElement.focus();
            }

        }, 300);

    }


    // ==========================================
    // CLICK NEWS CARD
    // ==========================================

    document.querySelectorAll('.news-clickable-card').forEach(card => {

        card.addEventListener('click', function () {

            openNewsModal(this);

        });


        // Keyboard accessibility
        card.addEventListener('keydown', function (event) {

            if (event.key === 'Enter' || event.key === ' ') {

                event.preventDefault();

                openNewsModal(this);

            }

        });

    });


    // ==========================================
    // CLOSE BUTTON
    // ==========================================

    closeButton.addEventListener('click', closeNewsModal);


    // ==========================================
    // CLICK OUTSIDE MODAL
    // ==========================================

    backdrop.addEventListener('click', closeNewsModal);


    // ==========================================
    // ESCAPE KEY
    // ==========================================

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {

            closeNewsModal();

        }

    });

});
</script>

@endpush