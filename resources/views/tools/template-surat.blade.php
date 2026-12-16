<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="description" content="Unduh template dokumen KKN Manyamba dalam format Word."><title>Template Surat | Ainun Ijlal Studio</title><link rel="icon" href="{{ asset('favicon.png') }}"><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,500;0,600;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"><link rel="stylesheet" href="{{ asset('css/terracotta.css') }}"><script src="{{ asset('js/studio-general.js') }}" defer></script></head><body>
@include('partials.studio-header')
<main class="container"><a class="breadcrumb" href="{{ route('tools.index') }}">Semua tools</a><header class="page-hero reveal"><span class="eyebrow pill">DOKUMEN SIAP EDIT / WORD</span><h1>Surat lebih rapi, <em>siap disesuaikan.</em></h1><p>Kumpulan template surat dan dokumen kegiatan KKN Manyamba. Unduh file Word yang dibutuhkan, lalu sesuaikan isinya sebelum digunakan.</p></header>
@php
$documents = [
 ['00', 'Panduan Pemakaian', 'Petunjuk penggunaan template; tidak perlu dicetak.', '00-panduan-pemakaian.docx'],
 ['01', 'Surat Umum', 'Kerangka dasar untuk berbagai keperluan surat.', '01-surat-umum.docx'],
 ['02', 'Undangan Seminar Program Kerja', 'Template undangan untuk seminar program kerja.', '02-undangan-seminar-program-kerja.docx'],
 ['03', 'Undangan Rapat Koordinasi', 'Template undangan untuk rapat koordinasi.', '03-undangan-rapat-koordinasi.docx'],
 ['04', 'Permohonan Izin atau Pinjaman Tempat', 'Template permohonan izin dan penggunaan tempat.', '04-surat-permohonan-izin-pinjaman-tempat.docx'],
 ['05', 'Permohonan Narasumber atau Pendampingan', 'Template permohonan narasumber atau pendampingan.', '05-surat-permohonan-narasumber-pendampingan.docx'],
 ['06', 'Berita Acara Kegiatan', 'Dokumen pencatatan pelaksanaan kegiatan.', '06-berita-acara-kegiatan.docx'],
 ['07', 'Daftar Hadir Kegiatan', 'Lembar daftar hadir dengan 15 baris peserta.', '07-daftar-hadir-kegiatan.docx'],
 ['08', 'Tanda Terima Berkas', 'Dokumen untuk mencatat penerimaan berkas.', '08-tanda-terima-berkas.docx'],
];
@endphp
<div class="surat-grid">
@foreach ($documents as [$number, $name, $description, $file])
<article class="surat-card reveal"><span class="kicker">{{ $number }} / FILE WORD</span><h2>{{ $name }}</h2><p>{{ $description }}</p>@if (is_file(public_path('template-surat/' . $file)))<a class="button ghost" href="{{ asset('template-surat/' . $file) }}" download>Unduh file Word</a>@else<span class="card-soon">File belum tersedia</span>@endif</article>
@endforeach
</div><p class="surat-note">Template memuat identitas dan konteks KKN Manyamba. Salin file, ganti bagian bertanda kurung siku, dan periksa kembali identitas, nomor surat, serta izin penggunaan sebelum diterbitkan atau dibagikan.</p></main>@include('partials.studio-footer')</body></html>
