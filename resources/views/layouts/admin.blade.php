<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Admin AkuntanDit</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#f8fafc] text-[#0b1c2d]">

    <div class="min-h-screen flex">

        {{-- Sidebar --}}
        <aside class="relative flex min-h-screen w-64 flex-col overflow-hidden bg-[#0b1c2d] text-white">

            {{-- Decorative Background --}}
            <div class="pointer-events-none absolute -right-16 -top-16 h-40 w-40 rounded-full bg-[#3b82f6]/10 blur-3xl">
            </div>

            <div
                class="pointer-events-none absolute -bottom-20 -left-16 h-40 w-40 rounded-full bg-[#3b82f6]/10 blur-3xl">
            </div>


            {{-- Logo --}}
            <div class="relative p-6">

                <a href="{{ route('home') }}" class="text-[1.55rem] font-bold tracking-[-0.5px] text-white">
                    Akuntan<span class="text-[#3b82f6]">Dit</span>
                </a>

                <p class="mt-1 text-xs font-medium tracking-wide text-slate-400">
                    ADMIN PANEL
                </p>

            </div>


            {{-- Divider --}}
            <div class="mx-6 border-t border-white/10"></div>


            {{-- Navigation --}}
            <nav class="relative mt-6 flex-1 px-4">

                <p class="mb-3 px-3 text-[10px] font-semibold uppercase tracking-[0.15em] text-slate-500">
                    Manajemen
                </p>

                <div class="space-y-1">

                    {{-- Dashboard --}}
                    <a href="{{ route('admin.dashboard') }}"
                        class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm font-medium transition
                        {{ request()->routeIs('admin.dashboard')
                            ? 'bg-white/10 text-white'
                            : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">

                        <span class="text-[#3b82f6]">▣</span>

                        <span>Dashboard</span>
                    </a>


                    {{-- Users --}}
                    <a href="{{ route('admin.users') }}"
                        class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm font-medium transition
                        {{ request()->routeIs('admin.users')
                            ? 'bg-white/10 text-white'
                            : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">

                        <span class="text-slate-400">♟</span>

                        <span>Users</span>
                    </a>


                    {{-- Penjualan --}}
                    <a href="{{ route('admin.sales') }}"
                        class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm font-medium transition
                        {{ request()->routeIs('admin.sales')
                            ? 'bg-white/10 text-white'
                            : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">

                        <span class="text-slate-400">◈</span>

                        <span>Penjualan</span>
                    </a>


                    {{-- Produk --}}
                    <a href="#"
                        class="flex items-center gap-3 rounded-lg border-l-2 border-transparent px-4 py-3 text-sm font-medium text-slate-300 transition hover:bg-white/5 hover:text-white">

                        <span class="text-slate-400">□</span>

                        <span>Produk</span>
                    </a>


                    {{-- Entitlements --}}
                    <a href="#"
                        class="flex items-center gap-3 rounded-lg border-l-2 border-transparent px-4 py-3 text-sm font-medium text-slate-300 transition hover:bg-white/5 hover:text-white">

                        <span class="text-slate-400">✓</span>

                        <span>Akses User</span>
                    </a>

                </div>

            </nav>


            {{-- Bottom Navigation --}}
            <div class="relative px-4 pb-5">

                <div class="mb-4 border-t border-white/10"></div>

                <a href="{{ url('/') }}"
                    class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm font-medium text-slate-300 transition hover:bg-white/5 hover:text-white">

                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="h-5 w-5 text-slate-400">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12h18" />
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 3c2.25 2.25 3.5 5.25 3.5 9s-1.25 6.75-3.5 9c-2.25-2.25-3.5-5.25-3.5-9S9.75 5.25 12 3Z" />
                    </svg>

                    <span>Lihat Website</span>
                </a>

                <form method="POST" action="{{ route('logout') }}" class="mt-1">
                    @csrf

                    <button type="submit"
                        class="flex w-full items-center gap-3 rounded-lg px-4 py-3 text-left text-sm font-medium text-slate-300 transition hover:bg-white/5 hover:text-white">

                        <span class="text-slate-400">→</span>

                        <span>Logout</span>

                    </button>
                </form>

            </div>

        </aside>

        {{-- Main Content --}}
        <main class="flex-1">
            @yield('content')
        </main>

    </div>

</body>

</html>
