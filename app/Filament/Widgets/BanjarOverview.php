<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Banjar;
use App\Models\DataBanjar;
use App\Models\Remaja;


class BanjarOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Banjar', DataBanjar::count()),
            Stat::make('Kader', 
            Banjar::count()
            ),
            Stat::make('Remaja',
            Remaja::all()
            ->count()
            ),        
        ];
    }
}
