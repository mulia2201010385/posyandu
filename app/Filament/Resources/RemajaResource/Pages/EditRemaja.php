<?php

namespace App\Filament\Resources\RemajaResource\Pages;

use App\Filament\Resources\RemajaResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRemaja extends EditRecord
{
    protected static string $resource = RemajaResource::class;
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
