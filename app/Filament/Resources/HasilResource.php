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
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListHasils::route('/'),
            'create' => Pages\CreateHasil::route('/create'),
            'edit' => Pages\EditHasil::route('/{record}/edit'),
        ];
    }
}