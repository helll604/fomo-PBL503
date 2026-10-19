{{-- resources/views/pages/tiket-saya.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Saya | FOMO</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #FFFCFA;
        }

        .ticket-card {
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .ticket-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(117, 0, 15, .08);
        }

        .ticket-divider {
            border-top: 2px dashed #E8C8CC;
        }

        .tab-active {
            background: #75000F;
            color: white;
        }

        .tab-inactive {
            background: white;
            color: #75000F;
            border: 1px solid #F0DADD;
        }
    </style>
</head>

<body class="min-h-screen text-[#3D2024]">

    {{-- Navbar peserta --}}
    @include('partials.navbar-peserta')

    @php
        /*
         * Data contoh untuk tampilan awal.
         * Nantinya data ini dapat diganti dengan data tiket dari database.
         */
        $tiketSaya = [
            [
                'id' => 'FOMO-2026-001',
                'judul' => 'Creative Meetup: Build Your Portfolio',
                'kategori' => 'Kreatif & Gaya Hidup',
                'tanggal' => 'Sabtu, 24 Oktober 2026',
                'waktu' => '15.00 - 17.00 WIB',
                'lokasi' => 'Online via Zoom',
                'penyelenggara' => 'Creative Space Indonesia',
                'kode' => 'FOMO-A8K2M',
                'status' => 'Mendatang',
                'jenis' => 'Gratis',
                'warna' => 'bg-rose-50',
                'ikon' => '🎨',
            ],
            [
                'id' => 'FOMO-2026-002',
                'judul' => 'Web Development Workshop',
                'kategori' => 'Teknologi',
                'tanggal' => 'Minggu, 25 Oktober 2026',
                'waktu' => '09.00 - 12.00 WIB',
                'lokasi' => 'Politeknik Negeri Batam',
                'penyelenggara' => 'Tech Community Batam',
                'kode' => 'FOMO-P4R7X',
                'status' => 'Mendatang',
                'jenis' => 'Berbayar',
                'warna' => 'bg-amber-50',
                'ikon' => '💻',
            ],
            [
                'id' => 'FOMO-2026-003',
                'judul' => 'Public Speaking for Beginners',
                'kategori' => 'Pengembangan Diri',
                'tanggal' => 'Sabtu, 3 Oktober 2026',
                'waktu' => '13.00 - 15.00 WIB',
                'lokasi' => 'Online via Google Meet',
                'penyelenggara' => 'Grow Together',
                'kode' => 'FOMO-T9N3B',
                'status' => 'Selesai',
                'jenis' => 'Gratis',
                'warna' => 'bg-sky-50',
                'ikon' => '🎤',
            ],
        ];
    @endphp

    <main class="mx-auto max-w-7xl px-5 py-10 md:px-8">

        {{-- Header halaman --}}
        <section class="mb-8">
            <p class="mb-2 text-sm font-semibold uppercase tracking-[0.2em] text-[#B66A76]">
                Area Peserta
            </p>

            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight text-[#75000F] md:text-4xl">
                        Tiket Saya
                    </h1>

                    <p class="mt-3 max-w-2xl text-sm leading-6 text-[#88666B] md:text-base">
                        Semua event yang kamu ikuti tersimpan di sini.
                        Temukan kode tiket dan cek informasi event sebelum hadir.
                    </p>
                </div>

                <a href="{{ route('jelajah') }}"
                   class="inline-flex w-fit items-center justify-center gap-2 rounded-xl bg-[#75000F] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#59000B]">
                    <span>+</span>
                    Jelajahi Event
                </a>
            </div>
        </section>

        {{-- Ringkasan tiket --}}
        <section class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-[#F1DFE1] bg-white p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#88666B]">Total Tiket</p>
                        <p class="mt-2 text-3xl font-bold text-[#75000F]">
                            {{ count($tiketSaya) }}
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-rose-50 text-2xl">
                        🎟️
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-[#F1DFE1] bg-white p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#88666B]">Event Mendatang</p>
                        <p class="mt-2 text-3xl font-bold text-[#75000F]">
                            {{ collect($tiketSaya)->where('status', 'Mendatang')->count() }}
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-2xl">
                        📅
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-[#F1DFE1] bg-white p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#88666B]">Event Selesai</p>
                        <p class="mt-2 text-3xl font-bold text-[#75000F]">
                            {{ collect($tiketSaya)->where('status', 'Selesai')->count() }}
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-2xl">
                        ✓
                    </div>
                </div>
            </div>
        </section>

        {{-- Pencarian tiket --}}
        <section class="mb-5">
            <div class="relative">
                <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-lg text-[#B66A76]">
                    ⌕
                </span>

                <input
                    type="text"
                    id="searchTicket"
                    placeholder="Cari nama event atau kode tiket..."
                    class="w-full rounded-xl border border-[#EBD5D8] bg-white py-3.5 pl-12 pr-4 text-sm outline-none transition placeholder:text-[#B99A9E] focus:border-[#75000F] focus:ring-2 focus:ring-[#75000F]/10"
                >
            </div>
        </section>

        {{-- Filter status --}}
        <section class="mb-7 flex flex-wrap gap-2">
            <button type="button"
                    class="ticket-tab tab-active rounded-full px-5 py-2.5 text-sm font-semibold transition"
                    data-filter="Semua">
                Semua
            </button>

            <button type="button"
                    class="ticket-tab tab-inactive rounded-full px-5 py-2.5 text-sm font-semibold transition"
                    data-filter="Mendatang">
                Mendatang
            </button>

            <button type="button"
                    class="ticket-tab tab-inactive rounded-full px-5 py-2.5 text-sm font-semibold transition"
                    data-filter="Selesai">
                Selesai
            </button>

            <button type="button"
                    class="ticket-tab tab-inactive rounded-full px-5 py-2.5 text-sm font-semibold transition"
                    data-filter="Dibatalkan">
                Dibatalkan
            </button>
        </section>

        {{-- Daftar tiket --}}
        <section>
            <div class="mb-5 flex items-center justify-between gap-3">
                <h2 class="text-lg font-bold text-[#75000F]">
                    Daftar Tiket
                </h2>

                <span id="ticketCount" class="text-sm text-[#88666B]">
                    {{ count($tiketSaya) }} tiket
                </span>
            </div>

            <div id="ticketList" class="grid grid-cols-1 gap-5 lg:grid-cols-2">

                @foreach ($tiketSaya as $tiket)
                    <article
                        class="ticket-card ticket-item overflow-hidden rounded-2xl border border-[#F0DADD] bg-white"
                        data-status="{{ $tiket['status'] }}"
                        data-search="{{ strtolower($tiket['judul'] . ' ' . $tiket['kode'] . ' ' . $tiket['kategori']) }}"
                    >
                        {{-- Bagian atas kartu --}}
                        <div class="p-5 sm:p-6">
                            <div class="mb-4 flex items-start justify-between gap-3">
                                <div class="flex min-w-0 items-start gap-3">
                                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl {{ $tiket['warna'] }} text-2xl">
                                        {{ $tiket['ikon'] }}
                                    </div>

                                    <div class="min-w-0">
                                        <p class="mb-1 text-xs font-semibold text-[#B66A76]">
                                            {{ $tiket['kategori'] }}
                                        </p>

                                        <h3 class="text-base font-bold leading-snug text-[#75000F] sm:text-lg">
                                            {{ $tiket['judul'] }}
                                        </h3>

                                        <p class="mt-1 text-xs text-[#88666B]">
                                            {{ $tiket['penyelenggara'] }}
                                        </p>
                                    </div>
                                </div>

                                @if ($tiket['status'] === 'Mendatang')
                                    <span class="shrink-0 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                                        Mendatang
                                    </span>
                                @elseif ($tiket['status'] === 'Selesai')
                                    <span class="shrink-0 rounded-full bg-gray-100 px-3 py-1.5 text-xs font-semibold text-gray-600">
                                        Selesai
                                    </span>
                                @else
                                    <span class="shrink-0 rounded-full bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700">
                                        Dibatalkan
                                    </span>
                                @endif
                            </div>

                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <div class="flex items-start gap-3">
                                    <span class="mt-0.5">📅</span>
                                    <div>
                                        <p class="text-xs text-[#88666B]">Tanggal</p>
                                        <p class="mt-1 text-sm font-medium">{{ $tiket['tanggal'] }}</p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3">
                                    <span class="mt-0.5">🕒</span>
                                    <div>
                                        <p class="text-xs text-[#88666B]">Waktu</p>
                                        <p class="mt-1 text-sm font-medium">{{ $tiket['waktu'] }}</p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3 sm:col-span-2">
                                    <span class="mt-0.5">📍</span>
                                    <div>
                                        <p class="text-xs text-[#88666B]">Lokasi</p>
                                        <p class="mt-1 text-sm font-medium">{{ $tiket['lokasi'] }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Garis pemisah seperti tiket --}}
                        <div class="ticket-divider mx-5 sm:mx-6"></div>

                        {{-- Bagian kode tiket --}}
                        <div class="flex flex-col gap-4 bg-[#FFFAF9] p-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                            <div>
                                <p class="text-xs text-[#88666B]">Kode Tiket</p>

                                <p class="mt-1 font-mono text-lg font-bold tracking-wider text-[#75000F]">
                                    {{ $tiket['kode'] }}
                                </p>

                                <p class="mt-1 text-xs text-[#88666B]">
                                    {{ $tiket['jenis'] }}
                                </p>
                            </div>

                            <button
                                type="button"
                                class="detail-ticket inline-flex items-center justify-center gap-2 rounded-xl border border-[#75000F] px-4 py-2.5 text-sm font-semibold text-[#75000F] transition hover:bg-[#75000F] hover:text-white"
                                data-ticket="{{ $tiket['id'] }}"
                                data-title="{{ $tiket['judul'] }}"
                                data-code="{{ $tiket['kode'] }}"
                                data-date="{{ $tiket['tanggal'] }}"
                                data-time="{{ $tiket['waktu'] }}"
                                data-location="{{ $tiket['lokasi'] }}"
                                data-organizer="{{ $tiket['penyelenggara'] }}"
                                data-status="{{ $tiket['status'] }}"
                            >
                                Lihat Tiket
                                <span>→</span>
                            </button>
                        </div>
                    </article>
                @endforeach

            </div>

            {{-- Kondisi pencarian/filter tidak menemukan tiket --}}
            <div id="emptyTickets" class="hidden rounded-2xl border border-dashed border-[#E8C8CC] bg-white px-6 py-14 text-center">
                <div class="mb-4 text-5xl">🎟️</div>

                <h3 class="text-lg font-bold text-[#75000F]">
                    Tiket tidak ditemukan
                </h3>

                <p class="mt-2 text-sm text-[#88666B]">
                    Coba gunakan kata kunci lain atau pilih filter yang berbeda.
                </p>

                <a href="{{ route('jelajah') }}"
                   class="mt-5 inline-flex rounded-xl bg-[#75000F] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#59000B]">
                    Cari Event
                </a>
            </div>
        </section>
    </main>

    {{-- Modal detail tiket --}}
    <div id="ticketModal"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">

        <div class="w-full max-w-lg overflow-hidden rounded-2xl bg-white shadow-2xl">
            <div class="flex items-center justify-between bg-[#75000F] px-6 py-5 text-white">
                <div>
                    <p class="text-xs text-white/70">FOMO E-TICKET</p>
                    <h2 class="mt-1 text-xl font-bold">Detail Tiket</h2>
                </div>

                <button type="button"
                        id="closeTicketModal"
                        aria-label="Tutup detail tiket"
                        class="flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-xl transition hover:bg-white/20">
                    &times;
                </button>
            </div>

            <div class="p-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#B66A76]">
                    Nama Event
                </p>

                <h3 id="modalTitle" class="mt-2 text-xl font-bold leading-snug text-[#75000F]"></h3>

                <div class="mt-5 space-y-4">
                    <div>
                        <p class="text-xs text-[#88666B]">Kode Tiket</p>
                        <p id="modalCode" class="mt-1 font-mono text-lg font-bold tracking-wider text-[#75000F]"></p>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <p class="text-xs text-[#88666B]">Tanggal</p>
                            <p id="modalDate" class="mt-1 text-sm font-semibold"></p>
                        </div>

                        <div>
                            <p class="text-xs text-[#88666B]">Waktu</p>
                            <p id="modalTime" class="mt-1 text-sm font-semibold"></p>
                        </div>
                    </div>

                    <div>
                        <p class="text-xs text-[#88666B]">Lokasi</p>
                        <p id="modalLocation" class="mt-1 text-sm font-semibold"></p>
                    </div>

                    <div>
                        <p class="text-xs text-[#88666B]">Penyelenggara</p>
                        <p id="modalOrganizer" class="mt-1 text-sm font-semibold"></p>
                    </div>

                    <div class="rounded-xl bg-rose-50 p-4">
                        <p class="text-xs text-[#88666B]">Status Pendaftaran</p>
                        <p id="modalStatus" class="mt-1 text-sm font-bold text-[#75000F]"></p>
                    </div>
                </div>

                <p class="mt-5 text-xs leading-5 text-[#88666B]">
                    Tunjukkan kode tiket kepada panitia jika diperlukan.
                    Simpan kode ini dengan baik.
                </p>

                <button type="button"
                        id="copyTicketCode"
                        class="mt-5 w-full rounded-xl bg-[#75000F] px-5 py-3 font-semibold text-white transition hover:bg-[#59000B]">
                    Salin Kode Tiket
                </button>

                <p id="copyMessage" class="mt-2 hidden text-center text-sm text-emerald-700">
                    Kode tiket berhasil disalin.
                </p>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tabs = document.querySelectorAll('.ticket-tab');
            const searchInput = document.getElementById('searchTicket');
            const ticketItems = document.querySelectorAll('.ticket-item');
            const ticketCount = document.getElementById('ticketCount');
            const emptyTickets = document.getElementById('emptyTickets');

            const modal = document.getElementById('ticketModal');
            const closeModalButton = document.getElementById('closeTicketModal');
            const copyButton = document.getElementById('copyTicketCode');
            const copyMessage = document.getElementById('copyMessage');

            let activeFilter = 'Semua';
            let selectedCode = '';

            function filterTickets() {
                const keyword = searchInput.value.trim().toLowerCase();
                let visibleCount = 0;

                ticketItems.forEach(function (ticket) {
                    const status = ticket.dataset.status;
                    const searchableText = ticket.dataset.search || '';

                    const matchesStatus =
                        activeFilter === 'Semua' || status === activeFilter;

                    const matchesSearch = searchableText.includes(keyword);
                    const shouldShow = matchesStatus && matchesSearch;

                    ticket.classList.toggle('hidden', !shouldShow);

                    if (shouldShow) {
                        visibleCount++;
                    }
                });

                ticketCount.textContent = visibleCount + ' tiket';
                emptyTickets.classList.toggle('hidden', visibleCount > 0);
            }

            tabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    activeFilter = this.dataset.filter;

                    tabs.forEach(function (item) {
                        item.classList.remove('tab-active');
                        item.classList.add('tab-inactive');
                    });

                    this.classList.remove('tab-inactive');
                    this.classList.add('tab-active');

                    filterTickets();
                });
            });

            searchInput.addEventListener('input', filterTickets);

            document.querySelectorAll('.detail-ticket').forEach(function (button) {
                button.addEventListener('click', function () {
                    selectedCode = this.dataset.code;

                    document.getElementById('modalTitle').textContent =
                        this.dataset.title;
                    document.getElementById('modalCode').textContent =
                        selectedCode;
                    document.getElementById('modalDate').textContent =
                        this.dataset.date;
                    document.getElementById('modalTime').textContent =
                        this.dataset.time;
                    document.getElementById('modalLocation').textContent =
                        this.dataset.location;
                    document.getElementById('modalOrganizer').textContent =
                        this.dataset.organizer;
                    document.getElementById('modalStatus').textContent =
                        this.dataset.status;

                    copyMessage.classList.add('hidden');
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                    document.body.classList.add('overflow-hidden');
                });
            });

            function closeModal() {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
            }

            closeModalButton.addEventListener('click', closeModal);

            modal.addEventListener('click', function (event) {
                if (event.target === modal) {
                    closeModal();
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closeModal();
                }
            });

            copyButton.addEventListener('click', async function () {
                if (!selectedCode) return;

                try {
                    await navigator.clipboard.writeText(selectedCode);
                    copyMessage.textContent = 'Kode tiket berhasil disalin.';
                    copyMessage.classList.remove('hidden');
                } catch (error) {
                    copyMessage.textContent =
                        'Kode: ' + selectedCode + '. Salin kode ini secara manual.';
                    copyMessage.classList.remove('hidden');
                }
            });

            filterTickets();
        });
    </script>

</body>
</html>