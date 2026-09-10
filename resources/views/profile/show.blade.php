@extends('layouts.app')

@section('content')

    <div class="min-h-screen bg-[#f8fafc] py-12">
        <div class="mx-auto max-w-[1100px] px-6">

            @if (session('status') === 'password-updated')
                <div id="password-success-notification"
                    class="mb-6 flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700 transition-all duration-500">
                    {{-- Icon Centang --}}
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-green-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                        </svg>
                    </div>

                    {{-- Pesan --}}
                    <div>
                        <p class="font-medium">
                            Password berhasil diubah.
                        </p>

                        <p class="mt-0.5 text-xs text-green-600">
                            Password akun Anda telah diperbarui.
                        </p>
                    </div>
                </div>

                <script>
                    setTimeout(() => {
                        const notification = document.getElementById('password-success-notification');

                        if (notification) {
                            notification.classList.add('opacity-0', '-translate-y-2');

                            setTimeout(() => {
                                notification.remove();
                            }, 500);
                        }
                    }, 4000);
                </script>
            @endif

            {{-- Header --}}
            <div class="mb-8">

                {{-- Kembali ke Beranda --}}
                <a href="{{ route('home') }}"
                    class="mb-5 inline-flex items-center gap-2 text-sm font-medium text-[#64748b] transition hover:text-[#0b1c2d]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m15 18-6-6 6-6" />
                    </svg>

                    Kembali ke Beranda
                </a>

                <h1 class="text-2xl font-bold text-[#0b1c2d]">
                    Profil Saya
                </h1>

                <p class="mt-2 text-sm text-[#64748b]">
                    Lihat informasi akun dan status keamanan akun Anda.
                </p>

            </div>


            {{-- Informasi Akun --}}
            <div class="rounded-2xl bg-white p-6 shadow-sm sm:p-8">

                <div class="flex items-start justify-between gap-4">

                    <div>
                        <h2 class="text-lg font-semibold text-[#0b1c2d]">
                            Informasi Akun
                        </h2>

                        <p class="mt-1 text-sm text-[#64748b]">
                            Informasi pribadi yang terdaftar pada akun Anda.
                        </p>
                    </div>

                    {{-- Edit --}}
                    <a href="{{ route('profile.edit') }}"
                        class="shrink-0 rounded-xl bg-[#0b1c2d] px-5 py-3 text-sm font-semibold text-white transition-all duration-200 hover:-translate-y-px hover:bg-[#132f4c]">
                        Ubah Profil
                    </a>

                </div>


                {{-- Data Profile --}}
                <div class="mt-8 divide-y divide-[#e2e8f0]">

                    {{-- Nama --}}
                    <div class="flex flex-col gap-1 py-4 sm:flex-row sm:items-center sm:justify-between">

                        <span class="text-sm text-[#64748b]">
                            Nama Lengkap
                        </span>

                        <span class="text-sm font-medium text-[#0f172a]">
                            {{ $user->name }}
                        </span>

                    </div>


                    {{-- Email --}}
                    <div class="flex flex-col gap-1 py-4 sm:flex-row sm:items-center sm:justify-between">

                        <span class="text-sm text-[#64748b]">
                            Email
                        </span>

                        <span class="text-sm font-medium text-[#0f172a]">
                            {{ $user->email }}
                        </span>

                    </div>


                    {{-- Phone --}}
                    <div class="flex flex-col gap-1 py-4 sm:flex-row sm:items-center sm:justify-between">

                        <span class="text-sm text-[#64748b]">
                            Nomor Handphone
                        </span>

                        <span class="text-sm font-medium text-[#0f172a]">
                            {{ $user->phone }}
                        </span>

                    </div>

                </div>

            </div>


            {{-- Status Email --}}
            <div class="mt-6 rounded-2xl bg-white p-6 shadow-sm sm:p-8">

                <div class="mb-6">
                    <h2 class="text-lg font-semibold text-[#0b1c2d]">
                        Status Email
                    </h2>

                    <p class="mt-1 text-sm text-[#64748b]">
                        Pastikan alamat email Anda sudah terverifikasi.
                    </p>
                </div>


                @if ($user->hasVerifiedEmail())
                    {{-- Verified --}}
                    <div class="flex items-center gap-3 rounded-xl bg-green-50 px-4 py-4 text-green-700">

                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M20 6 9 17l-5-5" />
                        </svg>

                        <div>
                            <p class="text-sm font-semibold">
                                Email terverifikasi
                            </p>

                            <p class="mt-1 text-sm text-green-600">
                                Alamat email Anda sudah berhasil diverifikasi.
                            </p>
                        </div>

                    </div>
                @else
                    {{-- Not Verified --}}
                    <div class="rounded-xl bg-amber-50 p-4">

                        <div class="flex items-start gap-3">

                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="mt-0.5 shrink-0 text-amber-600">
                                <circle cx="12" cy="12" r="10" />
                                <line x1="12" y1="8" x2="12" y2="12" />
                                <line x1="12" y1="16" x2="12.01" y2="16" />
                            </svg>

                            <div>

                                <p class="text-sm font-semibold text-amber-800">
                                    Email belum terverifikasi
                                </p>

                                <p class="mt-1 text-sm text-amber-700">
                                    Verifikasi email Anda untuk menjaga keamanan akun.
                                </p>

                                <form method="POST" action="{{ route('verification.send') }}" class="mt-3">
                                    @csrf

                                    <button type="submit"
                                        class="text-sm font-semibold text-[#2563eb] transition hover:text-[#1d4ed8]">
                                        Verifikasi Email →
                                    </button>
                                </form>

                            </div>

                        </div>

                    </div>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-3 text-sm font-medium text-green-600">
                            Link verifikasi telah dikirim ke email Anda.
                        </p>
                    @endif
                @endif

            </div>


            {{-- Keamanan --}}
            <div class="mt-6 rounded-2xl bg-white p-6 shadow-sm sm:p-8">

                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                    <div>
                        <h2 class="text-lg font-semibold text-[#0b1c2d]">
                            Keamanan Akun
                        </h2>

                        <p class="mt-1 text-sm text-[#64748b]">
                            Kelola password untuk menjaga keamanan akun Anda.
                        </p>
                    </div>

                    <a href="{{ route('password.confirm') }}"
                        class="inline-flex w-fit items-center rounded-xl border border-[#cbd5e1] px-5 py-3 text-sm font-semibold text-[#334155] transition hover:bg-[#f8fafc]">
                        Kelola Password
                    </a>

                </div>

            </div>

        </div>
    </div>

@endsection
