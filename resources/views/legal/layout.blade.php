<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.favicon')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') - FOMO</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { margin:0; background:#FFF5F5; color:#40353a; font-family:'Plus Jakarta Sans',sans-serif; }
        .wrap { max-width:760px; margin:0 auto; padding:32px 16px 48px; }
        .back { display:inline-flex; align-items:center; gap:6px; background:#fff; color:#75000F; border:1px solid #e8c9ce; border-radius:999px; padding:8px 18px 8px 14px; font-size:14px; font-weight:600; text-decoration:none; transition:background .2s, color .2s; }
        .back:hover, .back:focus-visible { background:#75000F; color:#fff; }
        .card { margin-top:16px; background:#fff; border-radius:20px; padding:40px; box-shadow:0 20px 60px rgba(139,10,31,.08); }
        h1 { margin:0 0 28px; font-size:28px; color:#75000F; line-height:1.35; }
        h2 { margin:32px 0 10px; font-size:17px; color:#850d32; line-height:1.5; }
        p, li { font-size:14.5px; line-height:1.85; }
        p { margin:0 0 14px; }
        ul { margin:0 0 14px; padding-left:20px; }
        li { margin-bottom:6px; }
        .card a { color:#850d32; }
        @media (max-width:576px) {
            .wrap { padding:20px 14px 32px; }
            .card { padding:24px 20px; border-radius:16px; }
            h1 { font-size:22px; }
            h2 { font-size:15.5px; }
            p, li { font-size:13.5px; }
        }
    </style>
</head>
<body>
    <main class="wrap">
        <a class="back" href="{{ url('/') }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M15 18l-6-6 6-6"/>
            </svg>
            Kembali ke Beranda
        </a>
        <article class="card">
            <h1>@yield('judul')</h1>

            @yield('isi')
        </article>
    </main>
</body>
</html>