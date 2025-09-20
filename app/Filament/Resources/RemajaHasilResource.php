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

class RemajaHasilResource extends Resource
{
    protected static ?string $model = Remaja::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Remaja & Hasil';
    protected static ?string $navigationGroup = 'Data Gabungan';


    // public static function form(Form $form): Form
    // {
    //     return $form
    //         ->schema([
    //             //
    //         ]);
    // }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('no'), // kolom dari Remaja
                Tables\Columns\TextColumn::make('banjar')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('nik')
                    ->label('NIK')
                    ->sortable(),
                Tables\Columns\TextColumn::make('nama')
                    ->sortable(),
                Tables\Columns\TextColumn::make('tgl_lahir')
                    ->label('Tgl Lahir')
                    ->sortable(),
                Tables\Columns\TextColumn::make('jenis_kelamin')
                    ->label('JK')
                    ->sortable(),
                // Tambahkan kolom lain dari Hasil sesuai kebutuhan
                Tables\Columns\TextColumn::make('hasils.tgl_posyandu')
                    ->label('Tgl Posyandu')
                    ->sortable(),
                Tables\Columns\TextColumn::make('hasils.bb')
                    ->label('BB')
                    ->sortable(),
                Tables\Columns\TextColumn::make('hasils.tb')
                    ->label('TB')
                    ->sortable(),
                Tables\Columns\TextColumn::make('hasils.ttd')
                    ->label('TTD')
                    ->sortable(),
                Tables\Columns\TextColumn::make('hasils.lila')
                    ->label('LILA')
                    ->sortable(),
                Tables\Columns\TextColumn::make('hasils.lp')
                    ->label('LP')
                    ->sortable(),
                Tables\Columns\TextColumn::make('hasils.imt')
                    ->label('IMT')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->headerActions([
                Action::make('Export PDF')
                    ->label('Export PDF')
                    ->icon('heroicon-o-document')
                    ->action(function (Tables\Table $table) {
                        $remaja = $table->getFilteredTableQuery()->with('hasils')->get();

                        $pdf = Pdf::loadView('exports.remaja-hasil', [
                            'remaja' => $remaja,
                        ]);

                        return response()->streamDownload(
                            fn () => print($pdf->output()),
                            'remaja-hasil.pdf'
                        );
                    }),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            // Bisa tambahkan RelationManager jika ingin detail hasil per remaja
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => RemajaHasilResource\Pages\ListRemajaHasils::route('/'),
        ];
    }
}