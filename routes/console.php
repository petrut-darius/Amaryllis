<?php

use App\Services\FrontEndImageService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('images:optimize', function () {
    $this->info('Optimizing front-end event images into WebP format...');
    $results = FrontEndImageService::optimizeAll();
    $this->info("Successfully optimized {$results['optimized']} images. (Failed/Skipped: {$results['failed']})");
})->purpose('Pre-generate optimized WebP versions of all front-end event images');

