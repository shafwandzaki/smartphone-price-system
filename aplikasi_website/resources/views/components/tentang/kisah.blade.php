<section class="bg-[#080f1e] py-16">
    <div class="mx-auto max-w-5xl px-6">
        <div class="grid items-center gap-10 md:grid-cols-12">
            <!-- Kolom Kiri: Placeholder Gambar / Ilustrasi -->
            <div class="md:col-span-5">
                <div class="aspect-square w-full overflow-hidden rounded-2xl border border-slate-800/80 bg-slate-200/90 shadow-xl">
                    {{-- Ganti dengan tag <img> jika sudah memiliki foto/ilustrasi tim --}}
                    {{-- <img src="{{ asset('images/kisah-kami.jpg') }}" alt="Kisah Kami" class="h-full w-full object-cover"> --}}
                </div>
            </div>

            <!-- Kolom Kanan: Narasi Kisah Kami -->
            <div class="md:col-span-7">
                <span class="inline-block rounded-md border border-sky-500/30 bg-sky-500/10 px-3 py-1 text-[11px] font-semibold tracking-wider text-sky-400 uppercase">
                    Kisah Kami
                </span>

                <h2 class="mt-4 text-2xl font-bold text-white sm:text-3xl">
                    Lahir dari Obrolan Santai di Kelas
                </h2>

                <div class="mt-4 space-y-4 text-xs leading-relaxed text-slate-400 sm:text-sm">
                    <p>
                        Bermula dari pengalaman kesulitan menentukan harga wajar saat menjual smartphone bekas secara online—antara takut kemurahan atau justru tak kunjung laku karena kemahalan. Tim kami yang terdiri dari praktisi data science dan antusias teknologi gadget berinisiatif merancang algoritma prediktif cerdas yang menggabungkan analitik harga pasar dengan inspeksi visual digital.
                    </p>
                    <p>
                        Melalui kolaborasi riset pemodelan mesin dan pengolahan citra komputer, lahirlah sistem evaluasi objektif yang membantu penjual maupun pembeli mendapatkan acuan harga yang adil dalam hitungan detik.
                    </p>
                </div>

                <div class="mt-6 flex flex-wrap items-center gap-6 border-t border-slate-800/80 pt-5 text-xs font-medium text-slate-300">
                    <div class="flex items-center gap-2">
                        <svg class="h-4 w-4 text-sky-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Bebas Bias Subjektif</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="h-4 w-4 text-sky-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Berbasis Fakta Empiris</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>