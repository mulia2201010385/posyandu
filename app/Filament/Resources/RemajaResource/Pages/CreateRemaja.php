<?php

namespace App\Filament\Resources\RemajaResource\Pages;

use App\Filament\Resources\RemajaResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateRemaja extends CreateRecord
{
    protected static string $resource = RemajaResource::class;
        protected function getRedirectUrl(): string
    {
        // Setelah Save, redirect ke halaman ListUser
        return $this->getResource()::getUrl('index');
    }

}
