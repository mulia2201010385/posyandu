<?php

namespace App\Filament\Resources\RemajaHasilResource\Pages;

use App\Filament\Resources\RemajaHasilResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRemajaHasil extends EditRecord
{
    protected static string $resource = RemajaHasilResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
