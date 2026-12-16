<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () { return view('welcome'); })->name('home');
Route::view('/tools', 'tools.index')->name('tools.index');
Route::view('/tools/splitfeed', 'tools.splitfeed')->name('tools.splitfeed');
Route::get('/tools/model-foto', function () {
    $base = public_path('model-foto');
    $models = [];
    foreach (glob($base . '/2_Model_Yang_Dipakai/*.jpg') ?: [] as $file) {
        $name = basename($file);
        $comparison = 'model-foto/3_Foto_Perbandingan/' . $name;
        $models[] = [
            'id' => pathinfo($name, PATHINFO_FILENAME),
            'group' => 'contoh',
            'model' => 'model-foto/2_Model_Yang_Dipakai/' . $name,
            'preview' => is_file(public_path($comparison)) ? $comparison : null,
        ];
    }
    foreach (glob($base . '/4_Model_Belum_Dipakai/*.jpg') ?: [] as $file) {
        $name = basename($file);
        $models[] = [
            'id' => pathinfo($name, PATHINFO_FILENAME),
            'group' => 'baru',
            'model' => 'model-foto/4_Model_Belum_Dipakai/' . $name,
            'preview' => null,
        ];
    }
    return view('tools.model-foto', compact('models'));
})->name('tools.model-foto');
