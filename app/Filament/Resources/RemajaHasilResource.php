<?php

namespace App\Filament\Resources;

use App\Models\Remaja;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Actions\Action;
use Illuminate\Support\Facades\View;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Forms;
use Filament\Forms\Form;

class RemajaHasilResource extends Resource
{
    protected static ?string $model = Remaja::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    //protected static ?string $navigationLabel = 'Remaja & Hasil';
    //protected static ?string $navigationGroup = 'Data Gabungan';


    // Sembunyikan menu untuk role 1
     public static function getNavigationItems(): array
    {
        // Kalau login role = 1, jangan tampilkan menu (returnnya kosong)
         if (auth()->user()->role == 2) {
            return [];
        }

        // Selain role 1, menu ditampilkan
        return parent::getNavigationItems();
    }
    
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('no'),
                Tables\Columns\TextColumn::make('banjar')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('nik')->label('NIK')->sortable(),
                Tables\Columns\TextColumn::make('nama')->searchable(),
                Tables\Columns\TextColumn::make('tgl_lahir')->label('Tgl Lahir')->sortable(),
                Tables\Columns\TextColumn::make('jenis_kelamin')->label('JK')->sortable(),

                // kolom dari relasi hasils (perhatikan: bisa menampilkan nilai pertama / agregat)
                Tables\Columns\TextColumn::make('hasils.tgl_posyandu')->label('Tgl Posyandu')->searchable(),
                Tables\Columns\TextColumn::make('hasils.bb')->label('BB')->sortable(),
                Tables\Columns\TextColumn::make('hasils.tb')->label('TB')->sortable(),
                Tables\Columns\TextColumn::make('hasils.ttd')->label('TTD')->sortable(),
                Tables\Columns\TextColumn::make('hasils.lila')->label('LILA')->sortable(),
                Tables\Columns\TextColumn::make('hasils.lp')->label('LP')->sortable(),
                Tables\Columns\TextColumn::make('hasils.imt')->label('IMT')->sortable(),
            ])
            ->filters([
                 // Filter tanggal berdasarkan relasi hasils.tgl_posyandu
                Tables\Filters\Filter::make('tgl_posyandu')
                    ->form([
                        Forms\Components\DatePicker::make('tgl_posyandu'),
                    ])
                    ->query(function (Builder $query, array $data) {
                        if (!empty($data['tgl_posyandu'])) {
                            $query->whereHas('hasils', function (Builder $q) use ($data) {
                                $q->whereDate('tgl_posyandu', $data['tgl_posyandu']);
                            });
                        }
                    }),

                // Filter select untuk banjar (ambil daftar banjar dari tabel remaja)
                Tables\Filters\SelectFilter::make('banjar')
                    ->label('Banjar')
                    ->options(
                        Remaja::query()
                            ->select('banjar')
                            ->distinct()
                            ->pluck('banjar', 'banjar')
                            ->toArray()
                    )
                    ->query(function (Builder $query, array $data) {
                        if (!empty($data['value'])) {
                            $query->where('banjar', $data['value']);
                        }
                    }),
            ])
            ->actions([
                    // Action export PDF — menggunakan query yang sudah terfilter
                Action::make('exportPdf')
                    ->label('Export PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->action(function ($livewire) {
                        // Ambil query tabel yang sudah ter-filter / search aktif
                        $records = $livewire->getFilteredTableQuery()->with('hasils')->get();

                    $pdf = Pdf::loadView('pdf.remaja-hasil', ['records' => $records]);

                    return response()->streamDownload(function () use ($pdf) {
                            echo $pdf->output();
                        }, 'remaja-hasil.pdf');
                    }),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => RemajaHasilResource\Pages\ListRemajaHasils::route('/'),
        ];
    }
}