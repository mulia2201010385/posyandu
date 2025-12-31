<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;


class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;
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

    // Redirect ke dasboard jika bukan role 0
    // public function mount(): void
    // {
    //     // kalau user bukan role 0 → redirect ke /admin + tampil notifikasi
    //     if (auth()->user()->role !==0) {
    //             Notification::make()
    //             ->title('Anda tidak memiliki akses ke halaman Hasil.')
    //             ->danger()
    //             ->send();

    //         $this->redirect('/admin'); 
    //         // atau $this->redirectRoute('filament.admin.pages.dashboard');
    //     }
    // }
}
