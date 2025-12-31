<?php

namespace App\Filament\Resources\RemajaHasilResource\Pages;

use App\Filament\Resources\RemajaHasilResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateRemajaHasil extends CreateRecord
{
    protected static string $resource = RemajaHasilResource::class;
    protected function getRedirectUrl(): string
        
    {
        // Setelah Save, redirect ke halaman ListUser
        return $this->getResource()::getUrl('index');
    }
}
