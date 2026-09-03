<header class="sticky top-0 z-[100] bg-[#0b1c2d] py-[1.1rem]">
    <div class="mx-auto flex max-w-[1200px] items-center justify-between px-6">

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="text-[1.55rem] font-bold tracking-[-0.5px] text-white">
            Akuntan<span class="text-[#3b82f6]">Dit</span>
        </a>

        {{-- Actions --}}
        <div class="flex items-center gap-4">

            {{-- Cart --}}
            <button type="button" aria-label="Keranjang Belanja"
                class="relative flex items-center justify-center p-2 text-white transition-all duration-200 hover:-translate-y-px hover:text-[#60a5fa]">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="8" cy="21" r="1" />
                    <circle cx="19" cy="21" r="1" />
                    <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                </svg>

                <span
                    class="absolute right-[2px] top-[2px] flex h-[18px] w-[18px] items-center justify-center rounded-full border-2 border-[#0b1c2d] bg-[#ef4444] text-[0.68rem] font-bold text-white">
                    0
                </span>
            </button>

            {{-- Login / Register --}}
            <a href="{{ route('login') }}"
                class="rounded-full bg-[#94a3b8] px-[22px] py-[10px] text-[0.9rem] font-semibold text-[#0f172a] transition-all duration-200 hover:-translate-y-px hover:bg-[#cbd5e1]">
                Masuk / Daftar
            </a>

        </div>
    </div>
</header>
