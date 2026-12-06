@php
    $rp = fn ($angka) => 'Rp ' . number_format((float) $angka, 0, ',', '.');
    $saldo = (float) ($ringkasan['saldo_tersedia'] ?? 0);
    $totalPendapatan = (float) ($ringkasan['total_pendapatan'] ?? 0);
    $totalDitarik = (float) ($ringkasan['total_ditarik'] ?? 0);
    $tiketTerjual = (int) ($ringkasan['tiket_terjual'] ?? 0);
    $fallbackImg = asset('images/logo-fomo.png');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pendapatan &amp; Penarikan Dana - Penyelenggara | FOMO</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FFF5F5] font-['Plus_Jakarta_Sans'] text-[#3B0A12] antialiased">

    @include('penyelenggara.navbar-penyelenggara', ['menuAktif' => 'pendapatan'])

    <main class="mx-auto w-full max-w-[1200px] px-4 pb-10 pt-5 sm:px-6 sm:pb-14 sm:pt-8 xl:px-0">

        {{-- HEADER --}}
        <section class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white px-3 py-1 text-[10px] font-bold tracking-wider text-[#75000F] shadow-xs">
                    KEUANGAN PENYELENGGARA
                </span>
                <h1 class="mt-2 text-xl font-extrabold text-[#75000F] sm:text-2xl md:text-3xl">
                    Pendapatan &amp; Penarikan Dana
                </h1>
                <p class="mt-1.5 text-xs leading-relaxed text-[#9B2C4A] sm:text-sm">
                    Pantau grafik penjualan tiket, rincian pendapatan tiap event, dan tarik saldo langsung ke rekeningmu.
                </p>
            </div>
            <a href="#formTarikDana"
               class="inline-flex shrink-0 items-center justify-center gap-2 rounded-full bg-[#75000F] px-5 py-3 text-xs font-bold text-white shadow-sm transition hover:bg-[#5E000C]">
                Tarik Dana Sekarang →
            </a>
        </section>

        {{-- FLASH MESSAGES --}}
        @if (session('sukses'))
            <div class="mt-5 rounded-2xl border border-green-200 bg-green-50 px-5 py-3.5 text-xs font-semibold text-green-800 shadow-xs">
                {{ session('sukses') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="mt-5 rounded-2xl border border-red-200 bg-red-50 px-5 py-3.5 text-xs font-semibold text-red-700 shadow-xs">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- 4 KARTU RINGKASAN --}}
        <section class="mt-5 grid grid-cols-2 gap-3 sm:mt-6 sm:gap-4 lg:grid-cols-4">
            <div class="min-w-0 rounded-2xl bg-gradient-to-br from-[#75000F] to-[#9B2C4A] p-4 text-white shadow-md sm:p-5">
                <p class="text-[10px] font-semibold text-[#FFDEE2] sm:text-[11px]">Saldo Dapat Ditarik</p>
                <p class="mt-1.5 break-words text-base font-extrabold tracking-tight sm:mt-2 sm:text-2xl" id="saldoTersediaText">{{ $rp($saldo) }}</p>
                <p class="mt-1 text-[9px] text-[#FFDEE2] sm:text-[10px]">Min. tarik Rp 10.000</p>
            </div>

            <div class="min-w-0 rounded-2xl bg-white p-4 shadow-sm sm:p-5">
                <p class="text-[10px] font-semibold text-[#9B2C4A] sm:text-[11px]">Total Pendapatan</p>
                <p class="mt-1.5 break-words text-base font-extrabold text-[#75000F] sm:mt-2 sm:text-2xl">{{ $rp($totalPendapatan) }}</p>
                <p class="mt-1 text-[9px] text-[#9B2C4A] sm:text-[10px]">Penjualan terkonfirmasi</p>
            </div>

            <div class="min-w-0 rounded-2xl bg-white p-4 shadow-sm sm:p-5">
                <p class="text-[10px] font-semibold text-[#9B2C4A] sm:text-[11px]">Sudah Ditarik</p>
                <p class="mt-1.5 break-words text-base font-extrabold text-[#4A0510] sm:mt-2 sm:text-2xl">{{ $rp($totalDitarik) }}</p>
                <p class="mt-1 text-[9px] text-[#9B2C4A] sm:text-[10px]">{{ $riwayatPenarikan->count() }}x pencairan</p>
            </div>

            <div class="min-w-0 rounded-2xl bg-white p-4 shadow-sm sm:p-5">
                <p class="text-[10px] font-semibold text-[#9B2C4A] sm:text-[11px]">Tiket Terjual</p>
                <p class="mt-1.5 break-words text-base font-extrabold text-[#75000F] sm:mt-2 sm:text-2xl">{{ number_format($tiketTerjual, 0, ',', '.') }}</p>
                <p class="mt-1 text-[9px] text-[#9B2C4A] sm:text-[10px]">Dari {{ $eventPendapatan->count() }} kegiatan</p>
            </div>
        </section>

        {{-- GRAFIK PENJUALAN --}}
        <section class="mt-6 rounded-2xl bg-white p-5 shadow-sm sm:p-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-base font-extrabold text-[#75000F] sm:text-lg">Grafik Penjualan &amp; Pendapatan</h2>
                    <p class="mt-0.5 text-xs text-[#9B2C4A]" id="chartSubtitle">Tren pendapatan dan tiket terjual 7 hari terakhir</p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <div class="inline-flex rounded-full bg-[#FFF0F2] p-1">
                        <button type="button" data-chart-metric="revenue"
                                class="rounded-full bg-[#75000F] px-3 py-1.5 text-[11px] font-bold text-white transition">
                            Pendapatan (Rp)
                        </button>
                        <button type="button" data-chart-metric="tickets"
                                class="rounded-full px-3 py-1.5 text-[11px] font-bold text-[#75000F] transition">
                            Tiket Terjual
                        </button>
                    </div>

                    <div class="inline-flex rounded-full bg-[#FFF0F2] p-1">
                        <button type="button" data-chart-period="week"
                                class="rounded-full bg-[#75000F] px-3 py-1.5 text-[11px] font-bold text-white transition">
                            7 Hari
                        </button>
                        <button type="button" data-chart-period="month"
                                class="rounded-full px-3 py-1.5 text-[11px] font-bold text-[#75000F] transition">
                            30 Hari
                        </button>
                        <button type="button" data-chart-period="year"
                                class="rounded-full px-3 py-1.5 text-[11px] font-bold text-[#75000F] transition">
                            12 Bulan
                        </button>
                    </div>
                </div>
            </div>

            <div class="relative mt-5 rounded-2xl border border-[#FBD5DD] bg-[#FFF9FA] p-3 sm:p-4">
                <div id="chartTooltip" class="pointer-events-none absolute right-3 top-3 z-10 hidden max-w-[calc(100%-1.5rem)] rounded-xl bg-[#4A0510] px-3 py-2 text-[11px] text-white shadow-lg sm:right-4 sm:top-4"></div>
                <svg id="salesChartSvg" viewBox="0 0 820 260" class="h-56 w-full overflow-visible sm:h-64" role="img" aria-label="Grafik penjualan event"></svg>
                <div class="mt-2 flex flex-wrap items-center justify-between gap-2 text-[11px] text-[#9B2C4A]">
                    <span id="chartPeriodTotal">Total periode ini: Rp 0</span>
                    <span>Arahkan kursor atau ketuk batang grafik untuk detail</span>
                </div>
            </div>
        </section>

        {{-- RINCIAN PENDAPATAN PER EVENT + FORM TARIK DANA --}}
        <div class="mt-6 grid gap-6 lg:grid-cols-[minmax(0,1fr)_380px]">

            {{-- KIRI: PENDAPATAN PER EVENT --}}
            <section class="min-w-0 rounded-2xl bg-white p-4 shadow-sm sm:p-6">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-extrabold text-[#75000F] sm:text-lg">Pendapatan per Event</h2>
                        <p class="mt-0.5 text-xs text-[#9B2C4A]">Rincian tiket terjual dan pemasukan dari setiap kegiatan.</p>
                    </div>
                </div>

                <div class="mt-4 space-y-3">
                    @forelse ($eventPendapatan as $ev)
                        <article class="flex flex-col gap-3 rounded-2xl border border-[#FBD5DD] bg-[#FFF9FA] p-3.5 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex min-w-0 items-center gap-3.5">
                                <img src="{{ $ev['gambar'] }}"
                                     alt="{{ $ev['judul'] }}"
                                     class="h-14 w-20 shrink-0 rounded-xl object-cover bg-[#FFE4E6]"
                                     onerror="this.onerror=null;this.src='{{ $fallbackImg }}';this.classList.remove('object-cover');this.classList.add('object-contain','p-2');">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="rounded-full px-2 py-0.5 text-[9px] font-bold {{ $ev['status'] === 'Selesai' ? 'bg-[#75000F] text-white' : 'bg-green-100 text-green-700' }}">
                                            {{ $ev['status'] }}
                                        </span>
                                        <span class="rounded-full bg-[#FFE4E6] px-2 py-0.5 text-[9px] font-bold text-[#75000F]">
                                            {{ $ev['is_berbayar'] ? $rp($ev['harga']) : 'Gratis' }}
                                        </span>
                                    </div>
                                    <h3 class="mt-1 truncate text-sm font-bold text-[#4A0510]">{{ $ev['judul'] }}</h3>
                                    <p class="mt-0.5 text-[11px] text-[#9B2C4A]">
                                        {{ $ev['tanggal'] }} · {{ $ev['terjual'] }} / {{ $ev['kuota'] }} Tiket Terjual
                                    </p>
                                </div>
                            </div>

                            <div class="flex shrink-0 items-center justify-between gap-3 border-t border-[#FBD5DD] pt-2.5 sm:flex-col sm:items-end sm:border-t-0 sm:pt-0">
                                <div class="sm:text-right">
                                    <p class="text-[10px] text-[#9B2C4A]">Total Pendapatan</p>
                                    <p class="text-base font-extrabold text-[#75000F]">{{ $rp($ev['pendapatan']) }}</p>
                                </div>
                                <a href="{{ route('penyelenggara.kegiatan.peserta', $ev['slug']) }}"
                                   class="rounded-full bg-white px-3 py-1.5 text-[10px] font-bold text-[#75000F] ring-1 ring-[#FBD5DD] transition hover:bg-[#FFE4E6]">
                                    Kelola Peserta →
                                </a>
                            </div>
                        </article>
                    @empty
                        <div class="rounded-2xl border border-dashed border-[#FBD5DD] bg-[#FFF9FA] p-8 text-center text-xs text-[#9B2C4A]">
                            Belum ada kegiatan yang dibuat. Buat kegiatan pertamamu untuk mulai mencatat penjualan.
                        </div>
                    @endforelse
                </div>
            </section>

            {{-- KANAN: FORM TARIK DANA --}}
            <aside id="formTarikDana" class="min-w-0 lg:sticky lg:top-6 lg:self-start">
                <div class="rounded-2xl bg-white p-5 shadow-sm sm:p-6">
                    <h2 class="text-base font-extrabold text-[#75000F] sm:text-lg">Tarik Dana ke Rekening</h2>
                    <p class="mt-0.5 text-xs text-[#9B2C4A]">
                        Saldo tersedia: <strong class="text-[#75000F]">{{ $rp($saldo) }}</strong>
                    </p>

                    <form action="{{ route('penyelenggara.pendapatan.tarik') }}" method="POST" class="mt-4 space-y-3.5">
                        @csrf

                        <div>
                            <div class="flex items-center justify-between">
                                <label for="amount" class="block text-[11px] font-bold text-[#75000F]">Nominal Penarikan (Rp)</label>
                                @if ($saldo >= 10000)
                                    <button type="button" id="btnTarikSemua"
                                            class="text-[10px] font-bold text-[#75000F] hover:underline">
                                        Tarik Semua
                                    </button>
                                @endif
                            </div>
                            <input type="number" id="amount" name="amount" min="10000" max="{{ (int) floor($saldo) }}" step="1000" required
                                   value="{{ old('amount') }}"
                                   placeholder="Contoh: 100000"
                                   class="mt-1 w-full rounded-xl border border-[#FBD5DD] bg-white px-3.5 py-2.5 text-xs font-semibold text-[#3B0A12] outline-none placeholder:text-[#F0A9B8] focus:border-[#8B0A1F] focus:ring-2 focus:ring-[#8B0A1F]/20">
                        </div>

                        <div>
                            <label for="bank_name" class="block text-[11px] font-bold text-[#75000F]">Bank / E-Wallet Tujuan</label>
                            <input type="text" id="bank_name" name="bank_name" list="daftarBank" required maxlength="80"
                                   value="{{ old('bank_name', $rekeningDefault['bank_name']) }}"
                                   placeholder="BCA / Mandiri / BNI / BRI / GoPay"
                                   class="mt-1 w-full rounded-xl border border-[#FBD5DD] bg-white px-3.5 py-2.5 text-xs text-[#3B0A12] outline-none placeholder:text-[#F0A9B8] focus:border-[#8B0A1F] focus:ring-2 focus:ring-[#8B0A1F]/20">
                            <datalist id="daftarBank">
                                <option value="BCA">
                                <option value="Mandiri">
                                <option value="BNI">
                                <option value="BRI">
                                <option value="BSI">
                                <option value="GoPay">
                                <option value="OVO">
                                <option value="DANA">
                            </datalist>
                        </div>

                        <div>
                            <label for="account_number" class="block text-[11px] font-bold text-[#75000F]">Nomor Rekening / Akun</label>
                            <input type="text" id="account_number" name="account_number" required maxlength="60"
                                   value="{{ old('account_number', $rekeningDefault['account_number']) }}"
                                   placeholder="1234567890"
                                   class="mt-1 w-full rounded-xl border border-[#FBD5DD] bg-white px-3.5 py-2.5 text-xs text-[#3B0A12] outline-none placeholder:text-[#F0A9B8] focus:border-[#8B0A1F] focus:ring-2 focus:ring-[#8B0A1F]/20">
                        </div>

                        <div>
                            <label for="account_holder" class="block text-[11px] font-bold text-[#75000F]">Nama Pemilik Rekening</label>
                            <input type="text" id="account_holder" name="account_holder" required maxlength="120"
                                   value="{{ old('account_holder', $rekeningDefault['account_holder']) }}"
                                   placeholder="Sesuai buku tabungan"
                                   class="mt-1 w-full rounded-xl border border-[#FBD5DD] bg-white px-3.5 py-2.5 text-xs text-[#3B0A12] outline-none placeholder:text-[#F0A9B8] focus:border-[#8B0A1F] focus:ring-2 focus:ring-[#8B0A1F]/20">
                        </div>

                        <div>
                            <label for="notes" class="block text-[11px] font-bold text-[#75000F]">Catatan (Opsional)</label>
                            <input type="text" id="notes" name="notes" maxlength="255"
                                   value="{{ old('notes') }}"
                                   placeholder="Contoh: Pencairan hasil acara bulan ini"
                                   class="mt-1 w-full rounded-xl border border-[#FBD5DD] bg-white px-3.5 py-2.5 text-xs text-[#3B0A12] outline-none placeholder:text-[#F0A9B8] focus:border-[#8B0A1F] focus:ring-2 focus:ring-[#8B0A1F]/20">
                        </div>

                        <button type="submit" @disabled($saldo < 10000)
                                class="mt-2 w-full rounded-xl bg-gradient-to-r from-[#8B0A1F] to-[#6B0716] py-3 text-xs font-bold text-white shadow-lg shadow-[#8B0A1F]/25 transition hover:opacity-95 disabled:cursor-not-allowed disabled:opacity-50">
                            {{ $saldo < 10000 ? 'Saldo Belum Mencukupi (Min. Rp 10.000)' : 'Tarik Dana Sekarang' }}
                        </button>
                    </form>
                </div>
            </aside>
        </div>

        {{-- RIWAYAT PENARIKAN DANA --}}
        <section class="mt-6 rounded-2xl bg-white p-5 shadow-sm sm:p-6">
            <h2 class="text-base font-extrabold text-[#75000F] sm:text-lg">Riwayat Penarikan Dana</h2>
            <p class="mt-0.5 text-xs text-[#9B2C4A]">Catatan seluruh pencairan dana penyelenggara di sistem.</p>

            @if ($riwayatPenarikan->isEmpty())
                <div class="mt-4 rounded-2xl border border-dashed border-[#FBD5DD] bg-[#FFF9FA] p-6 text-center text-xs text-[#9B2C4A]">
                    Belum ada riwayat penarikan dana.
                </div>
            @else
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full min-w-[640px] text-left text-xs">
                        <thead>
                            <tr class="border-b border-[#FBD5DD] text-[10px] font-bold uppercase tracking-wider text-[#9B2C4A]">
                                <th class="pb-3 pr-4">Kode Referensi</th>
                                <th class="pb-3 pr-4">Tanggal</th>
                                <th class="pb-3 pr-4">Rekening Tujuan</th>
                                <th class="pb-3 pr-4">Nominal</th>
                                <th class="pb-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#FFE8EB]">
                            @foreach ($riwayatPenarikan as $wd)
                                <tr>
                                    <td class="py-3 pr-4 font-bold text-[#75000F]">{{ $wd->reference_code }}</td>
                                    <td class="py-3 pr-4 text-[#4A0510]">
                                        {{ ($wd->processed_at ?? $wd->created_at)?->translatedFormat('d M Y, H:i') }} WIB
                                    </td>
                                    <td class="py-3 pr-4">
                                        <span class="font-bold text-[#4A0510]">{{ $wd->bank_name }} · {{ $wd->account_number }}</span>
                                        <span class="block text-[10px] text-[#9B2C4A]">a.n. {{ $wd->account_holder }}@if ($wd->notes) — {{ $wd->notes }}@endif</span>
                                    </td>
                                    <td class="py-3 pr-4 font-extrabold text-[#75000F]">{{ $rp($wd->amount) }}</td>
                                    <td class="py-3">
                                        <span class="inline-flex rounded-full bg-green-100 px-2.5 py-1 text-[10px] font-bold text-green-700">
                                            Berhasil Ditarik
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </main>

    @include('penyelenggara.partials.footer-penyelenggara')

    <script>
        (() => {
            const btnTarikSemua = document.getElementById('btnTarikSemua');
            const amountInput = document.getElementById('amount');
            if (btnTarikSemua && amountInput) {
                btnTarikSemua.addEventListener('click', () => {
                    amountInput.value = '{{ (int) floor($saldo) }}';
                    amountInput.focus();
                });
            }

            const chartData = @json($chartBuckets);
            const svg = document.getElementById('salesChartSvg');
            const tooltip = document.getElementById('chartTooltip');
            const subtitle = document.getElementById('chartSubtitle');
            const totalLabel = document.getElementById('chartPeriodTotal');
            if (!svg) return;

            let activePeriod = 'week';
            let activeMetric = 'revenue';

            const periodLabels = {
                week: '7 hari terakhir',
                month: '30 hari terakhir',
                year: '12 bulan terakhir',
            };

            const formatRp = v => 'Rp ' + Math.round(v).toLocaleString('id-ID');

            function renderChart() {
                const items = chartData[activePeriod] || [];
                const values = items.map(x => Number(x[activeMetric] || 0));
                const maxVal = Math.max(1, ...values);
                const sumVal = values.reduce((a, b) => a + b, 0);

                subtitle.textContent = 'Tren ' + (activeMetric === 'revenue' ? 'pendapatan' : 'tiket terjual') + ' ' + (periodLabels[activePeriod] || '');
                totalLabel.textContent = 'Total periode ini: ' + (activeMetric === 'revenue' ? formatRp(sumVal) : sumVal.toLocaleString('id-ID') + ' Tiket');

                const W = 820, H = 260;
                const padL = 18, padR = 18, padT = 22, padB = 38;
                const plotW = W - padL - padR;
                const plotH = H - padT - padB;
                const step = items.length ? plotW / items.length : plotW;
                const barW = Math.max(6, Math.min(34, step * 0.62));

                let parts = [];
                // Grid lines
                for (let g = 0; g <= 4; g++) {
                    const y = padT + (plotH * g / 4);
                    parts.push(`<line x1="${padL}" y1="${y}" x2="${W - padR}" y2="${y}" stroke="#F5C6D0" stroke-dasharray="4 4" stroke-width="1"/>`);
                }

                const labelStep = items.length > 15 ? 4 : (items.length > 10 ? 2 : 1);

                items.forEach((item, idx) => {
                    const val = values[idx];
                    const h = val > 0 ? Math.max(4, (val / maxVal) * plotH) : 2;
                    const x = padL + idx * step + (step - barW) / 2;
                    const y = padT + plotH - h;
                    const fill = val > 0 ? '#75000F' : '#F5C6D0';

                    parts.push(
                        `<rect x="${x.toFixed(1)}" y="${y.toFixed(1)}" width="${barW.toFixed(1)}" height="${h.toFixed(1)}" rx="5" fill="${fill}" class="cursor-pointer transition-opacity hover:opacity-80" data-idx="${idx}"/>`
                    );

                    if (idx % labelStep === 0 || idx === items.length - 1) {
                        const lx = x + barW / 2;
                        parts.push(`<text x="${lx.toFixed(1)}" y="${H - 12}" text-anchor="middle" fill="#9B2C4A" font-size="10" font-weight="600">${item.label}</text>`);
                    }
                });

                svg.innerHTML = parts.join('');

                svg.querySelectorAll('rect[data-idx]').forEach(rect => {
                    const show = () => {
                        const item = items[Number(rect.dataset.idx)];
                        if (!item || !tooltip) return;
                        tooltip.innerHTML = `<div class="font-bold">${item.detail}</div><div>Pendapatan: ${formatRp(item.revenue)}</div><div>Tiket: ${item.tickets}</div>`;
                        tooltip.classList.remove('hidden');
                    };
                    rect.addEventListener('mouseenter', show);
                    rect.addEventListener('click', show);
                    rect.addEventListener('mouseleave', () => tooltip?.classList.add('hidden'));
                });
            }

            function syncToggleButtons(selector, activeVal, attr) {
                document.querySelectorAll(selector).forEach(btn => {
                    const on = btn.getAttribute(attr) === activeVal;
                    btn.classList.toggle('bg-[#75000F]', on);
                    btn.classList.toggle('text-white', on);
                    btn.classList.toggle('text-[#75000F]', !on);
                });
            }

            document.querySelectorAll('[data-chart-period]').forEach(btn => {
                btn.addEventListener('click', () => {
                    activePeriod = btn.dataset.chartPeriod;
                    syncToggleButtons('[data-chart-period]', activePeriod, 'data-chart-period');
                    renderChart();
                });
            });

            document.querySelectorAll('[data-chart-metric]').forEach(btn => {
                btn.addEventListener('click', () => {
                    activeMetric = btn.dataset.chartMetric;
                    syncToggleButtons('[data-chart-metric]', activeMetric, 'data-chart-metric');
                    renderChart();
                });
            });

            renderChart();
        })();
    </script>
</body>
</html>
