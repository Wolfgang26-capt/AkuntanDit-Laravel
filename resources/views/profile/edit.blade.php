@extends('layouts.app')

@section('content')

    <div class="min-h-screen bg-[#f8fafc] py-12">
        <div class="mx-auto max-w-[1100px] px-6">

            {{-- Header --}}
            <div class="mb-8">
                <a href="{{ route('profile.show') }}"
                    class="mb-5 inline-flex items-center gap-2 text-sm font-medium text-[#64748b] transition hover:text-[#0b1c2d]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" />
                    </svg>

                    Kembali ke Profil
                </a>
                <h1 class="text-2xl font-bold text-[#0b1c2d]">
                    Ubah Profil
                </h1>

                <p class="mt-2 text-sm text-[#64748b]">
                    Perbarui informasi pribadi yang digunakan pada akun Anda.
                </p>
            </div>


            {{-- Informasi Akun --}}
            <div class="rounded-2xl bg-white p-6 shadow-sm sm:p-8">

                <div class="mb-6">
                    <h2 class="text-lg font-semibold text-[#0b1c2d]">
                        Informasi Akun
                    </h2>

                    <p class="mt-1 text-sm text-[#64748b]">
                        Perbarui informasi pribadi yang digunakan pada akun Anda.
                    </p>
                </div>


                {{-- Form Update Profile --}}
                <form method="POST" action="{{ route('profile.update') }}" class="space-y-6">

                    @csrf
                    @method('PATCH')


                    {{-- Nama --}}
                    <div>
                        <label for="name" class="block text-sm font-medium text-[#334155]">
                            Nama Lengkap
                        </label>

                        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required
                            autocomplete="name"
                            class="mt-2 block w-full rounded-xl border border-[#cbd5e1] px-4 py-3 text-sm text-[#0f172a] outline-none transition focus:border-[#3b82f6] focus:ring-2 focus:ring-[#3b82f6]/20">

                        @error('name')
                            <p class="mt-2 text-sm text-red-500">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>


                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-sm font-medium text-[#334155]">
                            Email
                        </label>

                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}"
                            required autocomplete="email"
                            class="mt-2 block w-full rounded-xl border border-[#cbd5e1] px-4 py-3 text-sm text-[#0f172a] outline-none transition focus:border-[#3b82f6] focus:ring-2 focus:ring-[#3b82f6]/20">

                        @error('email')
                            <p class="mt-2 text-sm text-red-500">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>


                    {{-- Status Email --}}
                    <div>
                        <label class="block text-sm font-medium text-[#334155]">
                            Status Email
                        </label>

                        @if ($user->hasVerifiedEmail())
                            <div
                                class="mt-2 flex items-center gap-2 rounded-xl bg-green-50 px-4 py-3 text-sm text-green-700">

                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M20 6 9 17l-5-5" />
                                </svg>

                                <span class="font-medium">
                                    Email terverifikasi
                                </span>

                            </div>
                        @else
                            <div class="mt-2 rounded-xl bg-amber-50 p-4">

                                <div class="flex items-start gap-3">

                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="mt-0.5 shrink-0 text-amber-600">
                                        <circle cx="12" cy="12" r="10" />
                                        <line x1="12" y1="8" x2="12" y2="12" />
                                        <line x1="12" y1="16" x2="12.01" y2="16" />
                                    </svg>

                                    <div>

                                        <p class="text-sm font-medium text-amber-800">
                                            Email belum terverifikasi
                                        </p>

                                        <p class="mt-1 text-sm text-amber-700">
                                            Verifikasi email Anda untuk menjaga keamanan akun.
                                        </p>

                                    </div>

                                </div>

                            </div>
                        @endif
                    </div>


                    {{-- Phone --}}
                    <div>
                        <label for="phone" class="block text-sm font-medium text-[#334155]">
                            Nomor Handphone
                        </label>

                        <input id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}"
                            required autocomplete="tel" placeholder="Contoh: 081234567890"
                            class="mt-2 block w-full rounded-xl border border-[#cbd5e1] px-4 py-3 text-sm text-[#0f172a] outline-none transition focus:border-[#3b82f6] focus:ring-2 focus:ring-[#3b82f6]/20">

                        @error('phone')
                            <p class="mt-2 text-sm text-red-500">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>


                    {{-- Save --}}
                    <div class="flex items-center gap-4 border-t border-[#e2e8f0] pt-6">

                        <button type="submit"
                            class="rounded-xl bg-[#0b1c2d] px-6 py-3 text-sm font-semibold text-white transition-all duration-200 hover:-translate-y-px hover:bg-[#132f4c]">
                            Simpan Perubahan
                        </button>

                        @if (session('status') === 'profile-updated')
                            <p class="text-sm font-medium text-green-600">
                                Perubahan berhasil disimpan.
                            </p>
                        @endif

                    </div>

                </form>


                {{-- Form Verifikasi Email --}}
                @if (!$user->hasVerifiedEmail())
                    <div class="mt-4">

                        <form method="POST" action="{{ route('verification.send') }}">
                            @csrf

                            <button type="submit"
                                class="text-sm font-semibold text-[#2563eb] transition hover:text-[#1d4ed8]">
                                Verifikasi Email →
                            </button>
                        </form>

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

                <div class="mb-6">
                    <h2 class="text-lg font-semibold text-[#0b1c2d]">
                        Keamanan Akun
                    </h2>

                    <p class="mt-1 text-sm text-[#64748b]">
                        Kelola password untuk menjaga keamanan akun Anda.
                    </p>
                </div>

                <a href="{{ route('password.confirm') }}"
                    class="inline-flex items-center rounded-xl border border-[#cbd5e1] px-5 py-3 text-sm font-semibold text-[#334155] transition hover:bg-[#f8fafc]">
                    Kelola Password
                </a>

            </div>

        </div>
    </div>

@endsection
