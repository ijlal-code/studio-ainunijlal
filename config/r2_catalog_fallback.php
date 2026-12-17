<?php

// Indeks darurat sesuai arsip up3. Bukan salinan gambar atau dokumen.
// Manifest R2 tetap diprioritaskan. Saat manifest berubah, perbarui fallback ini juga.
$folder = 'cb_polos_celana_panjang';
$prefix = 'model-foto/' . $folder . '/';
$models = [];
for ($i = 1; $i <= 73; $i++) {
    $id = sprintf('%03d', $i);
    $models[] = [
        'id' => $id,
        'category' => $folder,
        'model' => $prefix . '2_Model_Yang_Dipakai/' . $id . '.jpg',
        'comparison' => $prefix . '3_Foto_Perbandingan/' . $id . '.jpg',
    ];
}
$items = [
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
$documents = [];
foreach ($items as [$id, $title, $description, $file]) {
    $documents[] = compact('id', 'title', 'description') + ['key' => 'template-surat/' . $file];
}
return [
    'version' => 1,
    'collections' => [['folder' => $folder, 'label' => 'CB Polos Celana Panjang']],
    'models' => $models,
    'documents' => $documents,
];
