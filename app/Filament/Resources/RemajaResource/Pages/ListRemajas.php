<?php

namespace App\Filament\Resources\RemajaResource\Pages;

use App\Filament\Resources\RemajaResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Notifications\Notification;

class ListRemajas extends ListRecords
{
    protected static string $resource = RemajaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
            ->label('+ Tambah Remaja'),
        ];
    }

    // Redirect ke dasboard jika yang login user 2
     public function mount(): void
    {
        // kalau yang login user 2 → redirect ke /admin + tampil notifikasi
        if (auth()->user()->role == 2) {
                Notification::make()
                ->title('Anda tidak memiliki akses ke halaman Hasil.')
                ->danger()
                ->send();

            $this->redirect('/admin'); 
            // atau $this->redirectRoute('filament.admin.pages.dashboard');
        }

    }
}
