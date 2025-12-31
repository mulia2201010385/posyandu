<?php

namespace App\Filament\Resources\RemajaHasilResource\Pages;

use App\Filament\Resources\RemajaHasilResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRemajaHasil extends EditRecord
{
    protected static string $resource = RemajaHasilResource::class;
    protected function getRedirectUrl(): string
        
    {
        // Setelah Save, redirect ke halaman ListUser
        return $this->getResource()::getUrl('index');
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
