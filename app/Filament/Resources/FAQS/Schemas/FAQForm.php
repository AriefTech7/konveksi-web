<?php

namespace App\Filament\Resources\FAQS\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FAQForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi FAQ')
                    ->description('Isi pertanyaan dan jawaban yang akan ditampilkan kepada pengunjung.')
                    ->schema([
                        TextInput::make('pertanyaan')->label('Pertanyaan')->required()->maxLength(255),
                        RichEditor::make('jawaban')->label('Jawaban')->required()->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
                Section::make('Pengaturan FAQ')
                    ->description('Atur urutan tampil dan status publikasi FAQ.')
                    ->schema([
                        TextInput::make('sort_order')->label('Urutan Tampil')->integer()->minValue(0)->default(0)->required(),
                        Toggle::make('is_published')->label('Publikasikan FAQ')->default(false),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
