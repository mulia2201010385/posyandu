<?php

namespace App\Filament\Resources\JabatanResource\Pages;

use App\Filament\Resources\JabatanResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Notifications\Notification;

class ListJabatans extends ListRecords
{
    protected static string $resource = JabatanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

     // Redirect ke dasboard jika bukan role 1 dan 3
     public function mount(): void
    {
        // kalau user bukan role 1 atau 3 → redirect ke /admin + tampil notifikasi
        if (auth()->user()->role !==0) {
                Notification::make()
                ->title('Anda tidak memiliki akses ke halaman Hasil.')
                ->danger()
                ->send();

            $this->redirect('/admin'); 
            // atau $this->redirectRoute('filament.admin.pages.dashboard');
        }

    }
}
