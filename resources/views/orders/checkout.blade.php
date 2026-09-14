@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-[#f8fafc]">

        {{-- Navbar --}}
        @include('components.navbar')

        {{-- Checkout --}}
        <main class="mx-auto max-w-[1000px] px-6 py-12">

            {{-- Header --}}
            <div class="mb-8">
                <p class="mb-2 text-sm font-semibold tracking-wide text-[#3b82f6]">
                    CHECKOUT
                </p>

                <h1 class="text-3xl font-bold text-[#0b1c2d] sm:text-4xl">
                    Checkout Pesanan
                </h1>

                <p class="mt-2 max-w-[650px] text-[0.95rem] leading-relaxed text-[#64748b]">
                    Periksa kembali informasi pesanan Anda sebelum melanjutkan ke pembayaran.
                </p>
            </div>

            {{-- Main Content --}}
            <div class="grid gap-6 lg:grid-cols-[1fr_320px]">

                {{-- Left Column --}}
                <div class="space-y-6">

                    {{-- Buyer Information --}}
                    <div class="rounded-[20px] border border-[#e2e8f0] bg-white shadow-sm">

                        <div class="border-b border-[#e2e8f0] px-6 py-5 sm:px-8">
                            <h2 class="text-lg font-bold text-[#0b1c2d]">
                                Informasi Pembeli
                            </h2>

                            <p class="mt-1 text-sm text-[#64748b]">
                                Produk digital akan dikirim atau diberikan akses melalui email ini.
                            </p>
                        </div>

                        <div class="grid gap-5 px-6 py-6 sm:grid-cols-2 sm:px-8">

                            {{-- Name --}}
                            <div>
                                <p class="text-xs font-semibold tracking-wide text-[#64748b]">
                                    NAMA
                                </p>

                                <p class="mt-1 text-sm font-semibold text-[#0b1c2d]">
                                    {{ Auth::user()->name }}
                                </p>
                            </div>

                            {{-- Email --}}
                            <div>
                                <p class="text-xs font-semibold tracking-wide text-[#64748b]">
                                    EMAIL
                                </p>

                                <p class="mt-1 break-all text-sm font-semibold text-[#0b1c2d]">
                                    {{ Auth::user()->email }}
                                </p>
                            </div>

                        </div>

                    </div>

                    {{-- Order Details --}}
                    <div class="rounded-[20px] border border-[#e2e8f0] bg-white shadow-sm">

                        <div class="border-b border-[#e2e8f0] px-6 py-5 sm:px-8">
                            <h2 class="text-lg font-bold text-[#0b1c2d]">
                                Detail Pesanan
                            </h2>

                            <p class="mt-1 text-sm text-[#64748b]">
                                Produk yang akan Anda beli.
                            </p>
                        </div>

                        <div class="px-6 py-6 sm:px-8">

                            {{-- Product --}}
                            @foreach ($order->items as $item)
                                <div
                                    class="flex flex-col gap-4 rounded-xl border border-[#e2e8f0] p-4 sm:flex-row sm:items-center sm:justify-between">

                                    <div class="flex items-center gap-4">

                                        {{-- Product Icon --}}
                                        <div
                                            class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#eff6ff]">

                                            <svg class="h-6 w-6 text-[#3b82f6]" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                    d="M12 6v12m-6-6h12" />
                                            </svg>

                                        </div>

                                        {{-- Product Name --}}
                                        <div>
                                            <h3 class="text-[1rem] font-bold text-[#0b1c2d]">
                                                {{ $item->product->name }}
                                            </h3>

                                            <p class="mt-1 text-sm text-[#64748b]">
                                                Produk digital
                                            </p>
                                        </div>

                                    </div>

                                    {{-- Product Price --}}
                                    <p class="text-[1rem] font-bold text-[#0b1c2d]">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </p>

                                </div>
                            @endforeach

                            {{-- Order Number & Status --}}
                            <div class="mt-6 grid gap-4 sm:grid-cols-2">

                                <div class="rounded-xl bg-[#f8fafc] p-4">

                                    <p class="text-xs font-semibold tracking-wide text-[#64748b]">
                                        NOMOR PESANAN
                                    </p>

                                    <p class="mt-1 text-sm font-bold text-[#0b1c2d]">
                                        {{ $order->order_number }}
                                    </p>

                                </div>

                                <div class="rounded-xl bg-[#f8fafc] p-4">

                                    <p class="text-xs font-semibold tracking-wide text-[#64748b]">
                                        STATUS
                                    </p>

                                    <div class="mt-1">

                                        <span
                                            class="inline-flex rounded-full bg-[#fef3c7] px-3 py-1 text-xs font-semibold text-[#92400e]">
                                            Menunggu Pembayaran
                                        </span>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                {{-- Right Column --}}
                <div class="h-fit rounded-[20px] border border-[#e2e8f0] bg-white p-6 shadow-sm">

                    <h2 class="text-lg font-bold text-[#0b1c2d]">
                        Ringkasan Pembayaran
                    </h2>

                    <div class="mt-6 space-y-4">

                        {{-- Subtotal --}}
                        <div class="flex items-center justify-between text-sm">

                            <span class="text-[#64748b]">
                                Harga Produk
                            </span>

                            <span class="font-medium text-[#0b1c2d]">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </span>

                        </div>

                        {{-- Service Fee --}}
                        <div class="flex items-center justify-between text-sm">

                            <span class="text-[#64748b]">
                                Biaya Layanan
                            </span>

                            <span class="font-medium text-[#0b1c2d]">
                                Rp 0
                            </span>

                        </div>

                        {{-- Total --}}
                        <div class="border-t border-[#e2e8f0] pt-4">

                            <div class="flex items-end justify-between gap-4">

                                <span class="text-sm font-semibold text-[#475569]">
                                    Total Pembayaran
                                </span>

                                <span class="text-xl font-bold text-[#0b1c2d]">
                                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </span>

                            </div>

                        </div>

                    </div>

                    {{-- Payment Button --}}
                    <div class="mt-7">

                        <a href="{{ route('orders.payment', $order) }}"
                            class="block w-full rounded-xl bg-[#3b82f6] px-6 py-3.5 text-center text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:-translate-y-px hover:bg-[#2563eb]">
                            Lanjut ke Pembayaran
                        </a>

                    </div>

                    {{-- Information --}}
                    <div class="mt-4 rounded-xl bg-[#f8fafc] p-4">

                        <p class="text-center text-xs leading-relaxed text-[#64748b]">
                            Pastikan nama dan email Anda sudah benar sebelum melanjutkan ke pembayaran.
                        </p>

                    </div>

                </div>

            </div>

        </main>

        {{-- Footer --}}
        @include('components.footer')

    </div>
@endsection
