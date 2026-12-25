<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($title) ? $title.' — ' : '' }}Akademi Keperawatan Banua Sehat</title>
    <meta name="description" content="Portal resmi Akademi Keperawatan Banua Sehat: informasi kampus, program studi, fasilitas, berita, serta jadwal pelatihan dan sertifikasi keperawatan.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
    <div class="min-h-screen flex flex-col">
        @include('components.navbar', ['active' => $active ?? ''])

        <main class="flex-1">
            {{ $slot }}
        </main>

        @include('components.footer', ['siteLinks' => $siteLinks ?? []])
    </div>
</body>
</html>
