@extends('layouts.admin')

@section('content')
    <div class="min-h-screen bg-[#eef5fb] py-12">
        <div class="mx-auto max-w-[1100px] px-6">

            {{-- Header --}}
            <div>
                <h1 class="text-3xl font-bold text-[#0b1c2d]">
                    Admin Dashboard
                </h1>

                <p class="mt-2 text-gray-600">
                    Selamat datang, {{ auth()->user()->name }}.
                </p>
            </div>

            {{-- Statistics --}}
            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">

                {{-- Total Users --}}
                <div class="rounded-2xl border border-[#e2e8f0] bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-[#64748b]">
                        Total User
                    </p>

                    <p class="mt-2 text-3xl font-bold text-[#0b1c2d]">
                        {{ $totalUsers }}
                    </p>
                </div>

                {{-- Total Orders --}}
                <div class="rounded-2xl border border-[#e2e8f0] bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-[#64748b]">
                        Total Pesanan
                    </p>

                    <p class="mt-2 text-3xl font-bold text-[#0b1c2d]">
                        {{ $totalOrders }}
                    </p>
                </div>

                {{-- Paid Orders --}}
                <div class="rounded-2xl border border-[#e2e8f0] bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-[#64748b]">
                        Pesanan Terjual
                    </p>

                    <p class="mt-2 text-3xl font-bold text-[#166534]">
                        {{ $paidOrders }}
                    </p>
                </div>

                {{-- Revenue --}}
                <div class="rounded-2xl border border-[#e2e8f0] bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-[#64748b]">
                        Total Pendapatan
                    </p>

                    <p class="mt-2 text-2xl font-bold text-[#0b1c2d]">
                        Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                    </p>
                </div>

            </div>

            {{-- Analytics Section --}}
            <div class="mt-10">
                <div class="flex items-center gap-4">
                    <div class="h-px flex-1 bg-[#e2e8f0]"></div>

                    <div class="text-center">
                        <p class="text-xs font-semibold uppercase tracking-[0.15em] text-[#64748b]">
                            Analisis Penjualan
                        </p>

                        <p class="mt-1 text-xs text-[#94a3b8]">
                            Ringkasan performa penjualan
                        </p>
                    </div>

                    <div class="h-px flex-1 bg-[#e2e8f0]"></div>
                </div>
            </div>

            {{-- Sales Chart --}}
            <div class="mt-8 rounded-xl bg-white p-6 shadow-sm">
                <div class="mb-4">
                    <h2 class="text-lg font-semibold text-gray-800">
                        Grafik Penjualan
                    </h2>

                    <p class="text-sm text-gray-500">
                        Tren pendapatan dari pesanan yang telah dibayar
                    </p>
                </div>

                <div class="h-80">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>

            {{-- Product Sales Chart --}}
            <div class="mt-6 rounded-xl bg-white p-6 shadow-sm">
                <div class="mb-4">
                    <h2 class="text-lg font-semibold text-gray-800">
                        Produk Terjual
                    </h2>

                    <p class="text-sm text-gray-500">
                        Jumlah produk yang dibeli melalui pesanan yang telah dibayar
                    </p>
                </div>

                <div class="h-80">
                    <canvas id="productSalesChart"></canvas>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // =========================
        // Grafik Penjualan
        // =========================

        const salesData = @json($salesData);

        const monthNames = [
            'Januari', 'Februari', 'Maret', 'April',
            'Mei', 'Juni', 'Juli', 'Agustus',
            'September', 'Oktober', 'November', 'Desember'
        ];

        const labels = salesData.map(item => monthNames[item.month - 1]);
        const values = salesData.map(item => item.total);

        const ctx = document.getElementById('salesChart');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Pendapatan',
                    data: values,
                    borderWidth: 2,
                    tension: 0.3,
                    fill: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp' + new Intl.NumberFormat('id-ID').format(value);
                            }
                        }
                    }
                }
            }
        });


        // =========================
        // Grafik Produk Terjual
        // =========================

        const productSalesData = @json($productSalesData);

        const productLabels = productSalesData.map(item => item.name);
        const productValues = productSalesData.map(item => item.total_quantity);

        const productCtx = document.getElementById('productSalesChart');

        new Chart(productCtx, {
            type: 'bar',
            data: {
                labels: productLabels,
                datasets: [{
                    label: 'Produk Terjual',
                    data: productValues,
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    </script>
@endsection
