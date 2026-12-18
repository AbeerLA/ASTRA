<footer id="footer"
    class="w-full bg-surface-container-lowest border-t border-surface-variant/80 pt-space-xl pb-space-lg">

    <div class="max-w-[1440px] mx-auto px-margin-mobile lg:px-margin">

        <!-- ================= FOOTER MAIN CONTENT ================= -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-gutter pb-space-xl">

            <!-- ================= BRAND INFORMATION ================= -->
            <div class="lg:col-span-2 flex flex-col gap-space-md">

                <!-- Main Footer Logo (DATABASE CONNECTED - UNCHANGED) -->
                <div class="flex items-center gap-space-md font-title-md text-title-md text-primary font-bold">

                    <img alt="Astra Desa Digital Logo" class="h-9 w-auto object-contain" src="{{ !empty($siteSettings['footer_logo']) && \Illuminate\Support\Facades\Storage::disk('public')->exists($siteSettings['footer_logo'])
                            ? asset('storage/' . $siteSettings['footer_logo'])
                            : asset('images/LOGO-SERA-DARK.png') }}">

                    <span>Desa Sejahtera Astra</span>

                </div>

                <!-- Footer Description -->
                <p class="font-body-md text-body-md text-on-surface-variant max-w-md">
                    Inisiatif transformasi digital
                    kolaboratif PT Astra International Tbk bersama Pemerintah Desa Kepongpongan, Kecamatan Talun,
                    Kabupaten Cirebon untuk mewujudkan tata kelola desa modern, pariwisata berdaya saing, dan
                    kemandirian ekonomi masyarakat.
                </p>

<!-- ================= SERA & VILLAGE SOCIAL MEDIA ================= -->
<div class="flex flex-wrap items-center gap-3 pt-space-xs">

    <!-- DESA KEPONGPONGAN INSTAGRAM - SPECIAL -->
    <a href="https://www.instagram.com/dsa_kepongpongan/"
        target="_blank" rel="noopener noreferrer"
        aria-label="Instagram Desa Sejahtera Astra Kepongpongan"
        title="Instagram Desa Kepongpongan"
        class="footer-village-social">

        <span class="material-symbols-outlined text-[21px]">
            home_work
        </span>

        <span class="text-xs font-bold tracking-wide">
            Instagram Desa
        </span>

        <span class="material-symbols-outlined text-[15px]">
            arrow_outward
        </span>
    </a>

</div>
<!-- END SERA SOCIAL MEDIA -->


