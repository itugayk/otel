<?php

namespace App\Filament\Resources;

use App\Enums\ReservationStatus;
use App\Filament\Resources\ReservationResource\Pages;
use App\Models\Reservation;
use App\Services\AvailabilityService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ReservationResource extends Resource
{
    protected static ?string $model = Reservation::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationGroup = 'Rezervasyon';
    protected static ?string $navigationLabel = 'Rezervasyonlar';
    protected static ?string $modelLabel = 'Rezervasyon';
    protected static ?string $pluralModelLabel = 'Rezervasyonlar';
    protected static ?int $navigationSort = 1;

    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::where('status', ReservationStatus::Pending->value)->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Rezervasyon')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('room_type_id')
                        ->label('Oda tipi')
                        ->relationship('roomType', 'name')
                        ->searchable()->preload()->required()->live()
                        ->afterStateUpdated(function (Forms\Set $set, $state) {
                            $room = \App\Models\RoomType::find($state);
                            if ($room) {
                                $set('price_per_night', (string) $room->base_price);
                            }
                        }),
                    Forms\Components\Select::make('status')
                        ->label('Durum')
                        ->options(ReservationStatus::options())
                        ->default(ReservationStatus::Pending->value)
                        ->required()->native(false),
                    Forms\Components\DatePicker::make('check_in')
                        ->label('Giriş tarihi')->required()->native(false)
                        ->minDate(today())->live(),
                    Forms\Components\DatePicker::make('check_out')
                        ->label('Çıkış tarihi')->required()->native(false)
                        ->after('check_in')->live(),
                    Forms\Components\TextInput::make('adults')
                        ->label('Yetişkin')->numeric()->default(2)->required()->minValue(1),
                    Forms\Components\TextInput::make('children')
                        ->label('Çocuk')->numeric()->default(0)->required()->minValue(0),
                    Forms\Components\TextInput::make('price_per_night')
                        ->label('Gecelik fiyat')->numeric()->prefix('₺')
                        ->helperText('Boş bırakılırsa oda tipinin fiyatı kullanılır. Toplam = gece × fiyat (otomatik).'),
                    Forms\Components\Placeholder::make('reference')
                        ->label('Rezervasyon no')
                        ->content(fn (?Reservation $record) => $record?->reference ?? '— (kayıtta üretilir)'),
                ]),

            Forms\Components\Section::make('Misafir Bilgileri')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('guest_name')->label('Ad Soyad')->required()->maxLength(120),
                    Forms\Components\TextInput::make('guest_phone')->label('Telefon')->tel()->required()->maxLength(30),
                    Forms\Components\TextInput::make('guest_email')->label('E-posta')->email()->maxLength(160),
                    Forms\Components\Select::make('source')->label('Kaynak')
                        ->options(['online' => 'Online', 'admin' => 'Resepsiyon / Admin'])
                        ->default('admin')->native(false),
                    Forms\Components\Textarea::make('notes')->label('Notlar')->rows(3)->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('check_in', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('reference')->label('No')->searchable()->copyable()->weight('bold'),
                Tables\Columns\TextColumn::make('guest_name')->label('Misafir')->searchable()
                    ->description(fn (Reservation $r) => $r->guest_phone),
                Tables\Columns\TextColumn::make('roomType.name')->label('Oda')->sortable()->toggleable(),
                Tables\Columns\TextColumn::make('check_in')->label('Giriş')->date('d M Y')->sortable(),
                Tables\Columns\TextColumn::make('check_out')->label('Çıkış')->date('d M Y')->sortable(),
                Tables\Columns\TextColumn::make('nights')->label('Gece')->alignCenter()->suffix(' gece'),
                Tables\Columns\TextColumn::make('total_price')->label('Tutar')->money('TRY')->sortable(),
                Tables\Columns\TextColumn::make('status')->label('Durum')->badge()
                    ->formatStateUsing(fn (ReservationStatus $state) => $state->label())
                    ->color(fn (ReservationStatus $state) => $state->color())
                    ->icon(fn (ReservationStatus $state) => $state->icon()),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')->label('Durum')->options(ReservationStatus::options()),
                Tables\Filters\SelectFilter::make('room_type_id')->label('Oda tipi')->relationship('roomType', 'name'),
                Tables\Filters\Filter::make('upcoming')->label('Yaklaşan girişler')
                    ->query(fn ($q) => $q->whereDate('check_in', '>=', today()))->toggle(),
            ])
            ->actions([
                Tables\Actions\Action::make('confirm')
                    ->label('Onayla')->icon('heroicon-o-check-badge')->color('success')
                    ->visible(fn (Reservation $r) => $r->status === ReservationStatus::Pending)
                    ->requiresConfirmation()
                    ->action(function (Reservation $r) {
                        $r->update(['status' => ReservationStatus::Confirmed]);
                        Notification::make()->success()->title('Rezervasyon onaylandı')->send();
                    }),
                Tables\Actions\Action::make('cancel')
                    ->label('İptal')->icon('heroicon-o-x-circle')->color('danger')
                    ->visible(fn (Reservation $r) => ! in_array($r->status, [ReservationStatus::Cancelled, ReservationStatus::Completed]))
                    ->requiresConfirmation()
                    ->action(function (Reservation $r) {
                        $r->update(['status' => ReservationStatus::Cancelled]);
                        Notification::make()->warning()->title('Rezervasyon iptal edildi')->send();
                    }),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListReservations::route('/'),
            'create' => Pages\CreateReservation::route('/create'),
            'edit'   => Pages\EditReservation::route('/{record}/edit'),
        ];
    }
}
