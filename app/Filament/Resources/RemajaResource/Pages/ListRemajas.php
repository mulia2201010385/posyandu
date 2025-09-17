<?php

namespace App\Filament\Resources\RemajaResource\Pages;

use App\Filament\Resources\RemajaResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRemajas extends ListRecords
{
    protected static string $resource = RemajaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
            ->label('+ Tambah Remaja'),
        ];
    }
}
