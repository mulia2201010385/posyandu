<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BanjarResource\Pages;
use App\Filament\Resources\BanjarResource\RelationManagers;
use App\Models\Banjar;
use App\Models\DataBanjar;
use App\Models\Jabatan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Components\Select;


class BanjarResource extends Resource
{
    // public static function canAccess(): bool
    // {
    //     return auth()->user()->role === 0;
    // }
    protected static ?string $model = Banjar::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Kelola Kader';
    protected static ?string $pluralLabel = 'Kelola Kader';
    protected static ?string $label = 'Kader'; 
    protected static ?int $navigationSort = 2;

    
     public static function getNavigationItems(): array
    {
        // selain role = 0, jangan tampilkan menu
         if (auth()->user()->role !== 0) {
            return [];
        }

        // Selain role 0, menu disembunyikan
        return parent::getNavigationItems();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('nama_banjar')
                ->label('Nama Banjar')
                ->options(
                    \App\Models\DataBanjar::query()
                        ->select('nama_banjar')
                        ->distinct()
                        ->pluck('nama_banjar', 'nama_banjar')
                        ->toArray()
                    )
                    ->required(),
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
                SelectFilter::make('nama_banjar')
                    ->options(Banjar::all()->pluck('nama_banjar', 'nama_banjar')->toArray())
                    ->searchable()
                    ->preload(),

                SelectFilter::make('jabatan')
                    ->options(Banjar::all()->pluck('jabatan', 'jabatan')->toArray())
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
