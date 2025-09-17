<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BanjarResource\Pages;
use App\Filament\Resources\BanjarResource\RelationManagers;
use App\Models\Banjar;
use App\Models\Jabatan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class BanjarResource extends Resource
{
    protected static ?string $model = Banjar::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Kelola Banjar';
    protected static ?string $pluralLabel = 'Kelola banjar';
    protected static ?string $label = 'Banjar'; 
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama_banjar')
                ->label('Nama Banjar')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('nama_kader')
                ->label('Nama Kader')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Select::make('jabatan')
                    ->options(
                    \App\Models\Jabatan::query()
                        ->select('nama_jabatan')
                        ->distinct()
                        ->pluck('nama_jabatan', 'nama_jabatan')
                        ->toArray()
                    )
                    ->required(),
                Forms\Components\TextInput::make('kontak')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_banjar')
                ->label('Nama Banjar')
                    ->searchable(),
                Tables\Columns\TextColumn::make('nama_kader')
                ->label('Nama Kader')
                    ->searchable(),
                Tables\Columns\TextColumn::make('jabatan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('kontak')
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
            'index' => Pages\ListBanjars::route('/'),
            'create' => Pages\CreateBanjar::route('/create'),
            'edit' => Pages\EditBanjar::route('/{record}/edit'),
        ];
    }
}
