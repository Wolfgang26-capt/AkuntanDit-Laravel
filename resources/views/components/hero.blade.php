<section
    class="relative overflow-hidden bg-gradient-to-b from-[#0b1c2d] to-[#0f2942] pb-0 pt-[15px] text-white sm:pt-[25px] lg:pt-[40px]">

    {{-- Bottom Gradient Overlay --}}
    <div
        class="pointer-events-none absolute bottom-0 left-0 z-[1] h-[180px] w-full bg-gradient-to-b from-transparent via-white/25 to-white">
    </div>


    {{-- Hero Content --}}
    <div
        class="relative z-[2] mx-auto grid max-w-[1200px] grid-cols-1 items-center gap-[50px] px-[18px] pb-[60px] sm:px-6 sm:pb-[70px] lg:grid-cols-2 lg:gap-[60px] lg:pb-[80px]">

        {{-- Kiri - Konten --}}
        <div class="text-center lg:text-left">

            <h1 class="mb-6 text-[1.9rem] font-bold leading-[1.25] sm:text-[2.2rem] lg:text-[2.75rem]">
                Kami Hadirkan Solusi Akuntansi
                <br class="hidden sm:block" />
                untuk Belajar dan Berbisnis.
            </h1>

            <p class="mx-auto mb-9 max-w-[520px] text-[1rem] leading-[1.7] text-white/80 lg:mx-0 lg:text-[1.1rem]">
                Kursus akuntansi ramah pemula untuk membantu Anda belajar dari
                dasar, serta template pembukuan siap pakai untuk mengelola
                keuangan bisnis dengan lebih praktis.
            </p>


            {{-- Buttons --}}
            <div class="flex flex-col justify-center gap-4 sm:flex-row lg:justify-start">

                <a href="#programs"
                    class="rounded-full bg-[#64748b] px-[26px] py-[13px] text-center text-[0.95rem] font-semibold text-white transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#94a3b8]">
                    Pilih Program
                </a>

                <a href="https://wa.me/6289617967899?text={{ urlencode('Halo AkuntanDit, saya mau konsultasi program/produk mana yang cocok untuk kebutuhan saya.') }}"
                    target="_blank" rel="noopener noreferrer"
                    class="rounded-full border-[1.5px] border-white/40 bg-transparent px-[26px] py-[13px] text-center text-[0.95rem] font-semibold text-white transition-all duration-200 hover:border-white hover:bg-white/5">
                    Tanya / Konsultasi (WA)
                </a>

            </div>

        </div>


        {{-- Kanan - Gambar Mockup --}}
        <div class="order-first flex items-center justify-center lg:order-none">

            <img src="{{ asset('images/financial-report.png') }}" alt="Financial Report Mockup"
                class="w-full max-w-[480px] rounded-2xl shadow-[0_25px_50px_rgba(0,0,0,0.45)]" />

        </div>

    </div>


    {{-- Mengapa Memilih Kami + Features --}}
    <div class="relative z-[3] px-[18px] sm:px-6">

        <div class="relative mx-auto max-w-[1000px]">

            {{-- White Feature Box --}}
            <div
                class="grid overflow-visible rounded-[18px] border border-[#e2e8f0] bg-white shadow-[0_12px_35px_rgba(0,0,0,0.14)] lg:grid-cols-3">

                {{-- Feature 1 --}}
                <div
                    class="rounded-t-[18px] border-b border-[#e5e7eb] bg-white px-5 pb-6 pt-10 text-center transition-all duration-200 hover:-translate-y-1 hover:bg-[#f8fafc] lg:rounded-l-[18px] lg:rounded-tr-none lg:border-b-0 lg:border-r lg:px-[30px] lg:py-7">
                    <h3 class="mb-2 text-[1rem] font-bold text-[#0b1c2d]">
                        Harga Terjangkau
                    </h3>

                    <p class="text-[0.88rem] leading-[1.6] text-[#64748b]">
                        Belajar dan mendapatkan kebutuhan akuntansi dengan harga
                        yang ramah di kantong.
                    </p>
                </div>


                {{-- Feature 2 --}}
                <div
                    class="border-b border-[#e5e7eb] bg-white px-5 pb-6 pt-10 text-center transition-all duration-200 hover:-translate-y-1 hover:bg-[#f8fafc] lg:border-b-0 lg:border-r lg:px-[30px] lg:py-7">
                    <h3 class="mb-2 text-[1rem] font-bold text-[#0b1c2d]">
                        Materi Ramah Pemula
                    </h3>

                    <p class="text-[0.88rem] leading-[1.6] text-[#64748b]">
                        Materi disusun secara bertahap agar lebih mudah dipahami,
                        bahkan dari dasar.
                    </p>
                </div>


                {{-- Feature 3 --}}
                <div
                    class="rounded-b-[18px] bg-white px-5 pb-6 pt-10 text-center transition-all duration-200 hover:-translate-y-1 hover:bg-[#f8fafc] lg:rounded-bl-none lg:rounded-r-[18px] lg:px-[30px] lg:py-7">
                    <h3 class="mb-2 text-[1rem] font-bold text-[#0b1c2d]">
                        Template Siap Digunakan
                    </h3>

                    <p class="text-[0.88rem] leading-[1.6] text-[#64748b]">
                        Template pembukuan praktis yang dapat langsung digunakan
                        untuk kebutuhan Anda.
                    </p>
                </div>

            </div>


            {{-- Badge: Mengapa Memilih Kami --}}
            <div
                class="absolute left-1/2 top-0 z-[10] -translate-x-1/2 -translate-y-1/2 whitespace-nowrap rounded-full bg-[#f97316] px-6 py-2 text-[0.75rem] font-bold tracking-[1px] text-white shadow-md sm:px-7 sm:py-[9px] sm:text-[0.8rem]">
                MENGAPA MEMILIH KAMI?
            </div>

        </div>

    </div>

</section>
