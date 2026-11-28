<?php

namespace App\Http\Resources;

use App\Services\FrontEndImageService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FuneralArrangementResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this['id'],
            'name' => $this['name'],
            'description' => $this['description'],
            'color' => $this['color'],
            'images' => FrontEndImageService::url($this['images'], FrontEndImageService::GRID_MAX_WIDTH),
            'occasion' => $this['occasion'] ? $this['occasion'] : null,
        ];
    }
}
