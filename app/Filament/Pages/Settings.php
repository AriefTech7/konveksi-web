<?php

namespace App\Filament\Pages;

use App\Models\whatsapp_settings as WhatsappSetting;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Illuminate\Validation\ValidationException;

class Settings extends Page implements HasSchemas
{
    use InteractsWithSchemas;

    protected string $view = 'filament.pages.settings';

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $navigationLabel = 'Settings';

    protected static ?string $title = 'Settings';

    public ?array $data = [];

    public function mount(): void
    {
        $setting = WhatsappSetting::current();

        $this->form->fill([
            'display_name' => $setting?->display_name ?? '',
            'phone_number' => $setting?->phone_number ?? '',
            'default_message' => $setting?->default_message ?? '',
            'is_active' => $setting?->is_active ?? true,
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('WhatsApp Settings')
                    ->schema([
                        TextInput::make('display_name')
                            ->label('Nama Whatsapp')
                            ->maxLength(255)
                            ->required(),
                        TextInput::make('phone_number')
                            ->label('Nomor Whatsapp')
                            ->tel()
                            ->maxLength(25)
                            ->rule('regex:/^\+?[0-9\s\-()]{8,25}$/')
                            ->required(),
                        Textarea::make('default_message')
                            ->label('Pesan Default')
                            ->rows(3)
                            ->maxLength(1000)
                            ->placeholder('Masukkan pesan default yang akan dikirim ke pelanggan.'),
                        Toggle::make('is_active')
                            ->label('WhatsApp Aktif')
                            ->default(true),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Simpan Pengaturan')
                ->submit('save'),
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();
        $phoneNumber = WhatsappSetting::normalizePhoneNumber($data['phone_number']);

        if (! WhatsappSetting::isValidPhoneNumber($phoneNumber)) {
            throw ValidationException::withMessages([
                'data.phone_number' => 'Nomor WhatsApp harus berupa nomor Indonesia yang valid.',
            ]);
        }

        WhatsappSetting::updateCurrent([
            'display_name' => $data['display_name'],
            'phone_number' => $phoneNumber,
            'default_message' => $data['default_message'] ?? null,
            'is_active' => $data['is_active'] ?? true,
        ]);

        Notification::make()
            ->title('Pengaturan berhasil disimpan')
            ->success()
            ->send();
    }
}
