<?php

namespace App\Filament\Widgets;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use App\Models\Bmi;


class InfoBmiOverview extends BaseWidget
{
    protected static ?int $sort = 3;
    
    protected int | string | array $columnSpan = 'full';
    public function table(Table $table): Table
    {
        return $table
            ->query(
                // auth()->user()->role !== 0 ?
                    // Surat::query()->where('banjar', auth()->user()->banjar): Surat::query()
                    Bmi::query()
            )
            ->columns([

                TextColumn::make('klasifikasi'),
                TextColumn::make('bmi'),

            ]);
    }
}
