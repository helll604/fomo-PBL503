@props(['label', 'name', 'type' => 'text', 'placeholder' => '', 'icon'])

<div>
    <label for="{{ $name }}" class="mb-1 block text-xs font-semibold text-[#3B0A12]">{{ $label }}</label>
    <div class="relative">
        <svg class="absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#E58BA0]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/>
        </svg>
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" placeholder="{{ $placeholder }}"
               class="w-full rounded-xl border border-[#FBD5DD] bg-white py-3 pl-10 pr-4 text-sm text-[#3B0A12] outline-none placeholder:text-[#F0A9B8] focus:border-[#8B0A1F] focus:ring-2 focus:ring-[#8B0A1F]/20">
    </div>
</div>