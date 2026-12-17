<header class="sticky top-0 z-[100] bg-[#0b1c2d] py-[1.1rem]">

    <div class="mx-auto flex max-w-[1200px] items-center justify-between px-6">

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="text-[1.55rem] font-bold tracking-[-0.5px] text-white">
            Akuntan<span class="text-[#3b82f6]">Dit</span>
        </a>

        @if (session('error'))
            <div id="flash-message"
                class="rounded-lg bg-[#fee2e2] px-4 py-2 text-[0.85rem] font-medium text-[#b91c1c] transition-opacity duration-300">
                {{ session('error') }}
            </div>

            <script>
                setTimeout(() => {
                    const message = document.getElementById('flash-message');

                    if (message) {
                        message.style.opacity = '0';

                        setTimeout(() => {
                            message.remove();
                        }, 300);
                    }
                }, 3000);
            </script>
        @endif

        {{-- Actions --}}
        <div class="flex items-center gap-4">

            {{-- Login / Register --}}
            @guest
                <a href="{{ route('login') }}"
                    class="rounded-full bg-[#94a3b8] px-[22px] py-[10px] text-[0.9rem] font-semibold text-[#0f172a] transition-all duration-200 hover:-translate-y-px hover:bg-[#cbd5e1]">
                    Masuk / Daftar
                </a>
            @endguest

            @auth
                <div class="relative" x-data="{ open: false }">

                    {{-- Tombol User --}}
                    <button type="button" id="user-menu-button" @click="open = !open"
                        class="flex items-center gap-2 rounded-full bg-[#1e3a5f] px-4 py-[9px] text-[0.9rem] font-semibold text-white transition-all duration-200 hover:bg-[#27496d]">

                        {{-- Icon User --}}
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M20 21a8 8 0 0 0-16 0" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>

                        {{-- Nama User --}}
                        <span class="max-w-[120px] truncate">
                            {{ Auth::user()->name }}
                        </span>

                        {{-- Panah --}}
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="transition-transform duration-200"
                            :class="{ 'rotate-180': open }">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </button>

                    {{-- Dropdown --}}
                    <div id="user-menu" x-show="open" x-cloak @click.outside="open = false"
                        class="absolute right-0 top-full z-[200] mt-3 w-[190px] rounded-xl bg-white p-2 shadow-[0_15px_40px_rgba(0,0,0,0.2)]">

                        {{-- Nama --}}
                        <div class="border-b border-[#e2e8f0] px-3 py-2">
                            <p class="truncate text-[0.85rem] font-semibold text-[#0b1c2d]">
                                {{ Auth::user()->name }}
                            </p>
                            <p class="truncate text-[0.75rem] text-[#64748b]">
                                {{ Auth::user()->email }}
                            </p>
                        </div>

                        {{-- Profil --}}
                        <a href="{{ route('profile.show') }}"
                            class="mt-1 flex items-center gap-2 rounded-lg px-3 py-2 text-[0.85rem] text-[#475569] transition-colors hover:bg-[#f1f5f9] hover:text-[#0b1c2d]">

                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <circle cx="12" cy="8" r="4" />
                                <path d="M4 21a8 8 0 0 1 16 0" />
                            </svg>

                            Profil Saya
                        </a>

                        {{-- Logout --}}
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button type="submit"
                                class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-[0.85rem] font-medium text-[#ef4444] transition-colors hover:bg-red-50">

                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M9 21H5a2 2 0 0 1-2-2h4" />
                                    <polyline points="16 17 21 12 16 7" />
                                    <line x1="21" y1="12" x2="9" y2="12" />
                                </svg>

                                Keluar
                            </button>
                        </form>

                    </div>
                </div>
            @endauth

        </div>
    </div>
</header>
