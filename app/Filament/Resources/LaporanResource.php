<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LaporanResource\Pages;
use App\Filament\Resources\LaporanResource\RelationManagers;
use App\Models\Laporan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Actions\Action;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Components\Select;

class LaporanResource extends Resource
{

    protected static ?string $model = Laporan::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Dokumentasi';
    protected static ?string $pluralLabel = 'Dokumentasi';
    protected static ?string $label = 'Laporan';
    protected static ?int $navigationSort = 6;

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        //jika yang login bukan role 1(kader), tampilkan semua
        if (auth()-> check() && auth()->user()->role !== 1){
            return $query;
        }

        // role 1, filter berdasarkan banjarnya si user
        if (auth()->check() && auth()->user()->role == 1){
            return $query->where('banjar', auth()->user()->banjar);
            
        }

        //default kalo tidak login (harusnya ga terjadi di filament)
        return $query->where('1=0');
    }
    
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('banjar')
                    ->label('Banjar')
                    ->options(
                        \App\Models\Banjar::query()
                            ->select('nama_banjar')
                            ->distinct()
                            ->pluck('nama_banjar', 'nama_banjar')
                            ->toArray()
                        )
                    ->required(),
                Forms\Components\TextInput::make('keterangan')
                    ->label('Keterangan')
                    ->required()
                    ->maxLength(255),
                Forms\Components\DatePicker::make('tgl')
                    ->label('Tanggal Posyandu')
                    ->required(),
                Forms\Components\FileUpload::make('image')
                    ->label('Upload Foto')
                    ->image()
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('banjar')
                    ->searchable(),
                Tables\Columns\TextColumn::make('keterangan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('tgl')
                    ->label('Tanggal Posyandu')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('image')
                    ->label('Upload Foto')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                 SelectFilter::make('tgl')
                    ->options(Laporan::all()->pluck('tgl', 'tgl')->toArray())
                    ->searchable()
                    ->preload(),

                 SelectFilter::make('banjar')
                    ->options(Laporan::all()->pluck('banjar', 'banjar')->toArray())
                    ->searchable()
                    ->preload(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            

             ])
            ->headerActions([
                Action::make('exportPdf')
                    ->label('Export PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->action(function ($livewire) {
                        // Ambil data dari query tabel (ikut filter & search aktif)
                        $records = $livewire->getFilteredTableQuery()->get();

                        // Render PDF dari view
                        $pdf = Pdf::loadView('exports.laporan', ['records' => $records]);

                        // Download file
                        return response()->streamDownload(function () use ($pdf) {
                            echo $pdf->output();
                        }, 'dokumentasi kegiatanu.pdf');
                    }),
            ]);

    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLaporans::route('/'),
            'create' => Pages\CreateLaporan::route('/create'),
            'edit' => Pages\EditLaporan::route('/{record}/edit'),
        ];
    }
}
