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
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Components\Select;

class HasilResource extends Resource
{

    protected static ?string $model = Hasil::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Hasil Posyandu';
    protected static ?string $pluralLabel = 'Hasil Posyandu';
    protected static ?string $label = 'Hasil'; 
    protected static ?int $navigationSort = 4;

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
                
                Forms\Components\Select::make('nik')
                    ->label('NIK')
                        ->options(function(){
                            if (auth()->check() && auth()->user()->role==0){
                                //role 0 -> tampilkan semua remaja
                                return Remaja::pluck('nik', 'nik');
                            }

                            if (auth()->check()){
                                //selain role 0, filter semua banjar si user
                                return Remaja::where('banjar', auth()->user()->banjar)
                                    ->pluck('nik', 'nik');
                            }
                        })
                    ->searchable()
                    ->reactive()
                    ->afterStateUpdated(function ($state, callable $set) {
                        $remaja = Remaja::where('nik', $state)->first();
                        if ($remaja) {
                            $set('id_remaja', $remaja->id);
                            $set('nama', $remaja->nama);
                            $set('banjar', $remaja->banjar);
                            $set('tgl_lahir', $remaja->tgl_lahir);
                            $set('jenis_kelamin', $remaja->jenis_kelamin);
                        }
                    })
                    ->required(),

                Forms\Components\TextInput::make('id_remaja')
                    ->required()
                    ->disabled()
                    ->dehydrated(true),
                
                Forms\Components\TextInput::make('banjar')
                    ->required()
                    ->disabled()
                    ->dehydrated(true),
                Forms\Components\TextInput::make('nama')
                    ->label('Nama Remaja')
                    ->disabled()
                    ->dehydrated(true),
                
                Forms\Components\DatePicker::make('tgl_lahir')
                    ->label('Tanggal Lahir')
                    ->disabled()
                    ->dehydrated(true),
                Forms\Components\TextInput::make('jenis_kelamin')
                    ->label('Jenis Kelamin')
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
                    ->numeric()
                    ->reactive()
                    ->afterStateUpdated(function ($state, callable $set, $get){
                        $m = ($state ?? 0) / 100; //konversi cm ke meter
                        $imt = ($get('bb') ?? 0)/ ($m * $m);
                        $set('imt', $imt);

                        //hitung ulang total semua item
                        $items = $get('../../items'); //ambil semua item repeater
                        $grandIMT = collect($items)->sum('imt');
                        $set('../../imt', $grandIMT);
                    }),
                Forms\Components\Group::make([
                    Forms\Components\TextInput::make('ttd1')
                        ->required()
                        ->numeric(),
                    Forms\Components\TextInput::make('ttd2')
                        ->required()
                        ->numeric(),
                ])
                ->Columns(2)
                ->extraAttributes(['class' => 'flex items-center ga-2 e-full']),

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
                Tables\Columns\TextColumn::make('id')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('nik')
                    ->searchable(),
                Tables\Columns\TextColumn::make('banjar')
                    ->searchable(),
                Tables\Columns\TextColumn::make('nama')
                ->label('Nama Remaja')
                    ->searchable(),
                Tables\Columns\TextColumn::make('tgl_lahir')
                ->label('Tanggal Lahir')
                    ->searchable(),
                // Tables\Columns\TextColumn::make('jenis_kelamin')
                // ->label('JK')
                //     ->searchable(),
                Tables\Columns\TextColumn::make('tgl_posyandu')
                ->label('Tanggal Posyandu')
                    ->searchable(),
                Tables\Columns\TextColumn::make('bb')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('tb')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('ttd')
                    ->label('Tdd')
                    ->getStateUsing(fn ($record) => implode('/',[
                        $record -> ttd1,
                        $record -> ttd2,
                    ]))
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
                 SelectFilter::make('banjar')
                    ->options(Hasil::all()->pluck('banjar', 'banjar')->toArray())
                    ->searchable()
                    ->preload(),

                SelectFilter::make('tgl_posyandu')
                    ->options(Hasil::all()->pluck('tgl_posyandu', 'tgl_posyandu')->toArray())
                    ->searchable()
                    ->preload(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            // ->bulkActions([
            //     Tables\Actions\BulkActionGroup::make([
            //         Tables\Actions\DeleteBulkAction::make(),
            //     ]),
            //  ]);
             
            ->headerActions([
                 Action::make('exportPdf')
                    ->label('Export PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->action(function ($livewire) {
                        // Ambil data dari query tabel (ikut filter & search aktif)
                        $records = $livewire->getFilteredTableQuery()->get();

                        // Render PDF dari view
                        $pdf = Pdf::loadView('exports.hasil-posyandu', ['records' => $records])
                            ->setPaper('a4', 'landscape');

                        // Download file
                        return response()->streamDownload(function () use ($pdf) {
                            echo $pdf->output();
                        }, 'hasil-posyandu.pdf');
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