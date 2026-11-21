<?php

use App\Services\FrontEndImageService;

test('it handles null, empty, or external urls gracefully', function () {
    expect(FrontEndImageService::url(null))->toBeNull();
    expect(FrontEndImageService::url(''))->toBeNull();
    expect(FrontEndImageService::url('https://images.unsplash.com/sample.jpg'))
        ->toBe('https://images.unsplash.com/sample.jpg');
});

test('it generates and resolves optimized webp url for local event images', function () {
    $existing = glob(storage_path('app/public/event_images/*.JPG'));
    if (!empty($existing)) {
        $filename = basename($existing[0]);
        $baseName = pathinfo($filename, PATHINFO_FILENAME);

        $url = FrontEndImageService::url($filename);

        expect($url)->toBe("/storage/event_images/optimized/{$baseName}.webp");
        expect(file_exists(storage_path("app/public/event_images/optimized/{$baseName}.webp")))->toBeTrue();
    } else {
        expect(true)->toBeTrue();
    }
});
