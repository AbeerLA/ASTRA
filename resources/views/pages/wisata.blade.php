@extends('layouts.app')

@section('content')

<main class="w-full pt-20 bg-surface min-h-[calc(100vh-20rem)]">
        <div class="flex flex-col w-full">
            <!-- Immersive Destination Intro & Ambient Filter -->
            <section class="relative w-full bg-surface-container-low overflow-hidden pb-16 pt-8">
                <div
                    class="absolute -top-32 -right-32 w-96 h-96 rounded-full bg-secondary-container/10 blur-3xl pointer-events-none">
                </div>
                <div
                    class="absolute bottom-0 -left-20 w-80 h-80 rounded-full bg-primary-container/10 blur-3xl pointer-events-none">
                </div>
                <div class="max-w-[1440px] mx-auto px-margin-mobile lg:px-margin relative z-10">
                    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 pb-10">
                        <div class="max-w-3xl">
                            <div
                                class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-primary-fixed text-primary font-label-md text-label-md mb-4 shadow-sm">
                                <span class="material-symbols-outlined text-[16px] text-secondary">eco</span>
                                <span>Ekowisata Binaan PT Astra International Tbk</span>
                            </div>
                            <h1 class="font-display text-display text-primary tracking-tight">Wisata Kampung Desa
                                Kepongpongan</h1>
                            <p class="font-body-lg text-body-lg text-on-surface-variant mt-3 max-w-2xl">
                                Rasakan keasrian pedesaan Cirebon, petualangan alam Cipager, serta warisan batik dan
                                agrowisata berbasis komunitas binaan Astra.
                            </p>
                        </div>
                        <!-- Live Quick Stats Strip -->
                    </div>
                    <!-- Category Filter Pills -->
                </div>
            </section>
            <!-- Featured Destinations Grid (3 Flagship Experiences) -->
            <section class="w-full py-16 bg-surface">
                <div class="max-w-[1440px] mx-auto px-margin-mobile lg:px-margin">
                    <div class="flex flex-col md:flex-row md:items-end justify-between mb-10">
                        <div>
                            <span
                                class="font-label-sm text-label-sm text-secondary uppercase tracking-widest block font-bold">Destinasi
                                Unggulan Komunitas</span>
                            <h2 class="font-headline-lg text-headline-lg text-primary mt-1">Jelajahi Paket Wisata
                                Populer</h2>
                        </div>
                    </div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">

    @forelse ($destinations as $destination)

        <article
            class="destination-card flex flex-col bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group">

            <!-- Image -->
            <div class="relative h-64 overflow-hidden">

                @if ($destination->cover_image)
                    <img
                        src="{{ asset('storage/' . $destination->cover_image) }}"
                        alt="{{ $destination->name }}"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                @else
                    <div class="w-full h-full bg-surface-container flex items-center justify-center">
                        <span class="material-symbols-outlined text-5xl text-outline">
                            image
                        </span>
                    </div>
                @endif

                <!-- Category -->
                @if ($destination->category)
                    <div class="absolute top-4 left-4">
                        <span class="px-3 py-1 rounded-full font-label-sm text-label-sm bg-surface-container-lowest/90 backdrop-blur text-primary font-bold shadow-sm">
                            {{ $destination->category }}
                        </span>
                    </div>
                @endif

                <!-- Price -->
                <div class="absolute bottom-4 right-4 bg-primary/90 backdrop-blur px-3 py-2 rounded-lg text-on-primary">
                    <span class="font-label-sm text-label-sm">
                        Mulai Rp {{ number_format((float) $destination->price_per_person, 0, ',', '.') }} / pax
                    </span>
                </div>

            </div>

            <!-- Content -->
            <div class="p-6 flex flex-col flex-1 justify-between">

                <div>

                    <!-- Opening Hours -->
                    <div class="flex items-center gap-2 text-on-surface-variant font-label-sm text-label-sm mb-3">
                        <span class="material-symbols-outlined text-[16px] text-secondary">
                            schedule
                        </span>

                        <span>
                            {{ $destination->opening_hours ?: 'Jam operasional belum tersedia' }}
                        </span>
                    </div>

                    <!-- Name -->
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-2 group-hover:text-secondary-container transition-colors">
                        {{ $destination->name }}
                    </h3>

                    <!-- Description -->
                    <p class="font-body-md text-body-md text-on-surface-variant line-clamp-3 mb-4">
                        {{ $destination->description ?: $destination->short_description ?: 'Deskripsi belum tersedia.' }}
                    </p>

                    <!-- Address -->
                    @if ($destination->address)
                        <div class="flex items-start gap-2 text-on-surface-variant font-body-sm text-body-sm mb-4">
                            <span class="material-symbols-outlined text-[18px] text-secondary">
                                location_on
                            </span>

                            <span>{{ $destination->address }}</span>
                        </div>
                    @endif

                </div>

                <!-- Footer -->
                <div class="flex items-center justify-between gap-3 pt-4 border-t border-surface-variant/70">

                    <!-- Entrance Fee -->
                    <div>
                        <span class="font-label-sm text-label-sm text-on-surface-variant block">
                            Harga Tiket Masuk
                        </span>

                        <span class="font-title-md text-title-md text-primary font-bold">
                            Rp {{ number_format((float) ($destination->entrance_fee ?? 0), 0, ',', '.') }}
                        </span>
                    </div>

                    <!-- Booking -->
                    @if ($destination->booking_contact)
                        <a
                            href="{{ $destination->booking_contact }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="px-4 py-2 rounded-lg bg-primary-fixed text-primary hover:bg-primary hover:text-on-primary transition-all duration-200 font-label-md text-label-md flex items-center gap-1.5">

                            <span>Reservasi</span>

                            <span class="material-symbols-outlined text-[16px]">
                                arrow_forward
                            </span>
                        </a>
                    @endif

                </div>

                <!-- Google Maps -->
                @if ($destination->maps_url)
                    <a
                        href="{{ $destination->maps_url }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="mt-3 text-sm font-semibold text-secondary hover:underline">
                        Lihat Lokasi di Google Maps →
                    </a>
                @endif

            </div>

        </article>

    @empty

        <div class="col-span-full text-center py-16">
            <span class="material-symbols-outlined text-5xl text-outline">
                travel_explore
            </span>

            <p class="text-on-surface-variant mt-3">
                Belum ada destinasi wisata tersedia.
            </p>
        </div>

    @endforelse