<!-- ================= SPONSORS & PARTNERS LOGOS ================= -->
<div class="pt-2 flex flex-col gap-2">

    <span class="text-[11px] font-semibold text-on-surface-variant uppercase tracking-wider">
        Didukung &amp; Bermitra Dengan:
    </span>

    <div class="flex flex-wrap items-center gap-3 pt-1">

        <!-- ================= DESA SEJAHTERA ASTRA ================= -->
        <div class="footer-sponsor">

            <img
                src="https://lh3.googleusercontent.com/aida-public/AB6AXuCg5b-AFsaX6-89RAhvgFxrYbfki4OlPS1h5iGpGMzh1-AUHzGXx7ivrgu6kZTG0HN3OJg4s9i0_VPJ7aIzx4RDIS5SjzFXAEEstvRw4i8UZ7dKc_LQ_G5kY_J9Xt9fCtofUKVE9eDv3CUQV6sFtS9x4l0VBZisPKGtktIdxGwGqa8MWEqwj5hk0yrTSP3NvAu4e21ns-PO_Z8dPYM6rymlCAxYIbDYq7olsfzPAcSA_chE8FKP-fUq"
                alt="Desa Sejahtera Astra"
                class="h-7 w-auto object-contain"
            >

            <div class="footer-sponsor-overlay">

                <!-- LinkedIn -->
                <a href="https://www.linkedin.com/company/pt.-astra-international" target="_blank" rel="noopener noreferrer" title="LinkedIn">
                    <svg viewBox="0 0 24 24" fill="currentColor">
                        <path d="M19 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2ZM8.34 18H5.67V9.4h2.67ZM7 8.23a1.55 1.55 0 1 1 0-3.1 1.55 1.55 0 0 1 0 3.1ZM18.34 18h-2.67v-4.18c0-1-.02-2.29-1.4-2.29-1.4 0-1.61 1.09-1.61 2.22V18H10V9.4h2.56v1.17h.04a2.8 2.8 0 0 1 2.52-1.39c2.7 0 3.22 1.78 3.22 4.1Z"/>
                    </svg>
                </a>

                <!-- Website -->
                <a href="https://www.astra.co.id/en/about-astra" target="_blank" rel="noopener noreferrer" title="Website">
                    <span class="material-symbols-outlined">language</span>
                </a>

                <!-- Instagram -->
                <a href="https://www.instagram.com/SATU_indonesia/" target="_blank" rel="noopener noreferrer" title="Instagram">
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="18" height="18" rx="5"/>
                        <circle cx="12" cy="12" r="4"/>
                        <circle cx="17.5" cy="6.5" r="0.8" fill="currentColor"/>
                    </svg>
                </a>

            </div>
        </div>


        <!-- ================= SERA ================= -->
        <div class="footer-sponsor">

            <img
                src="https://lh3.googleusercontent.com/aida-public/AB6AXuAkDJ_5CVyUpg_nGqx_XxDzL8LVdIxVckmNCc-R1fFHj1QSusmnCaXbmUDEvV9aQLGm7BgXRiubqTotFaQ1Y8QygePUE2XOlXI4M3XaQvsnGIEnw858dG03l2SRwegy0-tlUMW8ojnkiSaEt_UFgnlMF7YEJhBZcdbeZADN9qw4qQM6vOfoir5eSmkD9vSkSM2UCGjOkSbgfDNG6EbRbh6EctUejV7rpMHh4P3hhGiFmvLDyWOLFtST"
                alt="SERA member of Astra"
                class="h-7 w-auto object-contain"
            >

            <div class="footer-sponsor-overlay">

                <!-- LinkedIn -->
                <a href="https://id.linkedin.com/company/pt.-serasi-autoraya"
                    target="_blank" rel="noopener noreferrer" title="SERA LinkedIn">

                    <svg viewBox="0 0 24 24" fill="currentColor">
                        <path d="M19 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2ZM8.34 18H5.67V9.4h2.67ZM7 8.23a1.55 1.55 0 1 1 0-3.1 1.55 1.55 0 0 1 0 3.1ZM18.34 18h-2.67v-4.18c0-1-.02-2.29-1.4-2.29-1.4 0-1.61 1.09-1.61 2.22V18H10V9.4h2.56v1.17h.04a2.8 2.8 0 0 1 2.52-1.39c2.7 0 3.22 1.78 3.22 4.1Z"/>
                    </svg>
                </a>

                <!-- Website -->
                <a href="https://www.sera.astra.co.id/"
                    target="_blank" rel="noopener noreferrer" title="SERA Website">

                    <span class="material-symbols-outlined">language</span>
                </a>

                <!-- Instagram -->
                <a href="https://www.instagram.com/serasiautoraya/"
                    target="_blank" rel="noopener noreferrer" title="SERA Instagram">

                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="18" height="18" rx="5"/>
                        <circle cx="12" cy="12" r="4"/>
                        <circle cx="17.5" cy="6.5" r="0.8" fill="currentColor"/>
                    </svg>
                </a>

            </div>
        </div>


        <!-- ================= SMAART KREASI DIGITAL ================= -->
        <div class="footer-sponsor">

            <img
                src="https://lh3.googleusercontent.com/aida-public/AB6AXuAZ5lGc-TNuHOcTaKmqpdkwICcaUNhwjG7uz6ydXwVHWppIY_xuPFyE9k43mgyEaTknQQErQtXRQ-FNf6GTbKHfgQg7r0ryjzH1fOQjHqHhynHF8S4bSi11nv8s5gp6k6mssk6FDnS7Hkyj1vlINTYkDjMmS9_oJtiYpojLy9nHC-4JqCXv7BntPzEEV7R7koH9KlAR0DNY6c-nSWMavJLH6o2kmy_AxeMej7YyEZil_VkH9eBLZ4I_"
                alt="Smaart Kreasi Digital"
                class="h-7 w-auto object-contain"
            >

            <div class="footer-sponsor-overlay">

                <!-- LinkedIn -->
                <a href="info@smaart.id" target="_blank" rel="noopener noreferrer" title="LinkedIn">
                    <svg viewBox="0 0 24 24" fill="currentColor">
                        <path d="M19 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2ZM8.34 18H5.67V9.4h2.67ZM7 8.23a1.55 1.55 0 1 1 0-3.1 1.55 1.55 0 0 1 0 3.1ZM18.34 18h-2.67v-4.18c0-1-.02-2.29-1.4-2.29-1.4 0-1.61 1.09-1.61 2.22V18H10V9.4h2.56v1.17h.04a2.8 2.8 0 0 1 2.52-1.39c2.7 0 3.22 1.78 3.22 4.1Z"/>
                    </svg>
                </a>

                <!-- Website -->
                <a href="https://smaart.id/" target="_blank" rel="noopener noreferrer" title="Website">
                    <span class="material-symbols-outlined">language</span>
                </a>

                <!-- Instagram -->
                <a href="https://www.instagram.com/smaart.digital/" target="_blank" rel="noopener noreferrer" title="Instagram">
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="18" height="18" rx="5"/>
                        <circle cx="12" cy="12" r="4"/>
                        <circle cx="17.5" cy="6.5" r="0.8" fill="currentColor"/>
                    </svg>
                </a>

            </div>
        </div>

    </div>
