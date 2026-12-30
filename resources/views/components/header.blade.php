@php $menu = ['Beranda', 'Profil', 'Ekstrakurikuler', 'Artikel', 'Login Pendaftar']; @endphp

<div class="bg-primary px-4 py-2 text-center text-xs text-white">
    SPMB Tahun Ajaran 2027/2028 sudah dibuka
</div>
<header class="border-b border-slate-200">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-4">
        <a href="/" class="font-bold text-primary">{{ config('sekolah.nama') }}</a>

        <nav class="hidden gap-6 text-sm lg:flex">
            @foreach ($menu as $item)
                <a href="#" class="hover:text-accent">{{ $item }}</a>
            @endforeach
        </nav>

        <x-tombol jenis="accent" class="hidden lg:inline-block">Daftar Sekarang</x-tombol>

        <details class="lg:hidden">
            <summary class="list-none" aria-label="Menu"><x-lucide-menu class="h-6 w-6" /></summary>
            <nav class="absolute inset-x-0 z-10 mt-4 flex flex-col gap-3 border-b border-slate-200 bg-white p-4">
                @foreach ($menu as $item)
                    <a href="#">{{ $item }}</a>
                @endforeach
                <<div class="hidden lg:block">
                    <x-tombol jenis="accent">Daftar Sekarang</x-tombol>
                </div>
            </nav>
        </details>
    </div>
</header>