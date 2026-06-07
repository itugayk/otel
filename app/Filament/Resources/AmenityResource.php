<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AmenityResource\Pages;
use App\Models\Amenity;
use Filament\Forms;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class AmenityResource extends Resource
{
    protected static ?string $model = Amenity::class;

    protected static ?string $navigationIcon = 'heroicon-o-sparkles';
    protected static ?string $navigationGroup = 'Odalar & İçerik';
    protected static ?string $navigationLabel = 'Olanaklar';
    protected static ?string $modelLabel = 'Olanak';
    protected static ?string $pluralModelLabel = 'Olanaklar';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Olanak Bilgileri')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('name')
                        ->label('Ad')->required()->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (Forms\Set $set, ?string $state) => $set('slug', Str::slug((string) $state))),
                    Forms\Components\TextInput::make('slug')->label('URL (slug)')->required()->unique(ignoreRecord: true),
                    Forms\Components\Select::make('category')
                        ->label('Kategori')->options(Amenity::CATEGORIES)->default('service')->required()->native(false),
                    Forms\Components\Select::make('icon')
                        ->label('İkon')
                        ->options([
                            'spa' => 'Spa', 'dining' => 'Restoran', 'pool' => 'Havuz', 'gym' => 'Fitness',
                            'wifi' => 'Wi-Fi', 'concierge' => 'Concierge', 'wine' => 'Şarap / Bar',
                            'beach' => 'Plaj', 'leaf' => 'Doğa', 'sparkle' => 'Deneyim', 'car' => 'Transfer',
                            'sun' => 'Teras', 'key' => 'Hizmet',
                        ])->default('sparkle')->native(false),
                    Forms\Components\TextInput::make('short_description')->label('Kısa açıklama')->maxLength(255)->columnSpanFull(),
                    Forms\Components\RichEditor::make('description')->label('Detaylı açıklama')->columnSpanFull(),
                ]),
            Forms\Components\Section::make('Görsel & Ayarlar')
                ->columns(2)
                ->schema([
                    SpatieMediaLibraryFileUpload::make('image')->label('Görsel')->collection('image')
                        ->image()->imageEditor()->maxSize(5120)->columnSpanFull(),
                    Forms\Components\TextInput::make('image_url')->label('Yedek görsel URL')->url()->columnSpanFull(),
                    Forms\Components\TextInput::make('sort_order')->label('Sıra')->numeric()->default(0),
                    Forms\Components\Toggle::make('featured')->label('Öne çıkan')->inline(false),
                    Forms\Components\Toggle::make('is_active')->label('Aktif')->default(true)->inline(false),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                SpatieMediaLibraryImageColumn::make('image')->label('Görsel')->collection('image')->height(48),
                Tables\Columns\TextColumn::make('name')->label('Olanak')->searchable()->weight('bold'),
                Tables\Columns\TextColumn::make('category')->label('Kategori')->badge()
                    ->formatStateUsing(fn ($state) => Amenity::CATEGORIES[$state] ?? $state),
                Tables\Columns\IconColumn::make('featured')->label('Öne çıkan')->boolean(),
                Tables\Columns\IconColumn::make('is_active')->label('Aktif')->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')->label('Kategori')->options(Amenity::CATEGORIES),
                Tables\Filters\TernaryFilter::make('is_active')->label('Aktif'),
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
            'index'  => Pages\ListAmenities::route('/'),
            'create' => Pages\CreateAmenity::route('/create'),
            'edit'   => Pages\EditAmenity::route('/{record}/edit'),
        ];
    }
}
