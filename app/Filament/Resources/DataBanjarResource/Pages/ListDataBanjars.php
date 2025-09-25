<?php

namespace App\Filament\Resources\DataBanjarResource\Pages;

use App\Filament\Resources\DataBanjarResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDataBanjars extends ListRecords
{
    protected static string $resource = DataBanjarResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
