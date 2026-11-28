<?php

namespace App\Filament\Resources\Customers\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CustomerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Pelanggan')
                    ->schema([
                        TextInput::make('nama_customer')
                            ->label('Nama Pelanggan')
                            ->required(),
                        TextInput::make('nomor_whatsapp')
                            ->label('Nomor WhatsApp')
                            ->numeric()
                            ->required(),
                        TextInput::make('alamat')
                            ->label('Alamat Pelanggan'),
                        TextInput::make('kota')
                            ->label('Asal Kota Pelanggan'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