</div>

                </div>
            </section>
            <!-- Complete Integrated Booking System Widget -->
            <!-- Visitor Guidelines & ProKlim Eco-Rules -->
            <!-- Banner Paket Terpadu Rombongan (Matching IMAGE_3) -->
            <section class="w-full py-10 bg-surface">
                <div class="max-w-[1440px] mx-auto px-margin-mobile lg:px-margin">
                    <div
                        class="w-full rounded-2xl bg-[#1d2273] text-on-primary p-8 md:p-10 lg:p-12 shadow-xl flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                        <div class="flex-1 max-w-3xl">
                            <div
                                class="inline-block px-3.5 py-1 rounded-full bg-secondary-container text-on-primary font-bold text-xs uppercase tracking-wide mb-4">
                                PAKET TERPADU ROMBONGAN
                            </div>
                            <h2
                                class="text-2xl md:text-3xl lg:text-[34px] font-bold text-white leading-tight tracking-tight mb-3 font-display">
                                Dapatkan Paket Eksplorasi Komplit Desa Kepongpongan
                            </h2>
                            <p class="text-white/80 font-body-md text-sm md:text-base leading-relaxed max-w-2xl">
                                Nikmati kunjungan studi banding, tubing seru, makan siang nasi jamblang daun jati, dan
                                suvenir batik binaan Astra. Harga transparan mulai dari <span
                                    class="font-bold text-white">Rp 25.000 / orang</span> tanpa biaya tersembunyi.
                            </p>
                        </div>
                        <div class="shrink-0 self-start md:self-center">
                            <a class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-xl bg-secondary-container hover:bg-secondary text-white font-bold text-sm md:text-base transition-colors duration-200 shadow-md"
                                href="#">
                                <span class="material-symbols-outlined text-[20px]">calendar_today</span>
                                <span>Ayo kesini</span>
                            </a>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Interactive Logic & Micro-interactions Script -->
            <script>
            let currentAdult = 2;
            let currentChild = 1;

            function selectDestination(name, price) {
                const select = document.getElementById('destinationSelect');
                for (let i = 0; i < select.options.length; i++) {
                    if (select.options[i].text.includes(name)) {
                        select.selectedIndex = i;
                        break;
                    }
                }
                calculateTotal();
                document.getElementById('reservasiSection').scrollIntoView({
                    behavior: 'smooth'
                });
            }

            function adjustCount(type, delta) {
                if (type === 'adult') {
                    currentAdult = Math.max(1, currentAdult + delta);
                    document.getElementById('adultCount').innerText = currentAdult;
                    document.getElementById('txtAdultCount').innerText = currentAdult;
                } else {
                    currentChild = Math.max(0, currentChild + delta);
                    document.getElementById('childCount').innerText = currentChild;
                    document.getElementById('txtChildCount').innerText = currentChild;
                }
                calculateTotal();
            }

            function calculateTotal() {
                const select = document.getElementById('destinationSelect');
                const selectedOption = select.options[select.selectedIndex];
                const basePrice = parseInt(selectedOption.getAttribute('data-price') || 50000);

                const adultTotal = currentAdult * basePrice;
                const childTotal = currentChild * (basePrice * 0.5);
                const subtotal = adultTotal + childTotal;
                const kasDesa = subtotal * 0.10;
                const grandTotal = subtotal + kasDesa;

                // Update text values
                document.getElementById('summaryDest').innerText = selectedOption.value;
                document.getElementById('costAdult').innerText = 'Rp ' + adultTotal.toLocaleString('id-ID');
                document.getElementById('costChild').innerText = 'Rp ' + childTotal.toLocaleString('id-ID');
                document.getElementById('costKas').innerText = 'Rp ' + kasDesa.toLocaleString('id-ID');
                document.getElementById('costTotal').innerText = 'Rp ' + grandTotal.toLocaleString('id-ID');

                updateSummary();
            }

            function updateSummary() {
                const dateVal = document.getElementById('visitDate').value || '18 Mei 2025';
                const slotVal = document.querySelector('input[name="timeslot"]:checked')?.value || 'Sesi Pagi';
                document.getElementById('summaryTime').innerText = `${dateVal} • ${slotVal.split(' ')[1] || slotVal}`;
                document.getElementById('summaryVisitors').innerText = `${currentAdult} Dewasa, ${currentChild} Anak`;
            }

            function submitReservation() {
                const name = document.getElementById('custName').value;
                if (!name) {
                    alert('Mohon lengkapi Nama Pemesan.');
                    return;
                }
                alert(
                    `Terima kasih Bapak/Ibu ${name}! Pengajuan reservasi Anda berhasil dicatat dengan kode #ASTRA-KPG-2025-0842. Rincian e-tiket telah diteruskan ke WhatsApp & Email Anda.`);
            }

            // Category Filter Pills Toggle
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    document.querySelectorAll('.filter-btn').forEach(b => {
                        b.classList.remove('bg-primary', 'text-on-primary');
                        b.classList.add('bg-surface-container-lowest',
                            'text-on-surface-variant');
                    });
                    this.classList.add('bg-primary', 'text-on-primary');
                    this.classList.remove('bg-surface-container-lowest', 'text-on-surface-variant');

                    const cat = this.getAttribute('data-cat');
                    document.querySelectorAll('.destination-card').forEach(card => {
                        if (cat === 'all' || card.getAttribute('data-type').includes(cat)) {
                            card.style.display = 'flex';
                        } else {
                            card.style.display = 'none';
                        }
                    });
                });
            });

            // Run initial calc
            calculateTotal();
            </script>
        </div>
    </main>

@endsection
