<?php

namespace App\Filament\Resources\RemajaHasilResource\Pages;

use App\Filament\Resources\RemajaHasilResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Actions\Action;
use Barryvdh\DomPDF\Facade\Pdf;

class ListRemajaHasils extends ListRecords
{
    protected static string $resource = RemajaHasilResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('Export PDF')
                ->label('Export PDF')
                ->icon('heroicon-o-document')
                ->action(function () {
                    // Ambil filter tanggal dari request (pastikan nama filter sesuai resource)
                    $filterTanggal = request()->input('tableFilters.tgl_posyandu.value');

                    $remaja = $this->getTableQuery()
                        ->when($filterTanggal, function ($query) use ($filterTanggal) {
                            $query->whereHas('hasils', function ($q) use ($filterTanggal) {
                                $q->whereDate('tgl_posyandu', $filterTanggal);
                            });
                        })
                        ->with(['hasils' => function ($q) use ($filterTanggal) {
                            if ($filterTanggal) {
                                $q->whereDate('tgl_posyandu', $filterTanggal);
                            }
                        }])
                        ->get();
                    
                    // dd($filterTanggal, $remaja);

                    $pdf = Pdf::loadView('exports.remaja-hasil', [
                        'remaja' => $remaja,
                    ]);

                    return response()->streamDownload(
                        fn () => print($pdf->output()),
                        'remaja-hasil.pdf'
                    );
                }),
        ];
    }
}
