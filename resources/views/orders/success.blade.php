@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-[#f8fafc]">

        {{-- Navbar --}}
        @include('components.navbar')

        {{-- Success Page --}}
        <main class="mx-auto flex max-w-[900px] justify-center px-6 py-12">

            <div class="w-full max-w-[700px]">

                {{-- Success Header --}}
                <div class="text-center">

                    {{-- Success Icon --}}
                    <div
                        class="mx-auto flex h-20 w-20 animate-pulse items-center justify-center rounded-2xl bg-green-500 shadow-lg shadow-green-500/30">
                        <svg class="h-10 w-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            stroke-width="3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>

                    <p class="mt-6 text-sm font-semibold tracking-wide text-[#1b2a4a]">
                        PAYMENT SUCCESSFUL
                    </p>

                    <h1 class="mt-2 text-3xl font-bold text-[#0b1c2d] sm:text-4xl">
                        Pembayaran Berhasil
                    </h1>

                    <p class="mx-auto mt-3 max-w-[550px] text-[0.95rem] leading-relaxed text-[#64748b]">
                        Terima kasih. Pembayaran untuk pesanan Anda telah berhasil diproses.
                    </p>

                </div>

                {{-- Order Card --}}
                <div class="mt-10 rounded-[20px] border border-[#e2e8f0] bg-white shadow-sm">

                    {{-- Card Header --}}
                    <div class="border-b border-[#e2e8f0] px-6 py-5 sm:px-8">

                        <h2 class="text-lg font-bold text-[#0b1c2d]">
                            Detail Pembayaran
                        </h2>

                        <p class="mt-1 text-sm text-[#64748b]">
                            Informasi transaksi pesanan Anda.
                        </p>

                    </div>

                    {{-- Order Information --}}
                    <div class="space-y-5 px-6 py-6 sm:px-8">

                        {{-- Order Number --}}
                        <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">

                            <span class="text-sm text-[#64748b]">
                                Nomor Pesanan
                            </span>

                            <span class="text-sm font-bold text-[#0b1c2d]">
                                {{ $order->order_number }}
                            </span>

                        </div>

                        {{-- Product --}}
                        @foreach ($order->items as $item)
                            <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">

                                <span class="text-sm text-[#64748b]">
                                    Produk
                                </span>

                                <span class="text-sm font-semibold text-[#0b1c2d]">
                                    {{ $item->product->name }}
                                    × {{ $item->quantity }}
                                </span>

                            </div>
                        @endforeach

                        {{-- Payment Method --}}
                        <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">

                            <span class="text-sm text-[#64748b]">
                                Metode Pembayaran
                            </span>

                            <span class="text-sm font-semibold text-[#0b1c2d]">

                                @if ($order->payment_method === 'qris')
                                    QRIS
                                @elseif ($order->payment_method === 'bank_transfer')
                                    Bank Transfer
                                @elseif ($order->payment_method === 'emoney')
                                    E-Money
                                @else
                                    -
                                @endif

                            </span>

                        </div>

                        {{-- Status --}}
                        <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">

                            <span class="text-sm text-[#64748b]">
                                Status Pembayaran
                            </span>

                            <span
                                class="inline-flex w-fit rounded-full bg-[#dcfce7] px-3 py-1 text-xs font-semibold text-[#166534]">
                                Paid
                            </span>

                        </div>

                        {{-- Total --}}
                        <div class="border-t border-[#e2e8f0] pt-5">

                            <div class="flex items-center justify-between">

                                <span class="text-sm font-semibold text-[#475569]">
                                    Total Pembayaran
                                </span>

                                <span class="text-xl font-bold text-[#0b1c2d]">
                                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </span>

                            </div>

                        </div>

                    </div>

                </div>

                {{-- Next Information --}}
                <div class="mt-5 rounded-[20px] border border-[#dbeafe] bg-[#eff6ff] p-5">

                    <div class="flex gap-3">

                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-[#3b82f6]" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-8h.01M12 20a8 8 0 100-16 8 8 0 000 16z" />

                        </svg>

                        <p class="text-sm leading-relaxed text-[#475569]">
                            Detail produk dan informasi pembelian Anda dapat dilihat setelah proses pembayaran selesai.
                        </p>

                    </div>

                </div>

                {{-- Button --}}
                <div class="mt-7 flex justify-center">

                    <a href="{{ route('home') }}"
                        class="rounded-xl bg-[#3b82f6] px-7 py-3.5 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:-translate-y-px hover:bg-[#2563eb]">
                        Kembali ke Beranda
                    </a>

                </div>

            </div>

        </main>

        {{-- Footer --}}
        @include('components.footer')

    </div>
@endsection
