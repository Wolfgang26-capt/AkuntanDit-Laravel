<div id="template-modal" class="fixed inset-0 z-[999] hidden items-center justify-center bg-[rgba(11,28,45,0.75)] p-5"
    onclick="closeProductModal('template')">
    <div class="relative max-h-[85vh] w-full max-w-[800px] overflow-y-auto rounded-2xl bg-white p-[30px] shadow-[0_25px_50px_rgba(0,0,0,0.25)] animate-[modalFadeIn_0.3s_ease]"
        onclick="event.stopPropagation()">

        {{-- Tombol Close --}}
        <button type="button" onclick="closeProductModal('template')" aria-label="Tutup"
            class="absolute right-5 top-[15px] border-none bg-transparent text-[1.8rem] leading-none text-[#64748b] transition-colors duration-200 hover:text-[#ef4444]">
            &times;
        </button>

        {{-- Header --}}
        <div class="mb-[30px] text-center">

            <span class="mb-[10px] inline-block text-[0.72rem] font-bold tracking-[1.1px] text-[#3b82f6]">
                TEMPLATE
            </span>

            <h2 class="mb-3 text-[1.8rem] font-bold text-[#0b1c2d]">
                Pilih Paket Pembukuan Anda
            </h2>

            <p class="mx-auto max-w-[600px] text-[0.95rem] text-[#64748b]">
                Template siap pakai untuk mencatat, memahami, dan membaca
                keuangan usaha secara utuh. Semua paket sudah termasuk
                <b>GRATIS E-book Akuntansi Dasar</b>.
            </p>

        </div>

        {{-- Grid Paket --}}
        <div class="mb-5 grid grid-cols-[repeat(auto-fit,minmax(280px,1fr))] gap-5">

            {{-- ================= PAKET BASIC ================= --}}
            <div class="flex flex-col rounded-2xl border border-[#e2e8f0] p-6">

                <h3 class="mb-2 text-[1.3rem] font-semibold tracking-[-0.2px] text-[#0b1c2d]">
                    Basic
                </h3>

                <p class="mb-5 min-h-[40px] text-[0.85rem] text-[#64748b]">
                    Cocok untuk pemula yang fokus pada pencatatan dan laporan
                    keuangan dasar.
                </p>

                <ul class="mb-6 flex flex-grow flex-col gap-3">

                    <li class="relative pl-6 text-[0.9rem] text-[#475569]">
                        <span class="absolute left-0 font-bold text-[#3b82f6]">
                            ✓
                        </span>

                        Laporan Keuangan Dasar
                    </li>

                    <li class="relative pl-6 text-[0.9rem] text-[#475569]">
                        <span class="absolute left-0 font-bold text-[#10b981]">
                            🎁
                        </span>

                        <b>Bonus:</b> E-book Akuntansi Dasar
                    </li>

                </ul>

                {{-- Harga --}}
                <div class="mb-4 border-t border-[#e2e8f0] pt-4">
                    <p class="text-[1.4rem] font-bold text-[#0b1c2d]">
                        Rp29.900
                    </p>
                </div>

                {{-- Button --}}
                @if (in_array(4, $ownedProducts))
                    <button type="button" disabled
                        class="w-full cursor-not-allowed rounded-full bg-[#e2e8f0] px-[26px] py-[13px] text-[0.95rem] font-semibold text-[#64748b]">
                        Sudah Dimiliki
                    </button>
                @else
                    <form action="{{ route('orders.store') }}" method="POST">
                        @csrf

                        <input type="hidden" name="product_id" value="4">

                        <button type="submit"
                            class="w-full rounded-full border-[1.5px] border-[#3b82f6] bg-transparent px-[26px] py-[13px] text-[0.95rem] font-semibold text-[#3b82f6] transition-all duration-200 hover:-translate-y-px hover:bg-[#3b82f6] hover:text-white">
                            Pilih Basic
                        </button>
                    </form>
                @endif

            </div>


            {{-- ================= PAKET PREMIUM ================= --}}
            <div
                class="relative flex flex-col rounded-2xl border-2 border-[#3b82f6] bg-gradient-to-b from-[#f0f7ff] to-white p-6">

                {{-- Badge --}}
                <div
                    class="absolute left-1/2 top-0 -translate-x-1/2 -translate-y-1/2 rounded-[20px] bg-[#3b82f6] px-3 py-1 text-[0.7rem] font-bold text-white">
                    PAKET UNGGULAN
                </div>

                <h3 class="mb-2 text-[1.3rem] font-semibold tracking-[-0.2px] text-[#0b1c2d]">
                    Premium
                </h3>

                <p class="mb-5 min-h-[40px] text-[0.85rem] text-[#64748b]">
                    Solusi lengkap untuk mengelola seluruh aspek keuangan dan
                    operasional bisnis.
                </p>

                <ul class="mb-6 flex flex-grow flex-col gap-3">

                    <li class="relative pl-6 text-[0.9rem] text-[#475569]">
                        <span class="absolute left-0 font-bold text-[#3b82f6]">
                            ✓
                        </span>

                        Semua fitur di paket Basic
                    </li>

                    <li class="relative pl-6 text-[0.9rem] text-[#475569]">
                        <span class="absolute left-0 font-bold text-[#3b82f6]">
                            ✓
                        </span>

                        Manajemen Arus Kas
                    </li>

                    <li class="relative pl-6 text-[0.9rem] text-[#475569]">
                        <span class="absolute left-0 font-bold text-[#3b82f6]">
                            ✓
                        </span>

                        Gaji dan Absensi Karyawan
                    </li>

                    <li class="relative pl-6 text-[0.9rem] text-[#475569]">
                        <span class="absolute left-0 font-bold text-[#3b82f6]">
                            ✓
                        </span>

                        Sistem Budgeting
                    </li>

                    <li class="relative pl-6 text-[0.9rem] text-[#475569]">
                        <span class="absolute left-0 font-bold text-[#10b981]">
                            🎁
                        </span>

                        <b>Bonus:</b> E-book Akuntansi Dasar
                    </li>

                </ul>

                {{-- Harga --}}
                <div class="mb-4 border-t border-[#e2e8f0] pt-4">
                    <p class="text-[1.4rem] font-bold text-[#0b1c2d]">
                        Rp39.900
                    </p>
                </div>

                {{-- Button --}}
                @if (in_array(5, $ownedProducts))
                    <button type="button" disabled
                        class="w-full cursor-not-allowed rounded-full bg-[#e2e8f0] px-[26px] py-[13px] text-[0.95rem] font-semibold text-[#64748b]">
                        Sudah Dimiliki
                    </button>
                @else
                    <form action="{{ route('orders.store') }}" method="POST">
                        @csrf

                        <input type="hidden" name="product_id" value="5">

                        <button type="submit"
                            class="w-full rounded-full border-none bg-[#64748b] px-[26px] py-[13px] text-[0.95rem] font-semibold text-white transition-all duration-200 hover:-translate-y-px hover:bg-[#94a3b8]">
                            Pilih Premium
                        </button>
                    </form>
                @endif

            </div>

        </div>

    </div>
</div>
