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
    protected static ?int $sort = 2;
    // protected int | string | array $columnSpan = 'full';
    public function table(Table $table): Table
    {
        return $table
            ->query(
                auth()->user()->role == 1 ?
                    Surat::query()->where('banjar', auth()->user()->banjar): Surat::query()
            )
            ->columns([
                TextColumn::make('banjar'),
                TextColumn::make('tgl'),
                TextColumn::make('waktu'),
                TextColumn::make('petugas'),
                TextColumn::make('keterangan'),
                IconColumn::make('is_featured')
                ->boolean(),



            ]);
    }
}
