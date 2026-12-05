<script>
document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('lokasi');
    const detailInput = document.getElementById('detail_lokasi');
    const labelLokasi = document.getElementById('labelLokasi');
    const labelDetailLokasi = document.getElementById('labelDetailLokasi');
    const dropdown = document.getElementById('saran-lokasi');
    const ikonLokasi = document.getElementById('ikonLokasi');
    if (!input || !dropdown) return;

    const ikonPin = @json($ikon('pin', 'h-4 w-4'));
    const ikonGlobe = @json($ikon('globe', 'h-4 w-4'));

    function syncFormatUI() {
        const format = document.querySelector('input[name="format_kegiatan"]:checked')?.value || 'offline';
        const isOnline = format === 'online';
        if (labelLokasi) {
            labelLokasi.innerHTML = isOnline
                ? 'Tautan / Platform Meeting <span>*</span>'
                : 'Alamat Lokasi &amp; Nama Tempat <span>*</span>';
        }
        input.placeholder = isOnline
            ? 'https://zoom.us/j/... atau Google Meet'
            : 'Ketik nama tempat atau jalan (bisa diisi manual jika tidak muncul di peta)';
        if (labelDetailLokasi) {
            labelDetailLokasi.textContent = isOnline
                ? 'Catatan Akses / Meeting ID (Opsional)'
                : 'Detail Alamat / Patokan (Opsional)';
        }
        if (detailInput) {
            detailInput.placeholder = isOnline
                ? 'Contoh: Passcode 123456, buka 15 menit sebelum mulai'
                : 'Contoh: Lantai 2 Ruang Aula B, dekat pintu masuk utama';
        }
        if (ikonLokasi) ikonLokasi.innerHTML = isOnline ? ikonGlobe : ikonPin;
        if (isOnline) {
            dropdown.classList.add('hidden');
            dropdown.replaceChildren();
        }
    }

    document.querySelectorAll('input[name="format_kegiatan"]').forEach(r => {
        r.addEventListener('change', syncFormatUI);
    });
    syncFormatUI();

    function renderFallbackManual(keyword) {
        dropdown.replaceChildren();
        const box = document.createElement('div');
        box.className = 'px-4 py-3';

        const msg = document.createElement('p');
        msg.className = 'text-xs text-[#720011]/80';
        msg.textContent = 'Alamat tidak ditemukan di peta. Jangan khawatir, kamu bisa langsung memakai alamat yang kamu ketik.';

        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'mt-2 inline-flex items-center gap-1.5 rounded-full bg-[#FFE3E3] px-3 py-1.5 text-[11px] font-bold text-[#720011] hover:bg-[#ffd3d3]';
        btn.textContent = 'Pakai alamat manual: "' + keyword + '"';
        btn.addEventListener('click', () => {
            input.value = keyword;
            dropdown.classList.add('hidden');
            dropdown.replaceChildren();
            detailInput?.focus();
        });

        box.append(msg, btn);
        dropdown.appendChild(box);
        dropdown.classList.remove('hidden');
    }

    let timer = null;
    let controller = null;

    input.addEventListener('input', () => {
        const format = document.querySelector('input[name="format_kegiatan"]:checked')?.value || 'offline';
        if (format === 'online') return;

        const keyword = input.value.trim();
        clearTimeout(timer);
        if (controller) controller.abort();

        if (keyword.length < 3) {
            dropdown.classList.add('hidden');
            dropdown.replaceChildren();
            return;
        }

        timer = setTimeout(async () => {
            controller = new AbortController();
            dropdown.replaceChildren();

            const loading = document.createElement('div');
            loading.className = 'px-4 py-3 text-xs text-[#720011]';
            loading.textContent = 'Mencari saran lokasi...';
            dropdown.appendChild(loading);
            dropdown.classList.remove('hidden');

            try {
                const url = new URL('https://nominatim.openstreetmap.org/search');
                url.searchParams.set('q', keyword);
                url.searchParams.set('format', 'json');
                url.searchParams.set('addressdetails', '1');
                url.searchParams.set('limit', '6');
                url.searchParams.set('countrycodes', 'id');

                const response = await fetch(url, {
                    signal: controller.signal,
                    headers: { 'Accept-Language': 'id-ID,id;q=0.9' },
                });

                if (!response.ok) throw new Error('Gagal mencari lokasi');

                const result = await response.json();
                if (!Array.isArray(result) || result.length === 0) {
                    renderFallbackManual(keyword);
                    return;
                }

                dropdown.replaceChildren();
                result.forEach(item => {
                    const name = item.name || item.display_name.split(',')[0];
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.className = 'block w-full px-4 py-2.5 text-left hover:bg-[#FFF0F2]';

                    const title = document.createElement('span');
                    title.className = 'block text-xs font-semibold text-[#4A0510]';
                    title.textContent = name;

                    const subtitle = document.createElement('span');
                    subtitle.className = 'mt-0.5 block text-[11px] text-[#720011]/80 line-clamp-1';
                    subtitle.textContent = item.display_name;

                    button.append(title, subtitle);
                    button.addEventListener('click', () => {
                        input.value = item.display_name;
                        dropdown.classList.add('hidden');
                        dropdown.replaceChildren();
                    });
                    dropdown.appendChild(button);
                });
            } catch (err) {
                if (err.name === 'AbortError') return;
                renderFallbackManual(keyword);
            }
        }, 450);
    });

    document.addEventListener('click', e => {
        if (!input.contains(e.target) && !dropdown.contains(e.target)) {
            dropdown.classList.add('hidden');
        }
    });
});
</script>
