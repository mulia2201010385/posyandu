<?php

namespace App\Filament\Widgets;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use App\Models\Surat;


class JadwalOverview extends BaseWidget
{
    protected int | string | array $columnSpan = 'full';
    public function table(Table $table): Table
    {
        return $table
            ->query(
                Surat::query()
            )
            ->columns([
                TextColumn::make('banjar'),
                TextColumn::make('tgl'),
                TextColumn::make('jam'),
                TextColumn::make('petugas'),
                IconColumn::make('is_featured')
                ->boolean(),
            ]);
    }
}
