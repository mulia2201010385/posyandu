<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TransactionResource\Pages;
use App\Filament\Resources\TransactionResource\RelationManagers;
use App\Models\Transaction;
use App\Models\Banjar;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Columns\Summarizers\Count;

class TransactionResource extends Resource
{
    protected static ?string $model = Transaction::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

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

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('user_id')
                    ->required()
                    ->numeric(),
                Forms\Components\Select::make('banjar') //ganti ke select 
                    ->label('Banjar')
                    ->options(
                    \App\Models\Banjar::query()
                        ->select('nama_banjar')
                        ->distinct()
                        ->pluck('nama_banjar', 'nama_banjar')
                        ->toArray()
                )
                    ->required(),
                Forms\Components\TextInput::make('amount')
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('type')
                    ->required()
                    ->maxLength(255),
                Forms\Components\DatePicker::make('date')
                    ->required(),
                Forms\Components\TextInput::make('status')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Textarea::make('description')
                    ->columnSpanFull(),
                Forms\Components\FileUpload::make('img')
                    ->default(null),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
               Tables\Columns\TextColumn::make('date')
                    ->date('F Y') // tampilkan "Januari 2025"
                    ->label('Bulan')
                    ->sortable(),

                Tables\Columns\TextColumn::make('banjar')
                    ->label('Banjar')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('amount')
                    ->money('IDR')
                    ->label('Nominal')
                    ->summarize(Sum::make()->label('Total Penjualan')),

                Tables\Columns\TextColumn::make('id')
                    ->label('Transaksi')
                    ->summarize(Count::make()->label('Jumlah Transaksi')),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('banjar')
                ->label('Banjar')
                ->options(
                    \App\Models\Transaction::query()
                        ->select('banjar')
                        ->distinct()
                        ->pluck('banjar', 'banjar')
                        ->toArray()
                )
                ->query(function ($query, array $data) {
                    if ($data['value']) {
                        $query->where('banjar', $data['value']);
                    }
                }),

                Tables\Filters\SelectFilter::make('year')
                    ->label('Tahun')
                    ->options(
                        \App\Models\Transaction::query()
                            ->selectRaw('YEAR(date) as year')
                            ->distinct()
                            ->orderBy('year', 'desc')
                            ->pluck('year', 'year')
                            ->toArray()
                    )
                    ->query(function ($query, array $data) {
                        if ($data['value']) {
                            $query->whereYear('date', $data['value']);
                        }
                    }),
            ])
            ->groups([
                Tables\Grouping\Group::make('date')
                    ->label('Per Bulan')
                    ->date('F Y')
                    ->collapsible(),
            ])
            ->defaultGroup('date')
            ->defaultSort('date', 'desc')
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
            'index' => Pages\ListTransactions::route('/'),
            'create' => Pages\CreateTransaction::route('/create'),
            'edit' => Pages\EditTransaction::route('/{record}/edit'),
        ];
    }
}
