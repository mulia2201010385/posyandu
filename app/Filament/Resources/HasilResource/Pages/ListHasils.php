<?php

namespace App\Filament\Resources\HasilResource\Pages;

use App\Filament\Resources\HasilResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Notifications\Notification;

class ListHasils extends ListRecords
{
    protected static string $resource = HasilResource::class;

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
        if (! in_array(auth()->user()->role, [1, 3])) {
            Notification::make()
                ->title('Anda tidak memiliki akses ke halaman Hasil.')
                ->danger()
                ->send();

            $this->redirect('/admin'); 
            // atau $this->redirectRoute('filament.admin.pages.dashboard');
        }
    
    }

}
