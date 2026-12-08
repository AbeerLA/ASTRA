<header id="main-header"
    class="fixed top-0 left-0 right-0 z-50 bg-[#151747] border-b border-white/10 shadow-sm"> 

        <div class="h-20 max-w-[1440px] mx-auto px-margin-mobile lg:px-margin flex items-center justify-between gap-gutter">
            <div class="flex items-center gap-2.5 shrink-0">
<a href="{{ url('/') }}"
   onclick="if (window.location.pathname === '{{ parse_url(url('/'), PHP_URL_PATH) }}' || window.location.pathname === '/') { window.scrollTo({ top: 0, behavior: 'smooth' }); return false; }"
   class="inline-flex items-center group cursor-pointer transition-transform duration-300 ease-out hover:scale-105 active:scale-95">

    <img alt="LOGO SERA"
        class="h-7 w-auto object-contain shrink-0 transition-all duration-300 ease-out group-hover:drop-shadow-[0_0_6px_rgba(241,100,33,0.35)]"
        src="{{ !empty($siteSettings['header_logo']) && \Illuminate\Support\Facades\Storage::disk('public')->exists($siteSettings['header_logo'])
            ? asset('storage/' . $siteSettings['header_logo'])
            : asset('images/LOGO-SERA.png') }}">
</a>
                <div class="flex flex-col justify-center gap-0.5">
                    <span class="font-extrabold text-white text-[15px] tracking-tight leading-tight">
                        Desa Sejahtera Astra
                    </span>

                    <span class="text-[11px] text-white/80 font-medium leading-tight">
                        Kepongpongan
                    </span>
                </div>
            </div>
            <nav class="hidden xl:flex items-center gap-1"
                data-active-classes="bg-white/15 text-white font-bold rounded-lg shadow-sm">

                <a aria-current="page"
                    class="px-3 py-2 transition-colors bg-white/15 text-white font-bold rounded-lg shadow-sm"
                    data-path="beranda" href="{{ route('home') }}">Beranda</a>

                <a class="font-label-lg text-label-lg text-white/90 px-3 py-2 rounded-lg hover:bg-white/15 hover:text-white transition-colors"
                    data-path="profil-desa" href="{{ route('village-profile') }}">Profil </a>

                <a class="font-label-lg text-label-lg text-white/90 px-3 py-2 rounded-lg hover:bg-white/15 hover:text-white transition-colors"
                    data-path="wisata-kampung" href="{{ route('village-tourism') }}">Progam</a>

                <a class="font-label-lg text-label-lg text-white/90 px-3 py-2 rounded-lg hover:bg-white/15 hover:text-white transition-colors"
                    data-path="program-desa" href="{{ route('village-programs') }}">Wisata</a>

                <a class="font-label-lg text-label-lg text-white/90 px-3 py-2 rounded-lg hover:bg-white/15 hover:text-white transition-colors"
                    data-path="berita" href="{{ route('news.index') }}">Berita</a>

                <a class="font-label-lg text-label-lg text-white/90 px-3 py-2 rounded-lg hover:bg-white/15 hover:text-white transition-colors"
                    data-path="kontak" href="{{ route('contact') }}">Kontak</a>
            </nav>
            <div class="flex items-center gap-space-sm sm:gap-space-md shrink-0"></div>
        </div>
    </header>
