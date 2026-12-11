<?php

namespace App\Filament\Resources\RequestPesanans\Schemas;

use App\Models\RequestPesanan;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RequestPesananForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Tindak Lanjut Admin')->schema([
                    Select::make('status')
                        ->options(fn (?RequestPesanan $record): array => $record?->active_quote_id || $record?->status === 'dikonversi'
                            ? RequestPesanan::STATUSES
                            : array_diff_key(RequestPesanan::STATUSES, array_flip(['dikonversi', 'siap_dikirim', 'menunggu_persetujuan', 'menunggu_dp'])))
                        ->disabled(fn (?RequestPesanan $record): bool => filled($record?->active_quote_id) || $record?->status === 'dikonversi')
                        ->helperText('Status penawaran dan konversi ditentukan otomatis oleh persetujuan dan DP 30%.')
                        ->required()->default('baru'),
                    DatePicker::make('deadline_kebutuhan')->label('Deadline'),
                    Textarea::make('catatan_admin')->label('Catatan Admin')->columnSpanFull(),
                ])->columns(2),
            ]);
    }
}
