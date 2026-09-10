<section>
    <header>
        <h2 class="text-lg font-semibold text-gray-900">
            {{ __('Informasi Profil') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Perbarui informasi profil dan alamat email akun Anda.') }}
        </p>
    </header>

    {{-- Form untuk mengirim ulang email verification --}}
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    {{-- Form update profile --}}
    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">

        @csrf
        @method('patch')

        {{-- Nama --}}
        <div>
            <x-input-label for="name" :value="__('Nama')" />

            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)"
                required autofocus autocomplete="name" />

            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        {{-- Email --}}
        <div>
            <x-input-label for="email" :value="__('Email')" />

            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)"
                required autocomplete="username" />

            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            {{-- Status Email --}}
            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())

                <div class="mt-3 rounded-lg bg-amber-50 p-4">

                    <div class="flex items-start gap-3">

                        <div class="mt-0.5 text-amber-600">
                            ⚠
                        </div>

                        <div>
                            <p class="text-sm font-medium text-amber-800">
                                Email belum terverifikasi
                            </p>

                            <p class="mt-1 text-sm text-amber-700">
                                Verifikasi email Anda untuk mengamankan akun.
                            </p>

                            <button form="send-verification"
                                class="mt-2 text-sm font-medium text-amber-800 underline hover:text-amber-900">
                                Kirim ulang email verifikasi
                            </button>
                        </div>

                    </div>

                </div>

                @if (session('status') === 'verification-link-sent')
                    <p class="mt-2 text-sm font-medium text-green-600">
                        Email verifikasi baru telah dikirim. Silakan cek inbox atau folder spam Anda.
                    </p>
                @endif
            @else
                <div class="mt-3 rounded-lg bg-green-50 p-4">
                    <p class="text-sm font-medium text-green-700">
                        ✓ Email terverifikasi
                    </p>
                </div>

            @endif
        </div>

        {{-- Nomor Handphone --}}
        <div>
            <x-input-label for="phone" :value="__('Nomor Handphone')" />

            <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $user->phone)"
                required autocomplete="tel" />

            <x-input-error class="mt-2" :messages="$errors->get('phone')" />
        </div>

        {{-- Tombol Simpan --}}
        <div class="flex items-center gap-4">

            <x-primary-button>
                {{ __('Simpan Perubahan') }}
            </x-primary-button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600">
                    {{ __('Perubahan disimpan.') }}
                </p>
            @endif

        </div>

    </form>
</section>
