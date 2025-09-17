<?php

namespace App\Filament\Resources\BanjarResource\Pages;

use App\Filament\Resources\BanjarResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBanjars extends ListRecords
{
    protected static string $resource = BanjarResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
            ->label('+ Tambah Banjar'),
        ];
    }
}
