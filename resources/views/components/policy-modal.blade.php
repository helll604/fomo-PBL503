<style>
    .fomo-policy-modal {
        position: fixed;
        inset: 0;
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(70, 20, 35, .42);
        backdrop-filter: blur(5px);
    }

    .fomo-policy-modal.active {
        display: flex;
    }

    /* Pembungkus kotak + tombol silang */
    .fomo-policy-wrapper {
        position: relative;
        width: 100%;
        max-width: 680px;
        margin-top: 48px; /* ruang untuk tombol silang */
    }

    .fomo-policy-box {
        width: 100%;
        max-height: 80vh;
        max-height: calc(100dvh - 112px);
        background: #fffafa;
        border-radius: 16px;
        box-shadow: 0 12px 40px rgba(70, 20, 35, .15);
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    /* Tombol tutup (di luar kotak, jarak 12px di atas kotak) */
    .fomo-policy-modal .fomo-policy-close {
        position: absolute;
        right: 0;
        top: -48px;
        box-sizing: border-box;
        width: 36px;
        height: 36px;
        min-width: 0;
        min-height: 0;
        margin: 0;
        padding: 0;
        display: grid;
        place-items: center;
        border: none;
        border-radius: 50%;
        background: #fffafa;
        color: #850d32;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(70, 20, 35, .18);
        transition: background .2s, color .2s;
    }

    .fomo-policy-modal .fomo-policy-close svg {
        display: block;
        width: 14px;
        height: 14px;
    }

    .fomo-policy-modal .fomo-policy-close:hover {
        background: #850d32;
        color: #fff;
    }

    /* Konten kebijakan */
    .fomo-policy-content {
        flex: 1;
        min-height: 0;
        overflow-y: auto;
        padding: 32px 35px 25px;
        color: #40353a;
        font-size: 13.5px;
        line-height: 1.85;
        text-align: left;
    }

    .fomo-policy-content h2 {
        font-size: 19px;
        font-weight: 700;
        color: #850d32;
        margin: 0 0 16px;
        line-height: 1.5;
    }

    .fomo-policy-content h3 {
        font-size: 15px;
        font-weight: 600;
        color: #850d32;
        margin: 26px 0 10px;
    }

    .fomo-policy-content p {
        margin: 0 0 14px;
    }

    .fomo-policy-content p:last-child {
        margin-bottom: 0;
    }

    /* Footer persetujuan */
    .fomo-policy-footer {
        flex-shrink: 0;
        border-top: 1px solid #f0e3e7;
        background: #fff7f9;
        padding: 17px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
    }

    .fomo-policy-agreement {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 12.5px;
        line-height: 1.6;
        color: #42323a;
        cursor: pointer;
    }

    .fomo-policy-agreement input {
        width: 18px;
        height: 18px;
        margin-top: 2px;
        accent-color: #850d32;
        flex-shrink: 0;
        cursor: pointer;
    }

    .fomo-policy-agreement strong {
        color: #850d32;
    }

    /* Tombol lanjutkan */
    .fomo-policy-continue {
        border: none;
        border-radius: 10px;
        background: #850d32;
        color: white;
        padding: 12px 25px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
        transition: .2s;
    }

    .fomo-policy-continue:disabled {
        opacity: .45;
        cursor: not-allowed;
    }

    .fomo-policy-continue:not(:disabled):hover {
        background: #650a27;
    }

    /* Link kebijakan pada halaman registrasi */
    .fomo-policy-link {
        color: #850d32 !important;
        text-decoration: underline !important;
        text-underline-offset: 3px;
        font-weight: 600;
        cursor: pointer;
        transition: color .2s ease;
    }

    .fomo-policy-link:hover {
        color: #b52b52 !important;
    }

    /* Tampilan HP */
    @media (max-width: 576px) {
        .fomo-policy-modal {
            padding: 20px;
        }

        .fomo-policy-wrapper {
            max-width: 360px;
        }

        .fomo-policy-box {
            border-radius: 14px;
        }

        .fomo-policy-content {
            padding: 24px 22px 20px;
            font-size: 13px;
            line-height: 1.85;
        }

        .fomo-policy-content h2 {
            font-size: 16px;
            margin-bottom: 14px;
        }

        .fomo-policy-content h3 {
            font-size: 14px;
            margin: 24px 0 10px;
        }

        .fomo-policy-footer {
            flex-direction: column;
            align-items: stretch;
            gap: 14px;
            padding: 16px 20px 18px;
        }

        .fomo-policy-agreement {
            font-size: 12px;
        }

        .fomo-policy-continue {
            width: 100%;
            padding: 12px;
        }
    }
</style>


<!-- POP UP SYARAT DAN KEBIJAKAN FOMO -->
<div class="fomo-policy-modal" id="fomoPolicyModal">

    <div class="fomo-policy-wrapper">

        <button type="button"
                class="fomo-policy-close"
                id="fomoPolicyClose"
                aria-label="Tutup">
            <svg viewBox="0 0 14 14" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <path d="M2 2l10 10M12 2L2 12"/>
            </svg>
        </button>

        <div class="fomo-policy-box">

            <div class="fomo-policy-content">

                <h2>Syarat dan Ketentuan serta Kebijakan Privasi</h2>

                <p>
                    Selamat datang di FOMO (Forum Organizer dan Media Online).
                    Dengan mengakses dan menggunakan layanan FOMO, pengguna
                    dianggap telah membaca, memahami, dan menyetujui syarat
                    penggunaan serta kebijakan privasi yang berlaku.
                </p>

                <h3>Syarat dan Ketentuan</h3>

                <p>
                    FOMO merupakan platform digital yang membantu pengguna
                    menemukan informasi acara, melakukan pendaftaran, dan
                    membantu penyelenggara mengelola kegiatan.
                </p>
                <p>
                    Pengguna wajib memberikan informasi yang benar dan valid
                    serta bertanggung jawab atas keamanan akun masing-masing.
                    Setiap pengguna wajib menggunakan layanan sesuai ketentuan
                    yang berlaku dan dilarang melakukan penipuan,
                    menyalahgunakan identitas, mengakses akun tanpa izin,
                    maupun mengganggu keamanan sistem.
                </p>
                <p>
                    Penyelenggara bertanggung jawab atas kebenaran informasi
                    acara dan pelaksanaan kegiatan yang dipublikasikan.
                    Perubahan atau pembatalan acara wajib diinformasikan
                    kepada peserta. FOMO berhak melakukan pembatasan akun
                    atau penanganan terhadap aktivitas yang terbukti melanggar
                    ketentuan maupun peraturan perundang-undangan.
                </p>

                <h3>Kebijakan Privasi</h3>

                <p>
                    FOMO mengumpulkan informasi pribadi pengguna, seperti
                    nama lengkap, alamat email, nomor telepon, informasi akun,
                    serta riwayat pendaftaran acara untuk keperluan pengelolaan
                    akun dan penyediaan layanan.
                </p>
                <p>
                    Informasi tersebut digunakan untuk memproses pendaftaran,
                    memberikan konfirmasi, menyampaikan informasi kegiatan,
                    serta meningkatkan keamanan dan kualitas platform.
                </p>
                <p>
                    FOMO berupaya melindungi data pribadi pengguna dan tidak
                    menjual informasi pribadi kepada pihak lain. Informasi
                    dapat dibagikan secara terbatas kepada penyelenggara acara
                    atau penyedia layanan pendukung apabila diperlukan untuk
                    menjalankan layanan maupun memenuhi kewajiban hukum.
                </p>
                <p>
                    Pengguna berhak meminta akses, perbaikan, dan penghapusan
                    data pribadi sesuai ketentuan peraturan perundang-undangan
                    yang berlaku.
                </p>

            </div>

            <!-- Persetujuan -->
            <div class="fomo-policy-footer">

                <label class="fomo-policy-agreement">

                    <input type="checkbox"
                           id="fomoPolicyCheck">

                    <span>
                        Saya telah membaca dan menyetujui
                        <strong>Syarat dan Ketentuan</strong>
                        serta <strong>Kebijakan Privasi</strong> FOMO.
                    </span>

                </label>

                <button type="button"
                        class="fomo-policy-continue"
                        id="fomoPolicyContinue"
                        disabled>
                    Lanjutkan
                </button>

            </div>

        </div>
    </div>
</div>


<!-- Nilai persetujuan -->
<input type="hidden"
       name="terms_accepted"
       id="fomoTermsAccepted"
       value="0">


<script>
document.addEventListener('DOMContentLoaded', function () {

    const modal = document.getElementById('fomoPolicyModal');
    const closeBtn = document.getElementById('fomoPolicyClose');
    const checkbox = document.getElementById('fomoPolicyCheck');
    const continueBtn = document.getElementById('fomoPolicyContinue');
    const acceptedInput = document.getElementById('fomoTermsAccepted');

    // Membuka pop-up dari link kebijakan
    document.querySelectorAll('[data-policy-open]').forEach(link => {

        link.addEventListener('click', function (e) {
            e.preventDefault();

            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        });

    });

    // Checkbox persetujuan
    checkbox.addEventListener('change', function () {
        continueBtn.disabled = !this.checked;
        acceptedInput.value = this.checked ? '1' : '0';
    });

    // Tombol lanjutkan
    continueBtn.addEventListener('click', function () {

        if (!checkbox.checked) return;

        acceptedInput.value = '1';

        modal.classList.remove('active');
        document.body.style.overflow = '';

    });

    // Tombol tutup
    function closeModal() {
        modal.classList.remove('active');
        document.body.style.overflow = '';
    }

    closeBtn.addEventListener('click', closeModal);

    // Klik area luar pop-up
    modal.addEventListener('click', function (e) {
        if (e.target === modal) {
            closeModal();
        }
    });

    // Validasi sebelum form dikirim
    const form = modal.closest('form');

    if (form) {

        form.addEventListener('submit', function (e) {

            if (acceptedInput.value !== '1') {

                e.preventDefault();

                modal.classList.add('active');
                document.body.style.overflow = 'hidden';

            }

        });

    }

});
</script>