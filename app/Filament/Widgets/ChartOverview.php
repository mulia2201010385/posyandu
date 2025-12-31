<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Hasil;

class ChartOverview extends ChartWidget
{
    
    protected static ?string $heading = 'Chart';
// protected int | string | array $columnSpan = [
//     'md' => 2,
//     'xl' => 3,
// ];
    protected static ?int $sort = 1;

    protected function getData(): array
    {
        $query = Hasil::whereIn('id', function ($sub){
            $sub->selectRaw('MAX(id)')
            ->from('hasils')
            ->groupBy('nama');
        });
    
        // $query = Hasil::query();
        // Kalau login role 1 → filter berdasarkan banjar user
        if (auth()->check() && auth()->user()->role == 1) {
            $query->where('banjar', auth()->user()->banjar);
        }



// Contoh: hitung jumlah remaja berdasarkan kategori IMT
    $data = $query->select('imt')
        ->get()
        ->groupBy(function ($item) {
            if ($item->imt < 16.00) {
                return 'Sangat Kurus';
            } elseif ($item->imt >= 16.00 && $item->imt <= 16.99 ) {
                return 'Kurus';
            } elseif ($item->imt >= 17.00 && $item->imt <= 18.49 ) {
                return 'Agak Kurus';
            } elseif ($item->imt >= 18.50 && $item->imt <= 24.99 ) {
                return 'Normal';
            } elseif ($item->imt >= 25.00 && $item->imt <= 29.99 ) {
                return 'Pra-Obesitas';
            } elseif ($item->imt >= 30.00 && $item->imt <= 34.99 ) {
                return 'Obesitas Kelas I';
            } elseif ($$item->imt >= 35.00 && $item->imt <= 39.99 ) {
                return 'Obesitas Kelas II';
            }
            return 'Obesitas Kelas III';
        })
        ->map(fn ($group) => $group->count());

    // Pastikan semua kategori ada meskipun kosong
    $labels = ['Sangat Kurus','Kurus', 'Agak Kurus', 'Normal', 'Pra-Obesitas', 'Obesitas Kelas I', 'Obesitas Kelas II', 'Obesitas Kelas III'];
    $dataset = [];
    foreach ($labels as $label) {
        $dataset[] = $data->get($label, 0);
    }

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Jumlah Remaja' . (auth()->check() && auth()->user()->role == 1 ? ' di Banjar ' . auth()->user()->banjar : ''),
                    'data' => $dataset,
                    'backgroundColor' => ['#f87171', '#34d399', '#fbbf24', '#60a5fa'],
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
