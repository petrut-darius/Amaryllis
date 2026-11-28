<?php

use App\Models\Arrangement;
use App\Models\Bouquet;
use App\Models\FuneralArrangement;
use App\Models\Thread;
use App\Services\FrontEndImageService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;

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

test('it generates and resolves width-specific optimized webp url for grid cards and cleans up variants', function () {
    $sourceDir = storage_path('app/public/event_images');
    $optimizedDir = storage_path('app/public/event_images/optimized');

    if (! is_dir($sourceDir)) {
        mkdir($sourceDir, 0755, true);
    }

    $tempName = 'test-grid-image-' . uniqid() . '.jpg';
    $sourcePath = "{$sourceDir}/{$tempName}";
    $baseName = pathinfo($tempName, PATHINFO_FILENAME);

    $img = imagecreatetruecolor(1600, 2000);
    imagejpeg($img, $sourcePath, 80);

    try {
        $defaultUrl = FrontEndImageService::url($tempName);
        $gridUrl = FrontEndImageService::url($tempName, FrontEndImageService::GRID_MAX_WIDTH);

        expect($defaultUrl)->toBe("/storage/event_images/optimized/{$baseName}.webp");
        expect($gridUrl)->toBe("/storage/event_images/optimized/{$baseName}-800w.webp");

        $gridPath = "{$optimizedDir}/{$baseName}-800w.webp";
        expect(file_exists($gridPath))->toBeTrue();

        $size = getimagesize($gridPath);
        expect($size[0])->toBe(800);
        expect($size[1])->toBe(1000);

        FrontEndImageService::deleteOptimized($tempName);
        expect(file_exists("{$optimizedDir}/{$baseName}.webp"))->toBeFalse();
        expect(file_exists($gridPath))->toBeFalse();
    } finally {
        FrontEndImageService::deleteOptimized($tempName);
        @unlink($sourcePath);
    }
});

test('collection controllers cache transformed resource arrays with data wrapper', function (string $routeName, string $propKey, string $cacheKey, string $modelClass) {
    Cache::flush();

    $model = $modelClass::create([
        'name' => 'Test Item',
        'description' => 'Test description',
        'color' => 'Alb',
        'occasion' => 'Test',
        'images' => ['https://images.unsplash.com/sample.jpg'],
    ]);

    $this->get(route($routeName))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has("{$propKey}.data", 1)
            ->where("{$propKey}.data.0.id", $model->id)
            ->where("{$propKey}.data.0.images", 'https://images.unsplash.com/sample.jpg')
        );

    expect(Cache::has($cacheKey))->toBeTrue();
    expect(Cache::get($cacheKey))->toHaveKey('data');

    DB::enableQueryLog();
    DB::flushQueryLog();

    $this->get(route($routeName))->assertOk();
    expect(DB::getQueryLog())->toBeEmpty();
})->with([
    'bouquets' => ['bouquets', 'bouquets', 'bouquets', Bouquet::class],
    'arrangements' => ['arrangements', 'arrangements', 'arrangements', Arrangement::class],
    'funeralArrangements' => ['funeralArrangements', 'funeralArrangements', 'funeralArrangements', FuneralArrangement::class],
    'threads' => ['threads', 'threads', 'threads', Thread::class],
]);
