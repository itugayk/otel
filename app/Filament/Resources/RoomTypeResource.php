<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RoomTypeResource\Pages;
use App\Models\RoomType;
use Filament\Forms;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class RoomTypeResource extends Resource
{
    protected static ?string $model = RoomType::class;

    protected static ?string $navigationIcon = 'heroicon-o-home-modern';
    protected static ?string $navigationGroup = 'Odalar & İçerik';
    protected static ?string $navigationLabel = 'Oda Tipleri';
    protected static ?string $modelLabel = 'Oda Tipi';
    protected static ?string $pluralModelLabel = 'Oda Tipleri';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Oda Bilgileri')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('name')
                        ->label('Oda adı')->required()->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (Forms\Set $set, ?string $state) => $set('slug', Str::slug((string) $state))),
                    Forms\Components\TextInput::make('slug')
                        ->label('URL (slug)')->required()->maxLength(255)
                        ->unique(ignoreRecord: true),
                    Forms\Components\TextInput::make('short_description')
                        ->label('Kısa açıklama')->maxLength(255)->columnSpanFull()
                        ->helperText('Kartlarda görünen tek satırlık özet.'),
                    Forms\Components\RichEditor::make('description')
                        ->label('Detaylı açıklama')->columnSpanFull(),
                ]),

            Forms\Components\Section::make('Kapasite & Özellikler')
                ->columns(3)
                ->schema([
                    Forms\Components\TextInput::make('capacity_adults')
                        ->label('Yetişkin kapasitesi')->numeric()->default(2)->required()->minValue(1),
                    Forms\Components\TextInput::make('capacity_children')
                        ->label('Çocuk kapasitesi')->numeric()->default(0)->required()->minValue(0),
                    Forms\Components\TextInput::make('size_m2')
                        ->label('Alan (m²)')->numeric()->suffix('m²'),
                    Forms\Components\TextInput::make('bed_type')
                        ->label('Yatak tipi')->maxLength(120)->placeholder('King Size / 2 Tek Yatak'),
                    Forms\Components\TextInput::make('view')
                        ->label('Manzara')->maxLength(120)->placeholder('Deniz / Bahçe'),
                    Forms\Components\TagsInput::make('amenities')
                        ->label('Oda olanakları')->columnSpanFull()
                        ->placeholder('Olanak ekleyin ve Enter')
                        ->helperText('Örn: Jakuzi, Mini bar, Balkon, Espresso makinesi.'),
                ]),

            Forms\Components\Section::make('Fiyat & Envanter')
                ->columns(3)
                ->schema([
                    Forms\Components\TextInput::make('base_price')
                        ->label('Gecelik fiyat')->numeric()->required()->prefix('₺'),
                    Forms\Components\TextInput::make('quantity')
                        ->label('Oda adedi')->numeric()->default(1)->required()->minValue(1)
                        ->helperText('Bu tipte kaç fiziksel oda var (müsaitlik bundan hesaplanır).'),
                    Forms\Components\TextInput::make('sort_order')->label('Sıra')->numeric()->default(0),
                    Forms\Components\Toggle::make('featured')->label('Öne çıkan')->inline(false),
                    Forms\Components\Toggle::make('is_active')->label('Aktif (satışta)')->default(true)->inline(false),
                ]),

            Forms\Components\Section::make('Görseller')
                ->columns(1)
                ->schema([
                    SpatieMediaLibraryFileUpload::make('cover')
                        ->label('Kapak görseli')->collection('cover')
                        ->image()->imageEditor()->maxSize(5120),
                    SpatieMediaLibraryFileUpload::make('gallery')
                        ->label('Galeri görselleri')->collection('gallery')
                        ->image()->multiple()->reorderable()->maxSize(5120)->panelLayout('grid'),
                    Forms\Components\TextInput::make('hero_image_url')
                        ->label('Yedek görsel URL')->url()
                        ->helperText('Medya yüklenmediyse kullanılır (örn. Unsplash bağlantısı).'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                SpatieMediaLibraryImageColumn::make('cover')
                    ->label('Görsel')->collection('cover')->height(48)->extraImgAttributes(['class' => 'rounded-lg object-cover']),
                Tables\Columns\TextColumn::make('name')->label('Oda')->searchable()->weight('bold')
                    ->description(fn (RoomType $r) => $r->capacityLabel()),
                Tables\Columns\TextColumn::make('base_price')->label('Gecelik')->money('TRY')->sortable(),
                Tables\Columns\TextColumn::make('quantity')->label('Adet')->sortable()->alignCenter(),
                Tables\Columns\TextColumn::make('occupying_reservations_count')
                    ->counts('occupyingReservations')->label('Aktif rez.')->alignCenter()->badge()->color('info'),
                Tables\Columns\IconColumn::make('featured')->label('Öne çıkan')->boolean(),
                Tables\Columns\IconColumn::make('is_active')->label('Aktif')->boolean(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')->label('Aktif'),
                Tables\Filters\TernaryFilter::make('featured')->label('Öne çıkan'),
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
            'index'  => Pages\ListRoomTypes::route('/'),
            'create' => Pages\CreateRoomType::route('/create'),
            'edit'   => Pages\EditRoomType::route('/{record}/edit'),
        ];
    }
}
