@php
    $initAgenda = array_values($initAgenda ?? []);
    $initPembicara = array_values($initPembicara ?? []);
    $initPerlengkapan = array_values($initPerlengkapan ?? []);
    $initLabels = $initLabels ?? [];

    $judulAgenda = old('judul_agenda', $initLabels['agenda'] ?? 'Rundown Acara');
    $judulPembicara = old('judul_pembicara', $initLabels['speakers'] ?? 'Pembicara & Mentor');
    $judulPerlengkapan = old('judul_perlengkapan', $initLabels['requirements'] ?? 'Hal yang Perlu Disiapkan');
@endphp

<style>
.fomo-extra {font-family:inherit;color:#3B0A12;display:grid;gap:12px}
.fomo-extra-note {font-size:13px;color:#79545C;margin:0 0 4px;line-height:1.6}
.fomo-extra details {border:1px solid #EBDDE0;border-radius:14px;background:#fff;min-width:0}
.fomo-extra summary {list-style:none;display:flex;align-items:center;gap:14px;padding:18px;cursor:pointer;min-width:0}
.fomo-extra summary::-webkit-details-marker {display:none}
.fomo-extra summary:focus-visible {outline:2px solid #75000F;outline-offset:3px;border-radius:12px}
.fomo-extra-icon {display:grid;place-items:center;width:42px;height:42px;flex:none;border-radius:11px;background:#FFF0F2;color:#75000F}
.fomo-extra-icon svg {width:21px;height:21px}
.fomo-extra-title {flex:1;min-width:0;display:grid;gap:4px}
.fomo-extra-title strong {font-size:14px;font-weight:700;color:#75000F}
.fomo-extra-title small,.fomo-extra-count {font-size:12px;color:#79545C}
.fomo-extra-count {white-space:nowrap}
.fomo-extra-chevron {width:16px;height:16px;flex:none;color:#75000F;transition:transform .2s}
.fomo-extra details[open] .fomo-extra-chevron {transform:rotate(180deg)}
.fomo-extra-body {padding:18px;border-top:1px solid #EBDDE0;display:grid;gap:14px}
.fomo-extra-label {display:block;font-size:12px;font-weight:600;color:#3B0A12;margin-bottom:6px}
.fomo-extra-field {width:100%;border:1px solid #EBDDE0;border-radius:9px;padding:11px 12px;font:inherit;font-size:13px;color:#3B0A12;background:#fff;outline:none}
.fomo-extra-field:focus {border-color:#75000F;box-shadow:0 0 0 2px #75000F15}
.fomo-extra-field::placeholder {color:#826E74}
.fomo-extra-empty {font-size:12px;color:#79545C;margin:0}
.fomo-extra-add {justify-self:start;display:inline-flex;align-items:center;gap:8px;border:1px solid #EBDDE0;border-radius:9px;background:#fff;color:#75000F;padding:10px 14px;font-size:12px;font-weight:700;cursor:pointer}
.fomo-extra-add:hover {background:#FFF5F5;border-color:#75000F}
.fomo-extra-row {border:1px solid #EBDDE0;border-radius:10px;padding:14px;background:#fff}
.fomo-extra [hidden],.fomo-extra .hidden {display:none!important}
@media(max-width:600px){.fomo-extra summary{padding:13px;gap:10px}.fomo-extra-icon{width:34px;height:34px}.fomo-extra-title small{font-size:11px}.fomo-extra-count{font-size:11px}.fomo-extra-body{padding:14px}}
@media(prefers-reduced-motion:reduce){.fomo-extra-chevron{transition:none}}
</style>
<div class="fomo-extra" data-fomo-extra>
    <p class="fomo-extra-note">Semua bagian di bawah bersifat opsional. Buka bagian yang diperlukan atau langsung publikasikan kegiatan.</p>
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

    <details @if(count($initAgenda) || $errors->has('judul_agenda') || $errors->has('agenda') || $errors->has('agenda.*')) open @endif>
        <summary>
            <span class="fomo-extra-icon">{!! $ikon('kalender', 'h-5 w-5') !!}</span>
            <span class="fomo-extra-title"><strong>Rundown acara</strong><small>Susun waktu dan urutan sesi.</small></span>
            <span class="fomo-extra-count"><span id="countAgenda">{{ count($initAgenda) }}</span> baris</span>
            <svg class="fomo-extra-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 9 6 6 6-6" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </summary>
        <div class="fomo-extra-body">
            <div>
                <label for="judul_agenda" class="fomo-extra-label">Judul bagian (bisa diubah)</label>
                <input id="judul_agenda" name="judul_agenda" maxlength="60" type="text" list="judul-saran-Agenda" value="{{ $judulAgenda }}" class="fomo-extra-field">
                <datalist id="judul-saran-Agenda">
                    <option value="Rundown Acara">
                    <option value="Susunan Kegiatan">
                    <option value="Timeline Acara">
                    <option value="Jadwal Sesi">
                </datalist>
                @error('judul_agenda') <p class="text-xs text-[#B4002B]">{{ $message }}</p> @enderror
            </div>
            <div id="daftarAgenda" class="space-y-3"></div>
            <p id="kosongAgenda" class="fomo-extra-empty {{ count($initAgenda) ? 'hidden' : '' }}">Belum ada agenda ditambahkan.</p>
            <button type="button" id="tambahAgenda" class="fomo-extra-add">{!! $ikon('plus', 'h-4 w-4') !!} Tambah agenda</button>
        </div>
    </details>
    <details @if(count($initPembicara) || $errors->has('judul_pembicara') || $errors->has('pembicara') || $errors->has('pembicara.*')) open @endif>
        <summary>
            <span class="fomo-extra-icon">{!! $ikon('peserta', 'h-5 w-5') !!}</span>
            <span class="fomo-extra-title"><strong>Pembicara & mentor</strong><small>Tambahkan profil dan foto jika diperlukan.</small></span>
            <span class="fomo-extra-count"><span id="countPembicara">{{ count($initPembicara) }}</span> orang</span>
            <svg class="fomo-extra-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 9 6 6 6-6" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </summary>
        <div class="fomo-extra-body">
            <div>
                <label for="judul_pembicara" class="fomo-extra-label">Judul bagian (bisa diubah)</label>
                <input id="judul_pembicara" name="judul_pembicara" maxlength="60" type="text" list="judul-saran-Pembicara" value="{{ $judulPembicara }}" class="fomo-extra-field">
                <datalist id="judul-saran-Pembicara">
                    <option value="Pembicara &amp; Mentor">
                    <option value="Guest Star">
                    <option value="Narasumber">
                    <option value="Instruktur">
                    <option value="Bintang Tamu">
                </datalist>
                @error('judul_pembicara') <p class="text-xs text-[#B4002B]">{{ $message }}</p> @enderror
            </div>
            <div id="daftarPembicara" class="space-y-3"></div>
            <p id="kosongPembicara" class="fomo-extra-empty {{ count($initPembicara) ? 'hidden' : '' }}">Belum ada pembicara ditambahkan.</p>
            <button type="button" id="tambahPembicara" class="fomo-extra-add">{!! $ikon('plus', 'h-4 w-4') !!} Tambah pembicara</button>
        </div>
    </details>
    <details @if(count($initPerlengkapan) || $errors->has('judul_perlengkapan') || $errors->has('perlengkapan') || $errors->has('perlengkapan.*')) open @endif>
        <summary>
            <span class="fomo-extra-icon">{!! $ikon('cek', 'h-5 w-5') !!}</span>
            <span class="fomo-extra-title"><strong>Persyaratan & perlengkapan</strong><small>Informasikan hal yang perlu disiapkan peserta.</small></span>
            <span class="fomo-extra-count"><span id="countPerlengkapan">{{ count($initPerlengkapan) }}</span> item</span>
            <svg class="fomo-extra-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 9 6 6 6-6" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </summary>
        <div class="fomo-extra-body">
            <div>
                <label for="judul_perlengkapan" class="fomo-extra-label">Judul bagian (bisa diubah)</label>
                <input id="judul_perlengkapan" name="judul_perlengkapan" maxlength="60" type="text" list="judul-saran-Perlengkapan" value="{{ $judulPerlengkapan }}" class="fomo-extra-field">
                <datalist id="judul-saran-Perlengkapan">
                    <option value="Hal yang Perlu Disiapkan">
                    <option value="Perlengkapan Peserta">
                    <option value="Persyaratan">
                    <option value="Dress Code">
                </datalist>
                @error('judul_perlengkapan') <p class="text-xs text-[#B4002B]">{{ $message }}</p> @enderror
            </div>
            <div id="daftarPerlengkapan" class="space-y-3"></div>
            <p id="kosongPerlengkapan" class="fomo-extra-empty {{ count($initPerlengkapan) ? 'hidden' : '' }}">Belum ada persyaratan ditambahkan.</p>
            <button type="button" id="tambahPerlengkapan" class="fomo-extra-add">{!! $ikon('plus', 'h-4 w-4') !!} Tambah persyaratan</button>
        </div>
    </details>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const kelasKartu = 'fomo-extra-row';
    const kelasSub = 'fomo-extra-label';
    const kelasInputItem = 'fomo-extra-field';

    document.querySelector('[data-fomo-extra]')?.addEventListener('invalid', e => { const section = e.target.closest('details'); if (section) section.open = true; }, true);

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
                    if (el.type === 'file') return;
                     el.value = item[f] ?? '';
                    el.addEventListener('input', () => { data[i][f] = el.value; });
                });

                kartu.querySelector('[data-hapus]')?.addEventListener('click', () => {
                    if (item._preview) URL.revokeObjectURL(item._preview);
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
            + '<span class="text-xs font-bold text-[#75000F]">Baris #' + (i + 1) + '</span>'
            + '<button type="button" data-hapus class="text-xs font-semibold text-[#B4002B] hover:underline">Hapus</button>'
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
                + '<span class="text-xs font-bold text-[#75000F]">Item #' + (i + 1) + '</span>'
                + '<button type="button" data-hapus class="text-xs font-semibold text-[#B4002B] hover:underline">Hapus</button>'
                + '</div>'
                + '<div class="grid gap-2.5 sm:grid-cols-3">'
                + '<label><span class="' + kelasSub + '">Peran / Label</span><input data-f="peran" name="pembicara[' + i + '][peran]" type="text" list="saran-peran-pembicara" placeholder="Guest Star / Pembicara" class="' + kelasInputItem + '"></label>'
                + '<label><span class="' + kelasSub + '">Nama Lengkap</span><input data-f="nama" name="pembicara[' + i + '][nama]" type="text" placeholder="Nama lengkap" class="' + kelasInputItem + '"></label>'
                + '<label><span class="' + kelasSub + '">Jabatan / Keahlian</span><input data-f="jabatan" name="pembicara[' + i + '][jabatan]" type="text" placeholder="Contoh: Vokalis / Founder" class="' + kelasInputItem + '"></label>'
                + '</div>'
                + '<label class="mt-2.5 block"><span class="' + kelasSub + '">Bio Singkat (Opsional)</span><input data-f="bio" name="pembicara[' + i + '][bio]" type="text" placeholder="Profil singkat pengisi acara..." class="' + kelasInputItem + '"></label>'
                + '<div class="mt-2.5 flex flex-wrap items-center gap-3">'
                + '<img data-prev alt="Foto" class="hidden h-12 w-12 rounded-full border border-[#F5C6D0] object-cover">'
                 + '<span data-inisial class="grid h-12 w-12 place-items-center rounded-full bg-[#FFE3E3] text-sm font-bold text-[#75000F]">?</span>'
                 + '<label class="flex items-center gap-2 text-xs"><input type="checkbox" data-pilih-foto> Tambahkan foto (opsional)</label>'
                + '<button type="button" data-foto class="hidden rounded-full bg-[#FFE3E3] px-4 py-2 text-[11px] font-semibold text-[#720011] transition hover:bg-[#ffd3d3]">' + (fotoUrl ? 'Ganti Foto' : 'Unggah Foto (Opsional)') + '</button>'
                + '<input data-f="foto" name="pembicara[' + i + '][foto]" type="file" accept="image/png,image/jpeg,image/webp" class="sr-only" tabindex="-1">'
                + '</div>';
        },
        setelahRender: (kartu, item) => {
            const tombolFoto = kartu.querySelector('[data-foto]');
            const inputFoto = kartu.querySelector('[data-f="foto"]');
            const prev = kartu.querySelector('[data-prev]');
            const pilihan = kartu.querySelector('[data-pilih-foto]');
            const inisial = kartu.querySelector('[data-inisial]');
            const nama = kartu.querySelector('[data-f="nama"]');
            const updateInitial = () => { inisial.textContent = nama.value.trim().split(/\s+/).filter(Boolean).slice(0,2).map(s=>s[0].toUpperCase()).join('') || '?'; };
            nama.addEventListener('input', updateInitial); updateInitial();
            const updateFoto = () => {
                const url = item._preview || item.foto_url || '';
                if (url) prev.src = url; else prev.removeAttribute('src');
                prev.classList.toggle('hidden', !url);
                inisial.classList.toggle('hidden', !!url);
                tombolFoto.classList.toggle('hidden', !pilihan.checked);
                tombolFoto.textContent = url ? 'Ganti Foto' : 'Pilih Foto';
            };
            pilihan.checked = item._photoEnabled ?? !!(item._file || item.foto_url);
            if (item._file) { const dt = new DataTransfer(); dt.items.add(item._file); inputFoto.files = dt.files; }
            pilihan.addEventListener('change', () => {
                item._photoEnabled = pilihan.checked;
                if (!pilihan.checked) {
                    inputFoto.value = ''; delete item._file;
                    if (item._preview) URL.revokeObjectURL(item._preview);
                    delete item._preview;
                }
                updateFoto();
            });
            tombolFoto.addEventListener('click', () => inputFoto.click());
            inputFoto.addEventListener('change', () => {
                const f = inputFoto.files?.[0];
                if (!f) return;
                if (!['image/png','image/jpeg','image/webp'].includes(f.type) || f.size > 5 * 1024 * 1024) {
                    alert('Gunakan PNG, JPG atau WEBP maksimal 5MB.');
                    inputFoto.value = '';
                    if (item._file) { const dt = new DataTransfer(); dt.items.add(item._file); inputFoto.files = dt.files; }
                    return;
                }
                if (item._preview) URL.revokeObjectURL(item._preview);
                item._file = f; item._preview = URL.createObjectURL(f); updateFoto();
            });
            updateFoto();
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
            + '<span class="text-xs font-bold text-[#75000F]">Item #' + (i + 1) + '</span>'
            + '<button type="button" data-hapus class="text-xs font-semibold text-[#B4002B] hover:underline">Hapus</button>'
            + '</div>'
            + '<div class="grid gap-2.5 sm:grid-cols-2">'
            + '<label><span class="' + kelasSub + '">Nama Perlengkapan / Syarat</span><input data-f="nama" name="perlengkapan[' + i + '][nama]" type="text" list="saran-perlengkapan-nama" placeholder="Contoh: Membawa E-Tiket FOMO" class="' + kelasInputItem + '"></label>'
            + '<label><span class="' + kelasSub + '">Keterangan Singkat (Opsional)</span><input data-f="ket" name="perlengkapan[' + i + '][ket]" type="text" placeholder="Catatan tambahan untuk peserta..." class="' + kelasInputItem + '"></label>'
            + '</div>',
    });
});
</script>
