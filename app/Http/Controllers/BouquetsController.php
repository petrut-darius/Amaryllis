<?php

namespace App\Http\Controllers;

use App\Http\Resources\BouquetResource;
use App\Models\Bouquet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;

class BouquetsController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $bouquets = Cache::remember('bouquets', 600, function () {
            return [
                'data' => BouquetResource::collection(Bouquet::all())->resolve(),
            ];
        });

        return Inertia::render('Bouquets', [
            'bouquets' => $bouquets,
        ]);
    }
}
