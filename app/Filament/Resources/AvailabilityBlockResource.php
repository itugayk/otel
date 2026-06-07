<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AvailabilityBlockResource\Pages;
use App\Models\AvailabilityBlock;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AvailabilityBlockResource extends Resource
{
    protected static ?string $model = AvailabilityBlock::class;

    protected static ?string $navigationIcon = 'heroicon-o-no-symbol';
    protected static ?string $navigationGroup = 'Rezervasyon';
    protected static ?string $navigationLabel = 'Müsaitlik Blokları';
    protected static ?string $modelLabel = 'Blok';
    protected static ?string $pluralModelLabel = 'Müsaitlik Blokları';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Tarih Bloğu')
                ->description('Bir oda tipini (veya tüm oteli) belirli tarihlerde satışa kapatın. Bakım, özel etkinlik vb.')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('room_type_id')
                        ->label('Oda tipi')
                        ->relationship('roomType', 'name')
                        ->placeholder('Tüm otel')
                        ->helperText('Boş bırakılırsa tüm oda tipleri için geçerli olur.')
                        ->searchable()->preload(),
                    Forms\Components\TextInput::make('reason')->label('Açıklama / sebep')->maxLength(255),
                    Forms\Components\DatePicker::make('start_date')->label('Başlangıç')->required()->native(false)->minDate(today())->live(),
                    Forms\Components\DatePicker::make('end_date')->label('Bitiş')->required()->native(false)->after('start_date')
                        ->helperText('Bitiş günü hariçtir (otel standardı).'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('start_date', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('roomType.name')->label('Oda tipi')
                    ->placeholder('Tüm otel')->badge()->color('gray'),
                Tables\Columns\TextColumn::make('start_date')->label('Başlangıç')->date('d M Y')->sortable(),
                Tables\Columns\TextColumn::make('end_date')->label('Bitiş')->date('d M Y')->sortable(),
                Tables\Columns\TextColumn::make('reason')->label('Sebep')->limit(40)->placeholder('—'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index'  => Pages\ListAvailabilityBlocks::route('/'),
            'create' => Pages\CreateAvailabilityBlock::route('/create'),
            'edit'   => Pages\EditAvailabilityBlock::route('/{record}/edit'),
        ];
    }
}
