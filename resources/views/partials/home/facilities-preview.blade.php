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
                    // Resolve facility image URL
                    $imageUrl = $facility->image_path
                        ? (
                            \Illuminate\Support\Str::startsWith(
                                $facility->image_path,
                                ['http://', 'https://']
                            )
                                ? $facility->image_path
                                : asset('storage/' . $facility->image_path)
                        )
                        : 'https://placehold.co/600x400?text=Facility';
                @endphp


                <!-- FACILITY CARD -->
                <div class="w-full min-w-0 bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 flex flex-col group">

                    <!-- CARD IMAGE -->
                    <div class="h-44 w-full relative overflow-hidden shrink-0">

                        <img
                            src="{{ $imageUrl }}"
                            alt="{{ $facility->name }}"
                            loading="lazy"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                        >

                        <!-- CATEGORY BADGE -->
                        <div class="absolute top-3 left-3">

                            <span class="px-2.5 py-1 rounded-full bg-surface-container-lowest/90 backdrop-blur-sm text-primary font-label-sm font-semibold">
                                {{ $facility->category ?? 'Facility' }}
                            </span>

                        </div>


                        <!-- STATUS BADGE -->
                        <div class="absolute top-3 right-3">

                            <span class="inline-flex items-center gap-2 px-2 py-1 rounded-full bg-surface-container-lowest/90 text-primary font-label-sm">

                                <span class="w-2 h-2 rounded-full bg-secondary-container"></span>

                                Aktif

                            </span>

                        </div>

                    </div>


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
                                {{ $facility->description }}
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