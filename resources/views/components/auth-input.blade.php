@props(['label', 'name', 'type' => 'text', 'placeholder' => '', 'icon'])

<div>
    <label for="{{ $name }}" class="mb-1 block text-xs font-semibold text-[#3B0A12]">
        {{ $label }}
    </label>

    <div class="relative">
        <svg class="absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#E58BA0]"
             fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/>
        </svg>

        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" placeholder="{{ $placeholder }}"
               class="w-full rounded-xl border border-[#FBD5DD] bg-white py-3 pl-10 {{ $type === 'password' ? 'pr-11' : 'pr-4' }} text-sm text-[#3B0A12] outline-none placeholder:text-[#F0A9B8] focus:border-[#8B0A1F] focus:ring-2 focus:ring-[#8B0A1F]/20">
        {{-- Tombol mata (khusus password) --}}
        @if ($type === 'password')
            <button
                type="button"
                aria-label="Tampilkan atau sembunyikan password"
                onclick="
                    const input = document.getElementById('{{ $name }}');
                    const tampil = input.type === 'password';
                    input.type = tampil ? 'text' : 'password';
                    this.querySelector('[data-eye]').classList.toggle('hidden', !tampil);
                    this.querySelector('[data-eye-off]').classList.toggle('hidden', tampil);
                "
                class="absolute right-3.5 top-1/2 -translate-y-1/2 text-[#E58BA0] transition hover:text-[#8B0A1F]"
            >
                {{-- Mata terbuka (password terlihat) --}}
                <svg data-eye class="hidden h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>

                {{-- Mata dicoret (password tersembunyi) --}}
                <svg data-eye-off class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>
                </svg>
            </button>
        @endif
    </div>

    @error($name)
        <p class="mt-1 text-xs leading-4 text-red-500">{{ $message }}</p>
    @enderror
</div>

@if ($type === 'password')
    @once
        <script>
            function togglePassword(id, button) {
                const input = document.getElementById(id);
                const isPassword = input.type === 'password';

                input.type = isPassword ? 'text' : 'password';

                button.setAttribute(
                    'aria-label',
                    isPassword ? 'Sembunyikan password' : 'Tampilkan password'
                );
                button.setAttribute(
                    'title',
                    isPassword ? 'Sembunyikan password' : 'Tampilkan password'
                );
            }
        </script>
    @endonce
@endif