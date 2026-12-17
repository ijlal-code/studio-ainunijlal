<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

/** Katalog publik yang indeks dan berkasnya tersimpan di Cloudflare R2. */
class R2Catalog
{
    private function baseUrl(): string
    {
        $base = rtrim((string) config('r2_catalog.public_url'), '/');
        $parts = parse_url($base);
        if (! is_array($parts) || ($parts['scheme'] ?? '') !== 'https' || empty($parts['host'])
            || isset($parts['user']) || isset($parts['pass']) || isset($parts['query']) || isset($parts['fragment'])
            || ! in_array($parts['path'] ?? '', ['', '/'], true)) {
            throw new RuntimeException('R2_PUBLIC_URL harus berupa origin HTTPS publik.');
        }
        return $base;
    }

    /** Hanya membentuk URL dari object key relatif; URL luar tidak diterima. */
    public function objectUrl(?string $key, string $prefix): ?string
    {
        if (! is_string($key) || ! str_starts_with($key, $prefix . '/')
            || ! preg_match('~^[A-Za-z0-9_./-]+$~D', $key)
            || str_contains($key, '..') || str_contains($key, '//')) {
            return null;
        }
        return $this->baseUrl() . '/' . implode('/', array_map('rawurlencode', explode('/', $key)));
    }

    /** @return array{collections: array, models: array, documents: array, unavailable: bool} */
    public function read(): array
    {
        $empty = ['collections' => [], 'models' => [], 'documents' => [], 'unavailable' => true];
        try {
            $base = $this->baseUrl();
            $data = Cache::store('file')->remember('r2-catalog-v1-' . hash('sha256', $base),
                (int) config('r2_catalog.cache_seconds', 300), function () use ($base) {
                    $response = Http::acceptJson()->connectTimeout(3)->timeout(10)
                        ->withOptions(['allow_redirects' => false])
                        ->get($base . '/catalog/manifest.json');
                    if (! $response->successful()) {
                        throw new RuntimeException('Manifest R2 tidak dapat dibaca.');
                    }
                    $data = $response->json();
                    if (! is_array($data) || ($data['version'] ?? null) !== 1
                        || ! is_array($data['collections'] ?? null) || ! is_array($data['models'] ?? null)
                        || ! is_array($data['documents'] ?? null)) {
                        throw new RuntimeException('Format manifest R2 tidak valid.');
                    }
                    return $data;
                });
            $collections = [];
            foreach ($data['collections'] as $collection) {
                if (is_array($collection) && is_string($collection['folder'] ?? null)
                    && preg_match('/^[a-z0-9_-]+$/D', $collection['folder'])
                    && is_string($collection['label'] ?? null)) {
                    $collections[$collection['folder']] = ['folder' => $collection['folder'], 'label' => $collection['label']];
                }
            }
            $models = [];
            foreach ($data['models'] as $model) {
                if (! is_array($model) || ! is_string($model['id'] ?? null)
                    || ! preg_match('/^[A-Za-z0-9_-]+$/D', $model['id'])
                    || ! is_string($model['category'] ?? null) || ! isset($collections[$model['category']])
                    || ! is_string($model['model'] ?? null)) {
                    continue;
                }
                $url = $this->objectUrl($model['model'], 'model-foto');
                $comparison = is_string($model['comparison'] ?? null) ? $model['comparison'] : null;
                $comparisonUrl = $this->objectUrl($comparison, 'model-foto');
                if (! $url || ! preg_match('/\.(jpg|jpeg|png|webp)$/iD', $model['model'])) {
                    continue;
                }
                $models[] = ['id' => $model['id'], 'category' => $model['category'],
                    'category_label' => $collections[$model['category']]['label'], 'model' => $model['model'],
                    'model_url' => $url, 'comparison' => $comparisonUrl ? $comparison : null,
                    'comparison_url' => $comparisonUrl];
            }
            $documents = [];
            foreach ($data['documents'] as $document) {
                if (! is_array($document) || ! is_string($document['id'] ?? null)
                    || ! preg_match('/^[A-Za-z0-9_-]+$/D', $document['id'])
                    || ! is_string($document['title'] ?? null) || ! is_string($document['description'] ?? null)
                    || ! is_string($document['key'] ?? null) || ! preg_match('/\.docx$/iD', $document['key'])
                    || ! $this->objectUrl($document['key'], 'template-surat')) {
                    continue;
                }
                $documents[] = $document;
            }
            return ['collections' => array_values($collections), 'models' => $models,
                'documents' => $documents, 'unavailable' => false];
        } catch (Throwable $e) {
            Log::warning('Katalog R2 gagal dimuat.', ['exception_type' => get_class($e)]);
            return $empty;
        }
    }

    /** Proxy unduhan agar browser menghormati nama file lintas domain. */
    public function download(string $key, string $prefix)
    {
        $url = $this->objectUrl($key, $prefix);
        abort_unless($url, 404);
        try {
            $upstream = Http::connectTimeout(5)->timeout(60)
                ->withOptions(['stream' => true, 'allow_redirects' => false])->get($url);
            if (! $upstream->successful()) {
                abort($upstream->status() === 404 ? 404 : 503, 'Berkas sementara tidak tersedia.');
            }
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            abort(503, 'Berkas sementara tidak tersedia.');
        }
        $body = $upstream->toPsrResponse()->getBody();
        $type = $prefix === 'template-surat'
            ? 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
            : match (strtolower(pathinfo($key, PATHINFO_EXTENSION))) {
                'png' => 'image/png', 'webp' => 'image/webp', default => 'image/jpeg',
            };
        return response()->streamDownload(function () use ($body) {
            while (! $body->eof()) {
                echo $body->read(65536);
            }
        }, basename($key), ['Content-Type' => $type, 'X-Content-Type-Options' => 'nosniff']);
    }
}
