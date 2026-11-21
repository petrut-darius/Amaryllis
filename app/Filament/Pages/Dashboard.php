<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\OptimizeImages;
use App\Filament\Widgets\SendEmailWidget;
use Filament\Pages\Dashboard as BaseDashboard;
use Override;

class Dashboard extends BaseDashboard
{
    protected static ?string $title = "Admin page - thepdi";

    #[Override]
    protected function getHeaderActions(): array
    {
        return [
            /*
            Action::make('test')
                ->label('Test')
                ->url(route('delivery'))
                ->icon('heroicon-o-plus'),
                */
        ];
    }

    #[Override]
    public function getWidgets(): array
    {
        return [
            SendEmailWidget::class,
            OptimizeImages::class,
        ];
    }
}
