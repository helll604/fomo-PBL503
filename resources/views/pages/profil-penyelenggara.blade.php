@php
    $orgName = $profile?->organization_name ?: $organizer->name;
    $orgInit = mb_strtoupper(mb_substr($orgName, 0, 2));
    $verified = ($profile?->verification_status ?? '') === 'terverifikasi';
    $bio = trim((string) ($profile?->bio ?? ''));
    $igRaw = trim((string) ($profile?->instagram ?? ''));
    $webRaw = trim((string) ($profile?->website ?? ''));
    $igUrl = $igRaw !== ''
        ? (preg_match('/^https?:\/\//i', $igRaw) ? $igRaw : 'https://instagram.com/' . ltrim($igRaw, '@/'))
        : null;
    $webUrl = $webRaw !== ''
        ? (preg_match('/^https?:\/\//i', $webRaw) ? $webRaw : 'https://' . $webRaw)
        : null;
    $waDigits = preg_replace('/[^0-9]/', '', (string) ($profile?->whatsapp ?? ''));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.favicon')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $orgName }} - Penyelenggara FOMO</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-[#FFF5F5] font-['Plus_Jakarta_Sans'] text-[#4A0510] antialiased">
    @auth
        @include('partials.navbar-peserta', ['active' => 'jelajah'])
    @else
        @include('partials.navbar-guest')
    @endauth

    <main class="mx-auto w-full max-w-[1180px] flex-1 px-4 pb-24 pt-20 lg:px-8 lg:pb-16 lg:pt-28">
        <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('jelajah') }}"
           class="mb-4 inline-flex items-center gap-1.5 rounded-full border border-[#F0D5DC] bg-white px-3.5 py-1.5 text-xs font-bold text-[#75000F] shadow-sm transition hover:bg-[#FFF0F2]">
            &larr; Kembali
        </a>

        {{-- CARD PENYELENGGARA --}}
        <section class="overflow-hidden rounded-2xl border border-[#F2D5DD] bg-white shadow-[0_14px_36px_rgba(117,0,15,0.07)] sm:rounded-[28px]">
            {{-- Banner Header --}}
            <div class="relative z-0 h-20 bg-gradient-to-r from-[#75000F] via-[#961529] to-[#C23E60] sm:h-32">
                <div class="pointer-events-none absolute -right-10 -top-10 h-32 w-32 rounded-full bg-white/10 blur-xl sm:h-40 sm:w-40"></div>
                <div class="pointer-events-none absolute bottom-0 left-1/3 h-24 w-24 rounded-full bg-[#FFE4EA]/15 blur-xl sm:h-28 sm:w-28"></div>
            </div>

            <div class="relative z-10 px-4 pb-5 sm:px-8 sm:pb-8">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                    <div class="flex flex-col gap-2.5 sm:flex-row sm:items-start sm:gap-5">
                        <span class="relative -mt-9 flex size-16 shrink-0 items-center justify-center overflow-hidden rounded-full bg-gradient-to-br from-[#75000F] to-[#D45378] text-lg font-extrabold text-white shadow-lg ring-4 ring-white sm:-mt-12 sm:size-24 sm:text-xl">
                            {{ $orgInit }}
                            @if ($organizer->avatar_url)
                                <img src="{{ $organizer->avatar_url }}" alt="{{ $orgName }}" class="absolute inset-0 size-full object-cover" onerror="this.remove()">
                            @endif
                        </span>

                        <div class="min-w-0 sm:pt-4">
                            <div class="flex flex-wrap items-center gap-2">
                                <h1 class="text-lg font-extrabold tracking-tight text-[#75000F] sm:text-2xl">{{ $orgName }}</h1>
                                @if ($verified)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-[#E9F9EE] px-2.5 py-0.5 text-[10px] font-bold text-[#1E8A4C] sm:text-[11px]">
                                        <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        Terverifikasi
                                    </span>
                                @endif
                            </div>
                            @if ($profile?->address)
                                <p class="mt-1 flex items-center gap-1.5 text-xs font-medium text-[#9B2C4A]">
                                    <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/><circle cx="12" cy="11" r="3"/></svg>
                                    {{ $profile->address }}
                                </p>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2.5 sm:w-[240px] sm:gap-3 lg:pt-4">
                        <div class="rounded-xl border border-[#F6DDE3] bg-[#FFF8F9] px-3 py-2 text-center sm:rounded-2xl sm:px-4 sm:py-3">
                            <p class="text-base font-extrabold text-[#75000F] sm:text-xl">{{ $events->count() }}</p>
                            <p class="text-[10px] font-semibold text-[#9B2C4A] sm:text-[11px]">Event Publik</p>
                        </div>
                        <div class="rounded-xl border border-[#F6DDE3] bg-[#FFF8F9] px-3 py-2 text-center sm:rounded-2xl sm:px-4 sm:py-3">
                            <p class="text-base font-extrabold text-[#75000F] sm:text-xl">{{ $totalParticipants }}</p>
                            <p class="text-[10px] font-semibold text-[#9B2C4A] sm:text-[11px]">Peserta</p>
                        </div>
                    </div>
                </div>

                <div class="mt-4 border-t border-[#F4E3E7] pt-4 sm:mt-5 sm:pt-5">
                    <p class="max-w-3xl text-xs leading-relaxed text-[#5C313A] sm:text-sm">
                        {{ $bio !== '' ? $bio : 'Penyelenggara kegiatan komunitas di platform FOMO.' }}
                    </p>

                    @if ($igUrl || $webUrl || $waDigits !== '')
                        <div class="mt-3.5 flex flex-wrap gap-2">
                            @if ($igUrl)
                                <a href="{{ $igUrl }}" target="_blank" rel="noopener noreferrer"
                                   class="inline-flex items-center gap-1.5 rounded-full bg-[#FFF0F2] px-3.5 py-1.5 text-[11px] font-bold text-[#75000F] transition hover:bg-[#FFE1E7] sm:px-4 sm:py-2 sm:text-xs">
                                    <span>Instagram / Portofolio</span>
                                    <span>&nearr;</span>
                                </a>
                            @endif
                            @if ($webUrl)
                                <a href="{{ $webUrl }}" target="_blank" rel="noopener noreferrer"
                                   class="inline-flex items-center gap-1.5 rounded-full bg-[#FFF0F2] px-3.5 py-1.5 text-[11px] font-bold text-[#75000F] transition hover:bg-[#FFE1E7] sm:px-4 sm:py-2 sm:text-xs">
                                    <span>Website Resmi</span>
                                    <span>&nearr;</span>
                                </a>
                            @endif
                            @if ($waDigits !== '')
                                <a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener noreferrer"
                                   class="inline-flex items-center gap-1.5 rounded-full border border-[#E9C6CE] bg-white px-3.5 py-1.5 text-[11px] font-bold text-[#75000F] transition hover:bg-[#FFF8F9] sm:px-4 sm:py-2 sm:text-xs">
                                    Hubungi WhatsApp
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </section>

        {{-- DAFTAR EVENT PUBLIK PENYELENGGARA --}}
        <section class="mt-6 sm:mt-8">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-base font-extrabold text-[#75000F] sm:text-xl">Kegiatan oleh {{ $orgName }}</h2>
                <span class="shrink-0 whitespace-nowrap rounded-full bg-white px-3 py-1 text-[11px] font-bold text-[#9B2C4A] shadow-sm sm:text-xs">{{ $events->count() }} Kegiatan</span>
            </div>

            @if ($events->isEmpty())
                <div class="mt-4 rounded-2xl border border-dashed border-[#EBC7D0] bg-white p-8 text-center text-sm text-[#9B2C4A]">
                    Belum ada kegiatan publik dari penyelenggara ini.
                </div>
            @else
                <div class="mt-4 grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-3">
                    @foreach ($events as $item)
                        <article class="group overflow-hidden rounded-2xl border border-[#F2D5DD] bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                            <a href="{{ route('event.detail', ['slug' => $item->share_slug]) }}" class="block">
                                <div class="relative aspect-[16/10] w-full bg-[#FBD5DD]">
                                    <img src="{{ $item->gambar_url ?: asset('images/logo-fomo.png') }}" alt="{{ $item->title }}" class="h-full w-full object-cover">
                                    <span class="absolute left-2 top-2 max-w-[75%] truncate rounded-full bg-white/95 px-2 py-0.5 text-[9px] font-bold text-[#75000F] shadow-sm sm:left-3 sm:top-3 sm:px-2.5 sm:py-1 sm:text-[10px]">
                                        {{ $item->categories->first()->name ?? 'Lainnya' }}
                                    </span>
                                    <span class="absolute bottom-2 right-2 rounded-full bg-[#75000F] px-2 py-0.5 text-[9px] font-bold text-white shadow-sm sm:bottom-3 sm:right-3 sm:px-3 sm:py-1 sm:text-[10px]">
                                        {{ $item->ticket_type === 'gratis' ? 'Gratis' : 'Rp ' . number_format($item->price, 0, ',', '.') }}
                                    </span>
                                </div>
                                <div class="p-2.5 sm:p-4">
                                    <p class="truncate text-[10px] font-medium text-[#9B2C4A] sm:text-[11px]">
                                        {{ $item->start_at?->translatedFormat('d M Y • H:i') }} WIB
                                    </p>
                                    <h3 class="mt-1 line-clamp-2 text-xs font-bold leading-snug text-[#4A0510] group-hover:text-[#75000F] sm:mt-1.5 sm:text-base">
                                        {{ $item->title }}
                                    </h3>
                                    <p class="mt-1 line-clamp-1 text-[10px] text-[#79545C] sm:line-clamp-2 sm:text-xs">
                                        {{ $item->location_detail ?: 'Lihat detail lokasi' }}
                                    </p>
                                </div>
                            </a>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </main>

    @include('partials.footer-tamu')
</body>
</html>
