<?php

namespace App\Filament\Resources\PembelianResource\Pages;

use App\Filament\Resources\PembelianResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Notifications\Notification;

class ListPembelians extends ListRecords
{
    protected static string $resource = PembelianResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
            ->label('+ Tambah Pembelian'),
        
        ];
    }

     // Redirect ke dasboard jika bukan role 1 dan 3
     public function mount(): void
    {
        // kalau user bukan role 1 atau 3 → redirect ke /admin + tampil notifikasi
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
