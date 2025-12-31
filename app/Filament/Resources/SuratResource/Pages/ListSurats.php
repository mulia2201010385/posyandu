<?php

namespace App\Filament\Resources\SuratResource\Pages;

use App\Filament\Resources\SuratResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Notifications\Notification;

class ListSurats extends ListRecords
{
    protected static string $resource = SuratResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
            ->label('+ Tambah Jadwal'),
        ];
    }

     // Redirect ke dasboard jika role yang login = 1 
     public function mount(): void
    {
        // kalau user role 1  → redirect ke /admin + tampil notifikasi
        if (auth()->user()->role == 1) {
                Notification::make()
                ->title('Anda tidak memiliki akses ke halaman Hasil.')
                ->danger()
                ->send();

            $this->redirect('/admin'); 
            // atau $this->redirectRoute('filament.admin.pages.dashboard');
        }

    }
}
