<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HasilResource\Pages;
use App\Filament\Resources\HasilResource\RelationManagers;
use App\Models\Hasil;
use App\Models\Remaja;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Actions\Action;
use Barryvdh\DomPDF\Facade\Pdf;

class HasilResource extends Resource
{

    protected static ?string $model = Hasil::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    // Middleware untuk pelarangan role 2 untuk akses
    // public static function canAccess(): bool
    // {
    //     return auth()->user()->role !== 2;
    // }

    // Middleware hanya role 2 boleh akses
    // public static function canAccess(): bool
    // {
    //     return auth()->user()->role === 2;
    // }

    // Middleware untuk akses hanya oleh role 1 dan 3
    // public static function canAccess(): bool
    // {
    //     return auth()->check() && in_array(auth()->user()->role, [1, 3]);
    // }


    // Sembunyikan menu untuk role 2
     public static function getNavigationItems(): array
    {
        // Kalau login role = 2, jangan tampilkan menu
         if (auth()->check() && in_array(auth()->user()->role, [1, 3])) {
            return parent::getNavigationItems();
        }

        // Selain role 1 & 3, menu disembunyikan
        return [];

    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('nik')
                    ->label('NIK')
                    ->options(Remaja::pluck('nik', 'nik')) // key & value nik
                    ->searchable()
                    ->reactive()
                    ->afterStateUpdated(function ($state, callable $set) {
                        $remaja = Remaja::where('nik', $state)->first();
                        if ($remaja) {
                            $set('id_remaja', $remaja->id);
                            $set('nama_remaja', $remaja->nama);
                            $set('banjar', $remaja->banjar);
                        }
                    })
                    ->required(),

                Forms\Components\TextInput::make('id_remaja')
                    ->required()
                    ->disabled()
                    ->dehydrated(true),

                Forms\Components\TextInput::make('nama_remaja')
                    ->label('Nama Remaja')
                    ->required()
                    ->disabled()
                    ->dehydrated(true),
                
                Forms\Components\TextInput::make('banjar')
                    ->label('Banjar')
                    ->required()
                    ->disabled()
                    ->dehydrated(true),

                Forms\Components\DatePicker::make('tgl_posyandu')
                ->label('Tanggal Posyandu')
                    ->required(),
                Forms\Components\TextInput::make('bb')
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('tb')
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('ttd')
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('lila')
                    ->required(),
                Forms\Components\TextInput::make('lp')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('imt')
                    ->required()
                    ->maxLength(255),
               
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id_remaja')
                    ->numeric()
                    ->searchable(),
                Tables\Columns\TextColumn::make('banjar')
                    ->searchable(),
                Tables\Columns\TextColumn::make('tgl_posyandu')
                ->label('Tanggal Posyandu')
                    ->searchable(),
                Tables\Columns\TextColumn::make('nik')
                    ->searchable(),
                Tables\Columns\TextColumn::make('nama_remaja')
                    ->searchable(),
                Tables\Columns\TextColumn::make('bb')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('tb')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('ttd')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('lila')
                    ->searchable(),
                Tables\Columns\TextColumn::make('lp')
                    ->searchable(),
                Tables\Columns\TextColumn::make('imt')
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
                Tables\Filters\Filter::make('tgl_posyandu')
                    ->form([
                        Forms\Components\DatePicker::make('tgl_posyandu'),
                    ])
                    ->query(function (Builder $query, array $data) {
                        if ($data['tgl_posyandu']) {
                            $query->whereDate('tgl_posyandu', $data['tgl_posyandu']);
                        }
                    }),

                Tables\Filters\SelectFilter::make('banjar')
                    ->label('Banjar')
                    ->options(
                        \App\Models\Banjar::query()
                            ->pluck('nama_banjar', 'nama_banjar')
                            ->toArray()
                    )
                    ->query(function (Builder $query, array $data) {
                        if ($data['value']) {
                            $query->where('banjar', $data['value']);
                        }
                    }),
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
                        $pdf = Pdf::loadView('exports.hasil-posyandu', ['records' => $records]);

                        // Download file
                        return response()->streamDownload(function () use ($pdf) {
                            echo $pdf->output();
                        }, 'hasil-posyandu-.pdf');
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
            'index' => Pages\ListHasils::route('/'),
            'create' => Pages\CreateHasil::route('/create'),
            'edit' => Pages\EditHasil::route('/{record}/edit'),
        ];
    }
}