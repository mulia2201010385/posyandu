<?php

namespace App\Filament\Resources\HasilResource\Pages;

use App\Filament\Resources\HasilResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditHasil extends EditRecord
{
    protected static string $resource = HasilResource::class;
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
