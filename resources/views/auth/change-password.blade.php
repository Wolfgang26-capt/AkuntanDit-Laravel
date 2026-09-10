@extends('layouts.app')

@section('content')
    <div class="flex min-h-screen items-center justify-center bg-[#f8fafc] px-6 py-12">

        <div class="w-full max-w-[500px]">

            {{-- Kembali ke Profil --}}
            <div class="mb-6 text-center">
                <a href="{{ route('profile.show') }}"
                    class="inline-flex items-center gap-2 text-sm font-medium text-[#64748b] transition hover:text-[#0b1c2d]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" />
                    </svg>

                    Kembali ke Profil
                </a>
            </div>

            {{-- Card --}}
            <div class="rounded-2xl bg-white p-6 shadow-sm sm:p-8">

                {{-- Header --}}
                <div class="mb-7 text-center">

                    <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-[#0b1c2d]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                        </svg>
                    </div>

                    <h1 class="text-2xl font-bold text-[#0b1c2d]">
                        Ubah Password
                    </h1>

                    <p class="mt-2 text-sm leading-6 text-[#64748b]">
                        Buat password baru untuk menjaga keamanan akun Anda.
                    </p>

                </div>

                {{-- Form --}}
                <form method="POST" action="{{ route('password.update') }}" class="space-y-6">

                    @csrf
                    @method('PUT')

                    {{-- Password Baru --}}
                    <div>
                        <label for="password" class="block text-sm font-medium text-[#334155]">
                            Password Baru
                        </label>

                        <div class="relative mt-2">
                            <input id="password" name="password" type="password" required autofocus
                                autocomplete="new-password"
                                class="block w-full rounded-xl border border-[#cbd5e1] px-4 py-3 pr-12 text-sm text-[#0f172a] outline-none transition focus:border-[#3b82f6] focus:ring-2 focus:ring-[#3b82f6]/20">

                            <button type="button" onclick="togglePassword('password', this)"
                                class="absolute inset-y-0 right-0 flex items-center px-4 text-[#94a3b8] transition hover:text-[#0b1c2d]"
                                aria-label="Tampilkan password">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                            </button>
                        </div>

                        @error('password', 'updatePassword')
                            <p class="mt-2 text-sm text-red-500">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Konfirmasi Password --}}
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-[#334155]">
                            Konfirmasi Password Baru
                        </label>

                        <div class="relative mt-2">
                            <input id="password_confirmation" name="password_confirmation" type="password" required
                                autocomplete="new-password"
                                class="block w-full rounded-xl border border-[#cbd5e1] px-4 py-3 pr-12 text-sm text-[#0f172a] outline-none transition focus:border-[#3b82f6] focus:ring-2 focus:ring-[#3b82f6]/20">

                            <button type="button" onclick="togglePassword('password_confirmation', this)"
                                class="absolute inset-y-0 right-0 flex items-center px-4 text-[#94a3b8] transition hover:text-[#0b1c2d]"
                                aria-label="Tampilkan password">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                            </button>
                        </div>

                        @error('password_confirmation', 'updatePassword')
                            <p class="mt-2 text-sm text-red-500">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Button --}}
                    <button type="submit"
                        class="w-full rounded-xl bg-[#0b1c2d] px-6 py-3 text-sm font-semibold text-white transition-all duration-200 hover:-translate-y-px hover:bg-[#132f4c]">
                        Perbarui Password
                    </button>

                </form>

            </div>

        </div>

    </div>

    <script>
        function togglePassword(inputId, button) {
            const input = document.getElementById(inputId);

            if (input.type === 'password') {
                input.type = 'text';
                button.setAttribute('aria-label', 'Sembunyikan password');
            } else {
                input.type = 'password';
                button.setAttribute('aria-label', 'Tampilkan password');
            }
        }
    </script>
@endsection
