<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::view('/tools', 'tools.index')->name('tools.index');
Route::view('/tools/template-surat', 'tools.template-surat')->name('tools.template-surat');
Route::view('/tools/splitfeed', 'tools.splitfeed-ig')->name('tools.splitfeed');
Route::view('/tools/splitfeed/tiktok', 'tools.splitfeed-tt')->name('tools.splitfeed.tiktok');
Route::get('/tools/model-foto', function () {
    // Gunakan hanya koleksi yang berada di public/model-foto. Nama file yang
    // sama digunakan untuk memasangkan model dan gambar perbandingannya.
    $collections = [
        ['folder' => 'cb_polos_celana_panjang', 'label' => 'CB Polos Celana Panjang'],
    ];
    $models = [];
    foreach ($collections as $collection) {
        $base = 'model-foto/' . $collection['folder'];
        $files = glob(public_path($base . '/2_Model_Yang_Dipakai/*.jpg')) ?: [];
        sort($files, SORT_NATURAL);
        foreach ($files as $file) {
            $filename = basename($file);
            $comparison = $base . '/3_Foto_Perbandingan/' . $filename;
            $models[] = [
                'id' => pathinfo($filename, PATHINFO_FILENAME),
                'category' => $collection['folder'],
                'category_label' => $collection['label'],
                'model' => $base . '/2_Model_Yang_Dipakai/' . $filename,
                'comparison' => is_file(public_path($comparison)) ? $comparison : null,
            ];
        }
    }
    return view('tools.model-foto', compact('models', 'collections'));
})->name('tools.model-foto');
