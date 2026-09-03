<section id="programs" class="bg-white px-0 pb-20 pt-[60px] lg:pb-10 lg:pt-20">
    <div class="mx-auto max-w-[1200px] px-[18px] sm:px-6">

        {{-- Header --}}
        <div class="mb-[45px] max-w-[620px] text-center lg:text-left">

            {{-- Section Label --}}
            <div
                class="mb-[18px] flex items-center justify-center gap-[10px] text-[0.75rem] font-bold tracking-[1.5px] text-[#3b82f6] lg:justify-start">
                <span class="block h-[2px] w-[18px] bg-[#f97316]"></span>
                PRODUK KAMI
            </div>

            {{-- Heading --}}
            <h2 class="mb-4 text-[2rem] font-bold leading-[1.2] text-[#0b1c2d] lg:text-[2.5rem]">
                Pilih Solusi Akuntansi
                <br />
                Sesuai Kebutuhan Anda
            </h2>

            {{-- Description --}}
            <p class="mx-auto max-w-[600px] text-[0.95rem] leading-[1.7] text-[#64748b] lg:mx-0">
                Temukan berbagai produk yang dapat membantu Anda belajar
                akuntansi dan mengelola keuangan dengan lebih mudah.
            </p>

        </div>


        {{-- Grid Produk --}}
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">


            {{-- Card 1 - E-book --}}
            <div
                class="relative flex flex-col rounded-[20px] border border-[#e2e8f0] bg-white px-7 py-8 transition-all duration-200 hover:-translate-y-[5px] hover:shadow-[0_18px_40px_rgba(15,41,66,0.1)]">

                <div class="flex h-full flex-col">

                    {{-- Label --}}
                    <span class="mb-[10px] text-[0.72rem] font-bold tracking-[1.1px] text-[#3b82f6]">
                        E-BOOK
                    </span>

                    {{-- Title --}}
                    <h3 class="mb-3 text-[1.3rem] font-bold leading-[1.3] text-[#0b1c2d]">
                        Akuntansi Dasar
                    </h3>

                    {{-- Description --}}
                    <p class="mb-[22px] text-[0.92rem] leading-[1.6] text-[#64748b]">
                        Pelajari konsep dasar akuntansi dengan materi yang
                        disusun sederhana dan mudah dipahami.
                    </p>

                    {{-- Benefits --}}
                    <div class="mb-7 flex-grow">

                        <p class="mb-[10px] text-[0.85rem] font-semibold text-[#0b1c2d]">
                            Yang Anda dapatkan:
                        </p>

                        <ul class="flex flex-col gap-2">

                            <li class="relative pl-[22px] text-[0.88rem] leading-[1.4] text-[#475569]">
                                <span class="absolute left-0 font-bold text-[#3b82f6]">
                                    ✓
                                </span>
                                Materi PDF lengkap
                            </li>

                            <li class="relative pl-[22px] text-[0.88rem] leading-[1.4] text-[#475569]">
                                <span class="absolute left-0 font-bold text-[#3b82f6]">
                                    ✓
                                </span>
                                Penjelasan konsep dasar
                            </li>

                            <li class="relative pl-[22px] text-[0.88rem] leading-[1.4] text-[#475569]">
                                <span class="absolute left-0 font-bold text-[#3b82f6]">
                                    ✓
                                </span>
                                Contoh kasus sederhana
                            </li>

                        </ul>

                    </div>

                    {{-- Button --}}
                    <button type="button" onclick="openProductModal('ebook')"
                        class="mt-auto bg-transparent p-0 text-left text-[0.9rem] font-semibold text-[#0b1c2d] transition-colors duration-200 hover:text-[#3b82f6]">
                        Pelajari Lebih Lanjut →
                    </button>

                </div>

            </div>


            {{-- Card 2 - Online Course --}}
            <div
                class="relative flex flex-col rounded-[20px] border-2 border-[#3b82f6] bg-gradient-to-b from-[#f0f7ff] from-0% to-white to-40% px-[27px] py-8 transition-all duration-200 hover:-translate-y-[5px] hover:shadow-[0_18px_40px_rgba(15,41,66,0.1)]">

                {{-- Badge --}}
                <div
                    class="absolute left-1/2 top-0 -translate-x-1/2 -translate-y-1/2 rounded-[20px] bg-[#3b82f6] px-[14px] py-[5px] text-[0.72rem] font-semibold tracking-[0.3px] text-white">
                    Program Unggulan
                </div>

                <div class="flex h-full flex-col">

                    {{-- Label --}}
                    <span class="mb-[10px] text-[0.72rem] font-bold tracking-[1.1px] text-[#3b82f6]">
                        ONLINE COURSE
                    </span>

                    {{-- Title --}}
                    <h3 class="mb-3 text-[1.3rem] font-bold leading-[1.3] text-[#0b1c2d]">
                        Akuntansi Dasar
                    </h3>

                    {{-- Description --}}
                    <p class="mb-[22px] text-[0.92rem] leading-[1.6] text-[#64748b]">
                        Belajar akuntansi secara terstruktur dari dasar,
                        dilengkapi materi pendukung untuk memahami dan
                        mempraktikkan.
                    </p>

                    {{-- Benefits --}}
                    <div class="mb-7 flex-grow">

                        <p class="mb-[10px] text-[0.85rem] font-semibold text-[#0b1c2d]">
                            Yang Anda dapatkan:
                        </p>

                        <ul class="flex flex-col gap-2">

                            <li class="relative pl-[22px] text-[0.88rem] leading-[1.4] text-[#475569]">
                                <span class="absolute left-0 font-bold text-[#3b82f6]">
                                    ✓
                                </span>
                                Materi pembelajaran terstruktur
                            </li>

                            <li class="relative pl-[22px] text-[0.88rem] leading-[1.4] text-[#475569]">
                                <span class="absolute left-0 font-bold text-[#3b82f6]">
                                    ✓
                                </span>
                                E-book Akuntansi Dasar
                            </li>

                            <li class="relative pl-[22px] text-[0.88rem] leading-[1.4] text-[#475569]">
                                <span class="absolute left-0 font-bold text-[#3b82f6]">
                                    ✓
                                </span>
                                Template Pembukuan Dasar
                            </li>

                            <li class="relative pl-[22px] text-[0.88rem] leading-[1.4] text-[#475569]">
                                <span class="absolute left-0 font-bold text-[#3b82f6]">
                                    ✓
                                </span>
                                Akses materi selamanya
                            </li>

                        </ul>

                    </div>

                    {{-- Button --}}
                    <button type="button" onclick="openProductModal('course')"
                        class="mt-auto bg-transparent p-0 text-left text-[0.9rem] font-semibold text-[#2563eb] transition-colors duration-200 hover:text-[#1d4ed8]">
                        Pelajari Lebih Lanjut →
                    </button>

                </div>

            </div>


            {{-- Card 3 - Template --}}
            <div
                class="relative flex flex-col rounded-[20px] border border-[#e2e8f0] bg-white px-7 py-8 transition-all duration-200 hover:-translate-y-[5px] hover:shadow-[0_18px_40px_rgba(15,41,66,0.1)]">

                <div class="flex h-full flex-col">

                    {{-- Label --}}
                    <span class="mb-[10px] text-[0.72rem] font-bold tracking-[1.1px] text-[#3b82f6]">
                        TEMPLATE
                    </span>

                    {{-- Title --}}
                    <h3 class="mb-3 text-[1.3rem] font-bold leading-[1.3] text-[#0b1c2d]">
                        Pembukuan Praktis
                    </h3>

                    {{-- Description --}}
                    <p class="mb-[22px] text-[0.92rem] leading-[1.6] text-[#64748b]">
                        Gunakan template pembukuan untuk membantu mencatat dan
                        mengelola keuangan dengan lebih mudah.
                    </p>

                    {{-- Benefits --}}
                    <div class="mb-7 flex-grow">

                        <p class="mb-[10px] text-[0.85rem] font-semibold text-[#0b1c2d]">
                            Yang Anda dapatkan:
                        </p>

                        <ul class="flex flex-col gap-2">

                            <li class="relative pl-[22px] text-[0.88rem] leading-[1.4] text-[#475569]">
                                <span class="absolute left-0 font-bold text-[#3b82f6]">
                                    ✓
                                </span>
                                Template siap pakai
                            </li>

                            <li class="relative pl-[22px] text-[0.88rem] leading-[1.4] text-[#475569]">
                                <span class="absolute left-0 font-bold text-[#3b82f6]">
                                    ✓
                                </span>
                                Format laporan keuangan
                            </li>

                            <li class="relative pl-[22px] text-[0.88rem] leading-[1.4] text-[#475569]">
                                <span class="absolute left-0 font-bold text-[#3b82f6]">
                                    ✓
                                </span>
                                Petunjuk penggunaan
                            </li>

                        </ul>

                    </div>

                    {{-- Button --}}
                    <button type="button" onclick="openProductModal('template')"
                        class="mt-auto bg-transparent p-0 text-left text-[0.9rem] font-semibold text-[#0b1c2d] transition-colors duration-200 hover:text-[#3b82f6]">
                        Pelajari Lebih Lanjut →
                    </button>

                </div>

            </div>

        </div>

    </div>


    {{-- Modal Container --}}
    @include('components.modals.ebook-modal')
    @include('components.modals.template-modal')
    @include('components.modals.course-modal')


    {{-- Modal JavaScript --}}
    <script>
        function openProductModal(product) {
            const modal = document.getElementById(`${product}-modal`);

            if (!modal) {
                return;
            }

            modal.classList.remove('hidden');
            modal.classList.add('flex');

            document.body.classList.add('overflow-hidden');
        }

        function closeProductModal(product) {
            const modal = document.getElementById(`${product}-modal`);

            if (!modal) {
                return;
            }

            modal.classList.remove('flex');
            modal.classList.add('hidden');

            document.body.classList.remove('overflow-hidden');
        }
    </script>
</section>
