<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Unduh template dokumen KKN Manyamba dalam format Word.">
    <title>Template Surat | Ainun Ijlal Studio</title>
    <link rel="icon" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/studio-green-v2.css') }}">
    <link rel="stylesheet" href="{{ asset('css/studio-motion-v1.css') }}">
    <script src="{{ asset('js/studio-general-v3.js') }}" defer></script>
</head>

<body>
    @include('partials.studio-header')
    <main class="container"><a class="breadcrumb" href="{{ route('tools.index') }}">Semua tools</a>
        <header class="page-hero reveal"><span class="eyebrow pill">DOKUMEN SIAP EDIT / WORD</span>
            <h1>Surat lebih rapi, <em>siap disesuaikan.</em></h1>
            <p>Kumpulan template surat dan dokumen kegiatan KKN Manyamba. Unduh file Word yang dibutuhkan, lalu
                sesuaikan isinya sebelum digunakan.</p>
        </header>
    <img class="page-banner reveal" src="{{ asset('banner/09-template-surat.webp') }}" alt="" width="1200" height="675" loading="lazy" decoding="async">

        @if ($catalogFallback)
            <p class="notice catalog-warning" role="status">Katalog cadangan sedang digunakan. Foto dan dokumen tetap
                diambil dari Cloudflare; perubahan katalog terbaru mungkin belum tampil.</p>
        @endif
        @if ($catalogUnavailable)
            <p class="notice catalog-error" role="status">Katalog sementara tidak tersedia. Silakan coba lagi nanti.
            </p>
        @endif
        <div class="surat-grid">
            @forelse ($documents as $document)
                <article class="surat-card reveal"><span class="kicker">{{ $document['id'] }} / FILE WORD</span>
                    <h2>{{ $document['title'] }}</h2>
                    <p>{{ $document['description'] }}</p><a class="button ghost"
                        href="{{ route('tools.download.document', $document['id']) }}">Unduh file Word</a>
                </article>
            @empty
                <p class="notice">
                    {{ $catalogUnavailable ? 'Data dokumen belum dapat dimuat.' : 'Belum ada dokumen dalam katalog.' }}
                </p>
            @endforelse
        </div>
        <p class="surat-note">Template memuat identitas dan konteks KKN Manyamba. Salin file, ganti bagian bertanda
            kurung siku, dan periksa kembali identitas, nomor surat, serta izin penggunaan sebelum diterbitkan atau
            dibagikan.</p>
    </main>@include('partials.studio-footer')
</body>

</html>
