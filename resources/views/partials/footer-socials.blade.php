@php
    $footerSocialLinks = [
        [
            'label' => 'Instagram @fomo.event_',
            'href' => 'https://www.instagram.com/fomo.event_/',
            'external' => true,
            'paths' => [
                'M7 3h10a4 4 0 014 4v10a4 4 0 01-4 4H7a4 4 0 01-4-4V7a4 4 0 014-4zM16 12a4 4 0 11-8 0 4 4 0 018 0zM17.5 6.5h.01',
            ],
        ],
        [
            'label' => 'WhatsApp +62 851-8150-2352',
            'href' => 'https://wa.me/6285181502352',
            'external' => true,
            'paths' => [
                'M3 21l1.65-3.8a9 9 0 1 1 3.4 2.9L3 21',
                'M9 10a.5.5 0 0 0 1 0V9a.5.5 0 0 0-1 0v1a5 5 0 0 0 5 5h1a.5.5 0 0 0 0-1h-1a.5.5 0 0 0 0 1',
            ],
        ],
        [
            'label' => 'Email fomobatam@gmail.com',
            'href' => 'mailto:fomobatam@gmail.com',
            'external' => false,
            'paths' => [
                'M3 5h18v14H3zM3 6l9 7 9-7',
            ],
        ],
    ];
@endphp

<div class="{{ $wrapperClass ?? 'mt-4 flex items-center gap-4 text-[#75000F]' }}">
    @foreach ($footerSocialLinks as $social)
        <a href="{{ $social['href'] }}"
           @if ($social['external']) target="_blank" rel="noopener noreferrer" @endif
           title="{{ $social['label'] }}"
           aria-label="{{ $social['label'] }}"
           class="inline-flex items-center justify-center rounded-md text-[#75000F] transition hover:scale-110 hover:text-[#52000A]">
            <svg viewBox="0 0 24 24"
                 class="{{ $iconClass ?? 'h-[18px] w-[18px]' }}"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.7"
                 stroke-linecap="round"
                 stroke-linejoin="round"
                 aria-hidden="true">
                @foreach ($social['paths'] as $path)
                    <path d="{{ $path }}"/>
                @endforeach
            </svg>
        </a>
    @endforeach
</div>
