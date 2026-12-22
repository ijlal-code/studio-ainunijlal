<?php

use App\Services\R2Catalog;
use App\Http\Controllers\LogbookPdfController;
use Illuminate\Support\Facades\Route;
use Illuminate\Pagination\LengthAwarePaginator;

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
Route::view('/tools/logbook-kkn', 'tools.logbook-kkn')->name('tools.logbook-kkn');
Route::post('/tools/logbook-kkn/pdf', LogbookPdfController::class)
    ->middleware('throttle:5,1')->name('tools.logbook-kkn.pdf');
Route::view('/tools/splitfeed', 'tools.splitfeed-ig')->name('tools.splitfeed');
Route::view('/tools/splitfeed/tiktok', 'tools.splitfeed-tt')->name('tools.splitfeed.tiktok');
Route::get('/tools/model-foto', function (R2Catalog $catalog) {
    $data = $catalog->read();
    // ID ini disembunyikan dari katalog; objek R2 tidak dihapus.
    $excluded = ['020', '022', '027', '040', '049', '050', '064', '065'];
    $visible = array_values(array_filter($data['models'], static function ($model) use ($excluded) {
        return ! ($model['category'] === 'cb_polos_celana_panjang' && in_array($model['id'], $excluded, true));
    }));
    $perPage = 10;
    $lastPage = max(1, (int) ceil(count($visible) / $perPage));
    $requested = request()->query('page', '1');
    $parsed = (is_string($requested) || is_int($requested)) ? filter_var($requested, FILTER_VALIDATE_INT) : false;
    $page = $parsed === false ? 1 : min($lastPage, max(1, $parsed));
    $models = new LengthAwarePaginator(array_slice($visible, ($page - 1) * $perPage, $perPage), count($visible), $perPage, $page, [
        'path' => route('tools.model-foto'), 'pageName' => 'page',
    ]);
    return view('tools.model-foto', ['models' => $models, 'catalogUnavailable' => $data['unavailable'], 'catalogFallback' => $data['fallback']]);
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
