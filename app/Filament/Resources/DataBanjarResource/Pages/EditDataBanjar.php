<?php

namespace App\Filament\Resources\DataBanjarResource\Pages;

use App\Filament\Resources\DataBanjarResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDataBanjar extends EditRecord
{
    protected static string $resource = DataBanjarResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
