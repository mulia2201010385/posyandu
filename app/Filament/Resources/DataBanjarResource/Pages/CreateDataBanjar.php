<?php

namespace App\Filament\Resources\DataBanjarResource\Pages;

use App\Filament\Resources\DataBanjarResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateDataBanjar extends CreateRecord
{
    protected static string $resource = DataBanjarResource::class;
    protected function getRedirectUrl(): string
        
    {
        // Setelah Save, redirect ke halaman ListUser
        return $this->getResource()::getUrl('index');
    }
}
