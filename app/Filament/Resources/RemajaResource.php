<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RemajaResource\Pages;
use App\Filament\Resources\RemajaResource\RelationManagers;
use App\Models\Remaja;
use App\Models\DataBanjar;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Components\Select;

class RemajaResource extends Resource
{
    protected static ?string $model = Remaja::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Kelola Remaja';
    protected static ?string $pluralLabel = 'Kelola Remaja';
    protected static ?string $label = 'Remaja';
    protected static ?int $navigationSort = 3;

    // Sembunyikan menu untuk role 2
    public static function getNavigationItems(): array
    {
        // Kalau login role = 2, jangan tampilkan menu
         if (auth()->user()->role == 2 ) {
            return [];
        
        }

        // // Selain role 2, menu muncul
            return parent::getNavigationItems();

    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        //jika yang login role 0(admin), tampilkan semua
        if (auth()-> check() && auth()->user()->role == 0){
            return $query;
        }

        //selain role 0, filter berdasarkan banjarnya si user
        if (auth()->check() && auth()->user()->role !== 0){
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
                ->options( function() {
                  if (auth()->check() && auth()->user()->role === 0){
                    //role 0 -> menampilkan semua remaja
                    return DataBanjar::pluck('nama_banjar','nama_banjar');
                  }

                  if (auth()->check()){
                    //selain role o, filter sesuai banjar user
                    return DataBanjar::where('nama_banjar', auth()->user()->banjar)
                        ->pluck('nama_banjar', 'nama_banjar');
                  }
                  return[];
                })
                    ->required(),
                Forms\Components\TextInput::make('nik')
                ->label('NIK')
                    ->numeric()
                    ->required()
                    ->maxLength(16),
                Forms\Components\TextInput::make('nama')
                    ->required()
                    ->maxLength(255),
                Forms\Components\DatePicker::make('tgl_lahir')
                ->label('Tanggal Lahir')
                    ->required(),
                Forms\Components\Select::make('jenis_kelamin')
                    ->options([
                        'Laki-laki' => 'Laki-laki',
                        'Perempuan' => 'Perempuan',
                    ])
                    ->required(),
                    Forms\Components\Select::make('status')
                    ->options([
                        'aktif' => 'Aktif',
                        'non-aktif' => 'Non Aktif',
                    ])
                    ->required(),
                    
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('banjar')
                    ->searchable(),
                Tables\Columns\TextColumn::make('nik')
                    ->label('NIK')
                    ->searchable(),
                Tables\Columns\TextColumn::make('nama')
                    ->searchable(),
                Tables\Columns\TextColumn::make('tgl_lahir')
                    ->label('Tanggal Lahir')
                    ->sortable(),
                Tables\Columns\TextColumn::make('jenis_kelamin')
                    ->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->searchable()
                    ->formatStateUsing(fn ($state)=> $state === 'aktif'
                        ? '✔️ Aktif'
                        : ($state === 'non-aktif' ? '⏱️ Non-aktif' : '❌ Cancelled')
                    )
                    ->color(fn ($state) => match ($state){
                        'aktif' => 'success',
                        'non-aktif' => 'warning',
                        'cancelled' => 'danger',
                    })
                    ->badge()
                    ->extraAttributes([
                        'class' => 'cursor-pointer font-semibold',
                    ])
                    ->action(function ($record){
                        //bila non-aktif, jadikan aktif
                        if ($record->status === 'non-aktif'){
                            $record->update(['status' => 'aktif']);
                            Notification::make()
                            ->title('status berubah menjadi aktif')
                            ->success()
                            ->send();

                            return;
                        }

                        //bila aktif, jadikan ke non-aktif
                        if($record->status === 'aktif'){
                            $record->update (['status' => 'non-aktif']);
                            Notification::make() 
                            ->title ('status dikembalikan ke non-aktif')
                            ->warning()
                            ->send();

                            return;
                        }
                    })
                    ,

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
                 SelectFilter::make('status')
                    ->options(Remaja::all()->pluck('status', 'status')->toArray())
                    ->searchable()
                    ->preload(),

                SelectFilter::make('banjar')
                    ->options(Remaja::all()->pluck('banjar', 'banjar')->toArray())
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
            'index' => Pages\ListRemajas::route('/'),
            'create' => Pages\CreateRemaja::route('/create'),
            'edit' => Pages\EditRemaja::route('/{record}/edit'),
        ];
    }
}
