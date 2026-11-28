<?php

namespace App\Observers;

use App\Models\FuneralArrangement;
use App\Services\FrontEndImageService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class FuneralArrangementObserver
{
    /**
     * Handle the FuneralArrangement "created" event.
     */
    public function created(FuneralArrangement $funeralArrangement): void
    {
        FrontEndImageService::url($funeralArrangement->images, FrontEndImageService::GRID_MAX_WIDTH);
        Cache::forget('funeralArrangements');
    }

    public function updating(FuneralArrangement $funeralArrangement): void
    {
        if ($funeralArrangement->isDirty('images')) {
            $old = $funeralArrangement->getOriginal('images') ?? [];
            $new = $funeralArrangement->images ?? [];

            $toDelete = array_diff($old, $new);

            foreach ($toDelete as $image) {
                Storage::disk('event_images')->delete($image);
                FrontEndImageService::deleteOptimized($image);
            }
        }

        Cache::forget('funeralArrangements');
    }

    /**
     * Handle the FuneralArrangement "updated" event.
     */
    public function updated(FuneralArrangement $funeralArrangement): void
    {
        FrontEndImageService::url($funeralArrangement->images, FrontEndImageService::GRID_MAX_WIDTH);
        Cache::forget('funeralArrangements');
    }

    /**
     * Handle the FuneralArrangement "deleted" event.
     */
    public function deleted(FuneralArrangement $funeralArrangement): void
    {
        if ($funeralArrangement->images) {
            foreach ($funeralArrangement->images as $image) {
                Storage::disk('event_images')->delete($image);
                FrontEndImageService::deleteOptimized($image);
            }
        }

        Cache::forget('funeralArrangements');
    }

    /**
     * Handle the FuneralArrangement "restored" event.
     */
    public function restored(FuneralArrangement $funeralArrangement): void
    {
        //
    }

    /**
     * Handle the FuneralArrangement "force deleted" event.
     */
    public function forceDeleted(FuneralArrangement $funeralArrangement): void
    {
        //
    }
}
