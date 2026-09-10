@extends('layouts.auth')

@section('title', 'Masuk - AkuntanDit')

@section('content')

    <div
        class="w-full max-w-[420px] rounded-[20px] bg-white px-6 py-8 shadow-[0_25px_50px_rgba(0,0,0,0.3)] sm:px-9 sm:py-10">

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="mb-7 inline-block text-[1.6rem] font-bold tracking-[-0.5px] text-[#0b1c2d]">
            Akuntan<span class="text-[#3b82f6]">Dit</span>
        </a>

        {{-- Heading --}}
        <h1 class="mb-2 text-[1.7rem] font-bold text-[#0b1c2d]">
            Masuk ke Akun
        </h1>

        <p class="mb-8 text-[0.95rem] leading-[1.5] text-[#64748b]">
            Selamat datang kembali! Silakan masuk untuk melanjutkan.
        </p>

        {{-- Form --}}
        <form action="{{ route('login') }}" method="POST" class="flex flex-col gap-5">
            @csrf

            @if ($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-600">
                    <ul class="list-disc space-y-1 pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Email --}}
            <div class="flex flex-col gap-2">
                <label for="email" class="text-[0.9rem] font-semibold text-[#0b1c2d]">
                    Email
                </label>

                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com"
                    autocomplete="email" required autofocus
                    class="w-full rounded-xl border-[1.5px] border-[#e2e8f0] px-4 py-[13px] text-[0.95rem] text-[#0b1c2d] outline-none transition-colors duration-200 placeholder:text-[#94a3b8] focus:border-[#3b82f6]">
            </div>

            {{-- Password --}}
            <div class="flex flex-col gap-2">

                <div class="flex items-center justify-between">
                    <label for="password" class="text-[0.9rem] font-semibold text-[#0b1c2d]">
                        Password
                    </label>

                    <a href="{{ route('password.request') }}"
                        class="text-[0.85rem] font-semibold text-[#3b82f6] transition-colors duration-200 hover:text-[#2563eb] hover:underline">
                        Lupa password?
                    </a>
                </div>

                <div x-data="{ showPassword: false }" class="relative">

                    <input :type="showPassword ? 'text' : 'password'" id="password" name="password"
                        placeholder="Masukkan password" autocomplete="current-password" required
                        class="w-full rounded-xl border-[1.5px] border-[#e2e8f0] px-4 py-[13px] pr-12 text-[0.95rem] text-[#0b1c2d] outline-none transition-colors duration-200 placeholder:text-[#94a3b8] focus:border-[#3b82f6]">

                    {{-- Icon mata terbuka --}}
                    <button type="button" @click="showPassword = !showPassword"
                        class="absolute right-4 top-1/2 -translate-y-1/2 text-[#94a3b8] transition-colors duration-200 hover:text-[#3b82f6]"
                        :aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'">
                        <!-- Icon mata terbuka -->
                        <svg x-show="!showPassword" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path
                                d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-19.876 0" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>

                        <!-- Icon mata dicoret -->
                        <svg x-show="showPassword" x-cloak xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path
                                d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-4.03 5.273" />
                            <path d="M14.084 14.158a3 3 0 0 1-4.242-4.242" />
                            <path
                                d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.747 10.747 0 0 1 4.54-5.191" />
                            <path d="m2 2 20 20" />
                        </svg>
                    </button>

                </div>
            </div>

            {{-- Remember Me --}}
            <div class="flex items-center">
                <label class="flex cursor-pointer select-none items-center gap-[10px] text-[0.9rem] text-[#475569]">

                    <input type="checkbox" name="remember" class="h-[17px] w-[17px] cursor-pointer accent-[#3b82f6]">

                    <span>Ingat saya</span>
                </label>
            </div>

            {{-- Login Button --}}
            <button type="submit"
                class="mt-2 rounded-full bg-[#0b1c2d] px-4 py-[14px] text-[1rem] font-semibold text-white transition-all duration-200 hover:-translate-y-px hover:bg-[#1e3a5f]">
                Masuk
            </button>

        </form>

        {{-- Divider --}}
        <div class="my-6 flex items-center text-center text-[0.85rem] text-[#94a3b8]">

            <div class="flex-1 border-b border-[#e2e8f0]"></div>

            <span class="px-4">
                atau
            </span>

            <div class="flex-1 border-b border-[#e2e8f0]"></div>

        </div>

        {{-- Google Login --}}
        <button type="button"
            class="mb-2 flex w-full items-center justify-center gap-[10px] rounded-full border-[1.5px] border-[#e2e8f0] bg-white px-4 py-3 text-[0.95rem] font-semibold text-[#3c4043] transition-all duration-200 hover:-translate-y-px hover:border-[#cbd5e1] hover:bg-[#f8fafc]">

            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">

                <path
                    d="M17.64 9.2c0-.637-.057-1.251-.164-1.84H9v3.481h4.844c-.209 1.125-.843 2.078-1.796 2.717v2.258h2.908c1.702-1.567 2.684-3.874 2.684-6.615z"
                    fill="#4285F4" />

                <path
                    d="M9 18c2.43 0 4.467-.806 5.956-2.184l-2.908-2.258c-.806.54-1.837.86-3.048.86-2.344 0-4.328-1.584-5.036-3.711H.957v2.332C2.438 15.983 5.482 18 9 18z"
                    fill="#34A853" />

                <path
                    d="M3.964 10.707c-.18-.54-.282-1.117-.282-1.707s.102-1.167.282-1.707V4.961H.957C.348 6.175 0 7.55 0 9s.348 2.825.957 4.039l3.007-2.332z"
                    fill="#FBBC05" />

                <path
                    d="M9 3.58c1.321 0 2.508.454 3.44 1.345l2.582-2.58C13.463.891 11.426 0 9 0 5.482 0 2.438 2.017.957 4.961L3.964 7.29C4.672 5.163 6.656 3.58 9 3.58z"
                    fill="#EA4335" />
            </svg>

            Masuk dengan Google

        </button>

        {{-- Register --}}
        <p class="mt-7 text-center text-[0.95rem] text-[#64748b]">
            Belum punya akun?

            <a href="{{ route('register') }}" class="font-semibold text-[#3b82f6] hover:underline">
                Daftar sekarang
            </a>
        </p>

    </div>

@endsection
