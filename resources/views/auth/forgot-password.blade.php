@extends('layouts.auth')

@section('title', 'Lupa Password - AkuntanDit')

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
            Lupa Password?
        </h1>

        <p class="mt-2 text-center text-[0.9rem] leading-relaxed text-[#64748b]">
            Masukkan email yang terdaftar dan kami akan mengirimkan link untuk membuat password baru.
        </p>

        {{-- Status --}}
        @if (session('status'))
            <div class="mt-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-600">
                Link reset password telah dikirim ke email kamu. Silakan cek inbox atau folder spam.
            </div>
        @endif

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
        <form method="POST" action="{{ route('password.email') }}" class="mt-6 flex flex-col gap-5">
            @csrf

            <div>
                <label for="email" class="mb-2 block text-[0.85rem] font-semibold text-[#334155]">
                    Email
                </label>

                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                    autocomplete="email" placeholder="Masukkan email kamu"
                    class="w-full rounded-xl border border-[#cbd5e1] px-4 py-3 text-[0.9rem] text-[#0f172a] outline-none transition focus:border-[#3b82f6] focus:ring-2 focus:ring-[#3b82f6]/20">
            </div>

            <button type="submit"
                class="rounded-xl bg-[#3b82f6] px-5 py-3 text-[0.9rem] font-semibold text-white transition-all duration-200 hover:-translate-y-px hover:bg-[#2563eb]">
                Kirim Link Reset Password
            </button>
        </form>

        {{-- Back to Login --}}
        <p class="mt-6 text-center text-[0.85rem] text-[#64748b]">
            Ingat password kamu?
            <a href="{{ route('login') }}" class="font-semibold text-[#3b82f6] hover:underline">
                Masuk di sini
            </a>
        </p>

    </div>

@endsection
