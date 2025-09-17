<?php

namespace App\Filament\Resources\BanjarResource\Pages;

use App\Filament\Resources\BanjarResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBanjar extends EditRecord
{
    protected static string $resource = BanjarResource::class;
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
