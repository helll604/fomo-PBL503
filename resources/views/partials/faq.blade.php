<div class="fomo-faq">
    <div class="fomo-faq-panel" id="fomoFaqPanel" hidden>
        <div class="fomo-faq-head">
            <strong>Ada yang bisa dibantu?</strong>
            <span>Pertanyaan yang sering ditanyakan</span>
        </div>
        <div class="fomo-faq-body">
            <details name="fomo-faq">
                <summary>Bagaimana cara daftar acara?</summary>
                <p>Pilih acara, klik daftar, lalu tiketmu muncul di Kegiatan Saya.</p>
            </details>
            <details name="fomo-faq">
                <summary>Kalau acara dibatalkan?</summary>
                <p>Dana yang sudah dibayarkan akan dikembalikan.</p>
            </details>
            <details name="fomo-faq">
                <summary>Kode OTP tidak masuk?</summary>
                <p>Cek folder spam, lalu coba kirim ulang kodenya.</p>
            </details>
            <div class="fomo-faq-actions">
                <a class="fomo-faq-wa" href="https://wa.me/6285181502352" target="_blank" rel="noopener noreferrer">Chat WhatsApp</a>
                @unless (request()->routeIs('faq'))
                    <a class="fomo-faq-more" href="{{ route('faq') }}">Lihat Halaman FAQ &rarr;</a>
                @endunless
            </div>
        </div>
    </div>

    <button type="button" class="fomo-faq-btn" id="fomoFaqBtn" aria-label="Buka FAQ" aria-expanded="false" aria-controls="fomoFaqPanel">?</button>
</div>

@once
<style>
    .fomo-faq { position:fixed; right:20px; bottom:20px; z-index:9999; display:flex; flex-direction:column; align-items:flex-end; gap:12px; font-family:'Plus Jakarta Sans',sans-serif; text-align:left; }
    .fomo-faq-panel { width:320px; max-width:calc(100vw - 32px); max-height:calc(100dvh - 110px); overflow-y:auto; background:#fff; border:1px solid #e8c9ce; border-radius:16px; box-shadow:0 16px 40px rgba(117,0,15,.18); }
    .fomo-faq-panel[hidden] { display:none; }
    .fomo-faq-head { background:#75000F; color:#fff; padding:14px 16px; }
    .fomo-faq-head strong { display:block; font-size:15px; }
    .fomo-faq-head span { font-size:12px; }
    .fomo-faq-body { padding:2px 16px 14px; font-size:13px; color:#40353a; }
    .fomo-faq details { border-bottom:1px solid #f0dde0; padding:12px 0; }
    .fomo-faq summary { display:flex; justify-content:space-between; align-items:center; gap:10px; cursor:pointer; list-style:none; color:#75000F; font-weight:600; }
    .fomo-faq summary::-webkit-details-marker { display:none; }
    .fomo-faq summary::after { content:''; flex:none; width:7px; height:7px; border-right:2px solid #75000F; border-bottom:2px solid #75000F; transform:rotate(45deg); transition:transform .2s; }
    .fomo-faq details[open] summary::after { transform:rotate(225deg); }
    .fomo-faq details p { margin:8px 0 0; line-height:1.6; }
    .fomo-faq-actions { display:flex; flex-direction:column; gap:8px; margin-top:12px; }
    .fomo-faq-wa { display:block; padding:8px; text-align:center; color:#75000F; border:1px solid #75000F; border-radius:999px; text-decoration:none; font-weight:600; transition:background .2s, color .2s; }
    .fomo-faq-wa:hover { background:#75000F; color:#fff; }
    .fomo-faq-more { display:block; text-align:center; font-size:12px; font-weight:600; color:#9B2C4A; text-decoration:none; padding:2px 0; }
    .fomo-faq-more:hover { color:#75000F; text-decoration:underline; }
    .fomo-faq-btn { width:54px; height:54px; border:0; border-radius:50%; background:#75000F; color:#fff; font-size:24px; font-weight:700; cursor:pointer; box-shadow:0 8px 20px rgba(117,0,15,.3); transition:transform .2s, background .2s; }
    .fomo-faq-btn:hover { background:#52000A; transform:translateY(-2px); }
    @media (max-width: 1023px) {
        .fomo-faq { right:16px; bottom:calc(78px + env(safe-area-inset-bottom, 0px)); }
        .fomo-faq-panel { max-height:calc(100dvh - 165px); }
        .fomo-faq-btn { width:46px; height:46px; font-size:20px; }
    }
    .fomo-faq-btn { animation:fomo-pantul 1.4s ease-in-out infinite; }
.fomo-faq-btn:hover,
.fomo-faq-btn[aria-expanded="true"] { animation:none; }
@keyframes fomo-pantul { 50% { transform:translateY(-10px); } }
@media (prefers-reduced-motion: reduce) { .fomo-faq-btn { animation:none; } }
</style>

<script>
    (function () {
        var btn = document.getElementById('fomoFaqBtn');
        var panel = document.getElementById('fomoFaqPanel');
        var wrap = btn ? btn.closest('.fomo-faq') : null;
        if (!btn || !panel || btn.dataset.faqReady) return;
        btn.dataset.faqReady = '1';

        function setOpen(buka) {
            panel.hidden = !buka;
            btn.textContent = buka ? '✕' : '?';
            btn.setAttribute('aria-expanded', String(buka));
            btn.setAttribute('aria-label', buka ? 'Tutup FAQ' : 'Buka FAQ');
        }

        btn.addEventListener('click', function () {
            setOpen(panel.hidden);
        });

        document.addEventListener('click', function (e) {
            if (!panel.hidden && wrap && !wrap.contains(e.target)) {
                setOpen(false);
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !panel.hidden) {
                setOpen(false);
                btn.focus();
            }
        });
    })();
</script>
@endonce