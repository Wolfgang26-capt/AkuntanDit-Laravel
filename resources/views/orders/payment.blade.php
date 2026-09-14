@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-[#eef5fb] py-12">
        <div class="mx-auto max-w-[900px] px-6">

            {{-- Header --}}
            <div class="mb-8">
                <p class="mb-2 text-sm font-semibold tracking-wide text-[#0e407e]">
                    PEMBAYARAN
                </p>

                <h1 class="text-2xl font-bold text-[#0b1c2d] sm:text-3xl">
                    Selesaikan Pembayaran
                </h1>

                <p class="mt-2 text-sm leading-relaxed text-[#64748b]">
                    Pilih metode pembayaran untuk mengonfirmasi pesanan Anda.
                </p>
            </div>

            <div class="grid gap-6 md:grid-cols-3">

                {{-- Metode Pembayaran --}}
                <div class="md:col-span-2 rounded-2xl border border-[#b9d1e8] bg-white p-6 shadow-md shadow-blue-100">

                    <h2 class="text-lg font-bold text-[#0b1c2d]">
                        Metode Pembayaran
                    </h2>

                    <p class="mt-1 text-sm text-[#64748b]">
                        Pilih salah satu metode pembayaran berikut.
                    </p>

                    <form action="{{ route('orders.pay', $order) }}" method="POST">
                        @csrf

                        <div class="mt-5 space-y-4">

                            {{-- QRIS --}}
                            <label
                                class="flex cursor-pointer items-center gap-4 rounded-xl border border-[#8fb4d6] bg-[#eef5fb] p-5 transition hover:border-[#0e407e]">

                                <input type="radio" name="payment_method" value="qris" class="h-4 w-4 accent-[#0e407e]"
                                    checked>

                                <div
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#0e407e] text-white shadow-sm">

                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M4 4h6v6H4V4zm10 0h6v6h-6V4zM4 14h6v6H4v-6zm10 4h2m2-4h2m-4 4h4" />
                                    </svg>

                                </div>

                                <div>
                                    <p class="font-bold text-[#0b1c2d]">
                                        QRIS
                                    </p>

                                    <p class="mt-1 text-sm text-[#64748b]">
                                        Bayar menggunakan QRIS.
                                    </p>
                                </div>

                            </label>

                            {{-- Transfer Bank --}}
                            <label
                                class="flex cursor-pointer items-center gap-4 rounded-xl border border-[#8fb4d6] bg-[#eef5fb] p-5 transition hover:border-[#0e407e]">

                                <input type="radio" name="payment_method" value="bank_transfer"
                                    class="h-4 w-4 accent-[#0e407e]">

                                <div
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#0e407e] text-white shadow-sm">

                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M3 10h18M5 10V8l7-4 7 4v2M5 10v8m4-8v8m6-8v8m4-8v8M3 20h18" />
                                    </svg>

                                </div>

                                <div>
                                    <p class="font-bold text-[#0b1c2d]">
                                        Transfer Bank
                                    </p>

                                    <p class="mt-1 text-sm text-[#64748b]">
                                        Transfer melalui rekening bank.
                                    </p>
                                </div>

                            </label>

                            {{-- Transfer e-Money --}}
                            <label
                                class="flex cursor-pointer items-center gap-4 rounded-xl border border-[#8fb4d6] bg-[#eef5fb] p-5 transition hover:border-[#0e407e]">

                                <input type="radio" name="payment_method" value="emoney" class="h-4 w-4 accent-[#0e407e]">

                                <div
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#0e407e] text-white shadow-sm">

                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M3 7h18v10H3V7zm4 4h5m-5 3h3" />
                                    </svg>

                                </div>

                                <div>
                                    <p class="font-bold text-[#0b1c2d]">
                                        Transfer e-Money
                                    </p>

                                    <p class="mt-1 text-sm text-[#64748b]">
                                        Bayar menggunakan e-Money.
                                    </p>
                                </div>

                            </label>

                        </div>

                        {{-- Payment Button --}}
                        <button type="submit"
                            class="mt-6 w-full rounded-xl bg-[#0e407e] px-5 py-3.5 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:-translate-y-px hover:bg-[#0a315f] hover:shadow-md">
                            Bayar Sekarang
                        </button>

                    </form>

                </div>

                {{-- Ringkasan Pesanan --}}
                <div class="h-fit rounded-2xl border border-[#b9d1e8] bg-white p-6 shadow-md shadow-blue-100">

                    <div class="flex items-center gap-2">

                        <div class="h-2 w-2 rounded-full bg-[#0e407e]"></div>

                        <h2 class="text-lg font-bold text-[#0b1c2d]">
                            Ringkasan Pesanan
                        </h2>

                    </div>

                    <div class="mt-6 space-y-5 text-sm">

                        {{-- Nomor Pesanan --}}
                        <div>
                            <p class="text-xs font-semibold tracking-wide text-[#64748b]">
                                NOMOR PESANAN
                            </p>

                            <p class="mt-1 font-semibold text-[#0b1c2d]">
                                {{ $order->order_number }}
                            </p>
                        </div>

                        {{-- Produk --}}
                        <div>
                            <p class="text-xs font-semibold tracking-wide text-[#64748b]">
                                PRODUK
                            </p>

                            <p class="mt-1 font-semibold leading-relaxed text-[#0b1c2d]">
                                {{ $order->items->first()->product->name }}
                            </p>
                        </div>

                        {{-- Total --}}
                        <div class="rounded-xl border border-[#8fb4d6] bg-[#eef5fb] p-4">

                            <div class="flex items-center justify-between gap-3">

                                <span class="text-sm font-semibold text-[#475569]">
                                    Total
                                </span>

                                <span class="text-lg font-bold text-[#0e407e]">
                                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>
@endsection
