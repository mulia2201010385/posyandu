<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DataBanjarResource\Pages;
use App\Filament\Resources\DataBanjarResource\RelationManagers;
use App\Models\DataBanjar;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DataBanjarResource extends Resource
{
    protected static ?string $model = DataBanjar::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Daftar Banjar';
    protected static ?string $pluralLabel = 'Daftar Banjar';
    protected static ?int $navigationSort = 1;


    // Sembunyikan menu untuk role 2
     public static function getNavigationItems(): array
    {
        // Kalau login role = 2, jangan tampilkan menu
         if (auth()->user()->role !== 0) {
            return [];
        }

        // Selain role 1 & 3, menu disembunyikan
        return parent::getNavigationItems();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama_banjar')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_banjar')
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
            'index' => Pages\ListDataBanjars::route('/'),
            'create' => Pages\CreateDataBanjar::route('/create'),
            'edit' => Pages\EditDataBanjar::route('/{record}/edit'),
        ];
    }
}
