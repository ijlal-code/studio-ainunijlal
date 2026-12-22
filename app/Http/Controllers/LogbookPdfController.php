<?php

namespace App\Http\Controllers;

use DOMDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Symfony\Component\Process\Exception\ProcessTimedOutException;
use Symfony\Component\Process\Process;
use ZipArchive;

class LogbookPdfController extends Controller
{
    public function __invoke(Request $request)
    {
        $request->validate(['document' => ['required', 'file', 'max:20480']]);

        if (! class_exists(ZipArchive::class) || ! class_exists(DOMDocument::class)) {
            return response()->json(['message' => 'Ekstensi PHP ZIP atau DOM belum tersedia di server.'], 503);
        }

        if (! $this->validDocument($request->file('document')->getRealPath())) {
            return response()->json(['message' => 'Dokumen Word tidak valid atau melebihi batas ukuran.'], 422);
        }

        $dir = storage_path('app/private/logbook-pdf/'.Str::uuid());
        try {
            File::ensureDirectoryExists($dir, 0700, true);
            $input = $dir.'/logbook.docx';
            $request->file('document')->move($dir, 'logbook.docx');
            $profile = $dir.'/profile';
            // URL file yang valid juga untuk folder proyek dengan spasi.
            $profileUrl = 'file://'.str_replace('%2F', '/', rawurlencode($profile));
            $process = new Process([
                config('logbook.libreoffice_binary', 'libreoffice'),
                '-env:UserInstallation='.$profileUrl,
                '--headless', '--convert-to', 'pdf:writer_pdf_Export',
                '--outdir', $dir, $input,
            ]);
            $process->setTimeout(90);
            $process->run();
            $output = $dir.'/logbook.pdf';
            if (! $process->isSuccessful() || ! is_file($output) || filesize($output) > 52428800) {
                throw new \RuntimeException('Konversi PDF tidak menghasilkan berkas yang valid.');
            }
            $pdf = file_get_contents($output);
            if ($pdf === false || ! str_starts_with($pdf, '%PDF-')) {
                throw new \RuntimeException('Hasil konversi bukan PDF yang valid.');
            }

            return response($pdf, 200, [
                'Content-Type' => 'application/pdf',
                'Cache-Control' => 'private, no-store',
                'X-Content-Type-Options' => 'nosniff',
            ]);
        } catch (ProcessTimedOutException $exception) {
            report($exception);
            return response()->json(['message' => 'Konversi PDF terlalu lama. Kurangi jumlah atau ukuran foto dan coba lagi.'], 503);
        } catch (\Throwable $exception) {
            report($exception);
            return response()->json(['message' => 'Konversi PDF belum tersedia. Pastikan LibreOffice terpasang dan dapat dijalankan oleh server.'], 503);
        } finally {
            // Dokumen berisi data pribadi; hapus DOCX, PDF, dan profil sementara.
            File::deleteDirectory($dir);
        }
    }

    private function validDocument(string $path): bool
    {
        $zip = new ZipArchive;
        if ($zip->open($path) !== true) {
            return false;
        }
        try {
            if ($zip->numFiles > 2000 || $zip->locateName('word/document.xml') === false
                || $zip->locateName('[Content_Types].xml') === false) {
                return false;
            }
            $total = 0;
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $entry = $zip->statIndex($i);
                if (! $entry || ! isset($entry['name'], $entry['size'])) {
                    return false;
                }
                $name = str_replace('\\', '/', $entry['name']);
                $total += $entry['size'];
                if ($entry['size'] > 31457280 || $total > 104857600
                    || str_starts_with($name, '/') || preg_match('~(^|/)\.\.(/|$)~', $name)
                    || preg_match('~(^|/)(vbaProject\.bin|embeddings)(/|$)~i', $name)) {
                    return false;
                }
                if (str_ends_with(strtolower($name), '.rels')) {
                    $xml = $zip->getFromIndex($i);
                    if ($xml === false || stripos($xml, '<!DOCTYPE') !== false) {
                        return false;
                    }
                    $doc = new DOMDocument;
                    $old = libxml_use_internal_errors(true);
                    try {
                        if (! $doc->loadXML($xml, LIBXML_NONET)) {
                            return false;
                        }
                        foreach ($doc->getElementsByTagNameNS('*', 'Relationship') as $rel) {
                            if (strcasecmp($rel->getAttribute('TargetMode'), 'External') === 0) {
                                return false;
                            }
                        }
                    } finally {
                        libxml_clear_errors();
                        libxml_use_internal_errors($old);
                    }
                }
            }
            return true;
        } finally {
            $zip->close();
        }
    }
}
