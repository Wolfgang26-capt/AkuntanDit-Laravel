<section class="relative overflow-hidden bg-[#0b1c2d] pb-20 pt-0 text-white sm:pb-[80px] lg:pb-[100px]">

    {{-- Background Smooth Gradient Overlay --}}
    {{-- Tinggi gradient dikurangi menjadi 80px agar transisi lebih pendek tapi tetap halus --}}
    <div class="pointer-events-none absolute inset-x-0 top-0 h-[80px] bg-gradient-to-b from-white to-[#0b1c2d]"></div>

    {{-- Content --}}
    {{-- Padding top dikurangi signifikan, disesuaikan dengan tinggi gradient (80px + margin aman) --}}
    <div class="relative z-[1] mx-auto max-w-[1200px] px-[18px] pt-[110px] sm:px-6 sm:pt-[120px] lg:pt-[130px]">

        {{-- Header --}}
        <div class="mb-[50px] max-w-[650px]">

            {{-- Section Label --}}
            <div
                class="mb-[18px] flex items-center justify-center gap-[10px] text-[0.75rem] font-bold tracking-[1.5px] text-[#60a5fa] lg:justify-start">
                <span class="block h-[2px] w-[18px] bg-[#f97316]"></span>
                UNTUK SIAPA
            </div>

            {{-- Heading --}}
            <h2
                class="text-center text-[1.8rem] font-bold leading-[1.25] text-white sm:text-[2.1rem] lg:text-left lg:text-[2.5rem]">
                Cocok Untuk Anda yang Ingin
                <br class="hidden sm:block" />
                Belajar Akuntansi & Berbisnis
            </h2>

        </div>


        {{-- Cards --}}
        <div class="mx-auto grid max-w-[500px] grid-cols-1 gap-5 lg:max-w-none lg:grid-cols-3">

            {{-- Card 1 --}}
            <div
                class="rounded-[18px] border border-white/10 bg-white/5 p-[26px_22px] transition-all duration-200 hover:-translate-y-1 hover:border-white/20 hover:bg-white/[0.08] lg:p-[32px_28px]">
                <div
                    class="mb-5 flex h-[42px] w-[42px] items-center justify-center rounded-[10px] bg-[#60a5fa]/15 text-[0.85rem] font-bold text-[#60a5fa]">
                    01
                </div>
                <h3 class="mb-3 text-[1.2rem] font-bold text-white">
                    Umum
                </h3>
                <p class="text-[0.95rem] leading-[1.65] text-white/75">
                    Untuk siapa saja yang ingin memahami dasar akuntansi dari
                    nol dengan cara yang mudah dan praktis.
                </p>
            </div>

            {{-- Card 2 --}}
            <div
                class="rounded-[18px] border border-white/10 bg-white/5 p-[26px_22px] transition-all duration-200 hover:-translate-y-1 hover:border-white/20 hover:bg-white/[0.08] lg:p-[32px_28px]">
                <div
                    class="mb-5 flex h-[42px] w-[42px] items-center justify-center rounded-[10px] bg-[#60a5fa]/15 text-[0.85rem] font-bold text-[#60a5fa]">
                    02
                </div>
                <h3 class="mb-3 text-[1.2rem] font-bold text-white">
                    SMA / SMK
                </h3>
                <p class="text-[0.95rem] leading-[1.65] text-white/75">
                    Cocok untuk pelajar yang ingin memperkuat pemahaman
                    akuntansi di sekolah maupun persiapan ujian.
                </p>
            </div>

            {{-- Card 3 --}}
            <div
                class="rounded-[18px] border border-white/10 bg-white/5 p-[26px_22px] transition-all duration-200 hover:-translate-y-1 hover:border-white/20 hover:bg-white/[0.08] lg:p-[32px_28px]">
                <div
                    class="mb-5 flex h-[42px] w-[42px] items-center justify-center rounded-[10px] bg-[#60a5fa]/15 text-[0.85rem] font-bold text-[#60a5fa]">
                    03
                </div>
                <h3 class="mb-3 text-[1.2rem] font-bold text-white">
                    UMKM
                </h3>
                <p class="text-[0.95rem] leading-[1.65] text-white/75">
                    Untuk pemilik usaha yang ingin mengelola keuangan bisnis
                    dengan lebih rapi dan terstruktur.
                </p>
            </div>

        </div>

    </div>

</section>
