<?php

namespace App\Filament\Resources\RemajaHasilResource\Pages;

use App\Filament\Resources\RemajaHasilResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRemajaHasils extends ListRecords
{
    protected static string $resource = RemajaHasilResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