</div>
<!-- END SPONSORS & PARTNERS LOGOS -->

            </div>
            <!-- END BRAND INFORMATION -->


            <!-- ================= QUICK NAVIGATION ================= -->
            <div class="flex flex-col gap-space-sm">

                <h4 class="font-title-md text-title-md text-primary font-bold mb-space-xs">
                    Navigasi Cepat
                </h4>

                <a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors"
                    data-path="beranda" href="#">
                    Beranda Utama
                </a>

                <a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors"
                    data-path="profil-desa" href="#">
                    Profil &amp; Geografis
                </a>

                <a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors"
                    data-path="sarana-kampung" href="#">
                    Fasilitas &amp; Sarana
                </a>

                <a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors"
                    data-path="wisata-kampung" href="#">
                    Destinasi Wisata
                </a>

                <a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors"
                    data-path="program-desa" href="#">
                    Program Kerja &amp; CSR
                </a>

            </div>
            <!-- END QUICK NAVIGATION -->


            <!-- ================= CITIZEN SERVICES ================= -->
            <div class="flex flex-col gap-space-sm">

                <h4 class="font-title-md text-title-md text-primary font-bold mb-space-xs">
                    Layanan Warga
                </h4>

                <a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors"
                    data-path="portal-masuk" href="#">
                    Sistem Informasi Desa
                </a>

                <a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors"
                    data-path="berita" href="#">
                    Kabar &amp; Agenda Warga
                </a>

                <a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors"
                    data-path="kontak" href="#">
                    Pengaduan &amp; Aspirasi
                </a>

                <span class="font-body-md text-body-md text-on-surface-variant">
                    Permohonan Surat Keterangan
                </span>

                <span class="font-body-md text-body-md text-on-surface-variant">
                    Transparansi Anggaran Desa Sejahtera Astra
                </span>

            </div>
            <!-- END CITIZEN SERVICES -->


            <!-- ================= VILLAGE OFFICE CONTACT ================= -->
            <div class="flex flex-col gap-space-sm">

                <h4 class="font-title-md text-title-md text-primary font-bold mb-space-xs">
                    Kantor Kuwu Desa
                </h4>

                <!-- Address -->
                <div class="flex items-start gap-space-xs text-on-surface-variant font-body-sm text-body-sm">

                    <span class="material-symbols-outlined text-[18px] text-secondary mt-0.5">
                        location_on
                    </span>

                    <span>
                        Jl. Nyi Ageng Serang No. 12, Kepongpongan, Talun, Cirebon, Jawa Barat 45171
                    </span>

                </div>

                <!-- Phone -->
                <div class="flex items-center gap-space-xs text-on-surface-variant font-body-sm text-body-sm">

                    <span class="material-symbols-outlined text-[18px] text-secondary">
                        call
                    </span>

                    <span>
                        +62 (231) 833-2190
                    </span>

                </div>

                <!-- Email -->
                <div class="flex items-center gap-space-xs text-on-surface-variant font-body-sm text-body-sm">

                    <span class="material-symbols-outlined text-[18px] text-secondary">
                        mail
                    </span>

                    <span>
                        pemdes@kepongpongan.Desa Sejahtera Astra.id
                    </span>

                </div>

                <!-- Village Badge -->
                <div
                    class="mt-space-xs p-3 rounded-lg bg-surface-container-low border border-outline-variant/60 flex items-center gap-space-xs">

                    <span class="material-symbols-outlined text-secondary text-[20px]">
                        verified
                    </span>

                    <span class="font-label-sm text-label-sm text-primary font-bold">
                        Desa Sejahtera Astra Cirebon
                    </span>

                </div>

            </div>
            <!-- END VILLAGE OFFICE CONTACT -->

        </div>
        <!-- END FOOTER MAIN CONTENT -->


        <!-- ================= FOOTER BOTTOM ================= -->
        <div
            class="pt-space-md border-t border-surface-variant/70 flex flex-col sm:flex-row items-center justify-between gap-space-sm text-center sm:text-left">

            <!-- Copyright -->
            <p class="font-body-sm text-body-sm text-on-surface-variant">
                © 2025 Astra Desa Sejahtera Astra  &amp; Pemerintah
                Desa Kepongpongan. Didukung penuh oleh Semangat Astra Terpadu Untuk (SATU) Indonesia Awards.
            </p>

            <!-- Legal Links -->
            <div class="flex items-center gap-space-md font-label-sm text-label-sm text-on-surface-variant">

                <span class="hover:text-primary cursor-pointer">
                    Kebijakan Privasi
                </span>

                <span class="hover:text-primary cursor-pointer">
                    Ketentuan Layanan
                </span>

                <span class="hover:text-primary cursor-pointer">
                    Peta Situs
                </span>

            </div>

        </div>
        <!-- END FOOTER BOTTOM -->

    </div>
