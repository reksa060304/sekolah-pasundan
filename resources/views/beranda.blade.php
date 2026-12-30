<x-layouts.app>
    <section class="mx-auto grid max-w-7xl gap-10 px-4 py-16 lg:grid-cols-[55fr_45fr] lg:py-24">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ config('sekolah.tagline') }}</p>
            <h1 class="mt-3 text-4xl font-bold leading-[1.15] tracking-tight lg:text-5xl">{{ config('sekolah.nama') }}</h1>
            <p class="mt-4 max-w-2xl leading-relaxed text-slate-600">
                Membina siswa yang berilmu, berakhlak, dan menjunjung budaya Sunda.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <x-tombol jenis="accent">Daftar SPMB 2027/2028</x-tombol>
                <x-tombol jenis="outline">Hubungi Kami</x-tombol>
            </div>
        </div>
        <div class="flex aspect-[4/3] items-center justify-center rounded-lg bg-slate-100 text-slate-500">
            Foto sekolah
        </div>
    </section>
</x-layouts.app>