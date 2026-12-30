<x-layouts.app>
    <section class="relative bg-primary bg-cover bg-center"
             style="background-image: url('{{ asset('images/sekolah.jpg') }}')">
        <div class="absolute inset-0 bg-primary/75"></div>

        <div class="muncul relative mx-auto max-w-7xl px-4 py-24 text-white lg:py-36">
            <p class="text-sm font-semibold">{{ config('sekolah.tagline') }}</p>
            <h1 class="mt-3 max-w-2xl text-4xl font-bold leading-[1.15] tracking-tight lg:text-5xl">
                {{ config('sekolah.nama') }}
            </h1>
            <p class="mt-4 max-w-xl leading-relaxed text-slate-200">
                Membina siswa yang berilmu, berakhlak, dan menjunjung budaya Sunda.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <x-tombol jenis="accent">Daftar SPMB 2027/2028</x-tombol>
                <x-tombol jenis="outline" class="text-white hover:text-primary">Hubungi Kami</x-tombol>
            </div>
        </div>
    </section>
</x-layouts.app>