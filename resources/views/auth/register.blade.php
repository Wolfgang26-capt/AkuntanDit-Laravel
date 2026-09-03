@extends('layouts.auth')

@section('title', 'Daftar - AkuntanDit')

@section('content')

    <div
        class="w-full max-w-[420px] rounded-[20px] bg-white px-6 py-8 shadow-[0_25px_50px_rgba(0,0,0,0.3)] sm:px-9 sm:py-10">

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="mb-7 inline-block text-[1.6rem] font-bold tracking-[-0.5px] text-[#0b1c2d]">
            Akuntan<span class="text-[#3b82f6]">Dit</span>
        </a>

        {{-- Heading --}}
        <h1 class="mb-2 text-[1.7rem] font-bold text-[#0b1c2d]">
            Buat Akun Baru
        </h1>

        <p class="mb-8 text-[0.95rem] leading-[1.5] text-[#64748b]">
            Daftar sekarang dan mulai belajar akuntansi dengan mudah.
        </p>

        {{-- Register Form --}}
        <form action="{{ route('register') }}" method="POST" class="flex flex-col gap-5">
            @csrf

            @if ($errors->any())
                <div class="rounded-xl bg-red-50 px-4 py-3 text-sm text-red-600">
                    <ul class="list-disc space-y-1 pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Nama Lengkap --}}
            <div class="flex flex-col gap-2">
                <label for="name" class="text-[0.9rem] font-semibold text-[#0b1c2d]">
                    Nama Lengkap
                </label>

                <input type="text" id="name" name="name" placeholder="Masukkan nama lengkap" autocomplete="name"
                    required
                    class="w-full rounded-xl border-[1.5px] border-[#e2e8f0] px-4 py-[13px] text-[0.95rem] text-[#0b1c2d] outline-none transition-colors duration-200 placeholder:text-[#94a3b8] focus:border-[#3b82f6]">
            </div>

            {{-- Email --}}
            <div class="flex flex-col gap-2">
                <label for="email" class="text-[0.9rem] font-semibold text-[#0b1c2d]">
                    Email
                </label>

                <input type="email" id="email" name="email" placeholder="nama@email.com" autocomplete="email"
                    required
                    class="w-full rounded-xl border-[1.5px] border-[#e2e8f0] px-4 py-[13px] text-[0.95rem] text-[#0b1c2d] outline-none transition-colors duration-200 placeholder:text-[#94a3b8] focus:border-[#3b82f6]">
            </div>

            {{-- Nomor Handphone --}}
            <div class="flex flex-col gap-2">
                <label for="phone" class="text-[0.9rem] font-semibold text-[#0b1c2d]">
                    Nomor Handphone
                </label>

                <input type="tel" id="phone" name="phone" placeholder="081234567890" inputmode="numeric"
                    autocomplete="tel" required
                    class="w-full rounded-xl border-[1.5px] border-[#e2e8f0] px-4 py-[13px] text-[0.95rem] text-[#0b1c2d] outline-none transition-colors duration-200 placeholder:text-[#94a3b8] focus:border-[#3b82f6]">
            </div>

            {{-- Password --}}
            <div class="flex flex-col gap-2">
                <label for="password" class="text-[0.9rem] font-semibold text-[#0b1c2d]">
                    Password
                </label>

                <input type="password" id="password" name="password" placeholder="Minimal 8 karakter" minlength="8"
                    autocomplete="new-password" required
                    class="w-full rounded-xl border-[1.5px] border-[#e2e8f0] px-4 py-[13px] text-[0.95rem] text-[#0b1c2d] outline-none transition-colors duration-200 placeholder:text-[#94a3b8] focus:border-[#3b82f6]">
            </div>

            {{-- Konfirmasi Password --}}
            <div class="flex flex-col gap-2">
                <label for="password_confirmation" class="text-[0.9rem] font-semibold text-[#0b1c2d]">
                    Konfirmasi Password
                </label>

                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password"
                    minlength="8" autocomplete="new-password" required
                    class="w-full rounded-xl border-[1.5px] border-[#e2e8f0] px-4 py-[13px] text-[0.95rem] text-[#0b1c2d] outline-none transition-colors duration-200 placeholder:text-[#94a3b8] focus:border-[#3b82f6]">
            </div>

            {{-- Register Button --}}
            <button type="submit"
                class="mt-2 rounded-full bg-[#0b1c2d] px-4 py-[14px] text-[1rem] font-semibold text-white transition-all duration-200 hover:-translate-y-px hover:bg-[#1e3a5f]">
                Daftar Sekarang
            </button>

        </form>

        {{-- Login --}}
        <p class="mt-7 text-center text-[0.95rem] text-[#64748b]">
            Sudah punya akun?

            <a href="{{ route('login') }}" class="font-semibold text-[#3b82f6] hover:underline">
                Masuk di sini
            </a>
        </p>

    </div>

@endsection
