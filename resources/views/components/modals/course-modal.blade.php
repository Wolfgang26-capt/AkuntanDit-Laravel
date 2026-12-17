<div id="course-modal" class="fixed inset-0 z-[999] hidden items-center justify-center bg-[rgba(11,28,45,0.75)] p-5"
    onclick="closeProductModal('course')">
    <div class="relative max-h-[85vh] w-full max-w-[800px] overflow-y-auto rounded-2xl bg-white p-[30px] shadow-[0_25px_50px_rgba(0,0,0,0.25)] animate-[modalFadeIn_0.3s_ease]"
        onclick="event.stopPropagation()">

        {{-- Tombol Close --}}
        <button type="button" onclick="closeProductModal('course')"
            class="absolute right-5 top-[15px] border-none bg-transparent text-[1.8rem] leading-none text-[#64748b] transition-colors duration-200 hover:text-[#ef4444]"
            aria-label="Tutup">
            &times;
        </button>

        {{-- Header --}}
        <div class="mb-[30px] text-center">

            <span class="mb-[10px] inline-block text-[0.72rem] font-bold tracking-[1.1px] text-[#3b82f6]">
                ONLINE COURSE
            </span>

            <h2 class="mb-3 text-[1.8rem] font-bold text-[#0b1c2d]">
                Belajar Akuntansi dari Nol
            </h2>

            <p class="mx-auto max-w-[600px] text-[0.95rem] text-[#64748b]">
                Kursus terstruktur yang dirancang untuk pemula. Pahami konsep,
                praktik langsung, dan dapatkan tools siap pakai untuk mengelola
                keuangan usaha kamu.
            </p>

        </div>

        {{-- Grid Paket --}}
        <div class="mb-5 grid grid-cols-[repeat(auto-fit,minmax(280px,1fr))] gap-5">

            {{-- ===== PAKET BASIC ===== --}}
            <div class="flex flex-col rounded-2xl border border-[#e2e8f0] p-6">

                <h3 class="mb-2 text-[1.3rem] font-semibold tracking-[-0.2px] text-[#0b1c2d]">
                    Basic
                </h3>

                <p class="mb-5 min-h-[40px] text-[0.85rem] text-[#64748b]">
                    Cocok buat kamu yang ingin paham dasar akuntansi secara
                    rapi dan terarah.
                </p>

                <ul class="mb-6 flex flex-grow list-none flex-col gap-3">

                    <li class="relative pl-6 text-[0.9rem] text-[#475569]">
                        <span class="absolute left-0 font-bold text-[#3b82f6]">
                            ✓
                        </span>
                        Akses penuh Online Course Akuntansi Dasar
                    </li>

                    <li class="relative pl-6 text-[0.9rem] text-[#475569]">
                        <span class="absolute left-0 font-bold text-[#3b82f6]">
                            ✓
                        </span>
                        Materi pembelajaran terstruktur
                    </li>

                    <li class="relative pl-6 text-[0.9rem] text-[#475569]">
                        <span class="absolute left-0 font-bold text-[#3b82f6]">
                            ✓
                        </span>
                        Akses materi selamanya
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
                        Rp49.900
                    </p>
                </div>

                {{-- Tombol --}}
                @if (in_array(2, $ownedProducts))
                    <button type="button" disabled
                        class="w-full cursor-not-allowed rounded-full bg-[#e2e8f0] px-[26px] py-[13px] text-[0.95rem] font-semibold text-[#64748b]">
                        Sudah Dimiliki
                    </button>
                @else
                    <form action="{{ route('orders.store') }}" method="POST">
                        @csrf

                        <input type="hidden" name="product_id" value="2">

                        <button type="submit"
                            class="w-full rounded-full border-[1.5px] border-[#3b82f6] bg-transparent px-[26px] py-[13px] text-[0.95rem] font-semibold text-[#3b82f6] transition-all duration-200 hover:-translate-y-px hover:bg-[#3b82f6] hover:text-white">
                            Pilih Basic
                        </button>
                    </form>
                @endif

            </div>


            {{-- ===== PAKET ULTIMATE ===== --}}
            <div
                class="relative flex flex-col rounded-2xl border-2 border-[#3b82f6] bg-gradient-to-b from-[#f0f7ff] to-white p-6">

                {{-- Badge --}}
                <div
                    class="absolute left-1/2 top-[-12px] -translate-x-1/2 whitespace-nowrap rounded-full bg-[#3b82f6] px-3 py-1 text-[0.7rem] font-bold text-white">
                    PALING LENGKAP
                </div>

                <h3 class="mb-2 text-[1.3rem] font-semibold tracking-[-0.2px] text-[#0b1c2d]">
                    Ultimate
                </h3>

                <p class="mb-5 min-h-[40px] text-[0.85rem] text-[#64748b]">
                    Paket paling lengkap. Belajar + praktik langsung pakai
                    template pembukuan.
                </p>

                <ul class="mb-6 flex flex-grow list-none flex-col gap-3">

                    <li class="relative pl-6 text-[0.9rem] text-[#475569]">
                        <span class="absolute left-0 font-bold text-[#3b82f6]">
                            ✓
                        </span>
                        Semua yang ada di paket Basic
                    </li>

                    <li class="relative pl-6 text-[0.9rem] text-[#475569]">
                        <span class="absolute left-0 font-bold text-[#3b82f6]">
                            ✓
                        </span>
                        E-book Akuntansi Dasar
                    </li>

                    <li class="relative pl-6 text-[0.9rem] text-[#475569]">
                        <span class="absolute left-0 font-bold text-[#3b82f6]">
                            ✓
                        </span>
                        Template Pembukuan Basic
                    </li>

                    <li class="relative pl-6 text-[0.9rem] text-[#475569]">
                        <span class="absolute left-0 font-bold text-[#3b82f6]">
                            ✓
                        </span>
                        Siap dipakai untuk usaha / UMKM
                    </li>

                    <li class="relative pl-6 text-[0.9rem] text-[#475569]">
                        <span class="absolute left-0 font-bold text-[#10b981]">
                            🎁
                        </span>
                        <b>Bonus:</b> Panduan penggunaan template
                    </li>

                </ul>

                {{-- Harga --}}
                <div class="mb-4 border-t border-[#e2e8f0] pt-4">
                    <p class="text-[1.4rem] font-bold text-[#0b1c2d]">
                        Rp59.900
                    </p>
                </div>

                {{-- Tombol --}}
                @if (in_array(3, $ownedProducts))
                    <button type="button" disabled
                        class="w-full cursor-not-allowed rounded-full bg-[#e2e8f0] px-[26px] py-[13px] text-[0.95rem] font-semibold text-[#64748b]">
                        Sudah Dimiliki
                    </button>
                @else
                    <form action="{{ route('orders.store') }}" method="POST">
                        @csrf

                        <input type="hidden" name="product_id" value="3">

                        <button type="submit"
                            class="w-full rounded-full border-0 bg-[#64748b] px-[26px] py-[13px] text-[0.95rem] font-semibold text-white transition-all duration-200 hover:-translate-y-px hover:bg-[#94a3b8]">
                            Pilih Ultimate
                        </button>
                    </form>
                @endif

            </div>

        </div>

    </div>
</div>
