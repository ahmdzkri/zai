<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DetailPemesananResource\Pages;
use App\Models\DetailPemesanan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class DetailPemesananResource extends Resource
{
    protected static ?string $model = DetailPemesanan::class;

    protected static ?string $navigationIcon = 'heroicon-o-list-bullet';

    protected static ?string $navigationLabel = 'Detail Pemesanan';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('pemesanan_id')
                    ->label('Pemesanan')
                    ->relationship('pemesanan', 'id')
                    ->required(),

                Forms\Components\Select::make('menu_id')
                    ->label('Menu')
                    ->relationship('menu', 'nama_menu')
                    ->required(),

                Forms\Components\TextInput::make('jumlah')
                    ->numeric()
                    ->required(),

                Forms\Components\TextInput::make('subtotal')
                    ->numeric()
                    ->disabled()
                    ->dehydrated(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('pemesanan.id')
                    ->label('ID Pemesanan'),

                Tables\Columns\TextColumn::make('menu.nama_menu')
                    ->label('Menu'),

                Tables\Columns\TextColumn::make('jumlah'),

                Tables\Columns\TextColumn::make('subtotal')
                    ->money('IDR'),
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
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDetailPemesanans::route('/'),
            'create' => Pages\CreateDetailPemesanan::route('/create'),
            'edit' => Pages\EditDetailPemesanan::route('/{record}/edit'),
        ];
    }
}
