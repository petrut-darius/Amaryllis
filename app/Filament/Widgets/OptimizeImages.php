<?php

namespace App\Filament\Widgets;

use App\Services\FrontEndImageService;
use Filament\Actions\Action;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Notifications\Notification;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Widgets\Widget;

class OptimizeImages extends Widget implements HasActions, HasSchemas
{
    use InteractsWithActions, InteractsWithSchemas;

    protected string $view = 'filament.widgets.optimize-images';

    public function optimizeAction(): Action
    {
        return Action::make("optimize")// optimizeAction -> optimze
                        ->label("Optimize Images")
                        ->requiresConfirmation()
                        ->color("danger")
                        ->action(function(FrontEndImageService $imageService) {
                            $imageService->optimizeAll();

                            Notification::make()
                                ->title("Image optimization started")
                                ->success()
                                ->send();
                        });
    }
}
