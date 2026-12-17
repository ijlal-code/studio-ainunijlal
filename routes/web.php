<?php

use App\Services\R2Catalog;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::get('/tools', function (R2Catalog $catalog) {
    $data = $catalog->read();
    $first = $data['models'][0] ?? null;
    $previewUrl = $first ? ($first['comparison_url'] ?? $first['model_url']) : null;
    return view('tools.index', compact('previewUrl'));
})->name('tools.index');
Route::get('/tools/template-surat', function (R2Catalog $catalog) {
    $data = $catalog->read();
    return view('tools.template-surat', ['documents' => $data['documents'], 'catalogUnavailable' => $data['unavailable'], 'catalogFallback' => $data['fallback']]);
})->name('tools.template-surat');
Route::view('/tools/splitfeed', 'tools.splitfeed-ig')->name('tools.splitfeed');
Route::view('/tools/splitfeed/tiktok', 'tools.splitfeed-tt')->name('tools.splitfeed.tiktok');
Route::get('/tools/model-foto', function (R2Catalog $catalog) {
    $data = $catalog->read();
    return view('tools.model-foto', ['models' => $data['models'], 'collections' => $data['collections'], 'catalogUnavailable' => $data['unavailable'], 'catalogFallback' => $data['fallback']]);
})->name('tools.model-foto');
Route::get('/tools/unduh/model/{category}/{id}', function (string $category, string $id, R2Catalog $catalog) {
    $data = $catalog->read();
    abort_if($data['unavailable'], 503, 'Katalog sementara tidak tersedia.');
    foreach ($data['models'] as $model) {
        if ($model['category'] === $category && $model['id'] === $id) {
            return $catalog->download($model['model'], 'model-foto');
        }
    }
    abort(404);
})->where(['category' => '[a-z0-9_-]+', 'id' => '[A-Za-z0-9_-]+'])->name('tools.download.model');
Route::get('/tools/unduh/dokumen/{id}', function (string $id, R2Catalog $catalog) {
    $data = $catalog->read();
    abort_if($data['unavailable'], 503, 'Katalog sementara tidak tersedia.');
    foreach ($data['documents'] as $document) {
        if ($document['id'] === $id) {
            return $catalog->download($document['key'], 'template-surat');
        }
    }
    abort(404);
})->where('id', '[A-Za-z0-9_-]+')->name('tools.download.document');
