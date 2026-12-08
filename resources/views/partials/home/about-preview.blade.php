<!-- 2. DEDICATED ABOUT SECTION -->
<section class="w-full bg-[#FAFCFB] py-16 lg:py-24 border-b border-surface-variant/50" id="tentang-desa">
    <div class="max-w-[1440px] mx-auto px-margin-mobile lg:px-margin">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">

            <!-- Left Column: Featured Community Image -->
            <div class="lg:col-span-5 relative">
                <div
                    class="relative rounded-2xl overflow-hidden shadow-lg border border-surface-variant bg-surface-container-lowest">

                    <img
                        alt="Kebersamaan Warga dan Pengrajin Batik Balai Desa Kepongpongan Cirebon"
                        class="w-full h-[420px] sm:h-[480px] object-cover"
                        src="{{ $aboutSection?->image_path
                            ? asset('storage/' . $aboutSection->image_path)
                            : 'https://lh3.googleusercontent.com/aida-public/AB6AXuAJWzkm1ux4cEhnVNvBMX2jTbEtCaY0IZiqZHUlO-QvNqS_NchrRPCUcJ7CuQc7hjrkVdQEobviPstR5JuesXMOF7ARcw2DQcFB5gtP3vo6ML2RIChn9hOjp-vSWv7gIWNQAcr9cUfrRQxm-Wyo1g2Qvcsiz_pzQ3wNbdAgg9IHO480vszcwOcG_K3D-SOxD_cQxzF2G0WbCS_oXf1J_PEh_SAC8vMc9GoXg9gkQQ4' }}">

                    <div
                        class="absolute inset-0 bg-gradient-to-t from-primary/70 via-transparent to-transparent">
                    </div>

                    <!-- Top Badge -->
                    <div class="absolute top-4 left-4">
                        <span
                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#fc6c29] text-white font-label-sm text-label-sm font-bold shadow-md">
                            <span class="material-symbols-outlined text-[15px]">verified</span>
                            <span>{{ $aboutSection?->badge_text ?: 'Kemitraan Strategis Astra' }}</span>
                        </span>
                    </div>

                </div>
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