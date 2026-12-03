<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('personel:privatize-documents', function () {
    $public = \Illuminate\Support\Facades\Storage::disk('public');
    $private = \Illuminate\Support\Facades\Storage::disk('local');

    $move = function (string $path) use ($public, $private) {
        if (! $public->exists($path)) {
            return;
        }

        $source = $public->path($path);
        if ($private->exists($path) && hash_file('sha256', $source) !== hash_file('sha256', $private->path($path))) {
            throw new RuntimeException("Isi dokumen berbeda pada disk privat: {$path}");
        }

        if (! $private->exists($path)) {
            $stream = $public->readStream($path);
            if (! is_resource($stream)) {
                throw new RuntimeException("Dokumen tidak bisa dibaca: {$path}");
            }

            try {
                if (! $private->put($path, $stream)) {
                    throw new RuntimeException("Dokumen tidak bisa disalin: {$path}");
                }
            } finally {
                fclose($stream);
            }
        }

        if (hash_file('sha256', $source) !== hash_file('sha256', $private->path($path)) || ! $public->delete($path)) {
            throw new RuntimeException("Tidak bisa memverifikasi dan memindahkan: {$path}");
        }
    };

    foreach (['qr_registrations/documents', 'personel_documents'] as $directory) {
        foreach ($public->allFiles($directory) as $path) {
            $move($path);
        }
    }

    foreach (\App\Models\PersonelDocument::select(['id', 'file_path'])->lazyById() as $document) {
        $move($document->file_path);
    }

    $columns = array_keys(\App\Models\Personel::LEGACY_DOCUMENT_COLUMNS);
    foreach (\App\Models\Personel::select(['id', ...$columns])->lazyById() as $personel) {
        foreach ($columns as $column) {
            if (filled($personel->{$column})) {
                $move($personel->{$column});
            }
        }
    }

    $this->info('Pemindahan dokumen personel ke penyimpanan privat selesai.');
})->purpose('Pindahkan dokumen personel lama dari disk public ke disk local');
