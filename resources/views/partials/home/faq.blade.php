
<section class="w-full bg-[#FAFCFB] py-16 md:py-20 border-t border-surface-variant/40" id="faq">

    <div class="max-w-[1440px] mx-auto px-margin-mobile lg:px-margin">

        <!-- Section Heading -->
        <div class="text-center max-w-2xl mx-auto mb-10">

            <h2 class="text-2xl md:text-3xl lg:text-4xl font-headline-lg font-bold text-primary mb-3">
                Tanya Jawab Seputar Layanan Desa
            </h2>

            <p class="font-body-md text-body-md text-on-surface-variant text-sm md:text-base leading-relaxed">
                Jawaban resmi atas pertanyaan yang paling sering diajukan warga mengenai prosedur administrasi dan fasilitas desa.
            </p>

        </div>


        <!-- FAQ Accordion -->
        <div class="max-w-3xl mx-auto flex flex-col gap-4">

            @forelse ($faqs as $faq)

                <details class="group bg-surface-container-lowest rounded-xl border border-surface-variant/70 shadow-sm transition-all">

                    <!-- Question -->
                    <summary class="flex justify-between items-center py-4 px-6 md:py-5 md:px-7 cursor-pointer list-none font-semibold text-on-surface hover:text-primary transition-colors text-base md:text-lg select-none">

                        <span class="pr-4">
                            {{ $faq->question }}
                        </span>

                        <span class="material-symbols-outlined text-[24px] text-primary shrink-0 transition-transform duration-200 group-open:rotate-180">
                            expand_more
                        </span>

                    </summary>


                    <!-- Answer -->
                    <div class="px-6 pb-5 pt-4 text-on-surface-variant text-body-md text-sm md:text-base leading-relaxed border-t border-surface-variant/30">

                        {{ $faq->answer }}

                    </div>

                </details>

            @empty

                <div class="text-center py-10">

                    <span class="material-symbols-outlined text-5xl text-outline">
                        help_outline
                    </span>

                    <p class="text-on-surface-variant mt-3">
                        Belum ada pertanyaan yang tersedia.
                    </p>

                </div>

            @endforelse

        </div>

    </div>

</section>
