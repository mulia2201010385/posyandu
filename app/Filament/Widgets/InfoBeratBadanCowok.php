<?php

namespace App\Filament\Widgets;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use App\Models\BbCowok;


class InfoBeratBadanCowok extends BaseWidget
{
    protected static ?int $sort = 5;

    
    // protected int | string | array $columnSpan = 'full';
    public function table(Table $table): Table
    {
        return $table
            ->query(
                // auth()->user()->role !== 0 ?
                    // Surat::query()->where('banjar', auth()->user()->banjar): Surat::query()
                    BbCowok::query()
            )
            ->columns([
                TextColumn::make('tinggi'),
                TextColumn::make('besar'),
                TextColumn::make('sedang'),
                TextColumn::make('kecil'),

            ]);
    }
}
