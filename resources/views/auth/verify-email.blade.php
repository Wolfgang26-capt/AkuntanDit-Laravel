@extends('layouts.auth')

@section('title', 'Verifikasi Email - AkuntanDit')

@section('content')

    <div
        class="w-full max-w-[420px] rounded-[20px] bg-white px-6 py-8 shadow-[0_25px_50px_rgba(0,0,0,0.3)] sm:px-9 sm:py-10">

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="mb-7 inline-block text-[1.6rem] font-bold tracking-[-0.5px] text-[#0b1c2d]">
            Akuntan<span class="text-[#3b82f6]">Dit</span>
        </a>

        {{-- Heading --}}
        <h1 class="mb-2 text-[1.7rem] font-bold text-[#0b1c2d]">
            Verifikasi Email
        </h1>

        <p class="mb-6 text-[0.95rem] leading-[1.5] text-[#64748b]">
            Terima kasih sudah mendaftar di AkuntanDit!
            Sebelum melanjutkan, silakan verifikasi alamat email kamu
            melalui link yang telah kami kirimkan.
        </p>

        {{-- Success Message --}}
        @if (session('status') == 'verification-link-sent')
            <div
                class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm leading-relaxed text-green-600">
                Link verifikasi baru telah dikirim ke alamat email kamu.
                Silakan cek inbox atau folder spam.
            </div>
        @endif

        {{-- Resend Verification --}}
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <button type="submit"
                class="w-full rounded-full bg-[#0b1c2d] px-4 py-[14px] text-[1rem] font-semibold text-white transition-all duration-200 hover:-translate-y-px hover:bg-[#1e3a5f]">
                Kirim Ulang Email Verifikasi
            </button>
        </form>

        {{-- Logout --}}
        <form method="POST" action="{{ route('logout') }}" class="mt-4">
            @csrf

            <button type="submit"
                class="w-full rounded-full border-[1.5px] border-[#e2e8f0] bg-white px-4 py-[13px] text-[0.95rem] font-semibold text-[#475569] transition-all duration-200 hover:border-[#cbd5e1] hover:bg-[#f8fafc]">
                Keluar
            </button>
        </form>

    </div>

@endsection
