<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Banjar;
use App\Models\Remaja;


class BanjarOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Banjar', '12'),
            Stat::make('Kader', 
            Banjar::all()
            ->count()
            ),
            Stat::make('Remaja',
            Remaja::all()
            ->count()
            ),        
        ];
    }
}
