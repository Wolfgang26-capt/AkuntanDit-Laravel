@extends('layouts.admin')

@section('content')
    <div class="min-h-screen bg-[#eef5fb] py-12">
        <div class="mx-auto max-w-[1100px] px-6">

            {{-- Header --}}
            <div>
                <h1 class="text-3xl font-bold text-[#0b1c2d]">
                    Users
                </h1>

                <p class="mt-2 text-gray-600">
                    Daftar pengguna yang terdaftar di AkuntanDit.
                </p>
            </div>

            {{-- Users Content --}}
            <div class="mt-8 overflow-hidden rounded-2xl border border-[#b9d1e8] bg-white shadow-md shadow-blue-100">

                {{-- Section Header --}}
                <div class="flex items-center justify-between gap-4 border-b border-[#d8e5f0] px-6 py-5">

                    <div>
                        <h2 class="text-lg font-bold text-[#0b1c2d]">
                            Daftar Pengguna
                        </h2>

                        <p class="mt-1 text-sm text-[#64748b]">
                            Pengguna yang terdaftar di AkuntanDit.
                        </p>
                    </div>

                    {{-- Total Users --}}
                    <div class="shrink-0 rounded-lg bg-[#eef5fb] px-4 py-2 text-right">
                        <p class="text-xs font-medium text-[#64748b]">
                            Total Pengguna
                        </p>

                        <p class="mt-0.5 text-sm font-bold text-[#0e407e]">
                            {{ $users->count() }}
                        </p>
                    </div>

                </div>

                {{-- Table --}}
                <div class="overflow-x-auto">

                    <table class="w-full min-w-[900px] text-left text-sm">

                        <thead class="bg-[#eef5fb] text-xs uppercase tracking-wide text-[#475569]">

                            <tr>

                                <th class="px-6 py-4 font-semibold">
                                    Nama
                                </th>

                                <th class="px-6 py-4 font-semibold">
                                    Email
                                </th>

                                <th class="px-6 py-4 font-semibold">
                                    Nomor Telepon
                                </th>

                                <th class="px-6 py-4 font-semibold">
                                    Role
                                </th>

                                <th class="px-6 py-4 font-semibold">
                                    Tanggal Terdaftar
                                </th>

                            </tr>

                        </thead>

                        <tbody class="divide-y divide-[#e2e8f0]">

                            @forelse ($users as $user)
                                <tr class="transition hover:bg-[#f8fbfe]">

                                    {{-- Nama --}}
                                    <td class="px-6 py-4 font-semibold text-[#0b1c2d]">
                                        {{ $user->name }}
                                    </td>

                                    {{-- Email --}}
                                    <td class="px-6 py-4 text-[#475569]">
                                        {{ $user->email }}
                                    </td>

                                    {{-- Nomor Telepon --}}
                                    <td class="px-6 py-4 text-[#475569]">
                                        {{ $user->phone ?? '-' }}
                                    </td>

                                    {{-- Role --}}
                                    <td class="px-6 py-4">

                                        @if ($user->role === 'admin')
                                            <span
                                                class="inline-flex rounded-full bg-[#e8f1fb] px-3 py-1 text-xs font-semibold text-[#0e407e]">
                                                Admin
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                                                User
                                            </span>
                                        @endif

                                    </td>

                                    {{-- Tanggal Terdaftar --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-[#64748b]">
                                        {{ $user->created_at->format('d M Y') }}
                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="5" class="px-6 py-12 text-center text-sm text-[#64748b]">
                                        Belum ada pengguna yang terdaftar.
                                    </td>

                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>
    </div>
@endsection