<style>
/* ================= FOOTER SOCIAL ICONS ================= */

/* ================= SPONSOR LOGO HOVER ================= */

.footer-sponsor {
    position: relative;
    padding: 10px 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 48px;
    border-radius: 10px;
    transition: all 0.3s ease;
}

/* Social Icons Overlay */

.footer-sponsor-overlay {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;

    background: rgba(255, 255, 255, 0.95);
    border-radius: 10px;

    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
}

/* Show Icons on Hover or Keyboard Focus */

.footer-sponsor:hover .footer-sponsor-overlay,
.footer-sponsor:focus-within .footer-sponsor-overlay {
    opacity: 1;
    visibility: visible;
}

/* Individual Social Icons */

.footer-sponsor-overlay a {
    width: 29px;
    height: 29px;

    display: flex;
    align-items: center;
    justify-content: center;

    background: #F16421;
    color: #FFFFFF;

    border-radius: 50%;
    font-size: 14px;

    transition: all 0.3s ease;
}

/* Icon Hover */

.footer-sponsor-overlay a:hover {
    background: #2D3091;
    transform: translateY(-3px);
}

.footer-sponsor-overlay a .material-symbols-outlined {
    font-size: 17px;
}


/* ================= VILLAGE INSTAGRAM ================= */

.footer-village-social {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 14px;
    border-radius: 9999px;
    background: #FFF0E8;
    color: #F16421;
    border: 1px solid #F16421;
    transition: all 0.3s ease;
}

.footer-village-social:hover {
    background: #F16421;
    color: #FFFFFF;
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(241, 100, 33, 0.2);
}
</style>
</footer>