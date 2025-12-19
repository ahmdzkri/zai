<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PemesananResource\Pages;
use App\Models\Pemesanan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PemesananResource extends Resource
{
    protected static ?string $model = Pemesanan::class;
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('pelanggan_id')
                ->relationship('pelanggan', 'nama')
                ->required(),

            Forms\Components\DatePicker::make('tanggal_pesan')
                ->default(now())
                ->required(),

            Forms\Components\DatePicker::make('tanggal_acara')
                ->required(),

            Forms\Components\Select::make('status')
                ->options([
                    'Menunggu' => 'Menunggu',
                    'Diproses' => 'Diproses',
                    'Selesai' => 'Selesai',
                ])
                ->required(),

            // 🔥 REPEATER FINAL (ANTI ERROR)
            Forms\Components\Repeater::make('details')
                ->relationship()
                ->schema([
                    Forms\Components\Select::make('menu_id')
                        ->relationship('menu', 'nama_menu')
                        ->required(),

                    Forms\Components\TextInput::make('jumlah')
                        ->numeric()
                        ->required(),

                    // WAJIB HIDDEN + DEFAULT
                    Forms\Components\Hidden::make('subtotal')
                        ->default(0),
                ])
                ->columns(3)
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('pelanggan.nama')
                    ->label('Pelanggan'),

                Tables\Columns\TextColumn::make('tanggal_acara')
                    ->date(),

                Tables\Columns\TextColumn::make('total_harga')
                    ->money('IDR'),

                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'warning' => 'Menunggu',
                        'info' => 'Diproses',
                        'success' => 'Selesai',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPemesanans::route('/'),
            'create' => Pages\CreatePemesanan::route('/create'),
            'edit' => Pages\EditPemesanan::route('/{record}/edit'),
        ];
    }
}
