<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SuratResource\Pages;
use App\Filament\Resources\SuratResource\RelationManagers;
use App\Models\Surat;
use App\Models\DataBanjar;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Actions\Action;
use Illuminate\Support\Facades\URL;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Components\Select;

class SuratResource extends Resource
{
   

    protected static ?string $model = Surat::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Jadwal';
    protected static ?string $pluralLabel = 'Jadwal';
    protected static ?string $label = 'Jadwal';
    protected static ?int $navigationSort = 7;

    // Sembunyikan menu untuk role 1
     public static function getNavigationItems(): array
    {
        // Kalau login role = 1, jangan tampilkan menu (returnnya kosong)
         if (auth()->user()->role == 1) {
            return [];
        }

        // Selain role 1, menu ditampilkan
        return parent::getNavigationItems();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Forms\Components\Group::make([
                // Forms\Components\TextInput::make('nomor_surat')
                //     ->required(fn () => ! auth()->check() || auth()->user()->role == 0) //hidden kecuali role 0
                //     ->hidden(fn () => ! auth()->check() || auth()->user()->role !== 0) //hidden kecuali role 0
                //     ->maxLength(255),
                // Forms\Components\TextInput::make('tahun_surat')
                //     ->required(fn () => ! auth()->check() || auth()->user()->role == 0) //hidden kecuali role 0
                //     ->hidden(fn () => ! auth()->check() || auth()->user()->role !== 0) //hidden kecuali role 0
                //     ->maxLength(255),
                // Forms\Components\TextInput::make('kasi')
                //     ->required(fn () => ! auth()->check() || auth()->user()->role == 0) //hidden kecuali role 0
                //     ->hidden(fn () => ! auth()->check() || auth()->user()->role !== 0) //hidden kecuali role 0
                //     ->maxLength(255),
                // ])
                // ->Columns(3)
                // ->extraAttributes(['class' => 'flex items-center ga-2 e-full']),
                // Forms\Components\TextInput::make('nama_pihak2')
                //     ->required(fn () => ! auth()->check() || auth()->user()->role == 0) //hidden kecuali role 0
                //     ->hidden(fn () => ! auth()->check() || auth()->user()->role !== 0) //hidden kecuali role 0
                //     ->maxLength(255),
                Forms\Components\Select::make('banjar')
                ->options(
                    \App\Models\DataBanjar::query()
                        ->select('nama_banjar')
                        ->distinct()
                        ->pluck('nama_banjar', 'nama_banjar')
                        ->toArray()
                    )
                    ->required(),
                Forms\Components\DatePicker::make('tgl')
                    ->Label('Tanggal Posyandu')
                    ->required(), //(fn () => ! auth()->check() || auth()->user()->role == 2) //hidden kecuali role 2
                    //->hidden(fn () => ! auth()->check() || auth()->user()->role !== 2), //hidden kecuali role 2
                Forms\Components\TimePicker::make('waktu')
                    ->Label('Jam')
                    ->required() //(fn () => ! auth()->check() || auth()->user()->role == 2) //hidden kecuali role 2
                    //->hidden(fn () => ! auth()->check() || auth()->user()->role !== 2) //hidden kecuali role 2
                    ->seconds(false),
                Forms\Components\TextInput::make('petugas')
                    ->Label('Petugas')
                    ->required() //(fn () => ! auth()->check() || auth()->user()->role == 2) //hidden kecuali role 2
                    //->hidden(fn () => ! auth()->check() || auth()->user()->role !== 2) //hidden kecuali role 2
                    ->maxLength(255),
                Forms\Components\TextInput::make('keterangan')
                    ->required() //(fn () => ! auth()->check() || auth()->user()->role == 0) //hidden kecuali role 0
                    //->hidden(fn () => ! auth()->check() || auth()->user()->role !== 0) //hidden kecuali role 0
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // Tables\Columns\TextColumn::make('nomor_surat')
                //     ->label('Nomor')
                //     ->getStateUsing(fn ($record) => implode('/',[
                //         $record -> nomor_surat,
                //         $record -> tahun_surat,
                //         $record -> kasi,
                //     ]))
                //     ->searchable()
                //     ->sortable(),
                // Tables\Columns\TextColumn::make('nama_pihak2')
                //     ->searchable(),
                Tables\Columns\TextColumn::make('banjar')
                    ->searchable(),
                Tables\Columns\TextColumn::make('tgl')
                    ->searchable(),
                Tables\Columns\TextColumn::make('waktu')
                    ->searchable(),
                Tables\Columns\TextColumn::make('petugas')
                    ->searchable(),
                Tables\Columns\TextColumn::make('keterangan')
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
                SelectFilter::make('banjar')
                    ->options(Surat::all()->pluck('banjar', 'banjar')->toArray())
                    ->searchable()
                    ->preload(),

                SelectFilter::make('tgl')
                    ->options(Surat::all()->pluck('tgl', 'tgl')->toArray())
                    ->searchable()
                    ->preload(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                // Tables\Actions\EditAction::make(),
                // Action::make('generate_pdf')
                //     ->label('Generate PDF')
                //     ->icon('heroicon-o-document')
                //     ->url(fn ($record) => route('surat.pdf', $record->id))
                //     ->openUrlInNewTab(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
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
            'index' => Pages\ListSurats::route('/'),
            'create' => Pages\CreateSurat::route('/create'),
            'edit' => Pages\EditSurat::route('/{record}/edit'),
        ];
    }
}
