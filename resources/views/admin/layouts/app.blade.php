<!DOCTYPE html>

{{--
==============================================================
  ADMIN PANEL - Desa Sejahtera Astra Kepongpongan
==============================================================
  1. Head: fonts, Tailwind theme, global styles
  2. Sidebar and top bar
  3. Views: Dashboard, Hero, About, Facilities, Tourism, Pillars
  4. Modals: Pillar and FAQ
  5. Views: News, FAQ, Settings
  6. Modals: Slide/Facility, Tourism, News, Delete
  7. JavaScript: data, helpers, render, modals, navigation

  Tip: search "VIEW:", "MODAL:" or a function name to jump.
==============================================================
--}}
<html lang="id">

<head>

    {{-- ==============================================================
         HEAD: meta tags, title, fonts and icons
         ============================================================== --}}
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin Terpadu - Desa Sejahtera Astra Kepongpongan</title>
    <!-- Google Fonts & Material Symbols -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Inter:wght@400;500;600&display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
        rel="stylesheet">

    {{-- ==============================================================
         TAILWIND: CDN and custom theme (brand and surface colors, fonts)
         ============================================================== --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
    tailwind.config = {
        darkMode: "class",
        theme: {
            extend: {
                colors: {
                    brand: {
                        navy: '#2D3091',
                        'navy-dark': '#14147C',
                        'navy-light': '#3B3FB6',
                        orange: '#F16421',
                        'orange-hover': '#D94F0E',
                        'orange-light': '#FFF1EB',
                        accent: '#E65100'
                    },
                    surface: {
                        main: '#FBF8FF',
                        card: '#FFFFFF',
                        muted: '#F4F2FF',
                        hover: '#EEECFC',
                        border: '#E2E8F0'
                    }
                },
                fontFamily: {
                    sans: ['Plus Jakarta Sans', 'sans-serif'],
                    body: ['Inter', 'sans-serif']
                }
            }
        }
    };
    </script>

    {{-- ==============================================================
         GLOBAL STYLES
         ============================================================== --}}
    <style>
    @layer base {

        html,
        body {
            margin: 0;
            padding: 0;
        }
    }


    /* Custom scrollbar */
    ::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }

    ::-webkit-scrollbar-track {
        background: #f1f5f9;
    }

    ::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 9999px;
    }


    /* Icon style (outlined and filled) */
    .material-symbols-outlined {
        font-variation-settings: 'FILL'0, 'wght'500, 'GRAD'0, 'opsz'22;
    }

    .material-symbols-outlined.fill-1 {
        font-variation-settings: 'FILL'1, 'wght'500, 'GRAD'0, 'opsz'22;
    }


    /* Fade-in animation when switching views */
    .view-content {
        animation: fadeIn 0.25s ease-out forwards;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(4px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    </style>
</head>

<body class="bg-surface-main text-slate-800 font-sans antialiased flex min-h-screen">

    <!-- ================= SIDEBAR NAVIGATION ================= -->

    {{-- ==============================================================
         SIDEBAR: branding, menu, admin account, server status
         ============================================================== --}}
    <aside
        class="fixed left-0 top-0 h-full w-72 bg-white border-r border-surface-border z-40 flex flex-col justify-between overflow-y-auto">
        <div class="flex flex-col">
            <!-- Astra Branding Header -->
            <div class="p-5 border-b border-surface-border">
                <div class="flex items-center gap-2.5">

                    <img src="{{ !empty($siteSettings['admin_logo']) ? asset('storage/' . $siteSettings['admin_logo']) : asset('images/LOGO-SERA-DARK.png') }}" alt="LOGO SERA"
                        class="h-7 w-auto object-contain shrink-0">

                    <div class="flex flex-col justify-center gap-0.5">

                        <div class="flex items-center gap-1.5">
                            <span class="font-extrabold text-brand-navy text-[15px] tracking-tight leading-tight">
                                Desa Sejahtera Astra
                            </span>
                        </div>

                        <span class="text-[11px] text-slate-500 font-medium leading-tight">
                            Panel Kendali Terpadu
                        </span>

                    </div>
                </div>
                <div
                    class="mt-4 p-2.5 rounded-lg bg-surface-muted border border-surface-border flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-brand-orange animate-pulse"></span>
                        <div class="flex flex-col">
                            <span class="text-xs font-bold text-brand-navy leading-none">Desa Sejahtera Astra <br>
                                Kepongpongan</span>
                            <span class="text-[11px] text-slate-500 font-medium mt-0.5">Kec. Talun • Kab. Cirebon</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation Links -->
            <div class="px-4 pt-4 pb-2">
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Modul Manajemen
                    Publik</span>
            </div>

            {{-- Menu buttons. Each data-target matches the id of a view below --}}
            <nav class="flex flex-col gap-1 px-3" id="admin-nav">
                <button onclick="switchView('view-dashboard')"
                    class="nav-item w-full flex items-center justify-between px-3 py-2.5 rounded-lg bg-brand-navy text-white font-semibold text-sm transition-all"
                    data-target="view-dashboard">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-[20px]">space_dashboard</span>
                        <span>Ringkasan Dashboard</span>
                    </div>
                </button>
                <button onclick="switchView('view-hero')"
                    class="nav-item w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-slate-600 hover:bg-surface-hover hover:text-brand-navy font-medium text-sm transition-all"
                    data-target="view-hero">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-[20px]">view_carousel</span>
                        <span>Hero &amp; Slider Beranda</span>
                    </div>
                    <span class="text-[11px] font-mono text-slate-400" id="badge-hero-count">3 Slide</span>
                </button>
                <button onclick="switchView('view-about')"
                    class="nav-item w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-slate-600 hover:bg-surface-hover hover:text-brand-navy font-medium text-sm transition-all"
                    data-target="view-about">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-[20px]">info</span>
                        <span>Tentang Desa</span>
                    </div>
                </button>
                <button onclick="switchView('view-facilities')"
                    class="nav-item w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-slate-600 hover:bg-surface-hover hover:text-brand-navy font-medium text-sm transition-all"
                    data-target="view-facilities">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-[20px]">apartment</span>
                        <span>Sarana &amp; Fasilitas</span>
                    </div>
                    <span class="text-[10px] font-bold bg-slate-100 text-slate-600 px-2 py-0.5 rounded-full"
                        id="badge-fac-count">3</span>
                </button>
                <button onclick="switchView('view-tourism')"
                    class="nav-item w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-slate-600 hover:bg-surface-hover hover:text-brand-navy font-medium text-sm transition-all"
                    data-target="view-tourism">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-[20px]">explore</span>
                        <span>Wisata &amp; Reservasi</span>
                    </div>
                    <span class="text-[10px] font-bold bg-brand-orange-light text-brand-orange px-2 py-0.5 rounded-full"
                        id="badge-tour-count">3 Paket</span>
                </button>

                <button onclick="switchView('view-pillars')"
                    class="nav-item w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-slate-600 hover:bg-surface-hover hover:text-brand-navy font-medium text-sm transition-all"
                    data-target="view-pillars">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-[20px]">verified</span>
                        <span>4 Pilar Astra</span>
                    </div>
                    <span class="text-[10px] font-bold bg-blue-50 text-brand-navy px-2 py-0.5 rounded-full">
                        {{ $pillarsCount }}
                    </span>
                </button>
                <button onclick="switchView('view-news')"
                    class="nav-item w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-slate-600 hover:bg-surface-hover hover:text-brand-navy font-medium text-sm transition-all"
                    data-target="view-news">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-[20px]">newspaper</span>
                        <span>Kabar &amp; Agenda</span>
                    </div>
                    <span class="text-[10px] font-bold bg-slate-100 text-slate-600 px-2 py-0.5 rounded-full"
                        id="badge-news-count">3</span>
                </button>
                <button onclick="switchView('view-faq')"
                    class="nav-item w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-slate-600 hover:bg-surface-hover hover:text-brand-navy font-medium text-sm transition-all"
                    data-target="view-faq">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-[20px]">help_outline</span>
                        <span>Tanya Jawab (FAQ)</span>
                    </div>
                    <span class="text-[10px] font-bold bg-rose-50 text-rose-600 px-2 py-0.5 rounded-full"
                        id="badge-faq-count">2 Antre</span>
                </button>
                <button onclick="switchView('view-settings')"
                    class="nav-item w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-slate-600 hover:bg-surface-hover hover:text-brand-navy font-medium text-sm transition-all"
                    data-target="view-settings">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-[20px]">settings</span>
                        <span>Pengaturan Website</span>
                    </div>
                </button>
            </nav>
        </div>


{{-- Logged-in user name and logout form --}}
<!-- Admin Account -->
<div class="mt-auto p-4 border-t border-surface-border bg-white">
            <div class="flex items-center justify-between gap-3">
        <div class="flex items-center gap-2 min-w-0">
            <div class="w-9 h-9 rounded-full bg-blue-50 text-brand-navy flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined">admin_panel_settings</span>
            </div>

            <div class="min-w-0">
                <p class="text-xs font-bold text-brand-navy truncate">
                    {{ auth()->user()->name }}
                </p>
                <p class="text-[10px] text-slate-500 truncate">
                    Administrator
                </p>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"
                class="p-2 rounded-lg text-slate-500 hover:bg-red-50 hover:text-red-600 transition"
                title="Logout">
                <span class="material-symbols-outlined text-[20px]">logout</span>
            </button>
        </form>
    </div>
</div>

        <!-- Status Bar -->
        <div class="p-3 border-t border-surface-border bg-slate-50/70">
            <div
                class="flex items-center justify-between p-2.5 rounded-lg bg-white border border-surface-border text-xs">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span class="text-slate-600 font-medium">Server Online v2.4</span>
                </div>
                <span class="font-bold text-brand-navy">Kepongpongan</span>
            </div>
        </div>
    </aside>

    <!-- ================= MAIN CONTENT WRAPPER ================= -->
    <div class="pl-72 flex flex-col min-h-screen w-full">
        <!-- Top Admin Header Bar -->

        {{-- ==============================================================
             TOP BAR: breadcrumb and admin profile
             ============================================================== --}}
        <header
            class="fixed top-0 left-72 right-0 h-16 bg-white/95 backdrop-blur-md border-b border-surface-border z-30 flex items-center justify-between px-8">
            <div class="flex items-center gap-4 flex-1 max-w-xl">
                <div class="text-xs text-slate-400 font-medium flex items-center gap-1.5">
                    <span>Admin Desa Sejahtera Astra</span>
                    <span>/</span>
                    <span class="font-bold text-brand-navy" id="breadcrumb-title">Ringkasan Dashboard</span>
                </div>
            </div>
            <div class="flex items-center gap-4">

                <div class="h-6 w-px bg-slate-200"></div>
                <div class="flex items-center gap-3">
                    <div class="text-right">
                        <span class="text-xs font-bold text-brand-navy block leading-none">Budi Santoso</span>
                        <span class="text-[10px] text-slate-400 font-medium">Admin Utama Desa</span>
                    </div>
                    <div
                        class="w-9 h-9 rounded-xl bg-brand-navy text-white flex items-center justify-center font-bold text-sm shadow-sm">
                        BS</div>
                </div>
            </div>
        </header>

        <!-- Main Workspace -->

        {{-- ==============================================================
             MAIN CONTENT: alerts and all views
             ============================================================== --}}
        <main class="w-full pt-20 px-8 pb-16 flex-1 flex flex-col gap-6 max-w-7xl mx-auto">
{{-- Success Message --}}
@if(session('success'))
    <div id="success-alert"
         class="flex items-center gap-3 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 transition-all duration-500">
        <span class="material-symbols-outlined">check_circle</span>
        <p class="text-sm font-semibold">{{ session('success') }}</p>
    </div>
@endif

{{-- Error Messages --}}
@if($errors->any())
    <div id="error-alert"
         class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 transition-all duration-500">
        <div class="flex items-center gap-2 mb-2">
            <span class="material-symbols-outlined">error</span>
            <p class="text-sm font-bold">Terjadi Kesalahan!</p>
        </div>

        <ul class="text-sm list-disc pl-6">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

            <!-- ================= VIEW 1: DASHBOARD OVERVIEW ================= -->

            {{-- ==============================================================
                 VIEW: Dashboard (welcome card and KPI boxes)
                 ============================================================== --}}
            <div id="view-dashboard" class="module-view view-content flex flex-col gap-6">
                <div
                    class="p-6 rounded-2xl bg-white border border-surface-border shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                    <div class="max-w-2xl">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span class="text-xs font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded">Portal
                                Publik Terhubung</span>
                        </div>
                        <h1 class="text-2xl font-extrabold text-brand-navy">Selamat Datang di Panel Kendali Desa
                            Sejahtera Astra
                            Kepongpongan</h1>
                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">Kelola dan perbarui seluruh konten
                            beranda desa: banner carousel hero, direktori fasilitas warga, destinasi wisata, serta tanya
                            jawab warga secara interaktif.</p>
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <button onclick="openAddModal('slide')"
                            class="px-4 py-2.5 rounded-xl bg-brand-orange hover:bg-brand-orange-hover text-white text-xs font-bold shadow-md shadow-brand-orange/20 flex items-center gap-1.5 transition-all">
                            <span class="material-symbols-outlined text-[18px]">add_photo_alternate</span>
                            <span> Tambah Slide Hero</span>
                        </button>
                    </div>
                </div>

                <!-- Metric Grid -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="p-4 rounded-xl bg-white border border-surface-border hover:shadow-md transition-all cursor-pointer"
                        onclick="switchView('view-hero')">
                        <div class="flex items-center justify-between text-xs text-slate-500 font-bold uppercase">
                            <span>Hero Slider</span>
                            <span class="material-symbols-outlined text-brand-navy">view_carousel</span>
                        </div>
                        <div class="my-2"><span class="text-2xl font-extrabold text-brand-navy"
                                id="kpi-hero-count">3</span><span class="text-xs text-slate-400 ml-1">Slide</span></div>
                        <span class="text-[11px] text-emerald-600 font-semibold">Semua Tayang</span>
                    </div>
                    <div class="p-4 rounded-xl bg-white border border-surface-border hover:shadow-md transition-all cursor-pointer"
                        onclick="switchView('view-facilities')">
                        <div class="flex items-center justify-between text-xs text-slate-500 font-bold uppercase">
                            <span>Sarana Publik</span>
                            <span class="material-symbols-outlined text-brand-navy">apartment</span>
                        </div>
                        <div class="my-2"><span class="text-2xl font-extrabold text-brand-navy"
                                id="kpi-fac-count">3</span><span class="text-xs text-slate-400 ml-1">Lokasi</span></div>
                        <span class="text-[11px] text-slate-500 font-semibold">Kondisi Sangat Baik</span>
                    </div>
                    <div class="p-4 rounded-xl bg-white border border-surface-border hover:shadow-md transition-all cursor-pointer"
                        onclick="switchView('view-tourism')">
                        <div class="flex items-center justify-between text-xs text-slate-500 font-bold uppercase">
                            <span>Wisata Desa Sejahtera Astra</span>
                            <span class="material-symbols-outlined text-brand-orange">explore</span>
                        </div>
                        <div class="my-2"><span class="text-2xl font-extrabold text-brand-navy"
                                id="kpi-tour-count">3</span><span class="text-xs text-slate-400 ml-1">Destinasi</span>
                        </div>
                        <span class="text-[11px] text-brand-orange font-semibold">Reservasi Aktif</span>
                    </div>
                    <div class="p-4 rounded-xl bg-white border border-surface-border hover:shadow-md transition-all cursor-pointer"
                        onclick="switchView('view-faq')">
                        <div class="flex items-center justify-between text-xs text-slate-500 font-bold uppercase">
                            <span>Moderasi FAQ</span>
                            <span class="material-symbols-outlined text-rose-500">help_outline</span>
                        </div>
                        <div class="my-2"><span class="text-2xl font-extrabold text-brand-navy"
                                id="kpi-faq-count">2</span><span class="text-xs text-slate-400 ml-1">Antrean</span>
                        </div>
                        <span class="text-[11px] text-rose-600 font-semibold">Perlu Tanggapan</span>
                    </div>
                </div>
            </div>

            <!-- ================= VIEW 2: HERO CAROUSEL MANAGER ================= -->

            {{-- ==============================================================
                 VIEW: Hero slider (cards built by renderHeroSlides)
                 ============================================================== --}}
            <div id="view-hero" class="module-view view-content hidden flex-col gap-6">
                <div class="bg-white rounded-xl border border-surface-border p-6 shadow-sm">
                    <div
                        class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6 pb-4 border-b border-surface-border">
                        <div>
                            <div class="flex items-center gap-2">
                                <h2 class="text-lg font-bold text-brand-navy">Hero Carousel &amp; Slides Manager</h2>
                                <span
                                    class="text-[10px] font-mono font-bold bg-slate-100 text-slate-600 px-2 py-0.5 rounded">Endpoint:
                                    /admin/hero-slides</span>
                            </div>
                            <p class="text-xs text-slate-500 mt-0.5">Kelola foto hero, judul banner, narasi, status
                                tayang (Aktif / Nonaktif), dan aksi Edit/Hapus.</p>
                        </div>
                        <button onclick="openAddModal('slide')"
                            class="px-4 py-2 rounded-lg bg-brand-navy hover:bg-brand-navy-dark text-white text-xs font-bold transition-all shadow-sm flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[18px]">add_photo_alternate</span>
                            <span> Tambah Slide Baru</span>
                        </button>
                    </div>

                    <!-- Hero Slides Container (Dynamic Rendering) -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5" id="hero-slides-grid">
                        <!-- Dynamically populated via JS -->
                    </div>
                </div>
            </div>
                    <!-- ================= VIEW: ABOUT SECTION MANAGER ================= -->

                    {{-- ==============================================================
                         VIEW: About the village (image, text, vision, mission)
                         ============================================================== --}}
                    <div id="view-about" class="module-view view-content hidden flex-col gap-6">

                        <div class="bg-white rounded-xl border border-surface-border p-6 shadow-sm">

                            <!-- Header -->
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6 pb-4 border-b border-surface-border">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h2 class="text-lg font-bold text-brand-navy">Tentang Desa Manager</h2>
                                        <span class="text-[10px] font-mono font-bold bg-slate-100 text-slate-600 px-2 py-0.5 rounded">
                                            Endpoint: /admin/about-section
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-1">
                                        Kelola informasi utama, visi, dan misi Desa Kepongpongan.
                                    </p>
                                </div>
                            </div>

                            <!-- About Form -->
                            <form action="{{ route('admin.about-section.update') }}"
                                method="POST"
                                enctype="multipart/form-data"
                                class="space-y-6">

                                @csrf

                                <!-- Main Image -->
<!-- About Media Gallery -->
<div class="space-y-4">

    <div>
        <h3 class="text-sm font-bold text-brand-navy mb-1">
            About Media Gallery
        </h3>

        <p class="text-xs text-slate-500">
            Upload multiple images and videos for the About section.
        </p>
    </div>

    <!-- Existing Media -->
    <div id="about-existing-media"
         class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">

        @if($aboutSection)
            @foreach($aboutSection->media as $media)
                <div class="about-media-card relative border border-slate-200 rounded-xl overflow-hidden bg-slate-50"
                     data-media-id="{{ $media->id }}">

                    @if($media->type === 'image' && $media->file_path)
                        <img src="{{ asset('storage/' . $media->file_path) }}"
                             class="w-full h-32 object-cover"
                             alt="About media">

                    @elseif($media->type === 'video' && $media->file_path)
                        <video controls class="w-full h-32 object-cover">
                            <source src="{{ asset('storage/' . $media->file_path) }}">
                        </video>

                    @elseif($media->type === 'video' && $media->video_url)
                        <div class="h-32 flex items-center justify-center text-xs text-slate-500">
                            Video URL
                        </div>
                    @endif

                    <div class="p-2 flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold text-slate-600">
                            {{ ucfirst($media->type) }}
                        </span>

                        <button type="button"
                                class="about-remove-existing text-xs font-bold text-red-500 hover:text-red-700"
                                data-media-id="{{ $media->id }}">
                            Remove
                        </button>
                    </div>
                </div>
            @endforeach
        @endif

    </div>

    <!-- Upload New Media -->
    <div class="border-2 border-dashed border-slate-300 rounded-xl p-6 text-center bg-slate-50">

        <span class="material-symbols-outlined text-3xl text-brand-navy">
            perm_media
        </span>

        <h4 class="text-sm font-bold text-slate-700 mt-2">
            Add Images & Videos
        </h4>

        <p class="text-xs text-slate-500 mt-1 mb-4">
            Select multiple images or videos at once.
        </p>

        <input type="file"
               id="about-media-input"
               name="media[]"
               accept="image/*,video/mp4,video/webm,video/quicktime"
               multiple
               class="block w-full text-sm text-slate-500
                      file:mr-3 file:py-2 file:px-4
                      file:rounded-lg file:border-0
                      file:bg-brand-navy file:text-white
                      hover:file:bg-brand-navy-dark">

        <p class="text-[11px] text-slate-400 mt-2">
            Images: JPG, PNG, WEBP. Videos: MP4, WEBM, MOV.
        </p>

    </div>

    <!-- New Media Preview -->
    <div id="about-new-media-preview"
         class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
    </div>

    <!-- Removed Media IDs -->
    <div id="about-removed-media"></div>

</div>
                                <hr class="border-slate-100">

                                <!-- Badge -->
                                <div>
                                    <label class="block text-sm font-bold text-brand-navy mb-2">
                                        Orange Badge Text
                                    </label>

                                    <input type="text"
                                        name="badge_text"
                                        value="{{ old('badge_text', $aboutSection->badge_text ?? '') }}"
                                        placeholder="Kemitraan Strategis Astra"
                                        class="w-full border border-slate-200 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-navy/20 focus:border-brand-navy outline-none">
                                </div>

                                <!-- Main Title -->
                                <div>
                                    <label class="block text-sm font-bold text-brand-navy mb-2">
                                        Main Headline
                                    </label>

                                    <input type="text"
                                        name="title"
                                        value="{{ old('title', $aboutSection->title ?? '') }}"
                                        placeholder="Sekilas Tentang Desa Sejahtera Astra Kepongpongan"
                                        class="w-full border border-slate-200 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-navy/20 focus:border-brand-navy outline-none">
                                </div>

                                <!-- Description -->
                                <div>
                                    <label class="block text-sm font-bold text-brand-navy mb-2">
                                        Description
                                    </label>

                                    <textarea name="description"
                                            rows="5"
                                            placeholder="Masukkan deskripsi tentang desa..."
                                            class="w-full border border-slate-200 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-navy/20 focus:border-brand-navy outline-none">{{ old('description', $aboutSection->description ?? '') }}</textarea>
                                </div>

                                <hr class="border-slate-100">

                                <!-- Vision -->
                                <div class="space-y-3">
                                    <h3 class="text-sm font-bold text-brand-navy">Visi Desa</h3>

                                    <div>
                                        <label class="block text-xs font-semibold text-slate-600 mb-2">
                                            Vision Card Title
                                        </label>

                                        <input type="text"
                                            name="vision_title"
                                            value="{{ old('vision_title', $aboutSection->vision_title ?? '') }}"
                                            placeholder="Visi Desa"
                                            class="w-full border border-slate-200 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-navy/20 focus:border-brand-navy outline-none">
                                    </div>

                                    <div>
                                        <label class="block text-xs font-semibold text-slate-600 mb-2">
                                            Vision Content
                                        </label>

                                        <textarea name="vision_content"
                                                rows="3"
                                                placeholder="Masukkan visi desa..."
                                                class="w-full border border-slate-200 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-navy/20 focus:border-brand-navy outline-none">{{ old('vision_content', $aboutSection->vision_content ?? '') }}</textarea>
                                    </div>
                                </div>

                                <hr class="border-slate-100">

                                <!-- Mission -->
                                <div class="space-y-3">
                                    <h3 class="text-sm font-bold text-brand-navy">Misi Desa</h3>

                                    <div>
                                        <label class="block text-xs font-semibold text-slate-600 mb-2">
                                            Mission Card Title
                                        </label>

                                        <input type="text"
                                            name="mission_title"
                                            value="{{ old('mission_title', $aboutSection->mission_title ?? '') }}"
                                            placeholder="Misi Desa"
                                            class="w-full border border-slate-200 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-navy/20 focus:border-brand-navy outline-none">
                                    </div>

                                    <div>
                                        <label class="block text-xs font-semibold text-slate-600 mb-2">
                                            Mission Content
                                        </label>

                                        <textarea name="mission_content"
                                                rows="3"
                                                placeholder="Masukkan misi desa..."
                                                class="w-full border border-slate-200 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-navy/20 focus:border-brand-navy outline-none">{{ old('mission_content', $aboutSection->mission_content ?? '') }}</textarea>
                                    </div>
                                </div>

                                <!-- Save Button -->
                                <div class="flex justify-end pt-4 border-t border-slate-100">
                                    <button type="submit"
                                            class="px-6 py-2.5 rounded-lg bg-[#F16421] hover:bg-[#D94F0E] text-white text-sm font-bold transition-all shadow-sm flex items-center gap-2">
                                        <span class="material-symbols-outlined text-[18px]">save</span>
                                        Simpan Perubahan
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>
            <!-- ================= VIEW 3: SARANA & FASILITAS ================= -->

            {{-- ==============================================================
                 VIEW: Facilities (list built by renderFacilities)
                 ============================================================== --}}
            <div id="view-facilities" class="module-view view-content hidden flex-col gap-6">
                <div class="bg-white rounded-xl border border-surface-border p-6 shadow-sm">
                    <div
                        class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5 pb-4 border-b border-surface-border">
                        <div>
                            <h2 class="text-lg font-bold text-brand-navy">Sarana &amp; Fasilitas Unggulan Warga</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Daftar sarana publik, status kelaikan fisik, jam
                                layanan, dan pengelola.</p>
                        </div>
                        <button onclick="openFacilityAddModal()"
                            class="px-4 py-2 rounded-lg bg-brand-navy hover:bg-brand-navy-dark text-white text-xs font-bold transition-all shadow-sm flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[18px]">add_business</span>
                            <span> Tambah Fasilitas</span>
                        </button>
                    </div>

                    <!-- Facilities List -->
                    <div class="flex flex-col gap-3 font-body" id="facilities-list-container">
                        <!-- Dynamically populated via JS -->
                    </div>
                </div>
            </div>

            <!-- ================= VIEW 4: DESTINASI WISATA ================= -->

            {{-- ==============================================================
                 VIEW: Tourism (cards built by renderTourism)
                 ============================================================== --}}
            <div id="view-tourism" class="module-view view-content hidden flex-col gap-6">
                <div class="bg-white rounded-xl border border-surface-border p-6 shadow-sm">
                    <div
                        class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5 pb-4 border-b border-surface-border">
                        <div>
                            <h2 class="text-lg font-bold text-brand-navy">Destinasi Wisata Desa Sejahtera Astra &amp;
                                Reservasi Tiket
                            </h2>
                            <p class="text-xs text-slate-500 mt-0.5">Kelola wahana BUMDes, tarif tiket, kuota harian,
                                serta tombol aktif/nonaktifkan.</p>
                        </div>
                        <button type="button" onclick="openTourismModal()"
                            class="px-4 py-2 rounded-lg bg-brand-orange hover:bg-brand-orange-hover text-white text-xs font-bold transition-all shadow-sm flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[18px]">add_location_alt</span>
                            <span> Tambah Paket Wisata</span>
                        </button>
                    </div>

                    <!-- Tourism Cards Container -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5" id="tourism-cards-container">
                        <!-- Dynamically populated via JS -->
                    </div>
                </div>
            </div>

            <!-- ================= VIEW 5: PAKET ROMBONGAN ================= -->

 <!-- ================= VIEW 6: 4 PILAR ASTRA ================= -->

{{-- ==============================================================
     VIEW: 4 Astra pillars (cards built by renderPillars)
     ============================================================== --}}
<div id="view-pillars" class="module-view view-content hidden flex-col gap-6">
    <div class="bg-white rounded-xl border border-surface-border p-6 shadow-sm">

        <!-- Section Header -->
        <div class="flex items-center justify-between mb-5 pb-4 border-b border-surface-border">
            <div>
                <h2 class="text-lg font-bold text-brand-navy mb-1">
                    Pilar Keberlanjutan Desa Sejahtera Astra Digital
                </h2>
                <p class="text-xs text-slate-500">
                    Indikator kinerja utama binaan CSR Astra International.
                </p>
            </div>

            <button type="button" onclick="openPillarModal()"
                class="px-4 py-2 rounded-lg bg-brand-navy hover:bg-brand-navy-dark text-white text-xs font-bold flex items-center gap-1.5 transition-all">
                <span class="material-symbols-outlined text-[18px]">add</span>
                <span>Tambah Pilar Baru</span>
            </button>
        </div>

        <!-- Pillars Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4" id="pillars-container">
            <!-- Pillars populated via JS -->
        </div>

    </div>
</div>

<!-- =====================================================================
     MODAL LAYER: PILLAR ADD, FAQ ADD/EDIT, AND PILLAR EDIT
     These dialogs are siblings of the module views, not children of a view.
     Keep every modal's wrapper, panel, and form closing tags balanced.
     ===================================================================== -->
<!-- ================= PILLAR ADD MODAL ================= -->

{{-- ==============================================================
     MODAL: Add pillar
     ============================================================== --}}
<div id="modal-pillar"
    class="fixed inset-0 z-50 items-center justify-center p-4 sm:p-6 overflow-y-auto hidden">

    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"
        onclick="closePillarModal()"></div>

    <div class="relative w-full max-w-3xl bg-white rounded-2xl shadow-2xl z-10 flex flex-col my-auto">

        <!-- Header -->
        <div class="px-6 py-5 border-b border-surface-border flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-brand-navy">
                    Tambah Pilar Baru
                </h3>
                <p class="text-xs text-slate-500 mt-1">
                    Lengkapi informasi pilar keberlanjutan Astra.
                </p>
            </div>

            <button type="button" onclick="closePillarModal()"
                class="p-1.5 text-slate-400 hover:text-slate-700">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <!-- Form -->
        <form action="{{ route('admin.pillars.store') }}"
            method="POST"
            enctype="multipart/form-data"
            class="p-6 overflow-y-auto max-h-[70vh] flex flex-col gap-4">

            @csrf

            <!-- Name & Category -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold mb-1.5">Nama Pilar *</label>
                    <input type="text" name="name" required
                        class="w-full px-3 py-2.5 rounded-lg border border-surface-border text-xs">
                </div>

                <div>
                    <label class="block text-xs font-bold mb-1.5">Kategori</label>
                    <input type="text" name="category"
                        class="w-full px-3 py-2.5 rounded-lg border border-surface-border text-xs">
                </div>
            </div>


            <!-- Full Description -->
            <div>
                <label class="block text-xs font-bold mb-1.5">Deskripsi Lengkap</label>
                <textarea name="description" rows="4"
                    class="w-full px-3 py-2.5 rounded-lg border border-surface-border text-xs"></textarea>
            </div>

            <!-- Pillar Media Gallery -->
            <div>
                <label class="block text-xs font-bold text-brand-navy mb-2">
                    Pillar Gallery (Images & Videos)
                </label>

                <input
                    type="file"
                    name="media_files[]"
                    multiple
                    accept="image/*,video/mp4,video/webm,video/quicktime,video/x-msvideo"
                    class="w-full text-xs"
                >

                <p class="text-[11px] text-slate-400 mt-1">
                    You can select multiple images and videos.
                    Supported: JPG, PNG, WEBP, MP4, WEBM, MOV, AVI. Maximum 50 MB per file.
                </p>

                <div class="mt-3">
                    <label class="block text-xs font-bold text-brand-navy mb-2">
                        Video URL (Optional)
                    </label>

                    <input
                        type="url"
                        name="media_urls[]"
                        placeholder="https://www.youtube.com/watch?v=..."
                        class="w-full rounded-xl border border-slate-200 p-3 text-sm"
                    >
                </div>
            </div>

            <!-- Achievements -->
            <div>
                <label class="block text-xs font-bold mb-1.5">Achievements</label>
                <textarea name="achievements" rows="3"
                    class="w-full px-3 py-2.5 rounded-lg border border-surface-border text-xs"></textarea>
            </div>

            <!-- Sort Order & Status -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold mb-1.5">Sort Order</label>
                    <input type="number" name="sort_order" value="0" min="0"
                        class="w-full px-3 py-2.5 rounded-lg border border-surface-border text-xs">
                </div>
            </div>

            <!-- Footer -->
            <div class="pt-4 border-t border-surface-border flex justify-end gap-2">
                <button type="button" onclick="closePillarModal()"
                    class="px-4 py-2 rounded-lg border border-surface-border text-xs font-semibold">
                    Batal
                </button>

                <button type="submit"
                    class="px-5 py-2 bg-brand-orange text-white rounded-lg text-xs font-bold">
                    Simpan Pilar
                </button>
            </div>

        </form>
    </div>
</div>


<!-- ================= FAQ ADD MODAL ================= -->

{{-- ==============================================================
     MODAL: Add FAQ
     ============================================================== --}}
<div id="modal-faq-add"
    class="fixed inset-0 z-50 items-center justify-center p-4 sm:p-6 overflow-y-auto hidden">

    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"
        onclick="closeFaqAddModal()"></div>

    <div class="relative w-full max-w-2xl bg-white rounded-2xl shadow-2xl z-10 flex flex-col my-auto">

        <!-- Header -->
        <div class="px-6 py-5 border-b border-surface-border flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-brand-navy">Tambah FAQ Baru</h3>
                <p class="text-xs text-slate-500 mt-1">
                    Tambahkan pertanyaan dan jawaban untuk warga desa.
                </p>
            </div>

            <button type="button" onclick="closeFaqAddModal()"
                class="p-1.5 text-slate-400 hover:text-slate-700">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <!-- Form -->
        <form action="{{ route('admin.faqs.store') }}"
            method="POST"
            class="p-6 overflow-y-auto max-h-[70vh] flex flex-col gap-4">

            @csrf

            <div>
                <label class="block text-xs font-bold mb-1.5">Question *</label>
                <input type="text" name="question" required maxlength="255"
                    class="w-full px-3 py-2.5 rounded-lg border border-surface-border text-xs"
                    placeholder="Masukkan pertanyaan warga...">
            </div>

            <div>
                <label class="block text-xs font-bold mb-1.5">Answer *</label>
                <textarea name="answer" required rows="5"
                    class="w-full px-3 py-2.5 rounded-lg border border-surface-border text-xs"
                    placeholder="Masukkan jawaban..."></textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold mb-1.5">Category</label>
                    <input type="text" name="category" maxlength="100"
                        class="w-full px-3 py-2.5 rounded-lg border border-surface-border text-xs"
                        placeholder="Contoh: Layanan Desa">
                </div>

                <div>
                    <label class="block text-xs font-bold mb-1.5">Sort Order</label>
                    <input type="number" name="sort_order" value="0" min="0"
                        class="w-full px-3 py-2.5 rounded-lg border border-surface-border text-xs">
                </div>
            </div>

            <div>
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" value="1" checked>
                    <span class="text-xs font-semibold">Active</span>
                </label>
            </div>

            <!-- Footer -->
            <div class="pt-4 border-t border-surface-border flex justify-end gap-2">
                <button type="button" onclick="closeFaqAddModal()"
                    class="px-4 py-2 rounded-lg border border-surface-border text-xs font-semibold">
                    Batal
                </button>

                <button type="submit"
                    class="px-5 py-2 bg-brand-orange text-white rounded-lg text-xs font-bold">
                    Simpan FAQ
                </button>
            </div>

        </form>
    </div>
</div>


<!-- ================= FAQ EDIT MODAL ================= -->

{{-- ==============================================================
     MODAL: Edit FAQ
     ============================================================== --}}
<div id="modal-faq-edit"
    class="fixed inset-0 z-50 items-center justify-center p-4 sm:p-6 overflow-y-auto hidden">

    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"
        onclick="closeFaqEditModal()"></div>

    <div class="relative w-full max-w-2xl bg-white rounded-2xl shadow-2xl z-10 flex flex-col my-auto">

        <div class="px-6 py-5 border-b border-surface-border flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-brand-navy">Edit FAQ</h3>
                <p class="text-xs text-slate-500 mt-1">Update pertanyaan dan jawaban.</p>
            </div>

            <button type="button" onclick="closeFaqEditModal()"
                class="p-1.5 text-slate-400 hover:text-slate-700">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <form id="form-faq-edit" method="POST"
            class="p-6 overflow-y-auto max-h-[70vh] flex flex-col gap-4">

            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold mb-1.5">Question *</label>
                <input type="text" id="edit-faq-question" name="question"
                    required maxlength="255"
                    class="w-full px-3 py-2.5 rounded-lg border border-surface-border text-xs">
            </div>

            <div>
                <label class="block text-xs font-bold mb-1.5">Answer *</label>
                <textarea id="edit-faq-answer" name="answer" required rows="5"
                    class="w-full px-3 py-2.5 rounded-lg border border-surface-border text-xs"></textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold mb-1.5">Category</label>
                    <input type="text" id="edit-faq-category" name="category"
                        maxlength="100"
                        class="w-full px-3 py-2.5 rounded-lg border border-surface-border text-xs">
                </div>

                <div>
                    <label class="block text-xs font-bold mb-1.5">Sort Order</label>
                    <input type="number" id="edit-faq-sort-order" name="sort_order"
                        min="0"
                        class="w-full px-3 py-2.5 rounded-lg border border-surface-border text-xs">
                </div>
            </div>

            <div>
                <label class="flex items-center gap-2">
                    <input type="checkbox" id="edit-faq-active" name="is_active" value="1">
                    <span class="text-xs font-semibold">Active</span>
                </label>
            </div>

            <div class="pt-4 border-t border-surface-border flex justify-end gap-2">
                <button type="button" onclick="closeFaqEditModal()"
                    class="px-4 py-2 rounded-lg border border-surface-border text-xs font-semibold">
                    Batal
                </button>

                <button type="submit"
                    class="px-5 py-2 bg-brand-orange text-white rounded-lg text-xs font-bold">
                    Update FAQ
                </button>
            </div>

        </form>
    </div>
</div>




            <!-- ================= PILLAR EDIT MODAL ================= -->

{{-- ==============================================================
     MODAL: Edit pillar
     ============================================================== --}}
<div id="modal-edit-pillar"
    class="fixed inset-0 z-50 items-center justify-center p-4 sm:p-6 overflow-y-auto hidden">

    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"
        onclick="closePillarEditModal()"></div>

    <div class="relative w-full max-w-3xl bg-white rounded-2xl shadow-2xl z-10 flex flex-col my-auto">

        <!-- Header -->
        <div class="px-6 py-5 border-b border-surface-border flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-brand-navy">Edit Sustainability Pillar</h3>
                <p class="text-xs text-slate-500 mt-1">Perbarui informasi pilar keberlanjutan Astra.</p>
            </div>

            <button type="button" onclick="closePillarEditModal()"
                class="p-1.5 text-slate-400 hover:text-slate-700">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <!-- Form -->
        <form id="form-edit-pillar" method="POST" enctype="multipart/form-data"
            class="p-6 overflow-y-auto max-h-[70vh] flex flex-col gap-4">

            @csrf
            @method('PUT')

            <!-- Name & Category -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold mb-1.5">Nama Pilar *</label>
                    <input type="text" name="name" id="edit-pillar-name" required
                        class="w-full px-3 py-2.5 rounded-lg border border-surface-border text-xs">
                </div>

                <div>
                    <label class="block text-xs font-bold mb-1.5">Kategori</label>
                    <input type="text" name="category" id="edit-pillar-category"
                        class="w-full px-3 py-2.5 rounded-lg border border-surface-border text-xs">
                </div>
            </div>


            <!-- Full Description -->
            <div>
                <label class="block text-xs font-bold mb-1.5">Deskripsi Lengkap</label>
                <textarea name="description" id="edit-pillar-description" rows="4"
                    class="w-full px-3 py-2.5 rounded-lg border border-surface-border text-xs"></textarea>
            </div>


            <!-- Existing Pillar Gallery -->
            <div>
                <label class="block text-xs font-bold mb-2">
                    Current Gallery
                </label>

                <div id="edit-pillar-media-gallery"
                    class="grid grid-cols-2 md:grid-cols-3 gap-3 mb-4">

                    <p class="text-xs text-slate-400 col-span-full">
                        No media available.
                    </p>

                </div>

                <label class="block text-xs font-bold mb-2">
                    Add More Images & Videos
                </label>

                <input
                    type="file"
                    name="media_files[]"
                    multiple
                    accept="image/*,video/mp4,video/webm,video/quicktime,video/x-msvideo"
                    class="w-full text-xs"
                >

                <p class="text-[11px] text-slate-400 mt-1">
                    Select multiple images or videos. Maximum 50 MB per file.
                </p>

                <div class="mt-3">
                    <label class="block text-xs font-bold mb-2">
                        Add Video URL (Optional)
                    </label>

                    <input
                        type="url"
                        name="media_urls[]"
                        placeholder="https://www.youtube.com/watch?v=..."
                        class="w-full rounded-xl border border-slate-200 p-3 text-sm"
                    >
                </div>
            </div>

            <!-- Achievements -->
            <div>
                <label class="block text-xs font-bold mb-1.5">Achievements</label>
                <textarea name="achievements" id="edit-pillar-achievements" rows="3"
                    class="w-full px-3 py-2.5 rounded-lg border border-surface-border text-xs"></textarea>
            </div>

            <!-- Sort Order & Status -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold mb-1.5">Sort Order</label>
                    <input type="number" name="sort_order" id="edit-pillar-sort-order"
                        min="0"
                        class="w-full px-3 py-2.5 rounded-lg border border-surface-border text-xs">
                </div>
            </div> <!-- End Sort Order & Status grid -->

            <!-- Edit Pillar form actions -->
            <!-- Footer -->
            <div class="pt-4 border-t border-surface-border flex justify-end gap-2">
                <button type="button" onclick="closePillarEditModal()"
                    class="px-4 py-2 rounded-lg border border-surface-border text-xs font-semibold">
                    Batal
                </button>

                <button type="submit"
                    class="px-5 py-2 bg-brand-orange text-white rounded-lg text-xs font-bold">
                    Simpan Perubahan
                </button>
            </div>

        </form>
    </div>
</div>

<!-- ================= END MODAL LAYER ================= -->

            <!-- ================= VIEW 7: KABAR & AGENDA ================= -->

            {{-- ==============================================================
                 VIEW: News and agenda (list built by renderNews)
                 ============================================================== --}}
            <div id="view-news" class="module-view view-content hidden flex-col gap-6">
                <div class="bg-white rounded-xl border border-surface-border p-6 shadow-sm">
                    <div class="flex items-center justify-between mb-5 pb-4 border-b border-surface-border">
                        <div>
                            <h2 class="text-lg font-bold text-brand-navy">Kabar &amp; Agenda Kepongpongan</h2>
                            <p class="text-xs text-slate-500">Artikel kegiatan, musrenbang desa, dan siaran pers kuwu.
                            </p>
                        </div>
                        <button onclick="openNewsAddModal()"
                            class="px-4 py-2 rounded-lg bg-brand-navy hover:bg-brand-navy-dark text-white text-xs font-bold flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[18px]">edit_note</span>
                            <span> Tulis Berita</span>
                        </button>
                    </div>
                    <div class="flex flex-col divide-y divide-surface-border" id="news-container">
                        <!-- Populated via JS -->
                    </div>
                </div>
            </div>

            <!-- ================= VIEW 8: FAQ & MODERASI ================= -->

            {{-- ==============================================================
                 VIEW: FAQ moderation (list built by renderFaq)
                 ============================================================== --}}
            <div id="view-faq" class="module-view view-content hidden flex-col gap-6">
                <div class="bg-white rounded-xl border border-surface-border p-6 shadow-sm">

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5 pb-4 border-b border-surface-border">
    <div>
        <h2 class="text-lg font-bold text-brand-navy">Moderasi Tanya Jawab (FAQ Warga)</h2>
        <p class="text-xs text-slate-500">
            Pertanyaan dan jawaban seputar layanan desa.
        </p>
    </div>

    <button type="button"
        onclick="openFaqAddModal()"
        class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-brand-navy text-white text-sm font-bold hover:bg-navy-dark transition-all">
        <span class="material-symbols-outlined text-[18px]">add</span>
        Tambah FAQ
    </button>
</div>

                    <div class="flex flex-col gap-4" id="faq-container">
                        <!-- FAQ items populated via JS -->
                    </div>
                </div>
            </div>

<!-- ================= VIEW 9: WEBSITE SETTINGS ================= -->

{{-- ==============================================================
     VIEW: Website settings (header, footer and admin logos)
     ============================================================== --}}
<div id="view-settings" class="module-view view-content hidden flex-col gap-6">

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="bg-white rounded-xl border border-surface-border p-6 shadow-sm">

            <div class="mb-6 pb-4 border-b border-surface-border">
                <h2 class="text-lg font-bold text-brand-navy">
                    Pengaturan Website
                </h2>
                <p class="text-xs text-slate-500 mt-1">
                    Kelola logo Header, Footer, dan Admin Dashboard.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <!-- HEADER LOGO -->
                <div class="border border-surface-border rounded-xl p-5">
                    <h3 class="font-bold text-brand-navy mb-3">Header Logo</h3>

                    <div class="h-32 bg-slate-50 rounded-lg flex items-center justify-center mb-4">
                        <img id="preview-header"
                            src="{{ !empty($settings['header_logo']) ? asset('storage/' . $settings['header_logo']) : asset('images/LOGO SERA.png') }}"
                            class="max-h-20 max-w-full object-contain">
                    </div>

                    <label class="block text-xs font-semibold text-slate-600 mb-2">
                        Choose Header Logo
                    </label>

                    <input type="file" name="header_logo" accept="image/png,image/jpeg,image/webp"
                        onchange="previewLogo(event, 'preview-header')"
                        class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-blue-50 file:text-brand-navy file:font-semibold">
                </div>

                <!-- FOOTER LOGO -->
                <div class="border border-surface-border rounded-xl p-5">
                    <h3 class="font-bold text-brand-navy mb-3">Footer Logo</h3>

                    <div class="h-32 bg-slate-50 rounded-lg flex items-center justify-center mb-4">
                        <img id="preview-footer"
                            src="{{ !empty($settings['footer_logo']) ? asset('storage/' . $settings['footer_logo']) : asset('images/LOGO SERA DARK.png') }}"
                            class="max-h-20 max-w-full object-contain">
                    </div>

                    <label class="block text-xs font-semibold text-slate-600 mb-2">
                        Choose Footer Logo
                    </label>

                    <input type="file" name="footer_logo" accept="image/png,image/jpeg,image/webp"
                        onchange="previewLogo(event, 'preview-footer')"
                        class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-blue-50 file:text-brand-navy file:font-semibold">
                </div>

                <!-- ADMIN LOGO -->
                <div class="border border-surface-border rounded-xl p-5">
                    <h3 class="font-bold text-brand-navy mb-3">Admin Dashboard Logo</h3>

                    <div class="h-32 bg-slate-50 rounded-lg flex items-center justify-center mb-4">
                        <img id="preview-admin"
                            src="{{ !empty($settings['admin_logo']) ? asset('storage/' . $settings['admin_logo']) : asset('images/LOGO SERA DARK.png') }}"
                            class="max-h-20 max-w-full object-contain">
                    </div>

                    <label class="block text-xs font-semibold text-slate-600 mb-2">
                        Choose Admin Logo
                    </label>

                    <input type="file" name="admin_logo" accept="image/png,image/jpeg,image/webp"
                        onchange="previewLogo(event, 'preview-admin')"
                        class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-blue-50 file:text-brand-navy file:font-semibold">
                </div>

            </div>

            <div class="mt-6 pt-5 border-t border-surface-border flex justify-end">
                <button type="submit"
                    class="px-6 py-2.5 rounded-lg bg-brand-orange hover:bg-brand-orange-hover text-white text-sm font-bold transition-all shadow-sm flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">save</span>
                    Save Changes
                </button>
            </div>

        </div>
    </form>
</div>

        </main>
    </div>

    <!-- ====================================================================
       MODAL 1: TAMBAH KONTEN / SLIDE HERO BARU (DENGAN PHOTO PREVIEW & UPLOAD)
       ==================================================================== -->

    {{-- ==============================================================
         MODAL: Add hero slide or facility (shared form)
         ============================================================== --}}
    <div id="modal-add-item" class="fixed inset-0 z-50 items-center justify-center p-4 sm:p-6 overflow-y-auto hidden">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" onclick="closeAllModals()"></div>
        <div
            class="relative w-full max-w-2xl bg-white rounded-2xl shadow-2xl border border-surface-border overflow-hidden z-10 flex flex-col my-auto">
            <!-- Header -->
            <div
                class="px-6 py-5 border-b border-surface-border bg-gradient-to-r from-surface-muted to-white flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div
                        class="w-10 h-10 rounded-xl bg-brand-navy text-white flex items-center justify-center shadow-md shrink-0">
                        <span class="material-symbols-outlined text-[22px]">add_photo_alternate</span>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-brand-navy" id="modal-add-title">Tambah Konten Baru - Slide
                            Hero</h3>
                        <p class="text-xs text-slate-500">Unggah foto dan isi deskripsi konten yang akan ditampilkan.
                        </p>
                    </div>
                </div>
                <button onclick="closeAllModals()" class="p-1.5 text-slate-400 hover:text-slate-700 rounded-lg">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>

            <!-- Form Body -->
            <form class="p-6 overflow-y-auto max-h-[calc(85vh-130px)] flex flex-col gap-4 text-xs font-body"
                id="form-add-item" action="{{ route('admin.hero-slides.store') }}" method="POST"
                enctype="multipart/form-data">

                @csrf
                <!-- Photo Preview & Upload Box -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="block text-xs font-bold text-brand-navy">Foto / Gambar Pratinjau <span
                                class="text-rose-500">*</span></label>
                        <span class="text-[11px] text-slate-400">Rasio 16:9 • Resolusi Optimal</span>
                    </div>
                    <div
                        class="relative w-full h-44 rounded-xl border-2 border-dashed border-brand-navy/30 bg-surface-muted overflow-hidden group">
                        <img id="add-img-preview"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuAJWzkm1ux4cEhnVNvBMX2jTbEtCaY0IZiqZHUlO-QvNqS_NchrRPCUcJ7CuQc7hjrkVdQEobviPstR5JuesXMOF7ARcw2DQcFB5gtP3vo6ML2RIChn9hOjp-vSWv7gIWNQAcr9cUfrRQxm-Wyo1g2Qvcsiz_pzQ3wNbdAgg9IHO480vszcwOcG_K3D-SOxD_cQxzF2G0WbCS_oXf1J_PEh_SAC8vMc9GoXg9gkQQ4"
                            alt="Preview Gambar" class="w-full h-full object-cover">
                        <!-- Hover Controls -->
                        <div
                            class="absolute inset-0 bg-slate-900/50 backdrop-blur-[2px] opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-3">
                            <label
                                class="px-3.5 py-2 bg-white hover:bg-slate-100 text-brand-navy font-bold text-xs rounded-lg shadow-sm cursor-pointer flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-[16px]">photo_camera</span>
                                <span>Pilih Foto Baru</span>
                                <input type="file" name="image" accept="image/*" class="hidden"
                                    onchange="previewFile(event, 'add-img-preview', 'add-img-url')">
                            </label>
                            <button type="button" onclick="resetImage('add-img-preview', 'add-img-url')"
                                class="px-3 py-2 bg-rose-600 hover:bg-rose-700 text-white font-semibold text-xs rounded-lg shadow-sm flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-[16px]">delete</span>
                                <span>Hapus</span>
                            </button>
                        </div>
                        <div
                            class="absolute bottom-2 left-2 bg-slate-900/70 text-white px-2 py-0.5 rounded text-[10px] font-mono flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                            <span>Preview Terpasang</span>
                        </div>
                    </div>
                    <!-- URL Fallback Input -->
                    <div class="mt-2 flex items-center gap-2">
                        <span class="text-slate-400 text-[11px]">URL Foto:</span>
                        <input type="url" id="add-img-url" name="image_url"
                            class="flex-1 px-3 py-1.5 bg-white border border-surface-border rounded-lg text-xs"
                            placeholder="https://example.com/image.jpg"
                            onchange="updatePreviewFromUrl(this.value, 'add-img-preview')">
                    </div>
                </div>

                <!-- Title -->
                <div>
                    <label class="block text-xs font-bold text-brand-navy mb-1.5" for="add-title">Judul Utama <span
                            class="text-rose-500">*</span></label>
                    <input type="text" id="add-title" name="title" required
                        placeholder="Contoh: Pesona Wisata &amp; Budaya Desa Kepongpongan"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-surface-border text-xs font-bold text-slate-800 focus:outline-none focus:border-brand-navy">
                </div>

                <!-- Category & Status -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-brand-navy mb-1.5" for="add-category">Kategori /
                            Eyebrow</label>
                        <input type="text" id="add-category" name="category" list="facility-categories"
                            placeholder="Contoh: Pemerintahan, Kesehatan, Pendidikan..."
                            class="w-full px-3 py-2 rounded-xl border border-surface-border text-xs font-semibold text-slate-800">

                        <datalist id="facility-categories">
                            <option value="Pemerintahan">
                            <option value="Kesehatan">
                            <option value="Pendidikan">
                            <option value="Lingkungan">
                            <option value="Ekonomi & UMKM">
                            <option value="Olahraga">
                            <option value="Keagamaan">
                            <option value="Sosial & Budaya">
                        </datalist>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-brand-navy mb-1.5" for="add-status">Status
                            Penayangan</label>
                        <select id="add-status" name="is_active"
                            class="w-full px-3 py-2 rounded-xl border border-surface-border text-xs font-bold text-slate-800">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>
                </div>



<!-- Facility Video Fields -->
<div id="add-facility-video-fields" class="hidden space-y-3">
    <div>
        <label class="block text-xs font-bold text-brand-navy mb-1.5">
            Upload Video
        </label>
        <input type="file" name="video"
            accept="video/mp4,video/webm,video/quicktime"
            class="w-full px-3 py-2 border border-surface-border rounded-lg text-xs">
        <p class="text-[11px] text-slate-400 mt-1">
            MP4, WebM, MOV. Maksimal 50MB.
        </p>
    </div>

    <div>
        <label class="block text-xs font-bold text-brand-navy mb-1.5">
            Video URL
        </label>
        <input type="url" name="video_url"
            placeholder="https://example.com/video.mp4"
            class="w-full px-3 py-2 border border-surface-border rounded-lg text-xs">
    </div>
</div>
                <!-- Description -->
                <div>
                    <label class="block text-xs font-bold text-brand-navy mb-1.5" for="add-desc">Deskripsi
                        Singkat</label>
                    <textarea id="add-desc" name="description" rows="4"
                        placeholder="Uraikan penjelasan ringkas slide atau fasilitas..."
                        class="w-full px-3.5 py-2.5 rounded-xl border border-surface-border text-xs text-slate-700 resize-none">Sinergi kemitraan terpadu membina potensi desa dan memperkuat kemandirian warga.</textarea>
                </div>
                <!-- Footer Actions -->
                <div class="pt-4 border-t border-surface-border flex items-center justify-end gap-2.5">
                    <button type="button" onclick="closeAllModals()"
                        class="px-4 py-2 rounded-xl border border-surface-border text-xs font-semibold text-slate-600 hover:bg-slate-100">Batal</button>
                    <button type="submit"
                        class="px-5 py-2 rounded-xl bg-[#F16421] hover:bg-[#D94F0E] text-white text-xs font-bold shadow-md flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]">cloud_upload</span>
                        <span>Simpan &amp; Publikasikan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- =========================================================
     FACILITY ADD MODAL - INDEPENDENT FORM
========================================================= -->

<div id="modal-facility-add"
    class="fixed inset-0 z-[60] hidden items-center justify-center p-4 sm:p-6 overflow-y-auto">

    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"
        onclick="closeAllModals()"></div>

    <div class="relative w-full max-w-3xl bg-white rounded-2xl shadow-2xl z-10 flex flex-col my-auto">

        <!-- Header -->
        <div class="px-6 py-5 border-b border-surface-border flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-brand-navy text-white flex items-center justify-center">
                    <span class="material-symbols-outlined">add_business</span>
                </div>

                <div>
                    <h3 class="text-base font-bold text-brand-navy">
                        Tambah Fasilitas Baru
                    </h3>
                    <p class="text-xs text-slate-500">
                        Tambahkan informasi dan galeri media fasilitas desa.
                    </p>
                </div>
            </div>

            <button type="button" onclick="closeAllModals()"
                class="p-1.5 text-slate-400 hover:text-slate-700 rounded-lg">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <!-- Form -->
        <form id="form-facility-add"
            action="{{ route('admin.facilities.store') }}"
            method="POST"
            enctype="multipart/form-data"
            class="p-6 overflow-y-auto max-h-[75vh] flex flex-col gap-5 text-xs">

            @csrf

            <!-- Facility Name -->
            <div>
                <label class="block font-bold text-brand-navy mb-1.5">
                    Nama Fasilitas <span class="text-rose-500">*</span>
                </label>

                <input type="text"
                    name="name"
                    required
                    maxlength="150"
                    placeholder="Contoh: Balai Desa Kepongpongan"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-surface-border text-sm focus:outline-none focus:border-brand-navy">
            </div>

            <!-- Category and Status -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                <div>
                    <label class="block font-bold text-brand-navy mb-1.5">
                        Kategori
                    </label>

                    <input type="text"
                        name="category"
                        list="facility-categories"
                        placeholder="Contoh: Pendidikan"
                        class="w-full px-3 py-2.5 rounded-xl border border-surface-border">

                    <datalist id="facility-categories">
                        <option value="Pemerintahan">
                        <option value="Kesehatan">
                        <option value="Pendidikan">
                        <option value="Lingkungan">
                        <option value="Ekonomi & UMKM">
                        <option value="Olahraga">
                        <option value="Keagamaan">
                        <option value="Sosial & Budaya">
                    </datalist>
                </div>


            </div>


            <!-- Short Description -->
            <div>
                <label class="block font-bold text-brand-navy mb-1.5">
                    Deskripsi Singkat
                </label>

                <textarea name="short_description"
                    rows="2"
                    maxlength="255"
                    placeholder="Deskripsi singkat untuk kartu fasilitas..."
                    class="w-full px-3.5 py-2.5 rounded-xl border border-surface-border resize-none"></textarea>
            </div>

            <!-- Full Description -->
            <div>
                <label class="block font-bold text-brand-navy mb-1.5">
                    Deskripsi Lengkap
                </label>

                <textarea name="description"
                    rows="4"
                    placeholder="Jelaskan informasi lengkap fasilitas..."
                    class="w-full px-3.5 py-2.5 rounded-xl border border-surface-border resize-y"></textarea>
            </div>

            <!-- Media Gallery -->
            <div class="p-4 rounded-xl border border-brand-navy/20 bg-slate-50 space-y-3">

                <div>
                    <h4 class="font-bold text-brand-navy text-sm">
                        Galeri Foto & Video
                    </h4>
                    <p class="text-slate-500 mt-1">
                        Pilih beberapa foto atau video sekaligus.
                    </p>
                </div>

                <div>
                    <label class="block font-bold text-brand-navy mb-1.5">
                        Upload Media
                    </label>

                    <input type="file"
                        id="facility-add-media-files"
                        name="media_files[]"
                        multiple
                        accept="image/jpeg,image/png,image/webp,video/mp4,video/webm,video/quicktime,video/x-msvideo"
                        class="w-full px-3 py-3 rounded-lg border border-surface-border bg-white">

                    <p class="text-[11px] text-slate-400 mt-1">
                        Foto: JPG, PNG, WebP. Video: MP4, WebM, MOV, AVI.
                        Maksimal 50MB per file.
                    </p>
                </div>

                <div id="facility-add-media-preview"
                    class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                </div>

                <div class="border-t border-slate-200 pt-3">

                    <label class="block font-bold text-brand-navy mb-1.5">
                        Video URL
                    </label>

                    <div id="facility-add-video-urls" class="space-y-2">

                        <input type="url"
                            name="media_urls[]"
                            placeholder="https://example.com/video.mp4"
                            class="w-full px-3 py-2.5 rounded-lg border border-surface-border bg-white">

                    </div>

                    <button type="button"
                        onclick="addFacilityVideoUrlField()"
                        class="mt-2 text-brand-navy font-bold flex items-center gap-1 hover:text-brand-orange">

                        <span class="material-symbols-outlined text-base">add_circle</span>
                        Tambah URL Video
                    </button>

                </div>
            </div>

            <!-- Additional Information -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                <div>
                    <label class="block font-bold text-brand-navy mb-1.5">
                        Alamat
                    </label>

                    <input type="text"
                        name="address"
                        maxlength="255"
                        placeholder="Alamat fasilitas"
                        class="w-full px-3 py-2.5 rounded-xl border border-surface-border">
                </div>

                <div>
                    <label class="block font-bold text-brand-navy mb-1.5">
                        Jam Operasional
                    </label>

                    <input type="text"
                        name="operating_hours"
                        maxlength="255"
                        placeholder="Contoh: Senin - Jumat, 08.00 - 16.00"
                        class="w-full px-3 py-2.5 rounded-xl border border-surface-border">
                </div>

                <div>
                    <label class="block font-bold text-brand-navy mb-1.5">
                        Kontak
                    </label>

                    <input type="text"
                        name="contact"
                        maxlength="255"
                        placeholder="Nomor telepon atau kontak pengelola"
                        class="w-full px-3 py-2.5 rounded-xl border border-surface-border">
                </div>

                <div>
                    <label class="block font-bold text-brand-navy mb-1.5">
                        Urutan Tampilan
                    </label>

                    <input type="number"
                        name="sort_order"
                        min="0"
                        value="0"
                        class="w-full px-3 py-2.5 rounded-xl border border-surface-border">
                </div>

            </div>

            <!-- Footer -->
            <div class="pt-4 border-t border-surface-border flex justify-end gap-2.5">

                <button type="button"
                    onclick="closeAllModals()"
                    class="px-4 py-2.5 rounded-xl border border-surface-border text-slate-600 font-semibold hover:bg-slate-100">
                    Batal
                </button>

                <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-[#F16421] hover:bg-[#D94F0E] text-white font-bold shadow-md flex items-center gap-1.5">

                    <span class="material-symbols-outlined text-base">cloud_upload</span>
                    Simpan Fasilitas
                </button>
            </div>

        </form>
    </div>
</div>

    <!-- ====================================================================
       MODAL 2: EDIT ITEM UNIVERSAL (INTERAKTIF GANTI FOTO, JUDUL, STATUS)
       ==================================================================== -->

    {{-- ==============================================================
         MODAL: Edit hero slide or facility (shared form)
         ============================================================== --}}
    <div id="modal-edit-item" class="fixed inset-0 z-50 items-center justify-center p-4 sm:p-6 overflow-y-auto hidden">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" onclick="closeAllModals()"></div>
        <div
            class="relative w-full max-w-2xl bg-white rounded-2xl shadow-2xl border border-surface-border overflow-hidden z-10 flex flex-col my-auto">
            <!-- Header -->
            <div
                class="px-6 py-5 border-b border-surface-border bg-gradient-to-r from-surface-muted to-white flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div
                        class="w-10 h-10 rounded-xl bg-brand-orange text-white flex items-center justify-center shadow-md shrink-0">
                        <span class="material-symbols-outlined text-[22px]">edit</span>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-base font-bold text-brand-navy">Edit Konten Item</h3>
                            <span id="edit-badge-type"
                                class="text-[10px] font-bold uppercase tracking-wider bg-brand-orange-light text-brand-orange px-2 py-0.5 rounded">Hero
                                Slide</span>
                        </div>
                        <p class="text-xs text-slate-500">Perbarui rincian, foto pratinjau, atau ubah status tayang.</p>
                    </div>
                </div>
                <button onclick="closeAllModals()" class="p-1.5 text-slate-400 hover:text-slate-700 rounded-lg">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>

            <!-- Edit Form Body -->
            <form class="p-6 overflow-y-auto max-h-[calc(85vh-130px)] flex flex-col gap-4 text-xs font-body"
                id="form-edit-item" method="POST" onsubmit="handleEditFormSubmit(event)" enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <input type="hidden" name="id" id="edit-item-id">
                <input type="hidden" id="edit-item-module">
                <!-- Photo Edit Section -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="block text-xs font-bold text-brand-navy">Foto Konten</label>
                        <span class="text-[11px] text-slate-400">Klik 'Ganti Foto' untuk memperbarui</span>
                    </div>
                    <div
                        class="relative w-full h-44 rounded-xl border border-surface-border bg-slate-100 overflow-hidden group">
                        <img id="edit-img-preview" src="" alt="Foto Konten" class="w-full h-full object-cover">
                        <!-- Edit Overlay Controls -->
                        <div
                            class="absolute inset-0 bg-slate-900/50 backdrop-blur-[2px] opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-3">
                            <label
                                class="px-3.5 py-2 bg-white hover:bg-slate-100 text-brand-navy font-bold text-xs rounded-lg shadow-sm cursor-pointer flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-[16px]">photo_camera</span>
                                <span>Ganti Foto</span>
                                <input type="file" name="image" accept="image/*" class="hidden"
                                    onchange="previewFile(event, 'edit-img-preview', 'edit-img-url')">
                            </label>
                        </div>
                        <div
                            class="absolute bottom-2 left-2 bg-slate-900/70 text-white px-2 py-0.5 rounded text-[10px] font-mono">
                            <span>Foto Aktif</span>
                        </div>
                    </div>
                    <!-- URL Input for Editing -->
                    <div class="mt-2 flex items-center gap-2">
                        <span class="text-slate-400 text-[11px]">URL Foto:</span>
                        <input type="url" id="edit-img-url"
                            class="flex-1 px-3 py-1.5 bg-white border border-surface-border rounded-lg text-xs"
                            onchange="updatePreviewFromUrl(this.value, 'edit-img-preview')">
                    </div>
                </div>

                <!-- Title -->
                <div>
                    <label class="block text-xs font-bold text-brand-navy mb-1.5" for="edit-title">Judul Item <span
                            class="text-rose-500">*</span></label>
                    <input type="text" id="edit-title" name="name" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-surface-border text-xs font-bold text-slate-800 focus:outline-none focus:border-brand-navy">
                </div>

                <!-- Category & Status -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-brand-navy mb-1.5" for="edit-category">Kategori /
                            Sub-judul</label>
                        <input type="text" id="edit-category" name="category"
                            class="w-full px-3 py-2 rounded-xl border border-surface-border text-xs text-slate-800 focus:outline-none focus:border-brand-navy">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-brand-navy mb-1.5" for="edit-status">Status Publikasi
                            (Enable / Disable)</label>
                        <select id="edit-status" name="is_active"
                            class="w-full px-3 py-2 rounded-xl border border-surface-border text-xs font-bold text-slate-800">
                            <option value="1">Aktif (Tampil di Website)</option>
                            <option value="0">Nonaktif (Disembunyikan)</option>
                        </select>
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <label class="block text-xs font-bold text-brand-navy mb-1.5" for="edit-desc">
                        Uraian / Keterangan
                    </label>
                    <textarea id="edit-desc" name="description" rows="3"
                        class="w-full px-3.5 py-2 rounded-xl border border-surface-border text-xs text-slate-700 resize-none focus:outline-none focus:border-brand-navy"></textarea>
                </div>

                <!-- Facility Video Fields -->
                <div id="edit-facility-video-fields" class="hidden space-y-3">
                    <div>
                        <label class="block text-xs font-bold text-brand-navy mb-1.5">
                            Upload Video
                        </label>
                        <input type="file" name="video"
                            accept="video/mp4,video/webm,video/quicktime,video/x-msvideo"
                            class="w-full px-3 py-2 rounded-xl border border-surface-border text-xs">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-brand-navy mb-1.5" for="edit-video-url">
                            URL Video
                        </label>
                        <input type="url" id="edit-video-url" name="video_url" placeholder="https://..."
                            class="w-full px-3 py-2 rounded-xl border border-surface-border text-xs">
                    </div>
                </div>

                <!-- Footer Actions -->
                <div class="pt-4 border-t border-surface-border flex items-center justify-end gap-2.5">
                    <button type="button" onclick="closeAllModals()"
                        class="px-4 py-2 rounded-xl border border-surface-border text-xs font-semibold text-slate-600 hover:bg-slate-100">Batal</button>
                    <button type="submit"
                        class="px-5 py-2 rounded-xl bg-brand-orange hover:bg-brand-orange-hover text-white text-xs font-bold shadow-md flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]">save</span>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- =========================================================
     FACILITY EDIT MODAL - INDEPENDENT
========================================================= -->

<div id="modal-facility-edit"
    class="fixed inset-0 z-[60] items-center justify-center p-4 sm:p-6 overflow-y-auto hidden">

    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"
        onclick="closeAllModals()"></div>

    <div class="relative w-full max-w-3xl bg-white rounded-2xl shadow-2xl z-10 flex flex-col my-auto">

        <!-- Header -->
        <div class="px-6 py-5 border-b border-surface-border flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-brand-navy">Edit Facility</h2>
                <p class="text-xs text-slate-500 mt-1">Update facility information and media gallery.</p>
            </div>

            <button type="button" onclick="closeAllModals()"
                class="text-slate-400 hover:text-rose-500">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <form id="form-facility-edit"
            method="POST"
            enctype="multipart/form-data"
            class="p-6 space-y-5">

            @csrf
            @method('PUT')

            <!-- Facility ID -->
            <input type="hidden" id="facility-edit-id">

            <!-- Name -->
            <div>
                <label class="block text-xs font-bold text-brand-navy mb-1.5">
                    Facility Name
                </label>
                <input type="text" name="name" id="facility-edit-name" required
                    class="w-full px-3 py-2.5 rounded-xl border border-surface-border text-sm">
            </div>

            <!-- Category and Status -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                <div>
                    <label class="block text-xs font-bold text-brand-navy mb-1.5">
                        Category
                    </label>
                    <input type="text" name="category" id="facility-edit-category"
                        list="facility-edit-categories"
                        class="w-full px-3 py-2.5 rounded-xl border border-surface-border text-sm">

                    <datalist id="facility-edit-categories">
                        <option value="Pendidikan">
                        <option value="Kesehatan">
                        <option value="Olahraga">
                        <option value="Umum">
                        <option value="Keagamaan">
                    </datalist>
                </div>


            </div>

            <!-- Short Description -->
            <div>
                <label class="block text-xs font-bold text-brand-navy mb-1.5">
                    Short Description
                </label>
                <textarea name="short_description" id="facility-edit-short-description"
                    rows="2"
                    class="w-full px-3 py-2.5 rounded-xl border border-surface-border text-sm"></textarea>
            </div>

            <!-- Full Description -->
            <div>
                <label class="block text-xs font-bold text-brand-navy mb-1.5">
                    Full Description
                </label>
                <textarea name="description" id="facility-edit-description"
                    rows="4"
                    class="w-full px-3 py-2.5 rounded-xl border border-surface-border text-sm"></textarea>
            </div>

            <!-- Existing Media -->
            <div class="border border-surface-border rounded-xl p-4">
                <h3 class="text-sm font-bold text-brand-navy mb-3">
                    Current Media Gallery
                </h3>

                <p class="text-xs text-slate-500 mb-3">
                    Select the media you want to remove.
                </p>

                <div id="facility-edit-existing-media"
                    class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                </div>
            </div>

            <!-- Upload New Media -->
            <div>
                <label class="block text-xs font-bold text-brand-navy mb-1.5">
                    Add New Images / Videos
                </label>

                <input type="file"
                    id="facility-edit-media-files"
                    name="media_files[]"
                    multiple
                    accept="image/*,video/mp4,video/webm,video/quicktime,video/x-msvideo"
                    class="w-full px-3 py-2.5 rounded-xl border border-surface-border text-xs">

                <div id="facility-edit-media-preview"
                    class="grid grid-cols-2 sm:grid-cols-3 gap-3 mt-3">
                </div>
            </div>

            <!-- Video URLs -->
            <div class="border border-surface-border rounded-xl p-4">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-xs font-bold text-brand-navy">
                        Video URLs
                    </h3>

                    <button type="button" onclick="addFacilityEditVideoUrlField()"
                        class="text-xs font-bold text-brand-orange hover:underline">
                        + Add Video URL
                    </button>
                </div>

                <div id="facility-edit-video-urls" class="space-y-2">
                </div>
            </div>

            <!-- Additional Information -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                <div>
                    <label class="block text-xs font-bold text-brand-navy mb-1.5">
                        Address
                    </label>
                    <input type="text" name="address" id="facility-edit-address"
                        class="w-full px-3 py-2.5 rounded-xl border border-surface-border text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-brand-navy mb-1.5">
                        Operating Hours
                    </label>
                    <input type="text" name="operating_hours" id="facility-edit-operating-hours"
                        class="w-full px-3 py-2.5 rounded-xl border border-surface-border text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-brand-navy mb-1.5">
                        Contact
                    </label>
                    <input type="text" name="contact" id="facility-edit-contact"
                        class="w-full px-3 py-2.5 rounded-xl border border-surface-border text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-brand-navy mb-1.5">
                        Sort Order
                    </label>
                    <input type="number" name="sort_order" id="facility-edit-sort-order"
                        min="0"
                        class="w-full px-3 py-2.5 rounded-xl border border-surface-border text-sm">
                </div>

            </div>

            <!-- Footer -->
            <div class="pt-4 border-t border-surface-border flex items-center justify-end gap-2.5">

                <button type="button" onclick="closeAllModals()"
                    class="px-4 py-2 rounded-xl border border-surface-border text-xs font-semibold text-slate-600 hover:bg-slate-100">
                    Batal
                </button>

                <button type="submit"
                    class="px-5 py-2 rounded-xl bg-brand-orange hover:bg-brand-orange-hover text-white text-xs font-bold shadow-md flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px]">save</span>
                    <span>Simpan Perubahan</span>
                </button>

            </div>

        </form>
    </div>
</div>

    <!-- =========================================================
     MODAL: TAMBAH / EDIT DESTINASI WISATA
========================================================= -->

    {{-- ==============================================================
         MODAL: Add or edit tourism destination (shared form)
         ============================================================== --}}
    <div id="modal-tourism" class="fixed inset-0 z-50 items-center justify-center p-4 sm:p-6 overflow-y-auto hidden">

        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeAllModals()"></div>

        <div class="relative w-full max-w-3xl bg-white rounded-2xl shadow-2xl z-10 flex flex-col my-auto">

            <!-- Header -->
            <div class="px-6 py-5 border-b border-surface-border flex items-center justify-between">
                <div>
                    <h3 id="tourism-modal-title" class="text-base font-bold text-brand-navy">
                        Tambah Destinasi Wisata
                    </h3>
                    <p class="text-xs text-slate-500 mt-1">
                        Lengkapi informasi destinasi dan reservasi tiket.
                    </p>
                </div>

                <button type="button" onclick="closeAllModals()" class="p-1.5 text-slate-400 hover:text-slate-700">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            <!-- Form -->
            <form id="form-tourism" action="{{ route('admin.tourism-destinations.store') }}" method="POST"
                enctype="multipart/form-data" class="p-6 overflow-y-auto max-h-[70vh] flex flex-col gap-4">

                @csrf

                <input type="hidden" name="_method" id="tourism-form-method" value="">
                <input type="hidden" id="tourism-destination-id">

                <!-- Name & Category -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold mb-1.5">Nama Destinasi *</label>
                        <input type="text" name="name" id="tourism-name" required maxlength="150"
                            class="w-full px-3 py-2.5 rounded-lg border border-surface-border text-xs">
                    </div>

                    <div>
                        <label class="block text-xs font-bold mb-1.5">Kategori</label>
                        <input type="text" name="category" id="tourism-category"
                            class="w-full px-3 py-2.5 rounded-lg border border-surface-border text-xs">
                    </div>
                </div>

                                <!-- TOURISM MEDIA GALLERY -->
                <div class="border border-slate-200 rounded-xl p-4 space-y-4">

                    <div>
                        <label class="block text-xs font-bold text-brand-navy mb-1.5">
                            Galeri Foto & Video
                        </label>
                        <p class="text-[11px] text-slate-400">
                            Upload beberapa foto atau video sekaligus.
                            Format foto JPG, PNG, WEBP. Video MP4, WEBM, MOV, AVI. Maksimal 50MB per file.
                        </p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold mb-1.5">
                            Upload Foto & Video
                        </label>

                        <input
                            type="file"
                            name="media_files[]"
                            id="tourism-media-files"
                            multiple
                            accept="image/jpeg,image/png,image/webp,video/mp4,video/webm,video/quicktime,video/x-msvideo"
                            class="w-full px-3 py-2 border border-surface-border rounded-lg text-xs"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-semibold mb-1.5">
                            Video URLs
                        </label>

                        <div id="tourism-media-url-list" class="space-y-2">
                            <input
                                type="url"
                                name="media_urls[]"
                                placeholder="https://example.com/video.mp4"
                                class="w-full px-3 py-2 border border-surface-border rounded-lg text-xs"
                            >
                        </div>

                        <button
                            type="button"
                            onclick="addTourismMediaUrl()"
                            class="mt-2 text-xs font-bold text-brand-navy hover:text-orange-600"
                        >
                            + Tambah Video URL
                        </button>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold mb-2">
                            Media Saat Ini
                        </label>

                        <div
                            id="tourism-existing-media"
                            class="grid grid-cols-2 sm:grid-cols-3 gap-3"
                        >
                            <p class="text-[11px] text-slate-400 col-span-full">
                                Media yang sudah tersimpan akan muncul di sini saat mengedit.
                            </p>
                        </div>
                    </div>

                </div>

                <!-- Short Description -->
                <div>
                    <label class="block text-xs font-bold mb-1.5">Deskripsi Singkat</label>
                    <textarea name="short_description" id="tourism-short-description" maxlength="255" rows="2"
                        class="w-full px-3 py-2.5 rounded-lg border border-surface-border text-xs"></textarea>
                </div>

                <!-- Full Description -->
                <div>
                    <label class="block text-xs font-bold mb-1.5">Deskripsi Lengkap</label>
                    <textarea name="description" id="tourism-description" rows="4"
                        class="w-full px-3 py-2.5 rounded-lg border border-surface-border text-xs"></textarea>
                </div>

                <!-- Address -->
                <div>
                    <label class="block text-xs font-bold mb-1.5">Alamat</label>
                    <input type="text" name="address" id="tourism-address"
                        class="w-full px-3 py-2.5 rounded-lg border border-surface-border text-xs">
                </div>

                <!-- Maps & Opening Hours -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold mb-1.5">Google Maps URL</label>
                        <input type="url" name="maps_url" id="tourism-maps-url"
                            class="w-full px-3 py-2.5 rounded-lg border border-surface-border text-xs">
                    </div>

                    <div>
                        <label class="block text-xs font-bold mb-1.5">Jam Operasional</label>
                        <input type="text" name="opening_hours" id="tourism-opening-hours" placeholder="08:00 - 17:00"
                            class="w-full px-3 py-2.5 rounded-lg border border-surface-border text-xs">
                    </div>
                </div>

                <!-- Prices -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold mb-1.5">Harga Tiket Masuk</label>
                        <input type="number" name="entrance_fee" id="tourism-entrance-fee" min="0" step="0.01"
                            class="w-full px-3 py-2.5 rounded-lg border border-surface-border text-xs">
                    </div>

                    <div>
                        <label class="block text-xs font-bold mb-1.5">Harga Reservasi / Orang *</label>
                        <input type="number" name="price_per_person" id="tourism-price" min="0" step="0.01" required
                            class="w-full px-3 py-2.5 rounded-lg border border-surface-border text-xs">
                    </div>
                </div>

                <!-- Google Form -->
                <div>
                    <label class="block text-xs font-bold mb-1.5">Google Form Reservasi *</label>
                    <input type="url" name="booking_contact" id="tourism-booking-contact"
                        placeholder="https://forms.google.com/..." required
                        class="w-full px-3 py-2.5 rounded-lg border border-surface-border text-xs">
                </div>

                <!-- Sort Order & Status -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold mb-1.5">Urutan Tampilan</label>
                        <input type="number" name="sort_order" id="tourism-sort-order" min="0" value="0"
                            class="w-full px-3 py-2.5 rounded-lg border border-surface-border text-xs">
                    </div>
                </div>

                <!-- Footer -->
                <div class="pt-4 border-t border-surface-border flex justify-end gap-2">
                    <button type="button" onclick="closeAllModals()"
                        class="px-4 py-2 rounded-lg border border-surface-border text-xs font-semibold">
                        Batal
                    </button>

                    <button type="submit" class="px-5 py-2 rounded-lg bg-[#F16421] hover:bg-[#D94F0E] text-white text-xs font-bold">
                        Simpan Destinasi
                    </button>
                </div>

            </form>
        </div>
    </div>

    <!-- ================= NEWS ADD MODAL ================= -->

{{-- ==============================================================
     MODAL: Add news
     ============================================================== --}}
<div id="modal-news-add"
    class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">

    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[85vh] flex flex-col overflow-hidden">

        <div class="p-6 border-b border-surface-border flex justify-between items-center">
            <div>
                <h2 class="text-lg font-bold text-brand-navy">Tulis Berita Baru</h2>
                <p class="text-xs text-slate-500">Tambahkan artikel atau agenda desa.</p>
            </div>

            <button type="button" onclick="closeAllModals()"
                class="text-slate-400 hover:text-rose-500 text-xl">✕</button>
        </div>

        <form action="{{ route('admin.news.store') }}" method="POST"
            enctype="multipart/form-data" class="p-6 space-y-4 overflow-y-auto flex-1">

            @csrf

            <div>
                <label class="block text-xs font-bold mb-1">Judul Berita *</label>
                <input type="text" name="title" required
                    class="w-full border border-surface-border rounded-lg p-3 text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold mb-1">Slug</label>
                <input type="text" name="slug"
                    class="w-full border border-surface-border rounded-lg p-3 text-sm"
                    placeholder="Otomatis dari judul jika kosong">
            </div>

            <div>
                <label class="block text-xs font-bold mb-1">Kategori</label>
                <input type="text" name="category"
                    class="w-full border border-surface-border rounded-lg p-3 text-sm"
                    placeholder="Contoh: Kegiatan Desa">
            </div>

            <div>
                <label class="block text-xs font-bold mb-1">Ringkasan</label>
                <textarea name="excerpt" rows="2"
                    class="w-full border border-surface-border rounded-lg p-3 text-sm"></textarea>
            </div>

            <div>
                <label class="block text-xs font-bold mb-1">Isi Berita *</label>
                <textarea name="content" rows="6" required
                    class="w-full border border-surface-border rounded-lg p-3 text-sm"></textarea>
            </div>

<div class="space-y-3">
    <label class="block text-xs font-bold mb-1">Galeri Foto & Video</label>

    <div>
        <label class="block text-xs text-slate-500 mb-1">Upload Foto atau Video</label>
        <input type="file" name="media_files[]" multiple
            accept="image/jpeg,image/png,image/webp,video/mp4,video/webm,video/quicktime,video/x-msvideo"
            class="w-full border border-surface-border rounded-lg p-3 text-sm">
        <p class="text-[11px] text-slate-400 mt-1">
            Bisa pilih beberapa file sekaligus. Maksimal 50 MB per file.
        </p>
    </div>

    <div>
        <label class="block text-xs text-slate-500 mb-1">URL Video (Opsional)</label>
        <input type="url" name="media_urls[]"
            placeholder="https://www.youtube.com/watch?v=..."
            class="w-full border border-surface-border rounded-lg p-3 text-sm">
        <p class="text-[11px] text-slate-400 mt-1">
            Masukkan link video jika ingin menambahkan video dari URL.
        </p>
    </div>
</div>

            <div>
                <label class="block text-xs font-bold mb-1">Penulis</label>
                <input type="text" name="author"
                    class="w-full border border-surface-border rounded-lg p-3 text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold mb-1">Tanggal Publikasi</label>
                <input type="datetime-local" name="published_at"
                    class="w-full border border-surface-border rounded-lg p-3 text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold mb-1">Status *</label>
                <select name="status" required
                    class="w-full border border-surface-border rounded-lg p-3 text-sm">
                    <option value="draft">Draft</option>
                    <option value="published">Published</option>
                    <option value="scheduled">Scheduled</option>
                </select>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-surface-border">
                <button type="button" onclick="closeAllModals()"
                    class="px-5 py-2 rounded-lg border text-xs font-bold">
                    Batal
                </button>

                <button type="submit"
                    class="px-5 py-2 rounded-lg bg-[#F16421] hover:bg-[#D94F0E] text-white text-xs font-bold">
                    Simpan Berita
                </button>
            </div>

        </form>
    </div>
</div>


<!-- ================= NEWS EDIT MODAL ================= -->

{{-- ==============================================================
     MODAL: Edit news
     ============================================================== --}}
<div id="modal-news-edit"
    class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">

    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[85vh] flex flex-col overflow-hidden">

        <div class="p-6 border-b border-surface-border flex justify-between items-center">
            <div>
                <h2 class="text-lg font-bold text-brand-navy">Edit Berita</h2>
                <p class="text-xs text-slate-500">Perbarui informasi artikel.</p>
            </div>

            <button type="button" onclick="closeAllModals()"
                class="text-slate-400 hover:text-rose-500 text-xl">✕</button>
        </div>

        <form id="form-news-edit" method="POST"
            enctype="multipart/form-data" class="p-6 space-y-4 overflow-y-auto flex-1">

            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold mb-1">Judul Berita *</label>
                <input id="news-edit-title" type="text" name="title" required
                    class="w-full border border-surface-border rounded-lg p-3 text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold mb-1">Slug</label>
                <input id="news-edit-slug" type="text" name="slug"
                    class="w-full border border-surface-border rounded-lg p-3 text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold mb-1">Kategori</label>
                <input id="news-edit-category" type="text" name="category"
                    class="w-full border border-surface-border rounded-lg p-3 text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold mb-1">Ringkasan</label>
                <textarea id="news-edit-excerpt" name="excerpt" rows="2"
                    class="w-full border border-surface-border rounded-lg p-3 text-sm"></textarea>
            </div>

            <div>
                <label class="block text-xs font-bold mb-1">Isi Berita *</label>
                <textarea id="news-edit-content" name="content" rows="6" required
                    class="w-full border border-surface-border rounded-lg p-3 text-sm"></textarea>
            </div>

<div class="space-y-4">
    <label class="block text-xs font-bold">Galeri Foto & Video</label>

    <!-- Existing media -->
    <div>
        <p class="text-xs text-slate-500 mb-2">Media Saat Ini</p>
        <div id="edit-news-media-gallery"
            class="grid grid-cols-2 sm:grid-cols-3 gap-3">
            <p class="text-xs text-slate-400 col-span-full">
                Belum ada media.
            </p>
        </div>
    </div>

    <!-- Upload new media -->
    <div>
        <label class="block text-xs text-slate-500 mb-1">
            Tambah Foto atau Video
        </label>
        <input type="file" name="media_files[]" multiple
            accept="image/jpeg,image/png,image/webp,video/mp4,video/webm,video/quicktime,video/x-msvideo"
            class="w-full border border-surface-border rounded-lg p-3 text-sm">
        <p class="text-[11px] text-slate-400 mt-1">
            Bisa memilih beberapa file sekaligus. Maksimal 50 MB per file.
        </p>
    </div>

    <!-- Add video URL -->
    <div>
        <label class="block text-xs text-slate-500 mb-1">
            Tambah URL Video (Opsional)
        </label>
        <input type="url" name="media_urls[]"
            placeholder="https://www.youtube.com/watch?v=..."
            class="w-full border border-surface-border rounded-lg p-3 text-sm">
    </div>
</div>

            <div>
                <label class="block text-xs font-bold mb-1">Penulis</label>
                <input id="news-edit-author" type="text" name="author"
                    class="w-full border border-surface-border rounded-lg p-3 text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold mb-1">Tanggal Publikasi</label>
                <input id="news-edit-published" type="datetime-local" name="published_at"
                    class="w-full border border-surface-border rounded-lg p-3 text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold mb-1">Status *</label>
                <select id="news-edit-status" name="status" required
                    class="w-full border border-surface-border rounded-lg p-3 text-sm">
                    <option value="draft">Draft</option>
                    <option value="published">Published</option>
                    <option value="scheduled">Scheduled</option>
                </select>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-surface-border">
                <button type="button" onclick="closeAllModals()"
                    class="px-5 py-2 rounded-lg border text-xs font-bold">
                    Batal
                </button>

                <button type="submit"
                    class="px-5 py-2 rounded-lg bg-brand-navy text-white text-xs font-bold">
                    Perbarui Berita
                </button>
            </div>

        </form>
    </div>
</div>
    <!-- ====================================================================
       MODAL 3: KONFIRMASI HAPUS INTERAKTIF (DELETE DIALOG)
       ==================================================================== -->

    {{-- ==============================================================
         MODAL: Delete confirmation (used by all modules)
         ============================================================== --}}
    <div id="modal-delete-confirm"
        class="fixed inset-0 z-50 items-center justify-center p-4 sm:p-6 overflow-y-auto hidden">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" onclick="closeAllModals()"></div>
        <div
            class="relative w-full max-w-md bg-white rounded-2xl shadow-2xl border border-surface-border overflow-hidden z-10 flex flex-col my-auto p-6 text-center">
            <div
                class="w-14 h-14 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center mx-auto mb-3 shadow-sm border border-rose-100">
                <span class="material-symbols-outlined text-[32px]">delete_forever</span>
            </div>
            <h3 class="text-base font-bold text-slate-900" id="del-confirm-title">Hapus Konten Ini?</h3>
            <p class="text-xs text-slate-500 mt-2 leading-relaxed" id="del-confirm-desc">Item ini akan dihapus secara
                permanen dari daftar dan tidak akan tampil lagi di website portal desa.</p>

            <div class="mt-6 flex items-center gap-3 w-full">
                <button type="button" onclick="closeAllModals()"
                    class="flex-1 py-2.5 rounded-xl border border-surface-border text-xs font-semibold text-slate-700 hover:bg-slate-100">Batal</button>
                <button type="button" id="btn-do-delete"
                    class="flex-1 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-md transition-colors">Ya,
                    Hapus Sekarang</button>
            </div>
        </div>
    </div>

    <!-- ================= TOAST NOTIFICATION CONTAINER ================= -->

    {{-- ==============================================================
         TOAST NOTIFICATIONS
         ============================================================== --}}
    <div id="toast-container" class="fixed bottom-6 right-6 z-50 flex flex-col gap-2 pointer-events-none"></div>

    <!-- ================= JAVASCRIPT LOGIC (CRUD, MODAL, DISABLE/ENABLE, EDIT, PREVIEW) ================= -->

    {{-- ==============================================================
         JAVASCRIPT
         ============================================================== --}}
    <script>
// Initial State Data

// ==============================================================
// DATA: records passed in from the Laravel controller
// ==============================================================
const state = {
    heroSlides: {{ Illuminate\Support\Js::from($heroSlides) }},
    facilities: {{ Illuminate\Support\Js::from($facilitiesData) }},
    tourism: {{ Illuminate\Support\Js::from($destinationsData) }},
    pillars: {{ Illuminate\Support\Js::from($pillarsData) }},
    news: {{ Illuminate\Support\Js::from($newsData) }},
    faqs: {{ Illuminate\Support\Js::from($faqsData) }}
};

    let itemToDelete = null;

    // Toast Notification helper

    // ==============================================================
    // HELPERS: toast and modals
    // ==============================================================
    function showToast(message, type = 'success') {
        const container = document.getElementById('toast-container');
        const toast = document.createElement('div');
        toast.className = `p-3 px-4 rounded-xl shadow-lg border text-xs font-semibold flex items-center gap-2 transition-all transform duration-300 translate-y-2 pointer-events-auto ${
        type === 'success' ? 'bg-emerald-900/90 text-white border-emerald-700' :
        type === 'warning' ? 'bg-amber-900/90 text-white border-amber-700' :
        'bg-slate-900/90 text-white border-slate-700'
      }`;
        toast.innerHTML = `
        <span class="material-symbols-outlined text-[18px] text-emerald-400">check_circle</span>
        <span>${message}</span>
      `;
        container.appendChild(toast);
        setTimeout(() => {
            toast.classList.remove('translate-y-2');
        }, 10);
        setTimeout(() => {
            toast.classList.add('opacity-0', 'translate-y-2');
            setTimeout(() => toast.remove(), 300);
        }, 3500);
    }

    // Modal Control

// Closes the shared, tourism, news and delete modals
function closeAllModals() {
    const modalIds = [
        'modal-add-item',
        'modal-edit-item',
        'modal-delete-confirm',
        'modal-tourism',
        'modal-news-add',
        'modal-facility-add',
        'modal-facility-edit',
        'modal-news-edit' 
    ];

    modalIds.forEach(id => {
        const modal = document.getElementById(id);

        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    });
}

// =========================================================
// FACILITY ADD MODAL - INDEPENDENT CONTROLS
// =========================================================

function openFacilityAddModal() {
    const modal = document.getElementById('modal-facility-add');
    const form = document.getElementById('form-facility-add');
    const preview = document.getElementById('facility-add-media-preview');
    const urlsContainer = document.getElementById('facility-add-video-urls');

    if (!modal || !form) return;

    // Reset form
    form.reset();

    // Clear media previews
    preview.innerHTML = '';

    // Reset video URL fields
    urlsContainer.innerHTML = `
        <input type="url"
            name="media_urls[]"
            placeholder="https://example.com/video.mp4"
            class="w-full px-3 py-2.5 rounded-lg border border-surface-border bg-white">
    `;

    // Open modal
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}


// Add another video URL field
function addFacilityVideoUrlField() {
    const container = document.getElementById('facility-add-video-urls');

    if (!container) return;

    const wrapper = document.createElement('div');
    wrapper.className = 'flex items-center gap-2';

    const input = document.createElement('input');
    input.type = 'url';
    input.name = 'media_urls[]';
    input.placeholder = 'https://example.com/video.mp4';
    input.className = 'flex-1 min-w-0 px-3 py-2.5 rounded-lg border border-surface-border bg-white';

    const removeButton = document.createElement('button');
    removeButton.type = 'button';
    removeButton.className = 'text-rose-500 hover:text-rose-700 p-2';
    removeButton.innerHTML = `
        <span class="material-symbols-outlined">delete</span>
    `;

    removeButton.addEventListener('click', function () {
        wrapper.remove();
    });

    wrapper.appendChild(input);
    wrapper.appendChild(removeButton);

    container.appendChild(wrapper);
}


// Preview selected facility images and videos
const facilityAddMediaInput = document.getElementById('facility-add-media-files');

if (facilityAddMediaInput) {
    facilityAddMediaInput.addEventListener('change', function () {

        const preview = document.getElementById('facility-add-media-preview');

        preview.innerHTML = '';

        Array.from(this.files).forEach(file => {

            const mediaUrl = URL.createObjectURL(file);

            const card = document.createElement('div');
            card.className = 'rounded-xl overflow-hidden border border-slate-200 bg-white';

            let mediaElement;

            if (file.type.startsWith('image/')) {
                mediaElement = document.createElement('img');
                mediaElement.src = mediaUrl;
                mediaElement.alt = file.name;
                mediaElement.className = 'w-full h-28 object-cover';
            } else if (file.type.startsWith('video/')) {
                mediaElement = document.createElement('video');
                mediaElement.src = mediaUrl;
                mediaElement.controls = true;
                mediaElement.muted = true;
                mediaElement.className = 'w-full h-28 object-cover';
            } else {
                return;
            }

            const fileName = document.createElement('p');
            fileName.className = 'p-2 text-[10px] text-slate-600 truncate';
            fileName.textContent = file.name;

            card.appendChild(mediaElement);
            card.appendChild(fileName);

            preview.appendChild(card);
        });
    });

}

// =========================================================
// FACILITY EDIT MODAL - INDEPENDENT CONTROLS
// =========================================================

function openFacilityEditModal(id) {
    const facility = state.facilities.find(item => Number(item.id) === Number(id));

    if (!facility) {
        showToast('Facility not found.', 'error');
        return;
    }

    const modal = document.getElementById('modal-facility-edit');
    const form = document.getElementById('form-facility-edit');

    if (!modal || !form) return;

    // Set form action
    form.action = "{{ route('admin.facilities.update', ':id') }}".replace(':id', facility.id);

    // Fill facility information
    document.getElementById('facility-edit-id').value = facility.id;
    document.getElementById('facility-edit-name').value = facility.title || '';
    document.getElementById('facility-edit-category').value = facility.category || '';
    document.getElementById('facility-edit-short-description').value = facility.short_description || '';
    document.getElementById('facility-edit-description').value = facility.description || '';
    document.getElementById('facility-edit-address').value = facility.address || '';
    document.getElementById('facility-edit-operating-hours').value = facility.operating_hours || '';
    document.getElementById('facility-edit-contact').value = facility.contact || '';
    document.getElementById('facility-edit-sort-order').value = facility.sort_order ?? 0;

    // Reset new uploads
    document.getElementById('facility-edit-media-files').value = '';
    document.getElementById('facility-edit-media-preview').innerHTML = '';

    // Reset video URL fields
    document.getElementById('facility-edit-video-urls').innerHTML = `
        <input type="url"
            name="media_urls[]"
            placeholder="https://example.com/video.mp4"
            class="w-full px-3 py-2.5 rounded-lg border border-surface-border bg-white">
    `;

    // Display existing media
    const existingContainer = document.getElementById('facility-edit-existing-media');
    existingContainer.innerHTML = '';

    (facility.media || []).forEach(media => {
        const card = document.createElement('div');
        card.className = 'rounded-xl overflow-hidden border border-slate-200 bg-white';

        let mediaElement;

        if (media.type === 'image') {
            mediaElement = document.createElement('img');
            mediaElement.src = media.url;
            mediaElement.alt = 'Facility image';
            mediaElement.className = 'w-full h-28 object-cover';
        } else {
            mediaElement = document.createElement('video');
            mediaElement.src = media.url;
            mediaElement.controls = true;
            mediaElement.muted = true;
            mediaElement.className = 'w-full h-28 object-cover';
        }

        const footer = document.createElement('label');
        footer.className = 'flex items-center gap-2 p-2 text-xs text-rose-600 cursor-pointer';

        const checkbox = document.createElement('input');
        checkbox.type = 'checkbox';
        checkbox.name = 'delete_media[]';
        checkbox.value = media.id;
        checkbox.className = 'rounded border-slate-300';

        const text = document.createElement('span');
        text.textContent = 'Remove this media';

        footer.appendChild(checkbox);
        footer.appendChild(text);

        card.appendChild(mediaElement);
        card.appendChild(footer);

        existingContainer.appendChild(card);
    });

    if (!facility.media || facility.media.length === 0) {
        existingContainer.innerHTML = `
            <p class="text-xs text-slate-400 col-span-full">
                No media uploaded yet.
            </p>
        `;
    }

    modal.classList.remove('hidden');
    modal.classList.add('flex');
}


// Add another video URL field in edit modal
function addFacilityEditVideoUrlField() {
    const container = document.getElementById('facility-edit-video-urls');
    if (!container) return;

    const wrapper = document.createElement('div');
    wrapper.className = 'flex items-center gap-2';

    const input = document.createElement('input');
    input.type = 'url';
    input.name = 'media_urls[]';
    input.placeholder = 'https://example.com/video.mp4';
    input.className = 'flex-1 min-w-0 px-3 py-2.5 rounded-lg border border-surface-border bg-white';

    const removeButton = document.createElement('button');
    removeButton.type = 'button';
    removeButton.className = 'text-rose-500 hover:text-rose-700 p-2';
    removeButton.innerHTML = `
        <span class="material-symbols-outlined">delete</span>
    `;

    removeButton.addEventListener('click', () => wrapper.remove());

    wrapper.appendChild(input);
    wrapper.appendChild(removeButton);
    container.appendChild(wrapper);
}


// Preview newly selected media in edit modal
const facilityEditMediaInput = document.getElementById('facility-edit-media-files');

if (facilityEditMediaInput) {
    facilityEditMediaInput.addEventListener('change', function () {
        const preview = document.getElementById('facility-edit-media-preview');
        preview.innerHTML = '';

        Array.from(this.files).forEach(file => {
            const mediaUrl = URL.createObjectURL(file);

            const card = document.createElement('div');
            card.className = 'rounded-xl overflow-hidden border border-slate-200 bg-white';

            let mediaElement;

            if (file.type.startsWith('image/')) {
                mediaElement = document.createElement('img');
                mediaElement.src = mediaUrl;
                mediaElement.alt = file.name;
                mediaElement.className = 'w-full h-28 object-cover';
            } else if (file.type.startsWith('video/')) {
                mediaElement = document.createElement('video');
                mediaElement.src = mediaUrl;
                mediaElement.controls = true;
                mediaElement.muted = true;
                mediaElement.className = 'w-full h-28 object-cover';
            } else {
                return;
            }

            const fileName = document.createElement('p');
            fileName.className = 'p-2 text-[10px] text-slate-600 truncate';
            fileName.textContent = file.name;

            card.appendChild(mediaElement);
            card.appendChild(fileName);
            preview.appendChild(card);
        });
    });
}

    // Opens the shared add form; type is 'slide' or 'facility'
function openAddModal(type) {
    const modal = document.getElementById('modal-add-item');
    const form = document.getElementById('form-add-item');

    const videoFields = document.getElementById('add-facility-video-fields');

    modal.classList.remove('hidden');
    modal.classList.add('flex');

    document.getElementById('add-title').value = '';
    document.getElementById('add-desc').value = '';
    document.getElementById('add-category').value = '';
    document.getElementById('add-status').value = '1';

    // Reset video fields
    videoFields.classList.add('hidden');
    form.querySelector('[name="video"]').value = '';
    form.querySelector('[name="video_url"]').value = '';

    if (type === 'facility') {
        form.action = "{{ route('admin.facilities.store') }}";

        document.getElementById('add-title').name = 'name';
        document.getElementById('add-desc').name = 'description';

        videoFields.classList.remove('hidden');

        document.getElementById('modal-add-title').textContent =
            'Tambah Fasilitas Baru';

    } else if (type === 'slide') {
        form.action = "{{ route('admin.hero-slides.store') }}";

        document.getElementById('add-title').name = 'title';
        document.getElementById('add-desc').name = 'description';

        document.getElementById('modal-add-title').textContent =
            'Tambah Konten Baru - Slide Hero';
    }
}




    // Image preview from file upload
    // Open Add Tourism Modal

    // ==============================================================
    // TOURISM FORMS
    // ==============================================================
    function addTourismMediaUrl(value = '') {
    const container = document.getElementById('tourism-media-url-list');

    const wrapper = document.createElement('div');
    wrapper.className = 'flex gap-2';

    const input = document.createElement('input');
    input.type = 'url';
    input.name = 'media_urls[]';
    input.placeholder = 'https://example.com/video.mp4';
    input.value = value;
    input.className = 'flex-1 min-w-0 px-3 py-2 border border-surface-border rounded-lg text-xs';

    const removeButton = document.createElement('button');
    removeButton.type = 'button';
    removeButton.textContent = '×';
    removeButton.className = 'px-3 rounded-lg bg-red-50 text-red-600 font-bold';
    removeButton.onclick = () => wrapper.remove();

    wrapper.appendChild(input);
    wrapper.appendChild(removeButton);

    container.appendChild(wrapper);
}


function renderTourismExistingMedia(media = []) {
    const container = document.getElementById('tourism-existing-media');

    container.innerHTML = '';

    if (!media.length) {
        container.innerHTML = `
            <p class="text-[11px] text-slate-400 col-span-full">
                Belum ada media tersimpan.
            </p>
        `;
        return;
    }

    media.forEach(item => {
        const card = document.createElement('div');
        card.className = 'border border-slate-200 rounded-lg overflow-hidden';

        const preview = document.createElement('div');
        preview.className = 'h-24 bg-slate-100 flex items-center justify-center overflow-hidden';

        if (item.type === 'image') {
            const img = document.createElement('img');
            img.src = item.url;
            img.className = 'w-full h-full object-cover';
            img.alt = 'Tourism media';
            preview.appendChild(img);
        } else {
            const videoLabel = document.createElement('span');
            videoLabel.className = 'text-xs font-bold text-brand-navy';
            videoLabel.textContent = '▶ VIDEO';
            preview.appendChild(videoLabel);
        }

        const label = document.createElement('label');
        label.className = 'flex items-center gap-2 p-2 text-[10px] text-red-600 cursor-pointer';

        const checkbox = document.createElement('input');
        checkbox.type = 'checkbox';
        checkbox.name = 'delete_media[]';
        checkbox.value = item.id;
        checkbox.className = 'rounded';

        const text = document.createElement('span');
        text.textContent = 'Hapus media ini';

        label.appendChild(checkbox);
        label.appendChild(text);

        card.appendChild(preview);
        card.appendChild(label);

        container.appendChild(card);
    });
}


function resetTourismGallery() {
    document.getElementById('tourism-media-files').value = '';

    document.getElementById('tourism-media-url-list').innerHTML = '';

    addTourismMediaUrl();

    renderTourismExistingMedia([]);
}
    
    function openTourismModal() {
        const form = document.getElementById('form-tourism');

        form.reset();
        resetTourismGallery();
        form.action = "{{ route('admin.tourism-destinations.store') }}";

        document.getElementById('tourism-form-method').disabled = true;
        document.getElementById('tourism-destination-id').value = '';

        document.getElementById('tourism-modal-title').textContent =
            'Tambah Destinasi Wisata';


        document.getElementById('tourism-sort-order').value = '0';

        document.getElementById('modal-tourism').classList.remove('hidden');
        document.getElementById('modal-tourism').classList.add('flex');
    }


    // Open Edit Tourism Modal

    // Fills the tourism form with an existing record
    function openTourismEditModal(id) {
        const item = state.tourism.find(tour => Number(tour.id) === Number(id));

        if (!item) {
            showToast('Destinasi tidak ditemukan!', 'warning');
            return;
        }

        const form = document.getElementById('form-tourism');

        form.action = "{{ route('admin.tourism-destinations.update', ':id') }}"
            .replace(':id', id);

        const methodInput = document.getElementById('tourism-form-method');
        methodInput.disabled = false;
        methodInput.value = 'PUT';

        document.getElementById('tourism-destination-id').value = item.id;

        document.getElementById('tourism-modal-title').textContent =
            'Edit Destinasi Wisata';

        document.getElementById('tourism-name').value = item.title || '';
        document.getElementById('tourism-category').value = item.category || '';
        document.getElementById('tourism-short-description').value = item.description || '';
        document.getElementById('tourism-description').value = item.full_description || '';
        document.getElementById('tourism-address').value = item.address || '';
        document.getElementById('tourism-maps-url').value = item.maps_url || '';
        document.getElementById('tourism-opening-hours').value = item.opening_hours || '';
        document.getElementById('tourism-entrance-fee').value = item.entrance_fee || '';
        document.getElementById('tourism-price').value = item.price_per_person || '';
        document.getElementById('tourism-booking-contact').value = item.booking_contact || '';
        document.getElementById('tourism-sort-order').value = item.sort_order ?? 0;


        // Show the existing gallery.
        renderTourismExistingMedia(item.media || []);

        // Reset new upload inputs.
        document.getElementById('tourism-media-files').value = '';

        // Start with one empty URL field.
        document.getElementById('tourism-media-url-list').innerHTML = '';
        addTourismMediaUrl();

        document.getElementById('modal-tourism').classList.remove('hidden');
        document.getElementById('modal-tourism').classList.add('flex');
    }


    // ==============================================================
    // IMAGE PREVIEW HELPERS
    // ==============================================================
    function previewFile(event, previewId, urlInputId) {
        const file = event.target.files[0];

        if (file) {
            const reader = new FileReader();

            reader.onload = function(e) {
                document.getElementById(previewId).src = e.target.result;

                // Clear URL because a local file was selected
                if (urlInputId) {
                    document.getElementById(urlInputId).value = '';
                }

                showToast(`Foto '${file.name}' siap diunggah!`);
            };

            reader.readAsDataURL(file);
        }
    }


    // Preview an image from a typed URL
    function updatePreviewFromUrl(url, previewId) {
        if (url) {
            document.getElementById(previewId).src = url;
            showToast('Gambar pratinjau diperbarui dari URL!');
        }
    }


    // Restore the default preview image
    function resetImage(previewId, urlInputId) {
        document.getElementById(previewId).src =
            "https://images.unsplash.com/photo-1518780664697-55e3ad937233?auto=format&fit=crop&w=800&q=80";
        if (urlInputId) document.getElementById(urlInputId).value = "";
        showToast('Foto dikembalikan ke default.', 'warning');
    }

    // Render Hero Slides

    // ==============================================================
    // RENDER FUNCTIONS: build the cards and lists from state
    // ==============================================================
    function renderHeroSlides() {
        const container = document.getElementById('hero-slides-grid');
        container.innerHTML = '';
        state.heroSlides.forEach((slide) => {
            const isActive = slide.status === 'Aktif';
            const card = document.createElement('div');
            card.className =
                `rounded-xl border ${isActive ? 'border-surface-border bg-white' : 'border-dashed border-slate-300 bg-slate-50/70'} overflow-hidden shadow-sm hover:shadow-md transition-all flex flex-col`;
            card.id = `hero-slide-${slide.id}`;
            card.innerHTML = `
          <div class="relative h-40 w-full overflow-hidden bg-slate-100">
            <img src="${slide.image}" alt="${slide.title}" class="w-full h-full object-cover ${!isActive ? 'grayscale opacity-75' : ''}">
            <div class="absolute top-2.5 left-2.5">
              <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded shadow-sm ${isActive ? 'bg-brand-orange text-white' : 'bg-slate-200 text-slate-700'}">
                Slide #${slide.id}
              </span>
            </div>
            <!-- Interactive Disable/Enable Toggle Badge -->
            <div class="absolute top-2.5 right-2.5">
              <button type="button" onclick="toggleStatus('heroSlides', ${slide.id})" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold shadow-sm transition-all cursor-pointer ${
                isActive 
                  ? 'bg-emerald-500 hover:bg-emerald-600 text-white' 
                  : 'bg-slate-600 hover:bg-slate-700 text-white'
              }" title="Klik untuk mengaktifkan / menonaktifkan">
                <span class="w-1.5 h-1.5 rounded-full ${isActive ? 'bg-white animate-pulse' : 'bg-slate-400'}"></span>
                <span>${slide.status}</span>
              </button>
            </div>
          </div>
          <div class="p-4 flex-1 flex flex-col justify-between">
            <div>
              <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">${slide.category}</span>
              <h3 class="font-bold text-xs text-brand-navy mt-1 line-clamp-2">${slide.title}</h3>
              <p class="text-[11px] text-slate-500 mt-1 line-clamp-2">${slide.description}</p>
            </div>
            <!-- Action Buttons: Edit, Delete, Toggle -->
            <div class="mt-4 pt-3 border-t border-surface-border flex items-center justify-between">
              <button type="button" onclick="toggleStatus('heroSlides', ${slide.id})" class="text-xs font-semibold ${isActive ? 'text-slate-500 hover:text-slate-700' : 'text-emerald-600 hover:text-emerald-700'} flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px]">${isActive ? 'visibility_off' : 'visibility'}</span>
                <span>${isActive ? 'Nonaktifkan' : 'Aktifkan'}</span>
              </button>
              <div class="flex items-center gap-1">
                <button type="button" onclick="openEditModal('heroSlides', ${slide.id})" class="p-1.5 text-brand-navy hover:bg-surface-hover rounded-lg transition-colors" title="Edit Slide">
                  <span class="material-symbols-outlined text-[18px]">edit</span>
                </button>
                <button type="button" onclick="confirmDelete('heroSlides', ${slide.id}, '${slide.title}')" class="p-1.5 text-rose-500 hover:bg-rose-50 rounded-lg transition-colors" title="Hapus Slide">
                  <span class="material-symbols-outlined text-[18px]">delete</span>
                </button>
              </div>
            </div>
          </div>
        `;
            container.appendChild(card);
        });
        document.getElementById('badge-hero-count').textContent = `${state.heroSlides.length} Slide`;
        document.getElementById('kpi-hero-count').textContent = state.heroSlides.length;
    }

    // Render Facilities

    // Facilities list and counters
// Facilities list and counters
function renderFacilities() {
    const container = document.getElementById('facilities-list-container');
    container.innerHTML = '';

    state.facilities.forEach((fac) => {
        const item = document.createElement('div');

        item.className =
            'p-4 rounded-xl border border-surface-border bg-white shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4';

        item.id = `facility-item-${fac.id}`;

        item.innerHTML = `
            <div class="flex items-center gap-3">
                <img src="${fac.image}" alt="${fac.title}"
                    class="w-16 h-12 object-cover rounded-lg shrink-0">

                <div>
                    <div class="flex items-center gap-2">
                        <h3 class="font-bold text-xs text-brand-navy">${fac.title}</h3>
                        <span class="text-[10px] font-bold bg-slate-100 text-slate-600 px-2 py-0.5 rounded">
                            ${fac.category || ''}
                        </span>
                    </div>

                    <p class="text-[11px] text-slate-500 mt-0.5">
                        ${fac.description || ''}
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0 self-end sm:self-center">
                <button type="button"
                    onclick="openFacilityEditModal(${fac.id})"
                    class="p-1.5 text-brand-navy hover:bg-surface-hover rounded-lg">
                    <span class="material-symbols-outlined text-[18px]">edit</span>
                </button>

                <button type="button"
                    onclick="confirmDelete('facilities', ${fac.id}, '${fac.title}')"
                    class="p-1.5 text-rose-500 hover:bg-rose-50 rounded-lg">
                    <span class="material-symbols-outlined text-[18px]">delete</span>
                </button>
            </div>
        `;

        container.appendChild(item);
    });

    document.getElementById('badge-fac-count').textContent = state.facilities.length;
    document.getElementById('kpi-fac-count').textContent = state.facilities.length;
}


// Tourism cards and counters
function renderTourism() {
    const container = document.getElementById('tourism-cards-container');
    container.innerHTML = '';

    state.tourism.forEach((tour) => {
        const card = document.createElement('div');

        card.className =
            'p-4 rounded-xl border border-surface-border bg-white shadow-sm flex flex-col justify-between';

        card.id = `tour-item-${tour.id}`;

        card.innerHTML = `
            <div>
                <div class="relative h-32 w-full rounded-lg overflow-hidden mb-3">
                    <img src="${tour.image}" alt="${tour.title}"
                        class="w-full h-full object-cover">

                    <span class="absolute top-2 right-2 text-[10px] font-bold bg-white/90 backdrop-blur-sm px-2 py-0.5 rounded text-brand-navy">
                        ${tour.price || ''}
                    </span>
                </div>

                <span class="text-[10px] font-bold text-brand-orange uppercase">
                    ${tour.category || ''}
                </span>

                <h3 class="font-bold text-xs text-brand-navy mt-0.5">
                    ${tour.title}
                </h3>

                <p class="text-[11px] text-slate-500 mt-1">
                    ${tour.description || ''}
                </p>
            </div>

            <div class="mt-4 pt-3 border-t border-surface-border flex items-center justify-end">
                <div class="flex items-center gap-1">
                    <button type="button"
                        onclick="openTourismEditModal(${tour.id})"
                        class="p-1.5 text-brand-navy hover:bg-surface-hover rounded-lg">
                        <span class="material-symbols-outlined text-[18px]">edit</span>
                    </button>

                    <button type="button"
                        onclick="confirmDelete('tourism', ${tour.id}, '${tour.title}')"
                        class="p-1.5 text-rose-500 hover:bg-rose-50 rounded-lg">
                        <span class="material-symbols-outlined text-[18px]">delete</span>
                    </button>
                </div>
            </div>
        `;

        container.appendChild(card);
    });

    document.getElementById('badge-tour-count').textContent =
        `${state.tourism.length} Destinasi`;

    document.getElementById('kpi-tour-count').textContent =
        state.tourism.length;
}
    // Render Tourism

// Pillar cards
function renderPillars() {
    const container = document.getElementById('pillars-container');

    container.innerHTML = '';

    state.pillars.forEach((pillar) => {

        const card = document.createElement('div');

        card.className = `
            bg-white rounded-xl border border-surface-border
            shadow-sm hover:shadow-md transition-all overflow-hidden
            flex flex-col
        `;

        card.innerHTML = `

            <!-- PILLAR IMAGE -->
            <div class="w-full h-52 bg-slate-100 overflow-hidden">

                ${pillar.image ? `
                    <img
                        src="${pillar.image}"
                        alt="${pillar.title || 'Pillar image'}"
                        class="w-full h-full object-cover"
                        loading="lazy"
                    >
                ` : `
                    <div class="w-full h-full flex items-center justify-center">
                        <span class="material-symbols-outlined text-5xl text-slate-300">
                            image
                        </span>
                    </div>
                `}

            </div>


            <!-- PILLAR CONTENT -->
            <div class="p-5 flex flex-col flex-1">

                <!-- PILLAR NUMBER -->
                <span class="text-xs font-bold text-brand-orange uppercase tracking-wider mb-2">
                    ${pillar.number || ''}
                </span>


                <!-- PILLAR NAME -->
                <h3 class="text-lg font-bold text-brand-navy mb-3">
                    ${pillar.title || 'Untitled Pillar'}
                </h3>


                <!-- DESCRIPTION -->
                <div class="mb-5">

                    <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">
                        Deskripsi
                    </h4>

                    <p class="text-sm text-slate-600 leading-relaxed whitespace-pre-line">
                        ${pillar.full_description || 'Belum ada deskripsi.'}
                    </p>

                </div>


                <!-- ACHIEVEMENTS -->
                <div class="mt-auto p-4 rounded-lg bg-orange-50 border border-orange-100">

                    <div class="flex items-center gap-2 mb-2">

                        <span class="material-symbols-outlined text-brand-orange text-lg">
                            emoji_events
                        </span>

                        <h4 class="text-xs font-bold text-brand-navy uppercase tracking-wider">
                            Pencapaian
                        </h4>

                    </div>

                    <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">
                        ${pillar.achievements || 'Belum ada pencapaian.'}
                    </p>

                </div>


                <!-- ACTION BUTTONS -->
                <div class="mt-5 pt-4 border-t border-surface-border flex items-center justify-end gap-2">

                    <button
                        type="button"
                        onclick="openPillarEditModal(${pillar.id})"
                        class="px-4 py-2 rounded-lg text-xs font-bold text-brand-navy bg-indigo-50 hover:bg-indigo-100 transition-all flex items-center gap-1.5">

                        <span class="material-symbols-outlined text-[16px]">
                            edit
                        </span>

                        Edit
                    </button>


                    <button
                        type="button"
                        onclick="confirmDelete('pillars', ${pillar.id}, '${pillar.title}')"
                        class="px-4 py-2 rounded-lg text-xs font-bold text-rose-600 bg-rose-50 hover:bg-rose-100 transition-all flex items-center gap-1.5">

                        <span class="material-symbols-outlined text-[16px]">
                            delete
                        </span>

                        Delete
                    </button>

                </div>

            </div>

        `;

        container.appendChild(card);

    });
}
// Render FAQs

// FAQ list
function renderFaq() {
    const container = document.getElementById('faq-container');

    container.innerHTML = '';

    state.faqs.forEach((faq) => {
        const isActive = faq.is_active;

        const card = document.createElement('div');

        card.className = `
            p-4 rounded-xl border
            ${isActive
                ? 'border-surface-border bg-white'
                : 'border-dashed border-slate-300 bg-slate-50'}
            shadow-sm
        `;

        card.innerHTML = `
            <div class="flex flex-col gap-3">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <span class="text-[10px] font-bold uppercase text-brand-orange">
                            ${faq.category || 'Umum'}
                        </span>

                        <h3 class="font-bold text-sm text-brand-navy mt-1">
                            ${faq.question}
                        </h3>
                    </div>

                    <span class="text-xs font-bold shrink-0 ${
                        isActive ? 'text-emerald-700' : 'text-slate-500'
                    }">
                        ${isActive ? 'Aktif' : 'Nonaktif'}
                    </span>
                </div>

                <p class="text-xs text-slate-500 leading-relaxed">
                    ${faq.answer}
                </p>

                <div class="pt-3 border-t border-surface-border flex items-center justify-between">
                    <span class="text-[10px] text-slate-400">
                        Urutan: ${faq.sort_order ?? 0}
                    </span>

                    <div class="flex items-center gap-1">
                        <button type="button"
                            onclick="openFaqEditModal(${faq.id})"
                            class="p-1.5 text-brand-navy hover:bg-surface-hover rounded-lg"
                            title="Edit FAQ">
                            <span class="material-symbols-outlined text-[18px]">edit</span>
                        </button>

                        <button type="button"
                            onclick="confirmDelete('faqs', ${faq.id}, ${JSON.stringify(faq.question).replace(/"/g, '&quot;')})"
                            class="p-1.5 text-rose-500 hover:bg-rose-50 rounded-lg"
                            title="Hapus FAQ">
                            <span class="material-symbols-outlined text-[18px]">delete</span>
                        </button>
                    </div>
                </div>
            </div>
        `;

        container.appendChild(card);
    });
}


// ==============================================================
// PILLAR MODALS
// ==============================================================
function openPillarEditModal(id) {
    const pillar = state.pillars.find(item => Number(item.id) === Number(id));

    if (!pillar) {
        console.error('Pillar not found:', id);
        return;
    }

    const form = document.getElementById('form-edit-pillar');

    if (!form) {
        console.error('Edit pillar form not found');
        return;
    }

    form.action = "{{ route('admin.pillars.update', ':id') }}"
        .replace(':id', id);

    document.getElementById('edit-pillar-name').value = pillar.title || '';
    document.getElementById('edit-pillar-category').value = pillar.category || '';
    document.getElementById('edit-pillar-description').value =
        pillar.full_description || '';

    document.getElementById('edit-pillar-achievements').value =
        pillar.achievements || '';

    document.getElementById('edit-pillar-sort-order').value =
        pillar.sort_order ?? 0;

// Render existing pillar gallery
const gallery = document.getElementById('edit-pillar-media-gallery');
gallery.innerHTML = '';

if (pillar.media && pillar.media.length > 0) {
    pillar.media.forEach(item => {
        const card = document.createElement('div');
        card.className = 'relative border border-slate-200 rounded-xl overflow-hidden bg-white';

        let preview;

        if (item.type === 'video') {
            preview = document.createElement('video');
            preview.src = item.url;
            preview.className = 'w-full h-28 object-cover bg-black';
            preview.muted = true;
            preview.playsInline = true;
        } else {
            preview = document.createElement('img');
            preview.src = item.url;
            preview.className = 'w-full h-28 object-cover';
        }

        const info = document.createElement('div');
        info.className = 'p-2';

        const label = document.createElement('p');
        label.className = 'text-xs font-semibold mb-2';
        label.textContent = item.type === 'video' ? 'Video' : 'Image';

        const deleteLabel = document.createElement('label');
        deleteLabel.className = 'flex items-center gap-2 text-xs text-red-600 cursor-pointer';

        const checkbox = document.createElement('input');
        checkbox.type = 'checkbox';
        checkbox.name = 'delete_media[]';
        checkbox.value = item.id;

        deleteLabel.appendChild(checkbox);
        deleteLabel.append(' Delete this media');

        info.appendChild(label);
        info.appendChild(deleteLabel);

        card.appendChild(preview);
        card.appendChild(info);
        gallery.appendChild(card);
    });
} else {
    gallery.innerHTML = `
        <p class="text-xs text-slate-400 col-span-full">
            No media available.
        </p>
    `;
}

    const modal = document.getElementById('modal-edit-pillar');

    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closePillarEditModal() {
    const modal = document.getElementById('modal-edit-pillar');

    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function openPillarModal() {
    const modal = document.getElementById('modal-pillar');

    if (!modal) {
        console.error('Pillar modal not found: #modal-pillar');
        return;
    }

    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closePillarModal() {
    const modal = document.getElementById('modal-pillar');

    if (!modal) return;

    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

// FAQ Add Modal

// ==============================================================
// FAQ MODALS
// ==============================================================
function openFaqAddModal() {
    const modal = document.getElementById('modal-faq-add');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeFaqAddModal() {
    const modal = document.getElementById('modal-faq-add');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

// FAQ Edit Modal
function openFaqEditModal(id) {
    const faq = state.faqs.find(item => item.id == id);

    if (!faq) {
        alert('FAQ tidak ditemukan.');
        return;
    }

    document.getElementById('form-faq-edit').action =
        "{{ route('admin.faqs.update', ':id') }}".replace(':id', id);

    document.getElementById('edit-faq-question').value = faq.question ?? '';
    document.getElementById('edit-faq-answer').value = faq.answer ?? '';
    document.getElementById('edit-faq-category').value = faq.category ?? '';
    document.getElementById('edit-faq-sort-order').value = faq.sort_order ?? 0;
    document.getElementById('edit-faq-active').checked = Boolean(faq.is_active);

    const modal = document.getElementById('modal-faq-edit');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeFaqEditModal() {
    const modal = document.getElementById('modal-faq-edit');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}


// ================= NEWS CRUD MODALS =================


// ==============================================================
// NEWS MODALS AND LIST
// ==============================================================
function openNewsAddModal() {
    const form = document.querySelector('#modal-news-add form');

    form.reset();

    const modal = document.getElementById('modal-news-add');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}



// Fills the news edit form with an existing article
function openNewsEditModal(id) {
    const article = state.news.find(item => Number(item.id) === Number(id));

    if (!article) {
        showToast('Berita tidak ditemukan!', 'warning');
        return;
    }

    const form = document.getElementById('form-news-edit');

    form.action = "{{ route('admin.news.update', ':id') }}".replace(':id', id);

    document.getElementById('news-edit-title').value = article.title || '';
    document.getElementById('news-edit-slug').value = article.slug || '';
    document.getElementById('news-edit-category').value = article.category || '';
    document.getElementById('news-edit-excerpt').value = article.excerpt || '';
    document.getElementById('news-edit-content').value = article.content || '';
    document.getElementById('news-edit-author').value = article.author || '';
    document.getElementById('news-edit-status').value = article.status || 'draft';

// Render existing news media gallery
const gallery = document.getElementById('edit-news-media-gallery');
gallery.innerHTML = '';

const mediaItems = article.media || [];

if (mediaItems.length === 0) {
    gallery.innerHTML = `
        <p class="text-xs text-slate-400 col-span-full">
            Belum ada media.
        </p>
    `;
} else {
    mediaItems.forEach(item => {
        const isVideo = item.type === 'video';

        const preview = isVideo
            ? `<video src="${item.url}" class="w-full h-24 object-cover rounded-lg" muted></video>`
            : `<img src="${item.url}" class="w-full h-24 object-cover rounded-lg">`;

        gallery.innerHTML += `
            <div class="border rounded-lg p-2 space-y-2">
                ${preview}

                <div class="flex items-center justify-between gap-2">
                    <span class="text-[10px] text-slate-500">
                        ${isVideo ? 'Video' : 'Foto'}
                    </span>

                    <label class="flex items-center gap-1 text-[10px] text-rose-600 cursor-pointer">
                        <input type="checkbox"
                            name="delete_media[]"
                            value="${item.id}">
                        Hapus
                    </label>
                </div>
            </div>
        `;
    });
}

    const publishedInput = document.getElementById('news-edit-published');

    if (article.published_at) {
        const date = new Date(article.published_at);

        publishedInput.value = isNaN(date.getTime())
            ? ''
            : new Date(date.getTime() - date.getTimezoneOffset() * 60000)
                .toISOString()
                .slice(0, 16);
    } else {
        publishedInput.value = '';
    }

    const modal = document.getElementById('modal-news-edit');

    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

// Render News Articles

// News list and counter
function renderNews() {
    const container = document.getElementById('news-container');

    container.innerHTML = '';

    state.news.forEach(article => {
        const item = document.createElement('div');

        const statusClasses = {
            published: 'bg-emerald-100 text-emerald-700',
            draft: 'bg-slate-100 text-slate-600',
            scheduled: 'bg-amber-100 text-amber-700'
        };

        const statusClass = statusClasses[article.status] || statusClasses.draft;

        const date = article.published_at
            ? new Date(article.published_at).toLocaleDateString()
            : 'Belum dijadwalkan';

        item.className = 'py-4 flex flex-col sm:flex-row gap-4 sm:items-center justify-between';

        item.innerHTML = `
            <div class="flex items-center gap-4 min-w-0">
                <img
                    src="${article.image}"
                    alt="${article.title}"
                    class="w-24 h-20 object-cover rounded-lg shrink-0 bg-slate-100"
                >

                <div class="min-w-0">
                    <span class="text-[10px] font-bold uppercase text-brand-orange">
                        ${article.category || 'Umum'}
                    </span>

                    <h3 class="font-bold text-sm text-brand-navy mt-1">
                        ${article.title}
                    </h3>

                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">
                        ${article.excerpt || ''}
                    </p>

                    <div class="flex flex-wrap items-center gap-2 mt-2 text-[10px] text-slate-400">
                        <span>${article.author || 'Admin'}</span>
                        <span>•</span>
                        <span>${date}</span>
                        <span class="px-2 py-0.5 rounded-full font-bold ${statusClass}">
                            ${article.status}
                        </span>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0 self-end sm:self-center">
                <button type="button"
                    onclick="openNewsEditModal(${article.id})"
                    class="p-2 text-brand-navy hover:bg-surface-hover rounded-lg"
                    title="Edit Berita">
                    <span class="material-symbols-outlined text-[18px]">edit</span>
                </button>

                <button type="button"
                    onclick="confirmDelete('news', ${article.id}, ${JSON.stringify(article.title).replace(/"/g, '&quot;')})"
                    class="p-2 text-rose-500 hover:bg-rose-50 rounded-lg"
                    title="Hapus Berita">
                    <span class="material-symbols-outlined text-[18px]">delete</span>
                </button>
            </div>
        `;

        container.appendChild(item);
    });

    document.getElementById('badge-news-count').textContent = state.news.length;
}
// Update FAQ Counters

// FAQ totals on the dashboard and sidebar
function updateFaqCounters() {
    const faqCount = state.faqs.length;

    document.getElementById('kpi-faq-count').textContent = faqCount;
    document.getElementById('badge-faq-count').textContent = `${faqCount} FAQ`;
}
    // Toggle Status (Enable / Disable)

    // ==============================================================
    // STATUS, EDIT AND DELETE
    // ==============================================================
async function toggleStatus(module, id) {

    // Only Hero Slides use activation toggles
    if (module !== 'heroSlides') return;

    const item = state.heroSlides.find(x => Number(x.id) === Number(id));

    if (!item) return;

    const newActiveStatus = item.status !== 'Aktif';

    try {

        const response = await fetch(
            `/admin/hero-slides/${id}/toggle-status`,
            {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': @json(csrf_token()),
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    is_active: newActiveStatus
                })
            }
        );

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || 'Failed to update status.');
        }

        // Update the dashboard only after Laravel confirms success
        item.status = data.status;
        item.is_active = data.is_active;

        renderHeroSlides();

        showToast(
            `${item.title} is now ${data.status}!`
        );

    } catch (error) {

        console.error('Hero slide status error:', error);

        showToast(
            error.message || 'Could not update hero slide status.'
        );
    }
}

    // Open Edit Modal

    // Fills the shared edit form (slides and facilities)
function openEditModal(module, id) {
    const item = state[module].find(x => x.id === id);
    if (!item) return;

    document.getElementById('edit-item-id').value = item.id;
    document.getElementById('edit-item-module').value = module;

    const form = document.getElementById('form-edit-item');

    const videoFields = document.getElementById('edit-facility-video-fields');

    if (module === 'facilities') {
        form.action = "{{ route('admin.facilities.update', ':id') }}"
            .replace(':id', id);

        document.getElementById('edit-title').name = 'name';
        document.getElementById('edit-desc').name = 'description';

        videoFields.classList.remove('hidden');
        document.getElementById('edit-video-url').value = item.video_url || '';

    } else if (module === 'heroSlides') {
        form.action = "{{ route('admin.hero-slides.update', ':id') }}"
            .replace(':id', id);

        document.getElementById('edit-title').name = 'title';
        document.getElementById('edit-desc').name = 'description';

        videoFields.classList.add('hidden');
        document.getElementById('edit-video-url').value = '';
    }

    document.getElementById('edit-title').value = item.title;
    document.getElementById('edit-category').value = item.category || '';
    document.getElementById('edit-desc').value = item.description || '';

    document.getElementById('edit-status').value =
        item.status === 'Aktif' ? '1' : '0';

    document.getElementById('edit-img-preview').src = item.image;
    document.getElementById('edit-img-url').value = item.image;

    document.getElementById('edit-badge-type').textContent =
        module === 'heroSlides' ? 'Hero Slide' : 'Fasilitas';

    const modal = document.getElementById('modal-edit-item');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

    // Handle Edit Submit

    // Submits the shared edit form
    function handleEditFormSubmit(e) {
        e.preventDefault();

        const module = document.getElementById('edit-item-module').value;

        // Save Facilities changes to database
        if (module === 'facilities' || module === 'heroSlides') {
            HTMLFormElement.prototype.submit.call(e.target);
            return;
        }

        // Keep the existing frontend behavior for other modules
        const id = parseInt(document.getElementById('edit-item-id').value, 10);
        const item = state[module].find(x => x.id === id);

        if (item) {
            item.title = document.getElementById('edit-title').value;
            item.category = document.getElementById('edit-category').value;
            item.description = document.getElementById('edit-desc').value;
            item.status = document.getElementById('edit-status').value;
            item.image = document.getElementById('edit-img-preview').src;

            closeAllModals();
            showToast(`Perubahan '${item.title}' berhasil disimpan!`);

            if (module === 'heroSlides') renderHeroSlides();
            if (module === 'facilities') renderFacilities();
            if (module === 'tourism') renderTourism();
        }
    }


    // Delete Confirmation & Execution

    // Remembers the item and opens the confirmation dialog
    function confirmDelete(module, id, title) {
        itemToDelete = {
            module,
            id,
            title
        };
        document.getElementById('del-confirm-title').textContent = `Hapus '${title}'?`;
        const modal = document.getElementById('modal-delete-confirm');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }


    // Builds and submits a DELETE form with the CSRF token
    document.getElementById('btn-do-delete').addEventListener('click', function() {
        if (!itemToDelete) return;

        const {
            module,
            id,
            title
        } = itemToDelete;

        const deleteRoutes = {
            heroSlides: "{{ route('admin.hero-slides.destroy', ':id') }}",
            facilities: "{{ route('admin.facilities.destroy', ':id') }}",
            tourism: "{{ route('admin.tourism-destinations.destroy', ':id') }}",
            pillars: "{{ route('admin.pillars.destroy', ':id') }}",
            news: "{{ route('admin.news.destroy', ':id') }}",
            faqs: "{{ route('admin.faqs.destroy', ':id') }}"
        };

        // Delete real database records
        if (deleteRoutes[module]) {
            const form = document.createElement('form');

            form.method = 'POST';
            form.action = deleteRoutes[module].replace(':id', id);

            const token = document.querySelector('input[name="_token"]').value;

            const csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = token;

            const method = document.createElement('input');
            method.type = 'hidden';
            method.name = '_method';
            method.value = 'DELETE';

            form.appendChild(csrf);
            form.appendChild(method);

            document.body.appendChild(form);
            form.submit();

            return;
        }

        // Temporary behavior for modules not connected to database yet
        state[module] = state[module].filter(x => x.id !== id);

        closeAllModals();
        showToast(`'${title}' telah dihapus!`, 'warning');

        if (module === 'heroSlides') renderHeroSlides();
        if (module === 'facilities') renderFacilities();
        if (module === 'tourism') renderTourism();

        itemToDelete = null;
    });

    // Modular View Switching

    // ==============================================================
    // NAVIGATION
    // ==============================================================
    function switchView(viewId) {
        document.querySelectorAll('.module-view').forEach(view => {
            view.classList.add('hidden');
            view.classList.remove('flex');
        });
        const target = document.getElementById(viewId);
        if (target) {
            target.classList.remove('hidden');
            target.classList.add('flex');
        }

        // Update sidebar nav active styling
        document.querySelectorAll('#admin-nav button').forEach(btn => {
            if (btn.getAttribute('data-target') === viewId) {
                btn.className =
                    "nav-item w-full flex items-center justify-between px-3 py-2.5 rounded-lg bg-brand-navy text-white font-semibold text-sm transition-all";
            } else {
                btn.className =
                    "nav-item w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-slate-600 hover:bg-surface-hover hover:text-brand-navy font-medium text-sm transition-all";
            }
        });

        // Update Breadcrumb
        const names = {
            'view-dashboard': 'Ringkasan Dashboard',
            'view-hero': 'Hero & Slider Beranda',
            'view-facilities': 'Sarana & Fasilitas',
            'view-tourism': 'Wisata & Reservasi',
            'view-pillars': '4 Pilar Astra',
            'view-news': 'Kabar & Agenda',
            'view-faq': 'Tanya Jawab (FAQ)',
            'view-settings': 'Pengaturan Website'
        };
        document.getElementById('breadcrumb-title').textContent = names[viewId] || 'Admin';
    }
// ==============================================================
// ABOUT MEDIA GALLERY
// ==============================================================

document.addEventListener('DOMContentLoaded', function () {

    const input = document.getElementById('about-media-input');
    const preview = document.getElementById('about-new-media-preview');
    const removedContainer = document.getElementById('about-removed-media');
    const existingContainer = document.getElementById('about-existing-media');

    if (!input || !preview || !removedContainer || !existingContainer) {
        return;
    }

    let selectedFiles = new DataTransfer();

    // Render selected files
    function renderAboutMedia() {

        preview.innerHTML = '';

        Array.from(selectedFiles.files).forEach((file, index) => {

            const card = document.createElement('div');

            card.className = 'relative border border-slate-200 rounded-xl overflow-hidden bg-slate-50';

            const fileUrl = URL.createObjectURL(file);

            let mediaElement = '';

            if (file.type.startsWith('image/')) {

                mediaElement = `
                    <img src="${fileUrl}"
                         class="w-full h-32 object-cover"
                         alt="New image preview">
                `;

            } else if (file.type.startsWith('video/')) {

                mediaElement = `
                    <video controls class="w-full h-32 object-cover">
                        <source src="${fileUrl}">
                    </video>
                `;

            }

            card.innerHTML = `
                ${mediaElement}

                <div class="p-2 flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-slate-600 truncate">
                        ${file.type.startsWith('image/') ? 'Image' : 'Video'}
                    </span>

                    <button type="button"
                            class="about-remove-new text-xs font-bold text-red-500 hover:text-red-700"
                            data-index="${index}">
                        Remove
                    </button>
                </div>
            `;

            preview.appendChild(card);

        });

    }

    // Add files without replacing previous selections
    input.addEventListener('change', function () {

        Array.from(input.files).forEach(file => {
            selectedFiles.items.add(file);
        });

        input.files = selectedFiles.files;

        renderAboutMedia();

    });

    // Remove newly selected files
    preview.addEventListener('click', function (event) {

        const button = event.target.closest('.about-remove-new');

        if (!button) return;

        const index = Number(button.dataset.index);

        const updatedFiles = new DataTransfer();

        Array.from(selectedFiles.files).forEach((file, i) => {

            if (i !== index) {
                updatedFiles.items.add(file);
            }

        });

        selectedFiles = updatedFiles;
        input.files = selectedFiles.files;

        renderAboutMedia();

    });

    // Remove existing media
    existingContainer.addEventListener('click', function (event) {

        const button = event.target.closest('.about-remove-existing');

        if (!button) return;

        const mediaId = button.dataset.mediaId;

        if (!mediaId) return;

        const hiddenInput = document.createElement('input');

        hiddenInput.type = 'hidden';
        hiddenInput.name = 'delete_media_ids[]';
        hiddenInput.value = mediaId;

        removedContainer.appendChild(hiddenInput);

        const card = button.closest('.about-media-card');

        if (card) {
            card.remove();
        }

    });

});
// Initial render on load

// ==============================================================
// PAGE LOAD
// ==============================================================
window.addEventListener('DOMContentLoaded', () => {
    renderHeroSlides();
    renderFacilities();
    renderTourism();
    renderPillars();
    renderNews();
    renderFaq();
    updateFaqCounters();
});


// Logo preview on the settings page
function previewLogo(event, previewId) {
    const file = event.target.files[0];

    if (file) {
        document.getElementById(previewId).src = URL.createObjectURL(file);
    }
}



    // Auto-hide success and error alerts after 4 seconds
    document.addEventListener('DOMContentLoaded', function () {

        const alerts = [
            document.getElementById('success-alert'),
            document.getElementById('error-alert')
        ];

        alerts.forEach(alert => {
            if (alert) {
                setTimeout(() => {
                    alert.style.opacity = '0';
                    alert.style.transform = 'translateY(-10px)';

                    setTimeout(() => {
                        alert.remove();
                    }, 500);

                }, 4000);
            }
        });

    });

    </script>
</body>

</html>