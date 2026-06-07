<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ManageSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationGroup = 'Ayarlar';
    protected static ?string $navigationLabel = 'Site Ayarları';
    protected static ?int $navigationSort = 1;
    protected static string $view = 'filament.pages.manage-settings';

    public ?array $data = [];

    public function getTitle(): string
    {
        return 'Site Ayarları';
    }

    public function mount(): void
    {
        $this->form->fill([
            'name'                 => site('name'),
            'short_name'           => site('short_name'),
            'tagline'              => site('tagline'),
            'description'          => site('description'),
            'contact_phone'        => site('contact_phone'),
            'contact_phone_e164'   => site('contact_phone_e164'),
            'whatsapp'             => site('whatsapp'),
            'contact_email'        => site('contact_email'),
            'address'              => site('address'),
            'map_embed'            => site('map_embed'),
            'currency_symbol'      => site('currency_symbol'),
            'check_in_time'        => site('check_in_time'),
            'check_out_time'       => site('check_out_time'),
            'min_nights'           => site('min_nights'),
            'max_guests'           => site('max_guests'),
            'booking_horizon_days' => site('booking_horizon_days'),
            'social'               => site('social', []),
            'working_hours'        => site('working_hours', []),
            'holidays'             => site('holidays', []),
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Otel Kimliği')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('name')->label('Otel adı')->required(),
                        Forms\Components\TextInput::make('short_name')->label('Kısa ad')->required(),
                        Forms\Components\TextInput::make('tagline')->label('Slogan'),
                        Forms\Components\TextInput::make('currency_symbol')->label('Para birimi simgesi')->maxLength(4),
                        Forms\Components\Textarea::make('description')->label('Açıklama')->rows(3)->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('İletişim')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('contact_phone')->label('Telefon (görünen)'),
                        Forms\Components\TextInput::make('contact_phone_e164')->label('Telefon (tel: linki)')->helperText('Örn. +902525550100'),
                        Forms\Components\TextInput::make('whatsapp')->label('WhatsApp numarası'),
                        Forms\Components\TextInput::make('contact_email')->label('E-posta')->email(),
                        Forms\Components\TextInput::make('address')->label('Adres')->columnSpanFull(),
                        Forms\Components\Textarea::make('map_embed')->label('Google Harita embed URL')->rows(2)->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Sosyal Medya')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('social.instagram')->label('Instagram')->url(),
                        Forms\Components\TextInput::make('social.facebook')->label('Facebook')->url(),
                        Forms\Components\TextInput::make('social.youtube')->label('YouTube')->url(),
                        Forms\Components\TextInput::make('social.x')->label('X (Twitter)')->url(),
                    ]),

                Forms\Components\Section::make('Rezervasyon Kuralları')
                    ->columns(3)
                    ->schema([
                        Forms\Components\TextInput::make('check_in_time')->label('Giriş saati')->placeholder('14:00'),
                        Forms\Components\TextInput::make('check_out_time')->label('Çıkış saati')->placeholder('12:00'),
                        Forms\Components\TextInput::make('min_nights')->label('Min. gece')->numeric()->minValue(1),
                        Forms\Components\TextInput::make('max_guests')->label('Maks. misafir')->numeric()->minValue(1),
                        Forms\Components\TextInput::make('booking_horizon_days')->label('Rezervasyon ufku (gün)')->numeric()->minValue(1),
                    ]),

                Forms\Components\Section::make('Çalışma Saatleri & Kapalı Günler')
                    ->columns(2)
                    ->schema([
                        Forms\Components\KeyValue::make('working_hours')
                            ->label('Çalışma saatleri')
                            ->keyLabel('Birim')->valueLabel('Saat')
                            ->addActionLabel('Satır ekle'),
                        Forms\Components\TagsInput::make('holidays')
                            ->label('Kapalı / bakım günleri (YYYY-MM-DD)')
                            ->placeholder('2026-12-31 ekleyip Enter')
                            ->helperText('Bu günler rezervasyona kapatılır.'),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        Setting::putMany($this->form->getState());

        Notification::make()->success()->title('Ayarlar kaydedildi')->send();
    }

    protected function getFormActions(): array
    {
        return [
            \Filament\Actions\Action::make('save')->label('Kaydet')->submit('save'),
        ];
    }
}
