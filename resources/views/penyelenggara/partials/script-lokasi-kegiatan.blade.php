<script>
document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('lokasi');
    const detailInput = document.getElementById('detail_lokasi');
    const labelLokasi = document.getElementById('labelLokasi');
    const labelDetailLokasi = document.getElementById('labelDetailLokasi');
    const dropdown = document.getElementById('saran-lokasi');
    const ikonLokasi = document.getElementById('ikonLokasi');
    if (!input || !dropdown || !labelLokasi) return;
    const ikonPin = @json($ikon('pin', 'h-4 w-4'));
    const ikonGlobe = @json($ikon('globe', 'h-4 w-4'));
    const online = () => document.querySelector('input[name="format_kegiatan"]:checked')?.value === 'online';
    const platforms = [ ['zoom','Zoom Meeting','https://zoom.us/j/...'], ['meet','Google Meet','https://meet.google.com/...'], ['teams','Microsoft Teams','https://teams.microsoft.com/...'], ['youtube','YouTube Live','https://youtube.com/live/...'], ['other','Platform lainnya','https://...'] ];
    const wrap = document.createElement('div');
    wrap.className = 'mb-3'; wrap.hidden = true;
    const label = document.createElement('label'); label.htmlFor = 'fomoMeetingPlatform'; label.className = 'mb-1 block text-xs font-semibold text-[#75000F]'; label.textContent = 'Platform kegiatan';
    const select = document.createElement('select'); select.id = 'fomoMeetingPlatform'; select.className = 'w-full rounded-xl border border-[#FBD5DD] bg-white px-3 py-3 text-xs';
    platforms.forEach(([value,title]) => select.add(new Option(title,value)));
    wrap.append(label,select); labelLokasi.before(wrap);
    const search = document.createElement('button'); search.type = 'button'; search.className = 'mt-2 rounded-lg border border-[#F5C6D0] px-3 py-2 text-xs font-semibold text-[#75000F]'; search.textContent = 'Cari alamat di peta';
    input.parentElement.after(search);
    let controller, lastSearch = 0;
    const hide = () => { controller?.abort(); dropdown.classList.add('hidden'); dropdown.replaceChildren(); };
    const infer = value => { try { const host = new URL(value).hostname.toLowerCase(); return /(^|\.)zoom\.us$/.test(host) ? 'zoom' : host==='meet.google.com' ? 'meet' : /(^|\.)teams\.microsoft\.com$/.test(host) ? 'teams' : /(^|\.)youtube\.com$/.test(host)||host==='youtu.be' ? 'youtube' : 'other'; } catch { return 'zoom'; } };
    function validateLink() {
        input.setCustomValidity('');
        if (!online() || !input.value.trim()) return;
        try { const url = new URL(input.value.trim()); if (!['http:','https:'].includes(url.protocol) || !url.hostname) throw Error(); }
        catch { input.setCustomValidity('Masukkan tautan meeting lengkap, diawali https:// atau http://.'); }
    }
    function syncFormatUI() {
        const isOnline = online(); hide(); wrap.hidden = !isOnline; search.hidden = isOnline;
        labelLokasi.innerHTML = isOnline ? 'Link Meeting / Live Streaming <span>*</span>' : 'Alamat Lokasi &amp; Nama Tempat <span>*</span>';
        input.type = isOnline ? 'url' : 'text';
        if (isOnline) select.value = infer(input.value);
        input.placeholder = isOnline ? platforms.find(p=>p[0]===select.value)[2] : 'Ketik nama tempat atau jalan';
        if(labelDetailLokasi) labelDetailLokasi.textContent = isOnline ? 'Catatan Akses (Opsional)' : 'Detail Alamat / Patokan (Opsional)';
        if(detailInput) detailInput.placeholder = isOnline ? 'Contoh: Ruang meeting dibuka 15 menit sebelum mulai' : 'Contoh: Lantai 2 Ruang Aula B';
        if(ikonLokasi) ikonLokasi.innerHTML = isOnline ? ikonGlobe : ikonPin;
        validateLink();
    }
    document.querySelectorAll('input[name="format_kegiatan"]').forEach(r=>r.addEventListener('change',syncFormatUI));
    select.addEventListener('change',()=> { input.placeholder = platforms.find(p=>p[0]===select.value)[2]; });
    input.addEventListener('input',()=> { hide(); if(online() && input.value) select.value = infer(input.value); validateLink(); });
    function message(text) { dropdown.replaceChildren(); const p = document.createElement('p'); p.className='px-4 py-3 text-xs text-[#720011]'; p.textContent=text; dropdown.append(p); dropdown.classList.remove('hidden'); }
    search.addEventListener('click',async()=> {
        if(online()) return;
        const keyword=input.value.trim(); if(keyword.length<3) { message('Masukkan minimal 3 karakter atau gunakan alamat manual.'); return; }
        if(Date.now()-lastSearch<1000) return;
        hide(); const request=new AbortController(); controller=request; lastSearch=Date.now();
        message('Mencari lokasi...');
        try {
            const url=new URL('https://nominatim.openstreetmap.org/search');
            Object.entries({q:keyword,format:'json',addressdetails:'1',limit:'6',countrycodes:'id'}).forEach(([k,v])=>url.searchParams.set(k,v));
            const response=await fetch(url,{signal:request.signal,headers:{'Accept-Language':'id-ID,id;q=0.9'}});
            if(!response.ok) throw Error(); const results=await response.json();
            if(request.signal.aborted || online() || input.value.trim()!==keyword) return;
            if(!Array.isArray(results)||!results.length) { message('Lokasi tidak ditemukan. Kamu tetap bisa menggunakan alamat yang diketik.'); return; }
            dropdown.replaceChildren();
            results.forEach(item=> { const b=document.createElement('button'); b.type='button'; b.className='block w-full px-4 py-2.5 text-left text-xs hover:bg-[#FFF0F2]'; b.textContent=item.display_name; b.addEventListener('click',()=>{input.value=item.display_name;hide();}); dropdown.append(b); });
            const attribution=document.createElement('a'); attribution.href='https://www.openstreetmap.org/copyright'; attribution.target='_blank'; attribution.rel='noopener noreferrer'; attribution.className='block px-4 py-2 text-[10px]'; attribution.textContent='© OpenStreetMap contributors'; dropdown.append(attribution);
        } catch(err) { if(err.name!=='AbortError' && !online()) message('Pencarian tidak tersedia. Gunakan alamat manual.'); }
    });
    document.addEventListener('click',e=> { if(e.target!==input && !search.contains(e.target) && !dropdown.contains(e.target)) hide(); });
    syncFormatUI();
});
</script>
