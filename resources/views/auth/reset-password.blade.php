@extends('layouts.auth')

@section('title', 'Reset Password - AkuntanDit')

@section('content')

    <div
        class="w-full max-w-[420px] rounded-[20px] bg-white px-6 py-8 shadow-[0_25px_50px_rgba(0,0,0,0.3)] sm:px-9 sm:py-10">

        {{-- Logo --}}
        <a href="{{ route('home') }}"
            class="mb-6 block text-center text-[1.55rem] font-bold tracking-[-0.5px] text-[#0b1c2d]">
            Akuntan<span class="text-[#3b82f6]">Dit</span>
        </a>

        {{-- Heading --}}
        <h1 class="text-center text-[1.5rem] font-bold text-[#0b1c2d]">
            Buat Password Baru
        </h1>

        <p class="mt-2 text-center text-[0.9rem] leading-relaxed text-[#64748b]">
            Silakan masukkan password baru untuk akun kamu.
        </p>

        {{-- Errors --}}
        @if ($errors->any())
            <div class="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-600">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form --}}
        <form method="POST" action="{{ route('password.store') }}" class="mt-6 flex flex-col gap-5">
            @csrf

            {{-- Token --}}
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            {{-- Email --}}
            <div>
                <label for="email" class="mb-2 block text-[0.85rem] font-semibold text-[#334155]">
                    Email
                </label>

                <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required
                    autofocus autocomplete="email" placeholder="Masukkan email kamu"
                    class="w-full rounded-xl border border-[#cbd5e1] px-4 py-3 text-[0.9rem] text-[#0f172a] outline-none transition focus:border-[#3b82f6] focus:ring-2 focus:ring-[#3b82f6]/20">
            </div>

            {{-- Password --}}
            <div>
                <label for="password" class="mb-2 block text-[0.85rem] font-semibold text-[#334155]">
                    Password Baru
                </label>

                <div x-data="{ showPassword: false }" class="relative">

                    <input id="password" :type="showPassword ? 'text' : 'password'" name="password" required
                        autocomplete="new-password" minlength="8" placeholder="Minimal 8 karakter"
                        class="w-full rounded-xl border border-[#cbd5e1] px-4 py-3 pr-12 text-[0.9rem] text-[#0f172a] outline-none transition focus:border-[#3b82f6] focus:ring-2 focus:ring-[#3b82f6]/20">

                    <button type="button" @click="showPassword = !showPassword"
                        class="absolute right-4 top-1/2 -translate-y-1/2 text-[#94a3b8] transition-colors duration-200 hover:text-[#3b82f6]"
                        :aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'">

                        {{-- Icon mata --}}
                        <svg x-show="!showPassword" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path
                                d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>

                        {{-- Icon mata dicoret --}}
                        <svg x-show="showPassword" x-cloak xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path
                                d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-4.03 5.273" />
                            <path d="M14.084 14.158a3 3 0 0 1-4.242-4.242" />
                            <path
                                d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-4.54-5.191" />
                            <path d="m2 2 20 20" />
                        </svg>

                    </button>

                </div>
            </div>

            {{-- Confirm Password --}}
            <div>
                <label for="password_confirmation" class="mb-2 block text-[0.85rem] font-semibold text-[#334155]">
                    Konfirmasi Password
                </label>

                <div x-data="{ showPassword: false }" class="relative">

                    <input id="password_confirmation" :type="showPassword ? 'text' : 'password'"
                        name="password_confirmation" required autocomplete="new-password" minlength="8"
                        placeholder="Ulangi password baru"
                        class="w-full rounded-xl border border-[#cbd5e1] px-4 py-3 pr-12 text-[0.9rem] text-[#0f172a] outline-none transition focus:border-[#3b82f6] focus:ring-2 focus:ring-[#3b82f6]/20">

                    <button type="button" @click="showPassword = !showPassword"
                        class="absolute right-4 top-1/2 -translate-y-1/2 text-[#94a3b8] transition-colors duration-200 hover:text-[#3b82f6]"
                        :aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'">

                        {{-- Icon mata --}}
                        <svg x-show="!showPassword" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path
                                d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>

                        {{-- Icon mata dicoret --}}
                        <svg x-show="showPassword" x-cloak xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24" />
                            <path d="M10.73 5.08A10.74 10.74 0 0 1 21.94 12a1 1 0 0 1 0 .7 10.75 10.75 0 0 1-15.83 5.1" />
                            <path d="M6.61 6.61A10.75 10.75 0 0 0 2.06 11.65a1 1 0 0 0 0 .7 10.75 10.75 0 0 0 17.32 4.99" />
                            <line x1="2" y1="2" x2="22" y2="22" />
                        </svg>

                    </button>
                </div>
            </div>

            <button type="submit"
                class="rounded-xl bg-[#3b82f6] px-5 py-3 text-[0.9rem] font-semibold text-white transition-all duration-200 hover:-translate-y-px hover:bg-[#2563eb]">
                Reset Password
            </button>
        </form>

        {{-- Back to Login --}}
        <p class="mt-6 text-center text-[0.85rem] text-[#64748b]">
            Sudah ingat password?
            <a href="{{ route('login') }}" class="font-semibold text-[#3b82f6] hover:underline">
                Masuk di sini
            </a>
        </p>

    </div>

@endsection
