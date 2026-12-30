<footer class="bg-primary text-sm text-white">
    <div class="mx-auto max-w-7xl space-y-2 px-4 py-10">
        <p class="text-lg font-semibold">{{ config('sekolah.nama') }}</p>
        <p>{{ config('sekolah.alamat') }}</p>
        <p>{{ config('sekolah.email') }}</p>
        <a href="https://wa.me/{{ config('sekolah.wa') }}" class="underline">WhatsApp Admin</a>
    </div>
</footer>