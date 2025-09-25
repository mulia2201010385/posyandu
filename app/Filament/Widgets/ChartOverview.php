<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class ChartOverview extends ChartWidget
{
        // Middleware untuk terlihat hanya oleh role 1 dan 3
    public static function canView(): bool
    {
        return auth()->check() && in_array(auth()->user()->role, [1, 3]);
    }
    protected static ?string $heading = 'Chart';



    protected function getData(): array
    {
        return [
            //
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
