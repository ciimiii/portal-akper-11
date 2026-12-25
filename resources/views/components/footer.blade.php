@props(['siteLinks' => []])

@php
    $defaultLinks = [
        ['label' => 'Sistem Informasi Akademik (SIAKAD)', 'href' => '#'],
        ['label' => 'Perpustakaan Digital', 'href' => '#'],
        ['label' => 'Penerimaan Mahasiswa Baru', 'href' => '#'],
        ['label' => 'Panel Admin Pelatihan', 'href' => '#'],
    ];
    $links = ! empty($siteLinks) ? $siteLinks : $defaultLinks;
@endphp

<footer class="bg-light-primary text-light-on-primary">
    <div class="mx-auto max-w-7xl px-4 py-10 lg:px-8 lg:py-12">
        <div class="grid grid-cols-1 gap-8 pb-10 border-b border-light-primary-container sm:grid-cols-2 lg:grid-cols-12">
            <div class="flex flex-col gap-3 lg:col-span-4">
                <div class="flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-md bg-accent-light text-on-accent-light">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">local_hospital</span>
                    </span>
                    <span class="font-title text-title-lg">Akper Banua Sehat</span>
                </div>
                <p class="font-body text-body-sm text-light-on-primary/85 max-w-xs">
                    Akademi Keperawatan Banua Sehat berkomitmen melahirkan tenaga perawat profesional, beretika, dan siap mengabdi bagi kesehatan masyarakat.
                </p>
            </div>

            <div class="flex flex-col gap-2 lg:col-span-2">
                <h2 class="font-label text-label-lg mb-1">Navigasi</h2>
                <a href="{{ route('home') }}" class="font-body text-body-sm text-light-on-primary/85 hover:text-light-on-primary">Beranda</a>
                <a href="{{ route('berita.index') }}" class="font-body text-body-sm text-light-on-primary/85 hover:text-light-on-primary">Berita Kampus</a>
                <a href="{{ route('pelatihan.index') }}" class="font-body text-body-sm text-light-on-primary/85 hover:text-light-on-primary">Pelatihan &amp; Sertifikasi</a>
                <a href="{{ route('program-studi') }}" class="font-body text-body-sm text-light-on-primary/85 hover:text-light-on-primary">Program Studi</a>
                <a href="{{ route('fasilitas') }}" class="font-body text-body-sm text-light-on-primary/85 hover:text-light-on-primary">Fasilitas</a>
            </div>

            <div class="flex flex-col gap-2 lg:col-span-3">
                <h2 class="font-label text-label-lg mb-1">Layanan Akademik</h2>
                @foreach ($links as $link)
                    <a href="{{ $link['href'] }}" class="font-body text-body-sm text-light-on-primary/85 hover:text-light-on-primary">{{ $link['label'] }}</a>
                @endforeach
            </div>

            <div class="flex flex-col gap-2 lg:col-span-3">
                <h2 class="font-label text-label-lg mb-1">Kontak Kampus</h2>
                <p class="font-body text-body-sm text-light-on-primary/85">Jl. Ahmad Yani Km. 14, Gambut, Banjar, Kalimantan Selatan 70652</p>
                <p class="font-body text-body-sm text-light-on-primary/85 tabular-nums">Telp: (0511) 4782-190</p>
                <p class="font-body text-body-sm text-light-on-primary/85">Email: info@banuasehat.ac.id</p>
            </div>
        </div>

        <div class="pt-6 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <p class="font-body text-body-sm text-light-on-primary/80">&copy; 2026 Akademi Keperawatan Banua Sehat. Seluruh hak cipta dilindungi.</p>
            <span class="font-label text-label-sm text-accent-light">Terakreditasi LAM-PTKes</span>
        </div>
    </div>
</footer>
