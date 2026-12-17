<div id="ebook-modal" class="fixed inset-0 z-[999] hidden items-center justify-center bg-[rgba(11,28,45,0.75)] p-5"
    onclick="closeProductModal('ebook')">
    <div class="relative max-h-[85vh] w-full max-w-[600px] overflow-y-auto rounded-2xl bg-white p-[30px] shadow-[0_25px_50px_rgba(0,0,0,0.25)] animate-[modalFadeIn_0.3s_ease]"
        onclick="event.stopPropagation()">

        {{-- Tombol Close --}}
        <button type="button" onclick="closeProductModal('ebook')" aria-label="Tutup"
            class="absolute right-5 top-[15px] border-none bg-transparent text-[1.8rem] leading-none text-[#64748b] transition-colors duration-200 hover:text-[#ef4444]">
            &times;
        </button>

        {{-- Header --}}
        <div class="mb-5 text-center">

            <span class="mb-[10px] inline-block text-[0.72rem] font-bold tracking-[1.1px] text-[#3b82f6]">
                E-BOOK
            </span>

            <h2 class="text-[1.5rem] font-bold text-[#0b1c2d]">
                Panduan Dasar Akuntansi
            </h2>

        </div>

        {{-- Deskripsi --}}
        <p class="mb-5 text-[0.95rem] leading-[1.6] text-[#64748b]">
            E-book ini disusun khusus untuk pemula, UMKM, dan non-akuntan yang
            ingin memahami alur keuangan tanpa pusing dengan teori berat. Belajar
            akuntansi jadi lebih sederhana dan masuk akal.
        </p>

        {{-- Box Materi --}}
        <div class="mb-6 rounded-xl bg-[#f8fafc] p-5">

            <h4 class="mb-3 text-[1rem] font-bold text-[#0b1c2d]">
                Apa saja yang dibahas?
            </h4>

            <ul class="flex flex-col gap-[10px]">

                <li class="relative pl-6 text-[0.9rem] text-[#475569]">
                    <span class="absolute left-0 font-bold text-[#3b82f6]">
                        ✓
                    </span>

                    Konsep dasar akuntansi dan logika pencatatan
                </li>

                <li class="relative pl-6 text-[0.9rem] text-[#475569]">
                    <span class="absolute left-0 font-bold text-[#3b82f6]">
                        ✓
                    </span>

                    Memahami persamaan dasar akuntansi (Aset = Utang + Modal)
                </li>

                <li class="relative pl-6 text-[0.9rem] text-[#475569]">
                    <span class="absolute left-0 font-bold text-[#3b82f6]">
                        ✓
                    </span>

                    Cara membaca laporan keuangan (Laba/Rugi, Neraca, Arus Kas)
                </li>

                <li class="relative pl-6 text-[0.9rem] text-[#475569]">
                    <span class="absolute left-0 font-bold text-[#3b82f6]">
                        ✓
                    </span>

                    Contoh kasus sederhana yang sering terjadi di usaha
                </li>

            </ul>
        </div>

        {{-- Footer / CTA --}}
        <div class="flex items-center justify-between border-t border-[#e2e8f0] pt-5">

            <div>
                <p class="mb-1 text-[0.8rem] text-[#64748b]">
                    Harga Spesial
                </p>

                <p class="text-[1.5rem] font-bold text-[#0b1c2d]">
                    Rp19.000
                </p>
            </div>

            @if (in_array(1, $ownedProducts))
                <button type="button" disabled
                    class="cursor-not-allowed rounded-full bg-[#e2e8f0] px-6 py-3 text-[0.95rem] font-semibold text-[#64748b]">
                    Sudah Dimiliki
                </button>
            @else
                <form action="{{ route('orders.store') }}" method="POST">
                    @csrf

                    <input type="hidden" name="product_id" value="1">

                    <button type="submit"
                        class="rounded-full bg-[#64748b] px-6 py-3 text-[0.95rem] font-semibold text-white transition-all duration-200 hover:-translate-y-px hover:bg-[#94a3b8]">
                        Beli Sekarang
                    </button>
                </form>
            @endif

        </div>

    </div>
</div>
