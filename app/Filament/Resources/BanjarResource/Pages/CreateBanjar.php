<?php

namespace App\Filament\Resources\BanjarResource\Pages;

use App\Filament\Resources\BanjarResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateBanjar extends CreateRecord
{
    protected static string $resource = BanjarResource::class;
        protected function getRedirectUrl(): string
        
    {
        // Setelah Save, redirect ke halaman ListUser
        return $this->getResource()::getUrl('index');
    }

}
