<?php

namespace App\Filament\Resources\RequestPesanans\Schemas;

use App\Models\RequestPesanan;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RequestPesananForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Pesanan')->schema([
                    TextInput::make('request_id')->label('ID Permintaan')->disabled(),
                    Select::make('customer_id')->label('Customer')
                        ->relationship('customer', 'nama_customer')->searchable()->preload()->disabled(),
                    Select::make('katalog_id')->label('Produk')
                        ->relationship('katalog', 'nama_katalog')->searchable()->preload()->disabled(),
                    Select::make('bahan_id')->label('Bahan')
                        ->relationship('bahan', 'nama_bahan')->searchable()->preload()->disabled(),
                    TextInput::make('jumlah_pesanan')->label('Jumlah Pesanan')
                        ->numeric()->disabled(),
                    Textarea::make('ukuran_detail')->label('Detail Ukuran')->columnSpanFull()->disabled(),
                    TextInput::make('teknik_custom')->label('Teknik Custom')->disabled(),
                    Textarea::make('deskripsi_kebutuhan')->label('Deskripsi Kebutuhan')->columnSpanFull()->disabled(),
                    FileUpload::make('file_desain')->label('File Desain')->disk('local')
                        ->directory('desain-pesanan')
                        ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png', 'image/webp'])
                        ->maxSize(10240)
                        ->preventFilePathTampering()
                        ->openable(false)->downloadable(false)->previewable(false)->disabled(),
                ])->columns(2),
                Section::make('Tindak Lanjut Admin')->schema([
                    Select::make('status')->options(RequestPesanan::STATUSES)->required()->default('baru'),
                    DatePicker::make('deadline_kebutuhan')->label('Deadline'),
                    Textarea::make('catatan_admin')->label('Catatan Admin')->columnSpanFull(),
                    TextInput::make('created_at')->label('Tanggal Permintaan')->disabled(),
                    TextInput::make('updated_at')->label('Terakhir Diperbarui')->disabled(),
                ])->columns(2),
            ]);
    }
}
