@php
    $initAgenda = array_values($initAgenda ?? []);
    $initPembicara = array_values($initPembicara ?? []);
    $initPerlengkapan = array_values($initPerlengkapan ?? []);
    $initLabels = $initLabels ?? [];

    $judulAgenda = old('judul_agenda', $initLabels['agenda'] ?? 'Rundown Acara');
    $judulPembicara = old('judul_pembicara', $initLabels['speakers'] ?? 'Pembicara & Mentor');
    $judulPerlengkapan = old('judul_perlengkapan', $initLabels['requirements'] ?? 'Hal yang Perlu Disiapkan');
@endphp

<div class="mt-8 border-t-2 border-dashed border-[#F5C6D0] pt-7">
    <div class="mb-5 flex flex-wrap items-center justify-between gap-2">
        <div>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-[#FFE3E3] px-3 py-1 text-[10px] font-extrabold tracking-wider text-[#720011]">
                OPSIONAL · BISA DIKOSONGKAN
            </span>
            <h2 class="mt-2 text-base font-extrabold text-[#720011]">Detail Tambahan Acara</h2>
            <p class="mt-0.5 text-[11px] leading-relaxed text-[#720011]/80">
                Tambahkan hanya bagian yang kamu perlukan. Kamu bebas mengubah judul bagian (misalnya menjadi <strong>Guest Star</strong>) dan memilih saran otomatis. Bagian yang dikosongkan tidak akan tampil di halaman peserta.
            </p>
        </div>
    </div>

    {{-- Datalists untuk auto-saran --}}
    <datalist id="saran-agenda-judul">
        <option value="Registrasi Ulang & Check-in">
        <option value="Pembukaan & Sambutan">
        <option value="Sesi Materi Utama">
        <option value="Diskusi & Tanya Jawab">
        <option value="Coffee Break / Ishoma">
        <option value="Penutup & Foto Bersama">
    </datalist>
    <datalist id="saran-peran-pembicara">
        <option value="Guest Star">
        <option value="Pembicara">
        <option value="Mentor">
        <option value="Narasumber">
        <option value="Moderator">
        <option value="MC">
    </datalist>
    <datalist id="saran-perlengkapan-nama">
        <option value="Membawa E-Tiket FOMO">
        <option value="Kartu Identitas (KTP / KTM)">
        <option value="Laptop & Charger">
        <option value="Alat Tulis / Catatan">
        <option value="Pakaian Rapi / Dress Code">
        <option value="Botol Minum Pribadi">
    </datalist>

    <div class="space-y-5">
        {{-- OPSIONAL 1: RUNDOWN / AGENDA --}}
        <div class="rounded-2xl border border-[#FBD5DD] bg-[#FFF5F7]/70 p-4 sm:p-5">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex-1">
                    <label for="judul_agenda" class="block text-[10px] font-bold uppercase tracking-wider text-[#720011]/70">Judul Bagian (Bisa Diubah)</label>
                    <input type="text" id="judul_agenda" name="judul_agenda" maxlength="60"
                           value="{{ $judulAgenda }}"
                           placeholder="Contoh: Rundown Acara"
                           class="mt-1 w-full rounded-lg border border-[#F5C6D0] bg-white px-3 py-2 text-xs font-bold text-[#720011] outline-none focus:border-[#720011]">
                    <div class="mt-1.5 flex flex-wrap gap-1.5">
                        @foreach (['Rundown Acara', 'Susunan Kegiatan', 'Timeline Acara', 'Jadwal Sesi'] as $saran)
                            <button type="button" data-suggest-target="judul_agenda" data-suggest-val="{{ $saran }}"
                                    class="rounded-full bg-white px-2.5 py-0.5 text-[10px] font-semibold text-[#720011] ring-1 ring-[#F5C6D0] transition hover:bg-[#FFE3E3]">
                                {{ $saran }}
                            </button>
                        @endforeach
                    </div>
                </div>
                <span class="self-start rounded-full bg-white px-2.5 py-1 text-[10px] font-semibold text-[#720011]/70 ring-1 ring-[#F5C6D0]">
                    <span id="countAgenda">{{ count($initAgenda) }}</span> baris
                </span>
            </div>

            <div id="daftarAgenda" class="mt-3 space-y-2.5"></div>
            <p id="kosongAgenda" class="mt-3 rounded-xl border border-dashed border-[#F5C6D0] bg-white/70 px-3 py-2.5 text-center text-[11px] text-[#720011]/70 {{ count($initAgenda) ? 'hidden' : '' }}">
                Belum ada rundown ditambahkan. Klik tombol di bawah jika ingin menambahkan.
            </p>
            <button type="button" id="tambahAgenda"
                    class="mt-3 w-full rounded-xl bg-[#FFE3E3] py-2.5 text-[11px] font-bold text-[#720011] transition hover:bg-[#ffd3d3]">
                + Tambah Baris Agenda
            </button>
        </div>

        {{-- OPSIONAL 2: PEMBICARA / GUEST STAR / MENTOR --}}
        <div class="rounded-2xl border border-[#FBD5DD] bg-[#FFF5F7]/70 p-4 sm:p-5">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex-1">
                    <label for="judul_pembicara" class="block text-[10px] font-bold uppercase tracking-wider text-[#720011]/70">Judul Bagian (Bisa Diubah ke Guest Star, Narasumber, dll)</label>
                    <input type="text" id="judul_pembicara" name="judul_pembicara" maxlength="60"
                           value="{{ $judulPembicara }}"
                           placeholder="Contoh: Guest Star / Pembicara"
                           class="mt-1 w-full rounded-lg border border-[#F5C6D0] bg-white px-3 py-2 text-xs font-bold text-[#720011] outline-none focus:border-[#720011]">
                    <div class="mt-1.5 flex flex-wrap gap-1.5">
                        @foreach (['Pembicara & Mentor', 'Guest Star', 'Narasumber', 'Instruktur', 'Bintang Tamu'] as $saran)
                            <button type="button" data-suggest-target="judul_pembicara" data-suggest-val="{{ $saran }}"
                                    class="rounded-full bg-white px-2.5 py-0.5 text-[10px] font-semibold text-[#720011] ring-1 ring-[#F5C6D0] transition hover:bg-[#FFE3E3]">
                                {{ $saran }}
                            </button>
                        @endforeach
                    </div>
                </div>
                <span class="self-start rounded-full bg-white px-2.5 py-1 text-[10px] font-semibold text-[#720011]/70 ring-1 ring-[#F5C6D0]">
                    <span id="countPembicara">{{ count($initPembicara) }}</span> orang
                </span>
            </div>

            <div id="daftarPembicara" class="mt-3 space-y-3"></div>
            <p id="kosongPembicara" class="mt-3 rounded-xl border border-dashed border-[#F5C6D0] bg-white/70 px-3 py-2.5 text-center text-[11px] text-[#720011]/70 {{ count($initPembicara) ? 'hidden' : '' }}">
                Belum ada pengisi acara ditambahkan. Klik tombol di bawah jika ada pembicara / guest star.
            </p>
            <button type="button" id="tambahPembicara"
                    class="mt-3 w-full rounded-xl bg-[#FFE3E3] py-2.5 text-[11px] font-bold text-[#720011] transition hover:bg-[#ffd3d3]">
                + Tambah <span id="labelTambahPembicara">{{ $judulPembicara }}</span>
            </button>
        </div>

        {{-- OPSIONAL 3: HAL YANG PERLU DISIAPKAN --}}
        <div class="rounded-2xl border border-[#FBD5DD] bg-[#FFF5F7]/70 p-4 sm:p-5">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex-1">
                    <label for="judul_perlengkapan" class="block text-[10px] font-bold uppercase tracking-wider text-[#720011]/70">Judul Bagian (Bisa Diubah)</label>
                    <input type="text" id="judul_perlengkapan" name="judul_perlengkapan" maxlength="60"
                           value="{{ $judulPerlengkapan }}"
                           placeholder="Contoh: Hal yang Perlu Disiapkan"
                           class="mt-1 w-full rounded-lg border border-[#F5C6D0] bg-white px-3 py-2 text-xs font-bold text-[#720011] outline-none focus:border-[#720011]">
                    <div class="mt-1.5 flex flex-wrap gap-1.5">
                        @foreach (['Hal yang Perlu Disiapkan', 'Perlengkapan Peserta', 'Persyaratan', 'Dress Code'] as $saran)
                            <button type="button" data-suggest-target="judul_perlengkapan" data-suggest-val="{{ $saran }}"
                                    class="rounded-full bg-white px-2.5 py-0.5 text-[10px] font-semibold text-[#720011] ring-1 ring-[#F5C6D0] transition hover:bg-[#FFE3E3]">
                                {{ $saran }}
                            </button>
                        @endforeach
                    </div>
                </div>
                <span class="self-start rounded-full bg-white px-2.5 py-1 text-[10px] font-semibold text-[#720011]/70 ring-1 ring-[#F5C6D0]">
                    <span id="countPerlengkapan">{{ count($initPerlengkapan) }}</span> item
                </span>
            </div>

            <div id="daftarPerlengkapan" class="mt-3 space-y-2.5"></div>
            <p id="kosongPerlengkapan" class="mt-3 rounded-xl border border-dashed border-[#F5C6D0] bg-white/70 px-3 py-2.5 text-center text-[11px] text-[#720011]/70 {{ count($initPerlengkapan) ? 'hidden' : '' }}">
                Belum ada persiapan ditambahkan. Klik tombol di bawah jika ingin menambahkan.
            </p>
            <button type="button" id="tambahPerlengkapan"
                    class="mt-3 w-full rounded-xl bg-[#FFE3E3] py-2.5 text-[11px] font-bold text-[#720011] transition hover:bg-[#ffd3d3]">
                + Tambah Item Persiapan
            </button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const kelasKartu = 'rounded-xl border border-[#FBD5DD] bg-white p-3.5 shadow-xs';
    const kelasSub = 'mb-1 block text-[10px] font-semibold text-[#3B0A12]';
    const kelasInputItem = 'w-full rounded-xl border border-[#FBD5DD] bg-white px-3 py-2 text-xs text-[#3B0A12] placeholder:text-[#F0A9B8] outline-none transition focus:border-[#8B0A1F] focus:ring-2 focus:ring-[#8B0A1F]/20';

    // Quick-suggestion chips untuk judul bagian opsional
    const inputJudulPembicara = document.getElementById('judul_pembicara');
    const labelTambahPembicara = document.getElementById('labelTambahPembicara');
    const syncLabelPembicara = () => {
        if (labelTambahPembicara && inputJudulPembicara) {
            labelTambahPembicara.textContent = inputJudulPembicara.value.trim() || 'Pengisi Acara';
        }
    };
    inputJudulPembicara?.addEventListener('input', syncLabelPembicara);

    document.querySelectorAll('[data-suggest-target]').forEach(btn => {
        btn.addEventListener('click', () => {
            const target = document.getElementById(btn.dataset.suggestTarget);
            if (target) {
                target.value = btn.dataset.suggestVal;
                target.dispatchEvent(new Event('input'));
            }
        });
    });

    function buatDaftarDinamis(opsi) {
        const { wadah, tombolTambah, kosongEl, countEl, awal, buatBaris, setelahRender } = opsi;
        let data = Array.isArray(awal) ? awal.map(x => ({ ...x })) : [];

        function syncMeta() {
            if (kosongEl) kosongEl.classList.toggle('hidden', data.length > 0);
            if (countEl) countEl.textContent = String(data.length);
        }

        function render() {
            wadah.innerHTML = '';
            data.forEach((item, i) => {
                const kartu = document.createElement('div');
                kartu.className = kelasKartu;
                kartu.innerHTML = buatBaris(item, i);

                kartu.querySelectorAll('[data-f]').forEach(el => {
                    const f = el.dataset.f;
                    el.value = item[f] ?? '';
                    el.addEventListener('input', () => { data[i][f] = el.value; });
                });

                kartu.querySelector('[data-hapus]')?.addEventListener('click', () => {
                    data.splice(i, 1);
                    render();
                });

                setelahRender?.(kartu, item, i);
                wadah.appendChild(kartu);
            });
            syncMeta();
        }

        tombolTambah?.addEventListener('click', () => {
            data.push({});
            render();
        });

        render();
    }

    // 1. Agenda
    buatDaftarDinamis({
        wadah: document.getElementById('daftarAgenda'),
        tombolTambah: document.getElementById('tambahAgenda'),
        kosongEl: document.getElementById('kosongAgenda'),
        countEl: document.getElementById('countAgenda'),
        awal: @json($initAgenda),
        buatBaris: (_, i) =>
            '<div class="mb-2 flex items-center justify-between">'
            + '<span class="text-[11px] font-bold text-[#720011]">Baris #' + (i + 1) + '</span>'
            + '<button type="button" data-hapus class="text-[10px] font-semibold text-[#B4002B] hover:underline">Hapus</button>'
            + '</div>'
            + '<div class="grid gap-2.5 sm:grid-cols-3">'
            + '<label><span class="' + kelasSub + '">Waktu</span><input data-f="waktu" name="agenda[' + i + '][waktu]" type="text" placeholder="09:00 - 10:00" class="' + kelasInputItem + '"></label>'
            + '<label class="sm:col-span-2"><span class="' + kelasSub + '">Judul Sesi (Ketik / Pilih Saran)</span><input data-f="judul" name="agenda[' + i + '][judul]" type="text" list="saran-agenda-judul" placeholder="Contoh: Sesi Materi Utama" class="' + kelasInputItem + '"></label>'
            + '</div>'
            + '<label class="mt-2.5 block"><span class="' + kelasSub + '">Keterangan Singkat (Opsional)</span><input data-f="deskripsi" name="agenda[' + i + '][deskripsi]" type="text" placeholder="Ringkasan kegiatan pada sesi ini..." class="' + kelasInputItem + '"></label>',
    });

    // 2. Pembicara / Guest Star
    buatDaftarDinamis({
        wadah: document.getElementById('daftarPembicara'),
        tombolTambah: document.getElementById('tambahPembicara'),
        kosongEl: document.getElementById('kosongPembicara'),
        countEl: document.getElementById('countPembicara'),
        awal: @json($initPembicara, JSON_UNESCAPED_SLASHES),
        buatBaris: (item, i) => {
            const fotoUrl = item.foto_url || '';
            return '<div class="mb-2.5 flex items-center justify-between">'
                + '<span class="text-[11px] font-bold text-[#720011]">Item #' + (i + 1) + '</span>'
                + '<button type="button" data-hapus class="text-[10px] font-semibold text-[#B4002B] hover:underline">Hapus</button>'
                + '</div>'
                + '<div class="grid gap-2.5 sm:grid-cols-3">'
                + '<label><span class="' + kelasSub + '">Peran / Label</span><input data-f="peran" name="pembicara[' + i + '][peran]" type="text" list="saran-peran-pembicara" placeholder="Guest Star / Pembicara" class="' + kelasInputItem + '"></label>'
                + '<label><span class="' + kelasSub + '">Nama Lengkap</span><input data-f="nama" name="pembicara[' + i + '][nama]" type="text" placeholder="Nama lengkap" class="' + kelasInputItem + '"></label>'
                + '<label><span class="' + kelasSub + '">Jabatan / Keahlian</span><input data-f="jabatan" name="pembicara[' + i + '][jabatan]" type="text" placeholder="Contoh: Vokalis / Founder" class="' + kelasInputItem + '"></label>'
                + '</div>'
                + '<label class="mt-2.5 block"><span class="' + kelasSub + '">Bio Singkat (Opsional)</span><input data-f="bio" name="pembicara[' + i + '][bio]" type="text" placeholder="Profil singkat pengisi acara..." class="' + kelasInputItem + '"></label>'
                + '<div class="mt-2.5 flex flex-wrap items-center gap-3">'
                + '<img data-prev src="' + fotoUrl + '" alt="Foto" class="' + (fotoUrl ? '' : 'hidden ') + 'h-12 w-12 rounded-full border border-[#F5C6D0] object-cover">'
                + '<button type="button" data-foto class="rounded-full bg-[#FFE3E3] px-4 py-2 text-[11px] font-semibold text-[#720011] transition hover:bg-[#ffd3d3]">' + (fotoUrl ? 'Ganti Foto' : 'Unggah Foto (Opsional)') + '</button>'
                + '<input data-f="foto" name="pembicara[' + i + '][foto]" type="file" accept="image/png,image/jpeg,image/webp" class="sr-only" tabindex="-1">'
                + '</div>';
        },
        setelahRender: (kartu, item) => {
            const tombolFoto = kartu.querySelector('[data-foto]');
            const inputFoto = kartu.querySelector('[data-f="foto"]');
            const prev = kartu.querySelector('[data-prev]');
            tombolFoto?.addEventListener('click', () => inputFoto?.click());
            inputFoto?.addEventListener('change', () => {
                const f = inputFoto.files?.[0];
                if (!f) return;
                if (f.size > 5 * 1024 * 1024) {
                    alert('Ukuran foto maksimal 5MB.');
                    inputFoto.value = '';
                    return;
                }
                const url = URL.createObjectURL(f);
                prev.src = url;
                prev.classList.remove('hidden');
                tombolFoto.textContent = 'Ganti Foto (' + f.name + ')';
                item.foto_url = url;
            });
        },
    });

    // 3. Perlengkapan / Persiapan
    buatDaftarDinamis({
        wadah: document.getElementById('daftarPerlengkapan'),
        tombolTambah: document.getElementById('tambahPerlengkapan'),
        kosongEl: document.getElementById('kosongPerlengkapan'),
        countEl: document.getElementById('countPerlengkapan'),
        awal: @json($initPerlengkapan),
        buatBaris: (_, i) =>
            '<div class="mb-2 flex items-center justify-between">'
            + '<span class="text-[11px] font-bold text-[#720011]">Item #' + (i + 1) + '</span>'
            + '<button type="button" data-hapus class="text-[10px] font-semibold text-[#B4002B] hover:underline">Hapus</button>'
            + '</div>'
            + '<div class="grid gap-2.5 sm:grid-cols-2">'
            + '<label><span class="' + kelasSub + '">Nama Perlengkapan / Syarat</span><input data-f="nama" name="perlengkapan[' + i + '][nama]" type="text" list="saran-perlengkapan-nama" placeholder="Contoh: Membawa E-Tiket FOMO" class="' + kelasInputItem + '"></label>'
            + '<label><span class="' + kelasSub + '">Keterangan Singkat (Opsional)</span><input data-f="ket" name="perlengkapan[' + i + '][ket]" type="text" placeholder="Catatan tambahan untuk peserta..." class="' + kelasInputItem + '"></label>'
            + '</div>',
    });
});
</script>
