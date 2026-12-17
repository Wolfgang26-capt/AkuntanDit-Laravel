@extends('layouts.admin')

@section('content')
    <div class="min-h-screen bg-[#eef5fb] py-12">
        <div class="mx-auto max-w-7xl px-6">

            {{-- Header --}}
            <div class="mb-8">
                <p class="mb-2 text-sm font-semibold tracking-wide text-[#0e407e]">
                    ADMIN
                </p>

                <h1 class="text-2xl font-bold text-[#0b1c2d] sm:text-3xl">
                    Penjualan
                </h1>

                <p class="mt-2 text-sm leading-relaxed text-[#64748b]">
                    Lihat daftar transaksi dan informasi penjualan pengguna.
                </p>
            </div>

            {{-- Sales Table --}}
            <div class="overflow-hidden rounded-2xl border border-[#b9d1e8] bg-white shadow-md shadow-blue-100">

                <div class="border-b border-[#d8e5f0] px-6 py-5">
                    <h2 class="text-lg font-bold text-[#0b1c2d]">
                        Daftar Transaksi
                    </h2>

                    <p class="mt-1 text-sm text-[#64748b]">
                        Seluruh transaksi yang tercatat dalam sistem.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[900px] text-left text-sm">

                        <thead class="bg-[#eef5fb] text-xs uppercase tracking-wide text-[#475569]">
                            <tr>
                                <th class="px-6 py-4 font-semibold">
                                    No. Pesanan
                                </th>

                                <th class="px-6 py-4 font-semibold">
                                    Customer
                                </th>

                                <th class="px-6 py-4 font-semibold">
                                    Produk
                                </th>

                                <th class="px-6 py-4 font-semibold">
                                    Metode Pembayaran
                                </th>

                                <th class="px-6 py-4 font-semibold">
                                    Total
                                </th>

                                <th class="px-6 py-4 font-semibold">
                                    Status
                                </th>

                                <th class="px-6 py-4 font-semibold">
                                    Tanggal
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#e2e8f0]">

                            @forelse ($orders as $order)
                                <tr class="transition hover:bg-[#f8fbfe]">

                                    {{-- No. Pesanan --}}
                                    <td class="whitespace-nowrap px-6 py-4 font-semibold text-[#0e407e]">
                                        {{ $order->order_number }}
                                    </td>

                                    {{-- Customer --}}
                                    <td class="px-6 py-4">
                                        <div class="font-semibold text-[#0b1c2d]">
                                            {{ $order->user->name }}
                                        </div>

                                        <div class="mt-1 text-xs text-[#64748b]">
                                            {{ $order->user->email }}
                                        </div>
                                    </td>

                                    {{-- Produk --}}
                                    <td class="px-6 py-4 font-medium text-[#0b1c2d]">
                                        {{ $order->items->first()->product->name ?? '-' }}
                                    </td>

                                    {{-- Payment Method --}}
                                    <td class="px-6 py-4 text-[#475569]">
                                        @if ($order->payment_method === 'qris')
                                            QRIS
                                        @elseif ($order->payment_method === 'bank_transfer')
                                            Transfer Bank
                                        @elseif ($order->payment_method === 'emoney')
                                            e-Money
                                        @else
                                            -
                                        @endif
                                    </td>

                                    {{-- Total --}}
                                    <td class="whitespace-nowrap px-6 py-4 font-semibold text-[#0b1c2d]">
                                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                    </td>

                                    {{-- Status --}}
                                    <td class="px-6 py-4">
                                        @if ($order->status === 'paid')
                                            <span
                                                class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                                Paid
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-700">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Date --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-[#64748b]">
                                        {{ $order->created_at->format('d M Y, H:i') }}
                                    </td>

                                </tr>

                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center text-sm text-[#64748b]">
                                        Belum ada transaksi.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                    <div class="border-t border-[#d8e5f0] px-6 py-4">
                        {{ $orders->links('pagination::tailwind') }}
                    </div>

                </div>

            </div>

        </div>
    </div>
@endsection
